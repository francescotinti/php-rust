//! Running digests of the two ordered seed lists `Vm::unit_fp` covers
//! (`seed_traits` keys, `seed_globals`). `unit_fp` runs at every include and
//! used to re-hash both lists from scratch — O(traits + globals) SipHash
//! writes per included file (~0.5% of a Laravel `artisan list`). Both lists
//! only ever grow by appending (apply_seed_delta, DeclareTrait,
//! global_slot_by_name), so each digest is a hasher state over the prefix
//! seen so far, extended with the new tail on demand. A shorter list than
//! the cached prefix (never happens today) falls back to a full rehash.
use std::collections::hash_map::DefaultHasher;
use std::hash::{Hash, Hasher};

#[derive(Default)]
pub(super) struct SeedFp {
    traits: (usize, DefaultHasher),
    globals: (usize, DefaultHasher),
}

impl SeedFp {
    /// `(traits digest, globals digest)` for the current lists.
    pub(super) fn digests<V>(&mut self, traits: &[(Vec<u8>, V)], globals: &[Box<[u8]>]) -> (u64, u64) {
        if traits.len() < self.traits.0 {
            self.traits = Default::default();
        }
        for (k, _) in &traits[self.traits.0..] {
            k.hash(&mut self.traits.1);
        }
        self.traits.0 = traits.len();
        if globals.len() < self.globals.0 {
            self.globals = Default::default();
        }
        for g in &globals[self.globals.0..] {
            g.hash(&mut self.globals.1);
        }
        self.globals.0 = globals.len();
        (self.traits.1.finish(), self.globals.1.finish())
    }
}

/// The digests by their definition (debug cross-check in `unit_fp`).
pub(super) fn digests_full<V>(traits: &[(Vec<u8>, V)], globals: &[Box<[u8]>]) -> (u64, u64) {
    let mut t = DefaultHasher::new();
    for (k, _) in traits {
        k.hash(&mut t);
    }
    let mut g = DefaultHasher::new();
    for x in globals {
        x.hash(&mut g);
    }
    (t.finish(), g.finish())
}
