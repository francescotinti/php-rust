//! S-190 — the Ret-boundary GC probe with a CURSOR (cura O(1) v2; criterion
//! `wp190-harness/s190-criterio-o1v2.md`).
//!
//! §3.35: a holder that dies at a callee's `Ret` releases its object at
//! `leave`, not at the end of the statement. The 22/10 cure scanned the WHOLE
//! candidate buffer at every user Ret (O(|buf|) per Ret: quadratic in
//! `array_map(fn => new A, range(1, N))`, Hoare E3). The S-186 v1 scanned only
//! this Ret's own notes (`[before..)`) and lost every death noted OUTSIDE a
//! Ret — exception unwind (`exceptions::unwind`: the landing's partial stack,
//! each popped frame, `pending_throw`), the variable displaced by `CatchMatch`,
//! operand frees — which the whole scan used to catch by ACCIDENT at the next
//! unrelated Ret (bug49893 «2 1», bug47771, bug53511, assign_coalesce_002,
//! temporary_cleaning_013 are exactly those). The cursor keeps the O(1)
//! amortised cost AND the 22/10 bytes: `gc_probe_mark` is the buffer length at
//! the last probe that actually scanned, and a Ret examines everything buffered
//! since — `gc_buf[mark..len)`.
//!
//! Invariant (completeness for HOOKED releases): let E sit at position
//! p < mark when Ret R probes. p < mark means E's last push/move happened
//! before the previous scan P, where E had count ≠ 2. Between P and R, E can
//! reach count 2 only because a holder released it, and every hooked release
//! goes through `gc_note_slow`, which MOVES a buffered entry to the tail
//! (p ≥ len(P) = mark): contradiction. What the window misses is exactly the
//! UNHOOKED drops (a temporary consumed off the operand stack: §3.35 form (2)),
//! which the end-of-statement `Op::Sweep` already owns. Buffer positions never
//! compact outside the drains (a spent slot is `None`), and every drain resets
//! the cursor (`gc_buf_reset`, plus the two in-place drains in mod.rs).
//!
//! Why no probe inside `unwind()`: it returns `Option<PhpError>` — a
//! destructor throwing inside a synchronous sweep would have no `?` channel,
//! re-entering the unwind at `ip = r.target` would land in the same `try`
//! (PHP propagates: bug53511's expected trace), and the in-flight throwable
//! parked on the stack / in `pending_throw` would be visible to the destructor
//! half-way through the landing. With the cursor, the Ret that probes already
//! has its `?` towards the caller's unwind — the same site the 22/10 used.
//!
//! Cost: the hot Ret pays one compare (`mark < len`) inline; the body below is
//! out of line (`#[inline(never)]`) so `run_loop` keeps its `bl` budget
//! (disasm gate |Δbl| ≤ 2 vs the pin, Δsp_refs ≤ +97).
use super::*;

thread_local! {
    /// (lot 61) The frame (index + 1) of the generator whose `finally` blocks a destruction is running; 0: none.
    static FORCED: std::cell::Cell<usize> = const { std::cell::Cell::new(0) };
}

/// (lot 61) `yield from` reached by the `finally` of a generator being destroyed: refused before the delegate starts.
#[inline]
pub(super) fn forced(top: usize) -> Result<(), PhpError> {
    if FORCED.with(|c| c.get()) == top + 1 { return forced_err(); }
    Ok(())
}

#[cold]
#[inline(never)]
fn forced_err() -> Result<(), PhpError> {
    Err(PhpError::Error("Cannot use \"yield from\" in a force-closed generator".to_string()))
}

/// S-192 (criterion `wp192-harness/s192-criterio-candidate.md`, lever B): the
/// memoised answer of the by-name lookup of `__destruct` (kind 0) and
/// `__construct` (kind 1) for one class id. `class` is the address of the
/// class the answer was computed for: a different class at the same id (a
/// stub replaced by the real class) invalidates the entry.
#[derive(Clone, Copy, Default)]
pub(super) struct MagicMemo {
    class: usize,
    state: [u8; 6], // 0 = not asked yet, 1 = absent, 2 = `hit`
    hit: [(u32, u32); 6],
}

impl<'m> Vm<'m> {
    /// `resolve_method_runtime(classes, cid, "__destruct" | "__construct")`
    /// through the per-VM memo: the GC asks the first for every dying object
    /// (almost always a miss, which walks the whole parent chain) and `new`
    /// asks the second at every instantiation. Same answer by construction
    /// once the class and its ancestors are linked — which holds for every
    /// class that has an instance or is being instantiated.
    pub(super) fn magic_method(&self, cid: ClassId, kind: usize) -> Option<(ClassId, usize)> {
        const NAMES: [&[u8]; 6] = [b"__destruct", b"__construct", b"__get", b"__set", b"__isset", b"__unset"]; // 2..=5: S-194, asked by magic_lookup
        let Some(class) = self.classes.get(cid) else {
            return resolve_method_runtime(&self.classes, cid, NAMES[kind]);
        };
        let ptr = *class as *const CompiledClass as usize;
        let mut memo = self.magic_memo.borrow_mut();
        if memo.len() <= cid {
            memo.resize(cid + 1, MagicMemo::default());
        }
        let e = &mut memo[cid];
        if e.class != ptr {
            *e = MagicMemo { class: ptr, ..MagicMemo::default() };
        }
        match e.state[kind] {
            1 => None,
            2 => Some((e.hit[kind].0 as usize, e.hit[kind].1 as usize)),
            _ => {
                let mut r = resolve_method_runtime(&self.classes, cid, NAMES[kind]);
                if kind >= 2 { r = self.ap_entry(cid, r.is_some()).or(r); } // (lot 99) marked: see vm/array_props
                e.state[kind] = if r.is_some() { 2 } else { 1 };
                if let Some((d, m)) = r {
                    e.hit[kind] = (d as u32, m as u32);
                }
                r
            }
        }
    }

    /// Probe the candidates buffered since the last scan; when one is
    /// collectable NOW (`created` + buffer clone = 2) drain the buffer
    /// synchronously and FIFO as a LIGHT sweep. Stays out of the way of a
    /// scheduled sweep in flight (`gc_buf_head != 0`: its Sweep op re-runs
    /// after the destructor it pushed), of the cycle collector, and of a
    /// caller that is a destructor body (its sweeps are silent). The cursor
    /// advances ONLY when a scan really happened.
    #[inline(never)]
    pub(super) fn gc_ret_probe(&mut self, caller: usize) -> Result<(), PhpError> {
        if self.gc_buf_head != 0
            || self.gc_collecting
            || self.frames[caller].flags.get(FrameFlags::IN_DESTRUCTOR)
        {
            return Ok(());
        }
        let len = self.gc_buf.len();
        let mark = self.gc_probe_mark.min(len);
        let hit = self.gc_buf[mark..]
            .iter()
            .any(|s| s.as_ref().is_some_and(|o| Rc::strong_count(o) == 2));
        self.gc_probe_mark = len;
        if hit {
            self.gc_sweep_impl(None, false)?;
        }
        Ok(())
    }

    /// The slots of a dying frame, in Zend's order: the CVs first to last, but what a variadic parameter packed
    /// last — Zend's RECV_VARIADIC copies the values, the originals stay in the frame's extra arguments, freed after the CVs.
    ///
    /// Each value is DROPPED as it is noted, so the next one sees the true count: two slots sharing an array, or a slot
    /// and the trace of an exception in another, would otherwise both see a second holder and neither would walk it.
    ///
    /// With a `caller` (a function returning into that frame) what a slot released is destroyed BEFORE the next slot
    /// dies, as in Zend: its destructor still sees the later locals alive. An error a destructor raises does not stop the
    /// rest from dying; a later one takes the earlier as its `previous` and is the outcome.
    #[inline]
    pub(super) fn gc_note_slots(&mut self, vs: Option<Slot>, slots: &mut [Zval], caller: Option<usize>) -> Result<(), PhpError> {
        let (vs, mut r) = (vs.map_or(usize::MAX, |s| s as usize), Ok(()));
        for i in (0..slots.len()).filter(|&i| i != vs).chain((vs < slots.len()).then_some(vs)) {
            let v = std::mem::replace(&mut slots[i], Zval::Null);
            self.gc_note_dying(&v);
            drop(v);
            let reaped = if self.gen_dying.is_empty() { Ok(()) } else { self.gen_reap() };
            if let (Some(c), true) = (caller, reaped.is_err() || self.gc_probe_mark < self.gc_buf.len()) {
                r = match (r, reaped.and_then(|()| self.gc_ret_probe(c))) {
                    (Err(PhpError::Thrown(Zval::Object(o))), Err(PhpError::Thrown(Zval::Object(n)))) => {
                        self.set_previous(&n, &o, Zval::Object(o.clone()));
                        Err(PhpError::Thrown(Zval::Object(n)))
                    }
                    (Err(e), _) | (Ok(()), Err(e)) => Err(e),
                    (Ok(()), Ok(())) => Ok(()),
                };
            }
        }
        r
    }

    /// A generator noted with ONE holder left, the one that is letting go: whether it really dies is known only once
    /// that holder is gone, so it waits in `gen_dying` (the idle flag stays down) for `gen_reap`. What it last yielded
    /// dies with it, unseen: a copy waits with it, to be noted after its frame.
    #[cold]
    #[inline(never)]
    pub(super) fn gen_note_dying(&mut self, g: &Rc<RefCell<GenState>>) {
        let (id, vals) = { let b = g.borrow(); (b.id, [b.cur_key.clone(), b.cur_val.clone(), b.ret.clone()]) };
        // (lot 86) The closure it was made from: a frame still suspended releases it after its variables, as it always
        // did; a finished generator was its holder, and what the closure holds may die with it.
        if let Ok(b) = g.try_borrow() {
            if let Zval::Closure(c) = &b.held {
                match self.generators.get_mut(&id) {
                    Some(f) => f.ext_mut().closure_hold = Some(Rc::clone(c)),
                    None => self.gc_note(&b.held),
                }
            }
        }
        php_types::hold_object_id(id); // its handle goes back after its frame (gen_reap_one)
        self.gen_dying.push((id, Rc::downgrade(g), vals));
        self.gc_refresh_idle();
    }

    /// The generators of `gen_dying` that did die: the frame each left suspended is released like a frame that returns
    /// (its locals were held until shutdown on every pin). The others were only passed on. The first error a `finally`
    /// raised while its generator was being closed is the outcome; the rest are still reaped.
    #[cold]
    #[inline(never)]
    pub(super) fn gen_reap(&mut self) -> Result<(), PhpError> {
        let mut r = Ok(());
        for (id, w, vals) in std::mem::take(&mut self.gen_dying) {
            if w.strong_count() == 0 {
                let x = self.gen_reap_one(id, vals);
                r = r.and(x);
            } else {
                php_types::release_held_object_id(id, false);
            }
        }
        r
    }

    pub(super) fn gen_reap_one(&mut self, id: u32, vals: [Zval; 3]) -> Result<(), PhpError> {
        let (mut r, mut own) = (Ok(()), true);
        if let Some(mut frame) = self.generators.remove(&id) {
            self.ctor_pending(&frame.stack); // (lot 89) a `new` the generator was still gathering the arguments of
            // The generator it was delegating to (`yield from`) goes first, as in Zend (what it last yielded is its own).
            match frame.ext_opt_mut().and_then(|e| e.yield_from.take()) {
                Some(super::YieldFromState::Gen { rc, .. }) if Rc::strong_count(&rc) == 1 => {
                    let (iid, ivals) = { let b = rc.borrow(); (b.id, [b.cur_key.clone(), b.cur_val.clone(), b.ret.clone()]) };
                    php_types::hold_object_id(iid);
                    drop(rc);
                    r = self.gen_reap_one(iid, ivals);
                    own = false;
                }
                Some(super::YieldFromState::Array { entries, .. }) => entries.iter().for_each(|(k, v)| { self.gc_note(k); self.gc_note(v); }),
                Some(super::YieldFromState::Iter { it, .. }) => self.gc_note(&it), // (lot 88) the iterator it was streaming
                _ => {}
            }
            // Suspended inside a `try` with a `finally`: the finally blocks run, as for a `return` at the `yield`
            // (Zend's zend_generator_dtor_storage); a `yield` reached meanwhile is an Error raised at it.
            let at = frame.ip.saturating_sub(1);
            match frame.func.exc_table.iter().find(|r| r.is_finally && at >= r.start as usize && at < r.end as usize).copied() {
                Some(reg) => {
                    let from = self.gc_buf.len();
                    while let Some(v) = frame.stack.pop() {
                        self.gc_note_dying(&v);
                    }
                    while frame.iters.len() > reg.iters as usize {
                        let it = frame.iters.pop().expect("iterator above the try");
                        self.gc_note_iter(&it);
                    }
                    // (S-195 lot 85) The live temporaries die before the finally blocks run (Zend's
                    // zend_generator_cleanup_unfinished_execution): a generator the loop held first, then the rest.
                    let saved = self.landing_carry.replace(None);
                    let x = self.gen_reap();
                    self.landing_threw(x);
                    self.sweep_at_landing(Vec::new(), from);
                    if let Some(n) = std::mem::replace(&mut self.landing_carry, saved).flatten() {
                        r = r.and(Err(PhpError::Thrown(Zval::Object(n)))); // what a destructor threw: the finally blocks still run
                    }
                    let base = self.frames.len();
                    self.frames.push(frame);
                    self.park(base, super::Transfer::Return(Zval::Null));
                    self.frames[base].ip = reg.target as usize;
                    let mut inject = None;
                    let outer = FORCED.with(|c| c.replace(base + 1)); // (lot 61) a `yield from` reached meanwhile is refused before its delegate starts
                    let out = loop {
                        let step = match inject.take() { Some(e) => Err(e), None => self.run_loop(base) };
                        match step {
                            Ok(super::RunExit::Returned(v)) => break Ok(Some(v)),
                            Ok(super::RunExit::Yielded { value, .. }) => {
                                self.gc_note_dying(&value);
                                let Some(f) = self.generators.remove(&id) else { break Ok(None) };
                                self.frames.push(f);
                                inject = Some(PhpError::Error("Cannot yield from finally in a force-closed generator".to_string()));
                            }
                            Ok(_) => break Ok(None),
                            Err(e) => match self.unwind(e, base) {
                                None => continue,
                                Some(e) => break Err(e),
                            },
                        }
                    };
                    FORCED.with(|c| c.set(outer));
                    match out {
                        Ok(Some(v)) => self.gc_note_dying(&v),
                        Ok(None) => {}
                        Err(e) => {
                            let dead = self.frames.pop().expect("dead generator frame");
                            self.kill_unwound(dead);
                            r = r.and(Err(e));
                        }
                    }
                }
                None => {
                    self.gc_note_frame(&mut frame);
                    self.recycle_frame(frame);
                }
            }
        }
        if own {
            for v in vals {
                self.gc_note_dying(&v);
            }
        }
        php_types::release_held_object_id(id, true);
        r
    }

    /// `gc_note_this` for a receiver already taken out of its (popped) frame: the tail shortcut, else the full note.
    #[inline(never)]
    pub(super) fn gc_note_this_val(&mut self, this: &Zval) {
        if let Zval::Object(o) = this {
            let live = { let b = o.borrow(); !b.gc.destructed() && b.gc.buffered() };
            if live && self.gc_buf.last().is_some_and(|s| s.as_ref().is_some_and(|l| Rc::ptr_eq(l, o))) {
                let p = self.gc_buf.len() - 1;
                if p >= self.gc_buf_head && self.gc_probe_mark > p {
                    self.gc_probe_mark = p;
                }
                #[cfg(feature = "census-time")]
                census_time::note_this(true);
                return;
            }
        }
        #[cfg(feature = "census-time")]
        census_time::note_this(false);
        self.gc_note_receiver(this);
    }

    pub(super) fn gc_note_frame(&mut self, frame: &mut super::Frame<'m>) {
        let _ = self.gc_note_frame_at(frame, None);
    }

    /// What an exception makes a frame drop, in the order of Zend's cleanup: the unfinished calls first (their receivers and
    /// arguments stand on the operand stack as plain objects; innermost call first), then the live temporaries as they were
    /// created — the loop variables (outer first), then whatever else the faulting statement had built (a partial array…).
    ///
    /// The loop variables go in the order of Zend's live ranges, sorted by start: a loop's range starts at the loop, but a
    /// `return` inside it frees the variable early (innermost first) and the range starts again after that — so past a
    /// `return` (the faulting op `at` is an `EndFinally` re-raising after one, say) the inner loop's goes first.
    /// (Each value is dropped as it is noted, like `gc_note_slots`.)
    /// See `gc_note_unwound`: `last` is the top of the operand stack of a frame an exception leaves at op `at`.
    pub(super) fn ctor_failed(&mut self, ops: &[Op], at: usize, last: Option<&Zval>) {
        if let (Some(Op::InvokeMethod { .. } | Op::InvokeCtor { .. } | Op::InvokeCtorArgs), Some(Zval::Object(o))) = (ops.get(at), last) {
            self.destructed.insert(o.borrow().id);
            o.borrow().gc.set_destructed(true);
        }
    }

    /// `each` (a frame the exception kills; the buffer's length when its death began): what each value held is destroyed
    /// before the next one is released — a sweep does not keep the order of its candidates.
    pub(super) fn gc_note_unwound(&mut self, stack: Vec<Zval>, iters: Vec<IterState>, ops: &[Op], at: usize, each: Option<usize>) {
        // A `new` whose constructor did not complete (it threw, or its arguments did not bind) leaves an object that is
        // never destructed (Zend's zend_object_store_ctor_failed): it is the copy the constructor call left on the stack.
        self.ctor_failed(ops, at, stack.last());
        self.ctor_pending(&stack);
        let (mut stack, mut iters): (_, Vec<_>) = (stack, iters.into_iter().map(Some).collect());
        for s in stack.iter_mut().rev().filter(|v| matches!(v, Zval::Object(_))) {
            let v = std::mem::replace(s, Zval::Null);
            self.gc_note_dying(&v);
            drop(v);
            if let Some(from) = each { self.sweep_at_landing(Vec::new(), from); }
        }
        let mut order: Vec<usize> = (0..iters.len()).collect();
        if iters.len() > 1 {
            let around = |(i, o): (usize, &Op)| matches!(o, Op::IterNext { end, .. } | Op::IterNextRef { end, .. } if at < *end as usize).then_some(i);
            let open: Vec<usize> = ops.iter().take(at).enumerate().filter_map(around).collect();
            if open.len() >= iters.len() {
                let open = &open[open.len() - iters.len()..];
                order.sort_by_key(|&j| {
                    let ret = ops[open[j]..at].iter().rposition(|o| matches!(o, Op::Ret | Op::ParkReturn));
                    let ret = ret.map(|r| (open[j] + r, iters.len() - j));
                    ret.max(early_pop(ops, open[j], at).map(|p| (p, 0))).unwrap_or((open[j], 0))
                });
            }
        }
        for j in order {
            if let Some(it) = iters[j].take() {
                self.gc_note_iter(&it);
                drop(it);
                if let Some(from) = each { self.sweep_at_landing(Vec::new(), from); }
            }
        }
        for v in stack {
            self.gc_note_dying(&v);
            drop(v);
            if let Some(from) = each { self.sweep_at_landing(Vec::new(), from); }
        }
    }

}

/// The last op before `at` that frees the variable of the loop starting at `lp` on a way OUT of it that Zend frees
/// early too: a `goto`, or a `break`/`continue` aimed at an outer loop (a `break` to the loop's own exit frees it
/// there). The live range of the variable starts again after it. A run of `IterPop` frees innermost first.
fn early_pop(ops: &[Op], lp: usize, at: usize) -> Option<usize> {
    let end = |i: usize| match &ops[i] {
        Op::IterNext { end, .. } | Op::IterNextRef { end, .. } => Some(*end as usize),
        _ => None,
    };
    let run = |o: &Op| matches!(o, Op::IterPop | Op::Sweep { .. });
    let own_end = |p: usize| (0..p).any(|i| end(i) == Some(p)); // the pop a loop ends with frees nothing early
    (lp + 1..at).rev().filter(|&p| matches!(ops[p], Op::IterPop) && !own_end(p)).find(|&p| {
        let nth = ops[..p].iter().rev().take_while(|o| run(o)).filter(|o| matches!(o, Op::IterPop)).count();
        let popped = (0..p).rev().filter(|&i| end(i).is_some_and(|e| p < e)).nth(nth);
        let own_exit = matches!(ops[p..].iter().find(|o| !run(o)), Some(Op::Jump(t)) if Some(*t as usize) == end(lp).map(|e| e + 1));
        popped == Some(lp) && !own_exit
    })
}

impl<'m> Vm<'m> {
    /// A run the host drove (a builtin's callback, `__toString`, a hook…) has returned: what its light sweeps demoted goes
    /// back to the buffer as a seed. The builtin may be holding it in an argument it drops with no note when it
    /// returns (`array_map($f, [new D])`): the statement's own sweep must look at it again, not the next main sweep.
    #[cold]
    #[inline(never)]
    pub(super) fn gc_reseed_cb(&mut self, mark: usize) {
        let ids = self.cb_log.1.split_off(mark);
        let free = |o: &Rc<RefCell<Object>>| {
            let b = o.borrow();
            !b.gc.destructed() && !b.gc.buffered()
        };
        let seeds: Vec<_> = ids.iter().filter_map(|id| self.created.get(id).cloned()).filter(free).collect();
        if seeds.is_empty() {
            return;
        }
        // They were released before whatever is buffered now: they go first (the buffer's order is release order).
        let later: Vec<_> = self.gc_buf[self.gc_buf_head..].iter_mut().filter_map(|s| s.take()).collect();
        let later: Vec<_> = later.into_iter().map(|o| { let birth = o.borrow().gc.birth(); o.borrow().gc.clear(); (o, birth) }).collect();
        for o in seeds {
            if self.gc_buf_push(&o, true) {
                let b = o.borrow();
                self.gc_cycle_roots.remove(&b.id);
                b.gc.set_cycle_root(false);
            }
        }
        for (o, birth) in later {
            self.gc_buf_push(&o, birth);
        }
    }

    /// The note of a value whose holder is being dropped for certain (a slot or an operand of a dying frame): an object
    /// only it held, with no destructor left to run, is released in place — what IT held is noted now, depth first, before
    /// the holder's next value (Zend's refcount cascade), not when a later sweep finds the object dead.
    #[inline]
    pub(super) fn gc_note_dying(&mut self, v: &Zval) {
        if let Zval::Object(_) = v {
            let mut work = Vec::new();
            self.gc_release_child(v, &mut work);
            if !work.is_empty() {
                self.gc_release_walk(work);
            }
        } else {
            self.gc_note(v);
        }
    }

    /// S-195 p.65: the note of an array that is dying (its last handle is being released). The objects only it held go
    /// depth first, like Zend's cascade — a destructor-less one is walked in place, so what IT held is noted before the
    /// array's next element (`[new C(new G(1)), new G(2)]`: 1 then 2). Everything else is noted as it always was.
    pub(super) fn gc_note_dying_arr(&mut self, a: &Rc<PhpArray>) {
        let mut work = Vec::new();
        for (_, ev) in a.iter() {
            if matches!(ev, Zval::Object(_)) {
                self.gc_release_child(ev, &mut work);
            } else {
                self.gc_note(ev);
            }
            if !work.is_empty() {
                self.gc_release_walk(std::mem::take(&mut work));
            }
        }
    }

    /// Drop every buffered candidate and rewind both cursors (request reset,
    /// shutdown). The sweep tail and `collect_cycles` drain in place and reset
    /// `gc_probe_mark` themselves.
    pub(super) fn gc_buf_reset(&mut self) {
        self.gc_buf.clear();
        self.gc_buf_head = 0;
        self.gc_probe_mark = 0;
        self.magic_memo.borrow_mut().clear(); // class addresses may be reused by the next request's modules
    }
}
