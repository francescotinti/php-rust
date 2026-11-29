//! S-195 register slice, form C (`wp195-harness/s195-criterio-fetta-registri.md` p.15): a call right after the read of a
//! plain variable, in one op (`Op::CallBuiltinSlot`, `Op::MethodCallSlot`, emitted by `compile/reg_slice`). The variable is read
//! as the folded slot forms read it (`reg_load_slot`: same warning for an undefined variable), then the body is the body of
//! `Op::CallBuiltin` / `Op::MethodCall` in `run_loop`. The call op itself is still in the stream right behind: the frame's `ip`
//! is moved past it before anything can observe it, so a line, an exception region or a callee's return sees what it saw.
//! In line: the out-of-line call of form A cost more than the dispatch it saved (criterion p.13).

use super::Vm;
use crate::bytecode::{Func, MethodIc};
use php_types::{PhpError, Zval};

impl<'m> Vm<'m> {
    #[inline(always)]
    #[allow(clippy::too_many_arguments)]
    pub(super) fn call_builtin_slot(&mut self, top: usize, func: &Func, ip: usize, name: &[u8], argc: u32, f: crate::builtin::BuiltinFn, fl: u8, slot: u16) -> Result<(), PhpError> {
        let last = self.reg_load_slot(top, func, slot);
        self.frames[top].ip = ip + 2;
        let result = match argc {
            1 => self.value_builtin_fast(top, f, fl, name, &mut [last])?,
            2 => {
                let a0 = self.frames[top].stack.pop().expect("builtin args");
                self.value_builtin_fast(top, f, fl, name, &mut [a0, last])?
            }
            3 => {
                let a1 = self.frames[top].stack.pop().expect("builtin args");
                let a0 = self.frames[top].stack.pop().expect("builtin args");
                self.value_builtin_fast(top, f, fl, name, &mut [a0, a1, last])?
            }
            4 => {
                let a2 = self.frames[top].stack.pop().expect("builtin args");
                let a1 = self.frames[top].stack.pop().expect("builtin args");
                let a0 = self.frames[top].stack.pop().expect("builtin args");
                self.value_builtin_fast(top, f, fl, name, &mut [a0, a1, a2, last])?
            }
            _ => {
                self.frames[top].stack.push(last);
                let mut args = self.pop_keys(top, argc);
                self.value_builtin_fast(top, f, fl, name, &mut args)?
            }
        };
        self.frames[top].stack.push(result);
        Ok(())
    }

    /// The fast path of a method call reads receiver and arguments in place on the stack, so the variable is pushed: this
    /// form saves the dispatch round only.
    #[inline(always)]
    #[allow(clippy::too_many_arguments)]
    pub(super) fn method_call_slot(&mut self, top: usize, func: &Func, ip: usize, method: &[u8], argc: u32, ic: &MethodIc, deref: bool, slot: u16) -> Result<(), PhpError> {
        let last = self.reg_load_slot(top, func, slot);
        self.frames[top].stack.push(last);
        self.frames[top].ip = ip + 2;
        if self.methodcall_fast(top, argc as usize, ic, deref)? {
            return Ok(());
        }
        let args = self.pop_keys(top, argc); // source order
        let recv = self.frames[top].stack.pop().expect("MethodCall receiver");
        let this = if matches!(recv, Zval::Ref(_)) { recv.deref_clone() } else { recv };
        self.method_call(top, this, method, args, Some(ic), deref)?;
        Ok(())
    }
}
