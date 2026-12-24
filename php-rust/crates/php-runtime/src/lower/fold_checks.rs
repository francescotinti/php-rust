//! S-195 lot 40 — what Zend folds while compiling and then refuses: a spread whose operand is a constant that is not
//! an array (zend_try_ct_eval_array), `::class` on a folded constant (zend_compile_class_name).

use super::*;

/// The type of an expression Zend folds to a scalar constant, as its error names it.
fn folded(e: &Expression<'_>) -> Option<&'static str> {
    match e {
        Expression::Parenthesized(p) => folded(p.expression),
        Expression::Literal(Literal::Integer(_)) => Some("int"),
        Expression::Literal(Literal::Float(_)) => Some("float"),
        Expression::Literal(Literal::String(_)) => Some("string"),
        Expression::Literal(Literal::Null(_)) => Some("null"),
        Expression::Literal(Literal::True(_)) => Some("true"),
        Expression::Literal(Literal::False(_)) => Some("false"),
        Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Negation(_) | UnaryPrefixOperator::Plus(_)) => folded(u.operand).filter(|t| matches!(*t, "int" | "float")),
        Expression::Binary(b) if matches!(b.operator, BinaryOperator::Addition(_) | BinaryOperator::Subtraction(_) | BinaryOperator::Multiplication(_)) => match (folded(b.lhs)?, folded(b.rhs)?) {
            ("int", "int") => Some("int"),
            ("int" | "float", "int" | "float") => Some("float"),
            _ => None,
        },
        _ => None,
    }
}

impl<'ast, 'arena> Checker<'ast, 'arena> {
    /// `[...42]`: the operand of a spread is a constant that cannot be unpacked.
    pub(super) fn spread_folded<'m>(&mut self, els: impl Iterator<Item = &'m ArrayElement<'arena>>, off: u32) where 'arena: 'm {
        for el in els {
            if let ArrayElement::Variadic(v) = el {
                if let Some(t) = folded(v.value) {
                    return self.fail(format!("Only arrays and Traversables can be unpacked, {t} given"), off);
                }
            }
        }
    }

    /// `(1+1)::class`: a literal number is no class name at all, any other folded constant that is not a string is
    /// refused by its type.
    pub(super) fn class_folded(&mut self, class: &Expression<'arena>, off: u32) {
        let mut e = class;
        while let Expression::Parenthesized(p) = e {
            e = p.expression;
        }
        match e {
            Expression::Literal(Literal::Integer(_) | Literal::Float(_)) => self.fail("Illegal class name".into(), off),
            Expression::Array(Array { elements, .. }) | Expression::LegacyArray(LegacyArray { elements, .. }) if elements.is_empty() => self.fail("Cannot use \"::class\" on array".into(), off),
            _ => {
                if let Some(t) = folded(e).filter(|t| *t != "string") {
                    self.fail(format!("Cannot use \"::class\" on {t}"), off);
                }
            }
        }
    }
}
