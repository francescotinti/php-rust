//! The compile-time case-insensitive class-name index of one program.
//!
//! First declaration of a name wins; conditional declarations stay out. For a seeded unit the
//! program's class table is `[seed…, own…]` and the seed prefix is never conditional, so its part
//! of the map is the seed's "first index per name" map, which the VM keeps incrementally
//! (`vm/seed_index.rs`) and lends through [`super::SeedLink::seed_names`]: only the unit's own
//! entries are hashed per compile.
use crate::hir::{ClassId, Program};
use rustc_hash::FxHashMap;

pub(super) struct ClassNames<'a> {
    base: Option<&'a FxHashMap<Vec<u8>, ClassId>>,
    pub(super) own: FxHashMap<Vec<u8>, ClassId>,
}

impl<'a> ClassNames<'a> {
    /// `base` = (first-index map of `program.classes[..n]`, `n`).
    pub(super) fn build(program: &Program, base: Option<(&'a FxHashMap<Vec<u8>, ClassId>, usize)>) -> Self {
        let from = base.map_or(0, |(_, n)| n);
        let mut own = FxHashMap::with_capacity_and_hasher(program.classes.len() - from, Default::default()); // sized: no rehash per unit
        for (i, cd) in program.classes.iter().enumerate().skip(from) {
            // A conditional declaration is not resolvable by name until its
            // `Op::DeclareClass` runs, so it stays out of the eager index (its
            // `new X` / static reference resolves dynamically at run time).
            if program.conditional_classes.contains(&i) {
                continue;
            }
            let key = cd.name.to_ascii_lowercase();
            if !base.is_some_and(|(b, _)| b.contains_key(&key)) {
                own.entry(key).or_insert(i);
            }
        }
        ClassNames { base: base.map(|(b, _)| b), own }
    }

    pub(super) fn get(&self, k: &[u8]) -> Option<&ClassId> {
        self.base.and_then(|b| b.get(k)).or_else(|| self.own.get(k))
    }
}
