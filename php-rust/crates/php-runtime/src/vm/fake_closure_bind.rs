//! zend_valid_closure_binding for "fake" closures — those created from a
//! function or method (`Closure::fromCallable`, `f(...)`, `getClosure()`):
//! they keep their function's scope and `$this` contract, so a binding that
//! would change either only warns and yields `null`.

use super::*;

impl<'m> Vm<'m> {
    /// `scope`: the requested scope (`None` = kept, as `resolve_scope_arg`).
    pub(super) fn reject_fake_rebind(&mut self, cl: &Closure, new_this: &Option<Zval>, scope: Option<Option<usize>>) -> bool {
        let Some(named) = &cl.named else { return false };
        let named = named.as_bytes();
        let method = named.rsplit(|&b| b == b':').next().unwrap_or(named);
        let msg = match (new_this, cl.scope) {
            (Some(t), Some(sc)) if !cl.is_static && !object_class_id(t).is_some_and(|c| self.instance_of(c, sc)) => {
                let oc = object_class_id(t).map(|c| String::from_utf8_lossy(&self.classes[c].name).into_owned()).unwrap_or_default();
                Some(format!("Cannot bind method {}::{}() to object of class {oc}", String::from_utf8_lossy(&self.classes[sc].name), String::from_utf8_lossy(method)))
            }
            (None, Some(_)) if !cl.is_static => Some("Cannot unbind $this of method".to_string()),
            _ => match scope {
                Some(s) if s != cl.scope => Some(format!("Cannot rebind scope of closure created from {}", if cl.scope.is_some() { "method" } else { "function" })),
                _ => None,
            },
        };
        let Some(m) = msg else { return false };
        self.diags.push(Diag::Warning(format!("{m}, this will be an error in PHP 9")));
        true
    }
}
