//! S-195 p.85 — `[&$a] = <rhs>`: a pattern that binds by reference needs a source that can hold one. Zend refuses
//! anything else when it compiles (`zend_compile_assign`, `zend_is_variable_or_call`); phpr used to bind the target
//! to a copy in silence (and, since the scalar-reference Error, to throw at run time).

use mago_syntax::ast::{Access, Expression};

/// A variable, a dimension, a property, or a call (whose result may be a reference).
pub(super) fn referenceable(mut e: &Expression) -> bool {
    while let Expression::Parenthesized(p) = e {
        e = p.expression;
    }
    match e {
        Expression::Variable(_) | Expression::ArrayAccess(_) | Expression::Call(_) => true,
        Expression::Access(a) => !matches!(a, Access::ClassConstant(_)),
        _ => false,
    }
}
