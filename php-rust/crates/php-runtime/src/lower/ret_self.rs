//! S-195: a method's declared return type that names `self` stays unenforced.
//!
//! `lower_hint` resolves `self` to the declaring class, so parameters and
//! properties typed `self` are checked as PHP checks them. On returns the same
//! check cost more than the written threshold on the whole ORM workload
//! (`return $this` under `: self` is the fluent idiom), so a return type that
//! names `self` — alone, nullable, or inside a union — lowers to `None` as it
//! did before (criterion wp195-harness/s195-criterio-self.md p.4 and p.6).
use super::*;

pub(super) fn lower_ret_hint(lo: &Lowerer, hint: &Hint) -> Option<TypeHint> {
    if names_self(hint) {
        None
    } else {
        lower_hint(lo, hint)
    }
}

fn names_self(hint: &Hint) -> bool {
    match hint {
        Hint::Self_(_) | Hint::Parent(_) => true, // (`parent`, checked on parameters and properties since lot 53: same threshold)
        Hint::Nullable(n) => names_self(n.hint),
        Hint::Parenthesized(p) => names_self(p.hint),
        Hint::Union(u) => names_self(u.left) || names_self(u.right),
        _ => false,
    }
}
