//! S-195 cure 84 — the cycle collector walks through generators.
//!
//! Until this cure a generator was a container the collector could not see through: whatever its suspended frame
//! held kept an unexplained strong count and stayed alive, so no cycle that passed through a generator was ever
//! collected (the generator in one of its own slots or on its own operand stack, captured by its closure, the
//! `$this` of a generator method, an argument…) and the destructors of what it held ran at shutdown only.
//!
//! A generator is now a node of [`Vm::gc_classify`]: its children are the values below. Only real strong holders
//! are listed — an edge left out keeps its referent alive (the safe side); an edge that is not a strong holder
//! would free something live. A generator that is running has its frame on the VM's stack (or a fiber's): it is
//! always alive.

use super::*;

/// The values the generator `g` holds: what it last yielded and returned, and everything its parked frame keeps.
pub(super) fn children(g: &Rc<RefCell<GenState>>, gens: &HashMap<u32, Frame<'_>>, f: &mut dyn FnMut(&Zval)) {
    let b = g.borrow();
    f(&b.cur_key);
    f(&b.cur_val);
    f(&b.ret);
    f(&b.held);
    let Some(fr) = gens.get(&b.id) else { return };
    frame_children(fr, f);
}

/// (S-195 lot 56) The values a SUSPENDED fiber holds, as children of its `Fiber` object: what it returned and what
/// every frame of its parked segment keeps (Zend: zend_fiber_object_gc). A cycle that passes through a fiber — the
/// fiber in one of its own locals, captured by a closure it is running, held by a generator it drives — is then
/// collected, and closing the fiber releases what its frames held (gh9735). What the fiber's NATIVE stack holds (a
/// builtin in the middle of a callback) is not listed: an unexplained count keeps its referent alive, the safe side.
/// A running fiber has its frames on the VM's stack and is held by its context: always alive.
pub(super) fn fiber_children(o: &Rc<RefCell<Object>>, fibers: &HashMap<u32, FiberState<'_>>, f: &mut dyn FnMut(&Zval)) {
    let Some(st) = fibers.get(&o.borrow().id) else { return };
    f(&st.ret);
    st.parked.iter().for_each(|fr| frame_children(fr, f));
}

/// Everything one parked frame keeps.
pub(super) fn frame_children(fr: &Frame<'_>, f: &mut dyn FnMut(&Zval)) {
    fr.slots.iter().chain(&fr.stack).for_each(&mut *f);
    if let Some(t) = &fr.this {
        f(t);
    }
    if let Some(d) = &fr.dyn_vars {
        d.values().for_each(&mut *f);
    }
    for it in &fr.iters {
        match it {
            IterState::ByVal { entries, .. } => entries.iter().for_each(|(k, v)| {
                f(k);
                f(v);
            }),
            IterState::ObjVals { obj, .. } | IterState::ObjRefs { obj, .. } => f(obj),
            IterState::Gen { rc, .. } => f(&Zval::Generator(Rc::clone(rc))),
            IterState::Object { it, cur_val, .. } => {
                f(it);
                if let Some(v) = cur_val {
                    f(v);
                }
            }
            _ => {}
        }
    }
    let Some(e) = fr.ext() else { return };
    e.extra_args.iter().for_each(&mut *f);
    if let Some(c) = &e.closure_hold {
        f(&Zval::Closure(Rc::clone(c)));
    }
    match &e.yield_from {
        Some(YieldFromState::Gen { rc, .. }) => f(&Zval::Generator(Rc::clone(rc))),
        Some(YieldFromState::Iter { it, .. }) => f(it),
        Some(YieldFromState::Array { entries, .. }) => entries.iter().for_each(|(k, v)| {
            f(k);
            f(v);
        }),
        _ => {}
    }
}

impl<'m> Vm<'m> {
    /// Buffer a shared generator that lost a holder as a possible cycle root (a generator is an object in Zend and
    /// roots like one). `weak_count == 0` is the not-yet-buffered test, as for arrays and closures.
    pub(super) fn gc_root_gen(&mut self, g: &Rc<RefCell<GenState>>) {
        if Rc::weak_count(g) == 0 {
            self.gc_ctr_roots.push(CtrWeak::Gen(Rc::downgrade(g)));
            self.gc_idle_set([false; 2]);
        }
    }

    /// Garbage generators, in the destructor phase of a round. Zend treats a generator as an object with a
    /// destructor (`zend_generator_dtor_storage`): one that still has a frame is CLOSED there — its `finally` blocks
    /// run, its frame lets go of what it held — and neither it nor any garbage it can reach is destroyed or counted
    /// in that round. What the close leaves without a holder dies by count at once, uncounted; a generator left
    /// without a holder by its OWN close is the one Zend's rerun still finds and counts (with the closure it was made
    /// from, which outlives the frame). The others come back as roots for the next round, where a generator without
    /// a frame is plain garbage: its values are taken out and it is counted like any other node.
    /// Returns what counts in the total and whether the round did anything; the first error a `finally` raised is
    /// the outcome, the rest are still closed.
    pub(super) fn gc_reap_gens(&mut self, whites: &GcWhites, excluded: &mut HashSet<GcNode>) -> Result<(i64, bool), PhpError> {
        let framed: Vec<&(usize, Rc<RefCell<GenState>>)> = whites.gens.iter().filter(|(_, g)| self.generators.contains_key(&g.borrow().id)).collect();
        let mut bfs: Vec<GcNode> = framed.iter().map(|(p, _)| GcNode::Gen(*p)).collect();
        excluded.extend(bfs.iter().copied());
        while let Some(n) = bfs.pop() {
            for k in whites.children.get(&n).into_iter().flatten() {
                if excluded.insert(*k) {
                    bfs.push(*k);
                }
            }
        }
        let take = |g: &Rc<RefCell<GenState>>| {
            let mut b = g.borrow_mut();
            let t = |v: &mut Zval| std::mem::replace(v, Zval::Null);
            (b.id, [t(&mut b.cur_key), t(&mut b.cur_val), t(&mut b.ret)], t(&mut b.held))
        };
        let (mut n, mut r) = (0i64, Ok(()));
        for (p, g) in &whites.gens {
            let node = GcNode::Gen(*p);
            if excluded.contains(&node) {
                continue;
            }
            if !whites.uncounted.contains(&node) {
                n += 1;
            }
            let (id, vals, held) = take(g);
            r = r.and(self.gen_reap_one(id, vals));
            self.gc_note_dying(&held);
        }
        for (_, g) in &framed {
            let id = g.borrow().id;
            let gone = Rc::strong_count(g) == 1; // (an earlier close already left it without a holder: a death by count)
            if let Some(c) = self.generators.get_mut(&id).and_then(|f| f.ext_opt_mut()).and_then(|e| e.closure_hold.take()) {
                g.borrow_mut().held = Zval::Closure(c);
            }
            r = r.and(self.gen_reap_one(id, [Zval::Null, Zval::Null, Zval::Null]));
            r = r.and(self.gc_sweep_impl(None, true));
            if gone || Rc::strong_count(g) == 1 {
                if !gone {
                    n += 1 + i64::from(matches!(&g.borrow().held, Zval::Closure(c) if Rc::strong_count(c) == 1));
                }
                let (id, vals, held) = take(g);
                r = r.and(self.gen_reap_one(id, vals));
                self.gc_note_dying(&held);
            } else {
                self.gc_root_gen(g);
            }
        }
        r.map(|()| (n, !whites.gens.is_empty()))
    }
}
