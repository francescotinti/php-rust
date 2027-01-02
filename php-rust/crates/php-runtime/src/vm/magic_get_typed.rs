//! S-195 lot 37 — `__get` answering for a declared, typed property that was `unset`: Zend holds the answer to the
//! property's type (zend_std_read_property: the value is coerced as an assignment would, or the read is a TypeError).

use super::*;

impl<'m> Vm<'m> {
    /// `name` is a typed property of `cid` that `scope` may access: the `__get` that serves it is checked.
    pub(in crate::vm) fn magic_get_typed(&self, cid: ClassId, name: &[u8], scope: Option<ClassId>) -> bool {
        prop_type_decl(&self.classes, cid, name).is_some() && matches!(resolve_prop_access(&self.classes, cid, name, scope), PropAccess::Slot { .. })
    }

    /// Run `__get` (method `at.1` of class `at.0`, object id `at.2`) to its end and judge what it returned.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn magic_get_checked(&mut self, at: (ClassId, usize, u32), target: Zval, cid: ClassId, name: &[u8]) -> Result<Zval, PhpError> {
        let baseline = self.frames.len();
        self.push_magic_prop(at.0, at.1, at.2, MagicKind::Get, target, name, None, None, false)?;
        if self.classes[at.0].methods[at.1].func.name.first() != Some(&b'_') { return self.drive_to_return(baseline).map(|v| v.deref_clone()); } // (lot 99) offsetGet: an element, not the property
        self.magic_get_judged(baseline, cid, name).map(|v| v.deref_clone())
    }

    /// Runs the `__get` frame just pushed and judges its value; the reference of a `&__get` comes back as it is.
    pub(in crate::vm) fn magic_get_judged(&mut self, baseline: usize, cid: ClassId, name: &[u8]) -> Result<Zval, PhpError> {
        let got = self.drive_to_return(baseline)?;
        let v = got.deref_clone();
        match self.coerce_typed_prop_write(cid, name, v.clone()) {
            Ok(w) if matches!(got, Zval::Ref(_)) => { if let Zval::Ref(c) = &got { *c.borrow_mut() = w; } Ok(got) }
            Err(PhpError::TypeError(m)) => {
                // (strict mode, int answered for a union with float: the widened value was left in the stash)
                if let Some(w) = self.widen_stash.take() { return Ok(w); }
                let Some((decl, _)) = prop_type_decl(&self.classes, cid, name) else { return Err(PhpError::TypeError(m)) };
                let cls = String::from_utf8_lossy(&self.classes[decl].name).into_owned();
                let ty = m.rsplit_once(" of type ").map(|(_, t)| t.to_string()).unwrap_or_default();
                Err(PhpError::TypeError(format!(
                    "Value of type {} returned from {cls}::__get() must be compatible with unset property {cls}::${} of type {ty}",
                    v.value_name_for_error(),
                    String::from_utf8_lossy(name)
                )))
            }
            r => r,
        }
    }

    /// S-195 lot 41: `$o->$name ?? d` on a magic property — `__isset` decides first (run to its end here), as the
    /// fetch gate does for a literal name; `false` = the default is taken and `__get` never runs.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn dyn_isset_gate(&mut self, at: (ClassId, usize, u32), target: &Zval, name: &[u8]) -> Result<bool, PhpError> {
        let base = self.frames.len();
        self.push_magic_prop(at.0, at.1, at.2, MagicKind::Isset, target.clone(), name, None, None, true)?;
        let v = self.drive_to_return(base)?;
        Ok(convert::is_true_silent(&v))
    }


    /// Whether a callable value names its class (`'C::m'`, `['C', 'm']`) instead of carrying an object.
    pub(in crate::vm) fn cb_names_class(callee: &Zval) -> bool {
        match callee {
            Zval::Str(s) => s.as_bytes().windows(2).any(|w| w == b"::"),
            Zval::Array(a) => matches!(a.iter().next(), Some((_, Zval::Str(_)))),
            Zval::Ref(r) => Self::cb_names_class(&r.borrow()),
            _ => false,
        }
    }

    /// (S-195 lot 45) A callable naming a class, given to a builtin from a method of an object of that class or of
    /// a child: the called class is the object's (zend_is_callable adopts `$this`), unlike a direct `C::m()`.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn cb_called_class(&mut self, baseline: usize) {
        let Some(oc) = self.frames[baseline - 1].this.as_ref().and_then(object_class_id) else { return };
        if let Some(sc) = self.frames[baseline].static_class {
            if sc != oc && super::oop::class_is_a(&self.classes, oc, sc) { self.frames[baseline].static_class = Some(oc); }
        }
    }

    /// S-195 lot 42: a callback entered by a builtin (`array_map`, `usort`…) receives values — each by-reference
    /// parameter that got one warns, as zend_call_function does, and the call goes on over the copy.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn cb_ref_warn(&mut self, frame: &Frame<'m>, line: Line) -> Result<(), PhpError> {
        let f = frame.func;
        let shown = match (frame.class, f.name.starts_with(b"{closure")) {
            (Some(c), false) => format!("{}::{}", String::from_utf8_lossy(&self.classes[c].name), String::from_utf8_lossy(&f.name)),
            _ => String::from_utf8_lossy(&f.name).into_owned(),
        };
        for i in 0..(f.n_params as usize).min(f.param_by_ref.len()) {
            if !f.param_by_ref[i] || f.variadic_slot == Some(i as u32) || matches!(frame.slots[i], Zval::Ref(_) | Zval::Undef) {
                continue;
            }
            let msg = format!("{shown}(): Argument #{} (${}) must be passed by reference, value given", i + 1, String::from_utf8_lossy(&f.param_names[i]));
            self.raise_diagnostic(2, &msg, line)?;
        }
        Ok(())
    }
}
