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
            // Scope keywords resolve against the caller at call time: not judged here.
            Zval::Str(s) if matches!(s.as_bytes().to_ascii_lowercase().as_slice(), b"self" | b"parent" | b"static") => {
                return match self.callable_class(cls) {
                    Err(PhpError::Error(m)) => Some(m.replacen("Cannot", "cannot", 1)),
                    _ => None,
                };
            }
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

impl<'m> Vm<'m> {
    /// zpp's callback check for a builtin's `$callback` parameter (`n` is its
    /// 1-based position), run before the builtin does any work.
    pub(super) fn check_cb(&mut self, cb: Option<&Zval>, fname: &str, n: usize, nullable: bool) -> Result<(), PhpError> {
        let Some(cb) = cb else { return Ok(()) };
        let cb = cb.deref_clone();
        if matches!(cb, Zval::Closure(_)) || (nullable && matches!(cb, Zval::Null)) {
            return Ok(());
        }
        self.callable_kw_deprecation(&cb)?;
        match self.callback_reason(&cb) {
            Some(r) => Err(PhpError::TypeError(format!(
                "{fname}(): Argument #{n} ($callback) must be a valid callback{}, {r}",
                if nullable { " or null" } else { "" }
            ))),
            None => Ok(()),
        }
    }
}

impl<'m> Vm<'m> {
    /// The class of a callable's class part: `self`/`parent`/`static` resolve
    /// against the calling frame (a forwarding call, flag `true`), anything
    /// else through [`Self::resolve_dynamic_class`].
    pub(super) fn callable_class(&mut self, v: &Zval) -> Result<(ClassId, bool), PhpError> {
        let kw = match v {
            Zval::Str(s) => s.as_bytes().to_ascii_lowercase(),
            _ => Vec::new(),
        };
        let top = self.frames.len().wrapping_sub(1);
        let fr = self.frames.get(top);
        let (class, stat) = (fr.and_then(|f| f.class), fr.and_then(|f| f.static_class));
        let none = |k: &str| PhpError::Error(format!("Cannot access \"{k}\" when no class scope is active"));
        match kw.as_slice() {
            b"self" => class.map(|c| (c, true)).ok_or_else(|| none("self")),
            b"static" => stat.or(class).map(|c| (c, true)).ok_or_else(|| none("static")),
            b"parent" => {
                let c = class.ok_or_else(|| none("parent"))?;
                self.classes[c].parent.map(|p| (p, true)).ok_or_else(|| {
                    PhpError::Error("Cannot access \"parent\" when current class scope has no parent".to_string())
                })
            }
            _ => Ok((self.resolve_dynamic_class(v)?, false)),
        }
    }

    /// PHP 8.2's deprecation for `self`/`parent`/`static` in a callable, raised
    /// once where the callable is accepted (not per invocation).
    pub(super) fn callable_kw_deprecation(&mut self, cb: &Zval) -> Result<(), PhpError> {
        let cls = match cb {
            Zval::Str(s) => match s.as_bytes().windows(2).position(|w| w == b"::") {
                Some(p) => s.as_bytes()[..p].to_vec(),
                None => return Ok(()),
            },
            Zval::Array(a) if a.len() == 2 => match a.iter().next().map(|(_, v)| v.deref_clone()) {
                Some(Zval::Str(s)) => s.as_bytes().to_vec(),
                _ => return Ok(()),
            },
            _ => return Ok(()),
        };
        let kw = cls.to_ascii_lowercase();
        if matches!(kw.as_slice(), b"self" | b"parent" | b"static") && self.callable_class(&Zval::Str(PhpStr::new(kw.clone()))).is_ok() {
            self.diags.push(Diag::Deprecated(format!("Use of \"{}\" in callables is deprecated", String::from_utf8_lossy(&kw))));
            let top = self.frames.len() - 1;
            let line = self.cur_line(top);
            self.flush_diags(line)?;
        }
        Ok(())
    }
}

impl<'m> Vm<'m> {
    /// Whether the by-ref `$array` slot of the calling frame holds an array (or,
    /// with `objects`, an object): its zpp check precedes the callback's.
    pub(super) fn slot_arrayish(&self, slot: Slot, objects: bool) -> bool {
        let top = self.frames.len() - 1;
        match self.frames[top].slots.get(slot as usize).map(Zval::deref_clone) {
            Some(Zval::Array(_)) => true,
            Some(Zval::Object(_)) => objects,
            _ => false,
        }
    }
}

/// A first-class callable's creation failure (`make_method_closure`'s
/// zend_is_callable reason) as the `Error` the equivalent call raises.
pub(super) fn fcc_error(r: String, scope: Option<&str>) -> PhpError {
    let from = scope.map_or("global scope".to_string(), |c| format!("scope {c}"));
    for vis in ["private", "protected"] {
        if let Some(m) = r.strip_prefix(&format!("cannot access {vis} method ")) {
            return PhpError::Error(format!("Call to {vis} method {m} from {from}"));
        }
    }
    if let Some(rest) = r.strip_prefix("class ").and_then(|x| x.strip_suffix('"')) {
        if let Some((c, m)) = rest.split_once(" does not have a method \"") {
            return PhpError::Error(format!("Call to undefined method {c}::{m}()"));
        }
    }
    if let Some(f) = r.strip_prefix("function \"").and_then(|x| x.strip_suffix("\" not found or invalid function name")) {
        return PhpError::Error(format!("Call to undefined function {f}()"));
    }
    let mut c = r.chars();
    PhpError::Error(c.next().map_or(String::new(), |f| f.to_uppercase().chain(c).collect()))
}
