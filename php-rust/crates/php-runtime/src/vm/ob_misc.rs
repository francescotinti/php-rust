//! `ob_list_handlers()` and `ob_implicit_flush()`.

use super::*;

impl Vm<'_> {
    /// The handler name of every active output buffer, outermost first (the
    /// same names `ob_get_status()` reports).
    pub(super) fn ho_ob_list_handlers(&mut self) -> Result<Zval, PhpError> {
        let mut a = PhpArray::new();
        for i in 0..self.ob_stack.len() {
            let (name, _) = self.ob_handler_status_name(self.ob_stack[i].callback.as_ref());
            let _ = a.append(Zval::Str(PhpStr::new(name)));
        }
        Ok(Zval::Array(Rc::new(a)))
    }

    /// `ob_implicit_flush(bool $enable = true): void` — the CLI already
    /// flushes after every write (implicit_flush=1), so there is nothing to
    /// switch; the argument is still type-checked by its bool coercion.
    pub(super) fn ho_ob_implicit_flush(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        if let Some(v) = args.first() {
            let _ = convert::to_bool(&v.deref_clone(), &mut self.diags);
        }
        Ok(Zval::Null)
    }
}
