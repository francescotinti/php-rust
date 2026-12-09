//! S-195 p.71 — a named argument on a dynamic call (`$f(n: $v)`, `$obj(n: $v)`, `(expr)(n: $v)`).
//!
//! The callee is only known at run time: the argument travels as `...['n' => $v]`, which the run-time binder
//! already maps onto the callee's parameters (a string key of an unpacked array IS a named argument, PHP 8.1).

use crate::hir::{ArrayElem, Expr, ExprKind, Line};

pub(super) fn named_as_spread(name: &[u8], value: Expr, line: Line) -> Expr {
    let key = Some(Expr { line, kind: ExprKind::Str(name.into()) });
    let one = Expr { line, kind: ExprKind::Array(vec![ArrayElem { key, value, by_ref: false }]) };
    Expr { line, kind: ExprKind::Spread(Box::new(one)) }
}
