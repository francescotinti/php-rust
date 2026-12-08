//! VM coroutines logic, extracted from vm/mod.rs (no semantic change).
use super::*;

/// The values a suspended fiber's parked frames hold (cycle-collector edges
/// of the `Fiber` object `id`).
pub(super) fn parked_children<F: FnMut(&Zval)>(fibers: &HashMap<u32, FiberState<'_>>, id: u32, f: &mut F) {
    let Some(st) = fibers.get(&id) else { return };
    for fr in &st.parked {
        fr.slots.iter().chain(fr.this.iter()).chain(fr.stack.iter()).for_each(&mut *f);
        fr.dyn_vars.iter().flat_map(|m| m.values()).for_each(&mut *f);
        if let Some(x) = fr.ext() {
            x.extra_args.iter().chain(x.pending_throw.iter()).for_each(&mut *f);
        }
    }
}

impl<'m> Vm<'m> {
    /// Build a `Generator` handle for a freshly-bound generator-body `frame`
    /// (GEN): park the frame under a fresh id and return the `Zval::Generator` the
    /// call expression evaluates to. The body does not run until the generator is
    /// first advanced (`NotStarted`). The parked frame lives in `self.generators`
    /// — no coroutine, no `unsafe`, unlike the tree-walker's `corosensei` driver.
    pub(super) fn make_generator(&mut self, mut frame: Frame<'m>) -> Zval {
        let id = self.next_id();
        frame.ext_mut().gen_id = Some(id);
        let func_name = frame.func.name.to_vec().into_boxed_slice();
        self.generators.insert(id, frame);
        let z = Zval::Generator(Rc::new(RefCell::new(GenState {
            id,
            func_name,
            status: GenStatus::NotStarted,
            advanced: false,
            cur_key: Zval::Null,
            cur_val: Zval::Null,
            cur_ref: None,
            ret: Zval::Null,
            auto_key: 0,
        })));
        self.gen_watch_new(&z);
        z
    }

    /// Advance a generator one step (GEN): move its parked frame onto the call
    /// stack and run until it yields again, returns, or throws an uncaught
    /// exception. Mirrors `eval::resume_generator` for the status guards and
    /// auto-key resolution. `sent` is the value the suspended `yield` expression
    /// evaluates to (NULL for `next()`/`foreach`).
    pub(super) fn resume_generator(
        &mut self,
        gs_rc: &Rc<RefCell<GenState>>,
        sent: Zval,
    ) -> Result<(), PhpError> {
        self.resume_generator_inj(gs_rc, sent, None)
    }

    /// [`Self::resume_generator`]; `inject` (`Generator::throw`) is raised AT the
    /// suspended `yield` instead of delivering `sent`, so the body's own
    /// try/catch/finally sees it first.
    fn resume_generator_inj(
        &mut self,
        gs_rc: &Rc<RefCell<GenState>>,
        sent: Zval,
        inject: Option<PhpError>,
    ) -> Result<(), PhpError> {
        let was_suspended = {
            let mut gs = gs_rc.borrow_mut();
            match gs.status {
                GenStatus::Running => {
                    return Err(PhpError::Error(
                        "Cannot resume an already running generator".to_string(),
                    ))
                }
                GenStatus::Done => return Ok(()),
                GenStatus::Suspended => {
                    gs.advanced = true;
                    gs.status = GenStatus::Running;
                    true
                }
                GenStatus::NotStarted => {
                    gs.status = GenStatus::Running;
                    false
                }
            }
        };
        let id = gs_rc.borrow().id;
        let frame = self.generators.remove(&id).expect("parked generator frame");
        let baseline = self.frames.len();
        self.frames.push(frame);
        if was_suspended && inject.is_none() {
            // The suspended `yield` expression evaluates to the sent value.
            self.frames[baseline].stack.push(sent);
        }
        let mut pending = inject;
        // Run the body until it yields/returns; route its *own* exceptions through
        // `unwind` with the generator frame as the floor, so a `try` inside the
        // generator is honoured and an uncaught throw surfaces at the resume site.
        let outcome = loop {
            let step = match pending.take() {
                Some(e) => Err(e),
                None => self.run_loop(baseline),
            };
            match step {
                Ok(exit) => break Ok(exit),
                Err(e) => match self.unwind(e, baseline) {
                    None => continue,
                    Some(e) => break Err(e),
                },
            }
        };
        match outcome {
            Ok(RunExit::Yielded { key, value }) => {
                // The frame was already parked by `Op::Yield` / `Op::YieldFrom`.
                let mut gs = gs_rc.borrow_mut();
                let resolved = match key {
                    GenKey::Auto => {
                        let k = Zval::Long(gs.auto_key);
                        gs.auto_key += 1;
                        k
                    }
                    GenKey::Keyed(Zval::Long(n)) => {
                        if n >= gs.auto_key {
                            gs.auto_key = n.wrapping_add(1);
                        }
                        Zval::Long(n)
                    }
                    GenKey::Keyed(z) | GenKey::Verbatim(z) => z,
                };
                gs.cur_key = resolved;
                // A by-ref yield hands over the cell itself (compile: PushRef/MakeRef).
                let (value, r) = match value { Zval::Ref(c) => { let v = c.borrow().clone(); (v, Some(Zval::Ref(c))) }, v => (v, None) };
                gs.cur_val = value;
                gs.cur_ref = r;
                gs.status = GenStatus::Suspended;
                Ok(())
            }
            Ok(RunExit::Returned(v)) => {
                // The body returned; `Op::Ret` already popped the generator frame.
                let mut gs = gs_rc.borrow_mut();
                gs.ret = v;
                gs.cur_ref = None;
                gs.cur_key = Zval::Null;
                gs.cur_val = Zval::Null;
                gs.status = GenStatus::Done;
                Ok(())
            }
            Ok(RunExit::Suspended { .. }) => {
                // `Fiber::suspend` reached across a generator resume (a fiber
                // suspended from within a generator that is itself inside the
                // fiber). This pathological nesting is out of scope; fail cleanly.
                let mut gs = gs_rc.borrow_mut();
                gs.status = GenStatus::Done;
                Err(PhpError::Error(
                    "VM: cannot suspend a Fiber from within a Generator (unsupported nesting)"
                        .to_string(),
                ))
            }
            Err(e) => {
                // Uncaught inside the generator: `unwind` left the dead frame at
                // the baseline; drop it (noting what it held) and surface the
                // exception at the resumer.
                let dead = self.frames.pop().expect("dead generator frame");
                self.gc_note_frame(&dead);
                self.recycle_frame(dead);
                let (k, v) = {
                    let mut gs = gs_rc.borrow_mut();
                    gs.status = GenStatus::Done;
                    gs.cur_ref = None;
                    // Aborted, not returned: getReturn() must throw (Undef marks it).
                    gs.ret = Zval::Undef;
                    (
                        std::mem::replace(&mut gs.cur_key, Zval::Null),
                        std::mem::replace(&mut gs.cur_val, Zval::Null),
                    )
                };
                self.gc_note(&k);
                self.gc_note(&v);
                Err(e)
            }
        }
    }

    /// Prime a `NotStarted` generator to its first `yield` (GEN); a no-op
    /// otherwise. Mirrors `eval::ensure_started`.
    pub(super) fn ensure_started(&mut self, gs_rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        if matches!(gs_rc.borrow().status, GenStatus::NotStarted) {
            self.resume_generator(gs_rc, Zval::Null)?;
        }
        Ok(())
    }

    /// Synthesize a plain `Exception` carrying `msg`, for the generator misuse
    /// errors PHP raises as `Exception` (rewind-after-run, getReturn-before-return)
    /// — the tree-walker raises these as `Error`; the VM matches real PHP. Falls
    /// back to an engine `Error` if the prelude has no `Exception`.
    pub(super) fn gen_exception(&mut self, msg: &str) -> PhpError {
        self.engine_throwable(b"exception", msg)
    }

    /// `FiberError` (final, engine-only) for fiber misuse.
    pub(super) fn fiber_error(&mut self, msg: &str) -> PhpError {
        self.engine_throwable(b"fibererror", msg)
    }

    /// A synthesized throwable of the (lowercase) prelude class `lc`.
    fn engine_throwable(&mut self, lc: &[u8], msg: &str) -> PhpError {
        self.note_host_frame();
        match self.class_index.get(lc).copied() {
            Some(cid) => match self.synthesize_throwable(cid, msg) {
                Ok(obj) => PhpError::Thrown(obj),
                Err(e) => e,
            },
            None => PhpError::Error(msg.to_string()),
        }
    }

    /// Dispatch a built-in `Generator` method (GEN), returning the value to leave
    /// on the caller's stack. Mirrors `eval::generator_method`.
    pub(super) fn generator_method(
        &mut self,
        gs_rc: Rc<RefCell<GenState>>,
        method: &[u8],
        args: Vec<Zval>,
    ) -> Result<Zval, PhpError> {
        let lc = method.to_ascii_lowercase();
        // Zend's trace shows the method as an internal frame
        // (`Generator->rewind()`) and the resumed body as called from
        // `[internal function]` (like `fiber_method`).
        let shown: &'static [u8] = match lc.as_slice() {
            b"current" => b"Generator->current",
            b"key" => b"Generator->key",
            b"next" => b"Generator->next",
            b"valid" => b"Generator->valid",
            b"rewind" => b"Generator->rewind",
            b"send" => b"Generator->send",
            b"throw" => b"Generator->throw",
            b"getreturn" => b"Generator->getReturn",
            _ => return self.generator_method_inner(gs_rc, &lc, args),
        };
        // Reading a started generator runs no PHP code: no frames to show.
        if matches!(lc.as_slice(), b"current" | b"key" | b"valid") && !matches!(gs_rc.borrow().status, GenStatus::NotStarted) {
            return self.generator_method_inner(gs_rc, &lc, args);
        }
        self.host_calls.push((self.frames.len(), shown, args.iter().map(Zval::deref_clone).collect()));
        let mut r = self.generator_method_inner(gs_rc, &lc, args);
        if let Err(e) = &mut r {
            if !matches!(e, PhpError::Thrown(_) | PhpError::Exit(_) | PhpError::FatalAt { .. }) {
                self.note_host_frame(); // an engine error of the method itself
                self.eager_throwable(e);
            }
        }
        r = self.host_call_leave(true, r);
        self.native_frame = None;
        r
    }

    /// A builtin method raising its own error (no frame pushed since it was
    /// entered): its recorded host call becomes the trace's builtin frame.
    fn note_host_frame(&mut self) {
        let n = self.frames.len();
        if let Some((_, name, args)) = self.host_calls.last().filter(|h| h.0 == n && n > 0).cloned() {
            self.record_native_frame(n - 1, name, &args);
        }
    }

    fn generator_method_inner(&mut self, gs_rc: Rc<RefCell<GenState>>, lc: &[u8], args: Vec<Zval>) -> Result<Zval, PhpError> {
        match lc {
            b"current" => {
                self.ensure_started(&gs_rc)?;
                Ok(gs_rc.borrow().cur_val.clone())
            }
            b"key" => {
                self.ensure_started(&gs_rc)?;
                Ok(gs_rc.borrow().cur_key.clone())
            }
            b"next" => {
                self.ensure_started(&gs_rc)?;
                self.resume_generator(&gs_rc, Zval::Null)?;
                Ok(Zval::Null)
            }
            b"valid" => {
                self.ensure_started(&gs_rc)?;
                let valid = !matches!(gs_rc.borrow().status, GenStatus::Done);
                Ok(Zval::Bool(valid))
            }
            b"rewind" => {
                self.ensure_started(&gs_rc)?;
                if gs_rc.borrow().advanced {
                    return Err(self.gen_exception("Cannot rewind a generator that was already run"));
                }
                Ok(Zval::Null)
            }
            b"send" => {
                // Deliver `$value` as the suspended `yield`'s result and advance;
                // an unstarted generator is primed first (GEN-2). Returns the next
                // yielded value (NULL once the generator is done).
                let value = args.into_iter().next().unwrap_or(Zval::Null);
                if matches!(gs_rc.borrow().status, GenStatus::NotStarted) {
                    self.resume_generator(&gs_rc, Zval::Null)?;
                }
                self.resume_generator(&gs_rc, value)?;
                Ok(gs_rc.borrow().cur_val.clone())
            }
            b"throw" => {
                // zend_generator::throw: prime a fresh generator, then raise the
                // exception at its current `yield` (a finished one rethrows here).
                let exc = args.into_iter().next().unwrap_or(Zval::Null);
                let thr = self.throwable_id;
                if !matches!((&exc, thr), (Zval::Object(o), Some(t)) if self.is_throwable_class(o.borrow().class_id as ClassId, t)) {
                    return Err(PhpError::TypeError(format!(
                        "Generator::throw(): Argument #1 ($exception) must be of type Throwable, {} given",
                        exc.type_name_for_error()
                    )));
                }
                self.ensure_started(&gs_rc)?;
                if matches!(gs_rc.borrow().status, GenStatus::Done) {
                    return Err(PhpError::Thrown(exc));
                }
                self.resume_generator_inj(&gs_rc, Zval::Null, Some(PhpError::Thrown(exc)))?;
                Ok(gs_rc.borrow().cur_val.clone())
            }
            b"getreturn" => {
                // PHP auto-primes: getReturn() on a fresh generator starts it (so a
                // body that returns before any yield exposes its value); before the
                // body has returned, it is an error (GEN-2).
                self.ensure_started(&gs_rc)?;
                if !matches!(gs_rc.borrow().status, GenStatus::Done) || matches!(gs_rc.borrow().ret, Zval::Undef) {
                    return Err(self
                        .gen_exception("Cannot get return value of a generator that hasn't returned"));
                }
                Ok(gs_rc.borrow().ret.clone())
            }
            other => Err(PhpError::Error(format!(
                "Call to undefined method Generator::{}()",
                String::from_utf8_lossy(other)
            ))),
        }
    }

    /// The current status of fiber `id` (GEN-4); a missing entry means the fiber
    /// has not been started yet.
    pub(super) fn fiber_status(&self, id: u32) -> Option<FiberStatus> {
        self.fibers.get(&id).map(|s| s.status)
    }

    /// Run a fiber's frame segment at `baseline` until it suspends, its callable
    /// returns, or it throws (GEN-4). Shared by `start`/`resume`. Returns the
    /// value to hand back to the caller (the `Fiber::suspend` value, or NULL on
    /// termination); an exception that escapes the fiber propagates to the caller.
    pub(super) fn drive_fiber(&mut self, id: u32, obj: &Zval, baseline: usize) -> Result<Zval, PhpError> {
        self.drive_fiber_inj(id, obj, baseline, None)
    }

    /// [`Self::drive_fiber`], first raising `inject` at the fiber's suspend
    /// point (`Fiber::throw`).
    fn drive_fiber_inj(&mut self, id: u32, obj: &Zval, baseline: usize, mut inject: Option<PhpError>) -> Result<Zval, PhpError> {
        let closing = matches!((&inject, obj), (Some(PhpError::Thrown(Zval::Object(a))), Zval::Object(b)) if Rc::ptr_eq(a, b));
        self.fiber_stack.push(FiberContext { id, baseline, obj: obj.clone(), closing });
        // `@` is per-execution-context: park the caller's suppression state and
        // run the fiber body under its OWN (restored from its last suspend), so
        // `@$fiber->start()` does not silence diagnostics inside the fiber.
        // The caller's silence also masked `error_level` (BEGIN_SILENCE) —
        // unmask to its pre-`@` value for the fiber body, and re-apply the
        // fiber's own mask if it suspended inside a `@` of its own.
        let caller_depth = std::mem::take(&mut self.suppress_depth);
        let caller_marks = std::mem::take(&mut self.suppress_marks);
        let caller_silence = std::mem::take(&mut self.silence_saved);
        if let Some(&(outer, _)) = caller_silence.first() {
            self.error_level = outer;
        }
        if let Some(st) = self.fibers.get_mut(&id) {
            let (d, m, s) = std::mem::take(&mut st.suppress);
            self.suppress_depth = d;
            self.suppress_marks = m;
            // Parked frame indices are relative to the fiber's baseline.
            self.silence_saved = s.into_iter().map(|(l, f)| (l, f + baseline)).collect();
            if !self.silence_saved.is_empty() && self.error_level & !4437 != 0 {
                self.error_level &= 4437;
            }
        }
        let outcome = loop {
            let step = match inject.take() {
                Some(e) => Err(e),
                None => self.run_loop(baseline),
            };
            match step {
                Ok(exit) => break Ok(exit),
                Err(e) => match self.unwind(e, baseline) {
                    None => continue,
                    Some(e) => break Err(e),
                },
            }
        };
        self.fiber_stack.pop();
        // Park the fiber's suppression state (survives a suspend inside `@`)
        // and restore the caller's — including the caller's silence mask on
        // `error_level` (its region is still open). A fiber suspended inside
        // its own `@` unmasks first (conditionally, END_SILENCE style), so an
        // error_reporting() write inside the fiber still propagates out.
        let fiber_depth = std::mem::replace(&mut self.suppress_depth, caller_depth);
        let fiber_marks = std::mem::replace(&mut self.suppress_marks, caller_marks);
        let fiber_silence: Vec<(i64, usize)> =
            std::mem::replace(&mut self.silence_saved, caller_silence).into_iter().map(|(l, f)| (l, f.saturating_sub(baseline))).collect();
        if let Some(&(outer, _)) = fiber_silence.first() {
            if self.error_level & !4437 == 0 && outer & !4437 != 0 {
                self.error_level = outer;
            }
        }
        if !self.silence_saved.is_empty() && self.error_level & !4437 != 0 {
            self.error_level &= 4437;
        }
        if let Some(st) = self.fibers.get_mut(&id) {
            st.suppress = (fiber_depth, fiber_marks, fiber_silence);
        }
        match outcome {
            Ok(RunExit::Suspended { value }) => {
                // `Fiber::suspend` already parked frames[baseline..] into the entry.
                if let Some(st) = self.fibers.get_mut(&id) {
                    st.status = FiberStatus::Suspended;
                }
                Ok(value)
            }
            Ok(RunExit::Returned(v)) => {
                if let Some(st) = self.fibers.get_mut(&id) {
                    st.status = FiberStatus::Terminated;
                    st.ret = v;
                }
                Ok(Zval::Null)
            }
            Ok(RunExit::Yielded { .. }) => {
                unreachable!("a fiber callable does not `yield` at its own baseline")
            }
            Err(e) => {
                // The exception escaped the fiber: it terminates and the error
                // propagates out of start()/resume(). `unwind` left the dead
                // baseline frame; drop the whole segment, noting what it held.
                while self.frames.len() > baseline {
                    let dead = self.frames.pop().expect("fiber frames above baseline");
                    self.gc_note_frame(&dead);
                    self.recycle_frame(dead);
                }
                if let Some(st) = self.fibers.get_mut(&id) {
                    st.status = FiberStatus::Terminated;
                    st.ret = Zval::Undef; // marks "threw" for getReturn()
                }
                Err(e)
            }
        }
    }

    /// `$fiber->start(...$args)` (GEN-4): invoke the fiber's callable as a fresh
    /// frame and run it to the first suspend or to completion.
    pub(super) fn fiber_start(&mut self, obj: &Zval, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let id = match obj {
            Zval::Object(o) => o.borrow().id,
            _ => unreachable!("fiber_start on a non-object"),
        };
        if self.fiber_status(id).is_some() {
            return Err(self.fiber_error("Cannot start a fiber that has already been started"));
        }
        let callable = match obj {
            Zval::Object(o) => {
                let key = self.host_prop_key(o.borrow().class_id as usize, b"__callable");
                o.borrow().props.get(key.as_slice()).cloned().unwrap_or(Zval::Null)
            }
            _ => Zval::Null,
        };
        self.fibers.insert(
            id,
            FiberState {
                status: FiberStatus::Running,
                parked: Vec::new(),
                ret: Zval::Null,
                suppress: (0, Vec::new(), Vec::new()),
            },
        );
        let baseline = self.frames.len();
        self.host_weak = true; // called by the engine: weak types, no call site
        let entered = self.invoke_value(callable, args);
        self.host_weak = false;
        entered?;
        if self.frames.len() != baseline + 1 {
            // A non-closure callable (builtin / generator function) did not push a
            // plain fiber frame; out of scope.
            while self.frames.len() > baseline {
                let dead = self.frames.pop().expect("frames above baseline");
                self.gc_note_frame(&dead);
                self.recycle_frame(dead);
            }
            self.fibers.remove(&id);
            return Err(PhpError::Error(
                "VM: fiber callable must be a closure or function (other callables unsupported)"
                    .to_string(),
            ));
        }
        self.drive_fiber(id, obj, baseline)
    }

    /// `$fiber->resume($value)` (GEN-4): restore the parked segment, deliver
    /// `$value` as the suspended `Fiber::suspend`'s result, and run on.
    pub(super) fn fiber_resume(&mut self, obj: &Zval, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let id = match obj {
            Zval::Object(o) => o.borrow().id,
            _ => unreachable!("fiber_resume on a non-object"),
        };
        if self.fiber_status(id) != Some(FiberStatus::Suspended) {
            return Err(self.fiber_error("Cannot resume a fiber that is not suspended"));
        }
        let value = args.into_iter().next().unwrap_or(Zval::Null);
        let parked = std::mem::take(&mut self.fibers.get_mut(&id).expect("fiber state").parked);
        let baseline = self.frames.len();
        self.frames.extend(parked);
        // The suspended `Fiber::suspend(...)` call evaluates to the resume value.
        self.frames.last_mut().expect("restored fiber frame").stack.push(value);
        self.fibers.get_mut(&id).expect("fiber state").status = FiberStatus::Running;
        self.drive_fiber(id, obj, baseline)
    }

    /// `$fiber->throw($e)`: resume the suspended fiber by throwing `$e` from
    /// its `Fiber::suspend()` call.
    fn fiber_throw(&mut self, obj: &Zval, id: u32, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let exc = args.into_iter().next().unwrap_or(Zval::Null);
        let thr = self.throwable_id;
        if !matches!((&exc, thr), (Zval::Object(o), Some(t)) if self.is_throwable_class(o.borrow().class_id as ClassId, t)) {
            return Err(PhpError::TypeError(format!(
                "Fiber::throw(): Argument #1 ($exception) must be of type Throwable, {} given",
                exc.type_name_for_error()
            )));
        }
        let parked = std::mem::take(&mut self.fibers.get_mut(&id).expect("fiber state").parked);
        let baseline = self.frames.len();
        self.frames.extend(parked);
        self.fibers.get_mut(&id).expect("fiber state").status = FiberStatus::Running;
        self.drive_fiber_inj(id, obj, baseline, Some(PhpError::Thrown(exc)))
    }

    /// A dying `Fiber` object: a suspended fiber is unwound first — Zend's
    /// graceful exit runs its `finally` blocks, no `catch` — by raising the
    /// fiber object itself (not a Throwable, so no handler matches it) at the
    /// suspend point. Then its state and parked frames go.
    pub(super) fn fiber_destroy(&mut self, obj: &Zval, id: u32) -> Result<(), PhpError> {
        let mut r = Ok(());
        if self.fiber_status(id) == Some(FiberStatus::Suspended) {
            let parked = std::mem::take(&mut self.fibers.get_mut(&id).expect("fiber state").parked);
            let baseline = self.frames.len();
            self.frames.extend(parked);
            self.fibers.get_mut(&id).expect("fiber state").status = FiberStatus::Running;
            let is_obj = |v: &Zval| matches!((v, obj), (Zval::Object(a), Zval::Object(b)) if Rc::ptr_eq(a, b));
            // Zend's trace shows the destroyed fiber's frame as called from
            // `[internal function]`, with no builtin frame of its own.
            self.host_calls.push((baseline, b"", Vec::new()));
            let out = self.drive_fiber_inj(id, obj, baseline, Some(PhpError::Thrown(obj.clone())));
            self.host_calls.pop();
            if self.uncaught_throwable.as_ref().is_some_and(is_obj) {
                self.uncaught_throwable = None;
            }
            r = match out {
                Err(PhpError::Thrown(v)) if is_obj(&v) => Ok(()),
                Err(e) => Err(e),
                Ok(_) => Ok(()),
            };
        }
        if let Some(st) = self.fibers.remove(&id) {
            for f in &st.parked {
                self.gc_note_frame(f);
            }
            self.gc_note(&st.ret);
        }
        r
    }

    /// Dispatch a `Fiber` instance method (GEN-4), returning the value to leave on
    /// the caller's stack. `Fiber::suspend`/`getCurrent` are static and handled at
    /// the `StaticCall` site instead.
    pub(super) fn fiber_method(
        &mut self,
        obj: &Zval,
        method: &[u8],
        args: Vec<Zval>,
    ) -> Result<Zval, PhpError> {
        let id = match obj {
            Zval::Object(o) => o.borrow().id,
            _ => unreachable!("fiber_method on a non-object"),
        };
        let lc = method.to_ascii_lowercase();
        // Zend's trace shows the method as an internal frame (`Fiber->start()`),
        // and the fiber's own first frame as called from `[internal function]`.
        let shown: Option<&'static [u8]> = match lc.as_slice() {
            b"start" => Some(b"Fiber->start"),
            b"resume" => Some(b"Fiber->resume"),
            b"throw" => Some(b"Fiber->throw"),
            b"getreturn" => Some(b"Fiber->getReturn"),
            b"__construct" => Some(b"Fiber->__construct"),
            _ => None,
        };
        let Some(shown) = shown else { return self.fiber_method_inner(obj, id, &lc, args) };
        let top = self.frames.len() - 1;
        self.record_native_frame(top, shown, &args);
        self.host_calls.push((self.frames.len(), shown, args.iter().map(Zval::deref_clone).collect()));
        let r = self.fiber_method_inner(obj, id, &lc, args);
        let r = self.host_call_leave(true, r);
        self.native_frame = None;
        r
    }

    fn fiber_method_inner(&mut self, obj: &Zval, id: u32, lc: &[u8], args: Vec<Zval>) -> Result<Zval, PhpError> {
        match lc {
            b"__construct" => {
                let Zval::Object(o) = obj else { unreachable!("fiber_method on a non-object") };
                let key = self.host_prop_key(o.borrow().class_id as usize, b"__callable");
                if !matches!(o.borrow().props.get(key.as_slice()), None | Some(Zval::Null)) {
                    return Err(self.fiber_error("Cannot call constructor twice"));
                }
                o.borrow_mut().props.set(&key, args.into_iter().next().unwrap_or(Zval::Null));
                Ok(Zval::Null)
            }
            b"start" => self.fiber_start(obj, args),
            b"resume" => self.fiber_resume(obj, args),
            b"getreturn" => match self.fibers.get(&id) {
                Some(st) if st.status == FiberStatus::Terminated && matches!(st.ret, Zval::Undef) => {
                    Err(self.fiber_error("Cannot get fiber return value: The fiber threw an exception"))
                }
                Some(st) if st.status == FiberStatus::Terminated => Ok(st.ret.clone()),
                None => Err(self.fiber_error("Cannot get fiber return value: The fiber has not been started")),
                _ => Err(self.fiber_error("Cannot get fiber return value: The fiber has not returned")),
            },
            b"isstarted" => Ok(Zval::Bool(self.fiber_status(id).is_some())),
            b"issuspended" => {
                Ok(Zval::Bool(self.fiber_status(id) == Some(FiberStatus::Suspended)))
            }
            b"isrunning" => Ok(Zval::Bool(self.fiber_status(id) == Some(FiberStatus::Running))),
            b"isterminated" => {
                Ok(Zval::Bool(self.fiber_status(id) == Some(FiberStatus::Terminated)))
            }
            b"throw" if self.fiber_status(id) != Some(FiberStatus::Suspended) => {
                Err(self.fiber_error("Cannot resume a fiber that is not suspended"))
            }
            b"throw" => self.fiber_throw(obj, id, args),
            other => Err(PhpError::Error(format!(
                "Call to undefined method Fiber::{}()",
                String::from_utf8_lossy(other)
            ))),
        }
    }
}
