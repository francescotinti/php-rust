//! S-195 lot 18 — `ini_parse_quantity()`: Zend/zend_ini.c, `zend_ini_parse_quantity_internal` (signed result).

use php_runtime::Ctx;
use php_types::{Diag, PhpError, Zval};

fn ws(c: u8) -> bool {
    matches!(c, b' ' | b'\t' | b'\n' | b'\r' | 0x0b | 0x0c)
}

/// `smart_str_append_escaped`: control bytes, the backslash and bytes over 126 made visible.
fn esc(s: &[u8]) -> String {
    let mut o = String::new();
    for &c in s {
        match c {
            b'\n' => o.push_str("\\n"),
            b'\r' => o.push_str("\\r"),
            b'\t' => o.push_str("\\t"),
            0x0c => o.push_str("\\f"),
            0x0b => o.push_str("\\v"),
            b'\\' => o.push_str("\\\\"),
            0x1b => o.push_str("\\e"),
            c if !(32..=126).contains(&c) => o.push_str(&format!("\\x{c:02X}")),
            c => o.push(c as char),
        }
    }
    o
}

/// `zend_ini_consume_quantity_prefix`: where strtoul would start reading digits.
fn consume(v: &[u8], d: usize, end: usize, base: u32) -> usize {
    let at = |i: usize| v.get(i).copied().unwrap_or(0);
    let mut dc = d;
    while dc < end && ws(v[dc]) {
        dc += 1;
    }
    if at(dc) == b'+' || at(dc) == b'-' {
        dc += 1;
    }
    if at(dc) == b'0' && !at(dc + 1).is_ascii_digit() {
        if dc + 1 == end {
            return dc;
        }
        match at(dc + 1) {
            b'x' | b'X' | b'o' | b'O' => dc += 2,
            b'b' | b'B' if base != 16 => dc += 2,
            _ => {}
        }
    }
    dc
}

fn quantity(v: &[u8], signed: bool) -> (i64, Option<String>) {
    let at = |i: usize| v.get(i).copied().unwrap_or(0);
    let (mut d, mut end) = (0usize, v.len());
    while d < end && ws(v[d]) {
        d += 1;
    }
    while d < end && ws(v[end - 1]) {
        end -= 1;
    }
    if d == end {
        return (0, None);
    }
    let mut neg = false;
    if v[d] == b'+' {
        d += 1;
    } else if v[d] == b'-' {
        neg = true;
        d += 1;
    }
    let no_digits = || {
        format!(
            "Invalid quantity \"{}\": no valid leading digits, interpreting as \"0\" for backwards compatibility",
            esc(v)
        )
    };
    if !at(d).is_ascii_digit() {
        return (0, Some(no_digits()));
    }
    let mut base = 0u32;
    if v[d] == b'0' && !at(d + 1).is_ascii_digit() {
        if d + 1 == end {
            return (0, None);
        }
        match at(d + 1) {
            b'g' | b'G' | b'm' | b'M' | b'k' | b'K' => {}
            b'x' | b'X' => base = 16,
            b'o' | b'O' => base = 8,
            b'b' | b'B' => base = 2,
            c => {
                return (
                    0,
                    Some(format!(
                        "Invalid prefix \"0{}\", interpreting as \"0\" for backwards compatibility",
                        c as char
                    )),
                )
            }
        }
        if base != 0 {
            d += 2;
            if d == end || d != consume(v, d, end, base) {
                return (
                    0,
                    Some(format!(
                        "Invalid quantity \"{}\": no digits after base prefix, interpreting as \"0\" for backwards compatibility",
                        esc(v)
                    )),
                );
            }
        }
    }
    // strtoul: base 0 reads a leading zero as octal.
    let radix = if base != 0 { base } else if v[d] == b'0' { 8 } else { 10 };
    let mut ret: u64 = 0;
    let mut overflow = false;
    let mut de = d;
    while let Some(dig) = (at(de) as char).to_digit(radix) {
        match ret.checked_mul(radix as u64).and_then(|r| r.checked_add(dig as u64)) {
            Some(r) => ret = r,
            None => overflow = true,
        }
        de += 1;
    }
    if overflow {
        ret = u64::MAX;
    } else if !signed {
        // Only "-1" is let through (the usual spelling of "no limit").
        if neg && ret == 1 && de == end {
            ret = u64::MAX;
        } else if neg {
            overflow = true;
        }
    } else if neg && ret == 1u64 << 63 {
        ret = ret.wrapping_neg();
    } else if (ret as i64) < 0 {
        overflow = true;
    } else if neg {
        ret = ret.wrapping_neg();
    }
    if de == d {
        return (0, Some(no_digits()));
    }
    while de < end && ws(v[de]) {
        de += 1;
    }
    if de != end {
        let last = &v[end - 1..end];
        let factor: i64 = match last[0] {
            b'g' | b'G' => 1 << 30,
            b'm' | b'M' => 1 << 20,
            b'k' | b'K' => 1 << 10,
            _ => {
                return (
                    ret as i64,
                    Some(format!(
                        "Invalid quantity \"{}\": unknown multiplier \"{}\", interpreting as \"{}\" for backwards compatibility",
                        esc(v),
                        esc(last),
                        esc(&v[..de])
                    )),
                )
            }
        };
        if !overflow && !signed {
            overflow = ret > u64::MAX / factor as u64;
        } else if !overflow {
            let s = ret as i64;
            overflow = if s > 0 { s > i64::MAX / factor } else { s < i64::MIN / factor };
        }
        ret = ret.wrapping_mul(factor as u64);
        if de != end - 1 {
            return (
                ret as i64,
                Some(format!(
                    "Invalid quantity \"{}\", interpreting as \"{}{}\" for backwards compatibility",
                    esc(v),
                    esc(&v[..de]),
                    esc(last)
                )),
            );
        }
    }
    if overflow {
        return (
            ret as i64,
            Some(format!(
                "Invalid quantity \"{}\": value is out of range, using overflow result for backwards compatibility",
                esc(v)
            )),
        );
    }
    (ret as i64, None)
}

/// `ini_parse_quantity(string $shorthand): int`.
pub fn ini_parse_quantity(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let Some(a) = args.first() else {
        return Err(PhpError::ArgumentCountError(
            "ini_parse_quantity() expects exactly 1 argument, 0 given".to_string(),
        ));
    };
    let s = ctx.to_zstr(a);
    let (n, err) = quantity(s.as_bytes(), true);
    if let Some(e) = err {
        ctx.diags.push(Diag::Warning(e));
    }
    Ok(Zval::Long(n))
}

/// `zend_ini_parse_uquantity_warn` (the unsigned reading), behind ext/zend_test's `zend_test_zend_ini_parse_uquantity()`.
pub fn ini_parse_uquantity(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let Some(a) = args.first() else { return Ok(Zval::Long(0)) };
    let s = ctx.to_zstr(a);
    let (n, err) = quantity(s.as_bytes(), false);
    if let Some(e) = err {
        ctx.diags.push(Diag::Warning(e));
    }
    Ok(Zval::Long(n))
}
