//! `DOMDocument::$formatOutput`: libxml's indenting dump (xmlsave.c
//! `xmlNodeDumpOutputInternal` with `format = 1`), kept apart from `vm/dom.rs`
//! (line cap). An element's children are put on their own lines, indented two
//! spaces per level, unless one of them is text / CDATA (libxml switches the
//! format off for that element's whole subtree, so mixed content is never
//! re-flowed); everything else serializes exactly as the plain dump.
use super::{DomDoc, DomKind};

impl DomDoc {
    pub(super) fn serialize_fmt(&self, n: usize, out: &mut Vec<u8>, level: usize) {
        let DomKind::Element { name, attrs } = &self.nodes[n].kind else {
            return self.serialize(n, out);
        };
        let kids = &self.nodes[n].children;
        let mixed = kids.iter().any(|&c| matches!(self.nodes[c].kind, DomKind::Text(_) | DomKind::Cdata(_)));
        if kids.is_empty() || mixed {
            return self.serialize(n, out);
        }
        out.push(b'<');
        out.extend_from_slice(name);
        for (k, v) in attrs {
            out.push(b' ');
            out.extend_from_slice(k);
            out.extend_from_slice(b"=\"");
            super::escape_into(v, true, out);
            out.push(b'"');
        }
        out.extend_from_slice(b">\n");
        for &c in kids {
            out.resize(out.len() + 2 * (level + 1), b' ');
            self.serialize_fmt(c, out, level + 1);
            out.push(b'\n');
        }
        out.resize(out.len() + 2 * level, b' ');
        out.extend_from_slice(b"</");
        out.extend_from_slice(name);
        out.push(b'>');
    }
}

impl DomDoc {
    /// `preserveWhiteSpace = false` / `LIBXML_NOBLANKS`: drop the blank text nodes
    /// libxml's parser would not have created (parser.c `areBlanks`, no DTD): a
    /// whitespace-only text node is kept when it is its element's whole content,
    /// when the kept sibling before it is text, when the element starts with text,
    /// or under `xml:space="preserve"`.
    pub(super) fn strip_blanks(&mut self, n: usize, preserve: bool) {
        let preserve = match &self.nodes[n].kind {
            DomKind::Element { attrs, .. } => attrs.iter().find(|(k, _)| k == b"xml:space").map_or(preserve, |(_, v)| v == b"preserve"),
            _ => preserve,
        };
        let kids = std::mem::take(&mut self.nodes[n].children);
        let is_text = |d: &DomDoc, c: usize| matches!(d.nodes[c].kind, DomKind::Text(_));
        let elem = matches!(self.nodes[n].kind, DomKind::Element { .. });
        let mut kept: Vec<usize> = Vec::with_capacity(kids.len());
        for (j, &c) in kids.iter().enumerate() {
            let blank = matches!(&self.nodes[c].kind, DomKind::Text(t) if t.iter().all(|b| matches!(b, b' ' | b'\t' | b'\n' | b'\r')));
            // Checked against what the parser would have built so far (`kept`).
            let whole = kept.is_empty() && j + 1 == kids.len();
            let after_text = kept.first().is_some_and(|&p| is_text(self, p)) || kept.last().is_some_and(|&p| is_text(self, p));
            let keep = !blank || preserve || !elem || whole || after_text;
            if keep {
                kept.push(c);
            } else {
                self.nodes[c].parent = None;
            }
        }
        for &c in &kept {
            self.strip_blanks(c, preserve);
        }
        self.nodes[n].children = kept;
    }
}

impl<'m> super::super::Vm<'m> {
    /// `__dom_strip_blanks(docId) -> true` (see [`DomDoc::strip_blanks`]).
    pub(in crate::vm) fn ho_dom_strip_blanks(&mut self, args: Vec<php_types::Zval>) -> Result<php_types::Zval, crate::PhpError> {
        let id = self.dom_arg(&args, 0);
        if let Some(doc) = self.dom_docs.get_mut(&(id as u32)) {
            doc.strip_blanks(0, false);
        }
        Ok(php_types::Zval::Bool(true))
    }
}
