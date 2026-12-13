//! What `__debugInfo()` may return (S-195, cure 100): zend_std_get_debug_info.
//!
//! An array is dumped; null is deprecated and dumps as an empty array; anything else is the engine's
//! non-throwable "__debuginfo() must return an array". The builtin that asked is a frame of the trace.

use crate::vm::{PhpError, Vm};
use php_types::{PhpArray, Zval};
use std::rc::Rc;

impl<'m> Vm<'m> {
    /// The `__debugInfo()` results a `var_dump` / `print_r` of `args` will show, asked while the builtin stands in the trace.
    pub(in crate::vm) fn debug_info_for(&mut self, name: &[u8], args: &[Zval]) -> Result<std::collections::HashMap<u32, Zval>, PhpError> {
        let at = self.native_enter(&Rc::from(name), args, None);
        let found = self.compute_debug_info(args);
        self.native_calls.truncate(at);
        found
    }

    /// Judge what the `__debugInfo()` of `receiver` returned.
    pub(in crate::vm) fn debug_info_result(&mut self, receiver: &Zval, res: Zval) -> Result<Zval, PhpError> {
        match res {
            Zval::Array(_) => Ok(res),
            Zval::Null => {
                let class = match receiver {
                    Zval::Object(o) => String::from_utf8_lossy(o.borrow().class_name.as_bytes()).into_owned(),
                    _ => String::new(),
                };
                let line = self.cur_line(self.frames.len() - 1);
                self.raise_diagnostic(8192, &format!("Returning null from {class}::__debugInfo() is deprecated, return an empty array instead"), line)?;
                Ok(Zval::Array(Rc::new(PhpArray::new())))
            }
            _ => {
                let top = self.frames.len() - 1;
                Err(PhpError::FatalAt {
                    msg: "__debuginfo() must return an array".into(),
                    file: Box::from(self.frame_file(top)),
                    line: self.cur_line(top),
                    trace: String::from_utf8_lossy(&self.capture_trace().1).into_owned(),
                })
            }
        }
    }
}
