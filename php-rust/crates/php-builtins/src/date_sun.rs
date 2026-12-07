//! `date_sun_info` and the engine of `date_sunrise`/`date_sunset`: a port of
//! timelib's astro.c (Paul Schlyter's public-domain algorithm) with
//! `timelib_astro_rise_set_altitude`'s timestamp conventions, in the default
//! timezone like php_date.c.

use std::rc::Rc;

use php_runtime::Ctx;
use php_types::{convert, Key, PhpArray, PhpError, PhpStr, Zval};

use crate::date::{default_zone, zone_offset_at, zone_wall_to_epoch};

const RADEG: f64 = 180.0 / std::f64::consts::PI;
const DEGRAD: f64 = std::f64::consts::PI / 180.0;

fn sind(x: f64) -> f64 {
    (x * DEGRAD).sin()
}
fn cosd(x: f64) -> f64 {
    (x * DEGRAD).cos()
}
fn atan2d(y: f64, x: f64) -> f64 {
    RADEG * y.atan2(x)
}
fn revolution(x: f64) -> f64 {
    x - 360.0 * (x * (1.0 / 360.0)).floor()
}
fn rev180(x: f64) -> f64 {
    x - 360.0 * (x * (1.0 / 360.0) + 0.5).floor()
}

/// Sun's (RA, declination, distance) at `d` days since 2000 Jan 0.0.
fn sun_ra_dec(d: f64) -> (f64, f64, f64) {
    let m = revolution(356.0470 + 0.9856002585 * d);
    let w = 282.9404 + 4.70935E-5 * d;
    let e = 0.016709 - 1.151E-9 * d;
    let ea = m + e * RADEG * sind(m) * (1.0 + e * cosd(m));
    let x = cosd(ea) - e;
    let y = (1.0 - e * e).sqrt() * sind(ea);
    let r = (x * x + y * y).sqrt();
    let mut lon = atan2d(y, x) + w;
    if lon >= 360.0 {
        lon -= 360.0;
    }
    let (x, y) = (r * cosd(lon), r * sind(lon));
    let obl = 23.4393 - 3.563E-7 * d;
    let (z, y) = (y * sind(obl), y * cosd(obl));
    (atan2d(y, x), atan2d(z, (x * x + y * y).sqrt()), r)
}

/// timelib_astro_rise_set_altitude for the local day of `ts` in the default
/// zone: (rc, h_rise, h_set, ts_rise, ts_set, ts_transit).
fn rise_set(ts: i64, lon: f64, lat: f64, mut altit: f64, upper_limb: bool) -> (i32, f64, f64, i64, i64, i64) {
    let zr = default_zone();
    let days = (ts + zone_offset_at(&zr, ts)).div_euclid(86400);
    let loc_noon = zone_wall_to_epoch(&zr, days * 86400 + 12 * 3600);
    let utc = days * 86400;
    let d = ((utc as f64) / 86400.0 + 2440587.5 - 2451545.0) + 2.0 - lon / 360.0;
    let gmst0 = revolution((180.0 + 356.0470 + 282.9404) + (0.9856002585 + 4.70935E-5) * d);
    let sidtime = revolution(gmst0 + 180.0 + lon);
    let (sra, sdec, sr) = sun_ra_dec(d);
    let tsouth = 12.0 - rev180(sidtime - sra) / 15.0;
    if upper_limb {
        altit -= 0.2666 / sr;
    }
    let cost = (sind(altit) - sind(lat) * sind(sdec)) / (cosd(lat) * cosd(sdec));
    let transit = (utc as f64 + tsouth * 3600.0) as i64;
    if cost >= 1.0 {
        (-1, 0.0, 0.0, transit, transit, transit)
    } else if cost <= -1.0 {
        (1, 0.0, 0.0, loc_noon - 12 * 3600, loc_noon + 12 * 3600, transit)
    } else {
        let t = RADEG * cost.acos() / 15.0;
        let rise = ((tsouth - t) * 3600.0 + utc as f64) as i64;
        let set = ((tsouth + t) * 3600.0 + utc as f64) as i64;
        (0, tsouth - t, tsouth + t, rise, set, transit)
    }
}

/// `date_sun_info(int $timestamp, float $latitude, float $longitude): array`.
pub fn date_sun_info(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let ts = convert::to_long_cast(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let lat = convert::to_double(args.get(1).unwrap_or(&Zval::Null));
    let lon = convert::to_double(args.get(2).unwrap_or(&Zval::Null));
    for (n, name, v) in [(2, "latitude", lat), (3, "longitude", lon)] {
        if !v.is_finite() {
            return Err(PhpError::ValueError(format!("date_sun_info(): Argument #{n} (${name}) must be finite")));
        }
    }
    let mut out = PhpArray::new();
    let rows: [(f64, bool, &str, &str); 4] = [
        (-35.0 / 60.0, true, "sunrise", "sunset"),
        (-6.0, false, "civil_twilight_begin", "civil_twilight_end"),
        (-12.0, false, "nautical_twilight_begin", "nautical_twilight_end"),
        (-18.0, false, "astronomical_twilight_begin", "astronomical_twilight_end"),
    ];
    for (altit, upper, begin, end) in rows {
        let (rc, _, _, rise, set, transit) = rise_set(ts, lon, lat, altit, upper);
        let (b, e) = match rc {
            -1 => (Zval::Bool(false), Zval::Bool(false)),
            1 => (Zval::Bool(true), Zval::Bool(true)),
            _ => (Zval::Long(rise), Zval::Long(set)),
        };
        out.insert(Key::from_bytes(begin.as_bytes()), b);
        out.insert(Key::from_bytes(end.as_bytes()), e);
        if upper {
            out.insert(Key::from_bytes(b"transit"), Zval::Long(transit));
        }
    }
    Ok(Zval::Array(Rc::new(out)))
}

/// `__sun_rise_set(bool $sunset, int $ts, int $format, float $lat, float $lon,
/// float $zenith, ?float $utcOffset)` (prelude-internal): the body of
/// php_do_date_sunrise_sunset once the ini defaults are filled in.
pub fn __sun_rise_set(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let arg = |i: usize| args.get(i).cloned().unwrap_or(Zval::Null);
    let sunset = convert::to_bool(&arg(0), ctx.diags);
    let ts = convert::to_long_cast(&arg(1), ctx.diags);
    let format = convert::to_long_cast(&arg(2), ctx.diags);
    let (lat, lon, zenith) = (convert::to_double(&arg(3)), convert::to_double(&arg(4)), convert::to_double(&arg(5)));
    if !(0..=2).contains(&format) {
        let f = if sunset { "date_sunset" } else { "date_sunrise" };
        return Err(PhpError::ValueError(format!(
            "{f}(): Argument #2 ($returnFormat) must be one of SUNFUNCS_RET_TIMESTAMP, SUNFUNCS_RET_STRING, or SUNFUNCS_RET_DOUBLE"
        )));
    }
    if !lat.is_finite() || !lon.is_finite() {
        return Ok(Zval::Bool(false));
    }
    // php_date.c reads the offset before unixtime2local: the zone's offset at
    // the epoch (sse 0), not at $timestamp.
    let gmt_offset = match arg(6) {
        Zval::Null => zone_offset_at(&default_zone(), 0) as f64 / 3600.0,
        v => convert::to_double(&v),
    };
    let (rc, h_rise, h_set, rise, set, _) = rise_set(ts, lon, lat, 90.0 - zenith, true);
    if rc != 0 {
        return Ok(Zval::Bool(false));
    }
    if format == 0 {
        return Ok(Zval::Long(if sunset { set } else { rise }));
    }
    let mut n = (if sunset { h_set } else { h_rise }) + gmt_offset;
    if !(0.0..=24.0).contains(&n) {
        n -= (n / 24.0).floor() * 24.0;
    }
    if !(0.0..=24.0).contains(&n) {
        return Ok(Zval::Bool(false));
    }
    Ok(if format == 1 {
        let h = n as i32;
        Zval::Str(PhpStr::from_str(&format!("{:02}:{:02}", h, (60.0 * (n - f64::from(h))) as i32)))
    } else {
        Zval::Double(n)
    })
}
