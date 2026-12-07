//! `fnmatch()` — PHP hands the pattern to the C library; this is a port of
//! glibc's `fnmatch` matching rules (C locale): `*`, `?`, bracket expressions
//! with `!`/`^`, ranges and `[:class:]`, backslash escapes, and the
//! FNM_NOESCAPE / FNM_PATHNAME / FNM_PERIOD / FNM_CASEFOLD flags. An
//! unterminated `[` is a literal; a pattern ending in an escape never matches.

use php_runtime::Ctx;
use php_types::{convert, Diag, PhpError, Zval};

const PATHNAME: i64 = 1;
const NOESCAPE: i64 = 2;
const PERIOD: i64 = 4;
const CASEFOLD: i64 = 16;
const MAXPATHLEN: usize = 4096;

pub fn fnmatch(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    if args.len() < 2 || args.len() > 3 {
        let q = if args.len() < 2 { "at least 2" } else { "at most 3" };
        return Err(PhpError::ArgumentCountError(format!("fnmatch() expects {q} arguments, {} given", args.len())));
    }
    let pattern = ctx.to_zstr(&args[0]).as_bytes().to_vec();
    let filename = ctx.to_zstr(&args[1]).as_bytes().to_vec();
    let flags = args.get(2).map_or(0, |v| convert::to_long_cast(v, &mut ctx.diags));
    for (what, s) in [("Filename", &filename), ("Pattern", &pattern)] {
        if s.len() >= MAXPATHLEN {
            ctx.diags.push(Diag::Warning(format!(
                "fnmatch(): {what} exceeds the maximum allowed length of {MAXPATHLEN} characters"
            )));
            return Ok(Zval::Bool(false));
        }
    }
    Ok(Zval::Bool(fn_match(&pattern, 0, &filename, 0, flags)))
}

fn fold(c: u8, flags: i64) -> u8 {
    if flags & CASEFOLD != 0 { c.to_ascii_lowercase() } else { c }
}

/// A period at `si` that FNM_PERIOD reserves for a literal `.`.
fn leading_period(s: &[u8], si: usize, flags: i64) -> bool {
    flags & PERIOD != 0 && s[si] == b'.' && (si == 0 || (flags & PATHNAME != 0 && s[si - 1] == b'/'))
}

fn fn_match(p: &[u8], mut pi: usize, s: &[u8], mut si: usize, flags: i64) -> bool {
    let pathname = flags & PATHNAME != 0;
    while pi < p.len() {
        match p[pi] {
            b'?' => {
                if si == s.len() || (pathname && s[si] == b'/') || leading_period(s, si, flags) {
                    return false;
                }
                pi += 1;
                si += 1;
            }
            b'*' => {
                while pi < p.len() && p[pi] == b'*' {
                    pi += 1;
                }
                if si < s.len() && leading_period(s, si, flags) {
                    return false;
                }
                if pi == p.len() {
                    return !(pathname && s[si..].contains(&b'/'));
                }
                let mut k = si;
                loop {
                    if fn_match(p, pi, s, k, flags) {
                        return true;
                    }
                    if k == s.len() || (pathname && s[k] == b'/') {
                        return false;
                    }
                    k += 1;
                }
            }
            b'[' => match bracket(p, pi + 1, flags) {
                Some((set_end, matcher)) => {
                    if si == s.len() || (pathname && s[si] == b'/') || leading_period(s, si, flags) {
                        return false;
                    }
                    if !matcher(fold(s[si], flags)) {
                        return false;
                    }
                    pi = set_end;
                    si += 1;
                }
                None => {
                    if si == s.len() || s[si] != b'[' {
                        return false;
                    }
                    pi += 1;
                    si += 1;
                }
            },
            c => {
                let c = if c == b'\\' && flags & NOESCAPE == 0 {
                    pi += 1;
                    match p.get(pi) {
                        Some(&e) => e,
                        None => return false,
                    }
                } else {
                    c
                };
                if si == s.len() || fold(s[si], flags) != fold(c, flags) {
                    return false;
                }
                pi += 1;
                si += 1;
            }
        }
    }
    si == s.len()
}

fn class_has(name: &[u8], c: u8) -> Option<bool> {
    Some(match name {
        b"alnum" => c.is_ascii_alphanumeric(),
        b"alpha" => c.is_ascii_alphabetic(),
        b"blank" => c == b' ' || c == b'\t',
        b"cntrl" => c.is_ascii_control(),
        b"digit" => c.is_ascii_digit(),
        b"graph" => c.is_ascii_graphic(),
        b"lower" => c.is_ascii_lowercase(),
        b"print" => c.is_ascii_graphic() || c == b' ',
        b"punct" => c.is_ascii_punctuation(),
        b"space" => matches!(c, b' ' | b'\t' | b'\n' | b'\r' | 0x0b | 0x0c),
        b"upper" => c.is_ascii_uppercase(),
        b"xdigit" => c.is_ascii_hexdigit(),
        _ => return None,
    })
}

enum Item {
    One(u8),
    Range(u8, u8),
    Class(Vec<u8>),
}

/// Parse a bracket expression starting after `[`: the index past its `]` and
/// a predicate over the (case-folded) subject byte; `None` when unterminated.
fn bracket(p: &[u8], mut i: usize, flags: i64) -> Option<(usize, impl Fn(u8) -> bool)> {
    let negate = matches!(p.get(i), Some(b'!' | b'^'));
    if negate {
        i += 1;
    }
    let mut items = Vec::new();
    let mut first = true;
    loop {
        let c = *p.get(i)?;
        if c == b']' && !first {
            i += 1;
            break;
        }
        first = false;
        if c == b'[' && p.get(i + 1) == Some(&b':') {
            if let Some(end) = p[i + 2..].windows(2).position(|w| w == b":]") {
                items.push(Item::Class(p[i + 2..i + 2 + end].to_vec()));
                i += end + 4;
                continue;
            }
        }
        let lo = if c == b'\\' && flags & NOESCAPE == 0 {
            i += 1;
            *p.get(i)?
        } else {
            c
        };
        i += 1;
        // `a-[:class:]`: glibc reads the class (not a `[` range end); the
        // range itself is ill-formed, so keep both ends as plain members.
        if p.get(i) == Some(&b'-') && p.get(i + 1) == Some(&b'[') && p.get(i + 2) == Some(&b':') {
            if let Some(end) = p[i + 3..].windows(2).position(|w| w == b":]") {
                items.push(Item::One(fold(lo, flags)));
                items.push(Item::Class(p[i + 3..i + 3 + end].to_vec()));
                i += end + 5;
                continue;
            }
        }
        if p.get(i) == Some(&b'-') && p.get(i + 1).is_some_and(|&n| n != b']') {
            let mut hi = p[i + 1];
            i += 2;
            if hi == b'\\' && flags & NOESCAPE == 0 {
                hi = *p.get(i)?;
                i += 1;
            }
            items.push(Item::Range(fold(lo, flags), fold(hi, flags)));
        } else {
            items.push(Item::One(fold(lo, flags)));
        }
    }
    let matcher = move |c: u8| {
        let hit = items.iter().any(|it| match it {
            Item::One(x) => *x == c,
            Item::Range(a, b) => *a <= c && c <= *b,
            // An unknown class name makes the whole pattern fail (glibc).
            Item::Class(n) => class_has(n, c).unwrap_or(false),
        });
        hit != negate
    };
    Some((i, matcher))
}
