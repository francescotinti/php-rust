//! Literal defaults for builtin parameters that callers commonly SKIP with
//! named arguments (`str_getcsv($s, escape: '\\')` — Laravel's validation rule
//! parser). [`super::reorder_named_args`] fills such a hole with the default;
//! a parameter absent here keeps the hole unexpressible.

use crate::hir::{Expr, ExprKind};

pub(super) fn builtin_param_default(name: &[u8], idx: usize) -> Option<ExprKind> {
    let s = |b: &[u8]| Some(ExprKind::Str(b.into()));
    match (name.to_ascii_lowercase().as_slice(), idx) {
        // str_getcsv($string, $separator, $enclosure, $escape)
        (b"str_getcsv", 1) => s(b","),
        (b"str_getcsv", 2) => s(b"\""),
        (b"str_getcsv", 3) => s(b"\\"),
        _ => None,
    }
}

/// A hole before the last supplied argument takes the builtin's literal
/// default when one is declared above; others stay `None` (unexpressible).
pub(super) fn fill_holes(bname: &[u8], slots: &mut [Option<Expr>], line: u32) {
    let last = slots.iter().rposition(|s| s.is_some()).map_or(0, |p| p + 1);
    for (i, slot) in slots[..last].iter_mut().enumerate() {
        if slot.is_none() {
            *slot = builtin_param_default(bname, i).map(|kind| Expr { line, kind });
        }
    }
}
