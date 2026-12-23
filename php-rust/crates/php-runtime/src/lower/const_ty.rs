//! S-195 lot 34 — a typed class constant holds its type (zend_verify_class_constant_type).
//!
//! A literal value is judged while compiling. Any other value (a global constant, another class constant, an
//! expression) is known only when the constant is first read: it is wrapped in the hidden `__const_ty`, which
//! checks it as strict typing does — no conversion but the integer of a float type — and raises "Cannot assign
//! X to class constant C::N of type T". The type travels as the text Zend shows.

use crate::hir::{Expr, ExprKind};
use crate::lower::Lowerer;
use mago_syntax::ast::Hint;

impl Lowerer<'_> {
    pub(in crate::lower) fn const_typed(&self, hint: Option<&Hint>, name: &[u8], e: Expr) -> Expr {
        if matches!(e.kind, ExprKind::Null | ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_) | ExprKind::Array(_)) {
            return e;
        }
        let (Some(class), Some(h)) = (self.cur_class.clone(), hint.and_then(|h| super::lower_hint(self, h))) else { return e };
        let line = e.line;
        let s = |b: &[u8]| Expr { line, kind: ExprKind::Str(b.into()) };
        let args = vec![e, s(&class), s(name), s(h.display_name().as_bytes())];
        Expr { line, kind: ExprKind::Call { name: b"__const_ty"[..].into(), fallback: None, args, named: Vec::new() } }
    }
}
