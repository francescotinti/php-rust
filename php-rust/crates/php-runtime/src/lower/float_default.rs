//! An integer default of a float type is a float (S-195, cure 102): zend_is_valid_default_value.
//!
//! Where the declared type admits float and not int, Zend converts an integer default while compiling. A
//! default that is not a literal (a constant, an expression) is converted when it is evaluated, through the
//! hidden `__float_default`; anything that is not an integer passes unchanged.

use crate::hir::{Expr, ExprKind, UnOp};
use crate::lower::{compile_checks, Lowerer};
use mago_syntax::ast::Hint;

impl Lowerer<'_> {
    /// A parameter default: only an integer LITERAL is converted (S-195 lot 37) — a constant default keeps its
    /// expression for Reflection and is converted where the argument is bound.
    pub(in crate::lower) fn float_default_lit(hint: Option<&Hint>, e: Expr) -> Expr {
        match &e.kind {
            ExprKind::Int(_) => Self::float_default(hint, e),
            ExprKind::Unary(UnOp::Neg | UnOp::Plus, inner) if matches!(inner.kind, ExprKind::Int(_)) => Self::float_default(hint, e),
            _ => e,
        }
    }

    pub(in crate::lower) fn float_default(hint: Option<&Hint>, e: Expr) -> Expr {
        if !hint.is_some_and(compile_checks::wants_float) {
            return e;
        }
        let line = e.line;
        match e.kind {
            ExprKind::Int(n) => Expr { line, kind: ExprKind::Float(n as f64) },
            ExprKind::Unary(op @ (UnOp::Neg | UnOp::Plus), inner) if matches!(inner.kind, ExprKind::Int(_)) => {
                let ExprKind::Int(n) = inner.kind else { unreachable!() };
                Expr { line, kind: ExprKind::Float(if op == UnOp::Neg { -(n as f64) } else { n as f64 }) }
            }
            // No integer can come out of these.
            ExprKind::Null | ExprKind::Bool(_) | ExprKind::Float(_) | ExprKind::Str(_) | ExprKind::Array(_) => Expr { line, kind: e.kind },
            kind => {
                let call = ExprKind::Call { name: b"__float_default"[..].into(), fallback: None, args: vec![Expr { line, kind }], named: Vec::new() };
                Expr { line, kind: call }
            }
        }
    }
}
