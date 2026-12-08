//! Calling a closure value with named arguments (string keys of a spread
//! `$f(...$a)` or of `call_user_func_array`'s array, PHP 8.1): bind by name
//! like a named function call, so an unknown name is the catchable
//! "Unknown named parameter" and a variadic collects it. Split out of vm/mod.rs.
use super::*;

impl<'m> Vm<'m> {
    /// `invoke_value` plus named arguments. Anonymous closures and
    /// function-name closures bind by name; other callables keep the
    /// positional path (names dropped), as before.
    pub(super) fn invoke_value_named(
        &mut self,
        callee: Zval,
        args: Vec<Zval>,
        named: Vec<(Box<[u8]>, Zval)>,
    ) -> Result<(), PhpError> {
        if named.is_empty() {
            return self.invoke_value(callee, args);
        }
        match callee.deref_clone() {
            Zval::Closure(cl) => match &cl.named {
                None => self.push_closure_frame_named(&cl, args, named),
                Some(n) if !n.as_bytes().windows(2).any(|w| w == b"::") => {
                    let n = n.as_bytes().to_vec();
                    self.invoke_named_with_names(&n, args, named)
                }
                // A method's first-class callable (`$o->m(...)`, `K::s(...)`).
                Some(n) => {
                    let b = n.as_bytes();
                    let pos = b.windows(2).position(|w| w == b"::").unwrap_or(0);
                    let (m, top) = (b[pos + 2..].to_vec(), self.frames.len() - 1);
                    // The callable carries its creation scope (a private method stays
                    // callable): dispatch with it as the caller's, restored at once
                    // (dispatch only pushes the callee frame).
                    let saved = self.frames[top].class;
                    if cl.scope.is_some() { self.frames[top].class = cl.scope; }
                    let r = match &cl.bound_this {
                        Some(this) => self.dispatch_instance_call_named(top, this.clone(), &m, args, named, false),
                        None => match self.resolve_dynamic_class(&Zval::Str(PhpStr::new(b[..pos].to_vec()))) {
                            Ok(cid) => self.dispatch_static_call(top, cid, &m, false, args, named, None),
                            Err(e) => Err(e),
                        },
                    };
                    self.frames[top].class = saved;
                    r
                }
            },
            Zval::Str(s) => match s.as_bytes().windows(2).position(|w| w == b"::") {
                None => self.invoke_named_with_names(s.as_bytes(), args, named),
                Some(pos) => {
                    let cid = self.resolve_dynamic_class(&Zval::Str(PhpStr::new(s.as_bytes()[..pos].to_vec())))?;
                    let top = self.frames.len() - 1;
                    self.dispatch_static_call(top, cid, &s.as_bytes()[pos + 2..], false, args, named, None)
                }
            },
            // `[target, method]`: an instance call on an object, else static.
            Zval::Array(a) if a.len() == 2 => {
                let el: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
                let Zval::Str(m) = &el[1] else { return self.invoke_value(callee, args) };
                let top = self.frames.len() - 1;
                if matches!(el[0], Zval::Object(_)) {
                    return self.dispatch_instance_call_named(top, el[0].clone(), m.as_bytes(), args, named, false);
                }
                let cid = self.resolve_dynamic_class(&el[0])?;
                self.dispatch_static_call(top, cid, m.as_bytes(), false, args, named, None)
            }
            _ => self.invoke_value(callee, args),
        }
    }

    /// [`Self::push_closure_frame`] with the arguments bound by name.
    fn push_closure_frame_named(
        &mut self,
        cl: &Rc<Closure>,
        args: Vec<Zval>,
        named: Vec<(Box<[u8]>, Zval)>,
    ) -> Result<(), PhpError> {
        let m = self.modules.get(cl.module_id).copied().unwrap_or(self.module);
        let Some(callee) = m.closures.get(cl.fn_idx) else {
            return Err(PhpError::Error("closure is not callable in this context".to_string()));
        };
        let mut frame = build_named_frame(callee, m, &String::from_utf8_lossy(&callee.name), args, named)?;
        frame.ext_mut().closure_id = Some(cl.id); frame.ext_mut().closure = Some(Rc::downgrade(cl));
        for (slot, val) in &cl.captures {
            frame.slots[*slot as usize] = val.clone();
        }
        frame.this = cl.bound_this.clone();
        frame.class = cl.scope;
        frame.static_class = cl.lsb.or_else(|| cl.bound_this.as_ref().and_then(object_class_id)).or(cl.scope);
        self.enter_callee(frame)
    }

    /// `call_user_func_array` with string keys: bind them by name, else `None`
    /// (the positional path, which keeps by-reference elements).
    pub(super) fn cufa_named(&mut self, callee: &Zval, arr: &Zval) -> Result<Option<Zval>, PhpError> {
        let Zval::Array(a) = arr.deref_clone() else { return Ok(None) };
        if !a.iter().any(|(k, _)| matches!(k, Key::Str(_))) {
            return Ok(None);
        }
        let (args, named) = split_args_from_array_value(Zval::Array(a));
        let baseline = self.frames.len();
        let entered = self.invoke_value_named(callee.clone(), args, named);
        self.host_weak = false;
        entered?;
        if self.frames.len() == baseline {
            return Ok(Some(self.frames[baseline - 1].stack.pop().expect("host callable result on the caller stack")));
        }
        self.drive_to_return(baseline).map(Some)
    }

    /// Runtime twin of the compile-time named->positional rewrite for builtins
    /// with a known signature (`compile::builtin_param_names`): `None` when the
    /// builtin is not in the table or a hole would need its default value.
    pub(super) fn builtin_named_positional(name: &[u8], args: Vec<Zval>, named: &[(Box<[u8]>, Zval)]) -> Result<Option<Vec<Zval>>, PhpError> {
        let Some(pnames) = crate::compile::builtin_param_names(name.strip_prefix(b"\\").unwrap_or(name)) else { return Ok(None) };
        let mut slots: Vec<Option<Zval>> = args.into_iter().map(Some).collect();
        for (n, v) in named {
            let Some(j) = pnames.iter().position(|p| p[..] == n[..]) else {
                if crate::compile::builtin_is_variadic(name.strip_prefix(b"\\").unwrap_or(name)) {
                    return Err(PhpError::ArgumentCountError(format!("{}() does not accept unknown named parameters", String::from_utf8_lossy(name))));
                }
                return Err(unknown_named_param(std::slice::from_ref(&(n.clone(), v.clone()))));
            };
            if slots.get(j).is_some_and(|s| s.is_some()) {
                return Err(PhpError::Error(format!("Named parameter ${} overwrites previous argument", String::from_utf8_lossy(n))));
            }
            if slots.len() <= j { slots.resize(j + 1, None); }
            slots[j] = Some(v.clone());
        }
        Ok(if slots.iter().all(Option::is_some) { Some(slots.into_iter().flatten().collect()) } else { None })
    }
}
