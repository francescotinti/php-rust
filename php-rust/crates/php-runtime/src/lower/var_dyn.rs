//! Variable variables in quiet (BP_VAR_IS) position: `$$k ?? d`, `isset($$k)`,
//! `empty(${expr})`. The NAME is a runtime value, so these lower to the hidden
//! host call `__var_dyn_quiet(name)` (vm/unset_dyn.rs): the value, or null
//! without an "Undefined variable" warning (Blade's `$$__key ?? $__value`).

use mago_syntax::ast::{Expression, Variable};

use crate::hir::{Expr, ExprKind, Line};

use super::*;

impl<'f> Lowerer<'f> {
    /// `Some(__var_dyn_quiet(name))` when `e` is `$$x` / `${expr}`.
    pub(super) fn quiet_var_dyn(&mut self, e: &Expression, line: Line) -> Result<Option<Expr>, LowerError> {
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
