//! The declared type of a static property governs every write to it (S-195, cure 103).
//!
//! Zend routes ZEND_ASSIGN_STATIC_PROP, its compound forms and the increments through
//! zend_assign_to_typed_prop when the property has a type: the same coercion and the same message as an
//! instance property, naming the class that DECLARES the static.

use super::*;

impl<'m> Vm<'m> {
    /// The value to store in the static `name` reached through `target`: coerced to its declared type, or refused.
    #[inline]
    pub(in crate::vm) fn static_typed(&mut self, target: ClassTarget, name: &[u8], top: usize, value: Zval) -> Result<Zval, PhpError> {
        if !php85::ANY_STATIC_TYPED.load(std::sync::atomic::Ordering::Relaxed) {
            return Ok(value);
        }
        self.static_typed_write(target, name, top, value)
    }

    #[cold]
    #[inline(never)]
    fn static_typed_write(&mut self, target: ClassTarget, name: &[u8], top: usize, value: Zval) -> Result<Zval, PhpError> {
        let start = self.target_class_id(target, top)?;
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name) else { return Ok(value) };
        let decl_cc = self.classes[decl];
        let Some(hint) = &decl_cc.static_props[idx].hint else { self.sp_written(decl, name); return Ok(value) };
        let obj_name = deref_object(&value).map(|o| String::from_utf8_lossy(&self.classes[o.borrow().class_id as usize].name).into_owned());
        let strict = self.frames[top].module.strict;
        // A static is written by copy: an int widened to float is the value stored, in either typing mode.
        match self.coerce_or_check_hint(value.clone(), hint, strict) {
            Ok(v) => { self.sp_written(decl, name); Ok(v) }
            r => self.prop_write_miss(r, value, obj_name, strict, decl, name, decl, hint),
        }
    }
}
