//! (lot 99) ArrayObject::ARRAY_AS_PROPS: a property the object does not have is an offset of its storage
//! (spl_array_read_property & co.). The accesses come through the road of the magic accessors: for a class built on
//! ArrayObject / ArrayIterator the memo of [`Vm::magic_method`] answers with a mark and the slot of `__flags`, and only
//! then is the flag of the instance looked at. With it set `offsetGet`, `offsetSet`, `offsetExists` and `offsetUnset`
//! stand in for `__get`, `__set`, `__isset` and `__unset`.

use super::*;

/// Marks in the method index of a memo entry: a class of the two; one that has the magic accessor of its own too.
pub(in crate::vm) const AP: usize = 1 << 31;
const AP_OWN: usize = 1 << 30;

/// A private field of the prelude class the object is built on.
fn field(ob: &Object, ao: &[u8], ai: &[u8]) -> Option<Zval> {
    ob.props.get(ao).or_else(|| ob.props.get(ai)).map(|v| v.deref_clone())
}

/// `(array)` of an ArrayObject / ArrayIterator: under STD_PROP_LIST its own properties, else the table it wraps — down a
/// chain of them, whose inner flags do not count.
pub(in crate::vm) fn ap_cast(o: &Rc<RefCell<Object>>, d: &mut Diags) -> Zval {
    if matches!(field(&o.borrow(), b"\0ArrayObject\0__flags", b"\0ArrayIterator\0__flags"), Some(Zval::Long(f)) if f & 1 != 0) {
        return Zval::Array(Rc::new(spl_members::members_of(&o.borrow())));
    }
    ap_table(o, d)
}

/// The table behind `o`, whatever its flags.
pub(in crate::vm) fn ap_table(o: &Rc<RefCell<Object>>, d: &mut Diags) -> Zval {
    let (inner, storage) = {
        let b = o.borrow();
        (field(&b, b"\0ArrayObject\0__o", b"\0ArrayIterator\0__o"), field(&b, b"\0ArrayObject\0__storage", b"\0ArrayIterator\0__storage"))
    };
    match (storage, inner) {
        (Some(_), Some(Zval::Object(i))) => ap_table(&i, d),
        (Some(_), Some(Zval::Bool(true))) => Zval::Array(Rc::new(spl_members::members_of(&o.borrow()))), // built on itself
        (Some(s), _) => s,
        (None, _) => apply_cast(CastKind::Array, &Zval::Object(Rc::clone(o)), d),
    }
}

/// The entries a `foreach` walks, in the order of a property table an ArrayObject sorted.
#[cold]
#[inline(never)]
pub(in crate::vm) fn sort_entries(props: &Props, out: &mut [(Box<[u8]>, PropIterEntry)]) {
    let at: Vec<&[u8]> = (0..props.raw_len()).filter_map(|i| props.raw_at(i)).map(|(k, _)| k).collect();
    out.sort_by_key(|(name, e)| {
        let key = match e { PropIterEntry::Slot { key } => key, _ => name };
        at.iter().position(|k| *k == &key[..]).unwrap_or(usize::MAX)
    });
}

/// The same for what `get_object_vars` gives.
#[cold]
#[inline(never)]
pub(in crate::vm) fn sort_vars(props: &Props, vars: PhpArray) -> PhpArray {
    let at: Vec<Key> = (0..props.raw_len()).filter_map(|i| props.raw_at(i)).map(|(k, _)| Key::from_bytes(php_types::prop_display_name(k))).collect();
    let mut all: Vec<(Key, Zval)> = vars.iter().map(|(k, v)| (k.clone(), v.clone())).collect();
    all.sort_by_key(|(k, _)| at.iter().position(|a| a == k).unwrap_or(usize::MAX));
    let mut out = PhpArray::new();
    for (k, v) in all { out.insert(k, v); }
    out
}

impl<'m> Vm<'m> {
    /// The marked memo entry of class `cid`, `None` when it is not built on ArrayObject / ArrayIterator.
    pub(in crate::vm) fn ap_entry(&self, cid: ClassId, own: bool) -> Option<(ClassId, usize)> {
        for (class, flags) in [(&b"arrayobject"[..], &b"\0ArrayObject\0__flags"[..]), (b"arrayiterator", b"\0ArrayIterator\0__flags")] {
            if let Some(&c) = self.class_index.get(class) {
                if self.instance_of(cid, c) {
                    let slot = self.classes[cid].props_layout.slot_of_key(flags)? as usize;
                    return Some((c, slot | AP | if own { AP_OWN } else { 0 }));
                }
            }
        }
        None
    }

    /// What serves `kind` on `o`, whose memo entry is `mark`: the offset method (true) with the flag set, else the
    /// accessor of the class (false).
    #[inline(never)]
    pub(in crate::vm) fn ap_pick(&self, o: &Rc<RefCell<Object>>, mark: usize, kind: MagicKind, magic: &[u8]) -> Option<(ClassId, usize, bool)> {
        let (cid, on) = {
            let b = o.borrow();
            let on = matches!(b.props.get_slot((mark & !(AP | AP_OWN)) as u32), Some(Zval::Long(f)) if f & 2 != 0);
            (b.class_id as usize, on)
        };
        if !on && mark & AP_OWN == 0 {
            return None;
        }
        let name = if on { self.ap_method(cid, kind) } else { magic };
        resolve_method_runtime(&self.classes, cid, name).map(|(d, m)| (d, m, on))
    }

    /// Whether class `cid` still has the `offset*` method of the prelude.
    fn ap_native(&self, cid: ClassId, method: &[u8]) -> bool {
        resolve_method_runtime(&self.classes, cid, method).is_some_and(|(d, m)| self.classes[d].methods[m].func.file.as_ref() == b"prelude")
    }

    fn ap_method(&self, cid: ClassId, kind: MagicKind) -> &'static [u8] {
        match kind {
            MagicKind::Set => b"offsetSet",
            MagicKind::Unset => b"offsetUnset",
            MagicKind::Isset if self.ap_native(cid, b"offsetExists") => b"__apIsset",
            MagicKind::Isset => b"offsetExists",
            _ => b"offsetGet",
        }
    }

    /// The method a call by name runs for the access: `magic`, or the offset method under the flag.
    pub(in crate::vm) fn ap_name(&self, v: &Zval, kind: MagicKind, magic: &'static [u8]) -> &'static [u8] {
        let Some(o) = deref_object(v) else { return magic };
        let cid = o.borrow().class_id as usize;
        match self.magic_lookup(cid, magic) {
            Some((_, m)) if m & AP != 0 && self.ap_pick(&o, m, kind, magic).is_some_and(|p| p.2) => self.ap_method(cid, kind),
            _ => magic,
        }
    }

    /// [`Self::push_magic_prop`] for an offset method: an ordinary call, and no recursion guard.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn push_ap(&mut self, method: &[u8], recv: Zval, name: &[u8], extra: Option<Zval>, ret_cell: Option<Rc<RefCell<Zval>>>, ret_bool: bool) -> Result<(), PhpError> {
        let mut args = vec![Zval::Str(PhpStr::new(name.to_vec()))];
        args.extend(extra);
        self.enter_object_method(recv, method, args, ret_cell.map_or(RetMode::Stack, RetMode::Capture))?;
        self.frames.last_mut().expect("offset frame just pushed").flags.set(FrameFlags::RET_BOOL, ret_bool);
        Ok(())
    }

    /// A fetch for writing under the flag: the storage slot itself (`__apRef`) unless the class has its own `offsetGet`.
    /// The bool: the access is one of these.
    pub(in crate::vm) fn ap_write(&self, cid: ClassId, defc: ClassId, midx: usize) -> (ClassId, usize, bool) {
        let f = &self.classes[defc].methods[midx].func;
        if f.name.first() == Some(&b'_') {
            return (defc, midx, false);
        }
        let slot = if f.file.as_ref() == b"prelude" { resolve_method_runtime(&self.classes, cid, b"__apRef") } else { None };
        let (d, m) = slot.unwrap_or((defc, midx));
        (d, m, true)
    }

    /// property_exists() on a name the object does not have: under the flag, a key of the storage.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn ap_has(&mut self, v: &Zval, name: &[u8]) -> Result<bool, PhpError> {
        if self.ap_name(v, MagicKind::Get, b"__get") != b"offsetGet" {
            return Ok(false);
        }
        let cid = object_class_id(v).expect("an object under the flag");
        let key = || vec![Zval::Str(PhpStr::new(name.to_vec()))];
        if !self.ap_native(cid, b"offsetExists") {
            let there = self.call_method_sync(v.clone(), b"offsetExists", key())?;
            if !convert::is_true_silent(&there.deref_clone()) {
                return Ok(false);
            }
            if !self.ap_native(cid, b"offsetGet") {
                return Ok(!matches!(self.call_method_sync(v.clone(), b"offsetGet", key())?.deref_clone(), Zval::Null | Zval::Undef));
            }
        }
        Ok(convert::is_true_silent(&self.call_method_sync(v.clone(), b"__apHas", key())?.deref_clone()))
    }
}
