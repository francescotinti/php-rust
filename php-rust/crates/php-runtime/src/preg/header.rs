//! Pattern header validation (delimiters + modifiers), a port of the checks at
//! the top of php_pcre.c `pcre_get_compiled_regex_cache_ex`. Returns PHP's
//! warning text (without the `fn(): ` prefix) for a malformed header.

/// PHP's `isspace` (includes `\v` and `\f`, which `is_ascii_whitespace` lacks for `\v`).
fn is_space(c: u8) -> bool {
    matches!(c, b' ' | b'\t' | b'\n' | b'\r' | 0x0b | 0x0c)
}

pub fn error(pattern: &[u8]) -> Option<String> {
    let ws = pattern.iter().take_while(|&&c| is_space(c)).count();
    let p = &pattern[ws..];
    let Some(&open) = p.first() else {
        return Some("Empty regular expression".into());
    };
    if open.is_ascii_alphanumeric() || open == b'\\' || open == 0 {
        return Some("Delimiter must not be alphanumeric, backslash, or NUL byte".into());
    }
    let close = match open {
        b'(' => b')',
        b'[' => b']',
        b'{' => b'}',
        b'<' => b'>',
        d => d,
    };
    let mut i = 1;
    let mut depth = 1;
    let end = loop {
        if i >= p.len() {
            return Some(if close == open {
                format!("No ending delimiter '{}' found", close as char)
            } else {
                format!("No ending matching delimiter '{}' found", close as char)
            });
        }
        let c = p[i];
        if c == b'\\' && i + 1 < p.len() {
            i += 1;
        } else if c == close {
            depth -= 1;
            if close == open || depth == 0 {
                break i;
            }
        } else if c == open && close != open {
            depth += 1;
        }
        i += 1;
    };
    for &m in &p[end + 1..] {
        match m {
            b'i' | b'm' | b's' | b'x' | b'A' | b'D' | b'S' | b'U' | b'X' | b'u' | b'n' | b'r'
            | b'J' | b' ' | b'\n' | b'\r' => {}
            0 => return Some("NUL byte is not a valid modifier".into()),
            c => return Some(format!("Unknown modifier '{}'", c as char)),
        }
    }
    None
}
