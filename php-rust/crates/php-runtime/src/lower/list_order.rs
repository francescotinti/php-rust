//! Leaf assignment of a `list()` / `[...] =` destructuring target. Zend reads
//! the source element (`FETCH_LIST_R`, key included) BEFORE it evaluates the
//! target's own dims: `list($a[$i++] => $a[$i++]) = …` evaluates the key `$i++`
//! first. A plain `AssignPlace` evaluates the place's index first, so a target
//! with a side-effecting index reads the element into a temp beforehand.

use crate::hir::{Expr, ExprKind, Line, Place, PlaceBase, PlaceStep};

use super::*;

impl<'f> Lowerer<'f> {
    /// The assignment(s) binding `elem` (the `temp[key]` read) to the leaf
    /// lvalue `target`.
    pub(super) fn list_leaf(&mut self, target: &Expression, elem: Expr, line: Line) -> Result<Expr, LowerError> {
        let place = self.lower_place(target, line)?;
        if let (PlaceBase::Local(slot), true) = (&place.base, place.steps.is_empty()) {
            return Ok(Expr { line, kind: ExprKind::Assign(*slot, Box::new(elem)) });
        }
        if !needs_hoist(&place) {
            return Ok(Expr { line, kind: ExprKind::AssignPlace(place, Box::new(elem)) });
        }
        // `[@listK = temp[key], place = @listK]` as a nested one-element list:
        // the inner ListAssign stores the element first, then assigns it.
        let hold = self.fresh_list_temp();
        let assign = Expr { line, kind: ExprKind::AssignPlace(place, Box::new(Expr { line, kind: ExprKind::Var(hold) })) };
        Ok(Expr { line, kind: ExprKind::ListAssign { temp: hold, rhs: Box::new(elem), assigns: vec![assign] } })
    }
}

/// A dim/property name that is not a literal or a plain variable may have side
/// effects (or read state a key expression changes).
fn needs_hoist(place: &Place) -> bool {
    place.steps.iter().any(|s| match s {
        PlaceStep::Index(e) | PlaceStep::PropDyn(e) => !matches!(
            e.kind,
            ExprKind::Int(_) | ExprKind::Str(_) | ExprKind::Var(_) | ExprKind::Null | ExprKind::Bool(_) | ExprKind::Float(_)
        ),
        _ => false,
    })
}

/// Whether an lvalue-ish chain contains a nullsafe step (`$a?->b->c`,
/// `$a->b?->c`): Zend refuses a reference into it at compile time.
pub(super) fn has_nullsafe(e: &Expression) -> bool {
    use mago_syntax::ast::{Access, Call};
    match e {
        Expression::Access(Access::NullSafeProperty(_)) | Expression::Call(Call::NullSafeMethod(_)) => true,
        Expression::Access(Access::Property(p)) => has_nullsafe(p.object),
        Expression::Call(Call::Method(m)) => has_nullsafe(m.object),
        Expression::ArrayAccess(a) => has_nullsafe(a.array),
        Expression::Parenthesized(p) => has_nullsafe(p.expression),
        _ => false,
    }
}

/// The bare `$this` variable (also through `&$this`): Zend rejects it as a
/// write target at compile time ("Cannot re-assign $this" and siblings).
pub(super) fn is_this(e: &Expression) -> bool {
    match e {
        Expression::Variable(mago_syntax::ast::Variable::Direct(d)) => d.name.eq_ignore_ascii_case(b"$this"),
        Expression::UnaryPrefix(u) if matches!(u.operator, mago_syntax::ast::UnaryPrefixOperator::Reference(_)) => is_this(u.operand),
        Expression::Parenthesized(p) => is_this(p.expression),
        _ => false,
    }
}

pub(super) fn this_fatal(message: &str, line: Line) -> LowerError {
    LowerError::Fatal { message: message.into(), line }
}
