//! A typed static property without a default is uninitialized until its first write (S-195, cure 108).
//!
//! Zend keeps such a slot IS_UNDEF (zend_fetch_static_property_address): a read, or a read-modify-write, throws;
//! taking a reference throws unless the type admits null, which then becomes the value; isset() and ?? see it as
//! not set; a write, or a write to an element, initializes it. The cell here holds null and the VM keeps the set
//! of the cells born uninitialized, which the first typed write empties: a read consults it only when it is not
//! empty and the value read is null.

use super::*;

impl<'m> Vm<'m> {
    /// The value of a static cell for a read (also the old value of a compound assignment or an increment).
    #[inline]
    pub(in crate::vm) fn sp_val(&mut self, cell: &Rc<RefCell<Zval>>, target: ClassTarget, name: &[u8], top: usize) -> Result<Zval, PhpError> {
        let v = cell.borrow().deref_clone();
        if !self.static_uninit.is_empty() && matches!(v, Zval::Null) {
            self.sp_uninit(target, name, top, false)?;
        }
        Ok(v)
    }

    /// The cell of a static taken by reference.
    #[inline]
    pub(in crate::vm) fn sp_ref(&mut self, cell: Rc<RefCell<Zval>>, target: ClassTarget, name: &[u8], top: usize) -> Result<Rc<RefCell<Zval>>, PhpError> {
        if !self.static_uninit.is_empty() {
            self.sp_uninit(target, name, top, true)?;
        }
        if php85::ANY_STATIC_TYPED.load(std::sync::atomic::Ordering::Relaxed) {
            self.sp_ref_typed(&cell, target, name, top)?;
        }
        Ok(cell)
    }

    /// A reference to a typed static is held to its type from now on (Zend's typed-reference source): the cell
    /// joins the registry of the typed references, with no owning object.
    #[cold]
    #[inline(never)]
    fn sp_ref_typed(&mut self, cell: &Rc<RefCell<Zval>>, target: ClassTarget, name: &[u8], top: usize) -> Result<(), PhpError> {
        let start = self.target_class_id(target, top)?;
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name) else { return Ok(()) };
        let decl_cc = self.classes[decl];
        let Some(hint) = &decl_cc.static_props[idx].hint else { return Ok(()) };
        let ptr = Rc::as_ptr(cell);
        if !self.typed_refs.iter().any(|t| t.stat && std::ptr::eq(t.cell.as_ptr(), ptr) && *t.prop == *name && t.class_name == decl_cc.name) {
            self.typed_refs.push(TypedRefSource { cell: Rc::downgrade(cell), obj: std::rc::Weak::new(), class_name: decl_cc.name.clone(), prop: name.into(), stat: true, hint: hint.clone() });
        }
        Ok(())
    }

    #[cold]
    #[inline(never)]
    fn sp_uninit(&mut self, target: ClassTarget, name: &[u8], top: usize, by_ref: bool) -> Result<(), PhpError> {
        let start = self.target_class_id(target, top)?;
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name) else { return Ok(()) };
        let key = (decl, name.to_vec());
        if !self.static_uninit.contains(&key) {
            return Ok(());
        }
        let (cls, prop) = (String::from_utf8_lossy(&self.classes[decl].name).into_owned(), String::from_utf8_lossy(name).into_owned());
        if !by_ref {
            return Err(PhpError::Error(format!("Typed static property {cls}::${prop} must not be accessed before initialization")));
        }
        let decl_cc = self.classes[decl];
        let nullable = decl_cc.static_props[idx].hint.as_ref().is_none_or(|h| self.coerce_or_check_hint(Zval::Null, h, true).is_ok()); // (no hint: mixed)
        if !nullable {
            return Err(PhpError::Error(format!("Cannot access uninitialized non-nullable property {cls}::${prop} by reference")));
        }
        self.static_uninit.remove(&key); // null is now its value
        Ok(())
    }

    /// A typed write reached the static `name` declared by `decl`: it is initialized from now on.
    #[inline]
    pub(in crate::vm) fn sp_written(&mut self, decl: ClassId, name: &[u8]) {
        if !self.static_uninit.is_empty() {
            self.static_uninit.remove(&(decl, name.to_vec()));
        }
    }

    /// Whether the static `idx` declared by `decl` is still uninitialized: typed, without a default, and never written.
    pub(in crate::vm) fn sp_is_uninit(&self, decl: ClassId, idx: usize) -> bool {
        let sp = &self.classes[decl].static_props[idx];
        sp.uninit && {
            let key = (decl, sp.name.to_vec());
            !self.static_props.contains_key(&key) || self.static_uninit.contains(&key)
        }
    }

    /// The hidden __sp_undef(class, name[, by_ref]) that opens a read-modify-write of a static
    /// (compile/static_silent): whether it starts from an uninitialized property, which the write then
    /// initializes without reading it. By reference, a type that does not admit null throws, and one that does
    /// takes null as its value (the answer is then false: the ordinary read follows).
    pub(in crate::vm) fn ho_sp_undef(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(class), Some(name)) = (args.first(), args.get(1)) else { return Ok(Zval::Bool(false)) };
        let start = match self.resolve_dynamic_class(class) { Ok(c) => c, Err(e) => self.trait_class(class, e)? };
        let name = convert::to_zstr_cast(name, &mut self.diags);
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name.as_bytes()) else { return Ok(Zval::Bool(false)) };
        if !self.sp_is_uninit(decl, idx) {
            return Ok(Zval::Bool(false));
        }
        if args.len() < 3 {
            return Ok(Zval::Bool(true));
        }
        let key = (decl, name.as_bytes().to_vec());
        self.static_props.entry(key.clone()).or_insert_with(|| php_types::zcell(Zval::Null));
        self.static_uninit.insert(key);
        let top = self.frames.len() - 1;
        self.sp_uninit(ClassTarget::Class(decl), name.as_bytes(), top, true)?;
        Ok(Zval::Bool(false))
    }

    /// The hidden __sp_bind(class, name, slot) (`C::$p = &source`): the reference held by the local `slot` of the
    /// calling frame becomes the storage of the property. The value must fit the type of the property (it is
    /// converted in place, as Zend does), and the references to the old storage are no longer held to it.
    pub(in crate::vm) fn ho_sp_bind(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(class), Some(name), Some(Zval::Long(slot))) = (args.first(), args.get(1), args.get(2)) else { return Ok(Zval::Null) };
        let start = match self.resolve_dynamic_class(class) { Ok(c) => c, Err(e) => self.trait_class(class, e)? };
        let name = convert::to_zstr_cast(name, &mut self.diags);
        let Some((decl, _)) = find_static_prop(&self.classes, start, name.as_bytes()) else { return Ok(Zval::Null) };
        let top = self.frames.len() - 1;
        let Some(Zval::Ref(cell)) = self.frames[top].slots.get(*slot as usize).cloned() else { return Ok(Zval::Null) };
        let value = cell.borrow().clone();
        let value = self.static_typed_raw(ClassTarget::Class(decl), name.as_bytes(), top, value)?;
        *cell.borrow_mut() = value;
        let key = (decl, name.as_bytes().to_vec());
        self.static_uninit.remove(&key);
        if let Some(old) = self.static_props.insert(key, Rc::clone(&cell)) {
            let ptr = Rc::as_ptr(&old);
            self.typed_refs.retain(|t| !(t.stat && std::ptr::eq(t.cell.as_ptr(), ptr)));
        }
        if php85::ANY_STATIC_TYPED.load(std::sync::atomic::Ordering::Relaxed) {
            self.sp_ref_typed(&cell, ClassTarget::Class(decl), name.as_bytes(), top)?;
        }
        Ok(Zval::Null)
    }
}
