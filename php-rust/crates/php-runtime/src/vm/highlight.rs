//! `zend_highlight` (PHP >= 8.3 markup) over phpr's tokenizer: the engine half
//! of `highlight_string`/`highlight_file` (prelude core.php). Each token takes
//! the colour of its class; whitespace keeps the current one; `<`, `>`, `&` are
//! escaped and a tab becomes four spaces.

use super::tokenizer::{token_get_all_parse, token_name};
use super::*;

#[derive(Clone, Copy, PartialEq)]
enum Class {
    Html,
    Comment,
    Default,
    Str,
    Keyword,
}

/// zend_highlight's switch. A token the scanner returns WITHOUT a value
/// (keywords, operators, punctuation) is a keyword; one with a value is default.
fn class_of(id: Option<u32>, text: &[u8]) -> Option<Class> {
    let Some(id) = id else {
        return Some(if text == b"\"" { Class::Str } else { Class::Keyword });
    };
    Some(match token_name(id as i64) {
        "T_WHITESPACE" => return None,
        "T_INLINE_HTML" => Class::Html,
        "T_COMMENT" | "T_DOC_COMMENT" => Class::Comment,
        "T_ENCAPSED_AND_WHITESPACE" | "T_CONSTANT_ENCAPSED_STRING" => Class::Str,
        "T_OPEN_TAG" | "T_OPEN_TAG_WITH_ECHO" | "T_CLOSE_TAG" | "T_LINE" | "T_FILE" | "T_DIR"
        | "T_TRAIT_C" | "T_METHOD_C" | "T_FUNC_C" | "T_NS_C" | "T_CLASS_C" | "T_PROPERTY_C"
        | "T_LNUMBER" | "T_DNUMBER" | "T_STRING" | "T_NAME_QUALIFIED"
        | "T_NAME_FULLY_QUALIFIED" | "T_NAME_RELATIVE" | "T_VARIABLE" | "T_STRING_VARNAME"
        | "T_NUM_STRING" => Class::Default,
        _ => Class::Keyword,
    })
}

fn html_puts(out: &mut Vec<u8>, text: &[u8]) {
    for &c in text {
        match c {
            b'<' => out.extend_from_slice(b"&lt;"),
            b'>' => out.extend_from_slice(b"&gt;"),
            b'&' => out.extend_from_slice(b"&amp;"),
            b'\t' => out.extend_from_slice(b"    "),
            _ => out.push(c),
        }
    }
}

/// The highlighted markup of `src`; `colors` is indexed by [`Class`] order
/// (html, comment, default, string, keyword).
pub(super) fn highlight(src: &[u8], colors: &[Vec<u8>; 5]) -> Vec<u8> {
    let color = |c: Class| &colors[c as usize][..];
    let mut out = Vec::with_capacity(src.len() * 3);
    out.extend_from_slice(b"<pre><code style=\"color: ");
    out.extend_from_slice(color(Class::Html));
    out.extend_from_slice(b"\">");
    let mut last = Class::Html;
    for e in token_get_all_parse(src, false).unwrap_or_default() {
        if let Some(next) = class_of(e.id, &e.text) {
            if next != last {
                if last != Class::Html {
                    out.extend_from_slice(b"</span>");
                }
                last = next;
                if last != Class::Html {
                    out.extend_from_slice(b"<span style=\"color: ");
                    out.extend_from_slice(color(last));
                    out.extend_from_slice(b"\">");
                }
            }
        }
        html_puts(&mut out, &e.text);
    }
    if last != Class::Html {
        out.extend_from_slice(b"</span>");
    }
    out.extend_from_slice(b"</code></pre>");
    out
}

impl Vm<'_> {
    /// `__highlight(string $code): string` (prelude helper), colours from the
    /// `highlight.*` ini directives.
    pub(super) fn ho_highlight(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let src = convert::to_zstr_cast(&args.first().map(|a| a.deref_clone()).unwrap_or(Zval::Null), &mut self.diags);
        let ini = |n: &str| self.ini.get(format!("highlight.{n}").as_bytes()).unwrap_or_default().to_vec();
        let colors = [ini("html"), ini("comment"), ini("default"), ini("string"), ini("keyword")];
        Ok(Zval::Str(PhpStr::new(highlight(src.as_bytes(), &colors))))
    }
}
