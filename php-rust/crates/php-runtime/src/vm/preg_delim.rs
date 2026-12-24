//! S-195 lot 37 — the delimiters and modifiers of a PCRE pattern, judged as php_pcre.c does before it compiles:
//! the Warning each `preg_*` function raises (and the `false` it answers) for a pattern that is not well formed.

use super::*;

/// Zend's refusal of `pattern`, without the function prefix; `None` when delimiters and modifiers are well formed.
pub(in crate::vm) fn delimiter_error(pattern: &[u8]) -> Option<String> {
    let ws = pattern.iter().take_while(|b| matches!(b, b' ' | b'\t' | b'\n' | 0x0b | 0x0c | b'\r')).count();
    let p = &pattern[ws..];
    let Some(&open) = p.first() else { return Some("Empty regular expression".to_string()) };
    if open.is_ascii_alphanumeric() || open == b'\\' || open == 0 {
        return Some("Delimiter must not be alphanumeric, backslash, or NUL byte".to_string());
    }
    let close = match open {
        b'(' => b')',
        b'[' => b']',
        b'{' => b'}',
        b'<' => b'>',
        d => d,
    };
    let (mut i, mut depth, mut end) = (1, 1, None);
    while i < p.len() {
        if p[i] == b'\\' && i + 1 < p.len() {
            i += 1;
        } else if p[i] == close {
            depth -= 1;
            if open == close || depth <= 0 {
                end = Some(i);
                break;
            }
        } else if p[i] == open {
            depth += 1;
        }
        i += 1;
    }
    let Some(end) = end else {
        return Some(format!("No ending {}delimiter '{}' found", if open == close { "" } else { "matching " }, close as char));
    };
    for &m in &p[end + 1..] {
        match m {
            b'i' | b'm' | b'n' | b'r' | b's' | b'u' | b'x' | b'A' | b'D' | b'J' | b'S' | b'U' | b'X' | b' ' | b'\n' | b'\r' => {}
            0 => return Some("NUL byte is not a valid modifier".to_string()),
            c => return Some(format!("Unknown modifier '{}'", c as char)),
        }
    }
    None
}

impl<'m> Vm<'m> {
    /// `func` could not compile `pattern`: the Warning of a malformed pattern, if that is why. Always `None`.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn preg_bad(&mut self, func: &str, pattern: &[u8]) -> Option<Rc<crate::preg::Engine>> {
        if let Some(why) = delimiter_error(pattern) {
            self.diags.push(Diag::Warning(format!("{func}(): {why}")));
        }
        None
    }
}
