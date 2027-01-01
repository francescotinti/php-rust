//! Operands of a constant expression that Zend judges before reading them (S-195 lot 96).
use super::super::*;

impl<'a> FnCompiler<'a> {
    /// Inside a constant expression the value on the stack, the base of an `[…]` or the source of a `...`, goes through
    /// `__ce_operand`: no `offsetGet` and no iterator runs there. A literal needs no judge.
    pub(in crate::compile) fn const_operand(&mut self, e: &Expr, spread: bool) {
        if !self.cexpr || matches!(e.kind, ExprKind::Array(_)) && !spread {
            return;
        }
        let k = self.konst(Const::Bool(spread));
        self.emit(Op::PushConst(k));
        self.emit(Op::CallHostBuiltin { name: b"__ce_operand"[..].into(), argc: 2 });
    }

    /// `C::m(...)` in a constant expression: `[C, 'm']` is judged first, for no closure of `__callStatic` is made there.
    pub(in crate::compile) fn const_callable(&mut self, e: &Expr) -> R<()> {
        self.expr(e)?;
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k));
        self.emit(Op::CallHostBuiltin { name: b"__ce_operand"[..].into(), argc: 2 });
        self.emit(Op::Pop);
        Ok(())
    }
}
