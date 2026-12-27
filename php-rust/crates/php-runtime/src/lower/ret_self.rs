//! S-195: a method's declared return type that names `self` or `parent`.
//!
//! `lower_hint` resolves `self` to the declaring class, so a return typed
//! `self` is checked as PHP checks it, like parameters and properties. The
//! check was withheld on returns until lot 65 for its cost on the whole ORM
//! workload; measured again on 27/12 it sits inside the dispersion
//! (criterion wp195-harness/s195-criterio-promozione-c.md, lot 65).
use super::*;

pub(super) fn lower_ret_hint(lo: &Lowerer, hint: &Hint) -> Option<TypeHint> {
    lower_hint(lo, hint)
}
