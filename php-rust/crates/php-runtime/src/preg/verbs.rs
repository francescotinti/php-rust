//! PCRE2 start-of-pattern verbs and `/u` POSIX classes.
//!
//! `(*UTF)`/`(*UTF8)` switch UTF mode on like the `u` modifier; `(*UCP)` is what
//! PHP's `u` already implies (php_pcre.c compiles `/u` with PCRE2_UCP); `(*LF)`
//! and `(*BSR_UNICODE)` are the defaults; the limit/optimisation verbs change no
//! match result here. Any other verb (`(*CR)`, `(*CRLF)`, `(*NOTEMPTY)`, …) is
//! left in place, so the pattern fails to compile rather than match differently.
//!
//! Under UCP the POSIX classes are Unicode-aware (`[[:alpha:]]` is `\p{L}`); the
//! Rust engines keep them ASCII, so `/u` patterns get the property equivalents.

/// Strip the leading verbs of a pattern body: the remaining body offset and
/// whether one of them turned UTF mode on.
pub(crate) fn strip(body: &[u8]) -> (usize, bool) {
    let mut at = 0;
    let mut utf = false;
    while body[at..].starts_with(b"(*") {
        let Some(close) = body[at..].iter().position(|&c| c == b')') else { break };
        let verb = &body[at + 2..at + close];
        let name = verb.split(|&c| c == b'=').next().unwrap_or(verb);
        let known = match name {
            b"UTF" | b"UTF8" => {
                utf = true;
                true
            }
            b"UCP" | b"LF" | b"BSR_UNICODE" | b"NO_AUTO_POSSESS" | b"NO_START_OPT" | b"NO_DOTSTAR_ANCHOR"
            | b"NO_JIT" => verb.len() == name.len(),
            b"LIMIT_MATCH" | b"LIMIT_RECURSION" | b"LIMIT_DEPTH" | b"LIMIT_HEAP" => {
                verb.len() > name.len() + 1 && verb[name.len() + 1..].iter().all(u8::is_ascii_digit)
            }
            _ => false,
        };
        if !known {
            break;
        }
        at += close + 1;
    }
    (at, utf)
}

/// The body after its leading verbs, and the effective modifiers (`(*UTF)` adds `u`).
pub(crate) fn split<'a>(body: &'a [u8], flags: &[u8]) -> (&'a [u8], Vec<u8>) {
    let (skip, utf) = strip(body);
    let mut f = flags.to_vec();
    if utf && !f.contains(&b'u') {
        f.push(b'u');
    }
    (&body[skip..], f)
}

/// The UCP meaning of a POSIX class name, as class-item text (no brackets).
fn ucp_class(name: &str) -> Option<&'static str> {
    Some(match name {
        "alpha" => r"\p{L}",
        "alnum" => r"\p{L}\p{N}",
        "digit" => r"\p{Nd}",
        "lower" => r"\p{Ll}",
        "upper" => r"\p{Lu}",
        "word" => r"\p{L}\p{N}_",
        "space" => r"\s",
        "blank" => r"\p{Zs}\t",
        "cntrl" => r"\p{Cc}",
        // Negations with a single-item complement (the multi-property ones keep
        // their ASCII meaning: a class item cannot negate a union).
        "^alpha" => r"\P{L}",
        "^digit" => r"\P{Nd}",
        "^lower" => r"\P{Ll}",
        "^upper" => r"\P{Lu}",
        "^space" => r"\S",
        "^cntrl" => r"\P{Cc}",
        _ => return None,
    })
}

/// Rewrite the POSIX classes inside character classes of a `/u` body to their
/// Unicode-property equivalents. `None` when there is nothing to rewrite.
pub(crate) fn ucp_posix(body: &str) -> Option<String> {
    if !body.contains("[:") {
        return None;
    }
    let b = body.as_bytes();
    let mut out = String::with_capacity(body.len() + 16);
    let (mut i, mut in_class, mut changed) = (0, false, false);
    let mut seg = 0;
    while i < b.len() {
        match b[i] {
            b'\\' => i += 2,
            b'[' if !in_class => {
                in_class = true;
                i += 1;
                if b.get(i) == Some(&b'^') {
                    i += 1;
                }
                if b.get(i) == Some(&b']') {
                    i += 1;
                }
            }
            b'[' if b.get(i + 1) == Some(&b':') => {
                let rest = &body[i + 2..];
                let end = rest.find(":]");
                let rep = end.and_then(|e| ucp_class(&rest[..e]).map(|r| (e, r)));
                match rep {
                    Some((e, r)) => {
                        out.push_str(&body[seg..i]);
                        out.push_str(r);
                        i += 2 + e + 2;
                        seg = i;
                        changed = true;
                    }
                    None => i += 2 + end.map_or(0, |e| e + 2),
                }
            }
            b']' if in_class => {
                in_class = false;
                i += 1;
            }
            _ => i += 1,
        }
    }
    if !changed {
        return None;
    }
    out.push_str(&body[seg.min(body.len())..]);
    Some(out)
}
