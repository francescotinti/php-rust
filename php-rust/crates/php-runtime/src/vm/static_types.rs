//! Typed static properties (`public static int $n`): every write — `=`,
//! compound assignment, `++`/`--` — is coerced (weak mode) or checked
//! (strict) against the declared type, with Zend's "Cannot assign T to
//! property C::$p of type U" TypeError, and the int-overflow message for
//! `++`/`--` past PHP_INT_MAX/MIN.

use super::*;

impl<'m> Vm<'m> {
    /// `value` as stored into static property `name` reached through `target`;
    /// `incdec` = `(old value, is increment)` for `++`/`--`.
    pub(super) fn static_typed(
        &mut self,
        target: ClassTarget,
        name: &[u8],
        top: usize,
        value: Zval,
        incdec: Option<(&Zval, bool)>,
    ) -> Result<Zval, PhpError> {
        let start = self.target_class_id(target, top)?;
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name) else { return Ok(value) };
        let cc: &'m CompiledClass = self.classes[decl];
        let Some(hint) = cc.static_props[idx].hint.as_ref() else { return Ok(value) };
        let shown = format!("{}::${}", String::from_utf8_lossy(&cc.name), String::from_utf8_lossy(name));
        let overflow = matches!(incdec, Some((Zval::Long(_), _))) && matches!(value, Zval::Double(_));
        let strict = self.frames.last().map(|f| f.module.strict).unwrap_or(self.module.strict);
        let r = match self.coerce_or_check_hint(value.clone(), hint, strict) {
            // -2^63 survives the float round trip: an overflow all the same.
            Ok(Zval::Long(_)) if overflow => Err("float".to_string()),
            r => r,
        };
        match r {
            Ok(v) => Ok(v),
            Err(_) if overflow => {
                let (verb, bound) = if incdec.is_some_and(|i| i.1) { ("increment", "maximal") } else { ("decrement", "minimal") };
                Err(PhpError::TypeError(format!(
                    "Cannot {verb} property {shown} of type {} past its {bound} value",
                    hint.display_name()
                )))
            }
            Err(given) => {
                let given = match deref_object(&value) {
                    Some(o) => String::from_utf8_lossy(&self.classes[o.borrow().class_id as usize].name).into_owned(),
                    None => given,
                };
                Err(PhpError::TypeError(format!("Cannot assign {given} to property {shown} of type {}", hint.display_name())))
            }
        }
    }
}
