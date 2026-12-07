//! Classes Zend flags `ZEND_ACC_NO_DYNAMIC_PROPERTIES` (`@strict-properties`
//! in the stubs): creating an undeclared property on them is an `Error`, not
//! PHP 8.2's deprecation. All are final, so the class itself decides.
use super::*;

const SEALED: &[&[u8]] = &[
    b"weakreference",
    b"weakmap",
    b"fiber",
    b"sensitiveparametervalue",
    b"internaliterator",
    b"reflectionreference",
    b"reflectionfiber",
    b"random\\randomizer",
    b"random\\engine\\mt19937",
    b"random\\engine\\pcgoneseq128xslrr64",
    b"random\\engine\\xoshiro256starstar",
    b"random\\engine\\secure",
];

impl<'m> Vm<'m> {
    /// `Err` when `cid` forbids creating the dynamic property `prop`.
    pub(super) fn deny_dynamic_prop(&self, cid: ClassId, prop: &[u8]) -> Result<(), PhpError> {
        let name = &self.classes[cid].name;
        if SEALED.iter().any(|s| name.eq_ignore_ascii_case(s)) {
            return Err(PhpError::Error(format!(
                "Cannot create dynamic property {}::${}",
                String::from_utf8_lossy(name),
                String::from_utf8_lossy(prop)
            )));
        }
        Ok(())
    }
}
