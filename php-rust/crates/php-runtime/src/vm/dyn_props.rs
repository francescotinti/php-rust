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

    /// (lot 62) `unserialize` into a `readonly` class: a field the class does not declare would be a dynamic property,
    /// and the class refuses it before anything is written.
    pub(super) fn unser_dyn_ok(&self, obj: &Zval, fields: &[(Vec<u8>, Zval)]) -> Result<(), PhpError> {
        let Zval::Object(rc) = obj else { return Ok(()) };
        let cid = rc.borrow().class_id as usize;
        if !self.classes[cid].is_readonly {
            return Ok(());
        }
        for (k, _) in fields {
            let k = k.strip_prefix(b"\0*\0").unwrap_or(k);
            if rc.borrow().props.get(k).is_none() {
                self.dyn_prop_ok(cid, k.rsplit(|b| *b == 0).next().unwrap_or(k))?;
            }
        }
        Ok(())
    }

    /// `$o->name` resolved as undeclared on class `cid`: when the class has a STATIC `name` that `scope` may see, Zend's
    /// Notice comes first and the access goes on as a dynamic one (S-195 lot 37).
    #[inline]
    ///
    /// S-195 lot 39: an undeclared name that starts with a NUL byte is refused here, as zend_get_property_offset
    /// does for every access that is not a silent one (isset, `??`).
    pub(super) fn static_as_dyn(&mut self, cid: ClassId, name: &[u8], scope: Option<ClassId>) -> Result<(), PhpError> {
        if name.first() == Some(&0) {
            return Err(PhpError::Error("Cannot access property starting with \"\\0\"".to_string()));
        }
        if self.classes[cid].static_props.is_empty() && self.classes[cid].parent.is_none() {
            return Ok(());
        }
        self.static_as_dyn_slow(cid, name, scope);
        Ok(())
    }

    #[cold]
    #[inline(never)]
    fn static_as_dyn_slow(&mut self, cid: ClassId, name: &[u8], scope: Option<ClassId>) {
        // The read half of `$o->p ?? d` (the `PropGet` behind a fetch gate) is silent, as Zend's BP_VAR_IS fetch.
        if let Some(f) = self.frames.last() {
            let (ops, ip) = (&f.func.ops, f.ip);
            let gate = |back: usize| ip >= back && matches!(ops.get(ip - back), Some(Op::PropIssetFetchGate { .. }));
            if ip >= 1 && matches!(ops.get(ip - 1), Some(Op::PropGet { .. })) && (gate(3) || gate(4)) {
                return;
            }
        }
        // (the static the scope sees: the one the class shows it, else a private one of the scope's own)
        let shown = find_static_prop(&self.classes, cid, name).is_some_and(|(decl, idx)| visible_from(&self.classes, scope, self.classes[decl].static_props[idx].visibility, decl));
        let own = scope.is_some_and(|s| class_is_a(&self.classes, cid, s) && self.classes[s].static_props.iter().any(|p| p.name.as_ref() == name && p.visibility == Visibility::Private));
        if shown || own {
            self.diags.push(Diag::Notice(format!(
                "Accessing static property {}::${} as non static",
                String::from_utf8_lossy(&self.classes[cid].name),
                String::from_utf8_lossy(name)
            )));
        }
    }

    /// The write funnel is about to create the property `name` on `o` (a dynamic name, a nested leaf): the
    /// deprecation, or the refusal, of a dynamic creation — as `Op::PropSet` raises it for a literal name.
    pub(super) fn dyn_prop_born(&mut self, o: &Rc<RefCell<Object>>, cid: ClassId, name: &[u8], top: usize) -> Result<(), PhpError> {
        let dynamic = matches!(resolve_prop_access(&self.classes, cid, name, self.frames[top].class), PropAccess::Dynamic);
        if dynamic {
            self.static_as_dyn(cid, name, self.frames[top].class)?;
        }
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
