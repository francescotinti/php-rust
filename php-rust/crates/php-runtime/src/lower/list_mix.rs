//! Zend's compile check on destructuring patterns: a nested pattern must use
//! the same syntax as the one around it (`list($a, [$b])` → "Cannot mix [] and
//! list()").

use mago_syntax::ast::{ArrayElement, Expression};

use super::LowerError;
use crate::hir::Line;

/// `Some(true)` for `list(...)`, `Some(false)` for `[...]`, `None` otherwise.
fn kind(e: &Expression) -> Option<bool> {
    match e {
        Expression::List(_) => Some(true),
        Expression::Array(_) => Some(false),
        _ => None,
    }
}

fn value<'a>(el: &'a ArrayElement<'a>) -> Option<&'a Expression<'a>> {
    match el {
        ArrayElement::Value(v) => Some(v.value),
        ArrayElement::KeyValue(kv) => Some(kv.value),
        _ => None,
    }
}

/// Whether any nested pattern under `e` (of syntax `outer`) uses the other syntax.
fn mixed(e: &Expression, outer: bool) -> bool {
    let children: Vec<&Expression> = match e {
        Expression::List(l) => l.elements.iter().filter_map(value).collect(),
        Expression::Array(a) => a.elements.iter().filter_map(value).collect(),
        _ => return false,
    };
    children.into_iter().any(|c| match kind(c) {
        Some(k) if k != outer => true,
        Some(k) => mixed(c, k),
        None => false,
    })
}

/// Reject a destructuring target that mixes the two syntaxes.
pub(super) fn check(target: &Expression, line: Line) -> Result<(), LowerError> {
    match kind(target) {
        Some(k) if mixed(target, k) => Err(LowerError::Fatal { message: "Cannot mix [] and list()".into(), line }),
        _ => Ok(()),
    }
}
