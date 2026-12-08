//! Typed property defaults computed by the prop-init thunk (constant
//! expressions such as `public string $p = FOO;`) are verified like Zend's
//! zend_update_class_constants: strictly, whatever the file's strict_types, and
//! before the class's default template is cached, so a failing default throws
//! again at every `new`.

use super::*;

impl<'m> Vm<'m> {
    pub(super) fn check_prop_init_types(&mut self, cid: ClassId, o: &Rc<RefCell<php_types::Object>>) -> Result<(), PhpError> {
        let entries: Vec<(Box<[u8]>, Zval)> = o
            .borrow()
            .props
            .iter()
            .filter(|(k, v)| !k.starts_with(b"\0") && !matches!(v, Zval::Undef))
            .map(|(k, v)| (Box::<[u8]>::from(&k[..]), v.clone()))
            .collect();
        for (name, val) in entries {
            let Some((decl, hint)) = prop_type_decl(&self.classes, cid, &name) else { continue };
            if let Err(given) = self.coerce_or_check_hint(val.clone(), &hint, true) {
                let given = match deref_object(&val) {
                    Some(ob) if given == "object" => String::from_utf8_lossy(&self.classes[ob.borrow().class_id as usize].name).into_owned(),
                    _ => given,
                };
                return Err(PhpError::TypeError(format!(
                    "Cannot assign {given} to property {}::${} of type {}",
                    String::from_utf8_lossy(&self.classes[decl].name),
                    String::from_utf8_lossy(&name),
                    hint.display_name(),
                )));
            }
        }
        Ok(())
    }

    /// `__get` serving an unset typed property (zend_std_read_property): its result
    /// must satisfy the property's type, under the reading caller's strict_types.
    pub(super) fn magic_get_typed_ret(&mut self, guard: &[(u32, MagicKind, Vec<u8>)], top: usize, ret: Zval) -> Result<Zval, PhpError> {
        let Some((_, _, name)) = guard.iter().find(|k| k.1 == MagicKind::Get) else { return Ok(ret) };
        let Some(Zval::Object(o)) = self.frames[top].this.as_ref() else { return Ok(ret) };
        let cid = o.borrow().class_id as ClassId;
        // An inaccessible declared property is served like a dynamic one: unchecked.
        let scope = self.frames.get(top.wrapping_sub(1)).and_then(|f| f.class);
        if !matches!(resolve_prop_access(&self.classes, cid, name, scope), PropAccess::Slot { .. }) { return Ok(ret) }
        let Some((decl, hint)) = prop_type_decl(&self.classes, cid, name) else { return Ok(ret) };
        let strict = self.frames.get(top.wrapping_sub(1)).map_or(false, |f| f.module.strict);
        match self.coerce_or_check_hint(ret.clone(), &hint, strict) {
            Ok(v) => Ok(v),
            Err(given) => Err(PhpError::TypeError(format!(
                "Value of type {given} returned from {}::__get() must be compatible with unset property {}::${} of type {}",
                String::from_utf8_lossy(&self.classes[cid].name),
                String::from_utf8_lossy(&self.classes[decl].name),
                String::from_utf8_lossy(name),
                hint.display_name(),
            ))),
        }
    }

    /// `&$base->a->b->prop` (a chain of plain property steps): register the cell
    /// as a typed-property reference of the object the last step lands on.
    pub(super) fn register_chain_typed_ref(&mut self, base: FieldBase, top: usize, steps: &[FieldStep], cell: &Rc<RefCell<Zval>>) {
        let Some((FieldStep::Prop(name), prefix)) = steps.split_last() else { return };
        let mut cur = match base {
            FieldBase::Local(s) => self.frames[top].slots.get(s as usize).map(|v| v.deref_clone()),
            FieldBase::Global(s) => self.frames[0].slots.get(s as usize).map(|v| v.deref_clone()),
            FieldBase::Superglobal(i) => self.superglobals.get(i as usize).map(|v| v.deref_clone()),
            FieldBase::This => self.frames[top].this.as_ref().map(|v| v.deref_clone()),
        };
        for st in prefix {
            let FieldStep::Prop(n) = st else { return };
            let Some(o) = cur.as_ref().and_then(deref_object) else { return };
            cur = o.borrow().props.get(n).map(|v| v.deref_clone());
        }
        let Some(o) = cur.map(|v| self.proxy_view(v)).as_ref().and_then(deref_object) else { return };
        let cid = o.borrow().class_id as usize;
        if let Some((decl, hint)) = prop_type_decl(&self.classes, cid, name) {
            self.register_typed_ref(cell, &o, decl, name, hint);
        }
    }
}

impl<'m> Vm<'m> {
    /// `$o->p =& $v` where `p` would be served by `__get` (absent, unset or
    /// inaccessible, and not guarded): zend_std_get_property_ptr_ptr yields no
    /// slot, so ZEND_ASSIGN_OBJ_REF throws "Cannot assign by reference to
    /// overloaded object" even when `__get` returns by reference.
    pub(super) fn bind_ref_overloaded(&mut self, base: FieldBase, top: usize, steps: &[FieldStep]) -> Result<(), PhpError> {
        let [FieldStep::Prop(name)] = steps else { return Ok(()) };
        let Some(o) = deref_object(&self.field_base_value(base, top)) else { return Ok(()) };
        let Some((_, _, oid)) = self.magic_applies(&o, name, self.frames[top].class, MagicKind::Get, b"__get") else { return Ok(()) };
        // The write fetch (BP_VAR_W) runs the guarded `__get` first; a result
        // that is neither a reference nor an object raises the notice.
        let gkey = (oid, MagicKind::Get, name.to_vec());
        let ins = self.magic_guard.insert(gkey.clone());
        let r = self.call_method_sync_raw(Zval::Object(o.clone()), b"__get", vec![Zval::Str(PhpStr::new(name.to_vec()))]);
        if ins {
            self.magic_guard.remove(&gkey);
        }
        if !matches!(r?, Zval::Ref(_) | Zval::Object(_)) {
            let cname = String::from_utf8_lossy(&self.classes[o.borrow().class_id as usize].name).into_owned();
            self.diags.push(Diag::Notice(format!("Indirect modification of overloaded property {cname}::${} has no effect", String::from_utf8_lossy(name))));
            let line = self.cur_line(top);
            self.flush_diags(line)?;
        }
        Err(PhpError::Error("Cannot assign by reference to overloaded object".to_string()))
    }
}

impl<'m> Vm<'m> {
    /// `$o->p++` on a property `__get` serves (zend_std_get_property_ptr_ptr
    /// yields no slot): the old value comes from the guarded `__get`; the
    /// caller writes the new one through the ordinary property set (`__set`).
    pub(super) fn magic_incdec_read(&mut self, obj: &Zval, name: &[u8], cur: Option<ClassId>) -> Result<Option<Zval>, PhpError> {
        let Zval::Object(o) = obj else { return Ok(None) };
        let cid = o.borrow().class_id as usize;
        if self.prop_hook(cid, name, false).is_some() || self.prop_hook(cid, name, true).is_some() {
            return Ok(None);
        }
        let Some((_, _, oid)) = self.magic_applies(o, name, cur, MagicKind::Get, b"__get") else { return Ok(None) };
        let gkey = (oid, MagicKind::Get, name.to_vec());
        let ins = self.magic_guard.insert(gkey.clone());
        let r = self.call_method_sync_raw(obj.clone(), b"__get", vec![Zval::Str(PhpStr::new(name.to_vec()))]);
        if ins {
            self.magic_guard.remove(&gkey);
        }
        Ok(Some(r?.deref_clone()))
    }
}

impl<'m> Vm<'m> {
    /// The (dereferenced) value of a field-op base; `Null` when absent.
    pub(super) fn field_base_value(&self, base: FieldBase, top: usize) -> Zval {
        let v = match base {
            FieldBase::Local(s) => self.frames[top].slots.get(s as usize),
            FieldBase::Global(s) => self.frames[0].slots.get(s as usize),
            FieldBase::Superglobal(i) => self.superglobals.get(i as usize),
            FieldBase::This => self.frames[top].this.as_ref(),
        };
        v.map_or(Zval::Null, |v| v.deref_clone())
    }
}

impl<'m> Vm<'m> {
    /// The `__isset` half of a BP_VAR_IS magic read (`$o->$n ?? d`): true when
    /// no `__isset` applies (then `__get` alone serves) or it answers truthy.
    pub(super) fn magic_isset_gate(&mut self, o: &Rc<RefCell<php_types::Object>>, name: &[u8], cur: Option<ClassId>) -> Result<bool, PhpError> {
        let Some((_, _, oid)) = self.magic_applies(o, name, cur, MagicKind::Isset, b"__isset") else { return Ok(true) };
        let gkey = (oid, MagicKind::Isset, name.to_vec());
        let ins = self.magic_guard.insert(gkey.clone());
        let r = self.call_method_sync_raw(Zval::Object(o.clone()), b"__isset", vec![Zval::Str(PhpStr::new(name.to_vec()))]);
        if ins {
            self.magic_guard.remove(&gkey);
        }
        let v = r?.deref_clone();
        Ok(convert::to_bool(&v, &mut self.diags))
    }
}

/// zend_bad_property_name: a property name starting with NUL (a mangled
/// private/protected key) is never addressable from PHP code.
pub(super) fn bad_prop_name(name: &[u8]) -> Result<(), PhpError> {
    if name.first() == Some(&0) {
        return Err(PhpError::Error("Cannot access property starting with \"\\0\"".to_string()));
    }
    Ok(())
}

impl<'m> Vm<'m> {
    /// [`bad_prop_name`] for a field path whose first step is `->$name` on an
    /// object — unless the `kind` magic method serves the name (Zend looks the
    /// name up silently then; inside the magic method the guard makes it loud).
    pub(super) fn bad_dyn_prop_name(&self, base: FieldBase, top: usize, steps: &[FieldStep], keys: &[Zval], kind: MagicKind) -> Result<(), PhpError> {
        if let (Some(FieldStep::PropDyn), Some(Zval::Str(s))) = (steps.first(), keys.first().map(|k| k.deref_clone())) {
            if let Some(o) = deref_object(&self.field_base_value(base, top)) {
                return self.bad_obj_prop_name(&o, s.as_bytes(), kind);
            }
        }
        Ok(())
    }

    pub(super) fn bad_obj_prop_name(&self, o: &Rc<RefCell<php_types::Object>>, name: &[u8], kind: MagicKind) -> Result<(), PhpError> {
        if name.first() != Some(&0) {
            return Ok(());
        }
        let m: &[u8] = match kind { MagicKind::Set => b"__set", MagicKind::Unset => b"__unset", MagicKind::Isset => b"__isset", _ => b"__get" };
        if self.magic_applies(o, name, self.frames.last().and_then(|f| f.class), kind, m).is_some() {
            return Ok(());
        }
        bad_prop_name(name)
    }
}

impl<'m> Vm<'m> {
    /// A `.=` operand: an object with `__toString` becomes its string (a
    /// missing one is left to the concat funnel's error/warning).
    pub(super) fn concat_operand(&mut self, v: &Zval) -> Result<Zval, PhpError> {
        if let Some(o) = deref_object(v) {
            let cid = o.borrow().class_id as usize;
            if resolve_method_runtime(&self.classes, cid, b"__toString").is_some() {
                return self.call_method_sync(Zval::Object(o), b"__toString", Vec::new());
            }
            // zval_try_get_string: a non-stringable object throws.
            let name = String::from_utf8_lossy(o.borrow().class_name.as_bytes()).into_owned();
            return Err(PhpError::Error(format!("Object of class {name} could not be converted to string")));
        }
        match v.deref_clone() {
            Zval::Closure(_) => Err(PhpError::Error("Object of class Closure could not be converted to string".into())),
            Zval::Generator(_) => Err(PhpError::Error("Object of class Generator could not be converted to string".into())),
            _ => Ok(v.clone()),
        }
    }
}

/// Tag peek (no clone): an object-like value a concat must stringify itself.
pub(super) fn objlike(v: &Zval) -> bool {
    match v {
        Zval::Ref(c) => matches!(&*c.borrow(), Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_)),
        v => matches!(v, Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_)),
    }
}

impl<'m> Vm<'m> {
    /// [`Self::coerce_or_check_hint_raw`] naming a rejected bool by its value
    /// ("true"/"false"), as zend_zval_value_name does in type errors (PHP 8.3+).
    pub(super) fn coerce_or_check_hint(&mut self, value: Zval, hint: &TypeHint, strict: bool) -> Result<Zval, String> {
        let b = match &value { Zval::Bool(b) => Some(*b), Zval::Ref(c) => match &*c.borrow() { Zval::Bool(b) => Some(*b), _ => None }, _ => None };
        self.coerce_or_check_hint_raw(value, hint, strict).map_err(|g| match b {
            Some(b) if g == "bool" => if b { "true".to_string() } else { "false".to_string() },
            _ => g,
        })
    }
}
