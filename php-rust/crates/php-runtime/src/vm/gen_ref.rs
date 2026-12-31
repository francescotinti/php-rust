//! S-195 p.64 — `foreach` over what cannot be iterated, and by-reference generators (`function &g()`): a `yield`
//! of a variable hands out a reference to it, and `foreach (g() as &$v)` binds `$v` to that reference.

use super::*;

impl<'m> Vm<'m> {
    /// `foreach` over a scalar or `null`: PHP warns and runs the loop zero times.
    #[cold]
    #[inline(never)]
    pub(super) fn foreach_non_iterable(&mut self, top: usize, v: &Zval) -> Result<(), PhpError> {
        if matches!(v, Zval::Array(_) | Zval::Object(_) | Zval::Generator(_) | Zval::Closure(_)) {
            return Ok(());
        }
        self.diags.push(Diag::Warning(format!("foreach() argument must be of type array|object, {} given", v.value_name_for_error())));
        self.flush_now(top)
    }

    /// Whether `cell` is, right now, the storage of a typed property of a live object: a source dropped since (the
    /// property rebound or unset, its object gone) no longer counts.
    #[cold]
    #[inline(never)]
    pub(super) fn typed_ref_live(&self, cell: &Rc<RefCell<Zval>>) -> bool {
        let ptr = Rc::as_ptr(cell);
        self.typed_refs.iter().any(|t| {
            std::ptr::eq(t.cell.as_ptr(), ptr)
                && (t.stat || t.obj.strong_count() > 1
                && t.obj.upgrade().is_some_and(|o| o.try_borrow().is_ok_and(|o| o.props.iter().any(|(_, v)| matches!(v, Zval::Ref(c) if std::ptr::eq(Rc::as_ptr(c), ptr))))))
        })
    }

    /// The value a reference takes when it is bound to the typed property `name` of `owner`
    /// (zend_verify_prop_assignable_by_ref): a conversion is accepted, the strict widening of an int included, unless
    /// another typed property already holds the reference — its value cannot change type under that one.
    #[cold]
    #[inline(never)]
    pub(super) fn bind_ref_coerce(&mut self, cid: ClassId, name: &[u8], cur: Zval, cell: &Rc<RefCell<Zval>>, owner: &Rc<RefCell<Object>>) -> Result<Zval, PhpError> {
        let v = match self.coerce_typed_prop_write(cid, name, cur.clone()) {
            Ok(v) => v,
            Err(e) => match self.widen_stash.take() { Some(v) => v, None => return Err(e) },
        };
        if std::mem::discriminant(&v) == std::mem::discriminant(&cur) {
            return Ok(v);
        }
        let ptr = Rc::as_ptr(cell);
        let held = self.typed_refs.iter().find(|t| {
            std::ptr::eq(t.cell.as_ptr(), ptr) && (t.stat || t.obj.strong_count() > 1) && !(std::ptr::eq(t.obj.as_ptr(), Rc::as_ptr(owner)) && *t.prop == *name)
        });
        let Some(t) = held else { return Ok(v) };
        let of = if matches!(&t.hint.kind, HintKind::Union(m) if m.is_empty()) { "mixed".to_string() } else { t.hint.display_name() };
        let (decl, hint) = oop::prop_type_decl(&self.classes, cid, name).expect("a conversion implies a declared type");
        let (of, msg_from, msg_prop) = (of, String::from_utf8_lossy(&t.class_name).into_owned(), String::from_utf8_lossy(&t.prop).into_owned());
        self.flush_now(self.frames.len() - 1)?; // the diagnostics of the conversion attempted come first, at this line
        Err(PhpError::TypeError(format!(
            "Reference with value of type {} held by property {}::${} of type {of} is not compatible with property {}::${} of type {}",
            cur.value_name_for_error(), msg_from, msg_prop,
            String::from_utf8_lossy(&self.classes[decl].name), String::from_utf8_lossy(name), hint.display_name(),
        )))
    }

    /// The object a property path of several steps ends in, and the name of its last step: `$a->o->i` gives the object
    /// held by `$a->o` and `i`. Only intermediate steps that are properties with a static name are followed.
    fn path_owner(&self, root: Option<Zval>, steps: &[FieldStep], cur: Option<ClassId>) -> Option<(Rc<RefCell<Object>>, Box<[u8]>)> {
        let (last, mid) = steps.split_last()?;
        let FieldStep::Prop(name) = last else { return None };
        if mid.is_empty() {
            return None;
        }
        let mut v = self.proxy_view(root?);
        for s in mid {
            let FieldStep::Prop(n) = s else { return None };
            let o = deref_object(&v)?;
            let cid = o.borrow().class_id as usize;
            let next = match resolve_prop_access(&self.classes, cid, n, cur) {
                PropAccess::Slot { key, .. } => o.borrow().props.get(key).map(|z| z.deref_clone()),
                PropAccess::Dynamic => o.borrow().props.get(&n[..]).map(|z| z.deref_clone()),
                PropAccess::Denied { .. } => None,
            };
            v = self.proxy_view(next?);
        }
        Some((deref_object(&v)?, name.clone()))
    }

    /// `register_prop_typed_ref` for a path of several steps (cure 115): the reference just handed out to
    /// `$a->o->i` is held to the type of `i`.
    #[cold]
    #[inline(never)]
    pub(super) fn register_path_typed_ref(&mut self, base: FieldBase, top: usize, steps: &[FieldStep], cell: &Rc<RefCell<Zval>>) {
        if steps.len() < 2 {
            return;
        }
        let root = match base {
            FieldBase::Local(s) => self.frames[top].slots.get(s as usize).map(|v| v.deref_clone()),
            FieldBase::Global(s) => self.frames[0].slots.get(s as usize).map(|v| v.deref_clone()),
            FieldBase::Superglobal(i) => self.superglobals.get(i as usize).map(|v| v.deref_clone()),
            FieldBase::This => self.frames[top].this.as_ref().map(|v| v.deref_clone()),
        };
        let Some((o, name)) = self.path_owner(root, steps, self.frames[top].class) else { return };
        let cid = o.borrow().class_id as usize;
        if let Some((decl, hint)) = oop::prop_ref_decl(&self.classes, cid, &name) {
            self.register_typed_ref(cell, &o, decl, &name, hint);
        }
    }

    /// `bind_ref_typed_check` for a path of several steps (cure 115): `$a->o->i = &$x` converts or refuses the value of
    /// the reference by the type of `i`, and holds the reference to it.
    #[cold]
    #[inline(never)]
    pub(super) fn bind_path_typed(&mut self, target: Option<&Zval>, steps: &[FieldStep], cell: &Rc<RefCell<Zval>>) -> Result<(), PhpError> {
        let cur_class = self.frames.last().and_then(|f| f.class);
        let Some((o, name)) = self.path_owner(target.cloned(), steps, cur_class) else { return Ok(()) };
        let cid = o.borrow().class_id as usize;
        if let Some((decl, hint)) = oop::prop_ref_decl(&self.classes, cid, &name) {
            let cur = cell.borrow().clone();
            let coerced = self.bind_ref_coerce(cid, &name, cur, cell, &o)?;
            *cell.borrow_mut() = coerced;
            self.register_typed_ref(cell, &o, decl, &name, hint);
        }
        Ok(())
    }

    /// Whether the strict widening of an int written to a property whose slot is the reference `cell` stays refused: no
    /// holder is enrolled, or the enrolled sources do not agree on an int. The same write site serves `$o->p = v`
    /// (Zend converts by the property, then the sources judge the float) and `$o->p += v` (the sources judge the int):
    /// where the two differ the refusal of before stands — BUG(port), queued: the compound assignment needs its own mark.
    #[cold]
    #[inline(never)]
    pub(super) fn slot_ref_unjudged(&mut self, cell: &Rc<RefCell<Zval>>) -> bool {
        !self.typed_ref_live(cell) || self.typed_ref_assign(cell, Zval::Long(0), true).is_err()
    }

    /// The typed properties that hold `cell` without being enrolled (bound by unserialize's `R:`, or `mixed` ones bound
    /// directly): the siblings of the enrolled sources in their objects. They judge a write through the cell too.
    #[cold]
    #[inline(never)]
    pub(super) fn typed_ref_siblings(&self, cell: &Rc<RefCell<Zval>>) -> Vec<(TypeHint, Box<[u8]>, Box<[u8]>)> {
        let ptr = Rc::as_ptr(cell);
        let (mut out, mut seen) = (Vec::new(), Vec::new());
        for t in self.typed_refs.iter().filter(|t| !t.stat && std::ptr::eq(t.cell.as_ptr(), ptr) && t.obj.strong_count() > 1) {
            if seen.contains(&t.obj.as_ptr()) { continue; }
            seen.push(t.obj.as_ptr());
            let Some(o) = t.obj.upgrade() else { continue };
            let Ok(ob) = o.try_borrow() else { continue };
            for (k, v) in ob.props.iter() {
                if !matches!(v, Zval::Ref(c) if std::ptr::eq(Rc::as_ptr(c), ptr)) { continue; }
                let name = php_types::prop_display_name(k);
                if self.typed_refs.iter().any(|u| std::ptr::eq(u.cell.as_ptr(), ptr) && std::ptr::eq(u.obj.as_ptr(), t.obj.as_ptr()) && *u.prop == *name) { continue; }
                if let Some((decl, hint)) = oop::prop_ref_decl(&self.classes, ob.class_id as usize, name) {
                    out.push((hint, self.classes[decl].name.clone(), name.into()));
                }
            }
        }
        out
    }

    /// `yield from <generator>`: one that is running cannot be delegated to; a fresh one runs to its first `yield`.
    pub(super) fn yield_from_start(&mut self, top: usize, rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        let fresh = matches!(rc.borrow().status, GenStatus::NotStarted);
        let r = if matches!(rc.borrow().status, GenStatus::Running) {
            let own = self.frames[top].gen_id() == Some(rc.borrow().id);
            Err(PhpError::Error((if own { "Impossible to yield from the Generator being currently run" } else { "Cannot resume an already running generator" }).to_string()))
        } else {
            self.ensure_started(rc)
        };
        if r.is_err() {
            if let Some(x) = self.frames.get_mut(top).and_then(|f| f.ext.as_mut()) { x.yield_from = None; }
        } else if fresh {
            rc.borrow_mut().advanced = true; // (lot 88) started by its delegator: it cannot be rewound any more (Zend: no AT_FIRST_YIELD)
        }
        if r.is_ok() && top > 0 {
            // (S-195 lot 88) Zend's ZEND_GENERATOR_DO_INIT: a generator that reaches its `yield from` while ANOTHER
            // generator drives it (that one delegates to it) does not advance on the first resume it is given itself.
            // The mark is kept by the generator itself (weakly), not by its id: ids are given again when one dies.
            let me = self.frames[top].gen_id();
            let driven = self.frames[top - 1].ext().and_then(|x| match &x.yield_from { Some(YieldFromState::Gen { rc: p, .. }) if Some(p.borrow().id) == me => Some(Rc::clone(p)), _ => None });
            if let Some(p) = driven {
                if self.gen_init.len().is_power_of_two() { self.gen_init.retain(|_, w| w.strong_count() > 0); }
                self.gen_init.insert(Rc::as_ptr(&p) as usize, Rc::downgrade(&p));
            }
        }
        r
    }

    /// (S-195 lot 88) `next()`, `send()`, a `foreach` step: the resume a generator is given from outside. One marked by
    /// [`Self::yield_from_start`] whose delegate stands on a value keeps it this once (the mark is spent).
    pub(super) fn gen_advance(&mut self, rc: &Rc<RefCell<GenState>>, sent: Zval) -> Result<(), PhpError> {
        if !self.gen_init.is_empty() {
            let id = rc.borrow().id;
            if self.gen_init.remove(&(Rc::as_ptr(rc) as usize)).is_some_and(|w| w.ptr_eq(&Rc::downgrade(rc))) {
                let waiting = self.generators.get(&id).and_then(|f| f.ext()).is_some_and(|x| matches!(&x.yield_from, Some(YieldFromState::Gen { rc: s, .. }) if matches!(s.borrow().status, GenStatus::Suspended)));
                if waiting { return Ok(()); }
            }
        }
        self.resume_generator(rc, sent)
    }

    /// (S-195 lot 88) `yield from <Iterator>`: one step of the iterator per visit, as Zend streams it — `rewind` on the
    /// first, `next` on the later ones, then `valid`, `current`, `key`. `None`: the frame delegates to something else;
    /// `Some(None)`: the iterator is over. An exception of the iterator is raised at the `yield from`.
    pub(super) fn yf_iter_step(&mut self, top: usize) -> Result<Option<Option<(Zval, Zval)>>, PhpError> {
        let (it, primed) = match self.frames[top].ext.as_mut().and_then(|x| x.yield_from.as_mut()) {
            Some(YieldFromState::Iter { it, primed, .. }) => (it.clone(), std::mem::replace(primed, true)),
            _ => return Ok(None),
        };
        self.yf_iter_fetch(&it, primed).map(Some) // on an error the handler drops the delegation (`Vm::handle_throw`)
    }

    fn yf_iter_fetch(&mut self, it: &Zval, primed: bool) -> Result<Option<(Zval, Zval)>, PhpError> {
        self.call_method_sync(it.clone(), if primed { &b"next"[..] } else { &b"rewind"[..] }, Vec::new())?;
        let valid = self.call_method_sync(it.clone(), b"valid", Vec::new())?;
        if !convert::is_true_silent(&valid.deref_clone()) {
            return Ok(None);
        }
        let val = self.call_method_sync(it.clone(), b"current", Vec::new())?.deref_clone();
        let key = self.call_method_sync(it.clone(), b"key", Vec::new())?.deref_clone();
        Ok(Some((key, val)))
    }

    /// (S-195 lot 88) `foreach (<source> as &$v)`: a generator is walked by reference, and so is the one an
    /// `IteratorAggregate` gives from `getIterator()`. `false`: the source is something else.
    pub(super) fn iter_init_ref_obj(&mut self, top: usize, src: &Zval) -> Result<bool, PhpError> {
        const REFUSED: &str = "An iterator cannot be used with foreach by reference";
        // (S-195 lot 90) The method `m` of class `cid` is the engine's own (declared by the prelude), by which class.
        let own = |vm: &Self, cid: usize, m: &[u8]| {
            resolve_method_runtime(&vm.classes, cid, m).filter(|&(d, i)| vm.classes[d].methods[i].func.file[..] == b"prelude"[..]).map(|(d, _)| vm.classes[d].name.to_vec())
        };
        let (mut v, mut internal) = (src.clone(), false);
        for _ in 0..16 {
            match &v {
                // (The iterator of an internal aggregate is a generator only inside phpr: Zend's refuses the reference.)
                Zval::Generator(_) if internal => return Err(PhpError::Error(REFUSED.into())),
                Zval::Generator(rc) => {
                    let rc = Rc::clone(rc);
                    self.iter_init_ref_gen(top, &rc)?;
                    return Ok(true);
                }
                Zval::Object(o) if self.is_aggregate(o.borrow().class_id as usize) => {
                    let cid = o.borrow().class_id as usize;
                    // (S-195 lot 91) An ArrayObject that kept its own getIterator is walked in place, by reference.
                    if own(self, cid, b"getIterator").is_some_and(|c| c.eq_ignore_ascii_case(b"ArrayObject")) {
                        v = self.call_method_sync(v.clone(), b"__refwalk", Vec::new())?.deref_clone();
                        internal = false;
                        continue;
                    }
                    internal = own(self, cid, b"getIterator").is_some_and(|c| !c.eq_ignore_ascii_case(b"WeakMap"));
                    v = self.call_method_sync(v.clone(), b"getIterator", Vec::new())?.deref_clone();
                }
                // Any other Traversable refuses, but an ArrayIterator that kept its own `current` (spl_array_get_iterator).
                Zval::Object(o) if self.is_traversable(o.borrow().class_id as usize) => {
                    let cid = o.borrow().class_id as usize;
                    if own(self, cid, b"current").is_some_and(|c| c.eq_ignore_ascii_case(b"ArrayIterator")) {
                        v = self.call_method_sync(v.clone(), b"__refwalk", Vec::new())?.deref_clone();
                        internal = false;
                        continue;
                    }
                    return Err(PhpError::Error(REFUSED.into()));
                }
                _ => return Ok(false),
            }
        }
        Ok(false)
    }

    /// (S-195 lot 88) `$generator->method(...)`: a closure named `Generator::method`, bound to the generator.
    pub(super) fn gen_method_closure(&mut self, target: &Zval, method: &[u8], explicit: bool) -> Result<Zval, PhpError> {
        const METHODS: [&str; 8] = ["current", "key", "next", "valid", "rewind", "send", "throw", "getReturn"];
        let Some(m) = METHODS.iter().find(|m| method.eq_ignore_ascii_case(m.as_bytes())) else {
            let m = String::from_utf8_lossy(method);
            return Err(if explicit { PhpError::TypeError(format!("Failed to create closure from callable: class Generator does not have a method \"{m}\"")) } else { PhpError::Error(format!("Call to undefined method Generator::{m}()")) });
        };
        let ns = PhpStr::new(format!("Generator::{m}").into_bytes());
        let info = Rc::new(ClosureInfo { kind: ClosureRender::Function(ns.clone()), params: Vec::new(), uses: Vec::new() });
        let id = self.next_id();
        Ok(Zval::Closure(Rc::new(Closure {
            fn_idx: 0, captures: Vec::new(), named: Some(ns), is_static: false, bound_this: Some(target.clone()), id, info,
            module_id: 0, scope: None, lsb: None, walk: Default::default(),
        })))
    }

    /// The call of such a closure: the native method, its result on the caller's stack.
    pub(super) fn gen_closure_call(&mut self, gs: Rc<RefCell<GenState>>, method: &[u8], args: Vec<Zval>) -> Result<(), PhpError> {
        let top = self.frames.len() - 1;
        let args = decay_args(args);
        let at = self.native_method(b"Generator", method, &args);
        let result = self.generator_method(gs, method, args);
        let result = self.native_leave(at, result)?;
        self.frames[top].stack.push(result.deref_clone());
        Ok(())
    }

    /// (S-195 lot 85) A generator suspended in a `yield from <generator>` answers from its delegate, which another
    /// consumer may have advanced, finished or aborted meanwhile (Zend's zend_generator_get_current): the value it shows
    /// is the delegate's; a delegate that was aborted raises ClosedGeneratorException inside the one waiting on it.
    #[inline(never)]
    pub(super) fn gen_sync(&mut self, gs_rc: &Rc<RefCell<GenState>>, id: u32) -> Result<(), PhpError> {
        let inner = self.generators.get(&id).and_then(|f| f.ext()).and_then(|x| match &x.yield_from {
            Some(super::YieldFromState::Gen { rc, .. }) => Some(Rc::clone(rc)),
            _ => None,
        });
        let Some(inner) = inner else { return Ok(()) };
        let (iid, ist) = { let i = inner.borrow(); (i.id, i.status) };
        if matches!(ist, GenStatus::Suspended) {
            self.gen_sync(&inner, iid)?;
        }
        let (k, v, st, aborted) = { let i = inner.borrow(); (i.cur_key.clone(), i.cur_val.clone(), i.status, matches!(i.ret, Zval::Undef)) };
        match st {
            GenStatus::Done if aborted => self.resume_generator(gs_rc, Zval::Null), // the `yield from` it re-enters throws (yf_closed)
            GenStatus::Suspended | GenStatus::Done => {
                let k = if matches!(st, GenStatus::Done) { Zval::Null } else { k }; // over: its last value, no key
                let mut gs = gs_rc.borrow_mut();
                let old = (std::mem::replace(&mut gs.cur_key, k), std::mem::replace(&mut gs.cur_val, v));
                drop(gs);
                self.gc_note_dying(&old.0);
                self.gc_note_dying(&old.1);
                Ok(())
            }
            _ => Ok(()),
        }
    }

    /// (S-195 lot 85) The delegate of a `yield from` was aborted by another consumer while this generator waited on it.
    pub(super) fn yf_closed(&mut self, rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        let aborted = { let g = rc.borrow(); matches!(g.status, GenStatus::Done) && matches!(g.ret, Zval::Undef) };
        if !aborted {
            return Ok(());
        }
        let msg = "Generator yielded from aborted, no return value available";
        Err(match self.class_index.get(&b"closedgeneratorexception"[..]).copied() {
            Some(cid) => match self.synthesize_throwable(cid, msg) {
                Ok(obj) => PhpError::Thrown(obj),
                Err(e) => e,
            },
            None => PhpError::Error(msg.to_string()),
        })
    }

    /// Whether the running generator `id` is inside a `yield from` (Zend then answers from the delegate, resuming nothing).
    pub(super) fn gen_delegating(&self, id: u32) -> bool {
        let f = self.generators.get(&id).or_else(|| self.frames.iter().rev().find(|f| f.gen_id() == Some(id)));
        f.and_then(|f| f.ext()).is_some_and(|x| x.yield_from.is_some())
    }

    /// A `yield` whose value is not a plain variable has stored it before anything it raises is delivered (the key
    /// is read after the value): a handler asking for the current value finds it.
    #[cold]
    #[inline(never)]
    pub(super) fn yield_value_early(&mut self, rc: &Rc<RefCell<GenState>>, value: &Zval) {
        let id = rc.borrow().id;
        let Some(f) = self.generators.get(&id) else { return };
        let (ops, ip) = (&f.func.ops, f.ip);
        let var = |back: usize| ip.checked_sub(back).and_then(|i| ops.get(i)).is_some_and(|o| matches!(o, Op::LoadVar { .. } | Op::LoadSlot(_)));
        let early = match (ip.checked_sub(1).and_then(|i| ops.get(i)), ip.checked_sub(2).and_then(|i| ops.get(i))) {
            (Some(Op::Yield { .. }), Some(Op::Swap)) => !var(4),
            (Some(Op::Yield { .. }), _) => !var(2),
            _ => false,
        };
        if early {
            let mut gs = rc.borrow_mut();
            let old = std::mem::replace(&mut gs.cur_val, value.clone());
            gs.value_set = true;
            drop(gs);
            self.gc_note_dying(&old);
        }
    }

    /// S-195 p.71: the referent of a by-reference argument is a variable of the calling frame and nothing else holds it
    /// (the caller's slot and the callee's): no typed property can be behind it, so the strict int-to-float widening of a
    /// union goes through, as in Zend. Any other holder keeps the refusal (declared debt: shared typed cells).
    pub(super) fn ref_is_callers_own(&self, top: usize, cell: &Rc<RefCell<Zval>>) -> bool {
        top > 0 && Rc::strong_count(cell) == 2 && self.frames[top - 1].slots.iter().any(|s| matches!(s, Zval::Ref(c) if Rc::ptr_eq(c, cell)))
    }

    /// What `return $plainVar` raised in a generator is delivered in its frame, while it still runs; a handler that
    /// throws reaches the resumer — never a `try` or `finally` of the generator (Zend leaves without looking).
    #[cold]
    #[inline(never)]
    pub(super) fn gen_ret_diags(&mut self, top: usize) -> Result<(), PhpError> {
        if self.in_error_handler {
            return Ok(());
        }
        if self.frames[top].gen_id().is_none() {
            // A plain function: what the operand of the `return` left pending (a call into internal PHP code that
            // delivers nothing itself) arose HERE, not at the caller's line. `return $plainVar` is left as it was.
            use crate::bytecode::Op;
            let (f, at) = (self.frames[top].func, self.frames[top].ip);
            let ret = if matches!(f.ops.get(at), Some(Op::Ret)) { at } else { at.saturating_sub(1) };
            if ret == 0 || matches!(f.ops.get(ret - 1), Some(Op::LoadVar { .. } | Op::LoadSlot(_))) || &f.file[..] == b"prelude" {
                return Ok(());
            }
            let line = f.lines.get(ret).copied().unwrap_or(0);
            return self.flush_diags(line);
        }
        let line = self.cur_line(top);
        let r = self.flush_diags(line);
        if r.is_err() && self.frames.len() == top + 1 {
            self.frames[top].ip = self.frames[top].func.ops.len() + 1; // outside every `try`
        }
        r
    }

    /// The rewind a `foreach` starts with: the generator runs to its first `yield`; one already past it cannot be
    /// iterated again.
    pub(super) fn gen_rewind(&mut self, rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        if matches!(rc.borrow().status, GenStatus::Done) {
            return Err(self.gen_exception("Cannot traverse an already closed generator"));
        }
        self.ensure_started(rc)?;
        if rc.borrow().advanced {
            return Err(self.gen_exception("Cannot rewind a generator that was already run"));
        }
        Ok(())
    }

    /// `foreach ($gen as &$v)`: only a generator declared `function &g()` can be iterated by reference.
    #[cold]
    #[inline(never)]
    pub(super) fn iter_init_ref_gen(&mut self, top: usize, rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        let id = rc.borrow().id;
        if self.generators.get(&id).is_some_and(|f| !f.func.by_ref) {
            return Err(self.gen_exception("You can only iterate a generator by-reference if it declared that it yields by-reference"));
        }
        let h = self.iter_handle(&Zval::Generator(Rc::clone(rc))); self.frames[top].iters.push(IterState::Gen { rc: Rc::clone(rc), primed: false, h });
        Ok(())
    }

    /// One step of that loop: `$v` is bound to the reference the generator yielded (to a fresh one when it yielded
    /// a value). `true`: the generator is over.
    pub(super) fn gen_ref_next(&mut self, top: usize, value: Slot, key: Option<Slot>) -> Result<bool, PhpError> {
        let Some(IterState::Gen { rc, primed, .. }) = self.frames[top].iters.last_mut() else { return Ok(true) };
        let (rc, was_primed) = (Rc::clone(rc), std::mem::replace(primed, true));
        if was_primed {
            self.resume_generator(&rc, Zval::Null)?;
        } else {
            self.gen_rewind(&rc)?;
        }
        let (k, v, done) = {
            let gs = rc.borrow();
            (gs.cur_key.clone(), gs.cur_val.clone(), matches!(gs.status, GenStatus::Done))
        };
        if done {
            return Ok(true);
        }
        let cell = match v {
            Zval::Ref(c) => c,
            other => php_types::zcell(other),
        };
        // Direct overwrite, like the array loop: the slot is a reference to the previous element.
        self.frames[top].slots[value as usize] = Zval::Ref(cell);
        if let Some(ks) = key {
            store_slot(&mut self.frames[top].slots[ks as usize], k);
        }
        Ok(false)
    }
}
