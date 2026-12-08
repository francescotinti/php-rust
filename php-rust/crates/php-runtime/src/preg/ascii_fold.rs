//! PCRE `/i` without `/u`: byte-oriented, ASCII-only case folding. PHP's
//! PCRE2 runs with its default C-locale tables, so `/\xe9/i` does NOT match
//! "\xc9". The `regex` crate's case-insensitive flag applies full Unicode
//! simple folding instead — a divergence on the Latin-1 view preg.rs gives
//! non-`/u` subjects and, on large alternations, a ~70x compile cost
//! (Doctrine Inflector's uninflected-word regex: 14 ms vs 0.2 ms).
//!
//! regex-syntax with Unicode OFF folds exactly like PCRE's C tables (ASCII
//! only, applied to a class before its negation). Its byte-level HIR maps
//! 1:1 onto the Latin-1 char view (byte b ↔ char U+00b), so the HIR is
//! rebuilt over chars and printed back (regex-syntax's printer round-trips)
//! for a flag-free `RegexBuilder`. Also used for an inline `(?i…)` group
//! without the `/i` flag ([`inline_i`]), which PCRE folds the same way.
use regex_syntax::hir::{Class, ClassBytes, ClassUnicode, ClassUnicodeRange, Hir, HirKind};

/// The PCRE-folded equivalent of the Latin-1-decoded `body`, or `None` when
/// it does not parse in byte mode (the caller keeps its existing path).
pub(super) fn ascii_fold(body: &str, ci: bool, multi_line: bool, dot_nl: bool, ws: bool, swap_greed: bool) -> Option<String> {
    // High chars of the Latin-1 view become `\xHH`, i.e. their original byte.
    let mut src = String::with_capacity(body.len());
    for c in body.chars() {
        if (c as u32) < 0x80 {
            src.push(c);
        } else if (c as u32) <= 0xFF {
            src.push_str(&format!("\\x{:02X}", c as u32));
        } else {
            return None;
        }
    }
    let hir = regex_syntax::ParserBuilder::new()
        .unicode(false)
        .utf8(false)
        .case_insensitive(ci)
        .multi_line(multi_line)
        .dot_matches_new_line(dot_nl)
        .ignore_whitespace(ws)
        .swap_greed(swap_greed)
        .build()
        .parse(&src)
        .ok()?;
    Some(to_chars(&hir).to_string())
}

fn chars_of(c: &ClassBytes) -> ClassUnicode {
    ClassUnicode::new(c.ranges().iter().map(|r| ClassUnicodeRange::new(r.start() as char, r.end() as char)))
}

/// Byte-level HIR → the same matcher over Latin-1 chars.
fn to_chars(h: &Hir) -> Hir {
    match h.kind() {
        HirKind::Literal(lit) => Hir::literal(lit.0.iter().map(|&b| b as char).collect::<String>().into_bytes()),
        HirKind::Class(Class::Bytes(c)) => Hir::class(Class::Unicode(chars_of(c))),
        HirKind::Class(Class::Unicode(_)) | HirKind::Empty | HirKind::Look(_) => h.clone(),
        HirKind::Repetition(r) => {
            let mut r = r.clone();
            r.sub = Box::new(to_chars(&r.sub));
            Hir::repetition(r)
        }
        HirKind::Capture(c) => {
            let mut c = c.clone();
            c.sub = Box::new(to_chars(&c.sub));
            Hir::capture(c)
        }
        HirKind::Concat(subs) => Hir::concat(subs.iter().map(to_chars).collect()),
        HirKind::Alternation(subs) => Hir::alternation(subs.iter().map(to_chars).collect()),
    }
}

/// Whether `body` turns case-insensitivity on inline: `(?i)`, `(?mi:`, …
pub(super) fn inline_i(body: &str) -> bool {
    body.match_indices("(?").any(|(i, _)| {
        body[i + 2..].bytes().take_while(|b| b.is_ascii_alphabetic() || *b == b'-').take_while(|b| *b != b'-').any(|b| b == b'i')
    })
}
