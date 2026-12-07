//! zpp's "must be a valid callback" TypeError for `call_user_func` and kin.
//! Computed on the error path only: when calling a callable failed and the
//! callable itself is invalid, the failure happened before any callee ran,
//! so it is reported as PHP's TypeError (with zend_is_callable's reason)
//! instead of the VM's dispatch `Error`. Split out of vm/host.rs.
use super::*;

impl<'m> Vm<'m> {
    pub(super) fn callback_err(&mut self, e: PhpError, callee: &Zval, fname: &str) -> PhpError {
        let PhpError::Error(msg) = &e else { return e };
        let head = format!("{fname}(): Argument #1 ($callback) must be a valid callback, ");
        // "Call to private method A::p() from global scope" → "cannot access private method A::p()".
        for vis in ["private", "protected"] {
            if let Some(rest) = msg.strip_prefix(&format!("Call to {vis} method ")) {
                if let Some(end) = rest.find(" from ") {
                    return PhpError::TypeError(format!("{head}cannot access {vis} method {}", &rest[..end]));
                }
            }
        }
        match self.callback_reason(callee) {
            Some(r) => PhpError::TypeError(format!("{head}{r}")),
            None => e,
        }
    }

    /// Why `callee` is not callable (zend_is_callable_error wording), or `None`.
    pub(super) fn callback_reason(&mut self, callee: &Zval) -> Option<String> {
        match callee {
            Zval::Closure(_) => None,
            Zval::Ref(r) => {
                let v = r.borrow().clone();
                self.callback_reason(&v)
            }
            Zval::Object(o) => {
                let cid = o.borrow().class_id as usize;
                match resolve_method_runtime(&self.classes, cid, b"__invoke") {
                    Some(_) => None,
                    None => Some("no array or string given".to_string()),
                }
            }
            Zval::Str(s) => {
                let b = s.as_bytes();
                match b.windows(2).position(|w| w == b"::") {
                    Some(pos) => self.method_reason(&Zval::Str(PhpStr::new(b[..pos].to_vec())), &b[pos + 2..]),
                    None if self.is_name_callable(b) => None,
                    None => Some(format!("function \"{}\" not found or invalid function name", String::from_utf8_lossy(b))),
                }
            }
            Zval::Array(a) => {
                if a.len() != 2 {
                    return Some("array callback must have exactly two members".to_string());
                }
                let el: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
                if !matches!(el[0], Zval::Object(_) | Zval::Str(_)) {
                    return Some("first array member is not a valid class name or object".to_string());
                }
                let Zval::Str(m) = &el[1] else { return Some("second array member is not a valid method".to_string()) };
                self.method_reason(&el[0], m.as_bytes())
            }
            _ => Some("no array or string given".to_string()),
        }
    }

    fn method_reason(&mut self, cls: &Zval, m: &[u8]) -> Option<String> {
        let cid = match cls {
            Zval::Object(_) => object_class_id(cls)?,
            Zval::Str(s) => match self.resolve_dynamic_class(cls) {
                Ok(c) => c,
                Err(_) => return Some(format!("class \"{}\" not found", String::from_utf8_lossy(s.as_bytes()))),
            },
            _ => return None,
        };
        let magic: &[u8] = if matches!(cls, Zval::Object(_)) { b"__call" } else { b"__callStatic" };
        if resolve_method_runtime(&self.classes, cid, m).is_some() || resolve_method_runtime(&self.classes, cid, magic).is_some() {
            return None;
        }
        Some(format!(
            "class {} does not have a method \"{}\"",
            String::from_utf8_lossy(&self.classes[cid].name),
            String::from_utf8_lossy(m)
        ))
    }
}
