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
