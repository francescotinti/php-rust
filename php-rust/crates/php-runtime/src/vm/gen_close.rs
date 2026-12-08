//! Destroying a suspended generator runs its pending `finally` blocks
//! (zend_generator_dtor_storage): the body resumes at the innermost finally
//! enclosing the suspended `yield` with a parked `return`, so every enclosing
//! finally runs and the body then ends. A `yield` there raises "Cannot yield
//! from finally in a force-closed generator". Only generators whose body has a
//! finally are watched (`gen_watch`); a dead one is found at the next statement
//! sweep (the GenState handle is not GC-tracked, A-HO-103-2), the rest at
//! shutdown.

use super::*;

impl<'m> Vm<'m> {
    /// Watch a new generator whose body has a `finally`.
    pub(super) fn gen_watch_new(&mut self, z: &Zval) {
        if let Zval::Generator(rc) = z {
            let id = rc.borrow().id;
            let has_finally = self.generators.get(&id).is_some_and(|f| f.func.exc_table.iter().any(|r| r.is_finally));
            if has_finally {
                self.gen_watch.push((id, Rc::downgrade(rc)));
            }
        }
    }

    /// Force-close the watched generators nobody holds any more (all of them
    /// with `all`, at shutdown).
    pub(super) fn gen_reap(&mut self, all: bool) -> Result<(), PhpError> {
        let mut i = 0;
        while i < self.gen_watch.len() {
            let (id, w) = &self.gen_watch[i];
            let id = *id;
            let gone = w.strong_count() == 0;
            let stale = !gone && w.upgrade().is_some_and(|g| matches!(g.borrow().status, GenStatus::Done));
            if !(gone || stale || all) {
                i += 1;
                continue;
            }
            let (_, w) = self.gen_watch.swap_remove(i);
            if stale {
                continue;
            }
            let live = w.upgrade();
            if live.as_ref().is_some_and(|g| !matches!(g.borrow().status, GenStatus::Suspended)) {
                continue;
            }
            self.gen_force_close(id, live)?;
        }
        Ok(())
    }

    fn gen_force_close(&mut self, id: u32, live: Option<Rc<RefCell<GenState>>>) -> Result<(), PhpError> {
        let Some(mut frame) = self.generators.remove(&id) else { return Ok(()) };
        // zend_generator_dtor_storage releases the `yield from` delegate first:
        // its pending finally runs before ours (bug71601).
        if let Some(YieldFromState::Gen { rc, .. }) = frame.ext_mut().yield_from.take() {
            let did = rc.borrow().id;
            if Rc::strong_count(&rc) == 1 && matches!(rc.borrow().status, GenStatus::Suspended) && self.generators.contains_key(&did) {
                let watched = self.gen_watch.iter().position(|(g, _)| *g == did);
                if let Some(p) = watched {
                    self.gen_watch.swap_remove(p);
                    self.generators.insert(id, frame);
                    self.gen_force_close(did, Some(rc))?;
                    let Some(f) = self.generators.remove(&id) else { return Ok(()) };
                    frame = f;
                }
            }
        }
        // ip 0: never started (its body's first op may open the try).
        let at = frame.ip.checked_sub(1);
        let region = at.and_then(|at| frame.func.exc_table.iter().find(|r| r.is_finally && at >= r.start as usize && at < r.end as usize).copied());
        let Some(r) = region else {
            self.gc_note_frame(&frame);
            self.recycle_frame(frame);
            return Ok(());
        };
        for v in std::mem::take(&mut frame.stack) {
            self.gc_note(&v);
        }
        while frame.iters.len() > r.iters as usize {
            let it = frame.iters.pop().expect("iter");
            self.gc_note_iter(&it);
        }
        // Zend frees the suspended temporaries before the finally runs (bug71980).
        self.generators.insert(id, frame);
        self.gc_sweep_impl(None, true)?;
        let Some(mut frame) = self.generators.remove(&id) else { return Ok(()) };
        frame.ip = r.target as usize;
        frame.ext_mut().pending_transfer = Some(Transfer::Return(Zval::Null));
        self.generators.insert(id, frame);
        // NotStarted: the resume pushes no sent value at the finally entry.
        let gs = live.unwrap_or_else(|| {
            Rc::new(RefCell::new(GenState {
                id,
                func_name: Box::default(),
                status: GenStatus::NotStarted,
                advanced: true,
                cur_key: Zval::Null,
                cur_val: Zval::Null,
                cur_ref: None,
                ret: Zval::Null,
                auto_key: 0,
            }))
        });
        gs.borrow_mut().status = GenStatus::NotStarted;
        self.gen_closing.push(id);
        let r = self.resume_generator(&gs, Zval::Null);
        self.gen_closing.retain(|&g| g != id);
        gs.borrow_mut().status = GenStatus::Done;
        r
    }

    /// The `yield` of a force-closed generator's finally.
    pub(super) fn gen_yield_check(&self, gid: u32) -> Result<(), PhpError> {
        if self.gen_closing.contains(&gid) {
            return Err(PhpError::Error("Cannot yield from finally in a force-closed generator".into()));
        }
        Ok(())
    }
}
