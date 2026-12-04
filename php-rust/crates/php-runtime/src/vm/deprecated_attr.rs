//! S-195 — `#[\Deprecated]` on a user function or method (PHP 8.4).
//!
//! The compiler opens such a body with a call to the hidden host builtin
//! `__phpr_deprecated($attributeArguments)` (`compile::func::body_of`); it
//! raises E_USER_DEPRECATED at the caller's line, worded like Zend's
//! `zend_deprecated_function`.
//!
//! BUG(port): Zend raises it at the call, before the arguments are checked and
//! before a generator is created; here it is the first thing the body does.
//! Deprecated class constants and enum cases are not covered.

use super::*;

impl<'m> Vm<'m> {
    pub(super) fn ho_deprecated(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let top = self.frames.len() - 1;
        let f = self.frames[top].func;
        let name = String::from_utf8_lossy(&f.name);
        let mut msg = match self.frames[top].class {
            Some(cid) if !name.starts_with("{closure") => {
                format!("Method {}::{}() is deprecated", String::from_utf8_lossy(&self.classes[cid].name), name)
            }
            _ => format!("Function {name}() is deprecated"),
        };
        let (mut text, mut since) = (None, None);
        if let Some(Zval::Array(a)) = args.first().map(|a| a.deref_clone()) {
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
        if let Some(s) = since {
            msg.push_str(" since ");
            msg.push_str(&s);
        }
        if let Some(t) = text {
            msg.push_str(", ");
            msg.push_str(&t);
        }
        let line = self.cur_line(top.saturating_sub(1));
        self.raise_diagnostic(16384, &msg, line)?;
        Ok(Zval::Null)
    }
}
