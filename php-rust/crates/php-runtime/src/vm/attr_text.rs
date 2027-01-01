//! S-195 lot 95 — the text of an attribute's arguments (`lower/const_text.rs`), for `ReflectionAttribute::__toString()`.

use super::*;

impl<'m> Vm<'m> {
    /// `__reflect_attr_text($kind, ...$handle)`: the retained text, null when the attribute has none (the caller then
    /// prints the evaluated arguments). `$handle` is what the `__reflect_*_attr_args` of that kind takes.
    pub(in crate::vm) fn ho_reflect_attr_text(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let args: Vec<Zval> = args.iter().map(|v| v.deref_clone()).collect();
        let Some((Zval::Str(kind), h)) = args.split_first() else { return Ok(Zval::Null) };
        let s = |i: usize| match h.get(i) { Some(Zval::Str(s)) => s.as_bytes(), _ => &b""[..] };
        let n = |i: usize| match h.get(i) { Some(Zval::Long(n)) => *n as usize, _ => usize::MAX };
        let cid = self.class_index.get(&s(0).strip_prefix(b"\\").unwrap_or(s(0)).to_ascii_lowercase()).copied().or_else(|| self.trait_shadow(s(0)));
        let thunk = match kind.as_bytes() {
            b"param" => self.param_owner(h).and_then(|(f, ..)| f.param_attributes.get(n(2))?.get(n(3))).map(|a| &a.args_thunk),
            b"classconst" => cid.and_then(|c| self.classconst_attr_list(c, s(1))?.get(n(2))).map(|a| &a.args_thunk),
            b"prop" => cid.and_then(|c| self.classes[c].prop_attributes.get(s(1))?.get(n(2))).map(|a| &a.args_thunk),
            b"func" => self.user_function_with_mod(s(0)).and_then(|(f, _)| f.attributes.get(n(1))).map(|a| &a.args_thunk),
            b"method" => cid.and_then(|c| self.reflect_method_func(c, s(1))).and_then(|(f, _)| f.attributes.get(n(2))).map(|a| &a.args_thunk),
            b"const" => self.module.const_attributes.get(s(0).strip_prefix(b"\\").unwrap_or(s(0))).and_then(|l| l.get(n(1))).map(|a| &a.args_thunk),
            b"closure" => match h.first() {
                Some(Zval::Closure(c)) => self.closure_func_mod(c).and_then(|(f, _)| f.attributes.get(n(1))).map(|a| &a.args_thunk),
                _ => None,
            },
            _ => cid.and_then(|c| self.classes[c].attributes.get(n(1))).map(|a| &a.args_thunk),
        };
        Ok(thunk.and_then(|f| f.doc.as_deref()).map_or(Zval::Null, |t| Zval::Str(PhpStr::new(t.to_vec()))))
    }
}
