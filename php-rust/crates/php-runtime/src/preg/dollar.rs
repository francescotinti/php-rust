//! PCRE's bare `$` (no `m`, no `D`) also matches before ONE trailing `\n`.
//! preg.rs expresses that as the lookahead `(?=\n?\z)`, which the `regex`
//! crate cannot build, so every such pattern — most `/^…$/` validators —
//! ran on fancy-regex (Doctrine Inflector's word lists: a 15 ms DFA build
//! per pattern). On a subject that does NOT end in `\n` the lookahead is
//! exactly `\z`, so the `\z` build (DFA when possible) serves those, and the
//! faithful lookahead build is compiled only when a subject ending in `\n`
//! shows up. Engines only ever see the whole subject (offsets are passed,
//! never slices), so "ends in `\n`" is a property of the haystack.
use std::cell::{Cell, OnceCell};

use super::{compile_mode, Engine};

pub struct DollarEngine {
    pub(super) fast: Engine,
    slow: OnceCell<Option<Engine>>,
    pattern: Box<[u8]>,
}

impl DollarEngine {
    /// The engine that is exact for `text`.
    pub(super) fn pick(&self, text: &str) -> &Engine {
        if !text.ends_with('\n') {
            return &self.fast;
        }
        self.slow
            .get_or_init(|| compile_mode(&self.pattern, false, &Cell::new(false)))
            .as_ref()
            .unwrap_or(&self.fast)
    }
}

/// Whether `e` bottoms out in the `regex`-crate engine.
fn is_dfa(e: &Engine) -> bool {
    match e {
        Engine::Regex(_) => true,
        Engine::Anchored(inner) | Engine::Remap { inner, .. } => is_dfa(inner),
        _ => false,
    }
}

pub(super) fn compile(pattern: &[u8]) -> Option<Engine> {
    let hit = Cell::new(false);
    let fast = compile_mode(pattern, true, &hit);
    if !hit.get() {
        return fast; // no bare `$`: the one build is exact
    }
    match fast {
        Some(fast) if is_dfa(&fast) => Some(Engine::Dollar(Box::new(DollarEngine {
            fast,
            slow: OnceCell::new(),
            pattern: pattern.into(),
        }))),
        // Needs the backtracking engine anyway: build the faithful form now.
        _ => compile_mode(pattern, false, &Cell::new(false)),
    }
}
