//! S-195 — `#[\Deprecated]` on a user function or method (PHP 8.4).
//!
//! `compile::func::mark_deprecated` keeps such a function off the simple-call
//! paths, so every call enters through [`Vm::enter_callee`]; there, before the
//! callee frame exists, the notice is raised in the caller (E_USER_DEPRECATED,
//! worded like Zend's `zend_deprecated_function`).
//!
//! BUG(port): deprecated class constants and enum cases are not covered; a
//! deprecated `__call`/`__callStatic` names the magic method.

use super::*;

impl<'m> Vm<'m> {
    #[cold]
    #[inline(never)]
    pub(super) fn deprecated_notice(&mut self, func: &'m Func, module: &'m Module, class: Option<ClassId>, line: Line) -> Result<(), PhpError> {
        let is = |a: &&crate::bytecode::CompiledAttribute| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated");
        let Some(attr) = func.attributes.iter().find(is) else { return Ok(()) };
        let baseline = self.frames.len();
        self.frames.push(Frame::new(&attr.args_thunk, module));
        let args = self.drive_to_return(baseline)?;
        let name = String::from_utf8_lossy(&func.name);
        let mut msg = match class {
            Some(cid) if !name.starts_with("{closure") => {
                format!("Method {}::{}() is deprecated", String::from_utf8_lossy(&self.classes[cid].name), name)
            }
            _ => format!("Function {name}() is deprecated"),
        };
        let (mut text, mut since) = (None, None);
        if let Zval::Array(a) = args.deref_clone() {
            for (k, v) in a.iter() {
                let Zval::Str(s) = v.deref_clone() else { continue };
                let s = String::from_utf8_lossy(s.as_bytes()).into_owned();
                match k {
                    Key::Int(0) => text = Some(s),
                    Key::Int(1) => since = Some(s),
                    Key::Str(n) if n.as_bytes() == b"message" => text = Some(s),
                    Key::Str(n) if n.as_bytes() == b"since" => since = Some(s),
                    _ => {}
                }
            }
        }
        if let Some(s) = since.filter(|s| !s.is_empty()) {
            msg.push_str(" since ");
            msg.push_str(&s);
        }
        if let Some(t) = text.filter(|t| !t.is_empty()) {
            msg.push_str(", ");
            msg.push_str(&t);
        }
        // S-195 p.56: what the caller left pending goes first, through the handler — but an "Undefined variable"
        // (soft-stamped) waits behind: PHP reads a plain variable operand when the operation executes, after the call.
        let soft = |(i, l): &(usize, Line)| *i >= self.diags_rendered && l & (1 << 31) != 0;
        let k = self.diag_line_marks.iter().filter(|m| soft(m)).map(|m| m.0).min().unwrap_or(self.diags.len());
        self.with_diags_held(k, |vm| {
            vm.flush_diags(line)?;
            vm.raise_diagnostic(16384, &msg, line)
        })
    }
}
