//! (lot 97) Which class's hooks an access runs: a method of `A` reading its own private `$p` on a `B` that redeclares
//! `$p` reaches `A`'s property, hooks included, as `resolve_prop_access` already does for the slot.

use super::*;

/// The class whose table answers for the hooks of `name` on a `cid`, for an access made from `scope`; `None` when what
/// `cid` inherits is an ancestor's private property, out of the scope's reach: no property at all.
pub(in crate::vm) fn hook_class(classes: &[&CompiledClass], cid: ClassId, name: &[u8], scope: Option<ClassId>) -> Option<ClassId> {
    let private_in = |c: ClassId| prop_info(classes, c, name).filter(|pi| pi.visibility == crate::hir::Visibility::Private).map(|pi| pi.declaring_class);
    match scope {
        Some(s) if s != cid && private_in(s) == Some(s) && class_is_a(classes, cid, s) => Some(s),
        _ => private_in(cid).is_none_or(|d| d == cid).then_some(cid),
    }
}

impl<'m> Vm<'m> {
    /// [`hook_class`] for the running frame.
    pub(in crate::vm) fn hook_view(&self, cid: ClassId, name: &[u8]) -> Option<ClassId> {
        hook_class(&self.classes, cid, name, self.frames.last().and_then(|f| f.class))
    }

    /// The guard a running hook holds: a private property is another property than the one of the same name in a subclass.
    pub(in crate::vm) fn hook_key(&self, oid: u32, name: &[u8], scope: Option<ClassId>) -> (u32, MagicKind, Vec<u8>) {
        let own = scope.and_then(|s| prop_info(&self.classes, s, name).filter(|pi| pi.visibility == crate::hir::Visibility::Private && pi.declaring_class == s));
        (oid, MagicKind::Hook, own.map_or_else(|| name.to_vec(), |pi| pi.storage_key.to_vec()))
    }

    /// The `get` hook `get_object_vars` runs: none on an object whose own class shows no hooked property (Zend's fast path).
    pub(in crate::vm) fn vars_hook(&self, cid: ClassId, name: &[u8], cur: Option<ClassId>) -> Option<&'m Func> {
        let hooked = self.classes[cid].has_prop_hooks && self.classes[cid].prop_info.values().any(|pi| pi.hooks.is_some());
        hooked.then(|| self.prop_hook_in(hook_class(&self.classes, cid, name, cur)?, name)).flatten()
    }

    /// A generator hook runs its body after the call that made it returned: reading its own property there reaches the slot.
    pub(in crate::vm) fn in_hook_generator(&self, oid: u32, name: &[u8]) -> bool {
        self.frames.last().is_some_and(|f| {
            f.func.is_generator
                && f.func.name.strip_prefix(b"$").and_then(|n| n.strip_suffix(b"::get").or_else(|| n.strip_suffix(b"::set"))) == Some(name)
                && f.this.as_ref().is_some_and(|t| object_id(t) == oid)
        })
    }

    /// `isset($o->p)` over the `get` hook just called: its return is judged; the generator one hands back is set.
    pub(in crate::vm) fn hook_isset(&mut self, func: &Func, top: usize) {
        if func.is_generator {
            *self.frames[top].stack.last_mut().expect("the generator") = Zval::Bool(true);
        } else {
            self.frames.last_mut().expect("hook frame just pushed").flags.set(FrameFlags::RET_ISSET, true);
        }
    }

    /// The hidden `__hook_arg(prop, name, value)`: the named argument of `parent::$prop::set(name: value)`.
    pub(in crate::vm) fn ho_hook_arg(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let [Zval::Str(prop), Zval::Str(name), value] = &args[..] else { return Ok(Zval::Null) };
        let parent = self.frames.last().and_then(|f| f.class).and_then(|c| self.classes[c].parent);
        let hook = parent.and_then(|p| self.prop_hook(p, prop.as_bytes(), true));
        let takes = hook.and_then(|f| f.param_names.first()).map_or(&b"value"[..], |n| &n[..]);
        if takes != name.as_bytes() {
            return Err(PhpError::Error(format!("Unknown named parameter ${}", String::from_utf8_lossy(name.as_bytes()))));
        }
        Ok(value.deref_clone())
    }

    /// What `var_export` shows of `v`: an object with hooked properties shows what their `get` hooks answer, virtual ones
    /// included, in declaration order. `None`: `v` holds no such object.
    pub(in crate::vm) fn export_hooked(&mut self, v: &Zval) -> Result<Option<Zval>, PhpError> {
        if !self.holds_hooked(v, &mut std::collections::HashSet::new()) { return Ok(None); }
        let base = EXPORTING.with(|c| c.borrow().len());
        let r = self.export_value(v);
        EXPORTING.with(|c| c.borrow_mut().truncate(base));
        r.map(Some)
    }

    fn holds_hooked(&self, v: &Zval, seen: &mut std::collections::HashSet<usize>) -> bool {
        match v {
            Zval::Ref(c) => self.holds_hooked(&c.borrow(), seen),
            Zval::Array(a) => seen.insert(Rc::as_ptr(a) as usize) && a.iter().any(|(_, x)| self.holds_hooked(x, seen)),
            Zval::Object(o) => {
                let b = o.borrow();
                seen.insert(b.id as usize) && !b.info.is_enum_case
                    && (self.classes[b.class_id as usize].has_prop_hooks || b.props.iter().any(|(_, x)| self.holds_hooked(x, seen)))
            }
            _ => false,
        }
    }

    /// Rebuilds the whole graph, and cuts its cycles as the exporter would: a rebuilt value is no longer the one it holds.
    fn export_value(&mut self, v: &Zval) -> Result<Zval, PhpError> {
        let me = match v {
            Zval::Ref(c) => { let v = c.borrow().clone(); return self.export_value(&v) }
            Zval::Array(a) => Rc::as_ptr(a) as usize,
            Zval::Object(o) if !o.borrow().info.is_enum_case => o.borrow().id as usize,
            _ => return Ok(v.clone()),
        };
        if EXPORTING.with(|c| c.borrow().contains(&me)) { // (a hook exporting its own object lands here too)
            self.diags.push(Diag::Warning("var_export does not handle circular references".to_string()));
            return Ok(Zval::Null);
        }
        EXPORTING.with(|c| c.borrow_mut().push(me));
        let r = match v {
            Zval::Array(a) => {
                let mut out = (**a).clone();
                for (k, x) in a.iter() {
                    let n = self.export_value(x)?;
                    out.insert(k.clone(), n);
                }
                Zval::Array(Rc::new(out))
            }
            Zval::Object(o) => {
                let (id, cid) = { let b = o.borrow(); (b.id, b.class_id as usize) };
                self.export_object(v, o, id, cid)?
            }
            _ => unreachable!("only the two are named above"),
        };
        EXPORTING.with(|c| c.borrow_mut().pop());
        Ok(r)
    }

    fn export_object(&mut self, v: &Zval, o: &Rc<RefCell<Object>>, id: u32, cid: ClassId) -> Result<Zval, PhpError> {
        let (mut props, mut shown) = (php_types::Props::new(), Vec::new());
        if self.classes[cid].has_prop_hooks {
            let mut chain = vec![cid];
            while let Some(p) = self.classes[*chain.last().expect("a class")].parent { chain.push(p); }
            for c in chain.into_iter().rev() {
                for (name, vis) in &self.classes[c].own_prop_vis {
                    let view = if *vis == crate::hir::Visibility::Private { c } else { cid };
                    let Some(pi) = self.classes[view].prop_info.get(name) else { continue };
                    if shown.contains(&pi.storage_key) { continue; }
                    shown.push(pi.storage_key.clone());
                    // (a private one behind a plain property of the object's own class shows its slot)
                    let plain = view != cid && self.classes[cid].prop_info.get(name).is_some_and(|own| own.storage_key != pi.storage_key && own.hooks.is_none());
                    let val = match pi.hooks.as_ref().and_then(|h| h.get.as_ref()).filter(|_| !plain) {
                        Some(f) => {
                            let baseline = self.frames.len();
                            self.push_hook(f, v.clone(), id, name, None);
                            Some(self.drive_to_return(baseline)?)
                        }
                        None => o.borrow().props.get(&pi.storage_key).cloned(),
                    };
                    if let Some(val) = val.filter(|v| !matches!(v, Zval::Undef)) { props.set(&pi.storage_key, val); }
                }
            }
        }
        let rest: Vec<(Vec<u8>, Zval)> = o.borrow().props.iter().filter(|(k, _)| !shown.iter().any(|s| s[..] == **k)).map(|(k, v)| (k.to_vec(), v.clone())).collect();
        for (k, v) in rest { props.set(&k, v); }
        let held: Vec<(Vec<u8>, Zval)> = props.iter().map(|(k, v)| (k.to_vec(), v.clone())).collect();
        for (k, v) in held {
            let n = self.export_value(&v)?;
            props.set(&k, n);
        }
        let shell = self.object_shell(cid, 0);
        shell.borrow_mut().props = props;
        Ok(Zval::Object(shell))
    }

    /// A serialized value for a virtual property: Zend's Warning, and the whole `unserialize` fails right after the name.
    pub(in crate::vm) fn unser_virtual(&mut self, cid: ClassId, k: &[u8]) -> bool {
        if !self.classes[cid].has_prop_hooks || !self.is_virtual_hooked(cid, k) { return false; }
        self.diags.push(Diag::Warning(format!("unserialize(): Cannot unserialize value for virtual property {}::${}", String::from_utf8_lossy(&self.classes[cid].name), String::from_utf8_lossy(k))));
        if self.unser_fail.is_none() {
            self.unser_fail = Some(usize::MAX);
            VIRTUAL_KEY.with(|c| *c.borrow_mut() = k.to_vec());
        }
        true
    }

    /// The class a hook body runs in: the one declaring the property the hook was taken from.
    pub(in crate::vm) fn hook_decl(&self, cid: ClassId, name: &[u8], func: &Func) -> ClassId {
        let mut at = Some(cid);
        while let Some(c) = at {
            if let Some(pi) = prop_info(&self.classes, c, name).filter(|pi| pi.hooks.as_ref().is_some_and(|h| [&h.get, &h.set].into_iter().flatten().any(|f| std::ptr::eq(f, func)))) {
                return pi.declaring_class;
            }
            at = self.classes[c].parent;
        }
        cid
    }
}

thread_local! {
    static VIRTUAL_KEY: RefCell<Vec<u8>> = const { RefCell::new(Vec::new()) };
    /// The arrays (by address) and objects (by handle) being exported, a nested `var_export` included.
    static EXPORTING: RefCell<Vec<usize>> = const { RefCell::new(Vec::new()) };
}

/// Where in `bytes` the record refused by [`Vm::unser_virtual`] ends its name; any other offset is what it is.
pub(in crate::vm) fn unser_fail_at(at: usize, bytes: &[u8]) -> usize {
    if at != usize::MAX { return at; }
    VIRTUAL_KEY.with(|c| {
        let k = c.borrow();
        let mut rec = format!("s:{}:\"", k.len()).into_bytes();
        rec.extend_from_slice(&k);
        rec.extend_from_slice(b"\";");
        bytes.windows(rec.len()).position(|w| w == &rec[..]).map_or(0, |p| p + rec.len())
    })
}
