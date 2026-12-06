//! Parse once, lower possibly several times (moved out of `lower/mod.rs`, line cap).

use super::{lower_parsed_impl, DeferPolicy, LowerError, LoweredTrait};
use rustc_hash::FxHashMap;
use std::rc::Rc;
use crate::hir::Program;
use bumpalo::Bump;
use mago_database::file::File;
use mago_syntax::parser::parse_file;
use std::borrow::Cow;

/// A unit parsed once (`parse_unit`) and lowered possibly several times —
/// the deferred-declaration bind re-lowers the same snippet after each
/// autoload of a missing supertype; parsing is pure, so only the lowering
/// (against the then-current class image) has to repeat.
pub struct ParsedUnit<'a> {
    pub(super) file: &'a File,
    pub(super) program: &'a mago_syntax::ast::Program<'a>,
}

pub fn parse_unit<'a>(arena: &'a Bump, file: &'a File) -> ParsedUnit<'a> {
    ParsedUnit { file, program: parse_file(arena, file) }
}

pub fn unit_file(name: &[u8], source: &[u8]) -> File {
    unit_file_owned(name, source.to_vec())
}

pub fn unit_file_owned(name: &[u8], source: Vec<u8>) -> File {
    File::ephemeral(Cow::Owned(name.to_vec()), Cow::Owned(source))
}

/// [`lower_source_seeded`] over an already parsed unit.
#[allow(clippy::too_many_arguments)]
pub fn lower_parsed_seeded(
    name: &[u8],
    unit: &ParsedUnit<'_>,
    seed_classes: &[std::rc::Rc<crate::hir::ClassDecl>],
    seed_static: usize,
    seed_traits: &[(Vec<u8>, std::rc::Rc<LoweredTrait>)],
    seed_globals: &[Box<[u8]>],
    seed_aliases: &[(Vec<u8>, Vec<u8>)],
    index: ClassIndex,
    traits: TraitBase,
    seed_conditional: &rustc_hash::FxHashSet<Vec<u8>>,
    defer: DeferPolicy,
) -> Result<Program, LowerError> {
    lower_parsed_impl(
        name,
        unit.file,
        unit.program,
        Some((seed_classes, seed_static, seed_traits, seed_globals, seed_aliases, SeedNames::Index(index, traits), seed_conditional)),
        defer,
        #[cfg(feature = "mem-census")]
        (true, std::time::Instant::now()),
    )
}

/// How a seeded lowering learns which seed class names are eagerly bindable:
/// computed from the runtime `declared` lookup (one pass over every seed
/// class), or handed over prebuilt by the VM's incremental index (`vm/seed_index.rs`).
pub enum SeedNames<'a> {
    Declared(&'a dyn Fn(&[u8]) -> Option<usize>),
    Index(ClassIndex, TraitBase),
}

pub type TraitBase = Rc<FxHashMap<Vec<u8>, Rc<LoweredTrait>>>;

/// The lowerer's trait table: the seed's traits (shared, read-only) under this unit's own.
#[derive(Default)]
pub struct TraitTable {
    base: TraitBase,
    own: FxHashMap<Vec<u8>, Rc<LoweredTrait>>,
}

impl TraitTable {
    pub fn new(base: TraitBase) -> Self {
        TraitTable { base, own: FxHashMap::default() }
    }
    pub fn get(&self, k: &[u8]) -> Option<&Rc<LoweredTrait>> {
        self.own.get(k).or_else(|| self.base.get(k))
    }
    pub fn contains_key(&self, k: &[u8]) -> bool {
        self.get(k).is_some()
    }
    pub fn insert(&mut self, k: Vec<u8>, v: Rc<LoweredTrait>) {
        self.own.insert(k, v);
    }
    /// Only ever called for a key this unit just inserted (a conditional trait detaching).
    pub fn remove(&mut self, k: &[u8]) -> Option<Rc<LoweredTrait>> {
        debug_assert!(!self.base.contains_key(k));
        self.own.remove(k)
    }
    /// The traits this unit declared (not the seeded ones).
    pub fn into_own(self) -> impl Iterator<Item = (Vec<u8>, Rc<LoweredTrait>)> {
        let base = self.base;
        self.own.into_iter().filter(move |(k, _)| !base.contains_key(k))
    }
}

/// The lowerer's case-folded class-name index: a shared, read-only base under
/// this unit's own overlay (`None` = removed in this unit).
#[derive(Clone, Default)]
pub struct ClassIndex {
    base: Rc<FxHashMap<Vec<u8>, usize>>,
    mid: Option<Rc<FxHashMap<Vec<u8>, usize>>>, // shared too, over `base` (disjoint keys)
    own: FxHashMap<Vec<u8>, Option<usize>>,
}

impl ClassIndex {
    pub fn new(base: Rc<FxHashMap<Vec<u8>, usize>>) -> Self {
        ClassIndex { base, mid: None, own: FxHashMap::default() }
    }
    pub fn layered(base: Rc<FxHashMap<Vec<u8>, usize>>, mid: Rc<FxHashMap<Vec<u8>, usize>>) -> Self {
        ClassIndex { base, mid: (!mid.is_empty()).then_some(mid), own: FxHashMap::default() }
    }
    pub fn from_map(m: FxHashMap<Vec<u8>, usize>) -> Self {
        Self::new(Rc::new(m))
    }
    pub fn get(&self, k: &[u8]) -> Option<&usize> {
        match self.own.get(k) {
            Some(v) => v.as_ref(),
            None => self.mid.as_ref().and_then(|m| m.get(k)).or_else(|| self.base.get(k)),
        }
    }
    pub fn contains_key(&self, k: &[u8]) -> bool {
        self.get(k).is_some()
    }
    pub fn insert(&mut self, k: Vec<u8>, v: usize) {
        self.own.insert(k, Some(v));
    }
    pub fn remove(&mut self, k: &[u8]) {
        if self.contains_key(k) {
            self.own.insert(k.to_vec(), None);
        }
    }
    /// Flattened (the prelude's cached image).
    pub fn into_map(self) -> FxHashMap<Vec<u8>, usize> {
        let mut m = Rc::unwrap_or_clone(self.base);
        m.extend(self.mid.iter().flat_map(|x| x.iter()).map(|(k, v)| (k.clone(), *v)));
        for (k, v) in self.own {
            match v {
                Some(v) => m.insert(k, v),
                None => m.remove(&k),
            };
        }
        m
    }
}
