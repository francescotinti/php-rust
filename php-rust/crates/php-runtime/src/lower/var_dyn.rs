//! Variable variables in quiet (BP_VAR_IS) position: `$$k ?? d`, `isset($$k)`,
//! `empty(${expr})`. The NAME is a runtime value, so these lower to the hidden
//! host call `__var_dyn_quiet(name)` (vm/unset_dyn.rs): the value, or null
//! without an "Undefined variable" warning (Blade's `$$__key ?? $__value`).

use mago_syntax::ast::{Access, Expression, Variable};

use crate::hir::{Expr, ExprKind, Line};

use super::*;

impl<'f> Lowerer<'f> {
    /// `Some(__var_dyn_quiet(name))` when `e` is `$$x` / `${expr}`.
    pub(super) fn quiet_var_dyn(&mut self, e: &Expression, line: Line) -> Result<Option<Expr>, LowerError> {
        // `isset(Foo::$p)` / `Foo::$p ?? d` on a NAMED class: a plain static read
        // would throw for a private or undeclared property, where isset is
        // silent — `__static_prop_quiet('Foo', 'p')` reads it quietly.
        if let Expression::Access(Access::StaticProperty(sp)) = e {
            if let (Expression::Identifier(_), Variable::Direct(_)) = (sp.class, &sp.property) {
                if let crate::hir::ClassRef::Named(cls) = self.class_ref_of(sp.class, line)? {
                    let name = static_prop_name(&sp.property, line)?;
                    let s = |b: &[u8]| Expr { line, kind: ExprKind::Str(b.into()) };
                    let kind = ExprKind::Call {
                        name: b"__static_prop_quiet".to_vec().into(),
                        fallback: None,
                        args: vec![s(&cls), s(&name)],
                        named: Vec::new(),
                    };
                    return Ok(Some(Expr { line, kind }));
                }
            }
        }
        if is_bare_this(e) {
            let kind = ExprKind::Call {
                name: b"__var_dyn_quiet".to_vec().into(),
                fallback: None,
                args: vec![Expr { line, kind: ExprKind::Str((&b"this"[..]).into()) }],
                named: Vec::new(),
            };
            return Ok(Some(Expr { line, kind }));
        }
        let Expression::Variable(var @ (Variable::Nested(_) | Variable::Indirect(_))) = e else {
            return Ok(None);
        };
        let name = self.lower_variable_name(var, line)?;
        let kind = ExprKind::Call {
            name: b"__var_dyn_quiet".to_vec().into(),
            fallback: None,
            args: vec![name],
            named: Vec::new(),
        };
        Ok(Some(Expr { line, kind }))
    }

    /// `e` lowered for a quiet position: a variable variable reads through
    /// [`Self::quiet_var_dyn`], anything else as usual.
    pub(super) fn quiet_or_expr(&mut self, e: &Expression, line: Line) -> Result<Expr, LowerError> {
        match self.quiet_var_dyn(e, line)? {
            Some(q) => Ok(q),
            None => self.lower_expr(e),
        }
    }
}

/// A bare `$this` (BP_VAR_IS reads of it go through `__var_dyn_quiet('this')`).
pub(super) fn is_bare_this(e: &Expression) -> bool {
    matches!(e, Expression::Variable(Variable::Direct(d)) if d.name == b"$this")
}

impl<'f> Lowerer<'f> {
    /// An interpolated string part. `"${name}"` / `"${name[k]}"` (the PHP 8.2
    /// deprecated forms) read `$name` / `$name[k]` — mago parses them as a
    /// variable variable over a bare identifier, which is what they are NOT.
    /// (PHP's compile-time deprecation for them is not emitted: no lowering diags.)
    pub(super) fn lower_interp(&mut self, e: &Expression) -> Result<Expr, LowerError> {
        if let Expression::Variable(Variable::Indirect(iv)) = e {
            let line = self.line_of(mago_span::HasSpan::span(e));
            fn named<'a>(x: &Expression<'a>) -> Option<&'a [u8]> {
                match x {
                    Expression::Identifier(id @ mago_syntax::ast::Identifier::Local(_)) => Some(id.value()),
                    _ => None,
                }
            }
            // zend_compile: both `${…}` forms in a string are deprecated (8.2).
            let simple = named(iv.expression).is_some() || matches!(iv.expression, Expression::ArrayAccess(aa) if named(aa.array).is_some());
            self.compile_deprecated(if simple { "Using ${var} in strings is deprecated, use {$var} instead".into() } else { "Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead".into() }, line);
            if let Some(n) = named(iv.expression) {
                return Ok(Expr { line, kind: self.named_var(n) });
            }
            if let Expression::ArrayAccess(aa) = iv.expression {
                if let Some(n) = named(aa.array) {
                    let base = Box::new(Expr { line, kind: self.named_var(n) });
                    let index = Box::new(self.lower_expr(aa.index)?);
                    return Ok(Expr { line, kind: ExprKind::Index { base, index } });
                }
            }
        }
        self.lower_expr(e)
    }

    /// `$name` read by its bare name: `$this`, a superglobal, or a local slot.
    fn named_var(&mut self, name: &[u8]) -> ExprKind {
        if name == b"this" {
            ExprKind::This
        } else if let Some(idx) = crate::bytecode::superglobal_index(name) {
            ExprKind::Superglobal(idx)
        } else {
            ExprKind::Var(self.slot_for(name))
        }
    }
}
