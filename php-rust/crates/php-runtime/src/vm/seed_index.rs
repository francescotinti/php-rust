//! The seeded lowerer's class-name index, kept between units.
//!
//! Every `include` lowers against the seed (all classes known so far) and needs the case-folded
//! name → seed index map of the ones already declared at run time. Rebuilt per unit that was one
//! pass over every seed class (Laravel: thousands, per file). The map only grows the way its
//! inputs do — `seed_classes` and `seed_aliases` append, `class_index` never loses a key
//! (`class_index_put` is its only writer) — so the non-conditional part is kept here and
//! extended; conditional names (whose target can move) and aliases go into the unit's overlay.
use super::*;
use crate::lower::ClassIndex;
use rustc_hash::FxHashMap;
use std::rc::Rc;

#[derive(Default)]
pub(super) struct SeedIndexCache {
    /// Non-conditional declared seed names → their first seed index.
    map: Rc<FxHashMap<Vec<u8>, usize>>,
    /// Every seed name → its first seed index.
    first: FxHashMap<Vec<u8>, usize>,
    seen_seed: usize,
    seen_cond: usize,
    built: bool,
    /// Keys newly registered in `class_index` since the last refresh.
    pub(super) decl_log: Vec<Vec<u8>>,
}

impl<'m> Vm<'m> {
    /// The class index a seeded lowering of the next unit starts from (same content as the
    /// per-unit build of `lower_parsed_impl` under `SeedNames::Declared`).
    pub(super) fn seed_class_index(&mut self) -> ClassIndex {
        let c = &mut self.seed_index;
        let (seed, cond, decl) = (&self.seed_classes, &self.seed_conditional, &self.class_index);
        if !c.built || c.seen_cond != cond.len() || c.seen_seed > seed.len() {
            *c = SeedIndexCache { built: true, seen_cond: cond.len(), ..Default::default() };
        }
        let map = Rc::make_mut(&mut c.map);
        for (i, cd) in seed.iter().enumerate().skip(c.seen_seed) {
            let key = cd.name.to_ascii_lowercase();
            if c.first.contains_key(&key) {
                continue;
            }
            c.first.insert(key.clone(), i);
            if !cond.contains(&key) && decl.contains_key(&key) {
                map.insert(key, i);
            }
        }
        c.seen_seed = seed.len();
        for key in c.decl_log.drain(..) {
            if let Some(&i) = c.first.get(&key) {
                if !cond.contains(&key) {
                    map.entry(key).or_insert(i);
                }
            }
        }
        let mut ix = ClassIndex::new(c.map.clone());
        for key in cond {
            let (Some(&i), Some(&rid)) = (c.first.get(key), decl.get(key)) else { continue };
            let idx = if rid < seed.len() && seed[rid].name.eq_ignore_ascii_case(key) { rid } else { i };
            ix.insert(key.clone(), idx);
        }
        for (alias, orig) in &self.seed_aliases {
            if let Some(&i) = ix.get(&orig.to_ascii_lowercase()) {
                let a = alias.to_ascii_lowercase();
                if !ix.contains_key(&a) {
                    ix.insert(a, i);
                }
            }
        }
        ix
    }
}
