//! `iconv_strlen` / `iconv_substr` / `iconv_strpos` / `iconv_strrpos` (ext/iconv)
//! on the mbstring codec tables. The prelude wrappers resolve the default charset
//! (`iconv.internal_encoding`, then `default_charset`) and turn the status code
//! into PHP's diagnostics: `__iconv_str(op, string, charset, a, b)` returns
//! `[status, value]` — 0 ok, 1 unknown charset, 2 illegal character, 3 offset
//! outside the haystack.

use super::*;

/// The characters of `s` in `codec`, or `None` for an illegal sequence (a byte
/// string that does not survive the decode/encode round trip).
fn chars_of(codec: &Codec, s: &[u8]) -> Option<Vec<char>> {
    let d = decode_bytes(codec, s);
    (iconv_encode(codec, &d, false, false).as_deref() == Some(s)).then(|| d.chars().collect())
}

fn find(hay: &[char], needle: &[char], from: usize) -> Option<usize> {
    (from..=hay.len().saturating_sub(needle.len())).find(|&i| hay[i..].starts_with(needle))
}

pub fn __iconv_str(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let arg = |i: usize| args.get(i).cloned().unwrap_or(Zval::Null);
    let status = |code: i64, v: Zval| {
        let mut a = PhpArray::new();
        let _ = a.append(Zval::Long(code));
        let _ = a.append(v);
        Ok(Zval::Array(std::rc::Rc::new(a)))
    };
    let op = convert::to_long_cast(&arg(0), ctx.diags);
    let s = ctx.to_zstr(&arg(1));
    let cs = ctx.to_zstr(&arg(2));
    let Some(enc) = resolve_encoding(cs.as_bytes()).filter(|e| !matches!(e.codec, Codec::HtmlEnt)) else {
        return status(1, Zval::Bool(false));
    };
    let Some(hay) = chars_of(&enc.codec, s.as_bytes()) else {
        return status(2, Zval::Bool(false));
    };
    let n = hay.len() as i64;
    match op {
        0 => status(0, Zval::Long(n)),
        1 => {
            let mut off = convert::to_long_cast(&arg(3), ctx.diags);
            if off < 0 {
                off = (off + n).max(0);
            }
            if off > n {
                return status(0, Zval::Str(PhpStr::new(Vec::new())));
            }
            let len = match arg(4) {
                Zval::Null => n - off,
                v => {
                    let l = convert::to_long_cast(&v, ctx.diags);
                    if l < 0 { (n - off + l).max(0) } else { l }
                }
            };
            let end = (off + len).min(n);
            let sub: String = hay[off as usize..end as usize].iter().collect();
            status(0, Zval::Str(PhpStr::new(iconv_encode(&enc.codec, &sub, false, false).unwrap_or_default())))
        }
        _ => {
            let needle_s = ctx.to_zstr(&arg(3));
            if needle_s.as_bytes().is_empty() {
                return status(0, Zval::Bool(false));
            }
            let Some(needle) = chars_of(&enc.codec, needle_s.as_bytes()) else {
                return status(2, Zval::Bool(false));
            };
            let found = if op == 2 {
                let mut off = convert::to_long_cast(&arg(4), ctx.diags);
                if off < 0 {
                    off += n;
                }
                if off < 0 || off > n {
                    return status(3, Zval::Bool(false));
                }
                find(&hay, &needle, off as usize)
            } else {
                (0..=hay.len().saturating_sub(needle.len())).rev().find(|&i| hay[i..].starts_with(&needle[..]))
            };
            status(0, found.map_or(Zval::Bool(false), |i| Zval::Long(i as i64)))
        }
    }
}
