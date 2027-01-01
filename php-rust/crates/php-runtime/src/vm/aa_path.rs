//! S-195 lot 95 — a path that crosses a PROTOCOL before its last step: `$aa['k']->p .= x`, `$h->coll['k']++`,
//! `$o->magic->n += 1`, `isset($aa['k']->p)`. The quiet walkers read raw storage and stop at an ArrayAccess object (or
//! at a property served by `__get` or a `get` hook) with "nothing there": a compound assignment then ran on null and
//! lost what the element held, and isset answered false. Zend fetches each step once, through the protocol, and goes
//! on from what it got. Here the walk does the same: the fetched value becomes the root of the rest of the path.

use super::*;
use crate::vm::arrays::{field_write, AaMagicDescend, AaOp, RmwArg};

/// Where the RW walk ([`Vm::rw_walk`]) could not go on over raw storage: the value reached, the step it was about to
/// take, and that step's position among the keys.
pub(in crate::vm) struct RwStop {
    pub cur: Zval,
    pub step: usize,
    pub key: usize,
}

impl<'m> Vm<'m> {
    /// Is the stop one a protocol serves? An offset of an ArrayAccess object, or a property — not the last step, which
    /// the funnels read and write themselves — that comes from `__get`, from a `get` hook or from a lazy object.
    pub(in crate::vm) fn rw_protocol(&self, top: usize, stop: &RwStop, steps: &[FieldStep], keys: &[Zval]) -> bool {
        let Zval::Object(o) = &stop.cur else { return false };
        let name = match &steps[stop.step] {
            FieldStep::Index => return self.object_implements(&stop.cur, b"arrayaccess"),
            _ if stop.step + 1 == steps.len() => return false,
            s => Self::step_name(s, keys.get(stop.key)).0,
        };
        self.served_step(o, &name, self.frames[top].class)
    }

    /// The property a step names, and how many keys it takes.
    pub(in crate::vm) fn step_name(step: &FieldStep, key: Option<&Zval>) -> (Vec<u8>, usize) {
        match (step, key) {
            (FieldStep::Prop(n), _) => (n.to_vec(), 0),
            (_, Some(k)) => (php_types::convert::to_zstr(k, &mut Default::default()).as_bytes().to_vec(), 1),
            _ => (Vec::new(), 0),
        }
    }

    fn served_step(&self, o: &Rc<RefCell<Object>>, name: &[u8], cur: Option<ClassId>) -> bool {
        let (oid, cid) = {
            let b = o.borrow();
            (b.id, b.class_id as usize)
        };
        self.is_lazy_value(&Zval::Object(Rc::clone(o)))
            || (self.prop_hook(cid, name, false).is_some() && !self.hook_guarded(oid, name))
            || self.magic_applies(o, name, cur, MagicKind::Get, b"__get").is_some()
    }

    /// One step of an isset/empty path (BP_VAR_IS) that a protocol serves: `offsetExists` then `offsetGet`, a `get`
    /// hook, a lazy object. `None`: a plain step. `Some((value, keys taken))`: go on from the value; no value = not set.
    /// An ArrayAccess met before any protocol whose remaining steps are all offsets stays with the older walkers.
    pub(in crate::vm) fn probe_protocol(&mut self, v: &Zval, cur: Option<ClassId>, step: &FieldStep, name: Option<&[u8]>, keys: &[Zval], rest: &[FieldStep], empty_mode: bool, rooted: bool) -> Result<Option<(Option<Zval>, usize)>, PhpError> {
        let Zval::Object(o) = v else { return Ok(None) };
        let Some(name) = name else {
            if !matches!(step, FieldStep::Index) || (!rooted && rest.iter().all(|s| matches!(s, FieldStep::Index))) || !self.object_implements(v, b"arrayaccess") {
                return Ok(None);
            }
            let ex = self.call_method_sync(v.clone(), b"offsetExists", vec![keys[0].clone()])?;
            if !convert::is_true_silent(&ex.deref_clone()) {
                return Ok(Some((None, 1)));
            }
            if rest.is_empty() && !empty_mode {
                return Ok(Some((Some(Zval::Bool(true)), 1))); // (isset asks no more at the last step)
            }
            return Ok(Some((Some(self.call_method_sync(v.clone(), b"offsetGet", vec![keys[0].clone()])?.deref_clone()), 1)));
        };
        let used = usize::from(matches!(step, FieldStep::PropDyn));
        let (oid, cid) = {
            let b = o.borrow();
            (b.id, b.class_id as usize)
        };
        if self.prop_hook(cid, name, false).is_some() && !self.hook_guarded(oid, name) {
            return Ok(Some((Some(self.prop_read_sync(self.frames.len() - 1, v.clone(), name)?.deref_clone()), used)));
        }
        if rooted && self.is_lazy_value(v) {
            let real = self.lazy_prop_access(v.clone(), name, cur, Some(false), (MagicKind::Get, b"__get"))?;
            let fs = FieldScope { classes: &self.classes, scope: cur };
            return Ok(Some((field_get(&real, &[FieldStep::Prop(name.into())], &mut Vec::new().into_iter(), fs), used)));
        }
        Ok(None)
    }

    /// The compound op on the path `steps` rooted at `root`, whose first step is `steps[at]` (keys from `kat`).
    /// Returns what the expression is worth.
    #[inline(never)]
    pub(in crate::vm) fn rmw_rooted(&mut self, top: usize, root: Zval, steps: &[FieldStep], at: usize, mut keys: Vec<Zval>, kat: usize, arg: RmwArg) -> Result<Zval, PhpError> {
        match self.rw_walk(root.deref_clone(), top, steps, at, &mut keys, kat, arg.verb())? {
            Some(stop) if self.rw_protocol(top, &stop, steps, &keys) => self.rmw_through(top, stop, steps, keys, arg),
            _ => self.rmw_finish(top, root, &steps[at..], keys.split_off(kat), arg),
        }
    }

    /// Go on from a protocol stop: fetch the step, then the rest of the path from what was fetched.
    #[inline(never)]
    pub(in crate::vm) fn rmw_through(&mut self, top: usize, stop: RwStop, steps: &[FieldStep], keys: Vec<Zval>, arg: RmwArg) -> Result<Zval, PhpError> {
        let RwStop { cur, step, key } = stop;
        let class = |v: &Zval| deref_object(v).map(|o| String::from_utf8_lossy(o.borrow().class_name.as_bytes()).into_owned()).unwrap_or_default();
        let (got, used, what) = match &steps[step] {
            FieldStep::Index if step + 1 == steps.len() => return self.rmw_aa_leaf(cur, keys[key].clone(), arg),
            FieldStep::Index => {
                let what = format!("element of {}", class(&cur));
                (self.aa_fetch_w(cur, keys[key].clone())?, 1, what)
            }
            s => {
                let (name, used) = Self::step_name(s, keys.get(key));
                if !self.is_lazy_value(&cur) {
                    if let Some(got) = self.magic_fetch_w(top, &cur, &name)? { return self.rmw_rooted(top, got, steps, step + 1, keys, key + used, arg); } // (lot 97)
                }
                let what = format!("property {}::${}", class(&cur), String::from_utf8_lossy(&name));
                (self.prop_read_sync(top, cur, &name)?.deref_clone(), used, what)
            }
        };
        if !matches!(got, Zval::Object(_) | Zval::Ref(_)) {
            self.diags.push(Diag::Notice(format!("Indirect modification of overloaded {what} has no effect")));
            self.flush_now(top)?;
        }
        self.rmw_rooted(top, got, steps, step + 1, keys, key + used, arg)
    }

    /// No protocol is left before the last step.
    fn rmw_finish(&mut self, top: usize, mut root: Zval, steps: &[FieldStep], keys: Vec<Zval>, arg: RmwArg) -> Result<Zval, PhpError> {
        if self.is_lazy_value(&root) {
            let name = match steps.first() {
                Some(FieldStep::Prop(n)) => Some(n.clone()),
                Some(FieldStep::PropDyn) => Some(self.dyn_prop_name_value(&keys[0].clone())?),
                _ => None,
            };
            if let Some(n) = name {
                let cur = self.frames[top].class;
                root = self.lazy_prop_access(root, &n, cur, Some(true), (MagicKind::Set, b"__set"))?;
            }
        }
        let old = self.field_old_in(&root, top, steps, &keys)?;
        let (new, out) = self.rmw_apply(old.clone(), &arg)?;
        if let RmwArg::IncDec { inc, .. } = &arg {
            self.path_inc_range(&root, top, steps, &keys, &old, *inc, &new)?;
        }
        let cell = match root {
            Zval::Ref(rc) => rc,
            v => php_types::zcell_prop(v),
        };
        self.path_said = None;
        self.field_set_in_root(cell, top, steps, keys, new, false, true)?;
        Ok(if matches!(arg, RmwArg::IncDec { pre: false, .. }) { out } else { self.path_worth(top, out) })
    }

    /// What an assignment through a path is worth: the value as the typed property took it (`$a->b->int = '8'` is 8).
    /// The note counts only when this very frame wrote it: a `__set` or `offsetSet` run on the way leaves its own.
    #[inline]
    pub(in crate::vm) fn path_worth(&mut self, top: usize, given: Zval) -> Zval {
        match self.path_said.take() {
            Some((at, v)) if at == top => v,
            _ => given,
        }
    }

    /// `$a->b->int++` past the edge: the message of the direct form ([`Self::incdec_prop_typed`]).
    #[inline]
    pub(in crate::vm) fn path_inc_range(&mut self, root: &Zval, top: usize, steps: &[FieldStep], keys: &[Zval], old: &Zval, inc: bool, new: &Zval) -> Result<(), PhpError> {
        if matches!((old, new), (Zval::Long(_), Zval::Double(_))) { self.path_inc_left(root, top, steps, keys, old, inc, new) } else { Ok(()) }
    }

    #[cold]
    #[inline(never)]
    fn path_inc_left(&mut self, root: &Zval, top: usize, steps: &[FieldStep], keys: &[Zval], old: &Zval, inc: bool, new: &Zval) -> Result<(), PhpError> {
        let last = steps.len() - 1;
        if matches!(steps[last], FieldStep::Index | FieldStep::Append) {
            return Ok(());
        }
        let (name, used) = Self::step_name(&steps[last], keys.last());
        let fs = FieldScope { classes: &self.classes, scope: self.frames[top].class };
        let recv = if last == 0 { Some(root.deref_clone()) } else { field_get(root, &steps[..last], &mut keys[..keys.len() - used].to_vec().into_iter(), fs).map(|v| v.deref_clone()) };
        if let Some(Zval::Object(o)) = &recv {
            let ocid = o.borrow().class_id as usize;
            self.incdec_prop_typed(ocid, &name, old, inc, new.clone(), &Zval::Object(Rc::clone(o)))?;
        }
        Ok(())
    }

    /// A declared property written through a path or a run-time name obeys its set visibility and `readonly`, as the
    /// direct form does. `Some(clone)`: a permitted first write, to be recorded once the value is accepted.
    #[inline(never)]
    pub(in crate::vm) fn path_write_guard(&self, o: &Rc<RefCell<Object>>, ocid: ClassId, name: &[u8], cur: Option<ClassId>) -> Result<Option<bool>, PhpError> {
        let PropAccess::Slot { key, .. } = resolve_prop_access(&self.classes, ocid, name, cur) else { return Ok(None) };
        if let Some(e) = asym_write_error(&self.classes, cur, ocid, name, "modify") {
            return Err(e);
        }
        let Some(decl) = prop_readonly_decl(&self.classes, ocid, name) else { return Ok(None) };
        let b = o.borrow();
        if b.readonly_clone_writable(key) {
            return Ok(Some(true));
        }
        let set_vis = prop_info(&self.classes, ocid, name).and_then(|pi| pi.set_visibility);
        match readonly_write_error(&self.classes, cur, decl, name, b.is_readonly_init(key), set_vis) {
            Some(e) => Err(e),
            None => Ok(Some(false)),
        }
    }

    /// The read half of `$aa[k] OP= x`. An exception out of `offsetGet` leaves Zend with nothing to work on: it raises
    /// "Cannot use object of type E as array", with that exception as the previous one.
    pub(in crate::vm) fn aa_get_rmw(&mut self, obj: &Zval, key: &Zval) -> Result<Zval, PhpError> {
        match self.call_method_sync(obj.clone(), b"offsetGet", vec![key.clone()]) {
            Err(PhpError::Thrown(prev)) if !self.is_fiber_exit(&prev) => {
                let class = deref_object(obj).map(|o| String::from_utf8_lossy(o.borrow().class_name.as_bytes()).into_owned()).unwrap_or_default();
                let made = match self.class_index.get(&b"error"[..]).copied() {
                    Some(cid) => self.synthesize_throwable(cid, &format!("Cannot use object of type {class} as array"))?,
                    None => return Err(PhpError::Thrown(prev)),
                };
                if let (Some(n), Some(o)) = (deref_object(&made), deref_object(&prev)) { self.set_previous(&n, &o, prev); }
                Err(PhpError::Thrown(made))
            }
            r => Ok(r?.deref_clone()),
        }
    }

    /// `unset($o->$name)` obeys what `unset($o->name)` does: hooks, visibility, set visibility, `readonly`.
    #[inline(never)]
    pub(in crate::vm) fn unset_dyn_guard(&mut self, o: &Rc<RefCell<Object>>, ocid: ClassId, name: &[u8]) -> Result<(), PhpError> {
        let cur = self.frames[self.frames.len() - 1].class;
        let refused = |what: &str, vm: &Self| PhpError::Error(format!("Cannot unset {what} property {}::${}", String::from_utf8_lossy(&vm.classes[ocid].name), String::from_utf8_lossy(name)));
        if o.borrow().info.is_enum_case { return Err(refused("readonly", self)); }
        if self.prop_hooked_any(ocid, name) { return Err(refused("hooked", self)); }
        check_prop_access(&self.classes, cur, ocid, name)?;
        if let Some(e) = asym_write_error(&self.classes, cur, ocid, name, "unset") { return Err(e); }
        let Some(decl) = prop_readonly_decl(&self.classes, ocid, name) else { return Ok(()) };
        let key = self.prop_storage_key(ocid, name, cur);
        if o.borrow().readonly_clone_writable(&key) { o.borrow_mut().clear_readonly_init(&key); return Ok(()); }
        let inited = o.borrow().is_readonly_init(&key);
        let set_vis = prop_info(&self.classes, ocid, name).and_then(|pi| pi.set_visibility);
        match readonly_write_error(&self.classes, cur, decl, name, inited, set_vis) {
            Some(PhpError::Error(m)) => Err(PhpError::Error(m.replacen("Cannot modify", "Cannot unset", 1))),
            Some(e) => Err(e),
            None => Ok(()),
        }
    }

    /// The `get` hook of a property a write path goes through: the reference of an `&get`, or the object a by-value one
    /// returns; any other value cannot be written through.
    pub(in crate::vm) fn hook_fetch_w(&mut self, func: &'m Func, target: Zval, oid: u32, cid: ClassId, name: &[u8]) -> Result<Zval, PhpError> {
        let baseline = self.frames.len();
        self.push_hook(func, target, oid, name, None);
        if func.by_ref { self.frames.last_mut().expect("hook frame just pushed").flags.set(FrameFlags::RET_DEREF, false); }
        let v = self.drive_to_return(baseline)?;
        if !func.by_ref && !matches!(v, Zval::Object(_)) {
            return Err(PhpError::Error(format!("Indirect modification of {}::${} is not allowed", String::from_utf8_lossy(&self.classes[cid].name), String::from_utf8_lossy(name))));
        }
        Ok(v)
    }

    pub(in crate::vm) fn prop_hooked_any(&self, cid: ClassId, name: &[u8]) -> bool {
        self.prop_hook(cid, name, false).or_else(|| self.prop_hook(cid, name, true)).is_some()
    }

    /// The rest of a write path from a hooked property on: what the hook returns, or the raw slot (then taken out of the
    /// object while the walk is on). Returns the dispatch the walk parked, if any.
    pub(in crate::vm) fn hook_descend(&mut self, key: &[u8], d: AaMagicDescend, top: usize, rebind: bool, rw: bool) -> Result<Option<AaOp>, PhpError> {
        let AaMagicDescend { obj, name, rest, keys, value } = d;
        let Some(o) = deref_object(&obj) else { return Ok(None) };
        let (mut val, back) = match self.hook_step_w(&obj, &name)? {
            Some(v) => (v, false),
            None => (o.borrow_mut().props.get_mut(key).map_or(Zval::Null, |v| std::mem::replace(v, Zval::Null)), true),
        };
        let (mut dropped, mut aa) = (Vec::new(), None);
        let fs = FieldScope { classes: &self.classes, scope: self.frames[top].class };
        let r = field_write(&mut val, &rest, &mut keys.into_iter(), fs, value, &mut self.diags, &mut dropped, &mut aa, rebind, rw);
        if back { o.borrow_mut().props.set(key, val); }
        for d in &dropped { self.gc_note(d); }
        r.map(|()| aa)
    }

    /// A step of a write path parked by the walker on a property with a `get` hook. `Some(value)`: go on from it.
    /// `None`: the hook is not to run here (its own body, or no `get`): the raw slot is what the path goes through.
    pub(in crate::vm) fn hook_step_w(&mut self, obj: &Zval, name: &[u8]) -> Result<Option<Zval>, PhpError> {
        let Some(o) = deref_object(obj) else { return Ok(None) };
        let (oid, cid) = { let b = o.borrow(); (b.id, b.class_id as usize) };
        match self.prop_hook(cid, name, false) {
            Some(f) if !self.hook_guarded(oid, name) => self.hook_fetch_w(f, obj.clone(), oid, cid, name).map(Some),
            _ => Ok(None),
        }
    }

    /// (the value to store, what the expression is worth)
    pub(in crate::vm) fn rmw_apply(&mut self, old: Zval, arg: &RmwArg) -> Result<(Zval, Zval), PhpError> {
        match arg {
            RmwArg::Bin(op, rhs) => {
                let new = self.apply_binop_ovl(*op, &old, rhs)?;
                Ok((new.clone(), new))
            }
            RmwArg::IncDec { inc, pre } => {
                let mut new = old.clone();
                if *inc { ops::increment(&mut new, &mut self.diags)? } else { ops::decrement(&mut new, &mut self.diags)? };
                let out = if *pre { new.clone() } else { old };
                Ok((new, out))
            }
        }
    }

    /// `$h->coll['k'] .= x`: `offsetGet`, the operator, `offsetSet`; `++` steps what `offsetGet` hands out.
    fn rmw_aa_leaf(&mut self, obj: Zval, key: Zval, arg: RmwArg) -> Result<Zval, PhpError> {
        match arg {
            RmwArg::Bin(op, rhs) => {
                let old = self.aa_get_rmw(&obj, &key)?;
                let new = self.apply_binop_ovl(op, &old, rhs)?;
                self.call_method_sync(obj, b"offsetSet", vec![key, new.clone()])?;
                Ok(new)
            }
            RmwArg::IncDec { inc, pre } => {
                let (old, new) = self.aa_incdec(obj, key, inc)?;
                Ok(if pre { new } else { old })
            }
        }
    }
}
