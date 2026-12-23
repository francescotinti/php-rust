//! What is not a variable, sent to a by-reference parameter of a callee known at compile time (S-195, lot 36).
//!
//! Zend tells three cases apart. The result of a call (ZEND_SEND_VAR_NO_REF): a reference the callee returned is
//! bound, anything else is noticed ("Only variables should be passed by reference") and sent as a copy. A reference
//! assignment (`f($a = &$b)`) sends its target. Every other expression is evaluated, and then refused with the
//! Error "could not be passed by reference", which the caller compiles.

use super::*;

impl<'a> super::super::FnCompiler<'a> {
    /// Push the by-reference argument `a`; `false` when it is neither a call nor a reference assignment.
    pub(in crate::compile) fn call_ref_arg(&mut self, a: &Expr) -> R<bool> {
        match &a.kind {
            ExprKind::AssignRef { target, .. } | ExprKind::AssignRefCall { target, .. } => {
                self.expr(a)?;
                self.emit(Op::Pop);
                let (base, steps) = self.field_path(target)?;
                self.emit(Op::MakeRef { base, steps: steps.into() });
                return Ok(true);
            }
            // The callee's by-reference-ness is judged at run time on the raw result.
            ExprKind::Call { .. } | ExprKind::CallDynamic { .. } | ExprKind::MethodCall { .. } => self.raw_call(a)?,
            // BUG(port): a static method returning by reference is noticed and copied like any other (no raw form).
            ExprKind::New { .. } | ExprKind::StaticCall { .. } | ExprKind::StaticCallDyn { .. } | ExprKind::MethodCallDyn { .. } => self.expr(a)?,
            _ => return Ok(false),
        }
        self.emit(Op::CallHostBuiltin { name: b"__arg_call"[..].into(), argc: 1 });
        let bound = self.alloc_temp();
        self.emit(Op::BindRefTo { base: FieldBase::Local(bound), steps: [].into() });
        self.emit(Op::Pop);
        self.emit(Op::PushRef(bound));
        self.clear_temp_binding(bound);
        self.free_temp();
        Ok(true)
    }
}
