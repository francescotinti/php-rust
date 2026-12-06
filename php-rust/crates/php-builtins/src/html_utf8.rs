//! UTF-8 validation of `htmlspecialchars`/`htmlentities` input, as ext/standard
//! html.c's `php_next_utf8_char` segments it: each invalid sequence becomes ONE
//! U+FFFD under ENT_SUBSTITUTE, is dropped under ENT_IGNORE, and otherwise
//! makes the whole result the empty string.

use std::borrow::Cow;

const ENT_IGNORE: i64 = 4;
const ENT_SUBSTITUTE: i64 = 8;

fn lead(c: u8) -> bool {
    c < 0x80 || (0xC2..=0xF4).contains(&c)
}
fn trail(c: u8) -> bool {
    (0x80..=0xBF).contains(&c)
}

/// `Ok(len)` of the valid char at `s[0]`, or `Err(bytes)` to consume as invalid.
fn next_char(s: &[u8]) -> Result<usize, usize> {
    let c = s[0];
    let at = |i: usize| s.get(i).copied();
    if c < 0x80 {
        return Ok(1);
    }
    if c < 0xC2 {
        return Err(1);
    }
    let need = if c < 0xE0 { 2 } else if c < 0xF0 { 3 } else if c < 0xF5 { 4 } else { return Err(1) };
    // PHP stops at the first byte that is missing or could start a char;
    // any other non-continuation byte fails the whole sequence.
    for k in 1..need {
        if at(k).is_none_or(lead) {
            return Err(k);
        }
    }
    if !s[1..need].iter().all(|&b| trail(b)) {
        return Err(need);
    }
    let cp = match need {
        2 => return Ok(2),
        3 => ((c as u32 & 0x0F) << 12) | ((s[1] as u32 & 0x3F) << 6) | (s[2] as u32 & 0x3F),
        _ => ((c as u32 & 0x07) << 18) | ((s[1] as u32 & 0x3F) << 12) | ((s[2] as u32 & 0x3F) << 6) | (s[3] as u32 & 0x3F),
    };
    let bad = if need == 3 { cp < 0x800 || (0xD800..=0xDFFF).contains(&cp) } else { !(0x10000..=0x10FFFF).contains(&cp) };
    if bad { Err(need) } else { Ok(need) }
}

/// The input to encode, or `None` when PHP returns "" (invalid input with
/// neither ENT_SUBSTITUTE nor ENT_IGNORE). `utf8` is false for a non-UTF-8
/// `$encoding`, which skips validation.
pub(crate) fn sanitize(s: &[u8], flags: i64, utf8: bool) -> Option<Cow<'_, [u8]>> {
    if !utf8 || std::str::from_utf8(s).is_ok() {
        return Some(Cow::Borrowed(s));
    }
    let mut out = Vec::with_capacity(s.len() + 8);
    let mut i = 0;
    while i < s.len() {
        match next_char(&s[i..]) {
            Ok(n) => {
                out.extend_from_slice(&s[i..i + n]);
                i += n;
            }
            Err(n) => {
                if flags & ENT_SUBSTITUTE != 0 {
                    out.extend_from_slice("\u{FFFD}".as_bytes());
                } else if flags & ENT_IGNORE == 0 {
                    return None;
                }
                i += n;
            }
        }
    }
    Some(Cow::Owned(out))
}
