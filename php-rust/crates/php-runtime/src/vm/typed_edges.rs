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

    /// The write half of `++$o->p` / `$o->p--` on a declared property.
    pub(in crate::vm) fn incdec_prop_typed(&mut self, ocid: ClassId, name: &[u8], old: &Zval, inc: bool, new: Zval) -> Result<Zval, PhpError> {
        if matches!(new, Zval::Double(_)) {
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
