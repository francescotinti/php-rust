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
        let f = NAMES.iter().find(|w| s.eq_ignore_ascii_case(w) && !crate::disabled_fns::is(w))?;
        let rest = match array {
            true if args.len() == 2 => vec![Expr { line: args[1].line, kind: ExprKind::Spread(Box::new(args[1].clone())) }],
            true => return None,
            false => args[1..].to_vec(),
        };
        Some((f, rest))
    }

    /// (lot 97) `call_user_func_array($f, array_slice($args, 0, $n))` with both names global and a literal offset: the slice
    /// is part of the call for Zend (zend_compile_func_cufa) and the callee gets the references of `$args`.
    fn cufa_slice(name: &[u8], fallback: Option<&[u8]>, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> Option<Vec<Expr>> {
        let is = |n: &[u8], w: &[u8]| n.strip_prefix(b"\\").unwrap_or(n).eq_ignore_ascii_case(w);
        let ([f, slice], [], None, true) = (args, named, fallback, is(name, b"call_user_func_array") && !crate::disabled_fns::is(b"array_slice")) else { return None };
        let ExprKind::Call { name, fallback: None, args, named } = &slice.kind else { return None };
        let ([a, Expr { kind: ExprKind::Int(0..), .. }, n], [], true) = (&args[..], &named[..], is(name, b"array_slice")) else { return None };
        if [a, n].iter().any(|e| matches!(e.kind, ExprKind::Spread(_))) { return None; }
        let sent = ExprKind::Call { name: b"__array_slice_sent"[..].into(), fallback: None, args: args.clone(), named: Vec::new() };
        Some(vec![f.clone(), Expr { line: slice.line, kind: sent }])
    }

    pub(in crate::compile) fn call_gated(&mut self, name: &[u8], fallback: Option<&[u8]>, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        if let Some((f, rest)) = Self::cuf_literal(name, fallback, args, named) {
            return self.call(f, None, &rest, &[]);
        }
        if let Some(sliced) = Self::cufa_slice(name, fallback, args, named) {
            return self.call(name, fallback, &sliced, named);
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
