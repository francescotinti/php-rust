//! Pattern-syntax helpers for the PCRE → Rust/oniguruma translation (moved out of
//! `preg.rs`, line cap).

/// A numbered subroutine call `(?N)` / `(?-N)` / `(?+N)` opening at `i`, resolved
/// against `opened` (capturing groups opened before `i`): `(group, width)`.
pub(super) fn parse_call(b: &[u8], i: usize, opened: usize, n_groups: usize) -> Option<(usize, usize)> {
    if b.get(i + 1) != Some(&b'?') {
        return None;
    }
    let mut j = i + 2;
    let sign = match b.get(j) {
        Some(&c @ (b'-' | b'+')) => { j += 1; Some(c) }
        _ => None,
    };
    let d0 = j;
    while j < b.len() && b[j].is_ascii_digit() {
        j += 1;
    }
    if j == d0 || b.get(j) != Some(&b')') {
        return None;
    }
    let n: usize = std::str::from_utf8(&b[d0..j]).ok()?.parse().ok()?;
    let g = match sign {
        Some(b'-') => (opened + 1).checked_sub(n)?,
        Some(_) => opened + n,
        None => n,
    };
    (g >= 1 && g <= n_groups).then_some((g, j + 1 - i))
}

/// Whether the `(` at `i` opens a capturing group (named or plain).
pub(super) fn opens_capture(b: &[u8], i: usize) -> bool {
    if b.get(i + 1) != Some(&b'?') {
        return true;
    }
    match (b.get(i + 2), b.get(i + 3)) {
        (Some(b'<'), Some(d)) => *d != b'=' && *d != b'!',
        (Some(b'P'), Some(b'<')) | (Some(b'\''), _) => true,
        _ => false,
    }
}

/// Under `/x`, PCRE (no `xx`) treats whitespace and `#` inside a character class as
/// literals, while the `regex` crate's `ignore_whitespace` drops them there too
/// (Blade's `@foreach ($x as $y)` scan relies on `[ \t]*`). Rewrite them as `\xHH`
/// escapes; `None` = nothing to change.
pub(super) fn x_class_literals(body: &str) -> Option<String> {
    let b = body.as_bytes();
    let mut out: Vec<u8> = Vec::with_capacity(b.len() + 8);
    let (mut in_class, mut changed, mut i) = (false, false, 0);
    while i < b.len() {
        let c = b[i];
        if c == b'\\' && i + 1 < b.len() {
            out.extend_from_slice(&b[i..i + 2]);
            i += 2;
            continue;
        }
        if !in_class {
            if c == b'[' {
                in_class = true;
                out.push(c);
                i += 1;
                // A leading `^` and then a leading `]` are literal members.
                if b.get(i) == Some(&b'^') {
                    out.push(b'^');
                    i += 1;
                }
                if b.get(i) == Some(&b']') {
                    out.push(b']');
                    i += 1;
                }
                continue;
            }
        } else if c == b'[' && b.get(i + 1) == Some(&b':') {
            // POSIX class `[:name:]` inside a class: copy through its closing `:]`.
            if let Some(end) = b[i + 2..].windows(2).position(|w| w == b":]") {
                out.extend_from_slice(&b[i..i + 2 + end + 2]);
                i += 2 + end + 2;
                continue;
            }
        } else if c == b']' {
            in_class = false;
        } else if c == b'#' || c.is_ascii_whitespace() {
            out.extend_from_slice(format!("\\x{:02X}", c).as_bytes());
            changed = true;
            i += 1;
            continue;
        }
        out.push(c);
        i += 1;
    }
    if changed { String::from_utf8(out).ok() } else { None }
}
