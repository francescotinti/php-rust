//! S-195 p.73 — the name of an anonymous class: `<Parent>@anonymous\0…` when it extends a class, else the first
//! interface it implements, else `class@anonymous\0…` (zend_generate_anon_class_name).

use super::*;
use mago_syntax::ast::AnonymousClass;

pub(super) fn prefix(lo: &Lowerer, anon: &AnonymousClass, line: Line) -> Vec<u8> {
    let base: Option<Box<[u8]>> = match (&anon.extends, &anon.implements) {
        (Some(ext), _) => parent_name(lo, ext, line).ok(),
        (None, Some(imp)) => imp.types.iter().next().map(|id| lo.resolve_class(id)),
        _ => None,
    };
    [base.as_deref().unwrap_or(b"class"), b"@anonymous\0"].concat()
}

/// The number after `$` in the name. Inside a unit it counts that unit's anonymous classes. An `eval` unit has no
/// name of its own — two evals on one line are both `file(N) : eval()'d code` — so its classes draw from a counter
/// of the process (S-195 lot 53), as Zend's run-time-definition key does: the second `eval` used to find the first
/// one's class under its own name and run THAT class.
pub(super) fn serial(lo: &mut Lowerer) -> u32 {
    static EVAL: std::sync::atomic::AtomicU32 = std::sync::atomic::AtomicU32::new(0);
    let n = lo.anon_count;
    lo.anon_count += 1;
    if lo.prog_name.ends_with(b"eval()'d code") { EVAL.fetch_add(1, std::sync::atomic::Ordering::Relaxed) } else { n }
}
