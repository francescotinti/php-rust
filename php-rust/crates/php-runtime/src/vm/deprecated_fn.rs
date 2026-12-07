//! `#[\\Deprecated]` (PHP 8.4) on a function or method: the lowerer prepends a
//! hidden `__deprecated_fn(args)` call to the body (lower/nodiscard.rs); it
//! raises `zend_deprecated_function`'s message at the caller's line —
//! E_USER_DEPRECATED for user code, E_DEPRECATED for prelude (internal) ones.

use super::*;

impl Vm<'_> {
    pub(super) fn ho_deprecated_fn(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let top = self.frames.len() - 1;
        let func_name = String::from_utf8_lossy(&self.frames[top].func.name).into_owned();
        let mut msg = match self.frames[top].class {
            Some(cid) if !func_name.starts_with('{') => {
                format!("Method {}::{}() is deprecated", String::from_utf8_lossy(&self.classes[cid].name), func_name)
            }
            _ => format!("Function {func_name}() is deprecated"),
        };
        msg.push_str(&self.deprecation_suffix(args.first()));
        let level = if self.frames[top].func.file.as_ref() == b"prelude" { 8192 } else { 16384 };
        let line = top.checked_sub(1).map_or(0, |c| self.cur_line(c));
        self.flush_diags(line)?;
        self.raise_diagnostic(level, &msg, line)?;
        Ok(Zval::Null)
    }

    /// `#[\Deprecated(message, since)]` arguments (positional or named, an
    /// array) as Zend's message tail: ` since S`, then `, M`.
    pub(super) fn deprecation_suffix(&mut self, args: Option<&Zval>) -> String {
        let mut msg = String::new();
        if let Some(Zval::Array(a)) = args.map(|a| a.deref_clone()) {
            let arg = |i: i64, n: &[u8]| {
                a.get(&php_types::Key::Int(i)).or_else(|| a.get(&php_types::Key::from_bytes(n))).map(|m| m.deref_clone())
            };
            let (message, since) = (arg(0, b"message"), arg(1, b"since"));
            if let Some(s) = since.filter(|m| !matches!(m, Zval::Null) && !matches!(m, Zval::Str(ref s) if s.is_empty())) {
                msg.push_str(" since ");
                msg.push_str(&String::from_utf8_lossy(convert::to_zstr_cast(&s, &mut self.diags).as_bytes()));
            }
            if let Some(m) = message.filter(|m| !matches!(m, Zval::Null) && !matches!(m, Zval::Str(ref s) if s.is_empty())) {
                msg.push_str(", ");
                msg.push_str(&String::from_utf8_lossy(convert::to_zstr_cast(&m, &mut self.diags).as_bytes()));
            }
        }
        msg
    }
}
