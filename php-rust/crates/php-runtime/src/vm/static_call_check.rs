//! A non-static method is not called statically (S-195, cure 105): zend_non_static_method_call.
//!
//! ZEND_INIT_STATIC_METHOD_CALL: a method that is found and is not static needs a $this that is an instance of
//! the class called; dispatch_static_call has already worked that $this out.

use super::*;

impl<'m> Vm<'m> {
    #[inline]
    pub(in crate::vm) fn static_call_allowed(&self, defc: ClassId, midx: usize, has_this: bool) -> Result<(), PhpError> {
        if has_this || self.classes[defc].methods[midx].is_static {
            return Ok(());
        }
        Err(self.non_static_call(defc, midx))
    }

    #[cold]
    #[inline(never)]
    fn non_static_call(&self, defc: ClassId, midx: usize) -> PhpError {
        PhpError::Error(format!(
            "Non-static method {}::{}() cannot be called statically",
            String::from_utf8_lossy(&self.classes[defc].name),
            String::from_utf8_lossy(&self.classes[defc].methods[midx].name),
        ))
    }
}
