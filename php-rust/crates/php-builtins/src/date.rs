//! Date/time builtins (plan step 34-1): `date()` / `gmdate()` formatting.
//!
//! Calendar arithmetic (leap years, day-of-week, ISO week, ordinal day) is
//! delegated to the pure-Rust `time` crate (D-DT1, Strategy A adapter). The
//! mapping from PHP `date()` format characters to output bytes is written by
//! hand here — PHP's format chars are not the same as `time`'s.
//!
//! Scope (D-DT3): UTC only. Timezone-dependent chars (`e`/`T`/`O`/`P`/`Z`/`I`)
//! always render the UTC values. `now` (omitted timestamp) reads the real
//! clock and is therefore not exercised by the differential tests (D-DT5).

use std::rc::Rc;

use php_runtime::Ctx;
use php_types::{convert, Key, PhpArray, PhpError, PhpStr, Zval};
use time::{Date, Month, OffsetDateTime};

/// timelib's request-global "last errors" container (`DateTime::getLastErrors`).
/// Subset: refreshed by `createFromFormat` parses only — the textual ctor path
/// does not update it, and the failure messages are the generic pair rather
/// than timelib's per-specifier wording (documented in PHPR_DIVERGENCES).
/// One phpr process models one PHP request, so `thread_local` is the right
/// lifetime (phpt/PHPUnit isolation is per-process).
#[derive(Default, Clone)]
pub(crate) struct LastDateErrors {
    pub(crate) warnings: Vec<(i64, &'static str)>,
    pub(crate) errors: Vec<(i64, &'static str)>,
}
thread_local! {
    pub(crate) static LAST_DATE_ERRORS: std::cell::RefCell<Option<LastDateErrors>> =
        const { std::cell::RefCell::new(None) };
}

// --- Timezone plumbing (D-DT3): every local-time builtin renders in the
// process default zone (php_types::tz), and DateTime carries a zone label
// that resolves here. ---

/// A DateTime-style zone label resolved for math/formatting: UTC, a fixed
/// offset ("+05:00", "-1000", "Z"), or an IANA identifier.
pub(crate) enum ZoneRef {
    Utc,
    Fixed { off: i64, label: String },
    /// timelib abbreviation zone (type 2, "CEST"): total offset + DST flag.
    Abbr { off: i64, dst: bool, label: String },
    Named(String),
}

/// One instant viewed in one zone; `name` is what `date('e')` prints and
/// `abbrev` what `date('T')` prints.
struct ZoneView {
    off: i64,
    abbrev: String,
    name: String,
    isdst: bool,
}

/// `±HH:MM` / `±HHMM` / `±HH` → seconds east of UTC.
fn parse_offset_label(s: &str) -> Option<i64> {
    let b = s.as_bytes();
    if b.len() < 3 || (b[0] != b'+' && b[0] != b'-') {
        return None;
    }
    let digits: String = s[1..].chars().filter(|c| *c != ':').collect();
    if !digits.bytes().all(|b| b.is_ascii_digit()) {
        return None;
    }
    let (h, m) = match digits.len() {
        2 => (digits.parse::<i64>().ok()?, 0),
        4 => (digits[..2].parse::<i64>().ok()?, digits[2..].parse::<i64>().ok()?),
        _ => return None,
    };
    let sign = if b[0] == b'-' { -1 } else { 1 };
    Some(sign * (h * 3600 + m * 60))
}

pub(crate) fn resolve_zone(label: &str) -> Option<ZoneRef> {
    if label == "UTC" {
        return Some(ZoneRef::Utc);
    }
    if let Some(off) = parse_offset_label(label) {
        return Some(ZoneRef::Fixed { off, label: label.to_string() });
    }
    if php_types::tz::is_valid_zone(label) {
        return Some(ZoneRef::Named(label.to_string()));
    }
    let (dst, off) = crate::date_pbf::abbr_lookup(label.as_bytes()).filter(|_| label.len() < 6)?;
    Some(ZoneRef::Abbr { off, dst: dst != 0, label: label.to_ascii_uppercase() })
}

pub(crate) fn zone_offset_at(zr: &ZoneRef, epoch: i64) -> i64 {
    zone_view(zr, epoch).off
}

pub(crate) fn default_zone() -> ZoneRef {
    resolve_zone(&php_types::tz::default_timezone()).unwrap_or(ZoneRef::Utc)
}

fn zone_view(zr: &ZoneRef, epoch: i64) -> ZoneView {
    match zr {
        ZoneRef::Utc => ZoneView {
            off: 0,
            abbrev: "UTC".to_string(),
            name: "UTC".to_string(),
            isdst: false,
        },
        ZoneRef::Fixed { off, label } => ZoneView {
            off: *off,
            // PHP's `T` for a fixed-offset zone is the "GMT±HHMM" pseudo
            // abbreviation (oracle-pinned in the prelude's format()).
            abbrev: format!(
                "GMT{}{:02}{:02}",
                if *off < 0 { '-' } else { '+' },
                off.abs() / 3600,
                off.abs() % 3600 / 60
            ),
            name: label.clone(),
            isdst: false,
        },
        ZoneRef::Abbr { off, dst, label } => {
            ZoneView { off: *off, abbrev: label.clone(), name: label.clone(), isdst: *dst }
        }
        ZoneRef::Named(n) => match php_types::tz::offset_at(n, epoch) {
            Some(i) => ZoneView { off: i.off, abbrev: i.abbrev, name: n.clone(), isdst: i.isdst },
            None => ZoneView { off: 0, abbrev: "UTC".to_string(), name: n.clone(), isdst: false },
        },
    }
}

/// Wall-clock time (civil fields packed as if UTC) → real epoch in `zr`,
/// with timelib's DST gap/fold resolution for named zones.
pub(crate) fn zone_wall_to_epoch(zr: &ZoneRef, wall: i64) -> i64 {
    match zr {
        ZoneRef::Utc => wall,
        ZoneRef::Fixed { off, .. } | ZoneRef::Abbr { off, .. } => wall - off,
        ZoneRef::Named(n) => php_types::tz::wall_to_epoch_timelib(n, wall, None).unwrap_or(wall),
    }
}

/// A timezone found inside a datetime STRING: its offset at that instant and
/// the display label `getTimezone()->getName()` keeps ("+05:00" normalized
/// from "+0500"; "UTC"/"GMT"/"Z" verbatim).
struct StrZone {
    off: i64,
    label: String,
}

fn str_zone_from_offset(sign: i64, h: i64, m: i64) -> StrZone {
    let off = sign * (h * 3600 + m * 60);
    StrZone { off, label: format!("{}{h:02}:{m:02}", if sign < 0 { '-' } else { '+' }) }
}

/// `__date_get_last_errors()`: the shared state above in PHP shape — `false`
/// when clean (PHP 8.2 changed the no-diagnostics return to `false`).
pub fn __date_get_last_errors(_args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let state = LAST_DATE_ERRORS.with(|s| s.borrow().clone());
    let Some(st) = state else { return Ok(Zval::Bool(false)) };
    if st.warnings.is_empty() && st.errors.is_empty() {
        return Ok(Zval::Bool(false));
    }
    let fill = |list: &[(i64, &'static str)]| {
        let mut m = PhpArray::new();
        for (pos, msg) in list {
            m.insert(Key::Int(*pos), Zval::Str(PhpStr::from_str(msg)));
        }
        Zval::Array(Rc::new(m))
    };
    let mut out = PhpArray::new();
    out.insert(Key::from_bytes(b"warning_count"), Zval::Long(st.warnings.len() as i64));
    out.insert(Key::from_bytes(b"warnings"), fill(&st.warnings));
    out.insert(Key::from_bytes(b"error_count"), Zval::Long(st.errors.len() as i64));
    out.insert(Key::from_bytes(b"errors"), fill(&st.errors));
    Ok(Zval::Array(Rc::new(out)))
}

const MONTHS_FULL: [&str; 12] = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
];
const MONTHS_SHORT: [&str; 12] = [
    "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec",
];
// PHP `l` (Sunday..Saturday).
const DAYS_FULL: [&str; 7] = [
    "Sunday",
    "Monday",
    "Tuesday",
    "Wednesday",
    "Thursday",
    "Friday",
    "Saturday",
];
const DAYS_SHORT: [&str; 7] = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];

fn is_leap_year(year: i32) -> bool {
    year % 4 == 0 && (year % 100 != 0 || year % 400 == 0)
}

fn days_in_month(year: i32, month: u8) -> u8 {
    match month {
        1 | 3 | 5 | 7 | 8 | 10 | 12 => 31,
        4 | 6 | 9 | 11 => 30,
        2 => {
            if is_leap_year(year) {
                29
            } else {
                28
            }
        }
        _ => 30,
    }
}

/// English ordinal suffix for `S` (1st, 2nd, 3rd, 4th..). 11/12/13 are always `th`.
fn ordinal_suffix(day: u8) -> &'static str {
    if (11..=13).contains(&(day % 100)) {
        "th"
    } else {
        match day % 10 {
            1 => "st",
            2 => "nd",
            3 => "rd",
            _ => "th",
        }
    }
}

/// Map a single PHP `date()` format char to its output, appending to `out`.
/// `dt` is the instant already shifted into the zone (`epoch + z.off`);
/// `epoch` stays the real instant (`U`, `B`); `z` supplies the zone fields.
fn append_char(out: &mut Vec<u8>, c: u8, dt: &OffsetDateTime, epoch: i64, z: &ZoneView) {
    let year = dt.year();
    let month = u8::from(dt.month());
    let day = dt.day();
    let hour = dt.hour();
    let minute = dt.minute();
    let second = dt.second();
    // PHP w: 0=Sunday..6=Saturday. PHP N: 1=Monday..7=Sunday.
    let dow_sun0 = dt.weekday().number_days_from_sunday();
    let push = |out: &mut Vec<u8>, s: &str| out.extend_from_slice(s.as_bytes());
    let off_hhmm = |sep: &str| -> String {
        format!(
            "{}{:02}{sep}{:02}",
            if z.off < 0 { '-' } else { '+' },
            z.off.abs() / 3600,
            z.off.abs() % 3600 / 60
        )
    };
    match c {
        // --- Day ---
        b'd' => push(out, &format!("{day:02}")),
        b'j' => push(out, &format!("{day}")),
        b'D' => push(out, DAYS_SHORT[dow_sun0 as usize]),
        b'l' => push(out, DAYS_FULL[dow_sun0 as usize]),
        b'N' => push(out, &format!("{}", dt.weekday().number_from_monday())),
        b'w' => push(out, &format!("{dow_sun0}")),
        b'S' => push(out, ordinal_suffix(day)),
        b'z' => push(out, &format!("{}", dt.ordinal() - 1)),
        // --- Week ---
        b'W' => push(out, &format!("{:02}", dt.iso_week())),
        // --- Month ---
        b'F' => push(out, MONTHS_FULL[(month - 1) as usize]),
        b'M' => push(out, MONTHS_SHORT[(month - 1) as usize]),
        b'm' => push(out, &format!("{month:02}")),
        b'n' => push(out, &format!("{month}")),
        b't' => push(out, &format!("{}", days_in_month(year, month))),
        // --- Year ---
        b'L' => push(out, if is_leap_year(year) { "1" } else { "0" }),
        b'o' => push(out, &format!("{}", dt.to_iso_week_date().0)),
        b'Y' => push(out, &format!("{year:04}")),
        b'y' => push(out, &format!("{:02}", year.rem_euclid(100))),
        // --- Time ---
        b'a' => push(out, if hour < 12 { "am" } else { "pm" }),
        b'A' => push(out, if hour < 12 { "AM" } else { "PM" }),
        b'g' => push(out, &format!("{}", hour12(hour))),
        b'G' => push(out, &format!("{hour}")),
        b'h' => push(out, &format!("{:02}", hour12(hour))),
        b'H' => push(out, &format!("{hour:02}")),
        b'i' => push(out, &format!("{minute:02}")),
        b's' => push(out, &format!("{second:02}")),
        b'u' => push(out, "000000"),
        b'v' => push(out, "000"),
        b'B' => push(out, &format!("{:03}", swatch_beats(epoch))),
        // --- Timezone ---
        b'e' => push(out, &z.name),
        b'T' => push(out, &z.abbrev),
        b'I' => push(out, if z.isdst { "1" } else { "0" }),
        b'O' => push(out, &off_hhmm("")),
        b'P' => push(out, &off_hhmm(":")),
        b'Z' => push(out, &format!("{}", z.off)),
        // --- Full date/time ---
        b'c' => {
            // ISO 8601: Y-m-d\TH:i:sP
            push(
                out,
                &format!(
                    "{year:04}-{month:02}-{day:02}T{hour:02}:{minute:02}:{second:02}{}",
                    off_hhmm(":")
                ),
            )
        }
        b'r' => {
            // RFC 2822: D, d M Y H:i:s O
            push(
                out,
                &format!(
                    "{}, {day:02} {} {year:04} {hour:02}:{minute:02}:{second:02} {}",
                    DAYS_SHORT[dow_sun0 as usize],
                    MONTHS_SHORT[(month - 1) as usize],
                    off_hhmm(""),
                ),
            )
        }
        b'U' => push(out, &format!("{epoch}")),
        // Any other byte is emitted literally.
        other => out.push(other),
    }
}

fn hour12(hour: u8) -> u8 {
    let h = hour % 12;
    if h == 0 {
        12
    } else {
        h
    }
}

/// Swatch Internet Time: thousandths of the day in Biel Mean Time (UTC+1),
/// zone-independent by definition.
fn swatch_beats(epoch: i64) -> i64 {
    (epoch + 3600).rem_euclid(86_400) * 1000 / 86_400
}

/// Format `epoch` (Unix seconds) per the PHP `fmt` string. Backslash escapes
/// the next byte (emitted literally). Unknown bytes pass through. `gmt`
/// callers (gmdate) render in UTC with the "GMT" abbreviation; everything
/// else renders in the process default timezone.
pub fn format_php(epoch: i64, fmt: &[u8], gmt: bool) -> Vec<u8> {
    let z = if gmt {
        ZoneView { off: 0, abbrev: "GMT".to_string(), name: "UTC".to_string(), isdst: false }
    } else {
        zone_view(&default_zone(), epoch)
    };
    let dt = match OffsetDateTime::from_unix_timestamp(epoch.saturating_add(z.off)) {
        Ok(dt) => dt,
        Err(_) => return Vec::new(),
    };
    let mut out = Vec::with_capacity(fmt.len() * 2);
    let mut i = 0;
    while i < fmt.len() {
        let c = fmt[i];
        if c == b'\\' {
            // Escaped: emit the next byte literally (or a trailing backslash).
            if i + 1 < fmt.len() {
                out.push(fmt[i + 1]);
                i += 2;
            } else {
                out.push(b'\\');
                i += 1;
            }
            continue;
        }
        append_char(&mut out, c, &dt, epoch, &z);
        i += 1;
    }
    out
}

/// Current Unix timestamp, or 0 if the clock is unavailable. Used only when the
/// `$timestamp` argument is omitted (non-deterministic; not differential-tested).
fn now_epoch() -> i64 {
    use std::time::{SystemTime, UNIX_EPOCH};
    SystemTime::now()
        .duration_since(UNIX_EPOCH)
        .map(|d| d.as_secs() as i64)
        .unwrap_or(0)
}

/// `date(string $format, ?int $timestamp = null)`.
pub fn date(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let fmt = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::ArgumentCountError("date() expects at least 1 argument, 0 given".to_string())
        })?,
        ctx.diags,
    );
    let epoch = match args.get(1) {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    Ok(Zval::Str(PhpStr::new(format_php(epoch, fmt.as_bytes(), false))))
}

/// `gmdate(string $format, ?int $timestamp = null)`. With UTC scope this is
/// identical to `date()`.
pub fn gmdate(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let fmt = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::ArgumentCountError("gmdate() expects at least 1 argument, 0 given".to_string())
        })?,
        ctx.diags,
    );
    let epoch = match args.get(1) {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    Ok(Zval::Str(PhpStr::new(format_php(epoch, fmt.as_bytes(), true))))
}

/// Map one `strftime()` conversion char (the byte after `%`) to its output,
/// appending to `out`. C/POSIX locale, UTC scope (phpr is UTC-only, so the
/// timezone chars render the GMT values). Recursive specifiers (`%c %D %F %r %R
/// %T %x %X`) expand into their component chars. An unknown char is emitted
/// verbatim (without the `%`), matching glibc. Returns false only for `%%`-less
/// bookkeeping — always Some output here.
fn strftime_char(out: &mut Vec<u8>, c: u8, dt: &OffsetDateTime, epoch: i64) {
    let year = dt.year();
    let month = u8::from(dt.month());
    let day = dt.day();
    let hour = dt.hour();
    let minute = dt.minute();
    let second = dt.second();
    let ordinal = dt.ordinal(); // 1..=366
    let dow_sun0 = dt.weekday().number_days_from_sunday(); // 0=Sun..6=Sat
    let push = |out: &mut Vec<u8>, s: &str| out.extend_from_slice(s.as_bytes());
    let expand = |out: &mut Vec<u8>, pat: &[u8]| {
        for &pc in pat {
            strftime_char(out, pc, dt, epoch);
        }
    };
    match c {
        b'a' => push(out, DAYS_SHORT[dow_sun0 as usize]),
        b'A' => push(out, DAYS_FULL[dow_sun0 as usize]),
        b'b' | b'h' => push(out, MONTHS_SHORT[(month - 1) as usize]),
        b'B' => push(out, MONTHS_FULL[(month - 1) as usize]),
        // %c: "%a %b %e %H:%M:%S %Y" — the C-locale preferred date+time.
        b'c' => expand(out, b"a b e H:M:S Y"),
        b'C' => push(out, &format!("{:02}", year.div_euclid(100))),
        b'd' => push(out, &format!("{day:02}")),
        b'D' => expand(out, b"m/d/y"),
        b'e' => push(out, &format!("{day:2}")), // space-padded day
        b'F' => expand(out, b"Y-m-d"),
        b'g' => push(out, &format!("{:02}", dt.to_iso_week_date().0.rem_euclid(100))),
        b'G' => push(out, &format!("{}", dt.to_iso_week_date().0)),
        b'H' => push(out, &format!("{hour:02}")),
        b'I' => push(out, &format!("{:02}", hour12(hour))),
        b'j' => push(out, &format!("{ordinal:03}")),
        b'm' => push(out, &format!("{month:02}")),
        b'M' => push(out, &format!("{minute:02}")),
        b'n' => out.push(b'\n'),
        b'p' => push(out, if hour < 12 { "AM" } else { "PM" }),
        b'P' => push(out, if hour < 12 { "am" } else { "pm" }),
        b'r' => expand(out, b"I:M:S p"),
        b'R' => expand(out, b"H:M"),
        b'S' => push(out, &format!("{second:02}")),
        b't' => out.push(b'\t'),
        b'T' => expand(out, b"H:M:S"),
        b'u' => push(out, &format!("{}", dt.weekday().number_from_monday())), // 1=Mon..7=Sun
        // %U: week of year, Sunday as the first day; days before the first Sunday
        // are week 00. %W is the same with Monday as the first day.
        b'U' => push(out, &format!("{:02}", (ordinal as i64 - 1 - dow_sun0 as i64 + 7) / 7)),
        b'V' => push(out, &format!("{:02}", dt.iso_week())),
        b'w' => push(out, &format!("{dow_sun0}")),
        b'W' => {
            let dow_mon0 = (dow_sun0 + 6) % 7; // 0=Mon..6=Sun
            push(out, &format!("{:02}", (ordinal as i64 - 1 - dow_mon0 as i64 + 7) / 7));
        }
        b'x' => expand(out, b"m/d/y"),
        b'X' => expand(out, b"H:M:S"),
        b'y' => push(out, &format!("{:02}", year.rem_euclid(100))),
        b'Y' => push(out, &format!("{year}")),
        b'z' => push(out, "+0000"), // UTC scope
        b'Z' => push(out, "GMT"),
        b'%' => out.push(b'%'),
        other => out.push(other),
    }
}

/// Format `epoch` (Unix seconds) per a `strftime()` format string, shifted
/// by `off` seconds into the rendering zone (`%s` stays the real epoch). A
/// `%` starts a conversion (the following byte selects it); a trailing `%`
/// is emitted literally. Non-`%` bytes pass through.
fn format_strftime(epoch: i64, fmt: &[u8], off: i64) -> Vec<u8> {
    let dt = match OffsetDateTime::from_unix_timestamp(epoch.saturating_add(off)) {
        Ok(dt) => dt,
        Err(_) => return Vec::new(),
    };
    let mut out = Vec::with_capacity(fmt.len() * 2);
    let mut i = 0;
    while i < fmt.len() {
        if fmt[i] == b'%' {
            if i + 1 < fmt.len() {
                strftime_char(&mut out, fmt[i + 1], &dt, epoch);
                i += 2;
            } else {
                out.push(b'%');
                i += 1;
            }
        } else {
            out.push(fmt[i]);
            i += 1;
        }
    }
    out
}

/// `strftime(string $format, ?int $timestamp = null): string|false` — legacy
/// C-library date formatting. Deprecated since 8.1. phpr is UTC-only, so this is
/// identical to [`gmstrftime`]. An empty result (PHP returns `false` when the C
/// library produces nothing) is reported as `false`.
pub fn strftime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    strftime_impl(args, ctx, "strftime")
}

/// `gmstrftime(string $format, ?int $timestamp = null): string|false` — the UTC
/// variant of [`strftime`]; identical here (UTC scope). Deprecated since 8.1.
pub fn gmstrftime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    strftime_impl(args, ctx, "gmstrftime")
}

fn strftime_impl(args: &[Zval], ctx: &mut Ctx, fname: &str) -> Result<Zval, PhpError> {
    ctx.diags.push(php_types::Diag::Deprecated(format!(
        "Function {fname}() is deprecated since 8.1, use IntlDateFormatter::format() instead"
    )));
    let fmt = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::ArgumentCountError(format!("{fname}() expects at least 1 argument, 0 given"))
        })?,
        ctx.diags,
    );
    // PHP: an empty format string returns false.
    if fmt.as_bytes().is_empty() {
        return Ok(Zval::Bool(false));
    }
    let epoch = match args.get(1) {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    // gmstrftime renders UTC; strftime renders the default timezone.
    let off = if fname == "strftime" { zone_view(&default_zone(), epoch).off } else { 0 };
    let out = format_strftime(epoch, fmt.as_bytes(), off);
    // The C library yields nothing (e.g. the buffer stays empty) → PHP false.
    if out.is_empty() {
        return Ok(Zval::Bool(false));
    }
    Ok(Zval::Str(PhpStr::new(out)))
}

/// `idate(string $format, ?int $timestamp = null): int|false` — a single numeric
/// date token as an integer (`php_idate`). A format that is not exactly one
/// character warns "idate format is one char" and returns false; a token outside
/// the numeric set warns "Unrecognized date format token" and returns false.
/// Every idate token renders as a numeric `date()` field, so this reuses
/// [`format_php`] and parses the digits.
pub fn idate(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let fmt = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::ArgumentCountError("idate() expects at least 1 argument, 0 given".to_string())
        })?,
        ctx.diags,
    );
    if fmt.len() != 1 {
        ctx.diags
            .push(php_types::Diag::Warning("idate(): idate format is one char".to_string()));
        return Ok(Zval::Bool(false));
    }
    let c = fmt.as_bytes()[0];
    // The numeric tokens `php_idate` recognises; anything else is "unrecognized".
    const VALID: &[u8] = b"djNwzWmntLyYoBghHGisIZU";
    if !VALID.contains(&c) {
        ctx.diags.push(php_types::Diag::Warning(
            "idate(): Unrecognized date format token".to_string(),
        ));
        return Ok(Zval::Bool(false));
    }
    let epoch = match args.get(1) {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    let s = format_php(epoch, &[c], false);
    let n = std::str::from_utf8(&s)
        .ok()
        .and_then(|t| t.trim().parse::<i64>().ok())
        .unwrap_or(0);
    Ok(Zval::Long(n))
}

/// PHP's legacy two-digit-year fixup for `mktime`: 0..69 → 2000..2069,
/// 70..100 → 1970..2000. Other values pass through unchanged.
fn fixup_two_digit_year(year: i64) -> i64 {
    if (0..=69).contains(&year) {
        year + 2000
    } else if (70..=100).contains(&year) {
        year + 1900
    } else {
        year
    }
}

/// Build a UTC Unix timestamp from civil components, normalizing every overflow
/// the PHP way: out-of-range months carry into the year, then any day/hour/
/// minute/second offset is added as a plain duration (so day 0 → previous
/// month's last day, hour 25 → next day +1h, etc.). `None` if the resulting
/// year is out of the representable range.
fn civil_to_epoch(
    year: i64,
    month: i64,
    day: i64,
    hour: i64,
    minute: i64,
    second: i64,
) -> Option<i64> {
    // Normalize month into 1..=12 with a year carry.
    let total = year.checked_mul(12)?.checked_add(month - 1)?;
    let y = i32::try_from(total.div_euclid(12)).ok()?;
    let m = u8::try_from(total.rem_euclid(12) + 1).ok()?;
    let base = Date::from_calendar_date(y, Month::try_from(m).ok()?, 1)
        .ok()?
        .midnight()
        .assume_utc()
        .unix_timestamp();
    Some(base + (day - 1) * 86_400 + hour * 3_600 + minute * 60 + second)
}

/// Nth int argument, defaulting to `default` when omitted or null.
fn int_arg_or(args: &[Zval], i: usize, default: i64, ctx: &mut Ctx) -> i64 {
    match args.get(i) {
        None | Some(Zval::Null) => default,
        Some(v) => convert::to_long_cast(v, ctx.diags),
    }
}

/// `mktime(?int $hour, ?int $minute, ?int $second, ?int $month, ?int $day,
/// ?int $year)`. Components are wall-clock values in the default timezone;
/// omitted trailing ones default to the current local time — those paths
/// read the real clock and are not differential-tested (D-DT5).
pub fn mktime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let zr = default_zone();
    let now_ts = now_epoch();
    let now = match OffsetDateTime::from_unix_timestamp(
        now_ts.saturating_add(zone_view(&zr, now_ts).off),
    ) {
        Ok(dt) => dt,
        Err(_) => return Ok(Zval::Bool(false)),
    };
    let hour = int_arg_or(args, 0, now.hour() as i64, ctx);
    let minute = int_arg_or(args, 1, now.minute() as i64, ctx);
    let second = int_arg_or(args, 2, now.second() as i64, ctx);
    let month = int_arg_or(args, 3, u8::from(now.month()) as i64, ctx);
    let day = int_arg_or(args, 4, now.day() as i64, ctx);
    let year = fixup_two_digit_year(int_arg_or(args, 5, now.year() as i64, ctx));
    match civil_to_epoch(year, month, day, hour, minute, second) {
        Some(wall) => Ok(Zval::Long(crate::date_pbf::wall_to_epoch_dst(&zr, wall, Some(crate::date_pbf::dst_at(&zr, now_ts))))),
        None => Ok(Zval::Bool(false)),
    }
}

/// `gmmktime(...)`: like [`mktime`] but the components are UTC, whatever the
/// default timezone.
pub fn gmmktime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let now = OffsetDateTime::now_utc();
    let hour = int_arg_or(args, 0, now.hour() as i64, ctx);
    let minute = int_arg_or(args, 1, now.minute() as i64, ctx);
    let second = int_arg_or(args, 2, now.second() as i64, ctx);
    let month = int_arg_or(args, 3, u8::from(now.month()) as i64, ctx);
    let day = int_arg_or(args, 4, now.day() as i64, ctx);
    let year = fixup_two_digit_year(int_arg_or(args, 5, now.year() as i64, ctx));
    match civil_to_epoch(year, month, day, hour, minute, second) {
        Some(ts) => Ok(Zval::Long(ts)),
        None => Ok(Zval::Bool(false)),
    }
}

/// `checkdate(int $month, int $day, int $year)`: true for a valid Gregorian
/// date with `1 <= month <= 12`, `1 <= year <= 32767`, and a day within the
/// month's length.
pub fn checkdate(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let month = convert::to_long_cast(
        args.first().ok_or_else(|| {
            PhpError::ArgumentCountError("checkdate() expects exactly 3 arguments, 0 given".to_string())
        })?,
        ctx.diags,
    );
    let day = convert::to_long_cast(
        args.get(1).ok_or_else(|| {
            PhpError::ArgumentCountError("checkdate() expects exactly 3 arguments, 1 given".to_string())
        })?,
        ctx.diags,
    );
    let year = convert::to_long_cast(
        args.get(2).ok_or_else(|| {
            PhpError::ArgumentCountError("checkdate() expects exactly 3 arguments, 2 given".to_string())
        })?,
        ctx.diags,
    );
    let ok = (1..=12).contains(&month)
        && (1..=32767).contains(&year)
        && day >= 1
        && day <= days_in_month(year as i32, month as u8) as i64;
    Ok(Zval::Bool(ok))
}

/// Textual date formats (`strtotime`): the HTTP/cookie family —
/// `[DayName[,]] dd[- ]MonthName[- ](YYYY|YY) [HH:MM[:SS]] [GMT|UTC|Z|±HH[:]MM]`
/// (case-insensitive names; `Fri, 20-May-2011 15:25:52 GMT`,
/// `Tuesday, 08-Feb-94 14:15:29 GMT`, `20 May 2011`). Oracle-pinned rules: a
/// missing time is midnight; a two-digit year is 20YY below 70, 19YY from 70;
/// a day-name that disagrees with the date pushes it FORWARD to the next such
/// weekday. Named zones beyond the zero-offset ones (CEST, EST, …) would need
/// timelib's table and stay a parse failure. Returns the WALL time plus the
/// zone the string itself carried, if any (same contract as
/// [`parse_absolute`]).
fn parse_textual(s: &str) -> Option<(i64, Option<StrZone>)> {
    const DAYS: [&str; 7] =
        ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];
    const MONTHS: [&str; 12] = [
        "january", "february", "march", "april", "may", "june", "july", "august", "september",
        "october", "november", "december",
    ];
    // Normalise the date core's dashes to spaces (`20-May-2011` → `20 May
    // 2011`): only a dash TOUCHING a letter splits, so numeric offsets
    // (`-0500`) survive.
    let bytes = s.as_bytes();
    let mut norm = String::with_capacity(s.len());
    for (i, &c) in bytes.iter().enumerate() {
        let prev_alpha = i > 0 && bytes[i - 1].is_ascii_alphabetic();
        let next_alpha = bytes.get(i + 1).is_some_and(|n| n.is_ascii_alphabetic());
        if c == b'-' && (prev_alpha || next_alpha) {
            norm.push(' ');
        } else {
            norm.push(c as char);
        }
    }
    let mut toks: Vec<&str> = norm.split_whitespace().collect();
    if toks.is_empty() {
        return None;
    }
    // Optional leading day name (with or without a trailing comma).
    let mut want_dow: Option<i64> = None;
    {
        let head = toks[0].trim_end_matches(',').to_ascii_lowercase();
        if let Some(d) = DAYS.iter().position(|n| head == n[..3] || head == **n) {
            want_dow = Some(d as i64);
            toks.remove(0);
        }
    }
    // A day number may carry an ordinal suffix and/or a trailing comma
    // (timelib datetextual: "May 4th, 2008", "June 12, 2008").
    let day_number = |tok: &str| -> Option<i64> {
        let t = tok.trim_end_matches(',');
        let ndigits = t.bytes().take_while(u8::is_ascii_digit).count();
        if ndigits == 0 {
            return None;
        }
        let suffix = t[ndigits..].to_ascii_lowercase();
        if !(suffix.is_empty() || matches!(suffix.as_str(), "st" | "nd" | "rd" | "th")) {
            return None;
        }
        t[..ndigits].parse().ok()
    };
    let month_of = |tok: &str| -> Option<i64> {
        let l = tok.to_ascii_lowercase();
        MONTHS.iter().position(|m| l == m[..3] || l == **m).map(|p| p as i64 + 1)
    };
    // Both timelib orders route here: `dd MonthName YYYY` (HTTP/cookie) and
    // `MonthName dd[,] YYYY` (US textual).
    if toks.len() < 3 {
        return None;
    }
    let (day, month) = if let Some(m) = month_of(toks[1]) {
        (day_number(toks[0])?, m)
    } else {
        let m = month_of(toks[0])?;
        let d = day_number(toks[1])?;
        // Keep "May 2028" (month + year, no day) for the relative parser.
        if !(1..=31).contains(&d) {
            return None;
        }
        (d, m)
    };
    let yraw = toks[2];
    if !yraw.bytes().all(|b| b.is_ascii_digit()) {
        return None;
    }
    let mut year: i64 = yraw.parse().ok()?;
    if yraw.len() <= 2 {
        year = if year < 70 { 2000 + year } else { 1900 + year };
    }
    let mut i = 3;
    // Optional `HH:MM[:SS]` (absent → midnight, unlike date-from-format).
    let (mut h, mut mi, mut sec) = (0i64, 0i64, 0i64);
    if let Some(t) = toks.get(i) {
        if t.contains(':') {
            let mut p = t.split(':');
            h = p.next()?.parse().ok()?;
            mi = p.next()?.parse().ok()?;
            sec = match p.next() {
                Some(x) => x.parse().ok()?,
                None => 0,
            };
            if p.next().is_some() {
                return None;
            }
            i += 1;
        }
    }
    // Optional zone: zero-offset names or a numeric correction.
    let mut zone: Option<StrZone> = None;
    if let Some(t) = toks.get(i) {
        match t.to_ascii_uppercase().as_str() {
            up @ ("UTC" | "GMT" | "Z") => {
                zone = Some(StrZone { off: 0, label: up.to_string() })
            }
            z if z.starts_with('+') || z.starts_with('-') => {
                let sign = if z.starts_with('-') { -1 } else { 1 };
                let digits: String = z[1..].chars().filter(|c| *c != ':').collect();
                let (oh, om) = match digits.len() {
                    2 => (digits.parse::<i64>().ok()?, 0),
                    4 => (
                        digits[..2].parse::<i64>().ok()?,
                        digits[2..].parse::<i64>().ok()?,
                    ),
                    _ => return None,
                };
                zone = Some(str_zone_from_offset(sign, oh, om));
            }
            _ => return None,
        }
        i += 1;
    }
    if toks.get(i).is_some() {
        return None;
    }
    let mut base = civil_to_epoch(year, month, day, h, mi, sec)?;
    // A disagreeing day-name pushes the date forward (same rule as the
    // date-from-format `D`/`l` specifiers, oracle-pinned).
    if let Some(want) = want_dow {
        let days = base.div_euclid(86400);
        let dow = (days + 4).rem_euclid(7);
        base += (want - dow).rem_euclid(7) * 86400;
    }
    Some((base, zone))
}

/// Parse an absolute date string in the supported subset: `Y-m-d` or `Y/m/d`,
/// optionally followed by ` `/`T` and `H:i[:s]`. Returns the WALL-clock time
/// (civil fields packed as if UTC) plus the timezone carried by the string
/// itself, if any — the caller anchors wall times without one in the
/// prevailing zone.
/// A standalone `H:i[:s]` time-of-day token (both fields two digits, hour may
/// be one). Fractions/am-pm/zone suffixes stay out — those routes go through
/// parse_absolute with a date.
fn parse_bare_time(s: &str) -> Option<(i64, i64, i64)> {
    let parts: Vec<&str> = s.split(':').collect();
    if !(2..=3).contains(&parts.len())
        || parts.iter().any(|p| p.is_empty() || !p.bytes().all(|b| b.is_ascii_digit()))
        || parts[0].len() > 2
        || parts[1].len() != 2
    {
        return None;
    }
    let h: i64 = parts[0].parse().ok()?;
    let mi: i64 = parts[1].parse().ok()?;
    let s2: i64 = if parts.len() == 3 {
        if parts[2].len() != 2 {
            return None;
        }
        parts[2].parse().ok()?
    } else {
        0
    };
    if !(0..=24).contains(&h) || mi > 59 || s2 > 59 {
        return None;
    }
    Some((h, mi, s2))
}

fn parse_absolute(s: &str) -> Option<(i64, Option<StrZone>)> {
    // The ISO-8601 `T` separator only counts between digits — a blanket
    // replace would shred a trailing timezone NAME ("UTC" → "U C").
    let mut s = s.to_string();
    let b = s.clone().into_bytes();
    if let Some(p) = b
        .windows(3)
        .position(|w| w[0].is_ascii_digit() && w[1] == b'T' && w[2].is_ascii_digit())
    {
        s.replace_range(p + 1..p + 2, " ");
    }
    let mut parts = s.split_whitespace();
    let date = parts.next()?;
    let time = parts.next();
    // Optional third token: a timezone name (`… 15:58:59.123456 UTC`) or an
    // explicit offset. Only the zero-offset names are modelled; an unknown
    // name stays a parse failure.
    let mut name_zone: Option<StrZone> = None;
    if let Some(tzn) = parts.next() {
        match tzn.to_ascii_uppercase().as_str() {
            up @ ("UTC" | "GMT" | "Z") => {
                name_zone = Some(StrZone { off: 0, label: up.to_string() })
            }
            t if t.starts_with('+') || t.starts_with('-') => {
                let sign = if t.starts_with('-') { -1 } else { 1 };
                let digits: String = t[1..].chars().filter(|c| *c != ':').collect();
                let (h, m) = match digits.len() {
                    2 => (digits.parse::<i64>().ok()?, 0),
                    4 => (digits[..2].parse::<i64>().ok()?, digits[2..].parse::<i64>().ok()?),
                    _ => return None,
                };
                name_zone = Some(str_zone_from_offset(sign, h, m));
            }
            _ => return None,
        }
    }
    if parts.next().is_some() {
        return None;
    }
    // timelib "datenocolon": a bare 8-digit YYYYMMDD date token (what IPTC
    // 2#055 carries into WordPress' wp_read_image_metadata).
    let (year, month, day): (i64, i64, i64) =
        if date.len() == 8 && date.bytes().all(|b| b.is_ascii_digit()) {
            let y: i64 = date[..4].parse().ok()?;
            let m: i64 = date[4..6].parse().ok()?;
            let d: i64 = date[6..8].parse().ok()?;
            if !(1..=12).contains(&m) || !(1..=31).contains(&d) {
                return None;
            }
            (y, m, d)
        } else {
            let sep = if date.contains('-') {
                '-'
            } else if date.contains('/') {
                '/'
            } else {
                return None;
            };
            let groups: Vec<&str> = date.split(sep).collect();
            if groups.len() != 3
                || groups.iter().any(|g| g.is_empty() || !g.bytes().all(|b| b.is_ascii_digit()))
            {
                return None;
            }
            // timelib's `-`/`/` disambiguation (WP-17, mysql_to_rfc3339): a
            // 4-digit FIRST group is Y-m-d; else a 4-digit LAST group is d-m-Y
            // (dashes) or m/d/Y (slashes, American); else Y-m-d, with a
            // 2-digit year remapped 00-69 → 2000s, 70-99 → 1900s
            // (oracle: "69-01-01" → 2069, "70-01-01" → 1970).
            let (year, month, day): (i64, i64, i64) = if groups[0].len() == 4 {
                (groups[0].parse().ok()?, groups[1].parse().ok()?, groups[2].parse().ok()?)
            } else if groups[2].len() == 4 {
                let y = groups[2].parse().ok()?;
                if sep == '/' {
                    (y, groups[0].parse().ok()?, groups[1].parse().ok()?)
                } else {
                    (y, groups[1].parse().ok()?, groups[0].parse().ok()?)
                }
            } else {
                let mut y: i64 = groups[0].parse().ok()?;
                if groups[0].len() <= 2 {
                    y += if y <= 69 { 2000 } else { 1900 };
                }
                (y, groups[1].parse().ok()?, groups[2].parse().ok()?)
            };
            // timelib's date patterns cap the FIELDS (mm 0-12, dd 0-31) but
            // still normalise overflow inside them ('2020-02-31' → Mar 2);
            // '2020-12-41' must be a parse error, not a wrap.
            if !(0..=12).contains(&month) || !(0..=31).contains(&day) {
                return None;
            }
            (year, month, day)
        };
    let (mut hour, mut min, mut sec) = (0i64, 0i64, 0i64);
    let mut time_zone: Option<StrZone> = None;
    if let Some(t) = time {
        // Split off a trailing ISO-8601 timezone (`Z`, `+HH:MM`, `-HHMM`,
        // `+HH`): the epoch is the civil time minus the offset.
        let mut t = t;
        if let Some(stripped) = t.strip_suffix('Z').or_else(|| t.strip_suffix('z')) {
            t = stripped;
            time_zone = Some(StrZone { off: 0, label: "Z".to_string() });
        } else if let Some(pos) = t.rfind(['+', '-']) {
            if pos > 0 {
                let (body, tzs) = t.split_at(pos);
                let sign = if tzs.starts_with('-') { -1 } else { 1 };
                let digits: String = tzs[1..].chars().filter(|c| *c != ':').collect();
                let (h, m) = match digits.len() {
                    2 => (digits.parse::<i64>().ok()?, 0),
                    4 => (digits[..2].parse::<i64>().ok()?, digits[2..].parse::<i64>().ok()?),
                    _ => return None,
                };
                time_zone = Some(str_zone_from_offset(sign, h, m));
                t = body;
            }
        }
        if t.len() == 6 && t.bytes().all(|b| b.is_ascii_digit()) {
            // timelib "timenocolon": HHMMSS (IPTC 2#060, e.g. "101112+0000" —
            // the offset suffix was already split off above).
            hour = t[..2].parse().ok()?;
            min = t[2..4].parse().ok()?;
            sec = t[4..6].parse().ok()?;
        } else {
            let mut tp = t.split(':');
            hour = tp.next()?.parse().ok()?;
            min = tp.next()?.parse().ok()?;
            sec = match tp.next() {
                // Fractional seconds are accepted and truncated (PHP returns an
                // integer epoch).
                Some(x) => x.split('.').next()?.parse().ok()?,
                None => 0,
            };
            if tp.next().is_some() {
                return None;
            }
        }
        // timelib hh caps at 24, mm/ss at 59 ('2012-01-01 25:00' errors).
        if !(0..=24).contains(&hour) || !(0..=59).contains(&min) || !(0..=59).contains(&sec) {
            return None;
        }
    }
    // A standalone zone token wins over a time-suffix one (parity with the
    // pre-refactor override order).
    let zone = name_zone.or(time_zone);
    Some((civil_to_epoch(year, month, day, hour, min, sec)?, zone))
}

/// Tokenize a relative expression (`[+-]N unit ...`, possibly repeated) into
/// accumulated component deltas `(years, months, days, hours, minutes,
/// seconds)`. Units: second(s)/sec, minute(s)/min, hour(s), day(s), week(s),
/// month(s), year(s); weeks fold into days, months/years stay separate (their
/// calendar-aware application happens in the caller). `None` if any token is
/// unrecognized or nothing applied.
fn accumulate_relative(s: &str) -> Option<(i64, i64, i64, i64, i64, i64)> {
    let (mut dy, mut dmo, mut dd, mut dh, mut dmi, mut ds) = (0i64, 0i64, 0i64, 0i64, 0i64, 0i64);
    let mut applied = false;
    let mut tokens = s.split_whitespace();
    while let Some(num_tok) = tokens.next() {
        let n: i64 = num_tok.parse().ok()?;
        let unit = tokens.next()?;
        match unit {
            "sec" | "secs" | "second" | "seconds" => ds += n,
            "min" | "mins" | "minute" | "minutes" => dmi += n,
            "hour" | "hours" => dh += n,
            "day" | "days" => dd += n,
            "week" | "weeks" => dd += n * 7,
            "month" | "months" => dmo += n,
            "year" | "years" => dy += n,
            _ => return None,
        }
        applied = true;
    }
    applied.then_some((dy, dmo, dd, dh, dmi, ds))
}

/// How a weekday name snaps the date: bare "monday" lands on the target
/// weekday going forward, today included; "next monday" strictly forward
/// (+7 when already there); "last friday" strictly backward (-7 when there).
#[derive(Clone, Copy)]
enum WeekdayMode {
    Bare,
    /// Bare name inverted by "ago": backward, today included.
    BareBack,
    Next,
    Last,
}

/// A parsed relative expression: the six component deltas plus timelib's
/// side effects — time-of-day reset (keywords/date words), month/year
/// overrides (month names), weekday snap, `first/last day of` modifiers.
#[derive(Default)]
struct RelExpr {
    dy: i64,
    dmo: i64,
    dd: i64,
    dh: i64,
    dmi: i64,
    ds: i64,
    set_year: Option<i64>,
    set_month: Option<i64>,
    set_day: Option<i64>,
    set_time: Option<(i64, i64, i64)>,
    weekday: Option<(i64, WeekdayMode)>,
    /// timelib's special "week" text form (`next|last|this week`): jump to the
    /// MONDAY of the current week, then `n` weeks over, preserving the time —
    /// unlike the numeric `+2 weeks`, which is a plain day delta.
    week_of: Option<i64>,
    first_day: bool,
    last_day: bool,
    /// `<nth|last> <weekday> of` (timelib DAY_OF_WEEK_IN_MONTH): (n, weekday), n = -1 for last.
    dow_of: Option<(i64, i64)>,
    /// `±N weekday(s)` (timelib SPECIAL_WEEKDAY), applied after every other delta.
    weekdays: Option<i64>,
}

/// Fold `n × unit` into the deltas; `false` for an unknown unit.
fn apply_unit(r: &mut RelExpr, unit: &str, n: i64) -> bool {
    match unit {
        "sec" | "secs" | "second" | "seconds" => r.ds += n,
        "min" | "mins" | "minute" | "minutes" => r.dmi += n,
        "hour" | "hours" => r.dh += n,
        "day" | "days" => r.dd += n,
        "week" | "weeks" => r.dd += n * 7,
        "fortnight" | "fortnights" => r.dd += n * 14,
        "month" | "months" => r.dmo += n,
        "year" | "years" => r.dy += n,
        "weekday" | "weekdays" => r.weekdays = Some(r.weekdays.unwrap_or(0) + n),
        _ => return false,
    }
    true
}

/// Weekday name (full or 3-letter) → 0=Sunday..6=Saturday.
fn weekday_index(t: &str) -> Option<i64> {
    Some(match t {
        "sunday" | "sun" => 0,
        "monday" | "mon" => 1,
        "tuesday" | "tue" | "tues" => 2,
        "wednesday" | "wed" => 3,
        "thursday" | "thu" | "thur" | "thurs" => 4,
        "friday" | "fri" => 5,
        "saturday" | "sat" => 6,
        _ => return None,
    })
}

/// Month name (full or 3-letter) → 1..=12.
fn month_name_index(t: &str) -> Option<i64> {
    Some(match t {
        "january" | "jan" => 1,
        "february" | "feb" => 2,
        "march" | "mar" => 3,
        "april" | "apr" => 4,
        "may" => 5,
        "june" | "jun" => 6,
        "july" | "jul" => 7,
        "august" | "aug" => 8,
        "september" | "sep" | "sept" => 9,
        "october" | "oct" => 10,
        "november" | "nov" => 11,
        "december" | "dec" => 12,
        _ => return None,
    })
}

/// Split a token at digit/letter boundaries so timelib's fused forms
/// (`-1day`, `62seconds`) tokenize like their spaced spellings; a leading
/// sign stays glued to its number.
fn split_fused(tok: &str, out: &mut Vec<String>) {
    let mut cur = String::new();
    let mut cur_alpha = false;
    for c in tok.chars() {
        let alpha = c.is_ascii_alphabetic();
        if !cur.is_empty() && alpha != cur_alpha {
            out.push(std::mem::take(&mut cur));
        }
        cur_alpha = alpha;
        cur.push(c);
    }
    if !cur.is_empty() {
        out.push(cur);
    }
}

/// Parse the relative-expression grammar subset (timelib): unit deltas
/// (spaced or fused), `ago`, day keywords (today/midnight/noon/tomorrow/
/// yesterday), `next|last|this|previous <unit|weekday>`, bare weekday and
/// month names (with optional year), `first|last day of`. `None` when any
/// token falls outside the modelled subset (→ strtotime false, like the
/// oracle on a typo).
fn parse_rel_expr(s: &str) -> Option<RelExpr> {
    let mut toks: Vec<String> = Vec::new();
    for t in s.split_whitespace() {
        split_fused(t.trim_matches(','), &mut toks);
    }
    let mut r = RelExpr::default();
    let mut applied = false;
    let mut i = 0;
    while i < toks.len() {
        let t = toks[i].as_str();
        let next_is = |off: usize, w: &str| toks.get(i + off).map(|x| x == w).unwrap_or(false);
        match t {
            "now" => {}
            "today" | "midnight" => r.set_time = Some((0, 0, 0)),
            "noon" => r.set_time = Some((12, 0, 0)),
            "tomorrow" => {
                r.dd += 1;
                r.set_time = Some((0, 0, 0));
            }
            "yesterday" => {
                r.dd -= 1;
                r.set_time = Some((0, 0, 0));
            }
            // "ago" negates everything accumulated so far ("2 days ago"),
            // weekday direction included ("saturday ago" = backward search).
            "ago" => {
                (r.dy, r.dmo, r.dd, r.dh, r.dmi, r.ds) =
                    (-r.dy, -r.dmo, -r.dd, -r.dh, -r.dmi, -r.ds);
                r.weekday = r.weekday.map(|(w, mode)| {
                    let flipped = match mode {
                        WeekdayMode::Bare => WeekdayMode::BareBack,
                        WeekdayMode::BareBack => WeekdayMode::Bare,
                        WeekdayMode::Next => WeekdayMode::Last,
                        WeekdayMode::Last => WeekdayMode::Next,
                    };
                    (w, flipped)
                });
                r.weekdays = r.weekdays.map(|n| -n);
            }
            "first" | "last" if next_is(1, "day") && next_is(2, "of") => {
                if t == "first" {
                    r.first_day = true;
                } else {
                    r.last_day = true;
                }
                i += 2;
            }
            _ if crate::date_weekdays::ordinal(t).is_some() && toks.get(i + 1).and_then(|w| weekday_index(w)).is_some() && next_is(2, "of") => {
                r.dow_of = Some((crate::date_weekdays::ordinal(t)?, weekday_index(&toks[i + 1])?));
                r.set_time = Some((0, 0, 0));
                i += 2;
            }
            "next" | "last" | "this" | "previous" => {
                let unit = toks.get(i + 1)?.as_str();
                if let Some(w) = weekday_index(unit) {
                    let mode = match t {
                        "next" => WeekdayMode::Next,
                        "this" => WeekdayMode::Bare,
                        _ => WeekdayMode::Last,
                    };
                    r.weekday = Some((w, mode));
                    r.set_time = Some((0, 0, 0));
                } else {
                    let n = match t {
                        "next" => 1,
                        "this" => 0,
                        _ => -1,
                    };
                    if unit == "week" {
                        // Text form: Monday-of-week jump, time preserved.
                        r.week_of = Some(n);
                    } else if !apply_unit(&mut r, unit, n) {
                        return None;
                    } else if unit.starts_with("weekday") {
                        r.set_time = Some((0, 0, 0)); // text form: TIMELIB_TIME_PART_DONT_KEEP
                    }
                }
                i += 1;
            }
            // A time-of-day inside a relative expression ("next Sunday 1pm",
            // "yesterday 08:15", "next Sunday 13:45:10"): timelib applies
            // tokens left-to-right, so a time AFTER a weekday overrides its
            // midnight reset while "3pm tomorrow" still ends at midnight
            // (oracle-pinned, WP-18 wpCommunityEvents). Meridian arrives as
            // its own token ("pm") because split_fused cuts digit/letter
            // boundaries; a meridian hour outside 1..=12 or a 24h hour above
            // 23 is a parse failure ("next Sunday 27:00" → false).
            _ if t.contains(':') && t.bytes().all(|b| b.is_ascii_digit() || b == b':') => {
                let mut parts = t.split(':');
                let hp = parts.next()?;
                let mp = parts.next()?;
                let sp = parts.next();
                if parts.next().is_some() {
                    return None;
                }
                let num = |p: &str| -> Option<i64> {
                    ((1..=2).contains(&p.len())).then(|| p.parse().ok())?
                };
                let mut h = num(hp)?;
                let m = num(mp).filter(|&m| m < 60)?;
                let s = match sp {
                    Some(p) => num(p).filter(|&s| s < 60)?,
                    None => 0,
                };
                match toks.get(i + 1).map(|x| x.as_str()) {
                    Some("am") | Some("pm") if !(1..=12).contains(&h) => return None,
                    Some("am") => {
                        if h == 12 {
                            h = 0;
                        }
                        i += 1;
                    }
                    Some("pm") => {
                        if h != 12 {
                            h += 12;
                        }
                        i += 1;
                    }
                    _ if h > 23 => return None,
                    _ => {}
                }
                r.set_time = Some((h, m, s));
            }
            _ if weekday_index(t).is_some() => {
                r.weekday = Some((weekday_index(t)?, WeekdayMode::Bare));
                r.set_time = Some((0, 0, 0));
            }
            _ if month_name_index(t).is_some() => {
                r.set_month = month_name_index(t);
                // A month name is an absolute date element: time resets to
                // midnight (timelib) unless a later token sets it again.
                r.set_time.get_or_insert((0, 0, 0));
                // Optional day right after, with timelib's ordinal suffix —
                // split_fused has already cut "21st" into "21" + "st", so the
                // suffix arrives as its own token to swallow.
                if let Some(d) = toks
                    .get(i + 1)
                    .filter(|t| (1..=2).contains(&t.len()) && t.bytes().all(|b| b.is_ascii_digit()))
                    .and_then(|t| t.parse::<i64>().ok())
                    .filter(|d| (1..=31).contains(d))
                {
                    r.set_day = Some(d);
                    i += 1;
                    if toks
                        .get(i + 1)
                        .is_some_and(|t| matches!(t.to_ascii_lowercase().as_str(), "st" | "nd" | "rd" | "th"))
                    {
                        i += 1;
                    }
                }
                // Optional plain year right after ("January 2027", "June 21 2027").
                if let Some(y) = toks
                    .get(i + 1)
                    .filter(|y| y.len() == 4 && y.bytes().all(|b| b.is_ascii_digit()))
                    .and_then(|y| y.parse::<i64>().ok())
                {
                    r.set_year = Some(y);
                    i += 1;
                    // "May 2028" is a dated form: the unspecified day resets
                    // to 1 (bare "May" instead keeps today's day-of-month).
                    r.set_day.get_or_insert(1);
                }
            }
            _ => {
                // timelib relnumber is `[+-]* [ \t]* [0-9]+`: a run of signs
                // (each `-` flips) may stand apart from its digits — `+ 1
                // hour` and `--2 hours` both parse; the digits themselves
                // must then be unsigned (`+ -2 hours` is false).
                let signs = t.bytes().take_while(|b| matches!(b, b'+' | b'-')).count();
                let neg = t.bytes().take(signs).filter(|&b| b == b'-').count() % 2 == 1;
                let digits = &t[signs..];
                let (num_tok, extra) = if digits.is_empty() && signs > 0 {
                    (toks.get(i + 1)?.as_str(), 1)
                } else {
                    (digits, 0)
                };
                if !num_tok.bytes().all(|b| b.is_ascii_digit()) {
                    return None;
                }
                let n: i64 = num_tok.parse().ok()?;
                let n = if neg { -n } else { n };
                let unit = toks.get(i + 1 + extra)?.as_str();
                // Unsigned hour + meridian ("next Sunday 1pm", "… 1 pm") is a
                // time-of-day, not a relnumber+unit pair.
                if matches!(unit, "am" | "pm") && signs == 0 {
                    if !(1..=12).contains(&n) {
                        return None;
                    }
                    let h = match unit {
                        "am" => {
                            if n == 12 {
                                0
                            } else {
                                n
                            }
                        }
                        _ => {
                            if n == 12 {
                                n
                            } else {
                                n + 12
                            }
                        }
                    };
                    r.set_time = Some((h, 0, 0));
                    i += 1;
                } else {
                    if !apply_unit(&mut r, unit, n) {
                        return None;
                    }
                    i += 1 + extra;
                }
            }
        }
        applied = true;
        i += 1;
    }
    applied.then_some(r)
}

/// Days in the (possibly overflowed) civil month, after the same
/// month-into-year normalization `civil_to_epoch` does.
fn days_in_civil_month(year: i64, month: i64) -> Option<i64> {
    let total = year.checked_mul(12)?.checked_add(month - 1)?;
    let y = i32::try_from(total.div_euclid(12)).ok()?;
    let m = Month::try_from(u8::try_from(total.rem_euclid(12) + 1).ok()?).ok()?;
    Some(m.length(y) as i64)
}

/// Apply a relative expression to a base epoch, normalizing calendar overflow
/// the PHP way. Application order mirrors timelib: month/year overrides and
/// deltas → `first/last day of` → day delta → weekday snap → time-of-day
/// (reset or preserved) → hour/minute/second deltas.
fn parse_relative(s: &str, base: i64) -> Option<i64> {
    let r = parse_rel_expr(s)?;
    let dt = OffsetDateTime::from_unix_timestamp(base).ok()?;
    let year = r.set_year.unwrap_or(dt.year() as i64) + r.dy;
    let mut month = r.set_month.unwrap_or(u8::from(dt.month()) as i64) + r.dmo;
    let mut day = if let Some((n, w)) = r.dow_of {
        month += i64::from(n < 0); // `last`: from day 1 of the NEXT month
        crate::date_weekdays::nth_weekday_day(civil_to_epoch(year, month, 1, 0, 0, 0)?, n, w)
    } else if r.first_day {
        1
    } else if r.last_day {
        days_in_civil_month(year, month)?
    } else {
        r.set_day.unwrap_or(dt.day() as i64)
    };
    day += r.dd;
    if let Some(n) = r.week_of {
        // Applied BEFORE any weekday adjustment: "monday next week" is the
        // Monday of next week (week jump first, then the — now idle —
        // weekday search), not two jumps ahead.
        let midnight = civil_to_epoch(year, month, day, 0, 0, 0)?;
        let dow = (midnight.div_euclid(86_400) + 4).rem_euclid(7);
        day += n * 7 - (dow + 6).rem_euclid(7);
    }
    if let Some((target, mode)) = r.weekday {
        let midnight = civil_to_epoch(year, month, day, 0, 0, 0)?;
        // 1970-01-01 was a Thursday; 0=Sunday.
        let dow = (midnight.div_euclid(86_400) + 4).rem_euclid(7);
        day += match mode {
            WeekdayMode::Bare => (target - dow).rem_euclid(7),
            // timelib's negated-weekday branch (`d -= 7 - (|weekday| - dow)`,
            // do_adjust_for_weekday): "saturday ago" from Saturday is -7, not
            // 0. Sunday negates to 0 and empirically walks back inclusively.
            WeekdayMode::BareBack if target == 0 => -dow,
            WeekdayMode::BareBack => -(7 - (target - dow)),
            WeekdayMode::Next => (target - dow - 1).rem_euclid(7) + 1,
            WeekdayMode::Last => -((dow - target - 1).rem_euclid(7) + 1),
        };
    }
    let (hour, minute, second) = r.set_time.unwrap_or((
        dt.hour() as i64,
        dt.minute() as i64,
        dt.second() as i64,
    ));
    let t = civil_to_epoch(year, month, day, hour + r.dh, minute + r.dmi, second + r.ds)?;
    Some(r.weekdays.map_or(t, |n| crate::date_weekdays::add_weekdays(t, n)))
}

// --- DateInterval / diff internals (step 34-6) --------------------------------
// These `__`-prefixed builtins back the DateInterval / DateTime::diff prelude
// classes; user code normally uses the OOP API.

/// Civil components (year, month, day, hour, minute, second) of a UTC epoch.
fn decompose(epoch: i64) -> Option<(i64, i64, i64, i64, i64, i64)> {
    let dt = OffsetDateTime::from_unix_timestamp(epoch).ok()?;
    Some((
        dt.year() as i64,
        u8::from(dt.month()) as i64,
        dt.day() as i64,
        dt.hour() as i64,
        dt.minute() as i64,
        dt.second() as i64,
    ))
}

/// Days in the month immediately preceding (`by`, `bm`), normalizing `bm`
/// outside 1..=12 into the adjacent year.
fn days_in_prev_month(mut by: i64, mut bm: i64) -> i64 {
    bm -= 1;
    while bm < 1 {
        bm += 12;
        by -= 1;
    }
    while bm > 12 {
        bm -= 12;
        by += 1;
    }
    days_in_month(by as i32, bm as u8) as i64
}

/// `__interval_parse(string $spec)`: parse an ISO 8601 duration
/// `P[nY][nM][nW][nD][T[nH][nM][nS]]` into an array of components (weeks fold
/// into days). Returns `false` on a malformed spec.
pub fn __interval_parse(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let spec = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::Error("__interval_parse() expects 1 argument, 0 given".to_string())
        })?,
        ctx.diags,
    );
    let b = spec.as_bytes();
    let parsed = (|| {
        let rest = b.strip_prefix(b"P")?;
        let (mut y, mut mo, mut d, mut h, mut i, mut s) = (0i64, 0i64, 0i64, 0i64, 0i64, 0i64);
        let mut in_time = false;
        let mut num: Option<i64> = None;
        let mut saw_any = false;
        for &c in rest {
            if c == b'T' {
                if num.is_some() {
                    return None;
                }
                in_time = true;
                continue;
            }
            if c.is_ascii_digit() {
                num = Some(num.unwrap_or(0) * 10 + (c - b'0') as i64);
                continue;
            }
            let n = num.take()?;
            match (in_time, c) {
                (false, b'Y') => y = n,
                (false, b'M') => mo = n,
                (false, b'W') => d += n * 7,
                (false, b'D') => d += n,
                (true, b'H') => h = n,
                (true, b'M') => i = n,
                (true, b'S') => s = n,
                _ => return None,
            }
            saw_any = true;
        }
        if num.is_some() || !saw_any {
            return None;
        }
        Some((y, mo, d, h, i, s))
    })();
    match parsed {
        Some((y, mo, d, h, i, s)) => {
            let mut arr = PhpArray::new();
            arr.insert(Key::from_bytes(b"y"), Zval::Long(y));
            arr.insert(Key::from_bytes(b"m"), Zval::Long(mo));
            arr.insert(Key::from_bytes(b"d"), Zval::Long(d));
            arr.insert(Key::from_bytes(b"h"), Zval::Long(h));
            arr.insert(Key::from_bytes(b"i"), Zval::Long(i));
            arr.insert(Key::from_bytes(b"s"), Zval::Long(s));
            Ok(Zval::Array(Rc::new(arr)))
        }
        None => Ok(Zval::Bool(false)),
    }
}

/// `__interval_from_date_string(string $rel)`: parse a relative expression
/// (`[+-]N unit ...`, the same subset `strtotime` accepts) into an
/// interval-component array `{y,m,d,h,i,s}` — weeks fold into days, months and
/// years stay separate. Backs `date_interval_create_from_date_string` (step 35,
/// D-PD3). Returns `false` when nothing parses.
pub fn __interval_from_date_string(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::Error(
                "__interval_from_date_string() expects 1 argument, 0 given".to_string(),
            )
        })?,
        ctx.diags,
    );
    let lower = String::from_utf8_lossy(raw.as_bytes()).trim().to_ascii_lowercase();
    match accumulate_relative(&lower) {
        Some((y, mo, d, h, i, s)) => {
            let mut arr = PhpArray::new();
            arr.insert(Key::from_bytes(b"y"), Zval::Long(y));
            arr.insert(Key::from_bytes(b"m"), Zval::Long(mo));
            arr.insert(Key::from_bytes(b"d"), Zval::Long(d));
            arr.insert(Key::from_bytes(b"h"), Zval::Long(h));
            arr.insert(Key::from_bytes(b"i"), Zval::Long(i));
            arr.insert(Key::from_bytes(b"s"), Zval::Long(s));
            Ok(Zval::Array(Rc::new(arr)))
        }
        None => Ok(Zval::Bool(false)),
    }
}

/// `__date_diff(int $ts1, int $ts2)`: the calendar difference from `$ts1` to
/// `$ts2` as an array with `y/m/d/h/i/s/invert/days`. `invert` is 1 when
/// `$ts2 < $ts1`; `days` is the absolute total day count. The y/m/d breakdown
/// uses PHP's borrow algorithm (borrowing the preceding month's length, walking
/// the later date backward).
pub fn __date_diff(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let ts1 = convert::to_long_cast(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let ts2 = convert::to_long_cast(args.get(1).unwrap_or(&Zval::Null), ctx.diags);
    let invert = if ts2 < ts1 { 1 } else { 0 };
    let (start, end) = if ts2 < ts1 { (ts2, ts1) } else { (ts1, ts2) };
    let days = (end - start) / 86_400;
    let (sy, smo, sd, sh, si, ss) = decompose(start).unwrap_or((0, 0, 0, 0, 0, 0));
    let (ey, emo, ed, eh, ei, es) = decompose(end).unwrap_or((0, 0, 0, 0, 0, 0));
    let (mut y, mut mo, mut d, mut h, mut i, mut s) =
        (ey - sy, emo - smo, ed - sd, eh - sh, ei - si, es - ss);
    if s < 0 {
        s += 60;
        i -= 1;
    }
    if i < 0 {
        i += 60;
        h -= 1;
    }
    if h < 0 {
        h += 24;
        d -= 1;
    }
    // Borrow whole months (the later date's preceding months) until days >= 0.
    let (mut base_y, mut base_m) = (ey, emo);
    while d < 0 {
        d += days_in_prev_month(base_y, base_m);
        mo -= 1;
        base_m -= 1;
        if base_m < 1 {
            base_m += 12;
            base_y -= 1;
        }
    }
    while mo < 0 {
        mo += 12;
        y -= 1;
    }
    let mut arr = PhpArray::new();
    arr.insert(Key::from_bytes(b"y"), Zval::Long(y));
    arr.insert(Key::from_bytes(b"m"), Zval::Long(mo));
    arr.insert(Key::from_bytes(b"d"), Zval::Long(d));
    arr.insert(Key::from_bytes(b"h"), Zval::Long(h));
    arr.insert(Key::from_bytes(b"i"), Zval::Long(i));
    arr.insert(Key::from_bytes(b"s"), Zval::Long(s));
    arr.insert(Key::from_bytes(b"invert"), Zval::Long(invert));
    arr.insert(Key::from_bytes(b"days"), Zval::Long(days));
    Ok(Zval::Array(Rc::new(arr)))
}

/// `__interval_format(DateInterval $iv, string $format)`: render a DateInterval
/// per its `%`-specifier mini-language, reading the object's public properties.
pub fn __interval_format(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let obj = match args.first() {
        Some(Zval::Object(o)) => o,
        _ => {
            return Err(PhpError::Error(
                "__interval_format(): argument 1 must be a DateInterval".to_string(),
            ))
        }
    };
    let fmt = convert::to_zstr(args.get(1).unwrap_or(&Zval::Null), ctx.diags);
    let b = obj.borrow();
    let geti = |name: &[u8]| -> i64 {
        match b.props.get(name) {
            Some(Zval::Long(n)) => *n,
            _ => 0,
        }
    };
    let (y, m, d, h, i, s, invert) = (
        geti(b"y"),
        geti(b"m"),
        geti(b"d"),
        geti(b"h"),
        geti(b"i"),
        geti(b"s"),
        geti(b"invert"),
    );
    // `days` is either an int total or `false` (built from a spec).
    let days = match b.props.get(b"days") {
        Some(Zval::Long(n)) => Some(*n),
        _ => None,
    };
    let bytes = fmt.as_bytes();
    let mut out = Vec::with_capacity(bytes.len());
    let mut idx = 0;
    while idx < bytes.len() {
        if bytes[idx] != b'%' || idx + 1 >= bytes.len() {
            out.push(bytes[idx]);
            idx += 1;
            continue;
        }
        let spec = bytes[idx + 1];
        idx += 2;
        let push = |out: &mut Vec<u8>, s: String| out.extend_from_slice(s.as_bytes());
        match spec {
            b'Y' => push(&mut out, format!("{y:02}")),
            b'y' => push(&mut out, format!("{y}")),
            b'M' => push(&mut out, format!("{m:02}")),
            b'm' => push(&mut out, format!("{m}")),
            b'D' => push(&mut out, format!("{d:02}")),
            b'd' => push(&mut out, format!("{d}")),
            b'H' => push(&mut out, format!("{h:02}")),
            b'h' => push(&mut out, format!("{h}")),
            b'I' => push(&mut out, format!("{i:02}")),
            b'i' => push(&mut out, format!("{i}")),
            b'S' => push(&mut out, format!("{s:02}")),
            b's' => push(&mut out, format!("{s}")),
            b'F' | b'f' => { let us = match b.props.get(b"f") { Some(Zval::Double(f)) => (f * 1e6).round() as i64, Some(Zval::Long(n)) => n * 1_000_000, _ => 0 }; push(&mut out, if spec == b'F' { format!("{us:06}") } else { format!("{us}") }) } // µs of `f`
            b'a' => match days {
                Some(n) => push(&mut out, format!("{n}")),
                None => out.extend_from_slice(b"(unknown)"),
            },
            b'R' => out.push(if invert != 0 { b'-' } else { b'+' }),
            b'r' => {
                if invert != 0 {
                    out.push(b'-');
                }
            }
            b'%' => out.push(b'%'),
            other => {
                out.push(b'%');
                out.push(other);
            }
        }
    }
    Ok(Zval::Str(PhpStr::new(out)))
}

/// `time()`: the current Unix timestamp. Non-deterministic (reads the real
/// clock); not differential-tested (D-DT5).
pub fn time(_args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(Zval::Long(now_epoch()))
}

/// `microtime($as_float = false)`: the current epoch with microseconds — as the
/// PHP-classic `"0.NNNNNNNN SSSSSSSSSS"` string by default, as a float with
/// `true`. Non-deterministic (reads the real clock); not differential-tested.
pub fn microtime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let d = std::time::SystemTime::now()
        .duration_since(std::time::UNIX_EPOCH)
        .unwrap_or_default();
    let as_float = args.first().map(|v| convert::to_bool(v, ctx.diags)).unwrap_or(false);
    if as_float {
        Ok(Zval::Double(d.as_secs() as f64 + f64::from(d.subsec_micros()) / 1e6))
    } else {
        Ok(Zval::Str(PhpStr::new(
            format!("0.{:08} {}", d.subsec_micros() * 100, d.as_secs()).into_bytes(),
        )))
    }
}

/// `getrusage($mode = 0)`: process resource usage. phpr reads no OS rusage
/// (no libc); consumers (PHPUnit's telemetry) only *delta* the CPU-time fields,
/// so `ru_utime` advances with the process's monotonic elapsed time and every
/// other field is 0, under the full standard key set.
pub fn getrusage(_args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    use std::sync::OnceLock;
    static START: OnceLock<std::time::Instant> = OnceLock::new();
    let start = *START.get_or_init(std::time::Instant::now);
    let d = start.elapsed();
    let mut out = PhpArray::new();
    let mut put = |k: &[u8], v: i64| {
        out.insert(php_types::Key::Str(PhpStr::new(k.to_vec())), Zval::Long(v));
    };
    for k in [
        &b"ru_oublock"[..], b"ru_inblock", b"ru_msgsnd", b"ru_msgrcv", b"ru_maxrss",
        b"ru_ixrss", b"ru_idrss", b"ru_isrss", b"ru_minflt", b"ru_majflt", b"ru_nsignals",
        b"ru_nvcsw", b"ru_nivcsw", b"ru_nswap",
    ] {
        put(k, 0);
    }
    put(b"ru_utime.tv_usec", i64::from(d.subsec_micros()));
    put(b"ru_utime.tv_sec", d.as_secs() as i64);
    put(b"ru_stime.tv_usec", 0);
    put(b"ru_stime.tv_sec", 0);
    Ok(Zval::Array(Rc::new(out)))
}

/// `hrtime($as_number = false)`: a monotonic high-resolution timestamp —
/// `[seconds, nanoseconds]` by default, total nanoseconds as an int with
/// `true`. Anchored to an arbitrary epoch (process start), like PHP's.
pub fn hrtime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    use std::sync::OnceLock;
    static START: OnceLock<std::time::Instant> = OnceLock::new();
    let start = *START.get_or_init(std::time::Instant::now);
    let d = start.elapsed();
    let as_number = args.first().map(|v| convert::to_bool(v, ctx.diags)).unwrap_or(false);
    if as_number {
        Ok(Zval::Long(d.as_nanos() as i64))
    } else {
        let mut out = PhpArray::new();
        let _ = out.append(Zval::Long(d.as_secs() as i64));
        let _ = out.append(Zval::Long(i64::from(d.subsec_nanos())));
        Ok(Zval::Array(Rc::new(out)))
    }
}

/// `date_default_timezone_set(string $timezoneId)`: install the request-wide
/// default zone. An unknown ID leaves the state untouched and notices
/// "Timezone ID '%s' is invalid" (returning `false`), like timelib.
pub fn date_default_timezone_set(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::ArgumentCountError(
                "date_default_timezone_set() expects at least 1 argument, 0 given".to_string(),
            )
        })?,
        ctx.diags,
    );
    let id = String::from_utf8_lossy(raw.as_bytes()).into_owned();
    if php_types::tz::set_default_timezone(&id) {
        Ok(Zval::Bool(true))
    } else {
        ctx.diags.push(php_types::Diag::Notice(format!(
            "date_default_timezone_set(): Timezone ID '{id}' is invalid"
        )));
        Ok(Zval::Bool(false))
    }
}

/// `date_default_timezone_get()`: the request-wide default zone ("UTC" until
/// something sets it).
pub fn date_default_timezone_get(_args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(Zval::Str(PhpStr::new(php_types::tz::default_timezone().into_bytes())))
}

/// `strtotime(string $datetime, ?int $baseTimestamp = now)`. Supported subset
/// (D-DT4): `@N` epoch, `now`, ISO/`Y/m/d` absolute dates with optional time,
/// and `[+-]N unit` relative expressions. Everything else → `false`.
pub fn strtotime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(
        args.first().ok_or_else(|| {
            PhpError::ArgumentCountError("strtotime() expects at least 1 argument, 0 given".to_string())
        })?,
        ctx.diags,
    );
    let base = match args.get(1) {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    let s = String::from_utf8_lossy(raw.as_bytes());
    Ok(match strtotime_in(s.trim(), base, &default_zone(), None) {
        Some((ts, _)) => Zval::Long(ts),
        None => Zval::Bool(false),
    })
}

/// The shared strtotime engine: parse `trimmed` against `base` with naked
/// wall-clock times anchored in `zr`. Returns the epoch plus the display
/// label of a zone the STRING itself carried (`None` when the prevailing
/// zone applied) — the DateTime constructor keeps that label.
fn strtotime_in(trimmed: &str, base: i64, zr: &ZoneRef, dst: Option<bool>) -> Option<(i64, Option<String>)> {
    if trimmed.is_empty() {
        return None;
    }
    let lower = trimmed.to_ascii_lowercase();
    if let Some(rest) = trimmed.strip_prefix('@') {
        // `@N` is an absolute instant; PHP labels it with the zero offset.
        return rest.parse::<i64>().ok().map(|ts| (ts, Some("+00:00".to_string())));
    }
    if lower == "now" {
        return Some((base, None));
    }
    // A pure zone-offset string ("-06:00", "+09:30"): PHP keeps "now"'s civil
    // fields (in the request zone) and swaps the zone for the fixed offset —
    // `new DateTime($d->format('P'))` round-trips this way (WP-18, dateI18n).
    if let Some(rest) = trimmed.strip_prefix(['+', '-']) {
        if rest.len() == 5
            && rest.as_bytes()[2] == b':'
            && rest.bytes().enumerate().all(|(i, c)| i == 2 || c.is_ascii_digit())
        {
            let h: i64 = rest[..2].parse().unwrap_or(0);
            let m: i64 = rest[3..5].parse().unwrap_or(0);
            if m < 60 {
                let mut off = h * 3600 + m * 60;
                if trimmed.starts_with('-') {
                    off = -off;
                }
                let wall = base.saturating_add(zone_view(zr, base).off);
                return Some((wall - off, Some(trimmed.to_string())));
            }
        }
    }
    // A trailing numeric correction (`10:00 +05:00`): the rest runs on the default zone's wall clock read at that offset.
    if let Some((rest, off, label)) = crate::date_pbf::split_trailing_offset(trimmed) {
        let fixed = ZoneRef::Fixed { off, label: label.clone() };
        if let Some((ts, _)) = strtotime_in(rest, base + zone_view(zr, base).off - off, &fixed, None) { return Some((ts, Some(label))); }
    }
    if let Some((wall, zone)) = parse_absolute(trimmed).or_else(|| parse_textual(trimmed)) {
        return Some(match zone {
            Some(z) => (wall - z.off, Some(z.label)),
            None => (crate::date_pbf::wall_to_epoch_dst(zr, wall, dst), None),
        });
    }
    // An absolute date/time followed by a zone abbreviation or identifier.
    if let Some((rest, tz, label)) = crate::date_pbf::split_trailing_zone(trimmed) {
        let wall = parse_absolute(rest).or_else(|| parse_textual(rest)).filter(|(_, z)| z.is_none()).map(|(w, _)| w);
        let wall = wall.or_else(|| parse_bare_time(&rest.to_ascii_lowercase()).map(|(h, mi, s)| {
            let wb = base.saturating_add(zone_view(zr, base).off);
            wb - wb.rem_euclid(86_400) + h * 3600 + mi * 60 + s
        }));
        let wall = wall.or_else(|| parse_relative(&rest.to_ascii_lowercase(), base.saturating_add(zone_view(zr, base).off)));
        if let Some(wall) = wall {
            return Some((crate::date_pbf::wall_to_epoch_dst(&tz, wall, Some(true)), Some(label)));
        }
    }
    // A bare time of day ("19:13", "18:54:46" — mysql_to_rfc3339 feeds H:i):
    // today's date in the zone at that wall-clock time (timelib timeshort/long).
    if let Some((h, mi, s)) = parse_bare_time(&lower) {
        let wall_base = base.saturating_add(zone_view(zr, base).off);
        let day_start = wall_base - wall_base.rem_euclid(86_400);
        let wall = day_start + h * 3600 + mi * 60 + s;
        return Some((crate::date_pbf::wall_to_epoch_dst(zr, wall, dst), None));
    }
    // timelib also accepts an absolute date/time FOLLOWED by relative tokens
    // ("2026-07-17 14:30:00+10 minutes" — WP's comment-preview window builds
    // exactly this, with no separating space). The full-string parses above
    // failed, so try the longest absolute prefix whose remainder is a valid
    // relative expression and chain the two on the wall clock.
    for i in (1..trimmed.len()).rev() {
        let c = trimmed.as_bytes()[i];
        if c != b'+' && c != b'-' && !c.is_ascii_whitespace() {
            continue;
        }
        let abs = trimmed[..i].trim_end();
        let rel = lower[i..].trim_start();
        if abs.is_empty() || rel.is_empty() {
            continue;
        }
        let Some((wall, zone)) = parse_absolute(abs).or_else(|| parse_textual(abs)) else {
            continue;
        };
        let Some(w2) = parse_relative(rel, wall) else { continue };
        return Some(match zone {
            Some(z) => (w2 - z.off, Some(z.label)),
            None => (crate::date_pbf::wall_to_epoch_dst(zr, w2, dst), None),
        });
    }
    // Relative expressions do their calendar math on the WALL clock of the
    // zone (a "+1 day" across a DST jump keeps the wall time, spending 23 or
    // 25 real hours — oracle-pinned).
    let wall_base = base.saturating_add(zone_view(zr, base).off);
    parse_relative(&lower, wall_base).map(|w| (crate::date_pbf::wall_to_epoch_dst(zr, w, dst), None))
}

/// `__tz_offset(string $zone, int $ts)` (prelude-internal): `[offset_secs,
/// abbrev, isdst]` of the instant in the zone — labels are IANA names,
/// "±HH:MM"/"±HHMM" offsets, "UTC", "GMT" or "Z". `false` when the label
/// does not resolve.
pub fn __tz_offset(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let ts = match args.get(1) {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    let label = String::from_utf8_lossy(raw.as_bytes());
    let Some(zr) = resolve_zone(&label) else {
        return Ok(Zval::Bool(false));
    };
    let v = zone_view(&zr, ts);
    let mut out = PhpArray::new();
    let _ = out.append(Zval::Long(v.off));
    let _ = out.append(Zval::Str(PhpStr::new(v.abbrev.into_bytes())));
    let _ = out.append(Zval::Bool(v.isdst));
    Ok(Zval::Array(Rc::new(out)))
}

/// `__tz_wall_ts(string $zone, int $wall)` (prelude-internal): re-anchor a
/// wall-clock time (civil fields packed as if UTC) in the zone, resolving
/// DST gaps/folds the timelib way. An unresolvable label is the identity.
pub fn __tz_wall_ts(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let wall = convert::to_long_cast(args.get(1).unwrap_or(&Zval::Null), ctx.diags);
    let label = String::from_utf8_lossy(raw.as_bytes());
    let ts = match resolve_zone(&label) {
        Some(zr) => crate::date_pbf::wall_to_epoch_dst(&zr, wall, args.get(2).map(|t| crate::date_pbf::dst_at(&zr, convert::to_long_cast(t, ctx.diags)))),
        None => wall,
    };
    Ok(Zval::Long(ts))
}

/// `__tz_transition(string $zone, int $ts)` (prelude-internal):
/// `[trans_offset, trans_time]` of the zone interval containing `$ts` —
/// timelib's `timelib_get_time_zone_offset_info` pair, feeding the DST
/// corrections of `timelib_diff_with_tzid`. Fixed-offset labels have no
/// transitions: their interval starts at PHP_INT_MIN.
pub fn __tz_transition(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let ts = convert::to_long_cast(args.get(1).unwrap_or(&Zval::Null), ctx.diags);
    let label = String::from_utf8_lossy(raw.as_bytes());
    let (off, start) = match resolve_zone(&label) {
        Some(ZoneRef::Named(n)) => match php_types::tz::offset_at_ex(&n, ts) {
            Some((i, start)) => (i.off, start),
            None => (0, i64::MIN),
        },
        Some(ZoneRef::Fixed { off, .. } | ZoneRef::Abbr { off, .. }) => (off, i64::MIN),
        Some(ZoneRef::Utc) | None => (0, i64::MIN),
    };
    let mut out = PhpArray::new();
    let _ = out.append(Zval::Long(off));
    let _ = out.append(Zval::Long(start));
    Ok(Zval::Array(Rc::new(out)))
}

/// `__tz_transitions(string $zone, int $begin, int $end)` (prelude-internal,
/// feeds DateTimeZone::getTransitions): list of `[ts, offset, isdst, abbr]`
/// rows — the state at `$begin` first, then every transition in range. The
/// prelude rejects non-identifier zones before calling (PHP returns false for
/// offset/abbreviation zones); UTC yields its single steady row.
pub fn __tz_transitions(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let begin = convert::to_long_cast(args.get(1).unwrap_or(&Zval::Null), ctx.diags);
    let end = convert::to_long_cast(args.get(2).unwrap_or(&Zval::Null), ctx.diags);
    let label = String::from_utf8_lossy(raw.as_bytes());
    let rows: Vec<(i64, php_types::tz::TzInfo)> = match resolve_zone(&label) {
        Some(ZoneRef::Named(n)) => match php_types::tz::transitions_between(&n, begin, end) {
            Some(r) => r,
            None => return Ok(Zval::Bool(false)),
        },
        Some(ZoneRef::Utc) => vec![(
            begin,
            php_types::tz::TzInfo { off: 0, abbrev: "UTC".to_string(), isdst: false },
        )],
        _ => return Ok(Zval::Bool(false)),
    };
    let mut out = PhpArray::new();
    for (ts, info) in rows {
        let mut row = PhpArray::new();
        let _ = row.append(Zval::Long(ts));
        let _ = row.append(Zval::Long(info.off));
        let _ = row.append(Zval::Bool(info.isdst));
        let _ = row.append(Zval::Str(PhpStr::new(info.abbrev.into_bytes())));
        let _ = out.append(Zval::Array(Rc::new(row)));
    }
    Ok(Zval::Array(Rc::new(out)))
}

/// `__strtotime_tz(string $datetime, ?int $base, string $zone)`
/// (prelude-internal): [`strtotime_in`] against an explicit zone — the
/// DateTime constructor's parse. Returns `[epoch, zone-label-in-string|null]`
/// or `false` on parse failure.
pub fn __strtotime_tz(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let raw = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let base = match args.get(1) {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    let zraw = convert::to_zstr(args.get(2).unwrap_or(&Zval::Null), ctx.diags);
    let zlabel = String::from_utf8_lossy(zraw.as_bytes());
    let zr = resolve_zone(&zlabel).unwrap_or(ZoneRef::Utc);
    let s = String::from_utf8_lossy(raw.as_bytes());
    Ok(match strtotime_in(s.trim(), base, &zr, args.get(1).is_some_and(|v| !matches!(v, Zval::Null)).then(|| crate::date_pbf::dst_at(&zr, base))) {
        Some((ts, label)) => {
            let mut out = PhpArray::new();
            let _ = out.append(Zval::Long(ts));
            let _ = out.append(match label {
                Some(l) => Zval::Str(PhpStr::new(l.into_bytes())),
                None => Zval::Null,
            });
            Zval::Array(Rc::new(out))
        }
        None => Zval::Bool(false),
    })
}

// --- getdate / localtime (step 35-4, D-PD2) -----------------------------------
// Pure builtins returning arrays of broken-down time components; they touch no
// objects, so they live here rather than in the prelude.

fn str_zval(s: &str) -> Zval {
    Zval::Str(PhpStr::new(s.as_bytes().to_vec()))
}

/// `getdate(?int $timestamp = null)`: the components of `$timestamp` (default
/// now) as an associative array, with a trailing numeric `0` => the timestamp.
/// Key order mirrors PHP exactly.
pub fn getdate(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let ts = match args.first() {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    // Broken-down components are local (default-timezone) wall time.
    let local = ts.saturating_add(zone_view(&default_zone(), ts).off);
    let dt = OffsetDateTime::from_unix_timestamp(local)
        .map_err(|_| PhpError::ValueError("getdate(): timestamp out of range".to_string()))?;
    let wday = dt.weekday().number_days_from_sunday() as usize;
    let mon = u8::from(dt.month()) as usize;
    let mut arr = PhpArray::new();
    arr.insert(Key::from_bytes(b"seconds"), Zval::Long(dt.second() as i64));
    arr.insert(Key::from_bytes(b"minutes"), Zval::Long(dt.minute() as i64));
    arr.insert(Key::from_bytes(b"hours"), Zval::Long(dt.hour() as i64));
    arr.insert(Key::from_bytes(b"mday"), Zval::Long(dt.day() as i64));
    arr.insert(Key::from_bytes(b"wday"), Zval::Long(wday as i64));
    arr.insert(Key::from_bytes(b"mon"), Zval::Long(mon as i64));
    arr.insert(Key::from_bytes(b"year"), Zval::Long(dt.year() as i64));
    arr.insert(Key::from_bytes(b"yday"), Zval::Long((dt.ordinal() - 1) as i64));
    arr.insert(Key::from_bytes(b"weekday"), str_zval(DAYS_FULL[wday]));
    arr.insert(Key::from_bytes(b"month"), str_zval(MONTHS_FULL[mon - 1]));
    arr.insert(Key::Int(0), Zval::Long(ts));
    Ok(Zval::Array(Rc::new(arr)))
}

/// `localtime(?int $timestamp = null, bool $associative = false)`: the C
/// `struct tm` fields of `$timestamp`. Default is a numeric array
/// `[sec,min,hour,mday,mon(0-based),year-1900,wday,yday,isdst]`; with
/// `$associative=true` the same values keyed `tm_*`.
pub fn localtime(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let ts = match args.first() {
        None | Some(Zval::Null) => now_epoch(),
        Some(v) => convert::to_long_cast(v, ctx.diags),
    };
    let assoc = args.get(1).is_some_and(|v| convert::to_bool(v, ctx.diags));
    // Broken-down components are local (default-timezone) wall time.
    let view = zone_view(&default_zone(), ts);
    let dt = OffsetDateTime::from_unix_timestamp(ts.saturating_add(view.off))
        .map_err(|_| PhpError::ValueError("localtime(): timestamp out of range".to_string()))?;
    let fields: [(&[u8], i64); 9] = [
        (b"tm_sec", dt.second() as i64),
        (b"tm_min", dt.minute() as i64),
        (b"tm_hour", dt.hour() as i64),
        (b"tm_mday", dt.day() as i64),
        (b"tm_mon", u8::from(dt.month()) as i64 - 1),
        (b"tm_year", dt.year() as i64 - 1900),
        (b"tm_wday", dt.weekday().number_days_from_sunday() as i64),
        (b"tm_yday", (dt.ordinal() - 1) as i64),
        (b"tm_isdst", i64::from(view.isdst)),
    ];
    let mut arr = PhpArray::new();
    for (i, (name, val)) in fields.iter().enumerate() {
        let key = if assoc {
            Key::from_bytes(name)
        } else {
            Key::Int(i as i64)
        };
        arr.insert(key, Zval::Long(*val));
    }
    Ok(Zval::Array(Rc::new(arr)))
}
