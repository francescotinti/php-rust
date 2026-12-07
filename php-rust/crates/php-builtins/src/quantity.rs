//! `ini_parse_quantity()` — port of Zend/zend_ini.c
//! `zend_ini_parse_quantity_internal` (signed result): optional sign, base
//! prefixes 0x/0o/0b, k/m/g multipliers, and the backwards-compatibility
//! warnings with their exact wording and escaping (8.5: never truncated).
//! Known gap: a non-ASCII byte in an "Invalid prefix" warning is printed as
//! its Latin-1 char (PHP prints the raw byte).

use php_runtime::Ctx;
use php_types::{Diag, PhpError, Zval};

fn is_ws(c: u8) -> bool {
    matches!(c, b' ' | b'\t' | b'\n' | b'\r' | 0x0b | 0x0c)
}

/// smart_str_append_escaped.
fn escaped(s: &[u8]) -> String {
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
            c if !(0x20..0x7f).contains(&c) => o.push_str(&format!("\\x{c:02X}")),
            c => o.push(c as char),
        }
    }
    o
}

fn digit_val(c: u8) -> Option<u32> {
    (c as char).to_digit(36)
}

/// The parsed value and the warning message, if any.
pub fn parse_quantity(value: &[u8]) -> (i64, Option<String>) {
    let mut lo = 0;
    let mut end = value.len();
    while lo < end && is_ws(value[lo]) {
        lo += 1;
    }
    while lo < end && is_ws(value[end - 1]) {
        end -= 1;
    }
    if lo == end {
        return (0, None);
    }
    let no_digits = || format!("Invalid quantity \"{}\": no valid leading digits, interpreting as \"0\" for backwards compatibility", escaped(value));
    let mut d = lo;
    let negative = value[d] == b'-';
    if value[d] == b'+' || value[d] == b'-' {
        d += 1;
    }
    if d >= end || !value[d].is_ascii_digit() {
        return (0, Some(no_digits()));
    }
    // No explicit prefix: ZEND_STRTOUL with base 0 (a leading 0 is octal).
    let mut base = if value[d] == b'0' { 8u32 } else { 10u32 };
    if value[d] == b'0' && !value.get(d + 1).is_some_and(u8::is_ascii_digit) {
        if d + 1 == end {
            return (0, None);
        }
        match value[d + 1] {
            b'g' | b'G' | b'm' | b'M' | b'k' | b'K' => {}
            p => {
                base = match p {
                    b'x' | b'X' => 16,
                    b'o' | b'O' => 8,
                    b'b' | b'B' => 2,
                    _ => {
                        return (0, Some(format!("Invalid prefix \"0{}\", interpreting as \"0\" for backwards compatibility", p as char)))
                    }
                };
                d += 2;
                if d == end || !value[d].is_ascii_alphanumeric() {
                    return (0, Some(format!("Invalid quantity \"{}\": no digits after base prefix, interpreting as \"0\" for backwards compatibility", escaped(value))));
                }
            }
        }
    }
    // ZEND_STRTOUL on the unsigned digits (ERANGE saturates).
    let mut de = d;
    let mut ret: u64 = 0;
    let mut overflow = false;
    while de < end {
        let Some(v) = digit_val(value[de]).filter(|&v| v < base) else { break };
        match ret.checked_mul(base as u64).and_then(|r| r.checked_add(v as u64)) {
            Some(r) => ret = r,
            None => {
                ret = u64::MAX;
                overflow = true;
            }
        }
        de += 1;
    }
    if de == d {
        return (0, Some(no_digits()));
    }
    if !overflow {
        if negative && ret == (i64::MAX as u64) + 1 {
            ret = 0u64.wrapping_sub(ret);
        } else if (ret as i64) < 0 {
            overflow = true;
        } else if negative {
            ret = 0u64.wrapping_sub(ret);
        }
    }
    while de < end && is_ws(value[de]) {
        de += 1;
    }
    let oor = || format!("Invalid quantity \"{}\": value is out of range, using overflow result for backwards compatibility", escaped(value));
    if de == end {
        return (ret as i64, overflow.then(oor));
    }
    let last = value[end - 1];
    let factor: u64 = match last {
        b'g' | b'G' => 1 << 30,
        b'm' | b'M' => 1 << 20,
        b'k' | b'K' => 1 << 10,
        _ => {
            return (ret as i64, Some(format!(
                "Invalid quantity \"{}\": unknown multiplier \"{}\", interpreting as \"{}\" for backwards compatibility",
                escaped(value), escaped(&[last]), escaped(&value[..de])
            )))
        }
    };
    if !overflow {
        let s = ret as i64;
        let f = factor as i64;
        overflow = if s > 0 { s > i64::MAX / f } else { s < i64::MIN / f };
    }
    let ret = ret.wrapping_mul(factor);
    if de != end - 1 {
        return (ret as i64, Some(format!(
            "Invalid quantity \"{}\", interpreting as \"{}{}\" for backwards compatibility",
            escaped(value), escaped(&value[..de]), escaped(&[last])
        )));
    }
    (ret as i64, overflow.then(oor))
}

pub fn ini_parse_quantity(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    if args.len() != 1 {
        return Err(PhpError::ArgumentCountError(format!("ini_parse_quantity() expects exactly 1 argument, {} given", args.len())));
    }
    let s = ctx.to_zstr(&args[0]).as_bytes().to_vec();
    let (v, warn) = parse_quantity(&s);
    if let Some(w) = warn {
        ctx.diags.push(Diag::Warning(w)); // zend_error: no function prefix
    }
    Ok(Zval::Long(v))
}
