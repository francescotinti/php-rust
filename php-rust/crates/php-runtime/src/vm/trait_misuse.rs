//! Traits are not classes: Zend keeps them in the class table but refuses to
//! instantiate them or read their constants directly. phpr flattens traits into
//! their consumers, so a trait name misses the class lookup; these helpers turn
//! that miss into Zend's specific Error.

use super::*;

impl<'m> Vm<'m> {
    /// The declared name of trait `name` (any case, optional leading `\`).
    pub(super) fn declared_trait(&self, name: &[u8]) -> Option<Box<[u8]>> {
        let name = name.strip_prefix(b"\\").unwrap_or(name);
        self.seed_traits.iter().find(|(_, t)| t.name.eq_ignore_ascii_case(name)).map(|(_, t)| t.name.clone())
    }

    /// `new T` / `T::C` on a trait: `msg` with `{}` = the trait's name.
    pub(super) fn trait_misuse(&self, class: &Zval, msg: &str) -> Option<PhpError> {
        let Zval::Str(s) = class.deref_clone() else { return None };
        let t = self.declared_trait(s.as_bytes())?;
        Some(PhpError::Error(msg.replacen("{}", &String::from_utf8_lossy(&t), 1)))
    }
}
