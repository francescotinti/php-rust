//! The value of `$a = &$b` is the bound cell read AFTER the bind (S-195 lot 56, Zend gh10168).
//!
//! Zend destroys the value the target held inside the assignment: a destructor that rewrites the target (through the
//! fresh reference, so the source too) decides what the expression yields. The bind ops push the value they saw
//! before that. What Zend yields is the reference itself, so the node carries a read of the SOURCE — the same cell,
//! whatever the destructor did to the target's container — where reading it again repeats no side effect.

use crate::hir::{Expr, ExprKind, Place, PlaceBase, PlaceStep};
use crate::lower::Lowerer;
use mago_syntax::ast::Expression;

impl Lowerer<'_> {
    /// The re-read of a reference-assignment source, when every part of it is a plain variable, name or literal.
    pub(in crate::lower) fn ref_bind_read(&mut self, rhs: &Expression, source: &Place) -> Option<Box<Expr>> {
        let plain = |e: &Expr| matches!(e.kind, ExprKind::Var(_) | ExprKind::Int(_) | ExprKind::Str(_));
        let base = matches!(source.base, PlaceBase::Local(_) | PlaceBase::Global(_) | PlaceBase::This | PlaceBase::StaticProp { .. });
        let steps = source.steps.iter().all(|s| match s {
            PlaceStep::Prop(_) => true,
            PlaceStep::Index(e) => plain(e),
            PlaceStep::Append | PlaceStep::PropDyn(_) => false,
        });
        if !(base && steps) {
            return None;
        }
        self.lower_expr(rhs).ok().map(Box::new)
    }
}
