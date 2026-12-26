//! S-195 lot 52 — Reflection over property hooks: `ReflectionProperty::getHook()` hands out a `ReflectionMethod`
//! named `$prop::get` / `$prop::set` (it answered null), with the hook's own attributes, lines and parameters.

use super::*;

impl<'m> Vm<'m> {
    /// The function a reflected method name designates on `cid`, with the class that declares it: a declared method,
    /// or the hook `$prop::get` / `$prop::set`.
    pub(in crate::vm) fn reflect_method_func(&self, cid: ClassId, method: &[u8]) -> Option<(&'m Func, ClassId)> {
        if let Some(rest) = method.strip_prefix(b"$") {
            let (prop, set) = match rest {
                [p @ .., b':', b':', b'g', b'e', b't'] => (p, false),
                [p @ .., b':', b':', b's', b'e', b't'] => (p, true),
                _ => return None,
            };
            let decl = self.classes[cid].prop_info.get(prop)?.declaring_class;
            return self.prop_hook(cid, prop, set).map(|f| (f, decl));
        }
        self.find_method_reflect(cid, method).map(|(m, c, _)| (&m.func, c))
    }

    fn hook_args(&self, args: &[Zval], at: usize) -> Option<(ClassId, Vec<u8>, bool)> {
        let s = |i: usize| match args.get(i).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => Some(s.as_bytes().to_vec()),
            _ => None,
        };
        let (cname, prop, kind) = (s(at)?, s(at + 1)?, s(at + 2)?);
        let &cid = self.class_index.get(&cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase()[..])?;
        Some((cid, prop, kind == b"set"))
    }

    /// `__reflect_hook_info($class, $prop, $kind)` — the descriptor of a hook shaped like a method's, or false.
    pub(in crate::vm) fn ho_reflect_hook_info(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let Some((cid, prop, set)) = self.hook_args(args, 0) else { return Ok(Zval::Bool(false)) };
        let Some(pi) = self.classes[cid].prop_info.get(prop.as_slice()) else { return Ok(Zval::Bool(false)) };
        let Some(func) = self.prop_hook(cid, &prop, set) else { return Ok(Zval::Bool(false)) };
        let (decl, is_final) = (pi.declaring_class, pi.hooks.as_ref().is_some_and(|h| h.finals[usize::from(set)]));
        let vis: &[u8] = match pi.visibility {
            crate::hir::Visibility::Public => b"public",
            crate::hir::Visibility::Protected => b"protected",
            crate::hir::Visibility::Private => b"private",
        };
        let mut d = self.build_func_descriptor(func, Some(decl))?;
        let mut put = |k: &[u8], v: Zval| {
            d.insert(Key::Str(PhpStr::new(k.to_vec())), v);
        };
        put(b"static", Zval::Bool(false));
        put(b"final", Zval::Bool(is_final));
        put(b"abstract", Zval::Bool(false));
        put(b"visibility", Zval::Str(PhpStr::new(vis.to_vec())));
        put(b"declaringClass", Zval::Str(PhpStr::new(self.classes[decl].name.to_vec())));
        if func.line > 0 {
            put(b"startLine", Zval::Long(i64::from(func.line)));
        }
        Ok(Zval::Array(Rc::new(d)))
    }

    /// `__reflect_hook_invoke($object, $class, $prop, $kind, $value)` — run the hook of the reflected class on
    /// `$object`, to completion.
    pub(in crate::vm) fn ho_reflect_hook_invoke(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let Some((cid, prop, set)) = self.hook_args(args, 1) else { return Ok(Zval::Null) };
        let Some(obj) = args.first().map(|v| v.deref_clone()).filter(|v| matches!(v, Zval::Object(_))) else { return Ok(Zval::Null) };
        let Some(func) = self.prop_hook(cid, &prop, set) else { return Ok(Zval::Null) };
        let oid = deref_object(&obj).map(|o| o.borrow().id).unwrap_or(0);
        let baseline = self.frames.len();
        self.push_hook(func, obj, oid, &prop, set.then(|| args.get(4).map(|v| v.deref_clone()).unwrap_or(Zval::Null)));
        self.frames.last_mut().expect("hook frame just pushed").ret_cell = None;
        let r = self.drive_to_return(baseline)?;
        Ok(if set { Zval::Null } else { r })
    }

    /// What an internal attribute's own validator says of the class-like `cid` it sits on — raised by
    /// `newInstance()` when `#[\DelayedTargetValidation]` kept the compiler quiet (the kind word is Zend's).
    pub(in crate::vm) fn attr_class_validator(&self, attr: &[u8], cid: ClassId) -> Result<(), PhpError> {
        let cc = self.classes[cid];
        let is = |w: &[u8]| attr.strip_prefix(b"\\").unwrap_or(attr).eq_ignore_ascii_case(w);
        let kind = if self.is_trait_shadow(cid) {
            "trait"
        } else {
            match cc.instantiable {
                Instantiable::Interface => "interface",
                Instantiable::Enum => "enum",
                Instantiable::Abstract if is(b"Attribute") => "abstract class",
                _ if is(b"AllowDynamicProperties") && cc.is_readonly => "readonly class",
                _ if is(b"Deprecated") => "class",
                _ => return Ok(()),
            }
        };
        let shown = if is(b"Attribute") {
            "Attribute"
        } else if is(b"AllowDynamicProperties") {
            "AllowDynamicProperties"
        } else if is(b"Deprecated") && kind != "trait" {
            "Deprecated"
        } else {
            return Ok(());
        };
        Err(PhpError::Error(format!("Cannot apply #[\\{shown}] to {kind} {}", String::from_utf8_lossy(&cc.name))))
    }

    /// The same for a method: `#[\NoDiscard]` on a property hook.
    pub(in crate::vm) fn attr_hook_validator(&self, attr: &[u8], method: &[u8]) -> Result<(), PhpError> {
        if method.first() == Some(&b'$') && attr.strip_prefix(b"\\").unwrap_or(attr).eq_ignore_ascii_case(b"NoDiscard") {
            return Err(PhpError::Error("#[\\NoDiscard] is not supported for property hooks".into()));
        }
        Ok(())
    }
}
