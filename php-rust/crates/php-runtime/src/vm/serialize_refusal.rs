//! Classes that refuse serialization (S-195, cure 124): opaque handles and anonymous classes throw where the
//! serializer reaches them, before their own `__serialize` / `__sleep` runs.

use super::*;

impl<'m> Vm<'m> {
    /// The exception of `serialize()` on an object of class `cls`.
    pub(in crate::vm) fn serialize_refused(&mut self, cls: &str) -> PhpError {
        self.plain_exception(format!("Serialization of '{}' is not allowed", cls))
    }
    /// A plain `\Exception` carrying `msg`, thrown by the engine itself.
    pub(in crate::vm) fn plain_exception(&mut self, msg: String) -> PhpError {
        match self.class_index.get(&b"exception"[..]).copied().map(|cid| self.synthesize_throwable(cid, &msg)) {
            Some(Ok(obj)) => PhpError::Thrown(obj),
            Some(Err(e)) => e,
            None => PhpError::Error(msg),
        }
    }
    /// Refuses `o` when its class is an opaque handle or anonymous.
    pub(in crate::vm) fn refuse_unserializable(&mut self, o: &Zval) -> Result<(), PhpError> {
        let Zval::Object(orc) = o else { return Ok(()) };
        let name = orc.borrow().class_name.as_bytes().to_vec();
        if crate::vm::is_opaque_handle_class(&name) || name.contains(&0) || name == b"SensitiveParameterValue" {
            return Err(self.serialize_refused(&String::from_utf8_lossy(name.split(|c| *c == 0).next().unwrap_or_default())));
        }
        Ok(())
    }
}
