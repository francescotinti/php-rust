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

/// Per seed entry, the id its (case-folded) name is registered under in `class_index` — what
/// `seed_stub_mask` and `unit_remap_elided` looked up by hash for EVERY seed entry of EVERY
/// unit. Kept in step by `class_index_put` (the index's only writer) and extended as the seed
/// grows; consulted only for program entries that are the very seed `Rc` at that position.
#[derive(Default)]
pub(super) struct SeedReg {
    reg: Vec<Option<ClassId>>,
    by_name: FxHashMap<Vec<u8>, Vec<usize>>,
}

impl SeedReg {
    /// `class_index_put` hook: `key` now maps to `cid`.
    pub(super) fn put(&mut self, key: &[u8], cid: ClassId) {
        if let Some(v) = self.by_name.get(key) {
            for &i in v {
                self.reg[i] = Some(cid);
            }
        }
    }
}

impl<'m> Vm<'m> {
    /// The registered id of `program.classes[i]`'s name when it is the seed's own entry `i`;
    /// `None` = not answerable here (the caller looks the name up).
    pub(super) fn seed_reg_view(&self) -> std::cell::Ref<'_, SeedReg> {
        {
            let mut r = self.seed_reg.borrow_mut();
            for cd in &self.seed_classes[r.reg.len()..] {
                let key = cd.name.to_ascii_lowercase();
                let i = r.reg.len();
                r.reg.push(self.class_index.get(&key).copied());
                r.by_name.entry(key).or_default().push(i);
            }
        }
        self.seed_reg.borrow()
    }

    #[inline]
    pub(super) fn seed_reg_at(&self, r: &SeedReg, i: usize, cd: &Rc<crate::hir::ClassDecl>) -> Option<Option<ClassId>> {
        match r.reg.get(i) {
            Some(&g) if Rc::ptr_eq(cd, &self.seed_classes[i]) => Some(g),
            _ => None,
        }
    }
}

impl<'m> Vm<'m> {
    /// The seed's first-index name map with the prefix length it covers, when `program.classes`
    /// starts with exactly those seed entries (lowering copies the seed prefix; the seed only
    /// appends) — the compile then hashes only the unit's own classes (compile/names.rs).
    /// Only within the pre-delta `seed_len` (an eval's own classes join the seed before it compiles).
    pub(super) fn seed_first_names(&self, program: &crate::hir::Program, seed_len: usize) -> Option<(&FxHashMap<Vec<u8>, usize>, usize)> {
        let c = &self.seed_index;
        let n = c.seen_seed;
        let same = c.built && n > 0 && n <= seed_len && program.classes.get(n - 1).is_some_and(|cd| Rc::ptr_eq(cd, &self.seed_classes[n - 1]));
        same.then_some((&c.first, n))
    }
}
