//! (lot 97) `$o->name` fetched for WRITING when `__get` serves it: a `&__get` hands out the reference the rest of the
//! path goes through (`$o->x[] = 1`, `sort($o->x)`, `$r = &$o->x`, `unset($o->x['k'])`); what a by-value one returns is a
//! temporary, and Zend says so. Every write path used to copy the result, so the write was lost.

use super::*;
use crate::vm::arrays::UnsetAa;

impl<'m> Vm<'m> {
    /// Past an ArrayAccess the leaf of `$o['k']->p = 5` widens the int for `A|float` as the plain write does, unless the
    /// slot is guarded or holds a reference (then the refusal of the int stays).
    pub(in crate::vm) fn leaf_unjudged(&self, obj: &Zval, name: &[u8]) -> bool {
        let Some(o) = deref_object(obj) else { return true };
        let cid = o.borrow().class_id as usize;
        let key = self.prop_storage_key(cid, name, self.frames.last().and_then(|f| f.class));
        let held = matches!(o.borrow().props.get(&key), Some(Zval::Ref(_)));
        held || self.prop_guarded_set(cid, name)
    }

    /// The arguments `__call` packs: values, except that `call_user_func_array` hands over the references of its array.
    pub(in crate::vm) fn magic_args(&mut self, args: Vec<Zval>) -> Vec<Zval> {
        if self.magic_refs == self.frames.len() { args } else { calls::decay_args(args) }
    }

    /// `__get($name)` for a write fetch, with its Notice. `None`: `__get` does not serve the access.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn magic_fetch_w(&mut self, top: usize, obj: &Zval, name: &[u8]) -> Result<Option<Zval>, PhpError> {
        let Some(o) = deref_object(&self.proxy_redirect(obj.clone())) else { return Ok(None) };
        let cur = self.frames[top].class;
        let Some((defc, midx, oid)) = self.magic_applies(&o, name, cur, MagicKind::Get, b"__get") else { return Ok(None) };
        let cid = o.borrow().class_id as usize;
        let (defc, midx, ap) = self.ap_write(cid, defc, midx); // (lot 99)
        let by_ref = self.classes[defc].methods[midx].func.by_ref;
        let recv = Zval::Object(Rc::clone(&o));
        let baseline = self.frames.len();
        self.push_magic_prop(defc, midx, oid, MagicKind::Get, recv, name, None, None, false)?;
        self.frames.last_mut().expect("__get frame just pushed").flags.set(FrameFlags::RET_DEREF, false);
        let got = if !ap && self.magic_get_typed(cid, name, cur) { self.magic_get_judged(baseline, cid, name)? } else { self.drive_to_return(baseline)? };
        let got = if by_ref { got } else { got.deref_clone() };
        if !ap && !matches!(got, Zval::Ref(_) | Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_)) {
            self.diags.push(Diag::Notice(format!(
                "Indirect modification of overloaded property {}::${} has no effect",
                String::from_utf8_lossy(&self.classes[cid].name),
                String::from_utf8_lossy(name)
            )));
            self.flush_now(top)?;
        }
        Ok(Some(got))
    }

    /// The first step of the path that `__get` serves: the object, the step, its position among the keys, the name.
    /// Quiet; a missing step, an ArrayAccess or a lazy object on the way ends the search.
    fn magic_stop(&self, root: &Zval, top: usize, steps: &[FieldStep], keys: &[Zval]) -> Option<(Zval, usize, usize, Vec<u8>)> {
        let last = steps.iter().rposition(|s| matches!(s, FieldStep::Prop(_) | FieldStep::PropDyn))?;
        let (cur, mut v, mut k) = (self.frames[top].class, root.deref_clone(), 0);
        for (i, s) in steps[..=last].iter().enumerate() {
            v = self.proxy_redirect(v);
            let used = usize::from(matches!(s, FieldStep::Index | FieldStep::PropDyn));
            match (s, &v) {
                (FieldStep::Prop(_) | FieldStep::PropDyn, Zval::Object(o)) => {
                    if self.is_lazy_value(&v) { return None; }
                    let (name, _) = Self::step_name(s, keys.get(k));
                    if self.magic_applies(o, &name, cur, MagicKind::Get, b"__get").is_some() { return Some((v, i, k, name)); }
                }
                (FieldStep::Index, Zval::Array(_)) => {}
                _ => return None,
            }
            if i == last { return None; }
            let fs = FieldScope { classes: &self.classes, scope: cur };
            v = field_get(&v, &steps[i..=i], &mut keys[k..k + used].to_vec().into_iter(), fs)?.deref_clone();
            k += used;
        }
        None
    }

    /// `&$a->b->magic['k']`: the cell of a path that crosses a `__get`. `None`: it crosses none.
    pub(in crate::vm) fn magic_path_cell(&mut self, top: usize, base: FieldBase, steps: &[FieldStep], keys: &[Zval]) -> Result<Option<Rc<RefCell<Zval>>>, PhpError> {
        let root = self.field_base_val(base, top);
        if self.magic_stop(&root, top, steps, keys).is_none() { return Ok(None); }
        self.rooted_ref(top, root, steps, keys.to_vec()).map(Some)
    }

    fn rooted_ref(&mut self, top: usize, mut root: Zval, steps: &[FieldStep], mut keys: Vec<Zval>) -> Result<Rc<RefCell<Zval>>, PhpError> {
        if steps.is_empty() {
            return Ok(match root { Zval::Ref(rc) => rc, v => php_types::zcell_prop(v) });
        }
        if let Some((obj, i, k, name)) = self.magic_stop(&root, top, steps, &keys) {
            let got = self.magic_fetch_w(top, &obj, &name)?.unwrap_or(Zval::Null);
            let used = usize::from(matches!(steps[i], FieldStep::PropDyn));
            return self.rooted_ref(top, got, &steps[i + 1..], keys.split_off(k + used));
        }
        let nn = null_offset::has_null(&keys);
        obj_dim::clear();
        scalar_ref::f2a_clear();
        let mut kit = keys.into_iter();
        let fs = FieldScope { classes: &self.classes, scope: self.frames[top].class };
        let cell = field_cell(&mut root, steps, &mut kit, fs)?;
        self.f2a_drain();
        if nn { self.null_offsets(); }
        self.aa_ref_resume(top, steps, kit, cell)
    }

    /// `$o->magic = &$x`: Zend fetches the property for writing (so `__get` runs), finds no slot to rebind and refuses.
    pub(in crate::vm) fn magic_bind_refused(&mut self, top: usize, base: FieldBase, steps: &[FieldStep], keys: &[Zval]) -> Result<(), PhpError> {
        if !matches!(steps.last(), Some(FieldStep::Prop(_) | FieldStep::PropDyn)) { return Ok(()); }
        let root = self.field_base_val(base, top);
        match self.magic_stop(&root, top, steps, keys) {
            Some((obj, i, _, name)) if i + 1 == steps.len() => {
                self.magic_fetch_w(top, &obj, &name)?;
                Err(PhpError::Error("Cannot assign by reference to overloaded object".to_string()))
            }
            _ => Ok(()),
        }
    }

    /// `unset($o->name['k'])` / `unset($o->name->p)` where `name` is no plain slot: a `get` hook, `__get`, an
    /// inaccessible property (an Error) or a missing one, which the write fetch creates as null.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn unset_through(&mut self, top: usize, obj: Zval, name: &[u8], rest: &[FieldStep], keys: Vec<Zval>) -> Result<Option<UnsetAa>, PhpError> {
        let Some(o) = deref_object(&obj) else { return Ok(None) };
        let (cid, cur) = (o.borrow().class_id as usize, self.frames[top].class);
        let key = self.prop_storage_key(cid, name, cur).into_owned();
        let mut back = false;
        let hooked = self.prop_hooked_any(cid, name);
        let mut val = if let Some(v) = if hooked { self.hook_step_w(&obj, name)? } else { None } {
            v
        } else if hooked {
            back = true;
            o.borrow_mut().props.get_mut(&key).map_or(Zval::Null, |v| std::mem::replace(v, Zval::Null))
        } else if let Some(v) = self.magic_fetch_w(top, &obj, name)? {
            v
        } else {
            check_prop_access(&self.classes, cur, cid, name)?;
            if o.borrow().props.contains(&key) || o.borrow().info.is_enum_case || self.is_lazy_value(&obj) { return Ok(None); }
            if !self.dyn_prop_ok(cid, name)? {
                self.diags.push(Diag::Deprecated(format!("Creation of dynamic property {}::${} is deprecated", String::from_utf8_lossy(&self.classes[cid].name), String::from_utf8_lossy(name))));
                self.flush_now(top)?;
            }
            o.borrow_mut().props.set(&key, Zval::Null);
            return Ok(None);
        };
        let mut aa = None;
        let fs = FieldScope { classes: &self.classes, scope: cur };
        let noted = null_offset::has_null(&keys);
        let r = field_unset(&mut val, rest, &mut keys.into_iter(), fs, &mut aa);
        if noted { self.null_offsets(); }
        if back { o.borrow_mut().props.set(&key, val); }
        r.map(|()| aa)
    }
}
