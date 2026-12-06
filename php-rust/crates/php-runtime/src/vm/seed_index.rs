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
    /// Conditional declared names → their bound seed index (the overlay above `map`), valid
    /// unless `cond_dirty`; `cond_far` = some binding fell back past the seed's end, so seed
    /// growth may move it.
    cond_map: Rc<FxHashMap<Vec<u8>, usize>>,
    pub(super) cond_dirty: bool,
    cond_far: bool,
    /// `seed_traits` as a map (later entries win, as the per-unit collect did).
    traits: crate::lower::TraitBase,
    seen_traits: usize,
    /// Keys newly registered in `class_index` since the last refresh.
    pub(super) decl_log: Vec<Vec<u8>>,
}

impl<'m> Vm<'m> {
    /// The seed's trait map a seeded lowering starts from (`seed_traits` only appends).
    pub(super) fn seed_trait_base(&mut self) -> crate::lower::TraitBase {
        let c = &mut self.seed_index;
        if c.seen_traits > self.seed_traits.len() {
            (c.traits, c.seen_traits) = (Default::default(), 0);
        }
        if c.seen_traits < self.seed_traits.len() {
            let m = Rc::make_mut(&mut c.traits);
            for (k, t) in &self.seed_traits[c.seen_traits..] {
                m.insert(k.clone(), Rc::clone(t));
            }
            c.seen_traits = self.seed_traits.len();
        }
        c.traits.clone()
    }

    /// The class index a seeded lowering of the next unit starts from (same content as the
    /// per-unit build of `lower_parsed_impl` under `SeedNames::Declared`).
    pub(super) fn seed_class_index(&mut self) -> ClassIndex {
        let c = &mut self.seed_index;
        let (seed, cond, decl) = (&self.seed_classes, &self.seed_conditional, &self.class_index);
        if !c.built || c.seen_seed > seed.len() {
            *c = SeedIndexCache { built: true, seen_cond: cond.len(), cond_dirty: true, ..Default::default() };
        }
        let map = Rc::make_mut(&mut c.map);
        if c.seen_cond != cond.len() {
            // The conditional set only grows: a newly conditional name leaves the plain map.
            map.retain(|k, _| !cond.contains(k));
            c.seen_cond = cond.len();
            c.cond_dirty = true;
        }
        if seed.len() > c.seen_seed && c.cond_far {
            c.cond_dirty = true;
        }
        for (i, cd) in seed.iter().enumerate().skip(c.seen_seed) {
            let key = cd.name.to_ascii_lowercase();
            if c.first.contains_key(&key) {
                continue;
            }
            c.cond_dirty |= cond.contains(&key);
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
        if c.cond_dirty {
            let (mut m, mut far) = (FxHashMap::with_capacity_and_hasher(cond.len(), Default::default()), false);
            for key in cond {
                let (Some(&i), Some(&rid)) = (c.first.get(key), decl.get(key)) else { continue };
                far |= rid >= seed.len();
                let idx = if rid < seed.len() && seed[rid].name.eq_ignore_ascii_case(key) { rid } else { i };
                m.insert(key.clone(), idx);
            }
            (c.cond_map, c.cond_far, c.cond_dirty) = (Rc::new(m), far, false);
        }
        let mut ix = ClassIndex::layered(c.map.clone(), c.cond_map.clone());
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
    /// `reg[i]` or `i` (the elided-remap value of a registered entry); `unreg` = the positions
    /// still unregistered (their identity is checked per use).
    remap: Vec<ClassId>,
    unreg: std::collections::BTreeSet<usize>,
    by_name: FxHashMap<Vec<u8>, Vec<usize>>,
}

impl SeedReg {
    /// `class_index_put` hook: `key` now maps to `cid`.
    pub(super) fn put(&mut self, key: &[u8], cid: ClassId) {
        if let Some(v) = self.by_name.get(key) {
            for &i in v {
                self.reg[i] = Some(cid);
                self.remap[i] = cid;
                self.unreg.remove(&i);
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
                let g = self.class_index.get(&key).copied();
                r.reg.push(g);
                r.remap.push(g.unwrap_or(i));
                if g.is_none() {
                    r.unreg.insert(i);
                }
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

impl<'m> Vm<'m> {
    /// `unit_remap_elided`'s arm for an elided, unregistered seed entry `i` (named `name`).
    pub(super) fn elide_identity(&self, i: usize, name: &[u8]) -> ClassId {
        // Unregistered seed entry: a still-undeclared conditional of an
        // earlier unit — identity against the aligned runtime prefix
        // (S2, load-bearing: accumulate_seed keeps ids aligned; see
        // unit_class_remap's identity arm for the semantics).
        if i < self.classes.len() && self.classes[i].name[..] == *name {
            // WP-64 S-1 (Stogov): positive counter — S2 coverage is
            // provable only where this arm actually ran (KS-S6: a
            // gate citing S2 with hit==0 proves nothing by vacuity).
            uc_stat(|s| s.elide_align_hit += 1);
            uc_log("alignhit", &name);
            i
        } else {
            // Alignment broken: FATAL in every build (WP-64 H2'',
            // K-M5 matured — three full gates with miss==0). The
            // legacy path MATERIALIZES and appends the class when the
            // name-check fails; an elided module cannot, so falling
            // back to identity would bind the op to a slot of a
            // DIFFERENT name — a silently wrong execution, which
            // correct-or-absent forbids (worse than a crash).
            // KH64-3: any occurrence is a blocking bug.
            uc_stat(|s| s.elide_align_miss += 1);
            log::error!(
                target: "phpr::include",
                "stub-elision: seed/runtime prefix misaligned at id {i} ({})",
                String::from_utf8_lossy(&name)
            );
            // B-65.2 exception: flush the buffered probe log BEFORE
            // dying (crash robustness beats window hygiene here).
            uc_log_flush();
            // WP-65 H-65.1: the class name rides in the panic itself —
            // the log::error above is visible only with a logger.
            panic!(
                "stub-elision: seed/runtime prefix misaligned at id {i} ({}) — runtime len={} holds ({})",
                String::from_utf8_lossy(&name),
                self.classes.len(),
                self.classes
                    .get(i)
                    .map(|c| String::from_utf8_lossy(&c.name).into_owned())
                    .unwrap_or_else(|| "<oltre la tabella>".into()),
            );
        }
    }

    /// Fill `prog_remap` for `program.classes[..seed_len]` when that prefix is the seed itself
    /// (what the per-entry loop computes: the registered id, else the checked identity);
    /// returns how many entries it covered (0 = the caller walks everything).
    pub(super) fn seed_prefix_remap(&self, sr: &SeedReg, program: &crate::hir::Program, seed_len: usize, out: &mut Vec<ClassId>) -> usize {
        let n = seed_len;
        let same = n > 0 && n <= sr.reg.len() && program.classes.len() >= n && Rc::ptr_eq(&program.classes[n - 1], &self.seed_classes[n - 1]);
        if !same {
            return 0;
        }
        out.extend_from_slice(&sr.remap[..n]);
        for &i in sr.unreg.range(..n) {
            out[i] = self.elide_identity(i, &self.seed_classes[i].name);
        }
        n
    }
}
