//! S-195 register slice, form A (`wp195-harness/s195-criterio-fetta-registri.md`): the return of a value that never sat on
//! the frame's stack (`Op::RetConst`, `Op::RetSlot`). The fused branch is the fused branch of `Op::Ret` (L-RT2/L-MR1) with
//! the value handed in instead of popped: same admission test, same release order. Every other frame gets the value pushed
//! and goes through `ret_slow`, exactly as `PushConst; Ret` would.

use super::{RunExit, Vm};
use php_types::{PhpError, Zval};

impl<'m> Vm<'m> {
    #[inline(always)] // A2 (criterion p.13): the out-of-line call cost more than the dispatch it saved
    pub(super) fn ret_direct(&mut self, top: usize, baseline: usize, ret: Zval) -> Result<Option<RunExit>, PhpError> {
        let fused = {
            let f = &self.frames[top];
            f.func.ret_shape == 0
                && f.flags.bits() == 0
                && f.ret_cell.is_none()
                && f.iters.is_empty()
                && f.ext.is_none()
                && f.dyn_vars.is_none()
                && top > 0
        };
        if !fused {
            self.frames[top].stack.push(ret);
            return self.ret_slow(top, baseline);
        }
        let f = &mut self.frames[top];
        let mut slots = std::mem::take(&mut f.slots);
        let mut stack = std::mem::take(&mut f.stack);
        for v in &slots {
            self.gc_note(v);
        }
        for v in &stack {
            self.gc_note(v);
        }
        if self.frames[top].this.is_some() {
            self.gc_note_this(top);
        }
        slots.clear();
        stack.clear();
        self.frames.truncate(top);
        self.frame_pool.put(slots, stack);
        if self.gc_probe_mark < self.gc_buf.len() {
            self.gc_ret_probe(top - 1)?;
        }
        if self.frames.len() == baseline {
            return Ok(Some(RunExit::Returned(ret)));
        }
        self.frames[top - 1].stack.push(ret);
        Ok(None)
    }
}
