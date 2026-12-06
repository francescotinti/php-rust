//! Parse once, lower possibly several times (moved out of `lower/mod.rs`, line cap).

use super::{lower_parsed_impl, DeferPolicy, LowerError, LoweredTrait};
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
    File::ephemeral(Cow::Owned(name.to_vec()), Cow::Owned(source.to_vec()))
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
    declared: &dyn Fn(&[u8]) -> Option<usize>,
    seed_conditional: &rustc_hash::FxHashSet<Vec<u8>>,
    defer: DeferPolicy,
) -> Result<Program, LowerError> {
    lower_parsed_impl(
        name,
        unit.file,
        unit.program,
        Some((seed_classes, seed_static, seed_traits, seed_globals, seed_aliases, declared, seed_conditional)),
        defer,
        #[cfg(feature = "mem-census")]
        (true, std::time::Instant::now()),
    )
}
