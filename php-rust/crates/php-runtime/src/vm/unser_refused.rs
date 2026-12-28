//! S-195 cure 87 — the classes whose unserialization is refused.
//!
//! Zend marks some internal classes `ZEND_ACC_NOT_SERIALIZABLE`: `unserialize()` of a record naming one throws
//! `Exception: Unserialization of 'C' is not allowed`, in the `O:` form and in the legacy `C:` form alike. The PDO
//! classes were refused inline (doctrine/instantiator's fallback relies on it); `WeakMap` and `WeakReference` join.

use super::*;

impl<'m> Vm<'m> {
    pub(super) fn unser_refused(&mut self, class: &[u8]) -> Result<(), PhpError> {
        let lower = class.to_ascii_lowercase();
        if !matches!(lower.as_slice(), b"pdo" | b"pdostatement" | b"pdorow" | b"weakmap" | b"weakreference" | b"fiber" | b"sensitiveparametervalue" | b"generator" | b"closure") && !Self::reflection_handle(class) {
            return Ok(());
        }
        // (the class's own spelling, as Zend prints `ce->name`)
        let name = self.class_index.get(lower.as_slice()).map_or(class.to_vec(), |&c| self.classes[c].name.to_vec());
        let msg = format!("Unserialization of '{}' is not allowed", String::from_utf8_lossy(&name));
        match self.class_index.get(&b"exception"[..]).copied() {
            Some(cid) => Err(PhpError::Thrown(self.synthesize_throwable(cid, &msg)?)),
            None => Ok(()),
        }
    }
}
