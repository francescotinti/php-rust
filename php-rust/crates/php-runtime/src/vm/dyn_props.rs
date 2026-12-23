//! S-195 cure 86 — classes that refuse dynamic properties.
//!
//! Creating an undeclared property is deprecated on most classes (PHP 8.2) and an `Error` on those Zend flags
//! `ZEND_ACC_NO_DYNAMIC_PROPERTIES`: every `readonly` class, and a few internal ones. The four places that raise
//! the deprecation ask here instead, so the refusal comes at the same point, before anything is written.

use super::*;

/// The internal classes we model as objects that refuse dynamic properties (each one probed against the oracle).
const REFUSING: [&[u8]; 10] = [
    b"Fiber",
    b"WeakMap",
    b"WeakReference",
    b"Directory",
    b"SensitiveParameterValue",
    b"Random\\Randomizer",
    b"Random\\Engine\\Mt19937",
    b"Random\\Engine\\PcgOneseq128XslRr64",
    b"Random\\Engine\\Xoshiro256StarStar",
    b"Random\\Engine\\Secure",
];

impl<'m> Vm<'m> {
    /// The creation of the dynamic property `name` on an object of class `cid`: `Ok(true)` when the class allows
    /// it, `Ok(false)` when it is deprecated, the `Error` when the class refuses it.
    pub(super) fn dyn_prop_ok(&self, cid: ClassId, name: &[u8]) -> Result<bool, PhpError> {
        if self.allows_dynamic_props(cid) {
            return Ok(true);
        }
        let cc = self.classes[cid];
        if !cc.is_readonly && cc.enum_cases.is_empty() && !REFUSING.iter().any(|n| cc.name.eq_ignore_ascii_case(n)) {
            return Ok(false);
        }
        Err(PhpError::Error(format!(
            "Cannot create dynamic property {}::${}",
            String::from_utf8_lossy(&cc.name),
            String::from_utf8_lossy(name)
        )))
    }

    /// The write funnel is about to create the property `name` on `o` (a dynamic name, a nested leaf): the
    /// deprecation, or the refusal, of a dynamic creation — as `Op::PropSet` raises it for a literal name.
    pub(super) fn dyn_prop_born(&mut self, o: &Rc<RefCell<Object>>, cid: ClassId, name: &[u8], top: usize) -> Result<(), PhpError> {
        let dynamic = matches!(resolve_prop_access(&self.classes, cid, name, self.frames[top].class), PropAccess::Dynamic);
        if dynamic && !o.borrow().props.contains(name) && !self.dyn_prop_ok(cid, name)? {
            self.diags.push(Diag::Deprecated(format!(
                "Creation of dynamic property {}::${} is deprecated",
                String::from_utf8_lossy(&self.classes[cid].name),
                String::from_utf8_lossy(name)
            )));
            self.flush_now(top)?;
        }
        Ok(())
    }
}
