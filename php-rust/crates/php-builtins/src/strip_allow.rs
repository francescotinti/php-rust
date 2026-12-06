//! `strip_tags($s, $allowed_tags)`: the allowed-tag set and Zend's tag-name
//! normalisation (`php_tag_find`, ext/standard/string.c).

use php_types::{convert, Diags, Zval};

/// The allowed set as Zend stores it: lowercased `<a><b>…`. A string arg is
/// taken verbatim (lowercased); an array (PHP 7.4+) contributes `<name>` per
/// element. `None` when nothing is allowed.
pub(crate) fn allowed_set(arg: Option<&Zval>, diags: &mut Diags) -> Option<Vec<u8>> {
    let set = match arg {
        None | Some(Zval::Null) => return None,
        Some(Zval::Array(a)) => {
            let mut set = Vec::new();
            for (_, v) in a.iter() {
                set.push(b'<');
                set.extend_from_slice(convert::to_zstr(v, diags).as_bytes());
                set.push(b'>');
            }
            set
        }
        Some(v) => convert::to_zstr(v, diags).as_bytes().to_vec(),
    };
    (!set.is_empty()).then(|| set.to_ascii_lowercase())
}

/// Whether the tag text `tag` (from its `<` to its closing `>`) is in `set`:
/// `<Name …>`, `</name>` and `<name/>` all normalise to `<name>`.
pub(crate) fn tag_allowed(tag: &[u8], set: &[u8]) -> bool {
    let mut norm = vec![b'<'];
    let mut started = false;
    for i in 1..tag.len() {
        let c = tag[i].to_ascii_lowercase();
        match c {
            b'<' => norm.push(c),
            b'>' => break,
            c if c.is_ascii_whitespace() => {
                if started {
                    break;
                }
            }
            c => {
                started = true;
                // A `/` right after `<` or right before `>` is dropped.
                if c != b'/' || (tag[i - 1] != b'<' && tag.get(i + 1) != Some(&b'>')) {
                    norm.push(c);
                }
            }
        }
    }
    norm.push(b'>');
    set.windows(norm.len()).any(|w| w == norm.as_slice())
}

/// Zend's tag buffer keeps only the opening `<` and closing `>`: inner ones
/// (nested or quoted) never reach the output of an allowed tag.
pub(crate) fn emit_tag(tag: &[u8], out: &mut Vec<u8>) {
    let last = tag.len().saturating_sub(1);
    out.extend(tag.iter().enumerate().filter(|&(i, &c)| i == 0 || i == last || (c != b'<' && c != b'>')).map(|(_, &c)| c));
}
