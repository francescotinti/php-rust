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

    /// A call by name. `f($a[])` towards a parameter taken by value: with `f` known Zend refuses the script, which is not run here
    /// either (towards a method, known only when it runs, the same is an Error).
    pub(in crate::compile) fn call(&mut self, name: &[u8], fallback: Option<&[u8]>, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        let at = self.ops.len();
        self.call_known(name, fallback, args, named)?;
        if fallback.is_none() && args.iter().any(|a| matches!(a.kind, ExprKind::AppendArg(_))) && self.ops[at..].iter().any(|o| matches!(o, Op::Fatal(_))) {
            return Err(CompileError::Unsupported("expression AppendArg".into()));
        }
        Ok(())
    }

    /// `++$this`: refused when it runs, by the operand's type.
    pub(in crate::compile) fn incdec_this(&mut self, inc: bool, pre: bool) -> R<()> {
        let slot = self.alloc_temp();
        self.emit(Op::This);
        self.emit(Op::StoreSlot(slot));
        self.emit(Op::IncDecSlot { slot, inc, pre });
        self.free_temp();
        Ok(())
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
