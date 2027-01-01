//! S-195 lot 52 — Reflection over property hooks: `ReflectionProperty::getHook()` hands out a `ReflectionMethod`
//! named `$prop::get` / `$prop::set` (it answered null), with the hook's own attributes, lines and parameters.

use super::*;

/// How the read half of a property `++` / `--` was served ([`Vm::rmw_served`]).
pub(in crate::vm) enum Rmw {
    /// `__get` / `__set` did the whole operation; the value is on the stack.
    Done,
    /// A `get` hook returned the old value.
    Old(Zval),
    /// Nothing special: the property itself.
    Plain,
}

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

    /// `$o->p++` / `--$o->p` on a property with a `get` hook (S-195 lot 54): the old value is what the hook returns,
    /// run here to completion — the op used to read the backing value, so the hook never ran (and a virtual typed
    /// property died "before initialization"). `None`: no hook serves the read. A virtual property with no `set`
    /// hook cannot be written at all.
    pub(in crate::vm) fn hook_old(&mut self, obj: &Zval, name: &[u8]) -> Result<Option<Zval>, PhpError> {
        let Some(o) = deref_object(obj) else { return Ok(None) };
        let (oid, cid) = { let b = o.borrow(); (b.id, b.class_id as usize) };
        let Some(view) = self.hook_view(cid, name) else { return Ok(None) }; // (lot 97)
        if self.classes[view].prop_info.get(name).is_none_or(|pi| pi.hooks.is_none()) || self.hook_guarded(oid, name) {
            return Ok(None);
        }
        let Some(get) = self.prop_hook(cid, name, false) else { return Ok(None) };
        let backed = self.classes[view].prop_info.get(name).and_then(|pi| pi.hooks.as_ref()).is_none_or(|h| h.backed);
        let baseline = self.frames.len();
        self.push_hook(get, Zval::Object(o.clone()), oid, name, None);
        let old = self.drive_to_return(baseline)?.deref_clone();
        if !backed && self.prop_hook(cid, name, true).is_none() { // (lot 95: after the `get`, as Zend writes back)
            return Err(PhpError::Error(format!("Property {}::${} is read-only", String::from_utf8_lossy(&self.classes[cid].name), String::from_utf8_lossy(name))));
        }
        Ok(Some(old))
    }

    /// What serves the read of `$o->p++` / `--$o->p` before the property itself is looked at (S-195 lot 54): a `get`
    /// hook gives the old value ([`Self::hook_old`]); a `__get` that applies makes the whole thing magic, done here.
    pub(in crate::vm) fn rmw_served(&mut self, top: usize, obj: &Zval, name: &[u8], cur: Option<ClassId>, inc: bool, pre: bool) -> Result<Rmw, PhpError> {
        let Some(o) = deref_object(obj) else { return Ok(Rmw::Plain) };
        let cid = o.borrow().class_id as usize;
        if self.classes[cid].has_prop_hooks {
            if let Some(v) = self.hook_old(obj, name)? {
                return Ok(Rmw::Old(v));
            }
        }
        match self.magic_applies(&o, name, cur, MagicKind::Get, b"__get") {
            Some(at) => self.magic_incdec(at, top, obj, &o, name, cur, inc, pre).map(|()| Rmw::Done),
            None => Ok(Rmw::Plain),
        }
    }

    /// `$o->p++` on a property that `__get` serves: read through `__get` (to completion), written through `__set`
    /// when it applies, else into the property. The op used to skip both — it warned "Undefined property" and
    /// created a dynamic property, so the magic methods never ran. The expression's value is pushed here.
    #[cold]
    #[inline(never)]
    #[allow(clippy::too_many_arguments)]
    fn magic_incdec(&mut self, (defc, midx, oid): (ClassId, usize, u32), top: usize, obj: &Zval, o: &Rc<RefCell<Object>>, name: &[u8], cur: Option<ClassId>, inc: bool, pre: bool) -> Result<(), PhpError> {
        let baseline = self.frames.len();
        self.push_magic_prop(defc, midx, oid, MagicKind::Get, obj.clone(), name, None, None, false)?;
        let old = self.drive_to_return(baseline)?.deref_clone();
        let mut newv = old.clone();
        if inc {
            ops::increment(&mut newv, &mut self.diags)?;
        } else {
            ops::decrement(&mut newv, &mut self.diags)?;
        }
        self.flush_diags(self.cur_line(top))?;
        self.frames[top].stack.push(if pre { newv.clone() } else { old });
        if let Some((defc, midx, oid)) = self.magic_applies(o, name, cur, MagicKind::Set, b"__set") {
            // (its frame runs next; what `__set` returns is discarded)
            return self.push_magic_prop(defc, midx, oid, MagicKind::Set, obj.clone(), name, Some(newv), Some(php_types::zcell(Zval::Null)), false);
        }
        let key = self.prop_storage_key(o.borrow().class_id as usize, name, cur);
        if let Some(dropped) = write_property(obj, &key, newv)? {
            self.gc_note(&dropped);
        }
        Ok(())
    }

    /// `empty($o->p)` on a property with a `get` hook (S-195 lot 54). It compiles to "isset, then a silent read,
    /// then not": the silent read took the backing value, so the answer was always true — and Zend calls the hook
    /// once, not twice. When the ops after this `PropIsset` are that shape, the hook runs here to completion and
    /// its result decides; the frame resumes past the silent read. `false`: a plain `isset`.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn hook_empty(&mut self, top: usize, func: &'m Func, target: &Zval, oid: u32, name: &[u8]) -> Result<bool, PhpError> {
        let ip = self.frames[top].ip;
        let ops = &self.frames[top].func.ops;
        let shape = matches!(ops.get(ip), Some(Op::JumpIfFalse(_)))
            && matches!(ops.get(ip + 1), Some(Op::PropGetSilent { name: n }) if &n[..] == name)
            && matches!(ops.get(ip + 2), Some(Op::Unary(crate::hir::UnOp::Not)));
        if !shape {
            return Ok(false);
        }
        let baseline = self.frames.len();
        self.push_hook(func, target.clone(), oid, name, None);
        let v = self.drive_to_return(baseline)?.deref_clone();
        let truthy = convert::to_bool(&v, &mut self.diags);
        let f = &mut self.frames[top];
        f.stack.pop(); // the object kept for the silent read
        f.stack.push(Zval::Bool(!truthy));
        f.ip = ip + 3; // past the read and the `not`: the jump over the "not set" arm
        Ok(true)
    }

    /// `$o->p ?? d`, `$o->p->q ?? d`, `$o->p ??= d` on a property with a `get` hook (lot 95). They compile to "fetch
    /// gate, then a read" and the hook ran twice, or the silent read took the backing value: as in [`Self::hook_empty`]
    /// the hook runs here once, and when the ops after the gate are the read of the same property what it returned is
    /// that read's result — null is "not set".
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn hook_gate(&mut self, top: usize, func: &'m Func, target: &Zval, oid: u32, name: &[u8]) -> Result<(), PhpError> {
        let baseline = self.frames.len();
        self.push_hook(func, target.clone(), oid, name, None);
        let v = self.drive_to_return(baseline)?.deref_clone();
        let f = &mut self.frames[top];
        let (ip, ops) = (f.ip, &f.func.ops);
        let reads = |at: usize| matches!(ops.get(at), Some(Op::PropGetSilent { name: n } | Op::PropGet { name: n, .. }) if &n[..] == name);
        if !matches!(v, Zval::Null | Zval::Undef) && matches!(ops.get(ip), Some(Op::JumpIfFalse(_))) {
            if reads(ip + 1) {
                f.stack.pop(); // the object kept for the read
                f.stack.push(v);
                f.ip = ip + 2;
                return Ok(());
            }
            if matches!(ops.get(ip + 1), Some(Op::Dup)) && reads(ip + 2) {
                f.stack.push(v);
                f.ip = ip + 3;
                return Ok(());
            }
        }
        f.stack.push(Zval::Bool(!matches!(v, Zval::Null | Zval::Undef)));
        Ok(())
    }

    /// A typed static property declared without a default that nothing has written yet (S-195 lot 54): Reflection
    /// reports it uninitialized, leaves it out of `getStaticProperties()` and refuses to read it.
    pub(in crate::vm) fn static_born_uninit(&self, cid: ClassId, name: &[u8]) -> bool {
        let Some((decl, idx)) = find_static_prop(&self.classes, cid, name) else { return false };
        let key = (decl, name.to_vec());
        self.classes[decl].static_props[idx].uninit && (self.static_uninit.contains(&key) || !self.static_props.contains_key(&key))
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
