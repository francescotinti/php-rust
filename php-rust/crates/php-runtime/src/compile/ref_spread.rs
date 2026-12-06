use super::*;

impl super::FnCompiler<'_> {
    /// A by-reference-first builtin on a property/element place with a spread
    /// among the rest (guzzle's `array_push($v->handlers, ...$a, ...$b)`):
    /// read-modify-write through a temp slot, reusing the plain-variable
    /// spread path. Leaves `[result]`.
    pub(super) fn ref_builtin_spread_rmw(&mut self, name: &[u8], first: &Expr, place: &Place, rest: &[Expr]) -> R<()> {
        let tmp = self.alloc_temp();
        self.expr(first)?;
        self.emit(Op::StoreSlot(tmp));
        let mut targs = vec![Expr { line: first.line, kind: ExprKind::Var(tmp) }];
        targs.extend_from_slice(rest);
        self.call_ref_builtin(name, &targs)?;
        self.assign_place(place, &Expr { line: first.line, kind: ExprKind::Var(tmp) })?;
        self.emit(Op::Pop);
        self.free_temp();
        Ok(())
    }
}
