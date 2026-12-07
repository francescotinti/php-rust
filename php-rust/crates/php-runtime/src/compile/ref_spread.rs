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

impl super::FnCompiler<'_> {
    /// A spread call to a builtin with by-reference parameters (`preg_match(...$args)`,
    /// `sort(...$a)`) whose by-ref positions all come from the spread: dispatched by
    /// name through `CallValueArgs`, where the VM's dynamic path binds reference
    /// elements (`vm/dyn_ref.rs`). `None` when the call is not of that shape.
    pub(super) fn spread_byref_builtin(&mut self, name: &[u8], args: &[Expr]) -> Option<R<()>> {
        let first_spread = args.iter().position(|a| matches!(a.kind, ExprKind::Spread(_)))?;
        let lc = name.to_ascii_lowercase();
        let ref_at = if let Some((_, i)) = crate::vm::host_builtin_out_param(&lc) {
            i
        } else if crate::vm::host_builtin_ref_first(&lc).is_some()
            || matches!(self.ctx.registry.get(&lc), Some(crate::builtin::Builtin::RefFirst(_)))
        {
            0
        } else {
            return None;
        };
        if first_spread > ref_at {
            return None;
        }
        Some(self.call_by_name_spread(lc, args))
    }

    /// `name(...$args)` dispatched by name through `CallValueArgs` (the run-time
    /// binder passes reference elements by reference). Leaves `[result]`.
    pub(super) fn call_by_name_spread(&mut self, name: Vec<u8>, args: &[Expr]) -> R<()> {
        let k = self.konst(Const::Str(php_types::PhpStr::new(name)));
        self.emit(Op::PushConst(k));
        self.build_args_array(args)?;
        self.emit(Op::CallValueArgs);
        Ok(())
    }
}
