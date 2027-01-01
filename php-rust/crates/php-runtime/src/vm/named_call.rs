//! S-195 — named arguments through a runtime callable.
//!
//! `call_user_func_array($f, ['b' => 1])` and a spread on a dynamic call
//! (`$f(...['b' => 1])`) used to drop the string keys and bind by position.
//! PHP binds a string key as a named argument on every callable shape; this
//! module carries the names down to [`build_named_frame`], the binder direct
//! named calls already use. With no string key every entry point falls back to
//! the positional path it replaced, unchanged.

use super::calls::{args_from_array_value, dup_named, pos_after_named, DUP_NAME, HOLE_AT_CALL, HOLE_GAP, POS_AFTER_NAMED, POS_ORDER};
use super::*;

/// Named arguments in source order.
pub(super) type Named = Vec<(Box<[u8]>, Zval)>;

/// The key a generator yields into an unpacking (`[...$g]`, `f(...$g)`): only int and string are allowed.
fn spread_key(k: &Zval) -> Option<Key> {
    matches!(k.deref_clone(), Zval::Long(_) | Zval::Str(_)).then(|| coerce_key_silent(k).unwrap_or(Key::Int(0)))
}

impl<'m> Vm<'m> {
    /// The key `k` of generator `rc` inside an unpacking. A refused key ends the walk: the error is thrown at the
    /// `yield` the generator is parked on, so its `finally` blocks run as when Zend destroys it, and what they throw
    /// wins.
    pub(super) fn spread_key_of(&mut self, rc: &Rc<RefCell<GenState>>, k: &Zval, args: bool) -> Result<Key, PhpError> {
        if let Some(key) = spread_key(k) { return Ok(key); }
        let err = || PhpError::Error(format!("Keys must be of type int|string during {} unpacking", if args { "argument" } else { "array" }));
        self.gen_throw(rc, err())?;
        Err(err())
    }

    /// The pairs of an argument unpacking `f(...$src)`: [`Vm::spread_pairs`], but a generator's keys are judged.
    pub(super) fn spread_args(&mut self, src: Zval) -> Result<Vec<(Key, Zval)>, PhpError> {
        let Zval::Generator(rc) = src.deref_clone() else { return self.spread_pairs(src) };
        let _h = self.iter_handle(&src);
        let mut out = Vec::new();
        self.gen_rewind(&rc)?;
        loop {
            let (k, v, done) = {
                let g = rc.borrow();
                (g.cur_key.clone(), g.cur_val.clone(), matches!(g.status, GenStatus::Done))
            };
            if done {
                return Ok(out);
            }
            out.push((self.spread_key_of(&rc, &k, true)?, v));
            self.resume_generator(&rc, Zval::Null)?;
        }
    }
}

/// Split a spread array for a dynamic call: values as [`args_from_array_value`]
/// yields them, string-keyed ones apart as named arguments. An integer key
/// after a string key (a later spread) stays in order, as [`POS_AFTER_NAMED`].
pub(super) fn split_spread(v: Zval) -> (Vec<Zval>, Named) {
    if !spread_has_names(&v) {
        return (args_from_array_value(v), Vec::new()); // the common spread: no clone, no second pass
    }
    split_spread_named(v)
}

/// Whether a spread array carries a string key (a named argument).
#[inline]
pub(super) fn spread_has_names(v: &Zval) -> bool {
    let names = |z: &Zval| matches!(z, Zval::Array(a) if a.iter().any(|(k, _)| matches!(k, Key::Str(_))));
    match v { Zval::Ref(r) => names(&r.borrow()), z => names(z) }
}

#[cold]
#[inline(never)]
fn split_spread_named(v: Zval) -> (Vec<Zval>, Named) {
    match v.deref_clone() {
        Zval::Array(a) => {
            let (mut pos, mut named) = (Vec::new(), Vec::new());
            for (k, v) in a.iter() {
                match k {
                    Key::Int(_) if named.is_empty() => pos.push(v.clone()),
                    Key::Int(_) => named.push((POS_AFTER_NAMED.into(), v.clone())),
                    Key::Str(s) => named.push((cut_dup(s.as_bytes()).to_vec().into_boxed_slice(), v.clone())),
                }
            }
            (pos, named)
        }
        other => (args_from_array_value(other), Vec::new()),
    }
}

impl<'m> Vm<'m> {
    /// `Op::CallValueArgs` when the spread carries names: the callee sits beneath the array just popped.
    #[cold]
    #[inline(never)]
    pub(super) fn call_value_spread_named(&mut self, top: usize, argsval: Zval) -> Result<(), PhpError> {
        let (args, named) = split_spread_named(argsval);
        let callee = self.frames[top].stack.pop().expect("CallValueArgs callee");
        let baseline = self.frames.len();
        let r = self.invoke_value_named(callee, args, named);
        r.and(self.named_dyn_fixup(baseline))
    }

    /// [`Self::invoke_value`] with named arguments.
    pub(super) fn invoke_value_named(&mut self, callee: Zval, args: Vec<Zval>, named: Named) -> Result<(), PhpError> {
        if named.is_empty() {
            return self.invoke_value(callee, args);
        }
        if self.prelude_unknown_name(&callee, &named) {
            // A function written in PHP inside the prelude does not always carry PHP's parameter
            // names: a name it lacks is not refused, the values go in array order (as before S-195).
            let (mut args, named) = self.settled(args, named)?;
            magic_named_check(&named)?;
            // (S-195 lot 20: when the stub table knows the function, the names are judged against it — a name PHP
            // does not have either is «Unknown named parameter», the others are laid out in PHP's order.)
            let laid = match &callee { Zval::Str(n) => self.named_layout(n.as_bytes(), &args, &named, true)?, _ => None };
            match laid { Some(l) => args = l, None => args.extend(named.into_iter().map(|(_, v)| v)) }
            return self.invoke_value(callee, args);
        }
        let top = self.frames.len() - 1;
        match callee {
            Zval::Closure(cl) => match &cl.named {
                None => {
                    let m = self.modules.get(cl.module_id).copied().unwrap_or(self.module);
                    let Some(f) = m.closures.get(cl.fn_idx) else {
                        return Err(PhpError::Error("closure is not callable in this context".to_string()));
                    };
                    let qn = String::from_utf8_lossy(&f.name).into_owned();
                    let mut frame = self.named_frame(f, m, &qn, args, named)?;
                    (frame.ext_mut().closure_id, frame.ext_mut().closure_hold) = (Some(cl.id), Some(Rc::clone(&cl)));
                    for (slot, val) in &cl.captures {
                        frame.slots[*slot as usize] = val.clone();
                    }
                    frame.this = cl.bound_this.clone();
                    frame.class = cl.scope;
                    frame.static_class = cl.lsb.or_else(|| cl.bound_this.as_ref().and_then(object_class_id)).or(cl.scope);
                    self.enter_callee(frame)
                }
                Some(name) => {
                    let nb = name.as_bytes();
                    let Some(pos) = nb.windows(2).position(|w| w == b"::") else {
                        return self.invoke_fn_named(&nb.to_vec(), args, named);
                    };
                    // A method closure is pre-authorized: no visibility check.
                    let method = nb[pos + 2..].to_vec();
                    let this = cl.bound_this.clone().filter(|t| matches!(t, Zval::Object(_)));
                    let cid = match (&this, cl.lsb) {
                        (Some(t), _) => object_class_id(t).expect("bound method object"),
                        (None, Some(c)) => c,
                        (None, None) => self.resolve_dynamic_class(&Zval::Str(PhpStr::new(nb[..pos].to_vec())))?,
                    };
                    self.enter_authorized_named((cl.scope.unwrap_or(cid), cl.fn_idx), cid, this, &method, args, named)
                }
            },
            Zval::Str(ref s) => {
                let bytes = s.as_bytes();
                match bytes.windows(2).position(|w| w == b"::") {
                    Some(pos) => {
                        let cv = Zval::Str(PhpStr::new(bytes[..pos].to_vec())); let cid = match self.resolve_dynamic_class(&cv) { Ok(c) => c, Err(e) => self.trait_class(&cv, e)? };
                        self.dispatch_static_call(top, cid, &bytes[pos + 2..].to_vec(), false, args, named, None)
                    }
                    None => self.invoke_fn_named(&bytes.to_vec(), args, named),
                }
            }
            Zval::Array(ref a) => {
                let elems: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
                let method = match (elems.len(), elems.get(1)) {
                    (2, Some(Zval::Str(s))) => s.as_bytes().to_vec(),
                    _ => return Err(PhpError::Error("Value of type array is not callable".to_string())),
                };
                match &elems[0] {
                    Zval::Object(_) => self.dispatch_instance_call_named(top, elems[0].clone(), &method, args, named, false),
                    Zval::Str(_) => {
                        let cid = match self.resolve_dynamic_class(&elems[0]) { Ok(c) => c, Err(e) => self.trait_class(&elems[0], e)? };
                        self.dispatch_static_call(top, cid, &method, false, args, named, None)
                    }
                    c @ Zval::Closure(_) if Self::is_closure_invoke(c, &method) => self.invoke_value_named(c.clone(), args, named),
                    _ => Err(PhpError::Error("Value of type array is not callable".to_string())),
                }
            }
            Zval::Object(ref o) => {
                let cid = o.borrow().class_id as usize;
                if resolve_method_runtime(&self.classes, cid, b"__invoke").is_none() {
                    return Err(PhpError::Error(format!(
                        "Object of type {} is not callable",
                        String::from_utf8_lossy(&self.classes[cid].name)
                    )));
                }
                self.dispatch_instance_call_named(top, callee.clone(), b"__invoke", args, named, false)
            }
            Zval::Ref(rc) => {
                let inner = rc.borrow().clone();
                self.invoke_value_named(inner, args, named)
            }
            other => Err(PhpError::Error(format!("Value of type {} is not callable", other.type_name_for_error()))),
        }
    }

    /// The function behind a callable value, for the shapes [`Self::invoke_value`] resolves to PHP code.
    pub(super) fn callee_func(&self, callee: &Zval) -> Option<&Func> {
        let method = |cid: usize, m: &[u8]| resolve_method_runtime(&self.classes, cid, m).map(|(d, i)| &self.classes[d].methods[i].func);
        let class = |n: &[u8]| self.class_index.get(LcKey::new(n.strip_prefix(b"\\").unwrap_or(n)).as_slice()).copied();
        let function = |n: &[u8]| -> Option<&Func> {
            let n = n.strip_prefix(b"\\").unwrap_or(n);
            match self.module.find_fn_ci(n) {
                Some(i) => Some(&self.module.functions[i]),
                None => self.linked_functions.get(LcKey::new(n).as_slice()).map(|&(m, i)| &*m.functions[i]),
            }
        };
        let by_name = |b: &[u8], this: Option<usize>| match b.windows(2).position(|w| w == b"::") {
            Some(p) => this.or_else(|| class(&b[..p])).and_then(|cid| method(cid, &b[p + 2..])),
            None => function(b),
        };
        match callee {
            Zval::Ref(c) => {
                let inner = c.borrow().clone();
                self.callee_func(&inner)
            }
            Zval::Closure(cl) => match &cl.named {
                Some(_) if cl.fn_idx > 0 => None, // a trampoline (S-195)
                Some(name) => by_name(name.as_bytes(), cl.scope.or_else(|| cl.bound_this.as_ref().and_then(object_class_id))),
                None => self.modules.get(cl.module_id).copied().unwrap_or(self.module).closures.get(cl.fn_idx),
            },
            Zval::Str(s) => by_name(s.as_bytes(), None),
            Zval::Array(a) => {
                let e: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
                match (e.first(), e.get(1)) {
                    (Some(Zval::Object(o)), Some(Zval::Str(m))) if e.len() == 2 => method(o.borrow().class_id as usize, m.as_bytes()),
                    (Some(Zval::Str(c)), Some(Zval::Str(m))) if e.len() == 2 => class(c.as_bytes()).and_then(|cid| method(cid, m.as_bytes())),
                    (Some(c @ Zval::Closure(_)), Some(Zval::Str(m))) if e.len() == 2 && Self::is_closure_invoke(c, m.as_bytes()) => self.callee_func(c),
                    _ => None,
                }
            }
            Zval::Object(o) => method(o.borrow().class_id as usize, b"__invoke"),
            _ => None,
        }
    }

    /// Whether `callee` resolves to a prelude function or method that lacks one of the names (and has no variadic to collect it).
    fn prelude_unknown_name(&self, callee: &Zval, named: &Named) -> bool {
        self.callee_func(callee).is_some_and(|f| {
            let fixed = f.variadic_slot.map_or(f.n_params as usize, |s| s as usize);
            f.file.as_ref() == b"prelude" && f.variadic_slot.is_none() && named.iter().any(|(n, _)| &n[..] != POS_AFTER_NAMED && &n[..] != POS_ORDER && !f.param_names[..fixed].iter().any(|pn| pn[..] == n[..]))
        })
    }

    /// A generator's body does not run at the call, so its `CheckArity` would only speak at the first resume: a call
    /// with too few arguments is entered as a plain frame instead, and the body raises at the call like any function.
    pub(super) fn generator_short(&self, func: &Func) -> bool {
        let argc = self.frames[self.frames.len() - 1].argc;
        argc < func.n_params as u32 && func.ops.iter().any(|op| matches!(op, Op::CheckArity { required, .. } if argc < *required))
    }

    /// The parked "Argument #N not passed" of the frame at `top`, with its true argument count back for the trace.
    #[cold]
    pub(super) fn raise_named_hole(&mut self, top: usize) -> PhpError {
        let (bits, msg) = self.frames[top].ext_mut().named_hole.take().expect("a frame with a parked hole");
        self.frames[top].argc = bits & !(HOLE_AT_CALL | HOLE_GAP);
        let Some(cid) = self.class_index.get(&b"argumentcounterror"[..]).copied() else { return PhpError::ArgumentCountError(msg.into()) };
        // Made HERE, while the callee's frame is the top one (a call through a host function unwinds it before the error
        // reaches a `catch`). A function of the prelude stands for an internal one: Zend locates its error at the call.
        // `HOLE_AT_CALL`: the refusal of the call itself, as before S-195 — the caller's line, no callee in the trace.
        let made = if bits & HOLE_AT_CALL != 0 && top > 0 && top + 1 == self.frames.len() {
            let callee = self.frames.pop().expect("the callee's frame");
            let made = self.synthesize_throwable_at(cid, &msg, None);
            self.frames.push(callee);
            made
        } else {
            let loc = (top > 0 && self.frames[top].func.file.as_ref() == b"prelude").then(|| self.diagnostic_site(0));
            self.synthesize_throwable_at(cid, &msg, loc)
        };
        match made {
            Ok(v) => PhpError::Thrown(v),
            Err(_) => PhpError::ArgumentCountError(msg.into()),
        }
    }

    /// (lot 95) `ReflectionMethod::invokeArgs()` refuses an abstract method before it counts its arguments.
    #[cold]
    fn abstract_invoke(&mut self) -> Option<PhpError> {
        let this = deref_object(self.frames.last()?.this.as_ref()?)?;
        let (info, cls, name) = { let b = this.borrow(); (b.props.get(b"__info")?.deref_clone(), b.props.get(b"__cls")?.deref_clone(), b.props.get(b"name")?.deref_clone()) };
        let Zval::Array(a) = info else { return None };
        if !matches!(a.get(&Key::Str(PhpStr::new(b"abstract".to_vec()))).map(|v| v.deref_clone()), Some(Zval::Bool(true))) { return None; }
        let text = |v: &Zval| if let Zval::Str(s) = v { String::from_utf8_lossy(s.as_bytes()).into_owned() } else { String::new() };
        let msg = format!("Trying to invoke abstract method {}::{}()", text(&cls), text(&name));
        let cid = self.class_index.get(&b"reflectionexception"[..]).copied()?;
        self.synthesize_throwable_at(cid, &msg, None).ok().map(PhpError::Thrown)
    }

    /// `Op::CheckArity`'s "Too few arguments", made while the callee's frame is the top one like the hole above: through a
    /// host function (`call_user_func_array`, a callback) it keeps the callee's line and frame.
    #[cold]
    #[inline(never)]
    pub(super) fn too_few(&mut self, msg: String) -> PhpError {
        if msg.starts_with("ReflectionMethod::invokeArgs()") { if let Some(e) = self.abstract_invoke() { return e; } }
        if self.frames.last().is_none_or(|f| f.func.file.as_ref() == b"prelude") { return PhpError::ArgumentCountError(msg); } // a prelude function stands for an internal one: located by the unwind, as before
        let Some(cid) = self.class_index.get(&b"argumentcounterror"[..]).copied() else { return PhpError::ArgumentCountError(msg) };
        match self.synthesize_throwable_at(cid, &msg, None) {
            Ok(v) => PhpError::Thrown(v),
            Err(_) => PhpError::ArgumentCountError(msg),
        }
    }

    /// After a DYNAMIC named call bound its arguments: the frame it entered (above `baseline`) loses the marks of a
    /// direct call's refusal — its hole speaks in the callee, its trailing gap is the body's "Too few arguments".
    pub(super) fn named_dyn_fixup(&mut self, baseline: usize) -> Result<(), PhpError> {
        if self.frames.len() <= baseline { return Ok(()); }
        let f = self.frames.last_mut().expect("a frame above the baseline");
        if !f.ext().is_some_and(|e| e.named_hole.as_ref().is_some_and(|h| h.0 & HOLE_AT_CALL != 0)) { return Ok(()); }
        let hole = &mut f.ext_mut().named_hole;
        let bits = hole.as_ref().map_or(0, |h| h.0);
        if bits & HOLE_GAP != 0 {
            *hole = None;
            f.argc = bits & !(HOLE_AT_CALL | HOLE_GAP);
            // The parked gap made `enter_callee` skip the argument checks: enter again, as an ordinary short call.
            let frame = self.frames.pop().expect("the frame just entered");
            return self.enter_callee(frame);
        } else if let Some(h) = hole.as_mut() {
            h.0 = bits & !HOLE_AT_CALL;
        }
        Ok(())
    }

    /// A function name with named arguments: a user function binds by name; a
    /// builtin whose parameter names are known is reordered to positional.
    fn invoke_fn_named(&mut self, written: &[u8], args: Vec<Zval>, named: Named) -> Result<(), PhpError> {
        let name = written.strip_prefix(b"\\").unwrap_or(written);
        let user = match self.module.find_fn_ci(name) {
            Some(idx) => Some((self.module, idx)),
            None => self.linked_functions.get(LcKey::new(name).as_slice()).copied(),
        };
        if let Some((fmod, idx)) = user {
            let f = &fmod.functions[idx];
            let qn = String::from_utf8_lossy(&f.name).into_owned();
            let frame = self.named_frame(f, fmod, &qn, args, named)?;
            return self.enter_callee(frame);
        }
        // BUG(port): a builtin the stub table cannot lay out (by-reference or variadic
        // parameters, a gap whose default the table does not carry) still receives
        // the named values in array order, unchecked.
        let (mut args, named) = self.settled(args, named)?;
        magic_named_check(&named)?; // S-195: a builtin too refuses a name given twice and a misplaced positional
        match self.named_layout(name, &args, &named, true)? {
            Some(laid) => args = laid,
            None => {
                self.zpp_off = true;
                args.extend(named.into_iter().map(|(_, v)| v));
            }
        }
        self.invoke_named(written, args)
    }

    /// S-195 p.98: `exit` / `die` reached as a FUNCTION (PHP 8.4: by name, as a callable value, as `exit(...)`).
    pub(super) fn ho_exit(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let top = self.frames.len() - 1;
        let code = match args.into_iter().next() {
            Some(v) => self.exit_status(v, top)?,
            None => 0,
        };
        Err(PhpError::Exit(code))
    }

    /// S-195 p.97: the function `f(...)` names. An unqualified name written in a namespace comes NUL-marked as
    /// `NS\f\0` and is decided here, as Zend does at run time: the namespaced function, else the global one.
    pub(super) fn fcc_name<'a>(&self, name: &'a [u8]) -> Result<&'a [u8], PhpError> {
        let Some(full) = name.strip_suffix(b"\0") else { return self.fcc_missing(name, false).map_or(Ok(name), Err) };
        let global = full.rsplit(|&b| b == b'\\').next().unwrap_or(full);
        if self.is_name_callable(full) { Ok(full) } else if self.is_name_callable(global) { Ok(global) } else { self.fcc_missing(full, false).map_or(Ok(full), Err) }
    }

    /// `clone` of a value that is no plain object (S-195 cure 80): a closure is copied — a new handle, the same
    /// captures (a reference stays shared), the `static` variables of its body at their current value; a generator
    /// is uncloneable; anything else is not an object.
    #[cold]
    #[inline(never)]
    pub(super) fn clone_non_object(&mut self, src: Zval) -> Result<Zval, PhpError> {
        match src {
            Zval::Closure(c) => {
                let id = self.next_id();
                self.closure_statics_copy(c.id, id);
                Ok(Zval::Closure(Rc::new(Closure {
                    fn_idx: c.fn_idx,
                    captures: c.captures.clone(),
                    named: c.named.clone(),
                    bound_this: c.bound_this.clone(),
                    id,
                    info: Rc::clone(&c.info),
                    module_id: c.module_id,
                    scope: c.scope,
                    is_static: c.is_static,
                    lsb: c.lsb,
                    walk: Default::default(),
                })))
            }
            Zval::Generator(_) => Err(PhpError::Error("Trying to clone an uncloneable object of class Generator".to_string())),
            other => Err(PhpError::TypeError(format!("clone(): Argument #1 ($object) must be of type object, {} given", other.type_name_for_error()))),
        }
    }

    /// S-195 p.97: a closure from a function NAME is refused where it is made when no such function exists — the Error
    /// of the `f(...)` syntax, the TypeError of a written-out `fromCallable`.
    pub(super) fn fcc_missing(&self, name: &[u8], explicit: bool) -> Option<PhpError> {
        if self.is_name_callable(name) {
            return None;
        }
        let n = String::from_utf8_lossy(name);
        Some(if explicit {
            PhpError::TypeError(format!("Failed to create closure from callable: function \"{n}\" not found or invalid function name"))
        } else {
            PhpError::Error(format!("Call to undefined function {n}()"))
        })
    }

    /// Build a `Closure` from a *method* callable — `[$obj, 'm']` (instance) or
    /// `['Class', 'm']` / `"Class::m"` (static) — as `Closure::fromCallable`
    /// accepts. Returns `None` (surfaced as the "not callable" error) when the
    /// class or method is unknown or the method is not accessible from
    /// `caller_class`; PHP checks accessibility once, at creation. The closure
    /// carries `Class::method` in `named` — its `::` marks a method callable for
    /// [`Self::invoke_value`], since a function name never contains `::` — and, for
    /// an instance callable, the bound object in `bound_this`.
    /// The class a callable value names (`"C::m"`, `['C', 'm']`) goes to the autoloaders when it is not loaded yet:
    /// a written-out `Closure::fromCallable` judges the callable only after that (S-195 lot 49).
    pub(super) fn callable_class_autoload(&mut self, v: &Zval) -> Result<(), PhpError> {
        let class: Option<Vec<u8>> = match v {
            Zval::Str(s) => s.as_bytes().windows(2).position(|w| w == b"::").filter(|&p| p > 0).map(|p| s.as_bytes()[..p].to_vec()),
            Zval::Array(a) if a.len() == 2 => match a.get(&Key::Int(0)).map(|z| z.deref_clone()) { Some(Zval::Str(c)) => Some(c.as_bytes().to_vec()), _ => None },
            _ => None,
        };
        if let Some(c) = class {
            let lc = c.strip_prefix(b"\\").unwrap_or(&c).to_ascii_lowercase();
            if !self.class_index.contains_key(&lc[..]) && !["self", "parent", "static"].iter().any(|w| lc == w.as_bytes()) {
                if self.resolve_class_autoload(&c)?.is_none() { self.trait_shadow(&c); }
            }
        }
        Ok(())
    }

    pub(super) fn make_method_closure(
        &mut self,
        target: &Zval,
        method: &[u8],
        caller_class: Option<usize>, (explicit, ctx_for, fwd): (bool, u8, Option<usize>), // `ctx_for`: 0 no `$this` of the frame, 1 not for a trampoline, 2 always
    ) -> Result<Zval, Option<PhpError>> {
        let (cid, mut bound): (usize, Option<Zval>) = match target {
            Zval::Object(o) => (o.borrow().class_id as usize, Some(target.clone())),
            Zval::Str(s) => {
                let b = s.as_bytes();
                let lc = b.strip_prefix(b"\\").unwrap_or(b).to_ascii_lowercase();
                if explicit { self.scope_word_note(b); } // (the `'self::m'(...)` syntax reads no scope word, as a direct call)
                // S-195 lot 49: a class not loaded yet goes to the autoloaders first; still unknown, the `f(...)` syntax says so.
                if !self.class_index.contains_key(&lc[..]) && !["self", "parent", "static"].iter().any(|w| lc == w.as_bytes()) {
                    self.resolve_class_autoload(b).map_err(Some)?;
                }
                let missing = || (!explicit).then(|| PhpError::Error(format!("Class \"{}\" not found", String::from_utf8_lossy(b.strip_prefix(b"\\").unwrap_or(b)))));
                let known = self.scope_word_class(b).filter(|_| explicit).or_else(|| self.class_index.get(&lc[..]).copied());
                // S-195 lot 50: a trait's own name reaches its entry (the `T::m(...)` syntax with Zend's notice).
                let known = match known { Some(c) => Some(c), None => self.trait_fcc(b, method, explicit).map_err(Some)? };
                (known.ok_or_else(missing)?, None)
            }
            // S-195 lot 49: `$closure->__invoke(...)` is the closure itself; any other name is not a method of Closure.
            Zval::Closure(_) if method.eq_ignore_ascii_case(b"__invoke") => return Ok(target.clone()),
            Zval::Closure(_) if !["bind", "bindto", "call", "fromcallable"].iter().any(|k| method.eq_ignore_ascii_case(k.as_bytes())) => {
                return Err(Some(PhpError::Error(format!("Call to undefined method Closure::{}()", String::from_utf8_lossy(method)))));
            }
            Zval::Generator(_) => return self.gen_method_closure(target, method, explicit).map_err(Some), // (lot 88)
            _ => return Err(None),
        };
        let fwd = fwd.or_else(|| matches!(target, Zval::Str(s) if explicit && self.scope_word_class(s.as_bytes()).is_some()).then(|| self.scope_word_class(b"static")).flatten());
        // S-195: on an object, a private method of the creating scope comes before the one the object's class shows.
        let own = caller_class.filter(|&cc| bound.is_some() && cc != cid && super::oop::class_is_a(&self.classes, cid, cc)).and_then(|cc| {
            resolve_method_runtime(&self.classes, cc, method).filter(|&(d, i)| d == cc && matches!(self.classes[d].methods[i].visibility, Visibility::Private))
        });
        // S-195: a callable naming the class, made where `$this` is an instance of it, is made on `$this` (as Zend's is_callable):
        // not in the frame of a static method (which here may still hold the object it was reached through), and for a
        // written-out `fromCallable` only when the frame's scope descends from the named class too.
        let ctx = self.frames.last().filter(|f| !f.class.is_some_and(|c| self.classes[c].methods.iter().any(|m| m.is_static && std::ptr::eq(&m.func, f.func))))
            .and_then(|f| f.this.clone()).filter(|_| !explicit || caller_class.is_some_and(|cc| super::oop::class_is_a(&self.classes, cc, cid)))
            .filter(|t| bound.is_none() && object_class_id(t).is_some_and(|oc| super::oop::class_is_a(&self.classes, oc, cid)));
        let (in_obj, ctx) = (ctx.is_some(), ctx.filter(|_| ctx_for == 1 || ctx_for == 2)); // a callable VALUE sees the object only to choose the magic receiver
        let ctx_cls = ctx.as_ref().and_then(object_class_id).filter(|_| explicit); // a written-out `fromCallable` runs for the object's class
        // The refusals: the Error of the `f(...)` syntax, the TypeError of a written-out `fromCallable`.
        let mn = String::from_utf8_lossy(method).into_owned();
        let refuse = move |e: PhpError, written: String| Some(if explicit { PhpError::TypeError(format!("Failed to create closure from callable: {written}")) } else { e });
        let named = String::from_utf8_lossy(&self.classes[cid].name).into_owned(); // the written-out form names the class as written
        let non_static = |c: &[u8]| {
            let c = String::from_utf8_lossy(c);
            refuse(PhpError::Error(format!("Non-static method {c}::{mn}() cannot be called statically")), format!("non-static method {named}::{mn}() cannot be called statically"))
        };
        // `ctx_for` 3 (`ReflectionMethod::getClosure`): the method of the declaring class (`caller_class`), not the object's override.
        let found = if ctx_for == 3 { caller_class.and_then(|d| resolve_method_runtime(&self.classes, d, method)) } else { own.or_else(|| resolve_method_runtime(&self.classes, cid, method)) };
        let mut tramp = 0; // S-195: a method not visible from the creating scope falls to the magic receiver too
        let (scope, shown, params) = match found.filter(|&(d, i)| super::oop::method_visible_from(&self.classes, caller_class, self.classes[d].methods[i].visibility, d, method)) {
            Some((defc, midx)) => {
                bound = if self.classes[defc].methods[midx].is_static { None } else { bound.or(ctx) }; // a static method keeps no object
                if bound.is_none() && !self.classes[defc].methods[midx].is_static {
                    return Err(non_static(&self.classes[defc].name));
                }
                (defc, defc, super::closure_params(&self.classes[defc].methods[midx].func))
            }
            // No such method (or none visible), but the class has the magic receiver: PHP builds a *trampoline* closure
            // (0 params, no file/line) that dispatches `__call`/`__callStatic` at call time (`enter_method_as`).
            None => {
                let on_this = bound.is_some() || ctx.is_some();
                // A value naming the class where `$this` is compatible picks `__call`, which cannot be called statically.
                if let Some((d, _)) = resolve_method_runtime(&self.classes, cid, b"__call").filter(|_| ctx_for == 0 && !explicit && in_obj && bound.is_none()) {
                    return Err(non_static(&self.classes[d].name));
                }
                if ctx_for == 2 && resolve_method_runtime(&self.classes, cid, b"__call").is_some() { bound = bound.or(ctx); } // a string takes no `$this` here
                let magic: &[u8] = if bound.is_some() { b"__call" } else { b"__callStatic" };
                // The syntax takes the receiver of the object's own class, a written-out `fromCallable` the named class's.
                let on = bound.as_ref().and_then(object_class_id).filter(|_| !explicit).unwrap_or(cid);
                match (resolve_method_runtime(&self.classes, on, magic), found) {
                    (Some((mc, _)), _) => {
                        tramp = if explicit { 2 } else { 1 };
                        (mc, mc, Vec::new()) // the scope of a trampoline is the class declaring the magic receiver
                    }
                    (None, Some((d, i))) if explicit && !on_this && !self.classes[d].methods[i].is_static => return Err(non_static(&self.classes[d].name)),
                    (None, Some((d, i))) => {
                        let vis = self.classes[d].methods[i].visibility;
                        let kind = if matches!(vis, Visibility::Private) { "private" } else { "protected" };
                        let written = format!("cannot access {kind} method {}::{mn}()", String::from_utf8_lossy(&self.classes[d].name));
                        return Err(refuse(super::oop::method_access_error(&self.classes, d, method, caller_class, vis), written));
                    }
                    (None, None) => {
                        let written = format!("class {} does not have a method \"{mn}\"", String::from_utf8_lossy(&self.classes[cid].name));
                        return Err(refuse(undefined_method(&self.classes, cid, method), written));
                    }
                }
            }
        };
        // S-195: static (takes no instance, `bindTo` warns) when made without an object: a static method, a `__callStatic` trampoline.
        let is_static = bound.is_none() && (tramp > 0 || resolve_method_runtime(&self.classes, scope, method).is_some_and(|(d, i)| self.classes[d].methods[i].is_static));
        let mut disp = self.classes[shown].name.to_vec(); // the declaring class (of the magic receiver, for a trampoline)
        disp.extend_from_slice(b"::");
        disp.extend_from_slice(method);
        let ns = PhpStr::new(disp);
        let info = Rc::new(ClosureInfo {
            kind: ClosureRender::Function(ns.clone()),
            params, uses: Vec::new(),
        });
        let id = self.next_id();
        // `fn_idx` (free in a named closure) marks the trampoline: 1 from the `f(...)` syntax, 2 when `fromCallable` was written
        // out (it refuses names). The call resolves the method on `scope` and runs it for `lsb` (`enter_method_as`).
        Ok(Zval::Closure(Rc::new(Closure {
            fn_idx: tramp,
            captures: Vec::new(),
            named: Some(ns),
            is_static,
            bound_this: bound,
            id,
            info,
            module_id: 0,
            scope: Some(scope),
            lsb: Some(fwd.filter(|&f| super::oop::class_is_a(&self.classes, f, cid)).or(ctx_cls).unwrap_or(cid)),
            walk: Default::default(),
        })))
    }

    /// [`Self::enter_method_as`] with named arguments.
    fn enter_authorized_named(&mut self, via: (usize, usize), cid: usize, this: Option<Zval>, method: &[u8], args: Vec<Zval>, named: Named) -> Result<(), PhpError> {
        if let Some((defc, midx)) = (via.1 == 0).then(|| resolve_method_runtime(&self.classes, via.0, method).or_else(|| resolve_method_runtime(&self.classes, cid, method))).flatten() {
            let f = &self.classes[defc].methods[midx].func;
            let qn = format!("{}::{}", String::from_utf8_lossy(&self.classes[defc].name), String::from_utf8_lossy(method));
            let mut frame = self.named_frame(f, self.class_mod(defc), &qn, args, named)?;
            frame.this = this;
            frame.class = Some(defc);
            frame.static_class = Some(cid);
            return self.enter_callee(frame);
        }
        let magic: &[u8] = if this.is_some() { b"__call" } else { b"__callStatic" };
        match resolve_method_runtime(&self.classes, if via.1 > 0 { via.0 } else { cid }, magic) {
            Some((defc, midx)) => {
                let (args, named) = self.settled(args, named)?;
                magic_named_check(&named)?;
                if let (2, Some((n, _))) = (via.1, named.first()) {
                    return Err(PhpError::Error(format!("Unknown named parameter ${}", String::from_utf8_lossy(n))));
                }
                self.push_magic_call_named(defc, midx, this, cid, method, args, named)?;
                Ok(())
            }
            None => Err(undefined_method(&self.classes, cid, method)),
        }
    }

    /// [`Self::invoke_named_fallback`] for a spread that may carry names.
    pub(super) fn invoke_fallback_spread(&mut self, name: &[u8], fallback: &[u8], argsval: Zval) -> Result<(), PhpError> {
        let (args, named) = split_spread(argsval);
        if named.is_empty() {
            return self.invoke_named_fallback(name, fallback, args);
        }
        let target = if self.is_name_callable(name) || !self.is_name_callable(fallback) { name } else { fallback };
        let baseline = self.frames.len();
        let r = self.invoke_fn_named(target, args, named);
        r.and(self.named_dyn_fixup(baseline))
    }

    /// `call_user_func_array($callable, $args)`: integer keys are positional,
    /// string keys named arguments. A reference element stays a live reference
    /// (a by-ref parameter aliases the caller's cell; WordPress' Walker builds
    /// its output through `call_user_func_array([$this,'start_el'], [&$output, …])`);
    /// only the non-reference elements at by-ref positions warn.
    pub(super) fn cufa(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        if args.len() < 2 {
            return Err(PhpError::ArgumentCountError(format!(
                "call_user_func_array() expects exactly 2 arguments, {} given",
                args.len()
            )));
        }
        let callee = args[0].deref_clone();
        let Zval::Array(a) = args[1].deref_clone() else {
            return Err(PhpError::TypeError(format!(
                "call_user_func_array(): Argument #2 ($args) must be of type array, {} given",
                args[1].deref_clone().type_name_for_error()
            )));
        };
        let (mut argv, mut arg_is_ref, mut named, mut named_is_ref): (Vec<Zval>, Vec<bool>, Named, Vec<bool>) = Default::default();
        for (k, v) in a.iter() {
            let (v, is_ref) = match v {
                Zval::Ref(rc) => (Zval::Ref(Rc::clone(rc)), true),
                other => (other.clone(), false),
            };
            match k {
                Key::Str(s) => {
                    named.push((s.as_bytes().to_vec().into_boxed_slice(), v));
                    named_is_ref.push(is_ref);
                }
                Key::Int(_) if !named.is_empty() => {
                    return Err(PhpError::Error("Cannot use positional argument after named argument".to_string()))
                }
                Key::Int(_) => {
                    argv.push(v);
                    arg_is_ref.push(is_ref);
                }
            }
        }
        self.warn_trampoline_byref(&callee, argv.len(), &arg_is_ref)?;
        if named.is_empty() {
            self.magic_refs = self.frames.len(); // (only the callee entered from this depth)
            return self.call_callable_site(callee, argv);
        }
        // The same warning for a by-reference parameter reached by name.
        let by_ref_pack = self.callee_func(&callee).and_then(|f| f.variadic_slot.filter(|&v| f.param_by_ref.get(v as usize).copied().unwrap_or(false)));
        let any_by_ref = self.callee_func(&callee).is_none_or(|f| f.param_by_ref.iter().any(|&r| r)); // the signature is built only for a callee that has one
        if let Some((display, by_ref, names)) = any_by_ref.then(|| self.callee_byref_sig(&callee)).flatten() {
            let line = self.cur_line(self.frames.len() - 1);
            let has_pack = self.callee_func(&callee).is_none_or(|f| f.variadic_slot.is_some());
            for ((n, _), &r) in named.iter().zip(&named_is_ref) {
                let Some(i) = names.iter().position(|p| p[..] == n[..]) else {
                    // A name no parameter carries lands in the variadic pack: `&...$r` wants a reference too.
                    if let Some(v) = by_ref_pack.filter(|_| !r) {
                        self.raise_diagnostic(2, &format!("{display}(): Argument #{} must be passed by reference, value given", v + 1), line)?;
                    }
                    if !has_pack { break; } // the binder's "Unknown named parameter": Zend warns in argument order and stops there
                    continue;
                };
                if i < argv.len() { break; } // the binder's "overwrites previous argument"
                if by_ref.get(i).copied().unwrap_or(false) && !r {
                    let msg = format!("{display}(): Argument #{} (${}) must be passed by reference, value given", i + 1, String::from_utf8_lossy(n));
                    self.raise_diagnostic(2, &msg, line)?;
                }
            }
        }
        let baseline = self.frames.len();
        let entered = self.invoke_value_named(callee, argv, named);
        let entered = entered.and(self.named_dyn_fixup(baseline));
        self.host_weak = false;
        entered?;
        if self.frames.len() == baseline {
            return Ok(self.frames[baseline - 1].stack.pop().expect("host callable result on the caller stack"));
        }
        self.drive_to_return(baseline)
    }
}

/// `Op::ArgsSpread` found an integer key after a string key inside ONE unpacking: leave [`POS_ORDER`] in the array.
#[cold]
#[inline(never)]
pub(super) fn spread_order(dest: &mut PhpArray) {
    dest.insert(Key::Str(PhpStr::new(POS_ORDER.to_vec())), Zval::Null);
}

/// What `__call` / `__callStatic` refuse of the named arguments they would receive, in argument order.
#[cold]
#[inline(never)]
pub(super) fn magic_named_check(named: &[(Box<[u8]>, Zval)]) -> Result<(), PhpError> {
    for (i, (n, _)) in named.iter().enumerate() {
        if &n[..] == POS_ORDER { return Err(pos_after_named()); }
        if &n[..] != POS_AFTER_NAMED && named[..i].iter().any(|(p, _)| p == n) { return Err(dup_named(n)); }
    }
    Ok(())
}

/// S-195: the key a run-time argument array keeps a name under when a later spread gives it again (the compiler's
/// mark, `DUP_NAME`): the binder then sees the name twice and refuses it as Zend does.
#[cold]
#[inline(never)]
pub(super) fn spread_name(dest: &mut PhpArray, k: Key, v: Zval) {
    let k = match &k {
        Key::Str(s) if dest.contains_key(&k) => Key::Str(PhpStr::new([s.as_bytes(), DUP_NAME, dest.len().to_string().as_bytes()].concat())),
        _ => k,
    };
    dest.insert(k, v);
}

/// A name as written: without the mark of a name given twice (`DUP_NAME`) the argument array keyed it with.
pub(super) fn cut_dup(b: &[u8]) -> &[u8] {
    if !b.contains(&0) { return b; }
    &b[..b.windows(DUP_NAME.len()).rposition(|w| w == DUP_NAME).unwrap_or(b.len())] // the LAST mark: a user key may hold NUL bytes
}

/// S-195: a positional that reaches the pack after names (`$f(...['p' => 2], ...[1])`): Zend keeps the positional
/// entries of the pack ahead of the named ones.
#[cold]
#[inline(never)]
pub(super) fn pack_pos_after_named(pack: &mut PhpArray, val: Zval) {
    let names: Vec<(Key, Zval)> = pack.iter().filter(|(k, _)| matches!(k, Key::Str(_))).map(|(k, v)| (k.clone(), v.clone())).collect();
    let mut out = PhpArray::new();
    for (_, v) in pack.iter().filter(|(k, _)| matches!(k, Key::Int(_))) { let _ = out.append(v.clone()); }
    let _ = out.append(val);
    for (k, v) in names { out.insert(k, v); }
    *pack = out;
}

/// S-195: a positional that follows a name lands past the last parameter of a prelude callee (it stands for an
/// internal function, which counts its arguments): Zend's refusal, with the whole count given.
#[cold]
#[inline(never)]
pub(super) fn prelude_surplus(callee: &Func, display_name: &str, given: usize) -> PhpError {
    let max = callee.variadic_slot.map_or(callee.n_params as usize, |s| s as usize);
    let exactly = callee.param_required.iter().take(max).all(|r| *r);
    PhpError::ArgumentCountError(format!(
        "{}() expects {} {} argument{}, {} given",
        display_name,
        if exactly { "exactly" } else { "at most" },
        max,
        if max == 1 { "" } else { "s" },
        given
    ))
}

impl<'m> Vm<'m> {
    /// S-195 lot 78: more arguments than parameters reached a prelude callee, which stands for an internal function and
    /// counts them: refused inside its frame as Zend does. `None`: a user function, or a variadic one.
    #[cold]
    #[inline(never)]
    pub(super) fn raise_surplus(&mut self, top: usize) -> Option<PhpError> {
        let f = self.frames[top].func;
        if f.variadic_slot.is_some() || f.file.as_ref() != b"prelude" { return None; }
        let given = self.frames[top].argc as usize;
        let name = match self.frames[top].class {
            Some(cid) => format!("{}::{}", String::from_utf8_lossy(&self.classes[cid].name), String::from_utf8_lossy(&f.name)),
            None => String::from_utf8_lossy(&f.name).into_owned(),
        };
        Some(prelude_surplus(f, &name, given))
    }

    /// S-195: the named arguments of `Enum::from` / `tryFrom` (one parameter, `$value`, bound by the engine), bound
    /// and refused in argument order as [`build_named_frame`] would; a surplus positional is counted and refused.
    #[cold]
    #[inline(never)]
    pub(super) fn enum_from_named(&mut self, cid: usize, try_from: bool, args: Vec<Zval>, named: Named) -> Result<Option<Zval>, PhpError> {
        let (args, named) = self.settled(args, named)?;
        let (mut val, mut given) = (None, args.len());
        if let Some(a) = args.into_iter().next() { val = Some(a); }
        for (n, v) in named {
            if &n[..] == POS_ORDER { return Err(pos_after_named()); }
            if &n[..] == POS_AFTER_NAMED {
                given += 1;
                if val.is_none() { val = Some(v); }
                continue;
            }
            if &n[..] != b"value" { return Err(PhpError::Error(format!("Unknown named parameter ${}", String::from_utf8_lossy(&n)))); }
            if val.is_some() { return Err(dup_named(&n)); }
            (val, given) = (Some(v), given + 1);
        }
        if given > 1 {
            let m = if try_from { "tryFrom" } else { "from" };
            return Err(PhpError::ArgumentCountError(format!("{}::{}() expects exactly 1 argument, {} given", String::from_utf8_lossy(&self.classes[cid].name), m, given)));
        }
        Ok(val)
    }
}
