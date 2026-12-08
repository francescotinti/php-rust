//! Typed property defaults computed by the prop-init thunk (constant
//! expressions such as `public string $p = FOO;`) are verified like Zend's
//! zend_update_class_constants: strictly, whatever the file's strict_types, and
//! before the class's default template is cached, so a failing default throws
//! again at every `new`.

use super::*;

impl<'m> Vm<'m> {
    pub(super) fn check_prop_init_types(&mut self, cid: ClassId, o: &Rc<RefCell<php_types::Object>>) -> Result<(), PhpError> {
        let entries: Vec<(Box<[u8]>, Zval)> = o
            .borrow()
            .props
            .iter()
            .filter(|(k, v)| !k.starts_with(b"\0") && !matches!(v, Zval::Undef))
            .map(|(k, v)| (Box::<[u8]>::from(&k[..]), v.clone()))
            .collect();
        for (name, val) in entries {
            let Some((decl, hint)) = prop_type_decl(&self.classes, cid, &name) else { continue };
            if let Err(given) = self.coerce_or_check_hint(val.clone(), &hint, true) {
                let given = match deref_object(&val) {
                    Some(ob) if given == "object" => String::from_utf8_lossy(&self.classes[ob.borrow().class_id as usize].name).into_owned(),
                    _ => given,
                };
                return Err(PhpError::TypeError(format!(
                    "Cannot assign {given} to property {}::${} of type {}",
                    String::from_utf8_lossy(&self.classes[decl].name),
                    String::from_utf8_lossy(&name),
                    hint.display_name(),
                )));
            }
        }
        Ok(())
    }
}
