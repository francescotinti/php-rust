//! Classes that refuse serialization (S-195, cure 124): opaque handles and anonymous classes throw where the
//! serializer reaches them, before their own `__serialize` / `__sleep` runs.

use super::*;

impl<'m> Vm<'m> {
    /// (S-195 lot 77) The classes of ext/reflection are not serializable (ZEND_ACC_NOT_SERIALIZABLE); its exception is.
    /// BUG(port): Zend hands the flag down to the classes that extend them; here only the classes themselves refuse.
    pub(in crate::vm) fn reflection_handle(name: &[u8]) -> bool {
        name.len() > 13 && name[..10].eq_ignore_ascii_case(b"reflection") && matches!(name[10..].to_ascii_lowercase().as_slice(), b"class" | b"object" | b"enum" | b"method" | b"function" | b"functionabstract" | b"property" | b"parameter" | b"classconstant" | b"enumunitcase" | b"enumbackedcase" | b"type" | b"namedtype" | b"uniontype" | b"intersectiontype" | b"extension" | b"zendextension" | b"attribute" | b"constant" | b"generator" | b"fiber" | b"reference")
    }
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
        if php_types::hides_props(&name) || name.contains(&0) || name == b"SensitiveParameterValue" || Self::reflection_handle(&name) {
            return Err(self.serialize_refused(&String::from_utf8_lossy(name.split(|c| *c == 0).next().unwrap_or_default())));
        }
        Ok(())
    }
}
