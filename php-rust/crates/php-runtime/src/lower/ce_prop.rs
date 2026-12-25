//! S-195 lot 41 — `->` inside a constant expression (zend_ast_evaluate, ZEND_AST_PROP / ZEND_AST_NULLSAFE_PROP).
//!
//! Zend reads a property in a constant expression only from an enum case; on any other object the evaluation
//! throws the Error "Fetching properties on non-enums in constant expressions is not allowed" — after the name
//! was evaluated. The checker walks every constant expression (`compile_checks::cexpr`) and marks the accesses
//! it meets; the lowering wraps the object of a marked access in the hidden `__ce_obj`, which judges it.

use crate::hir::{Expr, ExprKind};
use std::cell::RefCell;

thread_local! {
    /// Byte offsets of the member selectors of the marked accesses of the unit being lowered.
    static SITES: RefCell<Vec<u32>> = const { RefCell::new(Vec::new()) };
}

pub(in crate::lower) fn reset() {
    SITES.with(|s| s.borrow_mut().clear());
}

pub(in crate::lower) fn note(off: u32) {
    SITES.with(|s| s.borrow_mut().push(off));
}

/// The object of the access whose selector starts at `off`, guarded when the access was marked. A computed name
/// travels through the guard too, so that it is evaluated before the object is judged (`__ce_name` gives it back).
pub(in crate::lower) fn guard(object: Expr, off: u32) -> Expr {
    if !SITES.with(|s| s.borrow().contains(&off)) {
        return object;
    }
    let line = object.line;
    Expr { line, kind: ExprKind::Call { name: b"__ce_obj"[..].into(), fallback: None, args: vec![object], named: Vec::new() } }
}

/// The computed name of a guarded access: evaluated as the guard's second argument, read back as the name.
pub(in crate::lower) fn guard_dyn(mut object: Expr, name: Expr) -> (Expr, Expr) {
    let line = object.line;
    match &mut object.kind {
        ExprKind::Call { name: f, args, .. } if &f[..] == b"__ce_obj" && args.len() == 1 => args.push(name),
        _ => return (object, name),
    }
    (object, Expr { line, kind: ExprKind::Call { name: b"__ce_name"[..].into(), fallback: None, args: Vec::new(), named: Vec::new() } })
}

/// (lot 42) The same for `?->{…}`: a null object must not evaluate the name, so the guard only holds its judgement
/// (`__ce_hold`) and the name pronounces it once computed.
pub(in crate::lower) fn guard_dyn_nullsafe(mut object: Expr, name: Expr) -> (Expr, Expr) {
    let line = object.line;
    match &mut object.kind {
        ExprKind::Call { name: f, args, .. } if &f[..] == b"__ce_obj" && args.len() == 1 => *f = b"__ce_hold"[..].into(),
        _ => return (object, name),
    }
    (object, Expr { line, kind: ExprKind::Call { name: b"__ce_name"[..].into(), fallback: None, args: vec![name], named: Vec::new() } })
}
