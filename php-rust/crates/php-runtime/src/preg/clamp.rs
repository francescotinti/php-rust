//! Non-`/u` pattern rewrites to PCRE's ASCII class meaning (moved out of `preg.rs`, line cap).

/// For the `regex` attempt of a non-`/u` pattern (subject chars all <= U+00FF):
/// intersect every top-level negated class with `[\x00-\xFF]` (`[^X]` →
/// `[\x00-\xFF&&[^X]]`, same matches, small automaton) and give `\d\w\s`
/// and their negations PCRE's ASCII meaning everywhere — inside a class too,
/// which `asciify_class_escapes` cannot do for the fancy fallback. Nested
/// `[…]`/POSIX `[:…:]` and a leading literal `]` are honoured; `None` when
/// nothing changed or the classes do not balance.
pub(super) fn clamp_negated_classes(body: &str) -> Option<String> {
    // PCRE byte-mode class escapes as `regex` class items (a negated one as a
    // nested class, which `regex` — unlike the fancy fallback — accepts).
    fn class_esc(e: u8) -> Option<&'static [u8]> {
        Some(match e {
            b'd' => b"0-9",
            b'w' => b"0-9A-Za-z_",
            b's' => b"\\x20\\t\\n\\x0B\\f\\r",
            b'D' => b"[^0-9]",
            b'W' => b"[^0-9A-Za-z_]",
            b'S' => b"[^\\x20\\t\\n\\x0B\\f\\r]",
            _ => return None,
        })
    }
    let b = body.as_bytes();
    let mut out: Vec<u8> = Vec::with_capacity(b.len() + 32);
    let mut i = 0;
    let mut changed = false;
    while i < b.len() {
        match b[i] {
            b'\\' if i + 1 < b.len() => {
                match b[i + 1] {
                    e @ (b'd' | b'w' | b's') => { out.push(b'['); out.extend_from_slice(class_esc(e).unwrap()); out.push(b']'); changed = true; }
                    e @ (b'D' | b'W' | b'S') => { out.extend_from_slice(b"[\\x00-\\xFF&&"); out.extend_from_slice(class_esc(e).unwrap()); out.push(b']'); changed = true; }
                    _ => out.extend_from_slice(&b[i..i + 2]),
                }
                i += 2;
            }
            b'[' => {
                // One class, depth-aware like `regex`'s parser; a leading `]` is literal.
                let neg = b.get(i + 1) == Some(&b'^');
                let mut j = i + 1 + neg as usize;
                let mut inner: Vec<u8> = b[i..j].to_vec();
                if b.get(j) == Some(&b']') {
                    inner.push(b']');
                    j += 1;
                }
                let mut depth = 1;
                while j < b.len() && depth > 0 {
                    match b[j] {
                        b'\\' if j + 1 < b.len() => {
                            match class_esc(b[j + 1]) {
                                Some(r) => { inner.extend_from_slice(r); changed = true; }
                                None => inner.extend_from_slice(&b[j..j + 2]),
                            }
                            j += 2;
                            continue;
                        }
                        b'[' => depth += 1,
                        b']' => depth -= 1,
                        _ => {}
                    }
                    inner.push(b[j]);
                    j += 1;
                }
                if depth != 0 {
                    return None; // unbalanced: leave the pattern alone
                }
                if neg {
                    out.extend_from_slice(b"[\\x00-\\xFF&&");
                    out.extend_from_slice(&inner);
                    out.push(b']');
                    changed = true;
                } else {
                    out.extend_from_slice(&inner);
                }
                i = j;
            }
            c => {
                out.push(c);
                i += 1;
            }
        }
    }
    if !changed {
        return None;
    }
    String::from_utf8(out).ok()
}

/// Rewrite `\d`/`\s`/`\w` (and negations, and `\b`/`\B`) to their PCRE
/// byte-mode ASCII equivalents for a non-`/u` pattern: the str engines
/// default every class escape to Unicode, but PCRE without UTF-8 is
/// ASCII-only (byte 0xA0 — U+00A0 in the Latin1 subject view — is `\S`).
/// `\b`/`\B` use the engines' `(?-u:\b)` ASCII form (valid in str mode since
/// a boundary matches a position, not bytes). Returns `None` when nothing
/// needed rewriting, or when a NEGATED escape appears inside a character
/// class (`[\S]` has no plain expansion — keep the Unicode build).
pub(super) fn asciify_class_escapes(body: &str) -> Option<String> {
    let b = body.as_bytes();
    let mut out: Vec<u8> = Vec::with_capacity(b.len() + 16);
    let mut i = 0;
    let mut in_class = false;
    let mut changed = false;
    while i < b.len() {
        let c = b[i];
        if c == b'\\' && i + 1 < b.len() {
            let e = b[i + 1];
            let rewrite: Option<&[u8]> = if in_class {
                match e {
                    b'd' => Some(b"0-9"),
                    b'w' => Some(b"0-9A-Za-z_"),
                    // `\x20` instead of a literal space: `/x` mode strips
                    // whitespace inside classes in the str engines.
                    b's' => Some(b"\\x20\\t\\n\\x0B\\f\\r"),
                    b'D' | b'S' | b'W' => return None,
                    _ => None,
                }
            } else {
                match e {
                    b'd' => Some(b"[0-9]"),
                    b'D' => Some(b"[^0-9]"),
                    b'w' => Some(b"[0-9A-Za-z_]"),
                    b'W' => Some(b"[^0-9A-Za-z_]"),
                    b's' => Some(b"[\\x20\\t\\n\\x0B\\f\\r]"),
                    b'S' => Some(b"[^\\x20\\t\\n\\x0B\\f\\r]"),
                    // `\b`/`\B` stay Unicode: `(?-u:\b)` is rejected by the
                    // fancy fallback, and a lookaround expansion would evict
                    // every `\b` pattern from the fast engine. Pre-existing
                    // (documented) divergence on Latin1-view word boundaries.
                    _ => None,
                }
            };
            match rewrite {
                Some(r) => {
                    out.extend_from_slice(r);
                    changed = true;
                }
                None => out.extend_from_slice(&b[i..i + 2]),
            }
            i += 2;
            continue;
        }
        if in_class {
            if c == b']' {
                in_class = false;
            }
        } else if c == b'[' {
            in_class = true;
        }
        out.push(c);
        i += 1;
    }
    if !changed {
        return None;
    }
    String::from_utf8(out).ok()
}
