//! Up-front existence check for the traits a class-like `use`s. The member
//! loop of `resolve_trait` / `lower_class_body` lowers every method body
//! before flattening, and only flattening needs the used traits — so a
//! not-yet-loaded trait used to surface AFTER all that work, which was then
//! thrown away: the autoload retry (`Vm::lower_unit`) or the late-binding
//! deferral re-lowers the whole declaration. Carbon's `Date` trait uses ~20
//! traits (one retry each); Eloquent models defer on their concerns.
//! Same condition, same first-missing order and the same declared-case name
//! (Composer's PSR-4 paths are case-sensitive) as the flattening check.

use mago_syntax::ast::{ClassLikeMember, Trait};
use rustc_hash::FxHashMap as HashMap;

use crate::hir::Line;

use super::*;

impl<'f> Lowerer<'f> {
    /// `Err(UndefinedClass)` for the first used trait that is neither seeded /
    /// already lowered nor declared in this unit (`unit_asts`, if given).
    pub(super) fn check_used_traits<'a>(
        &self,
        members: impl Iterator<Item = &'a ClassLikeMember<'a>>,
        unit_asts: Option<&HashMap<Vec<u8>, &Trait>>,
        line: Line,
    ) -> Result<(), LowerError> {
        for m in members {
            let ClassLikeMember::TraitUse(u) = m else { continue };
            for tn in u.trait_names.iter() {
                let fqn = self.resolve_class(tn);
                let key = fqn.to_ascii_lowercase();
                if !self.traits.contains_key(&key) && !unit_asts.is_some_and(|a| a.contains_key(&key)) {
                    return Err(LowerError::UndefinedClass { name: fqn, kind: MissingSym::Trait, line });
                }
            }
        }
        Ok(())
    }
}
