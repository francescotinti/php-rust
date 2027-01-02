//! The hidden `__spl_members` (S-195, cure 123): the properties of an ArrayObject / ArrayIterator apart from the
//! array it wraps, as `ArrayObject::__serialize` hands them over.

use super::*;

/// A private field of a prelude SPL class (`\0Class\0__name`): the state Zend keeps outside the property table.
pub(in crate::vm) fn spl_private(key: &[u8]) -> bool {
    const OWNERS: [&[u8]; 13] = [
        b"ArrayObject", b"ArrayIterator", b"SplFixedArray", b"SplDoublyLinkedList", b"SplObjectStorage", b"SplHeap", b"SplPriorityQueue",
        b"SplFileInfo", b"SplFileObject", b"DirectoryIterator", b"FilesystemIterator", b"RecursiveDirectoryIterator", b"GlobIterator",
    ];
    // __path / __fh: the protected state the file classes share down their hierarchy.
    key == b"__path" || key == b"__fh" || key.strip_prefix(b"\0").is_some_and(|k| OWNERS.iter().any(|o| k.strip_prefix(*o).is_some_and(|r| r.starts_with(b"\0__"))))
}

/// The own properties of an object of these classes, keyed as Zend keys them.
pub(in crate::vm) fn members_of(ob: &Object) -> PhpArray {
    let mut arr = PhpArray::new();
    for (key, val) in ob.props.iter() {
        if matches!(val, Zval::Undef) || spl_private(key) {
            continue;
        }
        let (disp, vis) = php_types::unmangle_prop_key(key, &ob.info);
        if matches!(vis, php_types::PropVis::Protected) {
            let mut k = b"\0*\0".to_vec();
            k.extend_from_slice(disp);
            arr.insert(Key::from_bytes(&k), val.deref_clone());
        } else {
            arr.insert(Key::from_bytes(key), val.deref_clone());
        }
    }
    arr
}

impl<'m> Vm<'m> {
    /// `__spl_members($object)`: the object's own properties keyed as Zend keys them (a private as
    /// `\0Class\0name`, a protected as `\0*\0name`), without the private storage of the prelude classes.
    /// `__spl_members($object, $members)` loads them back, each under the key the object stores it by, and returns
    /// the ones the object does not have: the caller assigns those, so that a new property is created as PHP does.
    pub(in crate::vm) fn ho_spl_members(&mut self, args: &[Zval]) -> Zval {
        let mut arr = PhpArray::new();
        if let (Some(Zval::Object(o)), Some(Zval::Array(members))) = (args.first().map(|v| v.deref_clone()), args.get(1).map(|v| v.deref_clone())) {
            let mut ob = o.borrow_mut();
            for (key, val) in members.iter() {
                let name = match &key {
                    Key::Int(i) => i.to_string().into_bytes(),
                    Key::Str(s) => s.as_bytes().to_vec(),
                };
                let stored = name.strip_prefix(b"\0*\0").unwrap_or(&name);
                if name.starts_with(b"\0") || ob.props.contains(stored) {
                    ob.props.set(stored, val.clone());
                } else {
                    arr.insert(key.clone(), val.clone());
                }
            }
        } else if let Some(Zval::Object(o)) = args.first().map(|v| v.deref_clone()) {
            arr = members_of(&o.borrow());
        }
        Zval::Array(Rc::new(arr))
    }

    /// (S-195 lot 75) `__spl_ht($object, $key[, $value])`: write (three arguments) or drop (two) an entry of the
    /// object's property table past the property handlers, as an ArrayObject built on that object does.
    /// (lot 99) `__spl_ht($object, $keys)`, a list: put the table in the order of these keys.
    pub(in crate::vm) fn ho_spl_ht(&mut self, args: &[Zval]) -> Zval {
        if let (Some(Zval::Object(o)), Some(Zval::Array(keys))) = (args.first().map(|v| v.deref_clone()), args.get(1).map(|v| v.deref_clone())) {
            let stored = |v: &Zval| match v.deref_clone() {
                Zval::Long(i) => i.to_string().into_bytes(),
                Zval::Str(s) => s.as_bytes().strip_prefix(b"\0*\0").unwrap_or(s.as_bytes()).to_vec(),
                _ => Vec::new(),
            };
            let keys: Vec<Vec<u8>> = keys.iter().map(|(_, v)| stored(v)).collect();
            o.borrow_mut().props.reorder(&keys);
            return Zval::Null;
        }
        if let (Some(Zval::Object(o)), Some(Zval::Str(k))) = (args.first().map(|v| v.deref_clone()), args.get(1).map(|v| v.deref_clone())) {
            let key = k.as_bytes();
            let stored = key.strip_prefix(b"\0*\0").unwrap_or(key);
            let mut ob = o.borrow_mut();
            // The value that leaves the table goes back to the caller: it is released there, where a destructor can run.
            return match args.get(2) {
                Some(v) => ob.props.replace(stored, v.deref_clone()).unwrap_or(Zval::Null),
                None => ob.props.remove(stored).unwrap_or(Zval::Null),
            };
        }
        Zval::Null
    }

    /// `__unser_at($string, $offset)`: `[value, offset after it]` for the value serialized at `$offset`, or null. The
    /// payload of the legacy `Serializable` records of SplDoublyLinkedList / SplObjectStorage is a run of values.
    pub(in crate::vm) fn ho_unser_at(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(Zval::Str(s)), Some(Zval::Long(off))) = (args.first().map(|v| v.deref_clone()), args.get(1).map(|v| v.deref_clone())) else {
            return Ok(Zval::Null);
        };
        let Some(rest) = usize::try_from(off).ok().and_then(|o| s.as_bytes().get(o..)) else { return Ok(Zval::Null) };
        self.unser_fail = None;
        let parsed = crate::unserialize::parse_prefix(rest);
        let late = self.unser_escaped_noted();
        self.diags.extend(late);
        let Some((ser, used)) = parsed else { return Ok(Zval::Null) };
        // (lot 94) Inside a `C:` record the values are numbered after the ones already read outside it.
        let v = match self.unser_outer.take() {
            Some(mut ctx) => {
                crate::unserialize::collect_alias_targets(&ser, &mut ctx.targets);
                let v = self.vm_ser_to_zval_slot(ser, &mut ctx);
                self.unser_outer = Some(ctx);
                v?
            }
            None => self.vm_ser_to_zval(ser)?,
        };
        if self.unser_fail.take().is_some() {
            return Ok(Zval::Null);
        }
        let mut arr = PhpArray::new();
        arr.insert(Key::Int(0), v);
        arr.insert(Key::Int(1), Zval::Long(off + used as i64));
        Ok(Zval::Array(Rc::new(arr)))
    }

    /// (lot 94) One deprecation per `S:` string the last parse read. Those that follow a `C:` record are handed back, to be
    /// raised once the value is built: that record runs user code, and may throw, before Zend reads them.
    pub(in crate::vm) fn unser_escaped_noted(&mut self) -> Vec<Diag> {
        let (before, after) = crate::unserialize::take_escaped();
        let said = || Diag::Deprecated("unserialize(): Unserializing the 'S' format is deprecated".to_string());
        self.diags.extend((0..before).map(|_| said()));
        (0..after).map(|_| said()).collect()
    }

    /// (lot 94) `isset($o->magic['a']['b'])`, `empty(…)`: the keys applied to what `__get` returned; an ArrayAccess on the way
    /// answers by its protocol. `None` = there is a property step among them.
    pub(in crate::vm) fn is_index_run(&mut self, v: &Zval, steps: &[FieldStep], keys: &[Zval], empty: bool) -> Result<Option<bool>, PhpError> {
        if !steps.iter().all(|s| matches!(s, FieldStep::Index)) { return Ok(None); }
        let mode = if empty { IsMode::Truthy } else { IsMode::Exists };
        let out = silent_walk(v, keys, 0, mode);
        let leaf = self.is_walk_resume(out, keys, mode);
        self.illegal_noted(keys)?;
        let set = match self.null_noted(keys, leaf)? {
            DimIsLeaf::Missing => false,
            DimIsLeaf::Verdict(b) => b,
            DimIsLeaf::Aa(recv, key) => {
                let there = self.call_method_sync(recv.clone(), b"offsetExists", vec![key.clone()])?;
                convert::is_true_silent(&there.deref_clone())
                    && (!empty || convert::is_true_silent(&self.call_method_sync(recv, b"offsetGet", vec![key])?.deref_clone()))
            }
        };
        Ok(Some(set != empty))
    }

    /// `__dim_isset()` (lot 94): is ArrayObject / ArrayIterator::offsetExists() running for `isset($o[$k])`? Zend's handler
    /// wants a value that is not null, while the method called by name answers for the key alone.
    pub(in crate::vm) fn ho_dim_isset(&mut self) -> Zval {
        Zval::Bool(std::mem::take(&mut self.dim_isset))
    }

    /// (lot 94) A closure made from a method (`$o->m(...)`): its attributes decorate a method.
    pub(in crate::vm) fn closure_of_method(cl: &php_types::Closure) -> bool {
        cl.named.as_ref().is_some_and(|n| n.as_bytes().windows(2).any(|w| w == b"::"))
    }

    /// (lot 94) ReflectionProperty::getValue() on a slot that holds nothing: `__get` for one that was unset, the engine's
    /// Error for a typed one never written; `None` = the ordinary undefined-property read.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn reflect_get_absent(&mut self, o: &Rc<RefCell<Object>>, prop: &[u8], cid: Option<ClassId>) -> Result<Option<Zval>, PhpError> {
        if let Some(at) = self.magic_applies(o, prop, cid, MagicKind::Get, b"__get") {
            let (obj, ocid) = (Zval::Object(Rc::clone(o)), o.borrow().class_id as usize);
            if self.magic_get_typed(ocid, prop, cid) {
                return self.magic_get_checked(at, obj, ocid, prop).map(Some);
            }
            let base = self.frames.len();
            self.push_magic_prop(at.0, at.1, at.2, MagicKind::Get, obj, prop, None, None, false)?;
            return Ok(Some(self.drive_to_return(base)?.deref_clone()));
        }
        if cid.is_some_and(|c| self.virtual_hooked_for(cid, c, prop, false)) {
            return Err(PhpError::Error(format!("Property {}::${} is write-only", String::from_utf8_lossy(o.borrow().class_name.as_bytes()), String::from_utf8_lossy(prop))));
        }
        match cid.and_then(|c| prop_info(&self.classes, c, prop)).filter(|pi| pi.type_hint.is_some()) {
            Some(pi) => Err(PhpError::Error(format!(
                "Typed property {}::${} must not be accessed before initialization",
                String::from_utf8_lossy(&self.classes[pi.declaring_class].name),
                String::from_utf8_lossy(prop)
            ))),
            None => Ok(None),
        }
    }

    /// (S-195 lot 74) The class `class_implements` / `class_parents` / `class_uses` are asked about: an object, or a
    /// name that is autoloaded unless `$autoload` is false. An unknown name warns and gives `None` (the caller
    /// returns false); anything but an object or a string is the TypeError of the parameter.
    pub(in crate::vm) fn class_arg_judged(&mut self, args: &[Zval], fname: &str) -> Result<Option<ClassId>, PhpError> {
        let autoload = match args.get(1) {
            Some(v) => convert::to_bool(&v.deref_clone(), &mut self.diags),
            None => true,
        };
        match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Object(o)) => Ok(Some(o.borrow().class_id as usize)),
            Some(Zval::Str(s)) => {
                let raw = s.as_bytes();
                let name = raw.strip_prefix(b"\\").unwrap_or(raw);
                let found = if autoload {
                    self.resolve_class_autoload(name).ok().flatten()
                } else {
                    self.class_index.get(name.to_ascii_lowercase().as_slice()).copied()
                };
                if found.is_none() {
                    let tail = if autoload { " and could not be loaded" } else { "" };
                    self.diags.push(Diag::Warning(format!("{fname}(): Class {} does not exist{tail}", String::from_utf8_lossy(name))));
                }
                Ok(found)
            }
            Some(other) => Err(PhpError::TypeError(format!(
                "{fname}(): Argument #1 ($object_or_class) must be of type object|string, {} given",
                other.value_name_for_error()
            ))),
            None => Ok(None),
        }
    }

    /// (S-195 lot 74) `iterator_count` / `iterator_to_array`: the first argument is `Traversable|array`.
    pub(in crate::vm) fn iterable_arg(&self, args: &[Zval], fname: &str) -> Result<(), PhpError> {
        match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Array(_) | Zval::Object(_) | Zval::Generator(_)) | None => Ok(()),
            Some(v) => Err(PhpError::TypeError(format!(
                "{fname}(): Argument #1 ($iterator) must be of type Traversable|array, {} given",
                v.value_name_for_error()
            ))),
        }
    }
}
