//! S-195 lot 31 — `settype($v, T)` on a plain variable. Zend converts in place: the diagnostic of the conversion
//! runs its handler BEFORE the result is stored, and a NAN turned into an array or an object is read again after its
//! warning. So the call is compiled as a warning step, the conversion of the value (hidden `__settype`, in the VM:
//! it has `__toString` and stdClass, which the builtin has not) and a plain assignment.

use super::*;

impl<'a> super::FnCompiler<'a> {
    /// Whether the call was compiled here (`settype` with two plain arguments, the first a local variable).
    pub(in crate::compile) fn settype_var(&mut self, name: &[u8], args: &[Expr]) -> R<bool> {
        let [target, ty] = args else { return Ok(false) };
        let ExprKind::Var(slot) = &target.kind else { return Ok(false) };
        if name != b"settype" || matches!(ty.kind, ExprKind::Spread(_)) {
            return Ok(false);
        }
        let line = target.line;
        let read = || Expr { line, kind: ExprKind::Coalesce(Box::new(target.clone()), Box::new(Expr { line, kind: ExprKind::Null })) };
        let call = |name: &[u8], args: Vec<Expr>| Expr { line, kind: ExprKind::Call { name: name.into(), fallback: None, args, named: Vec::new() } };
        // (The warning step runs first, and its handler: the value is read after it.)
        let warned = call(b"__settype_warn", vec![read(), ty.clone()]);
        self.expr(&Expr { line, kind: ExprKind::Assign(*slot, Box::new(call(b"__settype", vec![warned, read(), ty.clone()]))) })?;
        self.emit(Op::Pop);
        self.expr(&Expr { line, kind: ExprKind::Bool(true) })?;
        Ok(true)
    }
}
