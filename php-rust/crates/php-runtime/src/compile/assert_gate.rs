//! S-195 lot 31 — `assert()` behind `zend.assertions`. With the directive at 0 or -1 Zend jumps over the call: the
//! arguments are not evaluated and the expression is `true`. (An unqualified `assert` in a namespace is the global
//! one: PHP refuses a namespaced function of that name.)

use super::*;

impl<'a> super::FnCompiler<'a> {
    pub(in crate::compile) fn call_gated(&mut self, name: &[u8], fallback: Option<&[u8]>, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        if !name.eq_ignore_ascii_case(b"assert") && !fallback.is_some_and(|f| f.eq_ignore_ascii_case(b"assert")) {
            return self.call(name, fallback, args, named);
        }
        let line = args.first().map_or(0, |a| a.line);
        self.expr(&Expr { line, kind: ExprKind::Call { name: b"__assert_on"[..].into(), fallback: None, args: Vec::new(), named: Vec::new() } })?;
        let to_else = self.emit(Op::JumpIfFalse(Addr::MAX));
        self.call(name, fallback, args, named)?;
        let to_end = self.emit(Op::Jump(Addr::MAX));
        let else_at = self.here();
        self.patch(to_else, Op::JumpIfFalse(else_at));
        self.expr(&Expr { line, kind: ExprKind::Bool(true) })?;
        let end = self.here();
        self.patch(to_end, Op::Jump(end));
        Ok(())
    }
}
