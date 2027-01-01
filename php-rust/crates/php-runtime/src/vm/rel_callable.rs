//! S-195 lot 32 — two rules of dynamic calls.
//! * The deprecated relative form `[C, "parent::m"]` / `[$o, "self::m"]` / `[C, "A::m"]`: the word is read against the
//!   class of the first member (zend_is_callable_check_func with `ce_org`), the method is looked up on that class.
//! * The scope-introspection builtins cannot be called through a name (zend_forbid_dynamic_call).

use super::*;

/// Where `register_shutdown_function()` was called: the class, the called class and, for a method named through its class, `$this`.
pub(in crate::vm) type ShutdownScope = (Option<ClassId>, Option<ClassId>, Option<Zval>);

impl<'m> Vm<'m> {
    /// (lot 96) Zend resolves the callable when it is registered: what `self` means, and the object a method named through
    /// its class runs on, are those of that moment.
    pub(in crate::vm) fn shutdown_scope(&self, cb: &Zval) -> ShutdownScope {
        let Some(f) = self.frames.last() else { return Default::default() };
        let (class, method) = match cb {
            Zval::Str(s) => match s.as_bytes().windows(2).position(|w| w == b"::") {
                Some(at) => (s.as_bytes()[..at].to_vec(), s.as_bytes()[at + 2..].to_vec()),
                None => return Default::default(),
            },
            _ => match Self::rel_parts(cb) {
                Some((Zval::Str(c), m)) => (c.as_bytes().to_vec(), m),
                Some(_) => return (f.class, f.static_class, None),
                None => return Default::default(),
            },
        };
        let cid = self.scope_word_class(&class).or_else(|| self.class_id_from_value(&Zval::Str(PhpStr::new(class))));
        let on_this = cid.and_then(|c| resolve_method_runtime(&self.classes, c, &method)).is_some_and(|(d, i)| !self.classes[d].methods[i].is_static);
        (f.class, f.static_class, f.this.clone().filter(|_| on_this))
    }

    /// The bottom frame stands in that place while the callback is called.
    pub(in crate::vm) fn enter_shutdown_scope(&mut self, (class, called, this): ShutdownScope) {
        if let Some(f) = self.frames.first_mut() {
            f.class = class;
            f.static_class = called;
            f.this = this;
        }
    }

    /// `(class of the first member, class the word names, method)` of a relative array callable; `None` for any other form.
    pub(in crate::vm) fn rel_method(&self, first: &Zval, m: &[u8]) -> Option<(ClassId, ClassId, Vec<u8>)> {
        let at = m.windows(2).position(|w| w == b"::")?;
        let base = match first {
            Zval::Object(_) => object_class_id(first)?,
            Zval::Str(s) if !super::zpp::is_scope_word(s.as_bytes()) => self.class_id_from_value(first)?,
            _ => return None,
        };
        let word = &m[..at];
        let target = if word.eq_ignore_ascii_case(b"self") {
            base
        } else if word.eq_ignore_ascii_case(b"parent") {
            self.classes[base].parent?
        } else if word.eq_ignore_ascii_case(b"static") {
            self.frames.last().and_then(|f| f.static_class).filter(|s| self.instance_of(*s, base)).unwrap_or(base)
        } else {
            let t = self.class_id_from_value(&Zval::Str(PhpStr::new(word.to_vec())))?;
            self.instance_of(base, t).then_some(t)?
        };
        Some((base, target, m[at + 2..].to_vec()))
    }

    /// A relative array callable handed to a builtin that calls it (a direct `$c()` does not read the form, as in Zend).
    pub(in crate::vm) fn rel_callee(&self, v: &Zval) -> Option<(Zval, ClassId, Vec<u8>)> {
        let (c, m) = Self::rel_parts(v)?;
        let (_, target, mm) = self.rel_method(&c, &m)?;
        Some((c, target, mm))
    }

    fn rel_parts(v: &Zval) -> Option<(Zval, Vec<u8>)> {
        let Zval::Array(a) = v else { return None };
        if a.len() != 2 {
            return None;
        }
        match (a.get(&Key::Int(0))?.deref_clone(), a.get(&Key::Int(1))?.deref_clone()) {
            (c, Zval::Str(m)) => Some((c, m.as_bytes().to_vec())),
            _ => None,
        }
    }

    /// Zend's notice for a relative array callable that resolves.
    pub(in crate::vm) fn rel_note(&mut self, v: &Zval) {
        let Some((c, m)) = Self::rel_parts(v) else { return };
        if let Some((base, _, _)) = self.rel_method(&c, &m) {
            let msg = format!("Callables of the form [\"{}\", \"{}\"] are deprecated", String::from_utf8_lossy(&self.classes[base].name), String::from_utf8_lossy(&m));
            match self.frames.len().checked_sub(1) {
                Some(top) => self.diag_stamped(top, Diag::Deprecated(msg)),
                None => self.diags.push(Diag::Deprecated(msg)),
            }
        }
    }

    /// [`Self::callable_reason`] for a relative array callable.
    pub(in crate::vm) fn rel_reason(&self, first: &Zval, m: &[u8]) -> Option<String> {
        let Some((_, target, mm)) = self.rel_method(first, m) else {
            let at = m.windows(2).position(|w| w == b"::")?;
            let base = match first { Zval::Object(_) => object_class_id(first)?, _ => self.class_id_from_value(first)? };
            let orphan = m[..at].eq_ignore_ascii_case(b"parent") && self.classes[base].parent.is_none();
            return orphan.then(|| "cannot access \"parent\" when current class scope has no parent".to_string());
        };
        let class = String::from_utf8_lossy(&self.classes[target].name).into_owned();
        let Some((decl, idx)) = resolve_method_runtime(&self.classes, target, &mm) else {
            return Some(format!("class {class} does not have a method \"{}\"", String::from_utf8_lossy(&mm)));
        };
        let method = &self.classes[decl].methods[idx];
        let scope = self.frames.last().and_then(|f| f.class);
        if !method_visible_from(&self.classes, scope, method.visibility, decl, &mm) {
            let vis = if matches!(method.visibility, Visibility::Private) { "private" } else { "protected" };
            return Some(format!("cannot access {vis} method {class}::{}()", String::from_utf8_lossy(&method.name)));
        }
        None
    }

    /// The call of a relative array callable: the method of the named class, on the object given (or, named through a
    /// class, on the caller's `$this` when it is of that class).
    pub(in crate::vm) fn rel_call(&mut self, first: &Zval, target: ClassId, mm: &[u8], args: Vec<Zval>) -> Result<(), PhpError> {
        let class = String::from_utf8_lossy(&self.classes[target].name).into_owned();
        let Some((decl, idx)) = resolve_method_runtime(&self.classes, target, mm) else {
            return Err(PhpError::Error(format!("Call to undefined method {class}::{}()", String::from_utf8_lossy(mm))));
        };
        let (is_static, name) = { let m = &self.classes[decl].methods[idx]; (m.is_static, String::from_utf8_lossy(&m.name).into_owned()) };
        let this = match first {
            Zval::Object(_) => Some(first.clone()),
            _ => self.frames.last().and_then(|f| f.this.clone()).filter(|t| object_class_id(t).is_some_and(|c| self.instance_of(c, target))),
        };
        if !is_static && this.is_none() {
            return Err(PhpError::Error(format!("Non-static method {class}::{name}() cannot be called statically")));
        }
        let cid = this.as_ref().and_then(object_class_id).unwrap_or(target);
        self.enter_method_as((target, 0), cid, if is_static { None } else { this }, mm, args)
    }

    /// zend_forbid_dynamic_call: the builtins that read or write the caller's scope, called through a name.
    #[inline]
    pub(in crate::vm) fn no_dynamic(name: &[u8], argc: usize) -> Result<(), PhpError> {
        let n = name.strip_prefix(b"\\").unwrap_or(name);
        if !matches!(n.len(), 7 | 12 | 13 | 16) {
            return Ok(());
        }
        const NAMES: [&str; 6] = ["extract", "compact", "get_defined_vars", "func_get_args", "func_get_arg", "func_num_args"];
        // (A wrong argument count is the builtin's own refusal, and comes first.)
        match NAMES.iter().position(|w| n.eq_ignore_ascii_case(w.as_bytes())).filter(|i| [argc > 0, argc > 0, argc == 0, argc == 0, argc == 1, argc == 0][*i]).map(|i| NAMES[i]) {
            Some(w) => Err(PhpError::Error(format!("Cannot call {w}() dynamically"))),
            None => Ok(()),
        }
    }
}
