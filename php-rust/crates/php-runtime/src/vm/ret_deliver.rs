//! S-195 register slice, form B (`wp195-harness/s195-criterio-fetta-registri.md` p.15): the value of a fused return handed to
//! the op the caller resumes on, without a trip through the caller's stack. No op of its own: the callee looks at the caller's
//! next op. `Pop` and `StoreSlot` are taken, each with the body of its handler in `run_loop`, statement for statement, and the
//! caller's `ip` moves past the op; anything else gets the push it always got. Off unless `PHPR_REG_SLICE` asks for form B.

use super::{store_slot, Vm};
use crate::bytecode::Op;
use php_types::Zval;

impl<'m> Vm<'m> {
    #[inline(always)]
    pub(super) fn ret_deliver(&mut self, caller: usize, ret: Zval) {
        if crate::compile::reg_slice::mode() & 1 != 0 {
            let fr = &mut self.frames[caller];
            match fr.func.ops.get(fr.ip) {
                Some(Op::Pop) => {
                    fr.ip += 1;
                    if let Err(v) = super::hot::drop_scalar(ret) { self.gc_note(&v); }
                    return;
                }
                // A registered typed reference makes `StoreSlot` coerce first: that case keeps the handler.
                Some(Op::StoreSlot(s)) if self.typed_refs.is_empty() => {
                    fr.ip += 1;
                    let old = store_slot(&mut fr.slots[*s as usize], ret);
                    if let Err(old) = super::hot::drop_scalar(old) { self.gc_note(&old); }
                    return;
                }
                _ => {}
            }
        }
        self.frames[caller].stack.push(ret);
    }
}
