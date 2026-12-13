//! Whether the body of a closure uses $this (S-195, cure 106): the ZEND_ACC_USES_THIS of Zend.
//!
//! Zend's compiler raises the flag on every use of $this in the closure's own body (not in a nested closure);
//! zend_valid_closure_binding refuses to unbind such a closure. Here the compiled body is read when the bind
//! happens: no new field, no cost elsewhere.

use super::*;
use crate::bytecode::FieldBase;

impl<'m> Vm<'m> {
    pub(in crate::vm) fn closure_uses_this(&self, cl: &php_types::Closure) -> bool {
        let Some((func, _)) = self.closure_func_mod(cl) else { return false };
        func.ops.iter().any(|op| match op {
            Op::This | Op::ThisPropGet { .. } | Op::ThisMethodCall { .. } => true,
            Op::CallHostBuiltin { name, .. } => &name[..] == b"__has_this", // isset($this), empty($this)
            Op::MakeRef { base, .. }
            | Op::PushArgPlace { base, .. }
            | Op::BindRefTo { base, .. }
            | Op::BindRefToChecked { base, .. }
            | Op::FieldAssign { base, .. }
            | Op::FieldAssignOp { base, .. }
            | Op::FieldIncDec { base, .. }
            | Op::FieldIsset { base, .. }
            | Op::FieldEmpty { base, .. }
            | Op::FieldUnset { base, .. } => matches!(base, FieldBase::This),
            _ => false,
        })
    }
}
