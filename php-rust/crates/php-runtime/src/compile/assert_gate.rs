//! S-195 lot 31 — `assert()` behind `zend.assertions`. With the directive at 0 or -1 Zend jumps over the call: the
//! arguments are not evaluated and the expression is `true`. (An unqualified `assert` in a namespace is the global
//! one: PHP refuses a namespaced function of that name.)

use super::*;

impl<'a> super::FnCompiler<'a> {
    /// `call_user_func("extract", …)` with a LITERAL name of a scope-introspection builtin: Zend compiles a direct call
    /// (S-195 lot 32) — the only way those are reachable through a name (`Vm::no_dynamic`).
    fn cuf_literal(name: &[u8], fallback: Option<&[u8]>, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> Option<(&'static [u8], Vec<Expr>)> {
        let is = |w: &[u8]| name.eq_ignore_ascii_case(w) || fallback.is_some_and(|f| f.eq_ignore_ascii_case(w));
        let array = is(b"call_user_func_array");
        if !named.is_empty() || !(array || is(b"call_user_func")) {
            return None;
        }
        let ExprKind::Str(s) = &args.first()?.kind else { return None };
        const NAMES: [&[u8]; 6] = [b"extract", b"compact", b"get_defined_vars", b"func_get_args", b"func_get_arg", b"func_num_args"];
        let f = NAMES.iter().find(|w| s.eq_ignore_ascii_case(w))?;
        let rest = match array {
            true if args.len() == 2 => vec![Expr { line: args[1].line, kind: ExprKind::Spread(Box::new(args[1].clone())) }],
            true => return None,
            false => args[1..].to_vec(),
        };
        Some((f, rest))
    }

    pub(in crate::compile) fn call_gated(&mut self, name: &[u8], fallback: Option<&[u8]>, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        if let Some((f, rest)) = Self::cuf_literal(name, fallback, args, named) {
            return self.call(f, None, &rest, &[]);
        }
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
