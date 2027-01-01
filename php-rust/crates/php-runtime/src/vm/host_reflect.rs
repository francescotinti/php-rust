//! Reflection host builtins (ho_reflect_*). Split from vm/host.rs.

use super::*;

impl<'m> super::Vm<'m> {
    /// `__reflect_class_constants($class, $filter = null)`: every class constant
    /// visible on `$class` as a `name => value` array — backs
    /// `ReflectionClass::getConstants`. `$filter` is a visibility bitmask
    /// (IS_PUBLIC=1 / IS_PROTECTED=2 / IS_PRIVATE=4); `null` returns all. Values
    /// come from running each declaring class's value thunk. (Enum cases are not
    /// yet modelled.)
    pub(super) fn ho_reflect_class_constants(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let cls = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let mut arr = php_types::PhpArray::new();
        let Some(&start) = self.class_index.get(&key) else {
            return Ok(Zval::Array(Rc::new(arr)));
        };
        let filter: Option<i64> = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Long(n)) => Some(n),
            _ => None,
        };
        for (name, decl, idx) in self.collect_class_consts(start) {
            if let Some(bits) = filter {
                let vbit = match self.classes[decl].consts[idx].visibility {
                    crate::hir::Visibility::Public => 1,
                    crate::hir::Visibility::Protected => 2,
                    crate::hir::Visibility::Private => 4,
                };
                if bits & vbit == 0 {
                    continue;
                }
            }
            let thunk: &'m Func = &self.classes[decl].consts[idx].func;
            let v = self.run_value_thunk(thunk, Some(decl))?;
            arr.insert(Key::Str(PhpStr::new(name)), v);
        }
        // Enum cases are reported as (public) constants, value = the case singleton.
        if filter.map_or(true, |bits| bits & 1 != 0) {
            let n = self.classes[start].enum_cases.len();
            for i in 0..n {
                let name = self.classes[start].enum_cases[i].name.to_vec();
                let inst = Zval::Object(self.enum_case(start, i as u32));
                arr.insert(Key::Str(PhpStr::new(name)), inst);
            }
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_class_const_names($class)`: the names of every class constant
    /// visible on `$class`, most-derived first — backs
    /// `ReflectionClass::getReflectionConstants` (which wraps each in a
    /// `ReflectionClassConstant`).
    pub(super) fn ho_reflect_class_const_names(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let cls = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let mut arr = php_types::PhpArray::new();
        if let Some(&start) = self.class_index.get(&key) {
            for (name, _, _) in self.collect_class_consts(start) {
                let _ = arr.append(Zval::Str(PhpStr::new(name)));
            }
            // Enum cases are reported as constants too, after the real ones.
            for c in &self.classes[start].enum_cases {
                let _ = arr.append(Zval::Str(PhpStr::new(c.name.to_vec())));
            }
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_class_const_info($class, $name)`: descriptor array for one class
    /// constant (`value`, `declaringClass`, `visibility`, `final`, `enumCase`), or
    /// `false` if undeclared — backs the `ReflectionClassConstant` accessors. The
    /// value is produced by the declaring class's thunk.
    pub(super) fn ho_reflect_class_const_info(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let cls = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let name = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return Ok(Zval::Bool(false)) };
        let Some((decl, idx)) = find_const_runtime(&self.classes, cid, &name) else {
            // An enum case is reachable as a class constant: its value is the case
            // singleton, it is implicitly public and is flagged `enumCase`.
            if let Some(ci) = self.enum_case_idx(cid, &name) {
                let value = Zval::Object(self.enum_case(cid, ci as u32));
                let decl_name = self.classes[cid].name.to_vec();
                let mut a = php_types::PhpArray::new();
                a.insert(Key::Str(PhpStr::new(b"value".to_vec())), value);
                a.insert(Key::Str(PhpStr::new(b"declaringClass".to_vec())), Zval::Str(PhpStr::new(decl_name)));
                a.insert(Key::Str(PhpStr::new(b"visibility".to_vec())), Zval::Str(PhpStr::new(b"public".to_vec())));
                a.insert(Key::Str(PhpStr::new(b"final".to_vec())), Zval::Bool(false));
                a.insert(Key::Str(PhpStr::new(b"enumCase".to_vec())), Zval::Bool(true));
                a.insert(Key::Str(PhpStr::new(b"doc".to_vec())), self.classes[cid].enum_cases[ci].doc.as_ref().map_or(Zval::Bool(false), |d| Zval::Str(PhpStr::new(d.to_vec()))));
                return Ok(Zval::Array(Rc::new(a)));
            }
            return Ok(Zval::Bool(false));
        };
        let vis: &[u8] = match self.classes[decl].consts[idx].visibility {
            crate::hir::Visibility::Public => b"public",
            crate::hir::Visibility::Protected => b"protected",
            crate::hir::Visibility::Private => b"private",
        };
        let is_final = self.classes[decl].consts[idx].is_final;
        let decl_name = self.classes[decl].name.to_vec();
        let thunk: &'m Func = &self.classes[decl].consts[idx].func;
        let value = self.run_value_thunk(thunk, Some(decl))?;
        let mut a = php_types::PhpArray::new();
        a.insert(Key::Str(PhpStr::new(b"value".to_vec())), value);
        a.insert(Key::Str(PhpStr::new(b"declaringClass".to_vec())), Zval::Str(PhpStr::new(decl_name)));
        a.insert(Key::Str(PhpStr::new(b"visibility".to_vec())), Zval::Str(PhpStr::new(vis.to_vec())));
        a.insert(Key::Str(PhpStr::new(b"final".to_vec())), Zval::Bool(is_final));
        a.insert(Key::Str(PhpStr::new(b"enumCase".to_vec())), Zval::Bool(false));
        a.insert(Key::Str(PhpStr::new(b"doc".to_vec())), self.classes[decl].consts[idx].doc.as_ref().map_or(Zval::Bool(false), |d| Zval::Str(PhpStr::new(d.to_vec())))); let rt = &self.classes[decl].consts[idx].rtype;
        a.insert(Key::Str(PhpStr::new(b"type".to_vec())), reflect_type_descriptor(&rt.0).unwrap_or_else(|| typehint_descriptor(&rt.1)));
        Ok(Zval::Array(Rc::new(a)))
    }
    /// `__reflect_enum_backing($class)`: the backing scalar type of a backed enum
    /// as a `ReflectionNamedType` descriptor (`int`/`string`), or `false` for a
    /// pure enum. As declared (lot 94: it was guessed from the literal case values).
    pub(super) fn ho_reflect_enum_backing(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let cls = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return Ok(Zval::Bool(false)) };
        let Some(is_str) = self.classes[cid].enum_str else { return Ok(Zval::Bool(false)) };
        let name: &[u8] = if is_str { b"string" } else { b"int" };
        let mut a = php_types::PhpArray::new();
        a.insert(Key::Str(PhpStr::new(b"name".to_vec())), Zval::Str(PhpStr::new(name.to_vec())));
        a.insert(Key::Str(PhpStr::new(b"builtin".to_vec())), Zval::Bool(true));
        a.insert(Key::Str(PhpStr::new(b"nullable".to_vec())), Zval::Bool(false));
        Ok(Zval::Array(Rc::new(a)))
    }
    /// `__reflect_classconst_attributes($declClass, $name, $filter = null)`: the
    /// `ReflectionAttribute`s declared on `$declClass::$name`, each carrying the
    /// lazy handle (`__class`, `__classconst`, `__index`).
    pub(super) fn ho_reflect_classconst_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let cname = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let name = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return empty() };
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else { return empty() };
        let Some(list) = self.classconst_attr_list(cid, &name) else { return empty() };
        let filter: Option<Vec<u8>> = match args.get(2).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => {
                let raw = s.as_bytes();
                Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec())
            }
            _ => None,
        };
        let matches: Vec<(usize, Vec<u8>)> = list
            .iter()
            .enumerate()
            .filter(|(_, a)| match &filter {
                None => true,
                Some(f) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(f),
            })
            .map(|(i, a)| (i, a.name.to_vec()))
            .collect();
        let target = self.classes[cid].name.to_vec();
        let mut arr = php_types::PhpArray::new();
        for (idx, aname) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(aname)));
                b.props.set(b"__class", Zval::Str(PhpStr::new(target.clone())));
                b.props.set(b"__classconst", Zval::Str(PhpStr::new(name.clone())));
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_classconst_attr_new($declClass, $name, $index)` — run the class
    /// constant attribute's `new Attr(args)` thunk (validates TARGET_CLASS_CONSTANT
    /// / repeatability first).
    pub(super) fn ho_reflect_classconst_attr_new(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(thunk) = self.classconst_attr_thunk(&args, false) else { return Ok(Zval::Null) };
        let cname = match args.first() { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        let cid = self.class_index.get(&cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase()).copied().unwrap_or(0);
        let name = match args.get(1) { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        let idx = match args.get(2) { Some(Zval::Long(i)) => *i as usize, _ => 0 };
        if let Some(list) = self.classconst_attr_list(cid, &name) {
            if let Some(attr) = list.get(idx) {
                let attr_name = attr.name.to_vec();
                let siblings: Vec<Vec<u8>> = list.iter().map(|a| a.name.to_vec()).collect();
                self.validate_attr(&attr_name, &siblings, 16, "class constant")?;
            }
        }
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, self.class_mod(cid));
        frame.class = Some(cid);
        frame.static_class = Some(cid);
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_classconst_attr_args($declClass, $name, $index)` — run the class
    /// constant attribute's argument-array thunk.
    pub(super) fn ho_reflect_classconst_attr_args(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(thunk) = self.classconst_attr_thunk(&args, true) else {
            return Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        };
        let cname = match args.first() { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        let cid = self.class_index.get(&cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase()).copied().unwrap_or(0);
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, self.class_mod(cid));
        frame.class = Some(cid);
        frame.static_class = Some(cid);
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_param_attributes($class, $func, $pos, $filter = null)`: the
    /// `ReflectionAttribute`s on parameter `$pos` of the callable, each carrying
    /// the lazy handle (`__paramclass`, `__paramfunc`, `__parampos`, `__index`).
    pub(super) fn ho_reflect_param_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let class = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let func = match args.get(1).map(|v| v.deref_clone()) { Some(Zval::Closure(_)) | None => Vec::new(), Some(v) => convert::to_zstr_cast(&v, &mut self.diags).as_bytes().to_vec() };
        let pos = match args.get(2).map(|v| v.deref_clone()) { Some(Zval::Long(n)) => n as usize, _ => return empty() };
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else { return empty() };
        let filter: Option<Vec<u8>> = match args.get(3).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => { let raw = s.as_bytes(); Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec()) }
            _ => None,
        };
        let clos = args.get(1).map(|v| v.deref_clone()).filter(|v| matches!(v, Zval::Closure(_)));
        let Some((f, _, _)) = self.param_owner(&args) else { return empty() };
        let Some(list) = f.param_attributes.get(pos) else { return empty() };
        let matches: Vec<(usize, Vec<u8>)> = list
            .iter()
            .enumerate()
            .filter(|(_, a)| match &filter {
                None => true,
                Some(fl) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(fl),
            })
            .map(|(i, a)| (i, a.name.to_vec()))
            .collect();
        let mut arr = php_types::PhpArray::new();
        for (idx, aname) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(aname)));
                b.props.set(b"__paramclass", Zval::Str(PhpStr::new(class.clone())));
                b.props.set(b"__paramfunc", clos.clone().unwrap_or_else(|| Zval::Str(PhpStr::new(func.clone()))));
                b.props.set(b"__parampos", Zval::Long(pos as i64));
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_param_attr_new($class, $func, $pos, $index)` — run the parameter
    /// attribute's `new Attr(args)` thunk (validates TARGET_PARAMETER /
    /// repeatability first).
    /// The function owning a parameter-attribute handle `($class, $func, …)`, the class its thunks run in and, for a
    /// closure VALUE in `$func`, the module that compiled it (a closure has no name to be found by: its scope is the
    /// one it is bound to now).
    pub(in crate::vm) fn param_owner(&self, args: &[Zval]) -> Option<(&'m Func, Option<ClassId>, Option<&'m Module>)> {
        if let Some(Zval::Closure(cl)) = args.get(1).map(|v| v.deref_clone()) {
            let Some(name) = &cl.named else {
                let (f, m) = self.closure_func_mod(&cl)?;
                return Some((f, cl.scope, Some(m)));
            };
            // (`f(...)` / `$o->m(...)`: the function it wraps, found by its name)
            let nm = name.as_bytes();
            let owner = match nm.windows(2).position(|w| w == b"::") { Some(p) => self.resolve_param_owner(&nm[..p], &nm[p + 2..]), None => self.resolve_param_owner(b"", nm) };
            return owner.map(|(f, c)| (f, c, None));
        }
        let s = |i: usize| match args.get(i).map(|v| v.deref_clone()) { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        self.resolve_param_owner(&s(0), &s(1)).map(|(f, c)| (f, c, None))
    }
    /// Run the `new`/arguments thunk of a parameter attribute of a closure value; `None`: not a closure handle.
    fn closure_param_attr(&mut self, args: &[Zval], get_args: bool) -> Option<Result<Zval, PhpError>> {
        if !matches!(args.get(1).map(|v| v.deref_clone()), Some(Zval::Closure(_))) {
            return None;
        }
        let (f, ctx, m) = self.param_owner(args)?;
        let (pos, idx) = (match args.get(2) { Some(Zval::Long(i)) => *i as usize, _ => 0 }, match args.get(3) { Some(Zval::Long(i)) => *i as usize, _ => 0 });
        let list = f.param_attributes.get(pos)?;
        let attr = list.get(idx)?;
        if !get_args {
            let siblings: Vec<Vec<u8>> = list.iter().map(|a| a.name.to_vec()).collect();
            if let Err(e) = self.validate_attr(&attr.name.to_vec(), &siblings, 32, "parameter") {
                return Some(Err(e));
            }
        }
        let baseline = self.frames.len();
        let module = m.unwrap_or_else(|| ctx.map(|c| self.class_mod(c)).unwrap_or(self.module));
        let mut frame = Frame::new(if get_args { &attr.args_thunk } else { &attr.new_thunk }, module);
        frame.class = ctx;
        frame.static_class = ctx;
        self.frames.push(frame);
        Some(self.drive_to_return(baseline))
    }
    pub(super) fn ho_reflect_param_attr_new(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        if let Some(r) = self.closure_param_attr(&args, false) { return r; }
        let Some((thunk, ctx)) = self.param_attr_thunk(&args, false) else { return Ok(Zval::Null) };
        let class = match args.first() { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        let func = match args.get(1) { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        let pos = match args.get(2) { Some(Zval::Long(i)) => *i as usize, _ => 0 };
        let idx = match args.get(3) { Some(Zval::Long(i)) => *i as usize, _ => 0 };
        if let Some((f, _)) = self.resolve_param_owner(&class, &func) {
            if let Some(list) = f.param_attributes.get(pos) {
                if let Some(attr) = list.get(idx) {
                    let attr_name = attr.name.to_vec();
                    let siblings: Vec<Vec<u8>> = list.iter().map(|a| a.name.to_vec()).collect();
                    self.validate_attr(&attr_name, &siblings, 32, "parameter")?;
                }
            }
        }
        let module = ctx.map(|c| self.class_mod(c)).unwrap_or(self.module);
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, module);
        frame.class = ctx;
        frame.static_class = ctx;
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_param_attr_args($class, $func, $pos, $index)` — run the parameter
    /// attribute's argument-array thunk.
    pub(super) fn ho_reflect_param_attr_args(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        if let Some(r) = self.closure_param_attr(&args, true) { return r; }
        let Some((thunk, ctx)) = self.param_attr_thunk(&args, true) else {
            return Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        };
        let module = ctx.map(|c| self.class_mod(c)).unwrap_or(self.module);
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, module);
        frame.class = ctx;
        frame.static_class = ctx;
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_closure_info($closure)`: the signature descriptor of a closure
    /// value, or `false`. A first-class callable (`strlen(...)`) reflects the
    /// named function it wraps; an ordinary closure reflects its own body via the
    /// module that compiled it.
    pub(super) fn ho_reflect_closure_info(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(Zval::Closure(cl)) = args.first().map(|v| v.deref_clone()) else {
            return Ok(Zval::Bool(false));
        };
        if let Some(name) = &cl.named {
            let nm = name.as_bytes().to_vec();
            // A method callable (`$obj->m(...)`, `Closure::fromCallable([$o,'m'])`)
            // carries `Class::method`: reflect the method it wraps, like Zend
            // (getName() then reports the bare method name).
            if let Some(pos) = nm.windows(2).position(|w| w == b"::") {
                let key = nm[..pos]
                    .strip_prefix(b"\\")
                    .unwrap_or(&nm[..pos])
                    .to_ascii_lowercase();
                let mname = nm[pos + 2..].to_vec();
                let Some(&cid) = self.class_index.get(&key) else {
                    return Ok(Zval::Bool(false));
                };
                let Some((m, decl, _)) = self.find_method_reflect(cid, &mname) else {
                    // A magic trampoline (`Closure::fromCallable([$o,'magic'])`):
                    // Zend reflects the bare requested name with no parameters
                    // and no source location (internal-like).
                    if self.find_method_reflect(cid, b"__call").is_some()
                        || self.find_method_reflect(cid, b"__callStatic").is_some()
                    {
                        return Ok(Zval::Array(Rc::new(magic_trampoline_descriptor(&mname, cl.fn_idx != 2))));
                    }
                    return Ok(Zval::Bool(false));
                };
                return Ok(Zval::Array(Rc::new(self.build_func_descriptor(&m.func, Some(decl))?)));
            }
            return match self.find_user_function(&nm) {
                Some(func) => Ok(Zval::Array(Rc::new(self.build_func_descriptor(func, None)?))),
                None => Ok(Self::internal_sig(&nm).map_or(Zval::Bool(false), |d| Zval::Array(Rc::new(d)))), // (lot 81) `strlen(...)`
            };
        }
        let m = self.modules[cl.module_id];
        let Some(func) = m.closures.get(cl.fn_idx) else { return Ok(Zval::Bool(false)) };
        Ok(Zval::Array(Rc::new(self.build_func_descriptor(func, None)?)))
    }
    /// `__reflect_closure_bind($closure)`: the closure's binding info as
    /// `[bound_this, scopeClassName|null, is_static, calledClassName|null]` — backs
    /// `ReflectionFunction::getClosureThis`/`getClosureScopeClass`/`isStatic`.
    pub(super) fn ho_reflect_closure_bind(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(Zval::Closure(cl)) = args.first().map(|v| v.deref_clone()) else {
            return Ok(Zval::Bool(false));
        };
        let mut out = php_types::PhpArray::new();
        let _ = out.append(cl.bound_this.clone().unwrap_or(Zval::Null));
        let scope = match cl.scope {
            Some(cid) => Zval::Str(PhpStr::new(self.classes[cid].name.to_vec())),
            None if cl.lsb.is_some() => Zval::Str(PhpStr::new(b"Closure".to_vec())), // Zend's dummy scope
            None => Zval::Null,
        };
        let _ = out.append(scope);
        let _ = out.append(Zval::Bool(cl.is_static));
        let _ = out.append(cl.lsb.map_or(Zval::Null, |c| Zval::Str(PhpStr::new(self.classes[c].name.to_vec())))); // the called class
        Ok(Zval::Array(Rc::new(out)))
    }
    /// `__reflect_method_closure($object|$class, $declaringClass, $name)`: `ReflectionMethod::getClosure` — the method's
    /// closure made from the declaring class's scope (reflection bypasses visibility).
    pub(super) fn ho_reflect_method_closure(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut it = args.into_iter().map(|v| v.deref_clone());
        let (Some(obj), Some(Zval::Str(class)), Some(Zval::Str(name))) = (it.next(), it.next(), it.next()) else { return Ok(Zval::Null) };
        // The DECLARING class (the reflected class may only inherit the method); `false`: the object is not an instance of it.
        let nc = || PhpError::Error("Closure::fromCallable(): Argument #1 ($callback) is not callable".to_string());
        let cb = class.as_bytes();
        let Some(&cid) = self.class_index.get(&cb.strip_prefix(b"\\").unwrap_or(cb).to_ascii_lowercase()[..]) else { return Ok(Zval::Null) };
        let Some((d, i)) = resolve_method_runtime(&self.classes, cid, name.as_bytes()) else {
            // An abstract / interface method has no body here: the object's own method (Zend's closure answers null).
            let Some(oc) = object_class_id(&obj) else { return Ok(Zval::Null) };
            if !self.instance_of(oc, cid) { return Ok(Zval::Bool(false)); }
            return self.make_method_closure(&obj, name.as_bytes(), Some(oc), (true, 0, None)).map_err(|e| e.unwrap_or_else(nc));
        };
        let target = if self.classes[d].methods[i].is_static { Zval::Str(PhpStr::new(self.classes[d].name.to_vec())) } else { obj };
        if object_class_id(&target).is_some_and(|oc| !super::oop::class_is_a(&self.classes, oc, d)) {
            return Ok(Zval::Bool(false));
        }
        self.make_method_closure(&target, name.as_bytes(), Some(d), (true, 3, None)).map_err(|e| e.unwrap_or_else(nc))
    }
    /// `__reflect_closure_uses($closure)`: the closure's captured variables
    /// (`use (...)`, plus an arrow function's auto-captures) as a `name => value`
    /// map — backs `ReflectionFunction::getClosureUsedVariables()`. A by-reference
    /// capture keeps its `Zval::Ref` (so var_dump shows `&`); names come from the
    /// closure body's slot table.
    pub(super) fn ho_reflect_closure_uses(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let Some(Zval::Closure(cl)) = args.into_iter().next().map(|v| v.deref_clone()) else {
            return empty();
        };
        let Some((func, _)) = self.closure_func_mod(&cl) else { return empty() };
        let mut arr = php_types::PhpArray::new();
        for (slot, val) in &cl.captures {
            if let Some(name) = func.slot_names.get(*slot as usize) {
                arr.insert(Key::from_bytes(name), val.clone());
            }
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_closure_attributes($closure, $filter = null)` — backs
    /// `ReflectionFunction::getAttributes()` for a closure. The handle carries the
    /// closure value itself (`__closure_val`).
    pub(super) fn ho_reflect_closure_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let Some(clos) = args.first().map(|v| v.deref_clone()) else { return empty() };
        let Zval::Closure(cl) = &clos else { return empty() };
        let Some((func, _)) = self.closure_func_mod(cl) else { return empty() };
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else { return empty() };
        let filter: Option<Vec<u8>> = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => { let raw = s.as_bytes(); Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec()) }
            _ => None,
        };
        let matches: Vec<(usize, Vec<u8>)> = func.attributes.iter().enumerate()
            .filter(|(_, a)| match &filter { None => true, Some(f) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(f) })
            .map(|(i, a)| (i, a.name.to_vec())).collect();
        let mut arr = php_types::PhpArray::new();
        for (idx, name) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(name)));
                b.props.set(b"__closure_val", clos.clone());
                if Self::closure_of_method(cl) { b.props.set(b"__closure_m", Zval::Bool(true)); }
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_closure_attr_new($closure, $index)`.
    pub(super) fn ho_reflect_closure_attr_new(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_closure_attr(&args, false)
    }
    /// `__reflect_closure_attr_args($closure, $index)`.
    pub(super) fn ho_reflect_closure_attr_args(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_closure_attr(&args, true)
    }
    /// `__reflect_func_info($name)`: the signature descriptor of a user function, or
    /// `false` if it is unknown (or a builtin, whose signature is not retained).
    pub(super) fn ho_reflect_func_info(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(first) = args.first() else { return Ok(Zval::Bool(false)) };
        let name = convert::to_zstr_cast(first, &mut self.diags).as_bytes().to_vec();
        let Some(func) = self.find_user_function(&name) else {
            // (lot 81) a builtin we do define: its signature as PHP 8.5.7 reflects it
            let known = self.is_name_callable(name.strip_prefix(b"\\").unwrap_or(&name));
            return Ok(known.then(|| Self::internal_sig(&name)).flatten().map_or(Zval::Bool(false), |d| Zval::Array(Rc::new(d))));
        };
        if func.file.as_ref() == b"prelude" {
            // (lot 81) a builtin we wrote in PHP reflects as the internal function it stands for
            if let Some(d) = Self::internal_sig(&name) {
                return Ok(Zval::Array(Rc::new(d)));
            }
        }
        Ok(Zval::Array(Rc::new(self.build_func_descriptor(func, None)?)))
    }
    /// `__reflect_method_info($class, $method)`: the signature descriptor of a method
    /// plus `static`/`visibility`/`abstract`/`declaringClass`, or `false` if unknown.
    pub(super) fn ho_reflect_method_info(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let cname = match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => s.as_bytes().to_vec(),
            _ => return Ok(Zval::Bool(false)),
        };
        let mname = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => s.as_bytes().to_vec(),
            _ => return Ok(Zval::Bool(false)),
        };
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return Ok(Zval::Bool(false)) };
        let Some((m, decl, is_abstract)) = self.find_method_reflect(cid, &mname) else {
            return Ok(Zval::Bool(false));
        };
        // WP-54 (owner della cardinalità, WP-47/53): il descrittore è funzione
        // PURA di (declaring class, metodo) — la chiave è (decl, mname), non
        // (cid, mname): i duplicati ereditati (ogni mock PHPUnit = un cid
        // nuovo che eredita quasi tutto) collassano sulla voce del declarante
        // (census WP-54: inserts inherited = 96,3%). La resolve gira sempre
        // (prima girava sull'88% delle chiamate: hit-rate 11,7%).
        let cache_key = (decl, mname.to_ascii_lowercase());
        if let Some(hit) = self.reflect_method_info_cache.get(&cache_key) {
            #[cfg(feature = "gc-census")]
            super::gc_census::reflect_hit();
            return Ok(hit.clone());
        }
        #[cfg(feature = "gc-census")]
        super::gc_census::reflect_miss();
        if self.engine_method(decl, &mname) {
            return Ok(Zval::Bool(false)); // (lot 98)
        }
        let is_static = m.is_static;
        let is_final = m.is_final;
        let vis: &[u8] = match m.visibility {
            Visibility::Public => b"public",
            Visibility::Protected => b"protected",
            Visibility::Private => b"private",
        };
        let decl_name = self.classes[decl].name.to_vec();
        let mut d = self.build_func_descriptor(&m.func, Some(decl))?;
        d.insert(Key::Str(PhpStr::new(b"static".to_vec())), Zval::Bool(is_static));
        d.insert(Key::Str(PhpStr::new(b"byRef".to_vec())), Zval::Bool(m.func.by_ref));
        d.insert(Key::Str(PhpStr::new(b"final".to_vec())), Zval::Bool(is_final));
        d.insert(Key::Str(PhpStr::new(b"visibility".to_vec())), Zval::Str(PhpStr::new(vis.to_vec())));
        d.insert(Key::Str(PhpStr::new(b"abstract".to_vec())), Zval::Bool(is_abstract));
        d.insert(Key::Str(PhpStr::new(b"declaringClass".to_vec())), Zval::Str(PhpStr::new(decl_name.clone())));
        if matches!(&m.func.file[..], b"prelude" | b"") {
            Self::overlay_method(&mut d, &decl_name, &mname); // (lot 98)
        }
        // file / startLine / endLine are added by build_func_descriptor (shared with
        // ReflectionFunction), with a declaration-line fallback for body-less methods.
        let out = Zval::Array(Rc::new(d));
        // Epoch eviction (WP-47): every PHPUnit mock is a fresh class id, so
        // an unbounded memo pins one descriptor graph per dead mock method —
        // 456k entries / 2,48G on the WP media group, the dominant holder of
        // the whole footprint gap. Descriptors are PHP values (COW arrays):
        // dropping the memo is invisible to PHP semantics; the hot set
        // re-memoizes after a clear.
        // WP-50: 8192 → 16384. The WP-48/49 full census showed the WP-47 cap
        // in thrash: 108 epoch clears × ~8k entries ≈ the 890k misses (16%
        // hit rate) — the suite's working set is far above the cap, so each
        // clear forces a full re-memoize wave. Doubling trades ≤ ~45MB of
        // descriptor retention for half the clear waves; measured on the
        // media A/B (CPU AND footprint) per the WP-50 mandate.
        if self.reflect_method_info_cache.len() >= 16384 {
            self.reflect_method_info_cache.clear();
            #[cfg(feature = "gc-census")]
            super::gc_census::reflect_evict();
        }
        #[cfg(feature = "gc-census")]
        super::gc_census::reflect_insert(decl == cid);
        self.reflect_method_info_cache.insert(cache_key, out.clone());
        Ok(out)
    }
    /// `__reflect_invoke($object, $class, $method, $args)` — the engine behind
    /// `ReflectionMethod::invoke`/`invokeArgs`. Resolves `$method` on the *reflected*
    /// class `$class` (non-virtual, as PHP's reflection does — a subclass override is
    /// not selected) and runs it **without** a visibility check: since PHP 8.1
    /// `ReflectionMethod::invoke` calls private/protected methods without
    /// `setAccessible(true)`. `$object` binds `$this` for an instance method (ignored
    /// for a static one). Returns the method's value (or its `Generator` handle).
    pub(super) fn ho_reflect_invoke(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let obj = args
            .first()
            .map(|v| v.deref_clone())
            .filter(|v| matches!(v, Zval::Object(_)));
        let cname = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => s.as_bytes().to_vec(),
            _ => return Err(PhpError::Error("ReflectionMethod::invoke(): invalid class".into())),
        };
        let mname = match args.get(2).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => s.as_bytes().to_vec(),
            _ => {
                return Err(PhpError::Error(
                    "ReflectionMethod::invoke(): invalid method".into(),
                ))
            }
        };
        // Array elements pass AS-IS (no deref): a `[&$x]` element keeps its Ref
        // so a by-ref parameter aliases it (UtilsTest drives the private
        // detectAndCleanUtf8(&$data) through invokeArgs); the binder derefs
        // for by-value parameters as in any call.
        let argv: Vec<Zval> = match args.get(3).map(|v| v.deref_clone()) {
            Some(Zval::Array(a)) => a.iter().map(|(_, v)| v.clone()).collect(),
            _ => Vec::new(),
        };
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase();
        let cid = *self.class_index.get(&key[..]).ok_or_else(|| {
            PhpError::Error(format!(
                "Class \"{}\" does not exist",
                String::from_utf8_lossy(&cname)
            ))
        })?;
        let (defc, midx) = resolve_method_runtime(&self.classes, cid, &mname)
            .ok_or_else(|| undefined_method(&self.classes, cid, &mname))?;
        // A static method ignores the supplied object; an instance method binds it.
        let this = if self.classes[defc].methods[midx].is_static {
            None
        } else {
            obj
        };
        let baseline = self.frames.len();
        self.enter_authorized_method(cid, this, &mname, argv)?;
        // A generator-body method pushes no frame — its `Generator` handle is left on
        // the caller's stack (mirrors `call_callable`).
        if self.frames.len() == baseline {
            return Ok(self.frames[baseline - 1]
                .stack
                .pop()
                .expect("reflect-invoke result on caller stack"));
        }
        self.drive_to_return(baseline)
    }
    /// `__reflect_class_modifiers($class)`: `['final' => bool, 'abstract' => bool]`
    /// for `ReflectionClass::isFinal()`/`isAbstract()`. Empty (both false) if the
    /// class is unknown.
    pub(super) fn ho_reflect_class_modifiers(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let (mut is_final, mut is_abstract, mut is_readonly) = (false, false, false);
        if let Some(first) = args.first() {
            let raw = convert::to_zstr_cast(first, &mut self.diags).as_bytes().to_vec();
            let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
            if let Some(&cid) = self.class_index.get(&key) {
                let cc = self.classes[cid];
                (is_final, is_readonly) = (cc.is_final, cc.is_readonly);
                // An interface is not reported as abstract by Reflection (only an
                // abstract *class* is), though it carries `is_abstract` internally.
                is_abstract = cc.is_abstract && !matches!(cc.instantiable, Instantiable::Interface);
            } else if let Some((_, t)) = self.seed_traits.iter().find(|(_, t)| t.name.eq_ignore_ascii_case(&key)) {
                is_abstract = !t.abstract_methods.is_empty(); // (lot 50) a trait is abstract by the methods it requires
            }
        }
        let mut a = php_types::PhpArray::new();
        a.insert(Key::Str(PhpStr::new(b"final".to_vec())), Zval::Bool(is_final));
        a.insert(Key::Str(PhpStr::new(b"abstract".to_vec())), Zval::Bool(is_abstract));
        a.insert(Key::Str(PhpStr::new(b"readonly".to_vec())), Zval::Bool(is_readonly));
        Ok(Zval::Array(Rc::new(a)))
    }
    /// `__reflect_ctor_byref($class, $args)` (lot 95): `newInstance()` and `newInstanceArgs()` pass values, so a
    /// by-reference parameter of the constructor warns, unless the element given is itself a reference.
    pub(super) fn ho_reflect_ctor_byref(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(Zval::Str(c)), Some(Zval::Array(given))) = (args.first().map(|v| v.deref_clone()), args.get(1).map(|v| v.deref_clone())) else { return Ok(Zval::Null) };
        let Some(&cid) = self.class_index.get(&c.as_bytes().to_ascii_lowercase()[..]) else { return Ok(Zval::Null) };
        let Some((d, i)) = resolve_method_runtime(&self.classes, cid, b"__construct") else { return Ok(Zval::Null) };
        let f = &self.classes[d].methods[i].func;
        if !f.param_by_ref.iter().any(|&r| r) {
            return Ok(Zval::Null);
        }
        let shown = String::from_utf8_lossy(&self.classes[d].name).into_owned();
        let pack = f.variadic_slot.map(|v| v as usize);
        let mut says = Vec::new();
        for (n, (k, v)) in given.iter().enumerate() {
            if matches!(v, Zval::Ref(_)) {
                continue;
            }
            let at = match k {
                Key::Int(_) => pack.filter(|&p| n >= p).or(Some(n)),
                Key::Str(s) => f.param_names.iter().position(|p| p[..] == *s.as_bytes()).or(pack),
            };
            let Some(at) = at.filter(|&a| f.param_by_ref.get(a).copied().unwrap_or(false)) else { continue };
            says.push(if Some(at) == pack {
                format!("{shown}::__construct(): Argument #{} must be passed by reference, value given", n + 1)
            } else {
                format!("{shown}::__construct(): Argument #{} (${}) must be passed by reference, value given", at + 1, String::from_utf8_lossy(&f.param_names[at]))
            });
        }
        let line = self.cur_line(self.frames.len() - 1);
        for m in says {
            self.raise_diagnostic(2, &m, line)?;
        }
        Ok(Zval::Null)
    }
    /// `__reflect_receiver($object, $class, $method)` (S-195 lot 50): whether `ReflectionMethod::invoke()` may run the
    /// method on `$object` — `true`, or the message of Zend's ReflectionException. The object of an instance method
    /// must be one of the class that DECLARES it (never so for a method read from a trait's own entry).
    pub(super) fn ho_reflect_receiver(&mut self, args: &[Zval]) -> Zval {
        let (Some(Zval::Str(c)), Some(Zval::Str(m))) = (args.get(1).map(|v| v.deref_clone()), args.get(2).map(|v| v.deref_clone())) else { return Zval::Bool(true) };
        let cb = c.as_bytes();
        let Some(&cid) = self.class_index.get(&cb.strip_prefix(b"\\").unwrap_or(cb).to_ascii_lowercase()[..]) else { return Zval::Bool(true) };
        let Some((d, i)) = resolve_method_runtime(&self.classes, cid, m.as_bytes()) else { return Zval::Bool(true) };
        let mm = &self.classes[d].methods[i];
        if mm.is_static {
            return Zval::Bool(true);
        }
        let refusal = match args.first().and_then(|o| object_class_id(&o.deref_clone())) {
            None => format!("Trying to invoke non static method {}::{}() without an object", String::from_utf8_lossy(&self.classes[d].name), String::from_utf8_lossy(&mm.name)),
            Some(oc) if !super::oop::class_is_a(&self.classes, oc, d) => "Given object is not an instance of the class this method was declared in".to_string(),
            Some(_) => return Zval::Bool(true),
        };
        Zval::Str(PhpStr::new(refusal.into_bytes()))
    }
    /// `__reflect_new_no_ctor($class)`: allocate an instance of `$class` with its
    /// declared property defaults (typed properties left uninitialized) but
    /// *without* invoking the constructor — `ReflectionClass::newInstanceWithoutConstructor`.
    pub(super) fn ho_reflect_new_no_ctor(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let raw = match args.first() {
            Some(v) => convert::to_zstr_cast(v, &mut self.diags).as_bytes().to_vec(),
            None => return Err(PhpError::Error(
                "newInstanceWithoutConstructor() expects a class name".to_string(),
            )),
        };
        let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
        let cid = *self.class_index.get(&key).ok_or_else(|| {
            PhpError::Error(match self.trait_named(&raw) { Some(t) => format!("Cannot instantiate trait {t}"), None => format!("Class \"{}\" does not exist", String::from_utf8_lossy(&raw)) })
        })?;
        let v = self.alloc_object(cid)?;
        // Non-constant declared defaults (`= []`, …) live in the `prop_init`
        // thunk, run by `Op::InitProps` at a `new` site — mirror it here.
        if let Zval::Object(rc) = &v {
            self.run_prop_init_thunk(cid, rc);
        }
        Ok(v)
    }
    /// `__reflect_new_lazy_ghost($class, $init)`: allocate an uninitialized lazy
    /// ghost of `$class` whose `$init` closure runs on first access — PHP 8.4
    /// `ReflectionClass::newLazyGhost`.
    pub(super) fn ho_reflect_new_lazy_ghost(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let raw = match args.first() {
            Some(v) => convert::to_zstr_cast(v, &mut self.diags).as_bytes().to_vec(),
            None => return Err(PhpError::Error("newLazyGhost() expects a class name".to_string())),
        };
        let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
        let cid = *self.class_index.get(&key).ok_or_else(|| {
            PhpError::Error(format!("Class \"{}\" does not exist", String::from_utf8_lossy(&raw)))
        })?;
        let init = args.get(1).cloned().unwrap_or(Zval::Null);
        let options = match args.get(2).map(|v| v.deref_clone()) {
            Some(Zval::Long(n)) => n as u32,
            _ => 0,
        };
        self.alloc_lazy(cid, init, LazyKind::Ghost, options)
    }
    /// `__reflect_new_lazy_proxy($class, $factory)`: allocate an uninitialized
    /// lazy proxy of `$class` whose `$factory` runs on first access and returns
    /// the real instance the proxy forwards to — PHP 8.4
    /// `ReflectionClass::newLazyProxy`.
    pub(super) fn ho_reflect_new_lazy_proxy(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let raw = match args.first() {
            Some(v) => convert::to_zstr_cast(v, &mut self.diags).as_bytes().to_vec(),
            None => return Err(PhpError::Error("newLazyProxy() expects a class name".to_string())),
        };
        let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
        let cid = *self.class_index.get(&key).ok_or_else(|| {
            PhpError::Error(format!("Class \"{}\" does not exist", String::from_utf8_lossy(&raw)))
        })?;
        let factory = args.get(1).cloned().unwrap_or(Zval::Null);
        let options = match args.get(2).map(|v| v.deref_clone()) {
            Some(Zval::Long(n)) => n as u32,
            _ => 0,
        };
        self.alloc_lazy(cid, factory, LazyKind::Proxy, options)
    }
    /// `__reflect_reset_lazy($class, $obj, $is_proxy, $init)`: reset an existing
    /// instance back to an uninitialized lazy object (PHP 8.4
    /// `ReflectionClass::resetAsLazyGhost` / `resetAsLazyProxy`). `$obj` must be
    /// an instance of the reflected `$class` (or a subclass) — else a `TypeError`
    /// naming both classes. Returns the (now lazy) object.
    pub(super) fn ho_reflect_reset_lazy(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let raw = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
        let cid = *self.class_index.get(&key).ok_or_else(|| {
            PhpError::Error(format!("Class \"{}\" does not exist", String::from_utf8_lossy(&raw)))
        })?;
        let obj = args.get(1).cloned().unwrap_or(Zval::Null);
        let is_proxy = convert::to_bool(args.get(2).unwrap_or(&Zval::Null), &mut self.diags);
        let op = if is_proxy { "resetAsLazyProxy" } else { "resetAsLazyGhost" };
        let Some(rc) = deref_object(&obj) else {
            return Err(PhpError::TypeError(format!(
                "ReflectionClass::{op}(): Argument #1 ($object) must be of type {}, {} given",
                String::from_utf8_lossy(&self.classes[cid].name),
                args.get(1).unwrap_or(&Zval::Null).type_name_for_error(),
            )));
        };
        let ocid = rc.borrow().class_id as usize;
        if !self.instance_of(ocid, cid) {
            return Err(PhpError::TypeError(format!(
                "ReflectionClass::{op}(): Argument #1 ($object) must be of type {}, {} given",
                String::from_utf8_lossy(&self.classes[cid].name),
                String::from_utf8_lossy(&self.classes[ocid].name),
            )));
        }
        // Resetting destroys the object's current incarnation: a fully
        // constructed (non-lazy) object runs its `__destruct` before being reborn
        // lazy (PHP 8.4). An uninitialized lazy wrapper was never constructed, so
        // it does not. Mirrors zend_lazy_objects.c (zend_object_make_lazy): the
        // DESTRUCTOR_CALLED flag is set *before* the call and stays set if the
        // destructor throws (the reset aborts, and the destructor must not run a
        // second time); a completed reset clears it unconditionally — the reborn
        // incarnation destructs again when later realized and dropped.
        let options = match args.get(4).map(|v| v.deref_clone()) {
            Some(Zval::Long(n)) => n as u32,
            _ => 0,
        };
        let (oid, is_real) = { let b = rc.borrow(); (b.id, b.lazy.is_none()) };
        // SKIP_DESTRUCTOR (16): the displaced incarnation's own destructor is
        // suppressed (reset_as_lazy_may_skip_destructor).
        if is_real
            && options & 16 == 0
            && !self.destructed.contains(&oid)
            && resolve_method_runtime(&self.classes, ocid, b"__destruct").is_some()
        {
            self.destructed.insert(oid);
            rc.borrow().gc.set_destructed(true);
            self.call_method_sync(obj.clone(), b"__destruct", Vec::new())?;
        }
        self.destructed.remove(&oid);
        rc.borrow().gc.set_destructed(false);
        let kind = if is_proxy { LazyKind::Proxy } else { LazyKind::Ghost };
        let init = args.get(3).cloned().unwrap_or(Zval::Null);
        self.reject_internal_lazy(ocid)?;
        // Reset through the *reflected* class's layout: a subclass's additional
        // properties are preserved (install_lazy's reflected-scope rules).
        self.install_lazy(&rc, cid, kind, init, options)?;
        Ok(obj)
    }
    /// `__reflect_prop_names($class)`: the declared instance properties of
    /// `$class` (flattened, declaration order) as a list — backs
    /// `ReflectionClass::getProperties`. Virtual/static properties are omitted
    /// (only the `prop_defaults` slots).
    pub(super) fn ho_reflect_prop_names(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut a = php_types::PhpArray::new();
        if let Some(first) = args.first() {
            let raw = convert::to_zstr_cast(first, &mut self.diags).as_bytes().to_vec();
            let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
            // An opaque handle class (GdImage) reflects with no properties.
            if php_types::hides_props(&key) {
                return Ok(Zval::Array(std::rc::Rc::new(a)));
            }
            if let Some(&cid) = self.class_index.get(&key) {
                for (n, _) in &self.classes[cid].prop_defaults {
                    // Slots are storage-keyed (mangled for privates); reflection
                    // speaks source-level names.
                    let _ = a.append(Zval::Str(PhpStr::new(php_types::prop_display_name(n).to_vec())));
                }
            }
        }
        Ok(Zval::Array(Rc::new(a)))
    }
    /// `__reflect_prop_list($class)`: `[declaringClass, name]` for every property `ReflectionClass::getProperties`
    /// lists, in Zend's order: the class's own declarations in source order (static ones where they were written),
    /// then each ancestor's that the class does not redeclare. An ancestor's private property is not listed.
    pub(super) fn ho_reflect_prop_list(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let mut out = php_types::PhpArray::new();
        let Some(first) = args.first() else { return Ok(Zval::Array(Rc::new(out))) };
        let raw = convert::to_zstr_cast(first, &mut self.diags).as_bytes().to_vec();
        let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
        if php_types::hides_props(&key) {
            return Ok(Zval::Array(Rc::new(out)));
        }
        let Some(&cid) = self.class_index.get(&key) else { return Ok(Zval::Array(Rc::new(out))) };
        let mut seen: HashSet<Vec<u8>> = HashSet::default();
        let mut next = Some(cid);
        while let Some(ci) = next {
            let cls = &self.classes[ci];
            let own = &cls.own_prop_vis;
            let mut listed: Vec<(&[u8], Visibility)> = Vec::with_capacity(own.len() + cls.static_props.len());
            for i in 0..=own.len() {
                for sp in cls.static_props.iter().filter(|sp| (sp.before as usize).min(own.len()) == i) {
                    listed.push((&sp.name, sp.visibility));
                }
                if let Some((n, v)) = own.get(i) {
                    listed.push((n, *v));
                }
            }
            for (n, v) in listed {
                if (ci != cid && v == Visibility::Private) || !seen.insert(n.to_vec()) {
                    continue;
                }
                let mut pair = php_types::PhpArray::new();
                let _ = pair.append(Zval::Str(PhpStr::new(cls.name.to_vec())));
                let _ = pair.append(Zval::Str(PhpStr::new(n.to_vec())));
                let _ = out.append(Zval::Array(Rc::new(pair)));
            }
            next = cls.parent;
        }
        Ok(Zval::Array(Rc::new(out)))
    }
    /// `__reflect_method_names($class)`: every method name visible on `$class`
    /// regardless of visibility — declaration order, child-most override first,
    /// walking the parent chain (a parent's `private` methods excluded, like
    /// `ReflectionClass::getMethods`). `get_class_methods` can't back this: it
    /// filters to public when called from outside the class (PHPUnit's hook
    /// discovery needs the protected `#[Before]` methods).
    pub(super) fn ho_reflect_method_names(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let mut a = php_types::PhpArray::new();
        if let Some(first) = args.first() {
            let raw = convert::to_zstr_cast(first, &mut self.diags).as_bytes().to_vec();
            let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
            // An opaque handle class (GdImage) reflects with no methods.
            if php_types::is_opaque_handle_class(&key) {
                return Ok(Zval::Array(std::rc::Rc::new(a)));
            }
            if let Some(&cid) = self.class_index.get(&key) {
                let mut seen: std::collections::HashSet<Vec<u8>> = std::collections::HashSet::new();
                let mut out: Vec<Vec<u8>> = Vec::new();
                // Parent chain first (child-most override wins), then the
                // interface closure: an interface's signatures live in
                // `abstract_sigs`, which mock generation must see too.
                let mut queue: Vec<(usize, usize)> = vec![(cid, 0)];
                while let Some((c, depth)) = queue.pop() {
                    let cls = &self.classes[c];
                    for m in cls.methods.iter().chain(cls.abstract_sigs.iter()) {
                        if depth > 0 && matches!(m.visibility, crate::hir::Visibility::Private) || self.engine_method(c, &m.name) {
                            continue;
                        }
                        if seen.insert(m.name.to_ascii_lowercase()) {
                            out.push(m.name.to_vec());
                        }
                    }
                    if let Some(p) = cls.parent {
                        queue.push((p as usize, depth + 1));
                    }
                    for &i in &cls.interfaces {
                        queue.push((i as usize, depth + 1));
                    }
                }
                for n in out {
                    let _ = a.append(Zval::Str(PhpStr::new(n)));
                }
            }
        }
        Ok(Zval::Array(Rc::new(a)))
    }
    /// `__reflect_prop_defaults($class)`: `ReflectionClass::getDefaultProperties`
    /// — statics first (their *current* value, like Zend), then the instance
    /// defaults in declaration order; a typed property without a default
    /// (`Undef`) is omitted. Names are source-level (unmangled).
    pub(super) fn ho_reflect_prop_defaults(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut out = php_types::PhpArray::new();
        let Some(first) = args.first() else { return Ok(Zval::Array(Rc::new(out))) };
        let raw = convert::to_zstr_cast(first, &mut self.diags).as_bytes().to_vec();
        let key = raw.strip_prefix(b"\\").unwrap_or(&raw).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return Ok(Zval::Array(Rc::new(out))) };
        // Statics along the parent chain (child-most first, like the function
        // table walks elsewhere).
        let mut cur = Some(cid);
        while let Some(c) = cur {
            // (S-195 lot 54) the DEFAULT of each static, as declared — not what the script has written since; a typed
            // static without a default has none; a default that is not a literal is computed.
            let ccs = self.classes[c];
            for sp in ccs.static_props.iter() {
                let name = sp.name.to_vec();
                if sp.uninit || out.get(&Key::from_bytes(&name)).is_some() || (c != cid && sp.visibility == crate::hir::Visibility::Private) {
                    continue; // (lot 78) a parent's private static is not this class's
                }
                let v = match &sp.init {
                    StaticInit::Const(k) => k.to_zval(),
                    StaticInit::Thunk(f) => self.run_value_thunk(f, Some(c))?,
                };
                out.insert(Key::from_bytes(&name), v);
            }
            cur = self.classes[c].parent;
        }
        let cc = self.classes[cid];
        let Zval::Array(vals) = self.ho_reflect_prop_default(vec![args[0].clone()])? else { return Ok(Zval::Array(Rc::new(out))) }; // (lot 78) non-literal defaults resolved
        // (lot 78) Zend's table order: what the class declares first, then what it inherits; a parent's private is not there.
        let own_of = |n: &[u8]| -> Option<bool> {
            if n.first() == Some(&0) {
                let end = n.iter().skip(1).position(|b| *b == 0).map_or(n.len(), |p| p + 1);
                return if n[1..end].eq_ignore_ascii_case(&cc.name) { Some(true) } else { None };
            }
            Some(cc.prop_info.get(n).is_some_and(|pi| pi.declaring_class == cid))
        };
        for pass in [true, false] {
            for (n, d) in &cc.prop_defaults {
                if own_of(n) != Some(pass) || cc.uninit_props.iter().any(|u| u == n) {
                    continue; // typed, no default: absent from the map
                }
                let disp = php_types::prop_display_name(n).to_vec();
                if out.get(&Key::from_bytes(&disp)).is_none() {
                    out.insert(Key::from_bytes(&disp), vals.get(&Key::from_bytes(n)).cloned().unwrap_or_else(|| d.to_zval()));
                }
            }
        }
        Ok(Zval::Array(Rc::new(out)))
    }
    /// `__reflect_prop_is_static($class, $prop)`: whether `$prop` is a static
    /// property of `$class` — backs `ReflectionProperty::isStatic`.
    pub(super) fn ho_reflect_prop_is_static(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let cls = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let is = self
            .class_index
            .get(&key)
            .is_some_and(|&cid| self.classes[cid].static_props.iter().any(|sp| sp.name.as_ref() == prop.as_slice()));
        Ok(Zval::Bool(is))
    }
    /// `__reflect_prop_type($class, $prop)`: the declared type of `$prop` as the
    /// descriptor `ReflectionNamedType` is built from (`false` for an untyped
    /// property) — backs `ReflectionProperty::getType` / `hasType`. `$class` is the
    /// property's declaring class, so its (flattened) `prop_info` holds the
    /// most-derived declaration's type.
    pub(super) fn ho_reflect_prop_type(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let cls = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let pi = self
            .class_index
            .get(&key)
            .and_then(|&cid| self.classes[cid].prop_info.get(prop.as_slice()));
        // A composite (union/intersection) type reflects through the dedicated
        // descriptor; a single type falls back to the enforced `type_hint`.
        if let Some(z) = pi.and_then(|pi| reflect_type_descriptor(&pi.reflect_type)) {
            return Ok(z);
        }
        // (S-195 lot 54) a static property: its declared type never reached Reflection (`getType()` was null).
        if let (None, Some(sp)) = (pi, self.class_index.get(&key).and_then(|&cid| find_static_prop(&self.classes, cid, &prop)).map(|(decl, idx)| &self.classes[decl].static_props[idx])) {
            return Ok(reflect_type_descriptor(&sp.reflect_type).unwrap_or_else(|| typehint_descriptor(&sp.hint)));
        }
        Ok(typehint_descriptor(&pi.and_then(|pi| pi.type_hint.clone())))
    }
    /// `__reflect_prop_details($class, $prop)`: a descriptor array backing the
    /// non-type `ReflectionProperty` accessors — `visibility`
    /// (`public`/`protected`/`private`), `readonly`, `static`, `declaringClass`,
    /// `hasDefault` and the constant `default` value. `$class` is the declaring
    /// class, whose flattened `prop_info` / `prop_defaults` carry the resolved
    /// shape; static properties fall back to their `static_props` entry.
    pub(super) fn ho_reflect_prop_details(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let cls = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let vis_str = |v: crate::hir::Visibility| -> &'static [u8] {
            match v {
                crate::hir::Visibility::Public => b"public",
                crate::hir::Visibility::Protected => b"protected",
                crate::hir::Visibility::Private => b"private",
            }
        };
        let mut a = php_types::PhpArray::new();
        let put = |a: &mut php_types::PhpArray, k: &[u8], v: Zval| {
            a.insert(Key::Str(PhpStr::new(k.to_vec())), v);
        };
        if let Some(&cid) = self.class_index.get(&key) {
            let c = &self.classes[cid];
            if let Some(pi) = c.prop_info.get(prop.as_slice()) {
                let vis = vis_str(pi.visibility).to_vec();
                let readonly = pi.readonly;
                let decl = self.classes[pi.declaring_class].name.to_vec();
                let uninit = c.uninit_props.iter().any(|n| n.as_ref() == prop.as_slice());
                let default = c.prop_defaults.iter().find(|(n, _)| n.as_ref() == prop.as_slice()).map(|(_, k)| k.to_zval());
                put(&mut a, b"visibility", Zval::Str(PhpStr::new(vis)));
                put(&mut a, b"readonly", Zval::Bool(readonly));
                put(&mut a, b"final", Zval::Bool(pi.is_final));
                put(&mut a, b"static", Zval::Bool(false));
                put(&mut a, b"declaringClass", Zval::Str(PhpStr::new(decl)));
                put(&mut a, b"hasDefault", Zval::Bool(!uninit && pi.hooks.as_ref().map_or(pi.contract == 0, |h| h.backed))); // (a virtual property has none)
                put(&mut a, b"default", default.unwrap_or(Zval::Null));
                let doc = pi.doc.as_ref().map_or(Zval::Bool(false), |d| Zval::Str(PhpStr::new(d.to_vec())));
                put(&mut a, b"doc", doc);
                // S-195 p.76: asymmetric visibility (a public readonly property is implicitly protected(set)) and hooks.
                let set_vis: &[u8] = match pi.set_visibility {
                    Some(crate::hir::Visibility::Private) => b"private",
                    Some(crate::hir::Visibility::Protected) => b"protected",
                    Some(crate::hir::Visibility::Public) => b"",
                    None if pi.readonly && pi.visibility == crate::hir::Visibility::Public => b"protected",
                    None => b"",
                };
                put(&mut a, b"setVis", Zval::Str(PhpStr::new(set_vis.to_vec())));
                put(&mut a, b"virtual", Zval::Bool(pi.hooks.as_ref().is_some_and(|h| !h.backed) || (pi.contract != 0 && pi.hooks.is_none())));
                put(&mut a, b"abstract", Zval::Bool(pi.contract != 0 && pi.hooks.is_none()));
                let mut hooks = php_types::PhpArray::new();
                for (name, on) in [(&b"get"[..], pi.hooks.as_ref().map_or(pi.contract & 1 != 0, |h| h.get.is_some())), (&b"set"[..], pi.hooks.as_ref().map_or(pi.contract & 2 != 0, |h| h.set.is_some()))] {
                    if on {
                        let _ = hooks.append(Zval::Str(PhpStr::new(name.to_vec())));
                    }
                }
                put(&mut a, b"hooks", Zval::Array(Rc::new(hooks)));
                let finals = pi.hooks.as_ref().map_or([false; 2], |h| h.finals);
                put(&mut a, b"finalGet", Zval::Bool(finals[0]));
                put(&mut a, b"finalSet", Zval::Bool(finals[1]));
                return Ok(Zval::Array(Rc::new(a)));
            }
            if let Some(sp) = c.static_props.iter().find(|sp| sp.name.as_ref() == prop.as_slice()) {
                let vis = vis_str(sp.visibility).to_vec();
                let decl = c.name.to_vec();
                put(&mut a, b"visibility", Zval::Str(PhpStr::new(vis)));
                put(&mut a, b"readonly", Zval::Bool(false));
                put(&mut a, b"static", Zval::Bool(true));
                put(&mut a, b"declaringClass", Zval::Str(PhpStr::new(decl)));
                put(&mut a, b"hasDefault", Zval::Bool(!sp.uninit)); put(&mut a, b"final", Zval::Bool(sp.is_final)); put(&mut a, b"doc", sp.doc.as_ref().map_or(Zval::Bool(false), |d| Zval::Str(PhpStr::new(d.to_vec()))));
                put(&mut a, b"default", match &sp.init { StaticInit::Const(k) => k.to_zval(), StaticInit::Thunk(_) => Zval::Null });
                return Ok(Zval::Array(Rc::new(a)));
            }
        }
        put(&mut a, b"visibility", Zval::Str(PhpStr::new(b"public".to_vec())));
        put(&mut a, b"readonly", Zval::Bool(false));
        put(&mut a, b"static", Zval::Bool(false));
        put(&mut a, b"declaringClass", Zval::Str(PhpStr::new(cls.clone())));
        put(&mut a, b"hasDefault", Zval::Bool(true));
        put(&mut a, b"default", Zval::Null);
        Ok(Zval::Array(Rc::new(a)))
    }
    /// `__reflect_prop_initialized($class, $prop, $obj)`: whether `$prop` holds a
    /// value on `$obj` (vs an uninitialized typed property) — backs
    /// `ReflectionProperty::isInitialized`. Reads the raw slot without triggering
    /// lazy initialization; a non-object (or absent slot) reads as initialized.
    pub(super) fn ho_reflect_prop_initialized(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let class = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let obj = args.get(2).cloned().unwrap_or(Zval::Null);
        let lc = class.strip_prefix(b"\\").unwrap_or(&class).to_ascii_lowercase();
        if !matches!(obj, Zval::Object(_)) {
            // (lot 54) a typed static without a default is uninitialized until its first write
            return Ok(Zval::Bool(!self.class_index.get(&lc).is_some_and(|&cid| self.static_born_uninit(cid, &prop))));
        }
        let key = match self.class_index.get(&lc).copied() {
            Some(c) => self.prop_decl_storage_key(c, &prop),
            None => prop.clone().into(),
        };
        // Inspect the raw slot: `Undef` (never initialized) and a removed
        // entry (explicitly unset) both read as NOT initialized — silently
        // (read_property would raise the Undefined-property warning).
        let init = match &obj {
            Zval::Object(o) => !matches!(o.borrow().props.get(&key), None | Some(Zval::Undef)),
            _ => true,
        };
        Ok(Zval::Bool(init))
    }
    /// `__reflect_prop_get($class, $prop, $obj)`: read property `$prop` (declared
    /// in `$class`) of `$obj` ignoring visibility — backs
    /// `ReflectionProperty::getValue`. A lazy object initializes first; a proxy
    /// forwards to its real instance.
    pub(super) fn ho_reflect_prop_get(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let class = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let obj = self.realize_full(&args.get(2).cloned().unwrap_or(Zval::Null))?;
        let lc = class.strip_prefix(b"\\").unwrap_or(&class).to_ascii_lowercase();
        let cid = self.class_index.get(&lc).copied();
        let key = match cid {
            Some(c) => self.prop_decl_storage_key(c, &prop),
            None => prop.clone().into(),
        };
        if let Zval::Object(o) = &obj {
            if matches!(o.borrow().props.get(&key), None | Some(Zval::Undef)) {
                if let Some(v) = self.reflect_get_absent(o, &prop, cid)? { return Ok(v); } // (lot 94)
            }
        }
        Ok(read_property(&obj, &key, &mut self.diags))
    }
    /// `__reflect_prop_set($class, $prop, $obj, $value)`: write `$value` into
    /// property `$prop` (declared in `$class`) of `$obj` ignoring visibility —
    /// backs `ReflectionProperty::setValue`. A lazy object initializes first; a
    /// proxy forwards to its real instance. EXCEPT: a property already made
    /// non-lazy by `skipLazyInitialization`/`setRawValueWithoutLazyInitialization`
    /// is written straight into the still-lazy wrapper without running the
    /// initializer (rfc_example_004/005).
    pub(super) fn ho_reflect_prop_set(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let class = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let obj_arg = args.get(2).cloned().unwrap_or(Zval::Null);
        let value = args.get(3).cloned().unwrap_or(Zval::Null);
        let lc = class.strip_prefix(b"\\").unwrap_or(&class).to_ascii_lowercase();
        let cid = self.class_index.get(&lc).copied();
        let key = match cid {
            Some(c) => self.prop_decl_storage_key(c, &prop),
            None => prop.clone().into(),
        };
        // A setValue on a still-uninitialized lazy wrapper whose target property
        // has already been dropped from the lazy set (skipLazyInitialization) must
        // NOT trigger the initializer — materialize the single slot in place.
        let skip_materialized = {
            let mut target = obj_arg.clone();
            for _ in 0..64 {
                let next = self.proxy_redirect(target.clone());
                let same = match (deref_object(&target), deref_object(&next)) {
                    (Some(a), Some(b)) => Rc::ptr_eq(&a, &b),
                    _ => true,
                };
                target = next;
                if same {
                    break;
                }
            }
            deref_object(&target).is_some_and(|o| {
                let b = o.borrow();
                b.lazy.is_some()
                    && b.proxy_instance.is_none()
                    && !self
                        .lazy_props
                        .get(&b.id)
                        .is_some_and(|set| set.iter().any(|n| n.as_ref() == &key[..]))
            })
        };
        if skip_materialized {
            self.lazy_materialize(&obj_arg, &key, value)?;
            return Ok(Zval::Null);
        }
        let obj = self.realize_full(&obj_arg)?;
        if let Some(old) = write_property(&obj, &key, value)? {
            self.gc_note(&old);
        }
        Ok(Zval::Null)
    }
    /// `__reflect_static_prop_get($class, $prop)`: read a static property
    /// ignoring visibility — backs `ReflectionProperty::getValue()` on statics.
    /// A constant default initializes lazily; a not-yet-run thunk default reads
    /// NULL (declared residue).
    pub(super) fn ho_reflect_static_prop_get(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let class = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let lc = class.strip_prefix(b"\\").unwrap_or(&class).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&lc) else { return Ok(Zval::Null) };
        let Some((decl, idx)) = find_static_prop(&self.classes, cid, &prop) else {
            return Ok(Zval::Null);
        };
        if self.static_born_uninit(cid, &prop) {
            return Err(PhpError::Error(format!("Typed static property {}::${} must not be accessed before initialization", String::from_utf8_lossy(&self.classes[decl].name), String::from_utf8_lossy(&prop))));
        }
        let key = (decl, prop);
        if let Some(cell) = self.static_props.get(&key) {
            return Ok(cell.borrow().deref_clone());
        }
        match &self.classes[decl].static_props[idx].init {
            StaticInit::Const(c) => {
                let v = c.to_zval();
                self.static_props.insert(key, php_types::zcell(v.clone()));
                Ok(v)
            }
            // (lot 54) a default that is a constant expression but not a literal (`[]`, `self::X`): computed, not null
            StaticInit::Thunk(f) => self.run_value_thunk(f, Some(decl)),
        }
    }
    /// `__reflect_static_prop_set($class, $prop, $value)`: write a static
    /// property ignoring visibility — backs `ReflectionProperty::setValue` with
    /// a NULL object (Composer pokes `InstalledVersions::$selfDir`). Returns
    /// whether the property exists.
    pub(super) fn ho_reflect_static_prop_set(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let class = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let value = args.get(2).cloned().unwrap_or(Zval::Null).deref_clone();
        let lc = class.strip_prefix(b"\\").unwrap_or(&class).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&lc) else { return Ok(Zval::Bool(false)) };
        let Some((decl, _)) = find_static_prop(&self.classes, cid, &prop) else {
            return Ok(Zval::Bool(false));
        };
        let key = (decl, prop);
        match self.static_props.get(&key) {
            Some(cell) => *cell.borrow_mut() = value,
            None => {
                self.static_props.insert(key, php_types::zcell(value));
            }
        }
        Ok(Zval::Bool(true))
    }
    /// What a dump of closure `c` needs from the VM (S-195 cure 79): the `static` variables of its body (of the
    /// function, for the closure of a function name), current value or declared initial one, handed to the builtin
    /// under the closure's id; its captures and bound object are walked for `__debugInfo` like anything shown.
    pub(super) fn closure_debug(&self, c: &Closure, stack: &mut Vec<Zval>, map: &mut std::collections::HashMap<u32, Zval>) {
        stack.extend(c.captures.iter().map(|(_, v)| v.clone()));
        stack.extend(c.bound_this.clone());
        let (func, own): (&Func, bool) = match &c.named {
            None => match self.modules.get(c.module_id).copied().unwrap_or(self.module).closures.get(c.fn_idx) {
                Some(f) => (f, true),
                None => return,
            },
            Some(n) if !n.as_bytes().windows(2).any(|w| w == b"::") => match self.find_user_function(n.as_bytes()) {
                Some(f) => (f, false),
                None => return,
            },
            _ => return,
        };
        if func.static_vars.is_empty() {
            return;
        }
        let mut arr = php_types::PhpArray::new();
        for s in func.static_vars.iter() {
            let cell = if own { self.closure_static(c.id, s.id).cloned() } else { self.statics.get(s.id as usize).and_then(|c| c.clone()) };
            arr.insert(Key::from_bytes(&s.name), cell.map_or_else(|| static_var_init(&s.init), |c| c.borrow().deref_clone()));
        }
        map.insert(c.id, Zval::Array(Rc::new(arr)));
    }
    /// `__reflect_static_vars($class|null, $function)`: a function's local
    /// `static $v` variables as a `name => value` map — backs
    /// `ReflectionFunctionAbstract::getStaticVariables()`. The current persistent
    /// cell value wins; before the function has run the declared initial value is
    /// used. `$class` selects a method, else a free function.
    pub(super) fn ho_reflect_static_vars(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let fname = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => s.as_bytes().to_vec(),
            _ => return empty(),
        };
        // (name, cell id, folded initial value). The Func ref lives for `'m`, so it
        // coexists with the `self.statics` reads below.
        let entries: Vec<(Vec<u8>, u32, Zval)> = match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Str(c)) => {
                let key = c.as_bytes().strip_prefix(b"\\").unwrap_or(c.as_bytes()).to_ascii_lowercase();
                let Some(&cid) = self.class_index.get(&key) else { return empty() };
                let Some((m, _, _)) = self.find_method_reflect(cid, &fname) else { return empty() };
                m.func.static_vars.iter().map(|s| (s.name.to_vec(), s.id, static_var_init(&s.init))).collect()
            }
            _ => {
                let Some(func) = self.find_user_function(&fname) else { return empty() };
                func.static_vars.iter().map(|s| (s.name.to_vec(), s.id, static_var_init(&s.init))).collect()
            }
        };
        let mut arr = php_types::PhpArray::new();
        for (name, id, init) in entries {
            let val = self
                .statics
                .get(id as usize)
                .and_then(|c| c.as_ref())
                .map(|c| c.borrow().deref_clone())
                .unwrap_or(init);
            arr.insert(Key::from_bytes(&name), val);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_static_props($class)`: all static properties of `$class` (its own
    /// and inherited) as a `name => value` map — backs
    /// `ReflectionClass::getStaticProperties()`. Derived class first; a name already
    /// seen (child redeclaration) keeps the derived value. A const default is
    /// realized lazily, a not-yet-run thunk reads NULL (as the single-prop getter).
    pub(super) fn ho_reflect_static_props(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let class = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let lc = class.strip_prefix(b"\\").unwrap_or(&class).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&lc) else {
            return Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        };
        let mut chain: Vec<usize> = Vec::new();
        let mut c = Some(cid);
        while let Some(ci) = c {
            chain.push(ci);
            c = self.classes[ci].parent;
        }
        let mut seen: HashSet<Vec<u8>> = HashSet::default();
        let mut out = php_types::PhpArray::new();
        for ci in chain {
            let props: Vec<(usize, Vec<u8>)> = self.classes[ci]
                .static_props
                .iter()
                .enumerate()
                .map(|(idx, sp)| (idx, sp.name.as_ref().to_vec()))
                .collect();
            for (idx, name) in props {
                if !seen.insert(name.clone()) || self.static_born_uninit(ci, &name) {
                    continue;
                }
                let key = (ci, name.clone());
                let val = if let Some(cell) = self.static_props.get(&key) {
                    cell.borrow().deref_clone()
                } else {
                    match &self.classes[ci].static_props[idx].init {
                        StaticInit::Const(cst) => cst.to_zval(),
                        StaticInit::Thunk(f) => self.run_value_thunk(f, Some(ci))?,
                    }
                };
                out.insert(Key::from_bytes(&name), val);
            }
        }
        Ok(Zval::Array(Rc::new(out)))
    }
    /// `__reflect_prop_attributes($class, $prop, $filter = null)`: the host backing
    /// of `ReflectionProperty::getAttributes()`. Returns `ReflectionAttribute`s for
    /// the `#[…]` declared on `$class::$prop`, each carrying the lazy handle
    /// (`__class`, `__prop`, `__index`) the materializers below use.
    pub(super) fn ho_reflect_prop_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let cname = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let prop = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return empty() };
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else { return empty() };
        let filter: Option<Vec<u8>> = match args.get(2).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => {
                let raw = s.as_bytes();
                Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec())
            }
            _ => None,
        };
        let matches: Vec<(usize, Vec<u8>)> = match self.classes[cid].prop_attributes.get(prop.as_slice()) {
            Some(list) => list
                .iter()
                .enumerate()
                .filter(|(_, a)| match &filter {
                    None => true,
                    Some(f) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(f),
                })
                .map(|(i, a)| (i, a.name.to_vec()))
                .collect(),
            None => return empty(),
        };
        let target = self.classes[cid].name.to_vec();
        let mut arr = php_types::PhpArray::new();
        for (idx, name) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(name)));
                b.props.set(b"__class", Zval::Str(PhpStr::new(target.clone())));
                b.props.set(b"__prop", Zval::Str(PhpStr::new(prop.clone())));
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_prop_attr_new($class, $prop, $index)` — run the property
    /// attribute's `new Attr(args)` thunk (mirrors `__reflect_attr_newinstance`).
    pub(super) fn ho_reflect_prop_attr_new(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let Some(thunk) = self.prop_attr_thunk(args, false) else { return Ok(Zval::Null) };
        let cname = match args.first() { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        let cid = self.class_index.get(&cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase()).copied().unwrap_or(0);
        // Validate the property attribute's target/repeatability first.
        let prop = match args.get(1) { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
        let idx = match args.get(2) { Some(Zval::Long(i)) => *i as usize, _ => 0 };
        if let Some(list) = self.classes[cid].prop_attributes.get(prop.as_slice()) {
            if let Some(attr) = list.get(idx) {
                let attr_name = attr.name.to_vec();
                let siblings: Vec<Vec<u8>> = list.iter().map(|a| a.name.to_vec()).collect();
                self.validate_attr(&attr_name, &siblings, 8, "property")?;
            }
        }
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, self.class_mod(cid));
        frame.class = Some(cid);
        frame.static_class = Some(cid);
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_prop_attr_args($class, $prop, $index)` — run the property
    /// attribute's argument-array thunk (mirrors `__reflect_attr_arguments`).
    pub(super) fn ho_reflect_prop_attr_args(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(thunk) = self.prop_attr_thunk(&args, true) else {
            return Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        };
        let cid = self.class_index.get(&{
            let c = match args.first() { Some(Zval::Str(s)) => s.as_bytes().to_vec(), _ => Vec::new() };
            c.strip_prefix(b"\\").unwrap_or(&c).to_ascii_lowercase()
        }).copied().unwrap_or(0);
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, self.class_mod(cid));
        frame.class = Some(cid);
        frame.static_class = Some(cid);
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_func_attributes($func, $filter = null)` — backs
    /// `ReflectionFunction::getAttributes()`. Each `ReflectionAttribute` carries
    /// the `__func` handle the materializers below resolve.
    pub(super) fn ho_reflect_func_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let fname = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let Some(func) = self.find_user_function(&fname) else { return empty() };
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else { return empty() };
        let filter: Option<Vec<u8>> = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => { let raw = s.as_bytes(); Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec()) }
            _ => None,
        };
        let matches: Vec<(usize, Vec<u8>)> = func.attributes.iter().enumerate()
            .filter(|(_, a)| match &filter { None => true, Some(f) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(f) })
            .map(|(i, a)| (i, a.name.to_vec())).collect();
        let mut arr = php_types::PhpArray::new();
        for (idx, name) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(name)));
                b.props.set(b"__func", Zval::Str(PhpStr::new(fname.clone())));
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_func_attr_new($func, $index)`.
    pub(super) fn ho_reflect_func_attr_new(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_func_attr(&args, false)
    }
    /// `__reflect_func_attr_args($func, $index)`.
    pub(super) fn ho_reflect_func_attr_args(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_func_attr(&args, true)
    }
    /// `__reflect_method_attributes($class, $method, $filter = null)` — backs
    /// `ReflectionMethod::getAttributes()`. Handle: `__class` + `__method`.
    pub(super) fn ho_reflect_method_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let cname = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let method = convert::to_zstr_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return empty() };
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else { return empty() };
        // `find_method_reflect` also searches abstract signatures and the interface
        // graph, so an interface/abstract method's `#[…]` attributes are visible
        // (resolve_method_runtime only sees concrete `.methods`).
        let Some((mf, _)) = self.reflect_method_func(cid, &method) else { return empty() };
        let filter: Option<Vec<u8>> = match args.get(2).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => { let raw = s.as_bytes(); Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec()) }
            _ => None,
        };
        let matches: Vec<(usize, Vec<u8>)> = mf.attributes.iter().enumerate()
            .filter(|(_, a)| match &filter { None => true, Some(f) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(f) })
            .map(|(i, a)| (i, a.name.to_vec())).collect();
        let target = self.classes[cid].name.to_vec();
        let mut arr = php_types::PhpArray::new();
        for (idx, name) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(name)));
                b.props.set(b"__class", Zval::Str(PhpStr::new(target.clone())));
                b.props.set(b"__method", Zval::Str(PhpStr::new(method.clone())));
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_method_attr_new($class, $method, $index)`.
    pub(super) fn ho_reflect_method_attr_new(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_method_attr(&args, false)
    }
    /// `__reflect_method_attr_args($class, $method, $index)`.
    pub(super) fn ho_reflect_method_attr_args(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_method_attr(&args, true)
    }
    /// `__reflect_const_attributes($const, $filter = null)` — backs
    /// `ReflectionConstant::getAttributes()`. Top-level constants are
    /// case-sensitive; the handle is `__const`.
    pub(super) fn ho_reflect_const_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let cname = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_vec();
        let Some(attrs) = self.module.const_attributes.get(key.as_slice()) else { return empty() };
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else { return empty() };
        let filter: Option<Vec<u8>> = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => { let raw = s.as_bytes(); Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec()) }
            _ => None,
        };
        let matches: Vec<(usize, Vec<u8>)> = attrs.iter().enumerate()
            .filter(|(_, a)| match &filter { None => true, Some(f) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(f) })
            .map(|(i, a)| (i, a.name.to_vec())).collect();
        let mut arr = php_types::PhpArray::new();
        for (idx, name) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(name)));
                b.props.set(b"__const", Zval::Str(PhpStr::new(key.clone())));
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_const_attr_new($const, $index)`.
    pub(super) fn ho_reflect_const_attr_new(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_const_attr(&args, false)
    }
    /// `__reflect_const_attr_args($const, $index)`.
    pub(super) fn ho_reflect_const_attr_args(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.run_const_attr(&args, true)
    }
    /// `__reflect_class_attributes($class, $filter = null)`: the host backing of
    /// `ReflectionClass::getAttributes()`. Returns an array of `ReflectionAttribute`
    /// objects, one per `#[…]` declared on `$class` (optionally filtered by
    /// attribute name). Each carries `name` plus the private handle (`__class`,
    /// `__index`) the other reflection builtins use to materialise it lazily.
    pub(super) fn ho_reflect_class_attributes(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let empty = || Ok(Zval::Array(Rc::new(php_types::PhpArray::new())));
        let Some(first) = args.first() else { return empty() };
        let cname = convert::to_zstr_cast(first, &mut self.diags).as_bytes().to_vec();
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase();
        let Some(cid) = self.class_index.get(&key).copied().or_else(|| self.trait_shadow(&cname)) else { return empty() }; // (lot 52) a trait's entry
        let Some(&ra_cid) = self.class_index.get(&b"reflectionattribute"[..]) else {
            return empty();
        };
        // A non-empty string second argument restricts the result to that attribute
        // class (case-insensitively, leading `\` stripped) — `getAttributes($name)`.
        let filter: Option<Vec<u8>> = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => {
                let raw = s.as_bytes();
                Some(raw.strip_prefix(b"\\").unwrap_or(raw).to_vec())
            }
            _ => None,
        };
        let matches: Vec<(usize, Vec<u8>)> = self.classes[cid]
            .attributes
            .iter()
            .enumerate()
            .filter(|(_, a)| match &filter {
                None => true,
                Some(f) => a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(f),
            })
            .map(|(i, a)| (i, a.name.to_vec()))
            .collect();
        let target = self.classes[cid].name.to_vec();
        let mut arr = php_types::PhpArray::new();
        for (idx, name) in matches {
            let obj = self.alloc_object(ra_cid)?;
            if let Zval::Object(o) = &obj {
                let mut b = o.borrow_mut();
                b.props.set(b"name", Zval::Str(PhpStr::new(name)));
                b.props.set(b"__class", Zval::Str(PhpStr::new(target.clone())));
                b.props.set(b"__index", Zval::Long(idx as i64));
            }
            let _ = arr.append(obj);
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_attr_newinstance($class, $index)`: build the attribute object by
    /// running its retained `new Attr(args)` thunk in the attributed class's context
    /// (so `self::`/constants in the argument list resolve as written).
    pub(super) fn ho_reflect_attr_newinstance(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let (cid, idx) = self.reflect_attr_handle(&args)?;
        let cc = self.classes[cid];
        // Validate the class attribute's target/repeatability first.
        let attr_name = cc.attributes[idx].name.to_vec();
        let siblings: Vec<Vec<u8>> = cc.attributes.iter().map(|a| a.name.to_vec()).collect();
        self.validate_attr(&attr_name, &siblings, 1, "class")?;
        self.attr_class_validator(&attr_name, cid)?;
        let thunk = &cc.attributes[idx].new_thunk;
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, self.class_mod(cid));
        frame.class = Some(cid);
        frame.static_class = Some(cid);
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_attr_arguments($class, $index)`: run the attribute's argument-array
    /// thunk (positional args int-keyed, named args string-keyed) — `getArguments()`.
    pub(super) fn ho_reflect_attr_arguments(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let (cid, idx) = self.reflect_attr_handle(&args)?;
        let cc = self.classes[cid];
        let thunk = &cc.attributes[idx].args_thunk;
        let baseline = self.frames.len();
        let mut frame = Frame::new(thunk, self.class_mod(cid));
        frame.class = Some(cid);
        frame.static_class = Some(cid);
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
    /// `__reflect_prop_declaring_class($class, $prop)`: the class that *declares*
    /// `$prop` — the most-derived class in `$class`'s ancestry whose own (instance
    /// or static) property list contains it. A child that redeclares an inherited
    /// property shadows the parent, so this returns the child, matching
    /// `ReflectionProperty::$class`. `false` if no class declares it.
    pub(super) fn ho_reflect_prop_declaring_class(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let cname = match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => s.as_bytes().to_vec(),
            _ => return Ok(Zval::Bool(false)),
        };
        let pname = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Str(s)) => s.as_bytes().to_vec(),
            _ => return Ok(Zval::Bool(false)),
        };
        let key = cname.strip_prefix(b"\\").unwrap_or(&cname).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key) else { return Ok(Zval::Bool(false)) };
        let mut cur = Some(cid);
        while let Some(c) = cur {
            let cc = self.classes[c];
            let declares = cc.own_prop_vis.iter().any(|(n, _)| n.as_ref() == pname.as_slice())
                || cc.static_props.iter().any(|sp| sp.name.as_ref() == pname.as_slice());
            if declares {
                return Ok(Zval::Str(PhpStr::new(cc.name.to_vec())));
            }
            cur = cc.parent;
        }
        Ok(Zval::Bool(false))
    }
    /// `__reflect_object_bind($reflectionObject, $instance)`: records the instance a
    /// `ReflectionObject` was built for (keyed by the ReflectionObject's id), so the
    /// prelude need not hold it as a var_dump-visible property.
    pub(super) fn ho_reflect_object_bind(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let ro = args.first().map(|v| v.deref_clone());
        let inst = args.get(1).map(|v| v.deref_clone());
        if let (Some(Zval::Object(r)), Some(inst)) = (ro, inst) {
            let id = r.borrow().id;
            self.reflect_object_bound.insert(id, inst);
        }
        Ok(Zval::Null)
    }
    /// `__reflect_object_instance($reflectionObject)`: the bound instance
    /// itself (null when unbound) — lets the prelude route
    /// `ReflectionObject::getProperty` on a *dynamic* property through the
    /// instance-taking `ReflectionProperty` constructor.
    pub(super) fn ho_reflect_object_instance(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(Zval::Object(ro)) = args.into_iter().next().map(|v| v.deref_clone()) else {
            return Ok(Zval::Null);
        };
        let ro_id = ro.borrow().id;
        Ok(self.reflect_object_bound.get(&ro_id).cloned().unwrap_or(Zval::Null))
    }
    /// `__reflect_object_dynprops($reflectionObject)`: the names of the bound
    /// instance's *dynamic* (undeclared, unmangled) properties, in instance order.
    /// Reads the property table directly — it does **not** realise a lazy object
    /// (PHP's `ReflectionObject::__toString` enumerates dynamic props without
    /// triggering init: Zend/tests/lazy_objects/init_trigger_reflection_object_toString).
    pub(super) fn ho_reflect_object_dynprops(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(Zval::Object(ro)) = args.into_iter().next().map(|v| v.deref_clone()) else {
            return Ok(Zval::Array(Rc::new(PhpArray::new())));
        };
        let ro_id = ro.borrow().id;
        let Some(Zval::Object(o)) = self.reflect_object_bound.get(&ro_id).cloned() else {
            return Ok(Zval::Array(Rc::new(PhpArray::new())));
        };
        let cid = o.borrow().class_id as usize;
        // Declared property names across the whole parent chain.
        let mut declared: HashSet<Box<[u8]>> = HashSet::default();
        let mut c = Some(cid);
        while let Some(ci) = c {
            for (name, _) in &self.classes[ci].own_prop_vis {
                declared.insert(name.clone());
            }
            c = self.classes[ci].parent;
        }
        let mut arr = PhpArray::new();
        let b = o.borrow();
        for (name, _) in b.props.iter() {
            if !declared.contains(name) && !name.starts_with(b"\0") {
                let _ = arr.append(Zval::Str(PhpStr::new(name.to_vec())));
            }
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
    /// `__reflect_class_loc(name) -> [file|false, startLine, endLine]`: the file
    /// that declared the class (from its first method's compiled unit; the
    /// property-init thunk as fallback) and the line span covered by its method
    /// bodies — `false`/0 for a prelude ("internal") class or one with no
    /// compiled body. Serves ReflectionClass::getFileName/getStartLine/getEndLine
    /// (the span is an approximation from the op line tables, not the `class`
    /// keyword's line).
    pub(super) fn ho_reflect_class_loc(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let mut out = PhpArray::new();
        let Some(cid) = self.resolve_named_class_with_autoload(args)? else {
            // Zend's class table also holds traits: getFileName/getStartLine/
            // getEndLine on a trait name report its declaring unit, located
            // via its methods' op line tables (a trait is flattened into its
            // consumers and records no file — same approximation as the
            // first-method fallback for classes below).
            if let Some((file, start, end)) = self.trait_loc(args) {
                let _ = out.append(Zval::Str(PhpStr::new(file)));
                let _ = out.append(Zval::Long(i64::from(start)));
                let _ = out.append(Zval::Long(i64::from(end)));
            } else {
                let _ = out.append(Zval::Bool(false));
                let _ = out.append(Zval::Long(0));
                let _ = out.append(Zval::Long(0));
            }
            return Ok(Zval::Array(Rc::new(out)));
        };
        let c = &self.classes[cid];
        // Prefer the declaring unit recorded on the class itself; older paths
        // derived it from the first method, kept as fallback for classes whose
        // `file` is empty (e.g. synthesized ones).
        let file: Option<&[u8]> = Some(&c.file[..])
            .filter(|f| !f.is_empty())
            .or_else(|| c.methods.first().map(|m| &m.func.file[..]))
            .or_else(|| c.prop_init.as_ref().map(|f| &f.file[..]));
        match file {
            Some(f) if f != b"prelude" => {
                let _ = out.append(Zval::Str(PhpStr::new(f.to_vec())));
                // getStartLine is the `class` keyword's line; getEndLine the closing
                // `}` line, both recorded from the source span. Fall back to the
                // method op-line span for a class compiled before this was tracked.
                let start = c.line;
                let end = if c.end_line > 0 {
                    c.end_line
                } else {
                    let mut e = 0u32;
                    for m in c.methods.iter().filter(|m| m.func.file[..] == f[..]) {
                        for &l in m.func.lines.iter() {
                            e = e.max(l);
                        }
                    }
                    e.max(start)
                };
                let _ = out.append(Zval::Long(i64::from(start)));
                let _ = out.append(Zval::Long(i64::from(end)));
            }
            _ => {
                let _ = out.append(Zval::Bool(false));
                let _ = out.append(Zval::Long(0));
                let _ = out.append(Zval::Long(0));
            }
        }
        Ok(Zval::Array(Rc::new(out)))
    }
    /// `__reflect_class_real_name(name) -> string|false`: the CANONICAL declared
    /// name of a class (class names resolve case-insensitively, but the reflected
    /// `ReflectionClass::$name` must carry the real casing, not the argument's).
    /// `false` when the class does not exist. Lets the prelude normalize a
    /// `new ReflectionClass('MY\CLASS')` name back to `My\Class`
    /// (Doctrine ClassMetadata::initializeReflection: ClassMetadataTest::testClassCaseSensitivity).
    pub(super) fn ho_reflect_class_real_name(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        match self.resolve_named_class_with_autoload(args)? {
            Some(cid) => Ok(Zval::Str(PhpStr::new(self.classes[cid].name.to_vec()))),
            // A trait name reflects too (Zend single class table): report its
            // declared casing.
            None => Ok(match self.named_trait(args) {
                Some(name) => Zval::Str(PhpStr::new(name)),
                None => Zval::Bool(false),
            }),
        }
    }

    /// The real (as-declared) name of the trait named by `args[0]`, matched
    /// case-insensitively on the fully-qualified name; `None` for non-traits.
    fn named_trait(&mut self, args: &[Zval]) -> Option<Vec<u8>> {
        let a = args.first()?;
        let raw = convert::to_zstr_cast(&a.deref_clone(), &mut self.diags);
        let b = raw.as_bytes();
        let want = b.strip_prefix(b"\\").unwrap_or(b).to_vec();
        self.seed_traits
            .iter()
            .map(|(_, t)| t)
            .find(|t| t.name.eq_ignore_ascii_case(&want))
            .map(|t| t.name.to_vec())
    }

    /// The declaring file and approximate line span of the trait named by
    /// `args[0]`, from its methods' op line tables (`None` for an unknown name,
    /// a method-less trait, or a prelude one).
    fn trait_loc(&mut self, args: &[Zval]) -> Option<(Vec<u8>, u32, u32)> {
        let a = args.first()?;
        let raw = convert::to_zstr_cast(&a.deref_clone(), &mut self.diags);
        let b = raw.as_bytes();
        let want = b.strip_prefix(b"\\").unwrap_or(b).to_vec();
        let t = self
            .seed_traits
            .iter()
            .map(|(_, t)| t)
            .find(|t| t.name.eq_ignore_ascii_case(&want))?;
        if !t.at.0.is_empty() && &t.at.0[..] != b"prelude" { return Some((t.at.0.to_vec(), t.at.1, t.at.2)); } // (lot 50) the declaration itself
        let file = t.methods.first().map(|m| m.decl.file.to_vec())?;
        if file == b"prelude" {
            return None;
        }
        let (mut start, mut end) = (u32::MAX, 0u32);
        for m in t.methods.iter().filter(|m| m.decl.file[..] == file[..]) {
            start = start.min(m.decl.line);
            end = end.max(m.decl.end_line.max(m.decl.line));
        }
        if start == u32::MAX {
            (start, end) = (0, 0);
        }
        Some((file, start, end))
    }
    /// `__reflect_ref_id(array, key) -> string|false`: the identity of the
    /// reference an array element holds, or `false` when the element is not a
    /// reference (or the key/argument is invalid). Two elements that alias the same
    /// reference report the same id — the contract `ReflectionReference::getId()`
    /// relies on (Symfony var-exporter / deepclone reference tracking). The id is
    /// the reference cell's address rendered as text; only equality is meaningful.
    pub(super) fn ho_reflect_ref_id(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(Zval::Array(a)) = args.first() else {
            return Ok(Zval::Bool(false));
        };
        let Some(key) = args.get(1).and_then(arrays::coerce_key_silent) else {
            return Ok(Zval::Bool(false));
        };
        match a.get(&key) {
            Some(Zval::Ref(cell)) => {
                let id = format!("{:p}", Rc::as_ptr(cell));
                Ok(Zval::Str(PhpStr::new(id.into_bytes())))
            }
            _ => Ok(Zval::Bool(false)),
        }
    }
    /// `__reflect_gen_info(gen) -> [line, file|false, this, funcName]`: the state of
    /// a `Generator`'s suspended frame, backing `ReflectionGenerator`. A running or
    /// finished generator (no parked frame) reports line 0 / file false / this null.
    pub(super) fn ho_reflect_gen_info(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let g = match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Generator(g)) => g,
            _ => return Ok(Zval::Bool(false)),
        };
        let (id, func_name, is_done, not_started) = {
            let b = g.borrow();
            (b.id, b.func_name.clone(), matches!(b.status, GenStatus::Done), matches!(b.status, GenStatus::NotStarted))
        };
        let mut out = PhpArray::new();
        match self.generators.get(&id) {
            Some(frame) => {
                let line = if not_started && frame.func.line > 0 { frame.func.line } else { frame.func.lines.get(frame.ip).copied().unwrap_or(0) }; // (lot 80) before the first resume: the declaration line
                out.insert(Key::Int(0), Zval::Long(i64::from(line)));
                out.insert(Key::Int(1), Zval::Str(PhpStr::new(frame.func.file.to_vec())));
                out.insert(Key::Int(2), frame.this.clone().unwrap_or(Zval::Null));
            }
            None => {
                out.insert(Key::Int(0), Zval::Long(0));
                out.insert(Key::Int(1), Zval::Bool(false));
                out.insert(Key::Int(2), Zval::Null);
            }
        }
        // (The dump name carries the class: reflection wants the bare function name.)
        let bare = func_name.iter().position(|&c| c == b'{').or_else(|| func_name.windows(2).rposition(|w| w == b"::").map(|i| i + 2)).unwrap_or(0);
        out.insert(Key::Int(3), Zval::Str(PhpStr::new(func_name[bare..].to_vec())));
        out.insert(Key::Int(4), Zval::Bool(is_done));
        Ok(Zval::Array(Rc::new(out)))
    }
    /// `__reflect_fiber_info(fiber) -> [line, file|false, callable]`: the suspended
    /// frame of a `Fiber` and the callable it was constructed with, backing
    /// `ReflectionFiber`. A not-started / finished fiber reports line 0 / file false.
    pub(super) fn ho_reflect_fiber_info(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let obj = match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Object(o)) => o,
            _ => return Ok(Zval::Bool(false)),
        };
        let (id, cid) = {
            let b = obj.borrow();
            (b.id, b.class_id as usize)
        };
        let key = self.host_prop_key(cid, b"callable");
        let callable = obj.borrow().props.get(key.as_slice()).cloned().unwrap_or(Zval::Null);
        let mut out = PhpArray::new();
        match self.fibers.get(&id).and_then(|s| s.parked.last()) {
            Some(frame) => {
                let line = frame.func.lines.get(frame.ip).copied().unwrap_or(0);
                out.insert(Key::Int(0), Zval::Long(i64::from(line)));
                out.insert(Key::Int(1), Zval::Str(PhpStr::new(frame.func.file.to_vec())));
            }
            None => {
                out.insert(Key::Int(0), Zval::Long(0));
                out.insert(Key::Int(1), Zval::Bool(false));
            }
        }
        out.insert(Key::Int(2), callable);
        Ok(Zval::Array(Rc::new(out)))
    }
    /// `__reflect_class_doc(name) -> string|false`: the class declaration's
    /// retained `/** ... */` doc comment (ReflectionClass::getDocComment), false
    /// for none / an unknown class / a prelude ("internal") class.
    pub(super) fn ho_reflect_class_doc(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(cid) = self.resolve_named_class_with_autoload(&args)? else {
            return Ok(Zval::Bool(false));
        };
        let c = &self.classes[cid];
        Ok(match (&c.doc, &c.file[..]) {
            (Some(d), f) if f != b"prelude" => Zval::Str(PhpStr::new(d.to_vec())),
            _ => Zval::Bool(false),
        })
    }
}

/// The descriptor of a magic-trampoline closure (`Closure::fromCallable` on a
/// `__call`/`__callStatic`-served name): Zend reports the bare requested name,
/// the one variadic `mixed ...$arguments` of the trampoline and no source location (internal-like function).
fn magic_trampoline_descriptor(name: &[u8], variadic: bool) -> php_types::PhpArray {
    let mut d = php_types::PhpArray::new();
    let mut put = |k: &[u8], v: Zval| {
        d.insert(Key::Str(PhpStr::new(k.to_vec())), v);
    };
    put(b"name", Zval::Str(PhpStr::new(name.to_vec())));
    put(b"returnType", Zval::Bool(false));
    let arr = |items: &[(&[u8], Zval)]| {
        let mut a = php_types::PhpArray::new();
        for (k, v) in items {
            a.insert(Key::Str(PhpStr::new(k.to_vec())), v.clone());
        }
        Zval::Array(Rc::new(a))
    };
    let s = |b: &[u8]| Zval::Str(PhpStr::new(b.to_vec()));
    let (t, f) = (Zval::Bool(true), Zval::Bool(false));
    let mixed = arr(&[(b"name", s(b"mixed")), (b"builtin", t.clone()), (b"nullable", t.clone())]);
    let param = arr(&[
        (b"name", s(b"arguments")),
        (b"position", Zval::Long(0)),
        (b"optional", t.clone()),
        (b"variadic", t),
        (b"byref", f.clone()),
        (b"type", mixed),
        (b"hasDefault", f.clone()),
        (b"default", Zval::Null),
        (b"defaultError", f.clone()),
        (b"defaultConstant", f.clone()),
        (b"promoted", f),
        (b"declClass", s(b"")),
        (b"declFunc", s(name)),
    ]);
    // (only the `f(...)` syntax shows the variadic: `Closure::fromCallable` reports no parameter)
    let mut params = php_types::PhpArray::new();
    if variadic {
        let _ = params.append(param);
    }
    put(b"params", Zval::Array(Rc::new(params)));
    put(b"doc", Zval::Bool(false));
    put(b"isGenerator", Zval::Bool(false));
    put(b"byRef", Zval::Bool(false));
    put(b"file", Zval::Bool(false));
    put(b"startLine", Zval::Bool(false));
    put(b"endLine", Zval::Bool(false));
    d
}
