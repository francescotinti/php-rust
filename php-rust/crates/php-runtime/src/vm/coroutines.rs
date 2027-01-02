//! VM coroutines logic, extracted from vm/mod.rs (no semantic change).
use super::*;

impl<'m> Vm<'m> {
    /// (lot 95) `Closure::getCurrent()`: the closure whose body makes the call.
    pub(super) fn closure_current(&self, args: &[Zval]) -> Result<Zval, PhpError> {
        if !args.is_empty() {
            return Err(PhpError::ArgumentCountError(format!("Closure::getCurrent() expects exactly 0 arguments, {} given", args.len())));
        }
        match self.frames.last().and_then(|f| f.ext.as_ref()).and_then(|e| e.closure_hold.as_ref()) {
            Some(cl) => Ok(Zval::Closure(Rc::clone(cl))),
            None => Err(PhpError::Error("Current function is not a closure".to_string())),
        }
    }

    /// Build a `Generator` handle for a freshly-bound generator-body `frame`
    /// (GEN): park the frame under a fresh id and return the `Zval::Generator` the
    /// call expression evaluates to. The body does not run until the generator is
    /// first advanced (`NotStarted`). The parked frame lives in `self.generators`
    /// — no coroutine, no `unsafe`, unlike the tree-walker's `corosensei` driver.
    pub(super) fn make_generator(&mut self, mut frame: Frame<'m>) -> Zval {
        let id = self.next_id();
        frame.ext_mut().gen_id = Some(id);
        // (S-195 lot 35) Zend's dump names a method's generator `Class::name`, a closure's `Class::{closure:…}`.
        let func_name = match frame.class {
            Some(cid) => [&self.classes[cid].name[..], b"::", &frame.func.name[..]].concat(),
            None => frame.func.name.to_vec(),
        }
        .into_boxed_slice();
        // (S-195 lot 86) The closure it was made from lives as long as the generator, finished or not (Zend).
        let hold = if frame.func.asks_self { frame.ext_mut().closure_hold.clone() } else { frame.ext_mut().closure_hold.take() }; // (`Closure::getCurrent()` reads it from the frame)
        let held = hold.map_or(Zval::Null, Zval::Closure);
        self.generators.insert(id, frame);
        Zval::Generator(Rc::new(RefCell::new(GenState {
            id,
            func_name,
            status: GenStatus::NotStarted,
            advanced: false,
            value_set: false,
            cur_key: Zval::Null,
            cur_val: Zval::Null,
            ret: Zval::Null,
            held,
            auto_key: 0,
        })))
    }

    /// Advance a generator one step (GEN): move its parked frame onto the call
    /// stack and run until it yields again, returns, or throws an uncaught
    /// exception. Mirrors `eval::resume_generator` for the status guards and
    /// auto-key resolution. `sent` is the value the suspended `yield` expression
    /// evaluates to (NULL for `next()`/`foreach`).
    /// S-195 p.58: what `yield $plainVar` raised reading its operand (the compiler put the delivery point BEFORE it) is
    /// delivered with the generator's frame back on the stack — its frame and line, like PHP — but outside the run of
    /// its body: a throwing handler reaches the resumer, never a `try` or `finally` of the generator, whose frame is
    /// dropped (the caller marks it done). Still `Running` meanwhile.
    #[cold]
    #[inline(never)]
    fn diag_after_yield(&mut self, id: u32) -> Result<(), PhpError> {
        let Some(frame) = self.generators.remove(&id) else { return Ok(()) };
        self.frames.push(frame);
        let line = self.cur_line(self.frames.len() - 1);
        let r = self.flush_diags(line);
        let mut frame = self.frames.pop().expect("generator frame");
        if r.is_ok() {
            self.generators.insert(id, frame);
        } else {
            self.gc_note_frame(&mut frame);
            self.recycle_frame(frame);
        }
        r
    }

    pub(super) fn resume_generator(&mut self, gs_rc: &Rc<RefCell<GenState>>, sent: Zval) -> Result<(), PhpError> {
        self.resume_generator_inject(gs_rc, sent, None)
    }

    /// `Generator::throw()` (S-195 p.63): the exception is raised inside the generator, at the `yield` it is suspended
    /// on (a `try` around it catches), and the generator runs on to its next `yield`. Thrown into a generator that
    /// delegates (`yield from`), it goes to the innermost one first; one that is over throws at the caller.
    pub(super) fn gen_throw(&mut self, gs_rc: &Rc<RefCell<GenState>>, e: PhpError) -> Result<(), PhpError> {
        let (id, status) = { let gs = gs_rc.borrow(); (gs.id, gs.status) };
        if matches!(status, GenStatus::Done) {
            return Err(e);
        }
        let inner = self.generators.get(&id).and_then(|f| f.ext()).and_then(|x| match &x.yield_from {
            Some(YieldFromState::Gen { rc, .. }) => Some(Rc::clone(rc)),
            _ => None,
        });
        let Some(inner) = inner else { return self.resume_generator_inject(gs_rc, Zval::Null, Some(e)) };
        match self.gen_throw(&inner, e) {
            Err(e) => self.resume_generator_inject(gs_rc, Zval::Null, Some(e)),
            Ok(()) if matches!(inner.borrow().status, GenStatus::Done) => self.resume_generator(gs_rc, Zval::Null),
            Ok(()) => {
                let (k, v) = { let i = inner.borrow(); (i.cur_key.clone(), i.cur_val.clone()) };
                let mut gs = gs_rc.borrow_mut();
                gs.cur_key = k;
                gs.cur_val = v;
                Ok(())
            }
        }
    }

    fn resume_generator_inject(&mut self, gs_rc: &Rc<RefCell<GenState>>, sent: Zval, mut inject: Option<PhpError>) -> Result<(), PhpError> {
        // S-195: what the resumer left pending is delivered at the resume site, not at a delivery point inside a
        // `try` the generator is parked in (`Vm::diag_point`).
        if self.diags_pending() && !self.in_error_handler && matches!(gs_rc.borrow().status, GenStatus::Suspended) {
            let id = gs_rc.borrow().id;
            if self.generators.get(&id).is_some_and(|f| f.func.ops.iter().any(|o| matches!(o, Op::Nop))) {
                let line = self.frames.len().checked_sub(1).map_or(0, |t| self.cur_line(t));
                self.flush_diags(line)?;
            }
        }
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
        // Run the body until it yields/returns; route its *own* exceptions through
        // `unwind` with the generator frame as the floor, so a `try` inside the
        // generator is honoured and an uncaught throw surfaces at the resume site.
        let outcome = loop {
            let r = match inject.take() {
                Some(e) => Err(e),
                None => self.run_loop(baseline),
            };
            match r {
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
                if self.diags_pending() && !self.in_error_handler {
                    self.yield_value_early(gs_rc, &value);
                    if let Err(e) = self.diag_after_yield(id) {
                        // The handler threw: the generator is over, like one whose body threw (the arm below).
                        let mut gs = gs_rc.borrow_mut();
                        gs.status = GenStatus::Done; // (lot 84: what it last yielded stays its own until it is destroyed, as below)
                        gs.ret = Zval::Undef;
                        return Err(e);
                    }
                }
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
                let old = (std::mem::replace(&mut gs.cur_key, resolved), std::mem::replace(&mut gs.cur_val, value));
                (gs.status, gs.value_set) = (GenStatus::Suspended, true);
                drop(gs);
                self.gc_note_dying(&old.0); // what the previous `yield` handed out dies here when no one kept it
                self.gc_note_dying(&old.1);
                Ok(())
            }
            Ok(RunExit::Returned(v)) => {
                // The body returned; `Op::Ret` already popped the generator frame. What `return $plainVar` raised is
                // delivered while the generator still runs (S-195 p.65).
                let r = if self.diags_pending() && !self.in_error_handler { let line = self.frames.len().checked_sub(1).map_or(0, |t| self.cur_line(t)); self.flush_diags(line) } else { Ok(()) };
                let mut gs = gs_rc.borrow_mut();
                gs.ret = if matches!(v, Zval::Undef) { Zval::Null } else { v }; // (Undef is the mark of a generator that ended without returning)
                // (S-195 lot 84) What it last yielded stays its own until the generator is destroyed (Zend keeps
                // `generator->value`/`key`; `current()` and `key()` of a finished generator answer NULL).
                gs.status = GenStatus::Done;
                r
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
                // Zend's `return $undefined` has its NULL in place when the error handler throws: that generator did return.
                let at_ret = dead.ip == dead.func.ops.len() + 1; // (the mark `gen_ret_diags` leaves when the handler throws at the Ret op)
                // (S-195 lot 83) A destructor of what the frame held threw: its exception goes on in place of the one
                // in flight, which becomes its `previous` — as in `unwind` for an ordinary frame (cure 93).
                let saved = self.landing_carry.replace(None);
                self.kill_unwound(dead);
                let carried = std::mem::replace(&mut self.landing_carry, saved).flatten();
                {
                    let mut gs = gs_rc.borrow_mut();
                    gs.status = GenStatus::Done;
                    gs.ret = if at_ret { Zval::Null } else { Zval::Undef }; // Undef: over without a return, getReturn() and `yield from` refuse it
                }
                let Some(n) = carried.filter(|_| !matches!(e, PhpError::Exit(_) | PhpError::FatalAt { .. })) else { return Err(e) };
                let prev = match &e { PhpError::Thrown(v) => Some(v.clone()), _ => self.uncaught_throwable.clone() };
                if let Some(Zval::Object(o)) = &prev {
                    let o = Rc::clone(o);
                    self.set_previous(&n, &o, prev.expect("the exception in flight"));
                }
                self.uncaught_throwable = None;
                Err(PhpError::Thrown(Zval::Object(n)))
            }
        }
    }

    /// Prime a `NotStarted` generator to its first `yield` (GEN); a no-op
    /// otherwise. Mirrors `eval::ensure_started`.
    pub(super) fn ensure_started(&mut self, gs_rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        let (status, set, id) = { let gs = gs_rc.borrow(); (gs.status, gs.value_set, gs.id) };
        match status {
            GenStatus::NotStarted => self.resume_generator(gs_rc, Zval::Null),
            // S-195 p.65: asked for its first value while it runs towards it (from an error handler, say).
            GenStatus::Running if !set && !self.gen_delegating(id) => Err(PhpError::Error("Cannot resume an already running generator".to_string())),
            GenStatus::Suspended => self.gen_sync(gs_rc, id), // (lot 85) a delegate shared with another consumer
            _ => Ok(()),
        }
    }

    /// Synthesize a plain `Exception` carrying `msg`, for the generator misuse
    /// errors PHP raises as `Exception` (rewind-after-run, getReturn-before-return)
    /// — the tree-walker raises these as `Error`; the VM matches real PHP. Falls
    /// back to an engine `Error` if the prelude has no `Exception`.
    pub(super) fn gen_exception(&mut self, msg: &str) -> PhpError {
        match self.class_index.get(&b"exception"[..]).copied() {
            Some(cid) => match self.synthesize_throwable(cid, msg) {
                Ok(obj) => PhpError::Thrown(obj),
                Err(e) => e,
            },
            None => PhpError::Error(msg.to_string()),
        }
    }

    /// Push a frame whose arguments are bound already, or hand its `Generator` to the caller when the function
    /// is one (a `__call` written with `yield`).
    pub(super) fn push_bound(&mut self, frame: Frame<'m>) {
        match self.frames.len().checked_sub(1) {
            Some(caller) if frame.func.is_generator => {
                let gen = self.make_generator(frame);
                self.frames[caller].stack.push(gen);
            }
            _ => self.frames.push(frame),
        }
    }

    /// A `FiberError` carrying `msg` (an engine `Error` if the prelude has none).
    pub(super) fn fiber_error(&mut self, msg: &str) -> PhpError {
        match self.class_index.get(&b"fibererror"[..]).copied() {
            Some(cid) => match self.synthesize_throwable(cid, msg) {
                Ok(obj) => PhpError::Thrown(obj),
                Err(e) => e,
            },
            None => PhpError::Error(msg.to_string()),
        }
    }

    /// (S-195 lot 84) `current()`: NULL once the generator is over, whatever it still holds.
    fn gen_cur(gs_rc: &Rc<RefCell<GenState>>) -> Zval {
        let gs = gs_rc.borrow();
        if matches!(gs.status, GenStatus::Done) { Zval::Null } else { gs.cur_val.deref_clone() }
    }

    /// Dispatch a built-in `Generator` method (GEN), returning the value to leave
    /// on the caller's stack. Mirrors `eval::generator_method`.
    pub(super) fn generator_method(
        &mut self,
        gs_rc: Rc<RefCell<GenState>>,
        method: &[u8],
        args: Vec<Zval>,
    ) -> Result<Zval, PhpError> {
        match method.to_ascii_lowercase().as_slice() {
            b"current" => {
                self.ensure_started(&gs_rc)?;
                Ok(Self::gen_cur(&gs_rc))
            }
            b"key" => {
                self.ensure_started(&gs_rc)?;
                let gs = gs_rc.borrow();
                Ok(if matches!(gs.status, GenStatus::Done) { Zval::Null } else { gs.cur_key.clone() })
            }
            b"next" => {
                self.ensure_started(&gs_rc)?;
                self.gen_advance(&gs_rc, Zval::Null)?;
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
                self.gen_advance(&gs_rc, value)?;
                Ok(Self::gen_cur(&gs_rc))
            }
            b"throw" => {
                let exc = args.into_iter().next().unwrap_or(Zval::Null);
                if !self.object_implements(&exc, b"throwable") {
                    return Err(PhpError::TypeError(format!("Generator::throw(): Argument #1 ($exception) must be of type Throwable, {} given", exc.type_name_for_error())));
                }
                self.ensure_started(&gs_rc)?;
                self.gen_throw(&gs_rc, PhpError::Thrown(exc))?;
                Ok(Self::gen_cur(&gs_rc))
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
    pub(super) fn drive_fiber(&mut self, id: u32, obj: &Zval, baseline: usize, pad: usize) -> Result<Zval, PhpError> {
        self.fiber_stack.push(FiberContext { id, baseline, pad, obj: obj.clone() });
        // `@` is per-execution-context: park the caller's suppression state and
        // run the fiber body under its OWN (restored from its last suspend), so
        // `@$fiber->start()` does not silence diagnostics inside the fiber.
        // The caller's silence also masked `error_level` (BEGIN_SILENCE) —
        // unmask to its pre-`@` value for the fiber body, and re-apply the
        // fiber's own mask if it suspended inside a `@` of its own.
        let caller_depth = std::mem::take(&mut self.suppress_depth);
        let caller_marks = std::mem::take(&mut self.suppress_marks);
        let caller_silence = std::mem::take(&mut self.silence_saved);
        if let Some(&outer) = caller_silence.first() {
            self.error_level = outer;
        }
        if let Some(st) = self.fibers.get_mut(&id) {
            let (d, m, s) = std::mem::take(&mut st.suppress);
            self.suppress_depth = d;
            self.suppress_marks = m;
            self.silence_saved = s;
            if !self.silence_saved.is_empty() && self.error_level & !4437 != 0 {
                self.error_level &= 4437;
            }
        }
        let outcome = self.fiber_leg(id, baseline);
        self.fiber_stack.pop();
        // Park the fiber's suppression state (survives a suspend inside `@`)
        // and restore the caller's — including the caller's silence mask on
        // `error_level` (its region is still open). A fiber suspended inside
        // its own `@` unmasks first (conditionally, END_SILENCE style), so an
        // error_reporting() write inside the fiber still propagates out.
        let fiber_depth = std::mem::replace(&mut self.suppress_depth, caller_depth);
        let fiber_marks = std::mem::replace(&mut self.suppress_marks, caller_marks);
        let fiber_silence = std::mem::replace(&mut self.silence_saved, caller_silence);
        if let Some(&outer) = fiber_silence.first() {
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
                        self.kill_unwound(dead);
                }
                if let Some(st) = self.fibers.get_mut(&id) {
                    st.status = FiberStatus::Terminated;
                    st.ret = Zval::Undef; // threw: getReturn() refuses
                }
                Err(e)
            }
        }
    }

    /// One leg of fiber `id` — from `baseline` until it suspends, returns or throws — run on the fiber's OWN
    /// native stack (S-195 p.93, `php-fiber`): the native frames of a nested drive belong to the fiber, not to
    /// whoever resumed it.
    fn fiber_leg(&mut self, id: u32, baseline: usize) -> Result<RunExit, PhpError> {
        let Some(st) = self.fibers.get_mut(&id) else { return Ok(RunExit::Returned(Zval::Null)) };
        st.leg = baseline;
        // The nested drives parked with the fiber count again while it runs, and not while it is parked.
        let cb_base = self.cb_log.0;
        self.cb_log.0 += std::mem::take(&mut st.cb);
        let mut stack = match st.stack.take() {
            Some(stack) => stack,
            None => match php_fiber::Stack::new(Self::fiber_entry, u64::from(id)) {
                Ok(stack) => stack,
                Err(e) => return Err(PhpError::Error(format!("Fiber stack allocation failed: {e}"))),
            },
        };
        // Flags a nested drive holds up while it runs belong to the context that raised them.
        let held = (std::mem::take(&mut self.widen_off), std::mem::take(&mut self.host_weak), std::mem::take(&mut self.zpp_off));
        let status = stack.resume(self);
        (self.widen_off, self.host_weak, self.zpp_off) = held;
        let nested = self.cb_log.0.saturating_sub(cb_base);
        self.cb_log.0 = cb_base;
        let Some(st) = self.fibers.get_mut(&id) else { return Ok(RunExit::Returned(Zval::Null)) };
        if status == php_fiber::Status::Suspended {
            st.stack = Some(stack);
            st.cb = if st.pinned.is_some() { nested } else { 0 };
        }
        st.out.take().unwrap_or(Ok(RunExit::Returned(Zval::Null)))
    }

    /// The first frame of a fiber's native stack: one leg per resume. A suspend with no native frame in between
    /// comes back here as `RunExit::Suspended` and parks at this level, so the next leg may run at another depth.
    fn fiber_entry(vm: &mut Vm<'m>, susp: php_fiber::Suspender<Vm<'m>>, id: u64) {
        let id = id as u32;
        match vm.fibers.get_mut(&id) {
            Some(st) => st.susp = Some(susp),
            None => return,
        }
        loop {
            let Some(baseline) = vm.fibers.get(&id).map(|st| st.leg) else { return };
            // `Fiber::throw()`: the exception is raised at the `Fiber::suspend()` the fiber is parked on.
            let mut inject = vm.fibers.get_mut(&id).and_then(|st| st.inject.take());
            let outcome = loop {
                match inject.take().map_or_else(|| vm.run_loop(baseline), Err) {
                    Ok(exit) => break Ok(exit),
                    Err(e) => match vm.unwind(e, baseline) {
                        None => continue,
                        Some(e) => break Err(e),
                    },
                }
            };
            let parked = matches!(outcome, Ok(RunExit::Suspended { .. }));
            match vm.fibers.get_mut(&id) {
                Some(st) => st.out = Some(outcome),
                None => return,
            }
            if !parked {
                return;
            }
            susp.suspend(vm);
        }
    }

    /// `__fiber_cb($callback)` (internal, first statement of the prelude's `Fiber::__construct`): Zend's Z_PARAM_FUNC.
    pub(super) fn ho_fiber_cb(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        if let Some(a) = args.first() {
            self.zpp_callable(b"Fiber::__construct", 0, "callback", false, a, None)?;
        }
        Ok(Zval::Null)
    }

    /// A failure of `Fiber::suspend()` itself: the static call is a frame of its trace.
    #[cold]
    #[inline(never)]
    pub(super) fn fiber_suspend_error(&mut self, msg: &str, args: &[Zval]) -> PhpError {
        let shown: Vec<Zval> = args.iter().filter(|a| !matches!(a, Zval::ArgPlace(_))).cloned().collect();
        let at = self.native_method(b"Fiber", b"suspend", &shown);
        let e = self.fiber_error(msg);
        self.native_calls.truncate(at);
        e
    }

    /// `Fiber::suspend()` reached through a nested drive (a generator body, a builtin's callback, a magic method,
    /// a destructor): native frames sit between this frame and the fiber's entry, so the fiber's own native stack
    /// is parked with them — what Zend does everywhere but in tick functions and signal handlers. Returns when the
    /// fiber is resumed: its frames are back at the same indices and the resume value is on this frame's stack.
    #[cold]
    #[inline(never)]
    pub(super) fn fiber_suspend_native(&mut self, id: u32, fb: usize, top: usize, mut args: Vec<Zval>) -> Result<(), PhpError> {
        if self.fiber_closing(id) {
            return Err(self.fiber_suspend_error("Cannot suspend in a force-closed fiber", &args));
        }
        let Some(susp) = self.fibers.get(&id).and_then(|st| st.susp).filter(|_| !super::php85::fiber_switch_blocked()) else {
            return Err(self.fiber_suspend_error("Cannot switch fibers in current execution context", &args));
        };
        if args.iter().any(|a| matches!(a, Zval::ArgPlace(_))) {
            self.materialize_arg_places(top, &mut args, None)?;
        }
        let value = args.into_iter().next().map(decay_arg).unwrap_or(Zval::Null);
        let parked = self.frames.split_off(fb);
        // The internal functions the fiber is inside of leave the trace with it.
        let own = self.native_calls.iter().position(|m| m.depth > fb).unwrap_or(self.native_calls.len());
        let marks = self.native_calls.split_off(own);
        let st = self.fibers.get_mut(&id).expect("running fiber state");
        st.parked = parked;
        st.marks = marks;
        st.pinned = Some(fb);
        st.out = Some(Ok(RunExit::Suspended { value }));
        let held = (self.widen_off, self.host_weak, self.zpp_off);
        susp.suspend(self);
        (self.widen_off, self.host_weak, self.zpp_off) = held;
        self.fibers.get_mut(&id).and_then(|st| st.inject.take()).map_or(Ok(()), Err)
    }

    /// Whether fiber `id` is being force-closed: it may not suspend again (Zend's ZEND_FIBER_FLAG_DESTROYED).
    pub(super) fn fiber_closing(&self, id: u32) -> bool {
        self.fibers.get(&id).is_some_and(|st| st.closing)
    }

    /// The object a force-closed fiber is resumed with (Zend's graceful exit): of a class that is no `Throwable`.
    pub(super) fn is_fiber_exit(&self, v: &Zval) -> bool {
        matches!(v, Zval::Object(o) if self.classes[o.borrow().class_id as usize].name.eq_ignore_ascii_case(b"__FiberExit"))
    }

    /// `__fiber_close($fiber)` (internal, the body of the prelude's `Fiber::__destruct`): a fiber that dies suspended
    /// is resumed one last time with an exit no `catch` takes, so that its `finally` blocks run (Zend's
    /// zend_fiber_object_destroy). What a `finally` throws meanwhile is the outcome, as from a destructor.
    pub(super) fn ho_fiber_close(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let obj = args.into_iter().next().unwrap_or(Zval::Null).deref_clone();
        let Zval::Object(o) = &obj else { return Ok(Zval::Null) };
        let id = o.borrow().id;
        let Some(cid) = self.class_index.get(&b"__fiberexit"[..]).copied() else { return Ok(Zval::Null) };
        if self.fiber_status(id) != Some(FiberStatus::Suspended) {
            return Ok(Zval::Null);
        }
        let exit = self.alloc_object(cid)?;
        self.fibers.get_mut(&id).expect("fiber state").closing = true;
        match self.fiber_resume(&obj, vec![exit], true) {
            Err(PhpError::Thrown(t)) if self.is_fiber_exit(&t) => Ok(Zval::Null),
            Err(e) => Err(e),
            Ok(_) => Ok(Zval::Null),
        }
    }

    /// The frame a trace shows as the caller of frame `i`; `None` when `i` is an inert filler under a pinned fiber.
    pub(super) fn trace_caller(&self, i: usize) -> Option<usize> {
        if self.fiber_stack.is_empty() {
            return Some(i - 1);
        }
        let filler = |j: usize| self.fiber_stack.iter().any(|c| (c.pad..c.baseline).contains(&j));
        if filler(i) {
            return None;
        }
        let mut j = i - 1;
        while j > 0 && filler(j) {
            j -= 1;
        }
        Some(j)
    }

    /// `$fiber->start(...$args)` (GEN-4): invoke the fiber's callable as a fresh
    /// frame and run it to the first suspend or to completion.
    pub(super) fn fiber_start(&mut self, obj: &Zval, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let id = match obj {
            Zval::Object(o) => o.borrow().id,
            _ => unreachable!("fiber_start on a non-object"),
        };
        if super::php85::fiber_switch_blocked() {
            return Err(self.fiber_error("Cannot switch fibers in current execution context"));
        }
        if self.fiber_status(id).is_some() {
            return Err(self.fiber_error("Cannot start a fiber that has already been started"));
        }
        if self.fiber_stack_too_small() {
            return Err(self.gen_exception("Fiber stack size is too small, it needs to be at least 32768 bytes"));
        }
        let callable = match obj {
            Zval::Object(o) => {
                let key = self.host_prop_key(o.borrow().class_id as usize, b"callable");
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
                stack: None,
                leg: 0,
                out: None,
                pinned: None,
                susp: None,
                cb: 0,
                inject: None,
                closing: false,
                marks: Vec::new(),
                suppress: (0, Vec::new(), Vec::new()),
            },
        );
        let baseline = self.frames.len();
        self.invoke_value(callable, args)?;
        if self.frames.len() != baseline + 1 {
            // A non-closure callable (builtin / generator function) did not push a
            // plain fiber frame; out of scope.
            while self.frames.len() > baseline {
                let mut dead = self.frames.pop().expect("frames above baseline");
                self.gc_note_frame(&mut dead);
                self.recycle_frame(dead);
            }
            self.fibers.remove(&id);
            return Err(PhpError::Error(
                "VM: fiber callable must be a closure or function (other callables unsupported)"
                    .to_string(),
            ));
        }
        self.drive_fiber(id, obj, baseline, baseline)
    }

    /// `$fiber->resume($value)` (GEN-4): restore the parked segment, deliver
    /// `$value` as the suspended `Fiber::suspend`'s result, and run on.
    pub(super) fn fiber_resume(&mut self, obj: &Zval, args: Vec<Zval>, throw: bool) -> Result<Zval, PhpError> {
        let id = match obj {
            Zval::Object(o) => o.borrow().id,
            _ => unreachable!("fiber_resume on a non-object"),
        };
        if super::php85::fiber_switch_blocked() {
            return Err(self.fiber_error("Cannot switch fibers in current execution context"));
        }
        if self.fiber_status(id) != Some(FiberStatus::Suspended) {
            return Err(self.fiber_error("Cannot resume a fiber that is not suspended"));
        }
        let value = args.into_iter().next().unwrap_or(Zval::Null);
        let st = self.fibers.get_mut(&id).expect("fiber state");
        let value = if throw { st.inject = Some(PhpError::Thrown(value)); Zval::Null } else { value };
        let parked = std::mem::take(&mut st.parked);
        let marks = std::mem::take(&mut st.marks);
        let pinned = st.pinned.take();
        st.status = FiberStatus::Running;
        // A fiber parked under native frames comes back at the SAME frame indices (those frames hold them): for
        // the leg, the resumer's frames above that depth step aside, or inert frames fill the gap below it.
        let depth = self.frames.len();
        let baseline = pinned.unwrap_or(depth);
        let aside = if depth > baseline { self.frames.split_off(baseline) } else { Vec::new() };
        while self.frames.len() < baseline {
            let filler = Frame::new(&self.module.main, self.module);
            self.frames.push(filler);
        }
        self.frames.extend(parked);
        // The `Fiber->resume()` in flight called the fiber's first frame, wherever that came back.
        if let Some(m) = self.native_calls.last_mut().filter(|m| m.depth == depth) {
            m.depth = baseline;
        }
        self.native_calls.extend(marks);
        // The suspended `Fiber::suspend(...)` call evaluates to the resume value.
        self.frames.last_mut().expect("restored fiber frame").stack.push(value);
        let result = self.drive_fiber(id, obj, baseline, depth.min(baseline));
        debug_assert_eq!(self.frames.len(), baseline, "a fiber leg leaves the stack at its baseline");
        self.frames.truncate(depth.min(baseline));
        self.frames.extend(aside);
        result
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
        match method.to_ascii_lowercase().as_slice() {
            b"start" => self.fiber_start(obj, args),
            b"resume" => self.fiber_resume(obj, args, false),
            b"getreturn" => match self.fiber_status(id) {
                Some(FiberStatus::Terminated) if self.fibers.get(&id).is_some_and(|st| matches!(st.ret, Zval::Undef)) => Err(self.fiber_error("Cannot get fiber return value: The fiber threw an exception")),
                Some(FiberStatus::Terminated) => Ok(self.fibers.get(&id).map_or(Zval::Null, |st| st.ret.clone())),
                None => Err(self.fiber_error("Cannot get fiber return value: The fiber has not been started")),
                Some(_) => Err(self.fiber_error("Cannot get fiber return value: The fiber has not returned")),
            },
            b"isstarted" => Ok(Zval::Bool(self.fiber_status(id).is_some())),
            b"issuspended" => {
                Ok(Zval::Bool(self.fiber_status(id) == Some(FiberStatus::Suspended)))
            }
            b"isrunning" => Ok(Zval::Bool(self.fiber_status(id) == Some(FiberStatus::Running))),
            b"isterminated" => {
                Ok(Zval::Bool(self.fiber_status(id) == Some(FiberStatus::Terminated)))
            }
            b"throw" => {
                // The argument is judged before the fiber's state, as Zend parses before it looks.
                match args.first() {
                    None => return Err(PhpError::ArgumentCountError("Fiber::throw() expects exactly 1 argument, 0 given".to_string())),
                    Some(exc) if !self.object_implements(exc, b"throwable") => {
                        return Err(PhpError::TypeError(format!("Fiber::throw(): Argument #1 ($exception) must be of type Throwable, {} given", exc.type_name_for_error())))
                    }
                    Some(_) => {}
                }
                self.fiber_resume(obj, args, true)
            }
            b"__construct" => {
                // Reached only on an already built Fiber; the argument is parsed first, as Zend does.
                match args.first() {
                    None => return Err(PhpError::ArgumentCountError("Fiber::__construct() expects exactly 1 argument, 0 given".to_string())),
                    Some(a) => self.zpp_callable(b"Fiber::__construct", 0, "callback", false, a, None)?,
                }
                Err(self.fiber_error("Cannot call constructor twice"))
            }
            other => Err(PhpError::Error(format!(
                "Call to undefined method Fiber::{}()",
                String::from_utf8_lossy(other)
            ))),
        }
    }
}
