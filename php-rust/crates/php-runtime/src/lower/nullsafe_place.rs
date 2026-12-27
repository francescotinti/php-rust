//! S-195 lot 61 — `?->` inside `isset()` / `empty()`: the object is read in silence (an undefined variable, a null
//! link) and the property is tested on what it yields. The receiver variable of `$u?->m()->p` is silent too.

use super::*;

impl<'a> Lowerer<'a> {
    pub(super) fn nullsafe_test_place(&mut self, e: &Expression, line: Line) -> Result<Place, LowerError> {
        let quiet = |object: Expr| Expr { line, kind: ExprKind::Coalesce(Box::new(object), Box::new(Expr { line, kind: ExprKind::Null })) };
        if let Expression::Access(Access::NullSafeProperty(p)) = e {
            let object = self.lower_expr(p.object)?;
            let step = match self.member_sel(&p.property, line)? {
                MemberSel::Static(name) => PlaceStep::Prop(name),
                MemberSel::Dynamic(name) => PlaceStep::PropDyn(name),
            };
            return Ok(Place { base: PlaceBase::Value(Box::new(quiet(object))), steps: vec![step] });
        }
        // (lot 62) `isset($GLOBALS)`, `empty($GLOBALS)`: the symbol table, not a variable of that name.
        if matches!(e, Expression::Variable(Variable::Direct(d)) if strip_dollar(d.name) == b"GLOBALS") {
            return Ok(Place { base: PlaceBase::Value(Box::new(Expr { line, kind: ExprKind::GlobalsArray })), steps: Vec::new() });
        }
        let mut place = self.lower_place(e, line)?;
        if let (PlaceBase::Value(v), false) = (&place.base, place.steps.is_empty()) {
            if matches!(&v.kind, ExprKind::MethodCall { nullsafe: true, object, .. } if matches!(object.kind, ExprKind::Var(_))) {
                place.base = PlaceBase::Value(Box::new(quiet((**v).clone())));
            }
        }
        Ok(place)
    }
}
