//! S-195 lot 38 — two edges of the declared types.
//!
//! * A parameter default that is not a literal (a constant) is judged like a passed argument when the prologue
//!   fills it: `function f(int $a = NULL_CONST)` called without the argument is Zend's argument TypeError.
//! * `++`/`--` of an int property whose type has no float: at the end of the range Zend refuses with
//!   "Cannot increment property C::$p of type int past its maximal value" instead of assigning the float.

use super::*;

impl<'m> Vm<'m> {
    /// The TypeError for the default of parameter `slot` of the frame `top`, refused by its hint.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn default_arg_error(&self, top: usize, slot: usize, hint: &TypeHint, given: &str) -> PhpError {
        let func = self.frames[top].func;
        let call_line = top.checked_sub(1).map(|i| self.cur_line(i)).unwrap_or(0);
        self.arg_type_error(func, slot + 1, func.param_names.get(slot).map(|n| &n[..]), hint, given, call_line)
    }

    /// Whether `old` → `new` left the int range under a type that cannot hold the float.
    fn incdec_left_range(&mut self, old: &Zval, new: &Zval, hint: &TypeHint) -> bool {
        matches!((old, new), (Zval::Long(_), Zval::Double(_))) && self.coerce_or_check_hint(Zval::Double(0.5), hint, true).is_err()
    }

    fn incdec_range_error(&self, decl: ClassId, name: &[u8], hint: &TypeHint, inc: bool) -> PhpError {
        PhpError::TypeError(format!(
            "Cannot {} property {}::${} of type {} past its {} value",
            if inc { "increment" } else { "decrement" },
            String::from_utf8_lossy(&self.classes[decl].name),
            String::from_utf8_lossy(name),
            hint.display_name(),
            if inc { "maximal" } else { "minimal" },
        ))
    }

    /// (lot 59) `++`/`--` through a REFERENCE took an int out of its range: when the cell is held by a typed property
    /// that has no float, Zend refuses ("Cannot increment a reference held by property C::$p of type int past its
    /// maximal value") and the value stays. `slot` is the variable as stored (the reference, if it is one).
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn incdec_ref_range(&mut self, slot: Zval, inc: bool) -> Result<(), PhpError> {
        let Zval::Ref(cell) = slot else { return Ok(()) };
        if self.typed_refs.is_empty() {
            return Ok(());
        }
        // The judge names the first source that refuses a float: "Cannot assign float to reference held by <source>".
        let Err(PhpError::TypeError(m)) = self.typed_ref_assign(&cell, Zval::Double(0.5), true) else { return Ok(()) };
        let Some((_, at)) = m.split_once("reference held by ") else { return Ok(()) };
        Err(PhpError::TypeError(format!(
            "Cannot {} a reference held by {at} past its {} value",
            if inc { "increment" } else { "decrement" },
            if inc { "maximal" } else { "minimal" },
        )))
    }

    /// (lot 95) `$a[k]… = v` (`[k.., v]` on the stack) on an element that is a reference held by a typed property: the value is judged
    /// and converted first, and the converted one is what the expression is worth.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn dim_typed(&mut self, base: DimBase, top: usize, nkeys: usize) -> Result<(), PhpError> {
        let stack = &self.frames[top].stack;
        let from = stack.len() - 1 - nkeys;
        let Some(cell) = self.dim_cell(base, top, stack[from..stack.len() - 1].iter()) else { return Ok(()) };
        let strict = self.frames[top].module.strict;
        let v = self.frames[top].stack.last().cloned().expect("AssignPath value");
        let v = self.typed_ref_assign(&cell, v, strict)?;
        *self.frames[top].stack.last_mut().expect("AssignPath value") = v;
        Ok(())
    }

    /// The reference an element path ends on, if it is one. It borrows its way down: every element write asks (lot 96).
    fn dim_cell<'k>(&self, base: DimBase, top: usize, mut keys: impl Iterator<Item = &'k Zval>) -> Option<Rc<RefCell<Zval>>> {
        fn walk<'k>(at: &Zval, keys: &mut impl Iterator<Item = &'k Zval>) -> Option<Rc<RefCell<Zval>>> {
            let Some(k) = keys.next() else {
                return if let Zval::Ref(cell) = at { Some(Rc::clone(cell)) } else { None };
            };
            match at {
                Zval::Array(a) => walk(a.get(&coerce_key_silent(k)?)?, keys),
                Zval::Ref(c) => match &*c.try_borrow().ok()? {
                    Zval::Array(a) => walk(a.get(&coerce_key_silent(k)?)?, keys),
                    _ => None,
                },
                _ => None,
            }
        }
        walk(self.base_cell(base, top), &mut keys)
    }

    /// (lot 95) `$a[k] .= x`, `$a[k]++` on such an element: the RESULT is judged and converted. `None`: another element.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn dim_typed_rmw(&mut self, base: DimBase, top: usize, keys: &[Zval], key: &Zval, arg: super::arrays::RmwArg) -> Result<Option<Zval>, PhpError> {
        let Some(cell) = self.dim_cell(base, top, keys.iter().chain(std::iter::once(key))).filter(|c| self.typed_ref_live(c)) else { return Ok(None) };
        let old = cell.borrow().clone();
        let (new, out) = self.rmw_apply(old.clone(), &arg)?;
        if let super::arrays::RmwArg::IncDec { inc, .. } = arg {
            if matches!((&old, &new), (Zval::Long(_), Zval::Double(_))) { self.incdec_ref_range(Zval::Ref(Rc::clone(&cell)), inc)?; }
        }
        self.flush_now(top)?;
        let strict = self.frames[top].module.strict;
        let new = self.typed_ref_assign(&cell, new, strict)?;
        let old = std::mem::replace(&mut *cell.borrow_mut(), new.clone());
        self.gc_note(&old);
        Ok(Some(if matches!(arg, super::arrays::RmwArg::IncDec { pre: false, .. }) { out } else { new }))
    }

    /// The write half of `++$o->p` / `$o->p--` on a declared property.
    pub(in crate::vm) fn incdec_prop_typed(&mut self, ocid: ClassId, name: &[u8], old: &Zval, inc: bool, new: Zval, obj: &Zval) -> Result<Zval, PhpError> {
        if matches!(new, Zval::Double(_)) {
            // A slot that is a reference answers for the typed properties holding it — this one or another (lot 59).
            let slot = if matches!(old, Zval::Long(_)) { deref_object(obj).and_then(|o| o.borrow().props.get(name).cloned()) } else { None };
            if let Some(s @ Zval::Ref(_)) = slot { self.incdec_ref_range(s, inc)?; }
            if let Some((decl, hint)) = prop_type_decl(&self.classes, ocid, name) {
                if self.incdec_left_range(old, &new, &hint) {
                    return Err(self.incdec_range_error(decl, name, &hint, inc));
                }
            }
        }
        self.coerce_typed_prop_write(ocid, name, new)
    }

    /// The same judgment for a static property, before its typed write.
    pub(in crate::vm) fn incdec_static_range(&mut self, target: ClassTarget, name: &[u8], top: usize, old: &Zval, new: &Zval, inc: bool) -> Result<(), PhpError> {
        if !matches!(new, Zval::Double(_)) {
            return Ok(());
        }
        let start = self.target_class_id(target, top)?;
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name) else { return Ok(()) };
        let Some(hint) = self.classes[decl].static_props[idx].hint.clone() else { return Ok(()) };
        if self.incdec_left_range(old, new, &hint) {
            return Err(self.incdec_range_error(decl, name, &hint, inc));
        }
        Ok(())
    }
}
