//! S-195 cure 92b — `throw` of what is not a Throwable.
//!
//! Zend (`ZEND_THROW`): a non-object operand is `Error: Can only throw objects`; an object that does not
//! implement Throwable is `Error: Cannot throw objects that do not implement Throwable` (zend_throw_exception_object).

use super::*;

impl<'m> Vm<'m> {
    /// The error `throw $v` raises: `$v` itself when it is a Throwable.
    #[inline]
    pub(super) fn throw_value(&mut self, v: Zval) -> PhpError {
        let v = if matches!(v, Zval::Ref(_)) { v.deref_clone() } else { v }; // (owned: a refused operand must have no other holder)
        match &v {
            Zval::Object(o) if self.is_throwable_obj(o) => PhpError::Thrown(v),
            _ => self.throw_refused(v),
        }
    }

    #[cold]
    #[inline(never)]
    fn throw_refused(&mut self, v: Zval) -> PhpError {
        let msg = if matches!(v, Zval::Object(_)) { "Cannot throw objects that do not implement Throwable" } else { "Can only throw objects" };
        // The refused operand is released here, before the Error travels: its destructor runs first (like the
        // synchronous sweep of a landing — never inside another sweep or a collection).
        self.gc_note(&v);
        drop(v);
        if self.gc_buf_head == 0 && !self.gc_collecting {
            let _ = self.gc_sweep_impl(None, false);
        }
        PhpError::Error(msg.to_string())
    }
}
