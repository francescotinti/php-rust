//! What dies INSIDE a destructor is destroyed there (S-195 lot 56).
//!
//! Zend frees a value the instant its last holder lets go, also while a destructor runs: `$this->b = null;` in
//! `A::__destruct` runs `B::__destruct` before the next statement of A's. Up to pin G179 a destructor body's statement
//! sweeps were silent (the sweep that launched the destructor owns the candidate buffer), so such an object waited for
//! the outer destructor to return — and its handle went back to the free list after the outer one's (gh10168).
//!
//! The nested sweep here looks only at the candidates buffered SINCE the destructor was launched: the older ones stay
//! with the launching sweep, which goes on in its own order when the destructor returns (a taken slot is a `None` it
//! skips). Lazy wrappers and anything still held elsewhere are left where they are.

use super::super::*;

impl<'m> Vm<'m> {
    /// A destructor frame is being pushed at index `d`: what is buffered from here on died inside it.
    pub(in crate::vm) fn dtor_enter(&mut self, d: usize) {
        while self.dtor_floors.last().is_some_and(|e| e.0 >= d) {
            self.dtor_floors.pop();
        }
        self.dtor_floors.push((d, self.gc_buf.len()));
    }

    /// The innermost live destructor at or below frame `top`; entries of frames that are gone are dropped.
    pub(in crate::vm) fn dtor_below(&mut self, top: usize) -> bool {
        while let Some(&(d, _)) = self.dtor_floors.last() {
            if d <= top && self.frames[d].flags.get(FrameFlags::IN_DESTRUCTOR) {
                return true;
            }
            self.dtor_floors.pop();
        }
        false
    }

    /// A synchronous sweep that a throwing destructor cut short leaves its cursor mid-buffer, which every probe reads as
    /// "a scheduled sweep is in flight" (its `Sweep` op will re-run) — nobody re-runs this one. Drop the spent prefix
    /// so the cursor is back at 0; what is still queued keeps its order. (Up to G179 a full sweep nested in the
    /// destructor's callee happened to drain the buffer first.)
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn gc_buf_rewind(&mut self) {
        let h = self.gc_buf_head.min(self.gc_buf.len());
        if h == 0 {
            return;
        }
        for o in self.gc_buf.drain(..h).flatten() {
            o.borrow().gc.clear();
        }
        for (i, s) in self.gc_buf.iter().enumerate() {
            if let Some(o) = s {
                o.borrow().gc.set_pos(i);
            }
        }
        self.gc_buf_head = 0;
        self.gc_probe_mark = self.gc_probe_mark.saturating_sub(h);
        for f in &mut self.dtor_floors {
            f.1 = f.1.saturating_sub(h);
        }
    }

    /// The statement sweep of a destructor body (or of a function it called): destroy what died since its launch.
    /// A destructor found is scheduled like the statement sweep does — frame pushed, `ip` kept so the `Sweep` re-runs.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn dtor_sweep(&mut self, top: usize, ip: usize) -> Result<(), PhpError> {
        self.dtor_sweep_in(Some((top, ip)))
    }

    /// The same at a landing inside a destructor (a frame an exception left, caught further down in the destructor):
    /// there is no `Sweep` op to re-run, so each destructor found is driven to its return.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn dtor_sweep_landing(&mut self) -> Result<(), PhpError> {
        let Some(top) = self.frames.len().checked_sub(1) else { return Ok(()) };
        if !self.dtor_below(top) {
            return Ok(());
        }
        self.dtor_sweep_in(None)
    }

    /// The hidden `__sweep_now` (compile/assign `sweep_now`): after an assignment used as a value, destroy what is
    /// dead already — the value it displaced — and nothing else: every other candidate keeps its slot for the statement
    /// sweep (a temporary on the operand stack is released later with no note). Each destructor is driven to its return.
    pub(in crate::vm) fn ho_sweep_now(&mut self) -> Result<Zval, PhpError> {
        if self.gc_collecting || self.gc_buf.is_empty() {
            return Ok(Zval::Null);
        }
        if self.dtor_below(self.frames.len() - 1) {
            return self.dtor_sweep_in(None).map(|()| Zval::Null);
        }
        if self.gc_buf_head != 0 {
            return Ok(Zval::Null); // a scheduled sweep is in flight: the buffer is its own
        }
        let mut i = 0;
        while i < self.gc_buf.len() {
            let dead = self.gc_buf[i].as_ref().is_some_and(|o| Rc::strong_count(o) == 2 && o.borrow().lazy.is_none());
            i += 1;
            if !dead {
                continue;
            }
            let Some(buffered) = self.gc_buf[i - 1].take() else { continue };
            let (id, cid) = {
                let b = buffered.borrow();
                b.gc.clear();
                (b.id, b.class_id as usize)
            };
            drop(buffered);
            let Some(o) = self.created.remove(&id) else { continue };
            let dtor = if self.destructed.contains(&id) { None } else { self.magic_method(cid, 0) };
            let Some((defc, midx)) = dtor else {
                self.gc_release_cascade(&o);
                continue;
            };
            self.destructed.insert(id);
            o.borrow().gc.set_destructed(true);
            let callee = &self.classes[defc].methods[midx].func;
            self.magic_deprecated(callee, defc, None)?;
            let mut frame = Frame::new(callee, self.class_mod(defc));
            frame.this = Some(Zval::Object(o));
            frame.class = Some(defc);
            frame.static_class = Some(cid);
            frame.flags.set(FrameFlags::IN_DESTRUCTOR, true);
            let baseline = self.frames.len();
            self.dtor_enter(baseline);
            self.frames.push(frame);
            let _ = self.drive_to_return(baseline)?;
            i = 0; // the destructor may have refilled or rewound the buffer
        }
        self.gc_refresh_idle();
        Ok(Zval::Null)
    }

    /// (S-195 lot 57) A destructor frame was left by an exception, inside `unwind`. Zend goes on freeing: what died in
    /// the destructor, and the rest of what the interrupted sweep had to destroy (the other elements of the array being
    /// released, the other operands of the statement), is destroyed NOW and not at shutdown; each exception thrown
    /// meanwhile takes the one in flight as `previous` (`landing_threw`) — one "Fatal error" with "Next" blocks.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn dtor_thrown_out(&mut self) {
        if self.gc_collecting {
            return;
        }
        loop {
            let top = self.frames.len() - 1;
            let r = if self.dtor_below(top) {
                self.dtor_sweep_in(None) // still inside an outer destructor: only what died there
            } else {
                self.gc_buf_rewind(); // the scheduled sweep will not re-run: its cursor goes back to the start
                self.gc_sweep_impl(None, false)
            };
            let again = r.is_err();
            self.landing_threw(r);
            if !again {
                return;
            }
        }
    }

    /// The landing sweep of a frame being KILLED. Inside a destructor, a frame its driver drops outside `unwind` (the
    /// floor frame of a nested run, a closing fiber's entry) has nobody to carry what a destructor of its locals
    /// throws: those wait for the destructor's next statement sweep, where the exception propagates.
    pub(in crate::vm) fn sweep_at_kill(&mut self, from: usize) {
        if self.gc_buf_head != 0 && self.landing_carry.is_none() {
            return;
        }
        self.sweep_at_landing(Vec::new(), from);
    }

    fn dtor_sweep_in(&mut self, sched: Option<(usize, usize)>) -> Result<(), PhpError> {
        let top = sched.map_or(self.frames.len() - 1, |s| s.0);
        if !self.dtor_below(top) || self.gc_collecting {
            return Ok(());
        }
        let at = self.dtor_floors.len() - 1;
        if !self.gen_dying.is_empty() {
            self.gen_reap()?; // a generator released inside the destructor: what its frame held is noted now
        }
        // A drain since the launch rewound the buffer: everything in it is newer than the launch.
        let mut i = self.dtor_floors[at].1.min(self.gc_buf.len());
        log::trace!(target: "phpr::gc", "nested sweep: frame {} from slot {} of {}", self.dtor_floors[at].0, i, self.gc_buf.len());
        // The cursor rests on the first candidate still held elsewhere: a later release may leave it dead in place.
        let mut keep: Option<usize> = None;
        while i < self.gc_buf.len() {
            let dead = self.gc_buf[i].as_ref().is_some_and(|o| Rc::strong_count(o) == 2 && o.borrow().lazy.is_none());
            i += 1;
            if !dead {
                if keep.is_none() && self.gc_buf[i - 1].is_some() {
                    keep = Some(i - 1);
                }
                continue;
            }
            let Some(buffered) = self.gc_buf[i - 1].take() else { continue };
            let (id, cid) = {
                let b = buffered.borrow();
                b.gc.clear();
                (b.id, b.class_id as usize)
            };
            drop(buffered);
            let Some(o) = self.created.remove(&id) else { continue };
            let dtor = if self.destructed.contains(&id) { None } else { self.magic_method(cid, 0) };
            let Some((defc, midx)) = dtor else {
                self.gc_release_cascade(&o);
                continue;
            };
            self.destructed.insert(id);
            o.borrow().gc.set_destructed(true);
            let callee = &self.classes[defc].methods[midx].func;
            self.magic_deprecated(callee, defc, None)?;
            let mut frame = Frame::new(callee, self.class_mod(defc));
            frame.this = Some(Zval::Object(o));
            frame.class = Some(defc);
            frame.static_class = Some(cid);
            frame.flags.set(FrameFlags::IN_DESTRUCTOR, true);
            self.dtor_floors[at].1 = keep.unwrap_or(i);
            let baseline = self.frames.len();
            self.dtor_enter(baseline);
            match sched {
                Some((top, ip)) => {
                    frame.ret_cell = Some(php_types::zcell(Zval::Null));
                    self.frames[top].ip = ip;
                    self.frames.push(frame);
                    return Ok(());
                }
                None => {
                    self.frames.push(frame);
                    let _ = self.drive_to_return(baseline)?;
                    // The nested destructor may have drained or refilled the buffer: start over from the cursor.
                    if !self.dtor_below(self.frames.len() - 1) || self.dtor_floors.len() - 1 != at {
                        return Ok(());
                    }
                    i = self.dtor_floors[at].1.min(self.gc_buf.len());
                    keep = None;
                }
            }
        }
        self.dtor_floors[at].1 = keep.unwrap_or(i);
        Ok(())
    }
}
