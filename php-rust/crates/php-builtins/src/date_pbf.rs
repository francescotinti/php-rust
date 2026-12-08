//! `DateTime::createFromFormat` / `date_parse_from_format`: a port of
//! timelib's `timelib_parse_from_format_with_map` (ext/date/lib/parse_date.re,
//! PHP 8.5) with the default format map, plus the `timelib_fill_holes` /
//! `timelib_update_ts` steps `php_date_initialize` runs for a format parse.
//!
//! Like the C original the scanner keeps going after an error (each one is
//! recorded at the byte where its specifier started), so getLastErrors()
//! reports the same positions and messages. The value is read as a C string:
//! a NUL byte ends it.

use std::rc::Rc;

use php_runtime::Ctx;
use php_types::{convert, Key, PhpArray, PhpError, PhpStr, Zval};

use crate::date_tzmap::{FALLBACK, TZMAP};
use crate::date::{resolve_zone, zone_wall_to_epoch, LastDateErrors, ZoneRef, LAST_DATE_ERRORS};

const UNSET: i64 = -9_999_999;

/// `abbr_search(word, -1, 0)`: (dst, gmtoffset) of a known abbreviation
/// (the first timezonemap.h row of that name).
pub(crate) fn abbr_lookup(word: &[u8]) -> Option<(i64, i64)> {
    if word.eq_ignore_ascii_case(b"utc") || word.eq_ignore_ascii_case(b"gmt") {
        return Some((0, 0));
    }
    TZMAP.iter().find(|r| r.0.as_bytes().eq_ignore_ascii_case(word)).map(|r| (i64::from(r.1), r.2))
}

/// timelib's abbr_search: by name (preferring a row with `off`), else the
/// fallback map by offset + DST flag. The UTC row stands for utc/gmt.
fn abbr_search(word: &[u8], off: i64, isdst: i64) -> Option<(u8, i64, Option<&'static str>)> {
    if word.eq_ignore_ascii_case(b"utc") || word.eq_ignore_ascii_case(b"gmt") {
        return Some((0, 0, Some("UTC")));
    }
    let mut named = TZMAP.iter().filter(|r| r.0.as_bytes().eq_ignore_ascii_case(word));
    let first = named.clone().next();
    let hit = if off == -1 { first } else { named.find(|r| r.2 == off).or(first) };
    hit.or_else(|| FALLBACK.iter().find(|r| r.2 == off && i64::from(r.1) == isdst)).map(|r| (r.1, r.2, r.3))
}

/// `timezone_name_from_abbr(string $abbr, int $utcOffset = -1, int $isDST = -1)`.
pub fn timezone_name_from_abbr(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let abbr = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let off = args.get(1).map_or(-1, |v| convert::to_long_cast(v, ctx.diags));
    let isdst = args.get(2).map_or(-1, |v| convert::to_long_cast(v, ctx.diags));
    Ok(match abbr_search(abbr.as_bytes(), off, isdst).and_then(|r| r.2) {
        Some(id) => Zval::Str(PhpStr::from_str(id)),
        None => Zval::Bool(false),
    })
}

/// `timezone_abbreviations_list(): array` — timezonemap.h grouped by name.
pub fn timezone_abbreviations_list(_args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let mut out = PhpArray::new();
    let mut groups: Vec<(&str, PhpArray)> = Vec::new();
    for &(name, dst, off, id) in TZMAP {
        let mut e = PhpArray::new();
        e.insert(Key::from_bytes(b"dst"), Zval::Bool(dst != 0));
        e.insert(Key::from_bytes(b"offset"), Zval::Long(off));
        e.insert(Key::from_bytes(b"timezone_id"), id.map_or(Zval::Null, |i| Zval::Str(PhpStr::from_str(i))));
        match groups.iter_mut().find(|g| g.0 == name) {
            Some(g) => drop(g.1.append(Zval::Array(Rc::new(e)))),
            None => {
                let mut g = PhpArray::new();
                let _ = g.append(Zval::Array(Rc::new(e)));
                groups.push((name, g));
            }
        }
    }
    for (name, g) in groups {
        out.insert(Key::from_bytes(name.as_bytes()), Zval::Array(Rc::new(g)));
    }
    Ok(Zval::Array(Rc::new(out)))
}

/// timelib_relunit_lookup: what `D`/`l` accept (any relative unit, not only
/// day names — `D` on "week" sets weekday 7, exactly like timelib).
#[rustfmt::skip]
static RELUNIT: &[(&[u8], i64)] = &[
    (b"ms", 1000), (b"msec", 1000), (b"msecs", 1000), (b"millisecond", 1000),
    (b"milliseconds", 1000), ("µs".as_bytes(), 1), (b"usec", 1), (b"usecs", 1),
    ("µsec".as_bytes(), 1), ("µsecs".as_bytes(), 1), (b"microsecond", 1), (b"microseconds", 1),
    (b"sec", 1), (b"secs", 1), (b"second", 1), (b"seconds", 1), (b"min", 1), (b"mins", 1),
    (b"minute", 1), (b"minutes", 1), (b"hour", 1), (b"hours", 1), (b"day", 1), (b"days", 1),
    (b"week", 7), (b"weeks", 7), (b"fortnight", 14), (b"fortnights", 14), (b"forthnight", 14),
    (b"forthnights", 14), (b"month", 1), (b"months", 1), (b"year", 1), (b"years", 1),
    (b"mondays", 1), (b"monday", 1), (b"mon", 1), (b"tuesdays", 2), (b"tuesday", 2), (b"tue", 2),
    (b"wednesdays", 3), (b"wednesday", 3), (b"wed", 3), (b"thursdays", 4), (b"thursday", 4),
    (b"thu", 4), (b"fridays", 5), (b"friday", 5), (b"fri", 5), (b"saturdays", 6),
    (b"saturday", 6), (b"sat", 6), (b"sundays", 0), (b"sunday", 0), (b"sun", 0),
    (b"weekday", 1), (b"weekdays", 1),
];

#[rustfmt::skip]
static MONTHS: &[(&[u8], i64)] = &[
    (b"jan", 1), (b"feb", 2), (b"mar", 3), (b"apr", 4), (b"may", 5), (b"jun", 6), (b"jul", 7),
    (b"aug", 8), (b"sep", 9), (b"sept", 9), (b"oct", 10), (b"nov", 11), (b"dec", 12),
    (b"i", 1), (b"ii", 2), (b"iii", 3), (b"iv", 4), (b"v", 5), (b"vi", 6), (b"vii", 7),
    (b"viii", 8), (b"ix", 9), (b"x", 10), (b"xi", 11), (b"xii", 12), (b"january", 1),
    (b"february", 2), (b"march", 3), (b"april", 4), (b"june", 6), (b"july", 7), (b"august", 8),
    (b"september", 9), (b"october", 10), (b"november", 11), (b"december", 12),
];

/// The parsed `timelib_time` subset a format parse can touch.
struct Parsed {
    y: i64,
    m: i64,
    d: i64,
    h: i64,
    i: i64,
    s: i64,
    us: i64,
    z: i64,
    dst: i64,
    is_localtime: bool,
    /// 0 none, 1 offset, 2 abbreviation, 3 identifier.
    zone_type: i64,
    tz_abbr: Option<String>,
    tz_id: Option<String>,
    weekday: Option<i64>,
    warnings: Vec<(i64, &'static str)>,
    errors: Vec<(i64, &'static str)>,
}

/// Byte at `i`, 0 past the end (the C string's terminator).
fn at(b: &[u8], i: usize) -> u8 {
    b.get(i).copied().unwrap_or(0)
}

/// timelib_get_nr_ex: skip to the first digit (UNSET at the terminator),
/// read up to `max` digits. Returns (value, digits read).
fn get_nr(v: &[u8], p: &mut usize, max: usize) -> (i64, usize) {
    while !at(v, *p).is_ascii_digit() {
        if at(v, *p) == 0 {
            return (UNSET, 0);
        }
        *p += 1;
    }
    let (mut n, mut len) = (0i64, 0);
    while at(v, *p).is_ascii_digit() && len < max {
        n = n.saturating_mul(10).saturating_add(i64::from(at(v, *p) - b'0'));
        *p += 1;
        len += 1;
    }
    (n, len)
}

/// Letters-only word at `p` (timelib_lookup_month's scan).
fn alpha_word<'a>(v: &'a [u8], p: &mut usize) -> &'a [u8] {
    let start = *p;
    while at(v, *p).is_ascii_alphabetic() {
        *p += 1;
    }
    &v[start.min(v.len())..(*p).min(v.len())]
}

/// strtol over the leading digits of `b` (stops at the first non-digit).
fn strtol(b: &[u8]) -> i64 {
    let mut n = 0i64;
    for &c in b.iter().take_while(|c| c.is_ascii_digit()) {
        n = n.saturating_mul(10).saturating_add(i64::from(c - b'0'));
    }
    n
}

impl Parsed {
    fn new() -> Self {
        Parsed {
            y: UNSET,
            m: UNSET,
            d: UNSET,
            h: UNSET,
            i: UNSET,
            s: UNSET,
            us: UNSET,
            z: UNSET,
            dst: UNSET,
            is_localtime: false,
            zone_type: 0,
            tz_abbr: None,
            tz_id: None,
            weekday: None,
            warnings: Vec::new(),
            errors: Vec::new(),
        }
    }

    fn err(&mut self, pos: usize, msg: &'static str) {
        if self.errors.len() < 1000 {
            self.errors.push((pos as i64, msg));
        }
    }

    fn warn(&mut self, pos: usize, msg: &'static str) {
        if self.warnings.len() < 1000 {
            self.warnings.push((pos as i64, msg));
        }
    }

    /// timelib_get_signed_nr: signs fold, then up to `max` digits; out of
    /// range is an error (recorded at position 0, like timelib's add_error).
    fn signed_nr(&mut self, v: &[u8], p: &mut usize, max: usize) -> i64 {
        while !at(v, *p).is_ascii_digit() && at(v, *p) != b'+' && at(v, *p) != b'-' {
            if at(v, *p) == 0 {
                self.err(0, "Found unexpected data");
                return 0;
            }
            *p += 1;
        }
        let mut neg = false;
        while at(v, *p) == b'+' || at(v, *p) == b'-' {
            neg ^= at(v, *p) == b'-';
            *p += 1;
        }
        while !at(v, *p).is_ascii_digit() {
            if at(v, *p) == 0 {
                self.err(0, "Found unexpected data");
                return 0;
            }
            *p += 1;
        }
        let mut n: i128 = 0;
        let mut len = 0;
        while at(v, *p).is_ascii_digit() && len < max {
            n = n * 10 + i128::from(at(v, *p) - b'0');
            *p += 1;
            len += 1;
        }
        let n = if neg { -n } else { n };
        match i64::try_from(n) {
            Ok(n) => n,
            Err(_) => {
                self.err(0, "Number out of range");
                0
            }
        }
    }

    /// timelib_parse_zone; returns false when the zone was not found.
    fn parse_zone(&mut self, v: &[u8], p: &mut usize) -> bool {
        let mut parens = 0;
        while matches!(at(v, *p), b' ' | b'\t' | b'(') {
            parens += usize::from(at(v, *p) == b'(');
            *p += 1;
        }
        if v.get(*p..*p + 3) == Some(b"GMT") && matches!(at(v, *p + 3), b'+' | b'-') {
            *p += 3;
        }
        let found = match at(v, *p) {
            sign @ (b'+' | b'-') => {
                *p += 1;
                self.is_localtime = true;
                self.zone_type = 1;
                self.dst = 0;
                let (off, ok) = parse_tz_cor(v, p);
                self.z = if sign == b'-' { -off } else { off };
                ok
            }
            _ => {
                self.is_localtime = true;
                let start = *p;
                while at(v, *p).is_ascii_alphanumeric() || matches!(at(v, *p), b'/' | b'_' | b'-' | b'+')
                {
                    *p += 1;
                }
                let word = &v[start..*p];
                let mut found = false;
                self.z = 0;
                if word.len() < 6 {
                    if let Some((dst, off)) = abbr_lookup(word) {
                        self.z = off - dst * 3600;
                        self.dst = dst;
                        self.zone_type = 2;
                        self.tz_abbr = Some(String::from_utf8_lossy(word).to_ascii_uppercase());
                        found = true;
                    }
                }
                if !found || word == b"UTC" {
                    let name = String::from_utf8_lossy(word).into_owned();
                    if !name.is_empty() && php_types::tz::is_valid_zone(&name) {
                        self.tz_id = Some(name);
                        self.zone_type = 3;
                        found = true;
                    }
                }
                found
            }
        };
        while parens > 0 && at(v, *p) == b')' {
            *p += 1;
            parens -= 1;
        }
        found
    }
}

/// timelib_parse_tz_cor: `H`, `HH`, `H:M`, `HHMM`, `HH:MM`, `HHMMSS`,
/// `HH:MM:SS` → seconds; the flag is false for any other shape.
fn parse_tz_cor(v: &[u8], p: &mut usize) -> (i64, bool) {
    let begin = *p;
    while at(v, *p).is_ascii_digit() || at(v, *p) == b':' {
        *p += 1;
    }
    let b = &v[begin..*p];
    let hm = |h: &[u8], m: &[u8]| strtol(h) * 3600 + strtol(m) * 60;
    match b.len() {
        1 | 2 => (strtol(b) * 3600, true),
        3 | 4 if b[1] == b':' => (hm(b, &b[2..]), true),
        3 | 4 if b[2] == b':' => (hm(b, &b[3..]), true),
        3 | 4 => {
            let t = strtol(b);
            (t / 100 * 3600 + t % 100 * 60, true)
        }
        5 if b[2] == b':' => (hm(b, &b[3..]), true),
        6 => {
            let t = strtol(b);
            (t / 10000 * 3600 + (t / 100) % 100 * 60 + t % 100, true)
        }
        8 if b[2] == b':' && b[5] == b':' => (hm(b, &b[3..]) + strtol(&b[6..]), true),
        _ => (0, false),
    }
}

/// do_range_limit: carry `a` into `b` so that start <= a < end.
fn range_limit(start: i64, end: i64, adj: i64, a: &mut i64, b: &mut i64) {
    if *a < start {
        let k = (start - *a - 1) / adj + 1;
        *b -= k;
        *a += adj * k;
    }
    if *a >= end {
        *b += *a / adj;
        *a -= adj * (*a / adj);
    }
}

fn days_from_civil(y: i64, m: i64, d: i64) -> i64 {
    let y = if m <= 2 { y - 1 } else { y };
    let era = y.div_euclid(400);
    let yoe = y - era * 400;
    let mp = (m + 9) % 12;
    let doy = (153 * mp + 2) / 5 + d - 1;
    let doe = yoe * 365 + yoe / 4 - yoe / 100 + doy;
    era * 146_097 + doe - 719_468
}

fn civil_from_days(z: i64) -> (i64, i64, i64) {
    let z = z + 719_468;
    let era = z.div_euclid(146_097);
    let doe = z - era * 146_097;
    let yoe = (doe - doe / 1460 + doe / 36524 - doe / 146_096) / 365;
    let doy = doe - (365 * yoe + yoe / 4 - yoe / 100);
    let mp = (5 * doy + 2) / 153;
    let d = doy - (153 * mp + 2) / 5 + 1;
    let m = if mp < 10 { mp + 3 } else { mp - 9 };
    (if m <= 2 { yoe + era * 400 + 1 } else { yoe + era * 400 }, m, d)
}

fn days_in_month(y: i64, m: i64) -> i64 {
    match m {
        2 if y % 4 == 0 && (y % 100 != 0 || y % 400 == 0) => 29,
        2 => 28,
        4 | 6 | 9 | 11 => 30,
        _ => 31,
    }
}

/// timelib_do_normalize.
fn normalize(t: &mut Parsed) {
    if t.us != UNSET {
        range_limit(0, 1_000_000, 1_000_000, &mut t.us, &mut t.s);
    }
    if t.s != UNSET {
        range_limit(0, 60, 60, &mut t.s, &mut t.i);
        range_limit(0, 60, 60, &mut t.i, &mut t.h);
        range_limit(0, 24, 24, &mut t.h, &mut t.d);
    }
    range_limit(1, 13, 12, &mut t.m, &mut t.y);
    (t.y, t.m, t.d) = civil_from_days(days_from_civil(t.y, t.m, 1) + t.d - 1);
}

/// timelib_parse_from_format with the default format map.
fn parse(f: &[u8], v: &[u8]) -> Parsed {
    let mut t = Parsed::new();
    let (mut fp, mut p) = (0usize, 0usize);
    let mut allow_extra = false;
    let digit_check = |t: &mut Parsed, c: u8, begin: usize, signed: bool| {
        if !(c.is_ascii_digit() || (signed && (c == b'+' || c == b'-'))) {
            t.err(begin, "Unexpected data found.");
        }
    };
    while at(f, fp) != 0 && at(v, p) != 0 {
        let begin = p;
        let fc = at(f, fp);
        match fc {
            b'D' | b'l' => {
                let start = p;
                while !matches!(at(v, p), 0 | b' ' | b',' | b'\t' | b';' | b':' | b'/' | b'.' | b'-' | b'(' | b')')
                {
                    p += 1;
                }
                let word = &v[start..p];
                match RELUNIT.iter().find(|(n, _)| n.eq_ignore_ascii_case(word)) {
                    Some(&(_, wd)) => t.weekday = Some(wd),
                    None => t.err(begin, "A textual day could not be found"),
                }
            }
            b'd' | b'j' => {
                digit_check(&mut t, at(v, p), begin, false);
                let (n, _) = get_nr(v, &mut p, 2);
                t.d = n;
                if n == UNSET {
                    t.err(begin, "A two digit day could not be found");
                }
            }
            b'S' => {
                let c = at(v, p);
                if !(c == b' ' || (b'\t'..=b'\r').contains(&c)) {
                    let two = [at(v, p).to_ascii_lowercase(), at(v, p + 1).to_ascii_lowercase()];
                    if matches!(&two, b"nd" | b"rd" | b"st" | b"th") {
                        p += 2;
                    }
                }
            }
            b'z' => {
                digit_check(&mut t, at(v, p), begin, false);
                if t.y == UNSET {
                    t.err(begin, "A 'day of year' can only come after a year has been found");
                }
                let (n, _) = get_nr(v, &mut p, 3);
                if n == UNSET {
                    t.err(begin, "A three digit day-of-year could not be found");
                } else if t.y != UNSET {
                    t.m = 1;
                    t.d = n + 1;
                    normalize(&mut t);
                }
            }
            b'm' | b'n' => {
                digit_check(&mut t, at(v, p), begin, false);
                let (n, _) = get_nr(v, &mut p, 2);
                t.m = n;
                if n == UNSET {
                    t.err(begin, "A two digit month could not be found");
                }
            }
            b'M' | b'F' => {
                let w = alpha_word(v, &mut p);
                match MONTHS.iter().rev().find(|(n, _)| n.eq_ignore_ascii_case(w)) {
                    Some(&(_, m)) => t.m = m,
                    None => t.err(begin, "A textual month could not be found"),
                }
            }
            b'y' => {
                digit_check(&mut t, at(v, p), begin, false);
                let (n, len) = get_nr(v, &mut p, 2);
                t.y = n;
                if n == UNSET {
                    t.err(begin, "A two digit year could not be found");
                } else if len < 4 && n < 100 {
                    t.y += if n < 70 { 2000 } else { 1900 };
                }
            }
            b'Y' => {
                digit_check(&mut t, at(v, p), begin, false);
                let (n, _) = get_nr(v, &mut p, 4);
                t.y = n;
                if n == UNSET {
                    t.err(begin, "A four digit year could not be found");
                }
            }
            b'x' | b'X' => {
                digit_check(&mut t, at(v, p), begin, true);
                t.y = t.signed_nr(v, &mut p, 19);
                if t.y == UNSET {
                    t.err(begin, "An expanded digit year could not be found");
                }
            }
            b'h' | b'g' | b'H' | b'G' => {
                digit_check(&mut t, at(v, p), begin, false);
                let (n, _) = get_nr(v, &mut p, 2);
                t.h = n;
                if n == UNSET {
                    t.err(begin, "A two digit hour could not be found");
                } else if matches!(fc, b'h' | b'g') && n > 12 {
                    t.err(begin, "Hour cannot be higher than 12");
                }
            }
            b'a' | b'A' => {
                if t.h == UNSET {
                    t.err(begin, "Meridian can only come after an hour has been found");
                }
                match meridian(v, &mut p, t.h) {
                    None => t.err(begin, "A meridian could not be found"),
                    Some(adj) if t.h != UNSET => t.h += adj,
                    Some(_) => {}
                }
            }
            b'i' | b's' => {
                digit_check(&mut t, at(v, p), begin, false);
                let (n, len) = get_nr(v, &mut p, 2);
                if n == UNSET || len != 2 {
                    t.err(
                        begin,
                        if fc == b'i' {
                            "A two digit minute could not be found"
                        } else {
                            "A two digit second could not be found"
                        },
                    );
                } else if fc == b'i' {
                    t.i = n;
                } else {
                    t.s = n;
                }
            }
            b'u' | b'v' => {
                digit_check(&mut t, at(v, p), begin, false);
                let start = p;
                let max = if fc == b'u' { 6 } else { 3 };
                let (n, _) = get_nr(v, &mut p, max);
                if n == UNSET || p - start < 1 {
                    t.err(
                        begin,
                        if fc == b'u' {
                            "A six digit microsecond could not be found"
                        } else {
                            "A three digit millisecond could not be found"
                        },
                    );
                } else {
                    // `p - start` counts skipped non-digits too, like timelib.
                    let scale = 10f64.powi(max as i32 - (p - start) as i32);
                    let f = n as f64 * scale * if fc == b'v' { 1000.0 } else { 1.0 };
                    t.us = f as i64;
                }
            }
            b' ' => loop {
                if matches!(at(v, p), b' ' | b'\t') {
                    p += 1;
                } else if v.get(p..p + 3) == Some(b"\xe2\x80\xaf") {
                    p += 3;
                } else if v.get(p..p + 2) == Some(b"\xc2\xa0") {
                    p += 2;
                } else {
                    break;
                }
            },
            b'U' => {
                digit_check(&mut t, at(v, p), begin, true);
                let sse = t.signed_nr(v, &mut p, 24);
                t.is_localtime = true;
                t.zone_type = 1;
                t.z = 0;
                t.dst = 0;
                let (y, m, d) = civil_from_days(sse.div_euclid(86400));
                let secs = sse.rem_euclid(86400);
                (t.y, t.m, t.d, t.h, t.i, t.s) = (y, m, d, secs / 3600, secs % 3600 / 60, secs % 60);
            }
            b'#' => {
                if matches!(at(v, p), b';' | b':' | b'/' | b'.' | b',' | b'-' | b'(' | b')') {
                    p += 1;
                } else {
                    t.err(begin, "The separation symbol ([;:/.,-]) could not be found");
                }
            }
            b';' | b':' | b'/' | b'.' | b',' | b'-' | b'(' | b')' => {
                if at(v, p) == fc {
                    p += 1;
                } else {
                    t.err(begin, "The separation symbol could not be found");
                }
            }
            b'!' => reset_all(&mut t),
            b'|' => reset_unset(&mut t),
            b'?' => p += 1,
            b'\\' => {
                if at(f, fp + 1) == 0 {
                    t.err(begin, "Escaped character expected");
                } else {
                    fp += 1;
                    if at(v, p) == at(f, fp) {
                        p += 1;
                    } else {
                        t.err(begin, "The escaped character could not be found");
                    }
                }
            }
            b'*' => {
                p += 1;
                while !b" \t.,:;/-0123456789\0".contains(&at(v, p)) {
                    p += 1;
                }
            }
            b'+' => allow_extra = true,
            b'e' | b'P' | b'p' | b'T' | b'O' => {
                if !t.parse_zone(v, &mut p) {
                    t.err(begin, "The timezone could not be found in the database");
                }
            }
            _ => {
                if fc != at(v, p) {
                    t.err(begin, "The format separator does not match");
                }
                p += 1;
            }
        }
        fp += 1;
    }
    if at(v, p) != 0 {
        if allow_extra {
            t.warn(p, "Trailing data");
        } else {
            t.err(p, "Trailing data");
        }
    }
    while at(f, fp) != 0 {
        match at(f, fp) {
            b'!' => reset_all(&mut t),
            b'|' => reset_unset(&mut t),
            b'+' => {}
            _ => {
                t.err(p, "Not enough data available to satisfy format");
                break;
            }
        }
        fp += 1;
    }
    if t.h != UNSET || t.i != UNSET || t.s != UNSET || t.us != UNSET {
        for f in [&mut t.h, &mut t.i, &mut t.s, &mut t.us] {
            if *f == UNSET {
                *f = 0;
            }
        }
    }
    if t.h != UNSET
        && t.i != UNSET
        && t.s != UNSET
        && (!(0..=23).contains(&t.h) || !(0..=59).contains(&t.i) || !(0..=59).contains(&t.s))
    {
        t.warn(p, "The parsed time was invalid");
    }
    if t.y != UNSET
        && t.m != UNSET
        && t.d != UNSET
        && (!(1..=12).contains(&t.m) || t.d < 1 || t.d > days_in_month(t.y, t.m))
    {
        t.warn(p, "The parsed date was invalid");
    }
    t
}

/// timelib_meridian_with_check: the hour adjustment, `None` if no meridian.
fn meridian(v: &[u8], p: &mut usize, h: i64) -> Option<i64> {
    while at(v, *p) != 0 && !b"AaPp".contains(&at(v, *p)) {
        *p += 1;
    }
    let c = at(v, *p);
    if c == 0 {
        return None;
    }
    let adj = if c == b'a' || c == b'A' {
        if h == 12 {
            -12
        } else {
            0
        }
    } else if h != 12 {
        12
    } else {
        0
    };
    *p += 1;
    match at(v, *p) {
        b'.' => {
            *p += 1;
            if !matches!(at(v, *p), b'm' | b'M') {
                return None;
            }
            *p += 1;
            if at(v, *p) != b'.' {
                return None;
            }
            *p += 1;
        }
        b'm' | b'M' => *p += 1,
        _ => return None,
    }
    Some(adj)
}

fn reset_all(t: &mut Parsed) {
    (t.y, t.m, t.d, t.h, t.i, t.s, t.us) = (1970, 1, 1, 0, 0, 0, 0);
    t.tz_id = None;
}

fn reset_unset(t: &mut Parsed) {
    for (f, dflt) in [(&mut t.y, 1970), (&mut t.m, 1), (&mut t.d, 1), (&mut t.h, 0), (&mut t.i, 0), (&mut t.s, 0), (&mut t.us, 0)]
    {
        if *f == UNSET {
            *f = dflt;
        }
    }
}

/// `__date_from_format(string $format, string $datetime, ?string $zone)`:
/// `[epoch, zone label, microseconds]`, or false when the parse has errors.
/// `$zone` is the `$timezone` argument's name (null: none given). Unparsed
/// fields come from "now" in that zone, and a zone-less value is wall time.
pub fn __date_from_format(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let fmt = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let val = convert::to_zstr(args.get(1).unwrap_or(&Zval::Null), ctx.diags);
    let explicit = match args.get(2) {
        None | Some(Zval::Null) => None,
        Some(z) => Some(String::from_utf8_lossy(convert::to_zstr(z, ctx.diags).as_bytes()).into_owned()),
    };
    let mut t = parse(fmt.as_bytes(), val.as_bytes());
    // php_date_initialize: "now" is taken in the $timezone argument's zone,
    // else in a zone identifier the value carried, else the default zone.
    let zname = explicit
        .or_else(|| t.tz_id.clone())
        .unwrap_or_else(php_types::tz::default_timezone);
    LAST_DATE_ERRORS.with(|st| {
        *st.borrow_mut() = Some(LastDateErrors { warnings: t.warnings.clone(), errors: t.errors.clone() });
    });
    if !t.errors.is_empty() {
        return Ok(Zval::Bool(false));
    }
    let now_zone = resolve_zone(&zname).unwrap_or(ZoneRef::Utc);
    // timelib_fill_holes with TIMELIB_NO_CLOBBER | TIMELIB_OVERRIDE_TIME.
    let now = std::time::SystemTime::now()
        .duration_since(std::time::UNIX_EPOCH)
        .map(|d| (d.as_secs() as i64, i64::from(d.subsec_micros())))
        .unwrap_or((0, 0));
    let local = now.0 + crate::date::zone_offset_at(&now_zone, now.0);
    let (ny, nm, nd) = civil_from_days(local.div_euclid(86400));
    let ns = local.rem_euclid(86400);
    let any = [t.y, t.m, t.d, t.h, t.i, t.s].iter().any(|&f| f != UNSET);
    if t.us == UNSET {
        t.us = if any { 0 } else { now.1 };
    }
    for (f, n) in [(&mut t.y, ny), (&mut t.m, nm), (&mut t.d, nd), (&mut t.h, ns / 3600), (&mut t.i, ns % 3600 / 60), (&mut t.s, ns % 60)]
    {
        if *f == UNSET {
            *f = n;
        }
    }
    // timelib_update_ts: weekday relative, normalize, then the zone.
    if let Some(wd) = t.weekday {
        normalize(&mut t);
        let dow = (days_from_civil(t.y, t.m, t.d) + 4).rem_euclid(7);
        let mut diff = wd - dow;
        if diff <= -1 {
            diff += 7;
        }
        t.d += diff;
    }
    normalize(&mut t);
    let wall = days_from_civil(t.y, t.m, t.d) * 86400 + t.h * 3600 + t.i * 60 + t.s;
    let (epoch, label) = match t.zone_type {
        1 => {
            let a = t.z.abs();
            let mut l = format!("{}{:02}:{:02}", if t.z < 0 { '-' } else { '+' }, a / 3600, a % 3600 / 60);
            if a % 60 != 0 {
                l.push_str(&format!(":{:02}", a % 60));
            }
            (wall - t.z, l)
        }
        2 => (wall - (t.z + t.dst * 3600), t.tz_abbr.clone().unwrap_or_default()),
        _ => match &t.tz_id {
            Some(id) => {
                let zr = resolve_zone(id).unwrap_or(ZoneRef::Utc);
                (wall_to_epoch_dst(&zr, wall, Some(true)), id.clone())
            }
            None => (zone_wall_to_epoch(&now_zone, wall), zname),
        },
    };
    let mut out = PhpArray::new();
    let _ = out.append(Zval::Long(epoch));
    let _ = out.append(Zval::Str(PhpStr::from_str(&label)));
    let _ = out.append(Zval::Long(t.us));
    Ok(Zval::Array(Rc::new(out)))
}

/// `date_parse_from_format(string $format, string $datetime): array`.
pub fn date_parse_from_format(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let fmt = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let val = convert::to_zstr(args.get(1).unwrap_or(&Zval::Null), ctx.diags);
    if val.as_bytes().contains(&0) {
        return Err(PhpError::ValueError(
            "date_parse_from_format(): Argument #2 ($datetime) must not contain any null bytes".into(),
        ));
    }
    let t = parse(fmt.as_bytes(), val.as_bytes());
    let mut a = PhpArray::new();
    let put = |a: &mut PhpArray, k: &str, v: Zval| a.insert(Key::from_bytes(k.as_bytes()), v);
    let opt = |n: i64| if n == UNSET { Zval::Bool(false) } else { Zval::Long(n) };
    for (k, n) in [("year", t.y), ("month", t.m), ("day", t.d), ("hour", t.h), ("minute", t.i), ("second", t.s)] {
        put(&mut a, k, opt(n));
    }
    put(&mut a, "fraction", if t.us == UNSET { Zval::Bool(false) } else { Zval::Double(t.us as f64 / 1e6) });
    let msgs = |l: &[(i64, &'static str)]| {
        let mut m = PhpArray::new();
        for (pos, msg) in l {
            m.insert(Key::Int(*pos), Zval::Str(PhpStr::from_str(msg)));
        }
        Zval::Array(Rc::new(m))
    };
    put(&mut a, "warning_count", Zval::Long(t.warnings.len() as i64));
    put(&mut a, "warnings", msgs(&t.warnings));
    put(&mut a, "error_count", Zval::Long(t.errors.len() as i64));
    put(&mut a, "errors", msgs(&t.errors));
    put(&mut a, "is_localtime", Zval::Bool(t.is_localtime));
    if t.is_localtime {
        put(&mut a, "zone_type", opt(t.zone_type));
        match t.zone_type {
            1 | 2 => {
                put(&mut a, "zone", opt(t.z));
                put(&mut a, "is_dst", Zval::Bool(t.dst != 0 && t.dst != UNSET));
                if t.zone_type == 2 {
                    put(&mut a, "tz_abbr", Zval::Str(PhpStr::from_str(t.tz_abbr.as_deref().unwrap_or(""))));
                }
            }
            3 => {
                if let Some(ab) = &t.tz_abbr {
                    put(&mut a, "tz_abbr", Zval::Str(PhpStr::from_str(ab)));
                }
                if let Some(id) = &t.tz_id {
                    put(&mut a, "tz_id", Zval::Str(PhpStr::from_str(id)));
                }
            }
            _ => {}
        }
    }
    if let Some(wd) = t.weekday {
        let mut r = PhpArray::new();
        for k in ["year", "month", "day", "hour", "minute", "second"] {
            r.insert(Key::from_bytes(k.as_bytes()), Zval::Long(0));
        }
        r.insert(Key::from_bytes(b"weekday"), Zval::Long(wd));
        put(&mut a, "relative", Zval::Array(Rc::new(r)));
    }
    Ok(Zval::Array(Rc::new(a)))
}

/// strtotime's trailing `tz` token (parse_date.re: `"("? [A-Za-z]{1,6} ")"?`
/// or `[A-Z][a-z]+([_/-][A-Za-z]+)+`) resolved like timelib_parse_zone:
/// abbreviation first (fixed offset), then identifier. Returns the text
/// before the token, the zone to anchor the wall time in, and its label.
pub(crate) fn split_trailing_zone(s: &str) -> Option<(&str, ZoneRef, String)> {
    let t = s.trim_end();
    let start = t.rfind([' ', '\t'])? + 1;
    let tok = &t[start..];
    let inner = tok.strip_prefix('(').unwrap_or(tok);
    let inner = inner.strip_suffix(')').unwrap_or(inner);
    let short = (1..=6).contains(&inner.len()) && inner.bytes().all(|b| b.is_ascii_alphabetic());
    let long = {
        let b = inner.as_bytes();
        let mut i = 1;
        while i < b.len() && b[i].is_ascii_lowercase() {
            i += 1;
        }
        let mut groups = 0;
        let mut ok = !b.is_empty() && b[0].is_ascii_uppercase() && i > 1;
        while ok && i < b.len() {
            ok = matches!(b[i], b'_' | b'/' | b'-') && b.get(i + 1).is_some_and(u8::is_ascii_alphabetic);
            i += 1;
            while i < b.len() && b[i].is_ascii_alphabetic() {
                i += 1;
            }
            groups += 1;
        }
        ok && groups > 0
    };
    if !short && !long {
        return None;
    }
    let rest = t[..start].trim_end();
    if inner.len() < 6 && inner != "UTC" {
        if let Some((dst, off)) = abbr_lookup(inner.as_bytes()) {
            let label = inner.to_ascii_uppercase();
            return Some((rest, ZoneRef::Abbr { off, dst: dst != 0, label: label.clone() }, label));
        }
    }
    if php_types::tz::is_valid_zone(inner) {
        return Some((rest, resolve_zone(inner)?, inner.to_string()));
    }
    None
}

/// [`zone_wall_to_epoch`] with timelib's `dst` hint (`do_adjust_timezone`) of a
/// time struct that already carries its zone: a zone ID parsed from the string
/// leaves `dst` at TIMELIB_UNSET (non-zero → `Some(true)`); an existing
/// DateTime (setTime, modify, add) or mktime's "now" passes its own DST flag.
pub(crate) fn wall_to_epoch_dst(zr: &ZoneRef, wall: i64, dst: Option<bool>) -> i64 {
    match zr {
        ZoneRef::Named(n) => php_types::tz::wall_to_epoch_timelib(n, wall, dst).unwrap_or(wall),
        _ => zone_wall_to_epoch(zr, wall),
    }
}

/// timelib's `t->dst` of a time at `epoch` in `zr`.
pub(crate) fn dst_at(zr: &ZoneRef, epoch: i64) -> bool {
    match zr {
        ZoneRef::Named(n) => php_types::tz::offset_at(n, epoch).is_some_and(|i| i.isdst),
        ZoneRef::Abbr { dst, .. } => *dst,
        _ => false,
    }
}

/// A trailing numeric zone correction (timelib `timelib_parse_tz_cor`, with the
/// `GMT` prefix `timelib_parse_zone` skips): `10:00 +05:00`, `10:00+0500`,
/// `tomorrow GMT-3`. Returns the rest, the offset in seconds and PHP's label
/// (`+05:00`). An attached correction must follow a time (`HH:MM`), so a date's
/// own dashes (`2024-03-03`) never split.
pub(crate) fn split_trailing_offset(s: &str) -> Option<(&str, i64, String)> {
    let t = s.trim_end();
    let b = t.as_bytes();
    let sign_at = t.rfind(['+', '-'])?;
    let digits = &t[sign_at + 1..];
    let (h, m) = match digits.len() {
        1 | 2 if digits.bytes().all(|c| c.is_ascii_digit()) => (digits.parse::<i64>().ok()?, 0),
        3 | 4 if digits.bytes().all(|c| c.is_ascii_digit()) => {
            let n: i64 = digits.parse().ok()?;
            (n / 100, n % 100)
        }
        5 if digits.as_bytes()[2] == b':' && digits.bytes().enumerate().all(|(i, c)| i == 2 || c.is_ascii_digit()) => {
            (digits[..2].parse().ok()?, digits[3..].parse().ok()?)
        }
        _ => return None,
    };
    let mut rest = &t[..sign_at];
    if rest.len() >= 3 && rest[rest.len() - 3..].eq_ignore_ascii_case("gmt") {
        rest = &rest[..rest.len() - 3];
    } else if !rest.ends_with([' ', '\t']) {
        // Attached to the preceding token: only after a time of day.
        let tail = rest.rsplit([' ', '\t', 'T', 't']).next().unwrap_or("");
        let p: Vec<&str> = tail.split(':').collect();
        if !(2..=3).contains(&p.len()) || !p.iter().all(|x| !x.is_empty() && x.len() <= 2 && x.bytes().all(|c| c.is_ascii_digit())) {
            return None;
        }
    }
    let rest = rest.trim_end();
    if rest.is_empty() || m >= 60 || h > 24 || b.is_empty() {
        return None;
    }
    let off = (h * 3600 + m * 60) * if t.as_bytes()[sign_at] == b'-' { -1 } else { 1 };
    Some((rest, off, format!("{}{:02}:{:02}", if off < 0 { '-' } else { '+' }, h, m)))
}
