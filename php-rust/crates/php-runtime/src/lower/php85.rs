//! S-195 p.75 — PHP 8.5 forms: `clone($o, [...])` (clone with), `(void) expr;`, and the arrow function that must be
//! parenthesized on the right of `|>`.

use super::*;
use crate::hir::Expr;
use mago_syntax::ast::{Argument, Expression, FunctionCall, Identifier, UnaryPrefixOperator};

impl<'f> Lowerer<'f> {
    /// `clone($o, $with)`: the copy is made by the clone op (and its `__clone`), then the hidden `__clone_with`
    /// assigns the properties from the scope of the call.
    pub(super) fn clone_with(&mut self, fc: &FunctionCall, line: Line) -> Result<Option<ExprKind>, LowerError> {
        let Expression::Identifier(id) = fc.function else { return Ok(None) };
        let name = match id {
            Identifier::Local(l) => l.value,
            Identifier::FullyQualified(f) => strip_leading_backslash(f.value),
            Identifier::Qualified(_) => return Ok(None),
        };
        let args: Vec<&Argument> = fc.argument_list.arguments.iter().collect();
        let [Argument::Positional(o), Argument::Positional(w)] = args[..] else { return Ok(None) };
        if !name.eq_ignore_ascii_case(b"clone") || o.ellipsis.is_some() || w.ellipsis.is_some() {
            return Ok(None);
        }
        let copy = Expr { line, kind: ExprKind::Clone(Box::new(self.lower_expr(o.value)?)) };
        let with = self.lower_expr(w.value)?;
        Ok(Some(ExprKind::Call { name: b"__clone_with"[..].into(), fallback: None, args: vec![copy, with], named: Vec::new() }))
    }

    /// An expression statement; `(void) expr;` evaluates `expr` and USES its value (no `#[\NoDiscard]` warning).
    pub(super) fn expr_stmt(&mut self, e: &Expression) -> Result<Expr, LowerError> {
        if let Expression::UnaryPrefix(u) = e {
            if matches!(u.operator, UnaryPrefixOperator::VoidCast(..)) {
                let inner = self.lower_expr(u.operand)?;
                return Ok(Expr { line: inner.line, kind: ExprKind::Unary(crate::hir::UnOp::Not, Box::new(inner)) });
            }
        }
        self.lower_expr(e)
    }
}

pub(super) fn pipe_rhs(callable: &Expression, line: Line) -> Result<(), LowerError> {
    match callable {
        Expression::ArrowFunction(_) => Err(LowerError::Fatal { message: "Arrow functions on the right hand side of |> must be parenthesized".to_string(), line }),
        _ => Ok(()),
    }
}
