//! Timezone database metadata from the system tzdata phpr reads zones from:
//! `timezone_version_get()` and the `zone.tab` locations behind
//! `DateTimeZone::getLocation()` — what a PHP built against system tzdata
//! (Debian/Ubuntu's patch, the oracle here) reports.

use std::rc::Rc;

use php_runtime::Ctx;
use php_types::{convert, Key, PhpArray, PhpError, PhpStr, Zval};

/// `timezone_version_get(): string` — "0.system" for system tzdata.
pub fn timezone_version_get(_args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(Zval::Str(PhpStr::from_str("0.system")))
}

/// ISO 6709 `±DDMM[SS]` / `±DDDMM[SS]` → degrees, truncated to 5 decimals.
fn iso6709(s: &str, deg_digits: usize) -> Option<f64> {
    let (sign, rest) = match s.as_bytes().first()? {
        b'+' => (1.0, &s[1..]),
        b'-' => (-1.0, &s[1..]),
        _ => return None,
    };
    let num = |r: &str| r.parse::<f64>().ok();
    let deg = num(rest.get(..deg_digits)?)?;
    let min = num(rest.get(deg_digits..deg_digits + 2)?)?;
    let sec = rest.get(deg_digits + 2..).filter(|r| !r.is_empty()).map_or(Some(0.0), num)?;
    let v = deg + min / 60.0 + sec / 3600.0;
    Some(sign * (v * 100000.0).trunc() / 100000.0)
}

/// `__tz_location(string $id)` (prelude-internal): the getLocation() array of
/// an identifier zone; zones missing from zone.tab get the "??" placeholder.
pub fn __tz_location(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let id = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let id = String::from_utf8_lossy(id.as_bytes()).into_owned();
    let tab = std::fs::read_to_string("/usr/share/zoneinfo/zone.tab").unwrap_or_default();
    let row = tab.lines().filter(|l| !l.starts_with('#')).find_map(|l| {
        let f: Vec<&str> = l.split('\t').collect();
        if f.len() < 3 || !f[2].eq_ignore_ascii_case(&id) {
            return None;
        }
        let split = f[1][1..].find(['+', '-'])? + 1;
        let (lat, lon) = (iso6709(&f[1][..split], 2)?, iso6709(&f[1][split..], 3)?);
        Some((f[0].to_string(), lat, lon, f.get(3).copied().unwrap_or("").to_string()))
    });
    let (cc, lat, lon, comments) = row.unwrap_or_else(|| ("??".into(), 0.0, 0.0, "?".into()));
    let mut out = PhpArray::new();
    out.insert(Key::from_bytes(b"country_code"), Zval::Str(PhpStr::from_str(&cc)));
    out.insert(Key::from_bytes(b"latitude"), Zval::Double(lat));
    out.insert(Key::from_bytes(b"longitude"), Zval::Double(lon));
    out.insert(Key::from_bytes(b"comments"), Zval::Str(PhpStr::from_str(&comments)));
    Ok(Zval::Array(Rc::new(out)))
}
