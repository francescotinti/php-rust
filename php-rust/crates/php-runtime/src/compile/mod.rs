//! HIR → bytecode compiler (VM-migration Fase 3, vertical proof slice).
//!
//! Where the original tree-walker `match`ed on an [`crate::hir::ExprKind`] to
//! *execute* it, this module `match`es to *emit* [`crate::bytecode::Op`]s, sharing
//! the same source of truth (the HIR) and the same value semantics
//! (`php_types::ops` / `convert`, invoked by the VM, not re-implemented here).
//!
//! # Status: Tier-1 proof slice
//!
//! This first cut compiles exactly the subset needed to prove the
//! compile→VM spine end-to-end: echo/print, scalar literals, local
//! read/write (incl. compound and inc/dec on a bare slot), the binary/unary
//! and Int/String/Bool casts, structured control flow (`if`/`while`/`do-while`/
//! `for`/ternary/short-circuit `&&` `||`, `break N` / `continue N`), and
//! `return`. Anything else returns [`CompileError::Unsupported`] with the HIR
//! variant name — the same "name the gap" discipline `lower` uses — so widening
//! coverage is a matter of turning `Unsupported` arms into emit arms.
//!
//! Calls, arrays, references, OOP and generators are deliberately out of slice;
//! `Module::functions` / `closures` are left empty until the call opcode lands.

use rustc_hash::{FxHashMap as HashMap, FxHashSet as HashSet}; // S-192: FxHash for engine maps (RULEBOOK, internal hashing)
use std::rc::Rc;

use php_types::{ObjectInfo, PhpStr, PropVis};

use crate::builtin::{Builtin, Registry};
use crate::bytecode::{
    Addr, BuiltinIface, ClassTarget, CompiledAttribute, CompiledClass, CompiledConst, CompiledEnumCase, CompiledMethod, CompiledStaticProp, Const,
    ConstIdx, DimBase, ExcRegion, FieldBase, FieldStep, Func, Instantiable, MethodIc, Module, Op, PropHooks, PropIc, PropInfo, StaticInit,
};
use crate::hir::{
    BinOp, Case, CatchClause, ClassDecl, ClassId, ClassRef, Expr, ExprKind, FnDecl, HintKind, Line,
    MatchArm, Param, Place, PlaceBase, PlaceStep, Program, StaticAssignOp, Stmt, StmtKind, TypeHint,
    Visibility,
};

mod arg_hazard; mod named_builtin; mod call_line;
pub(crate) mod reg_slice;
mod class;
mod func;
pub(crate) mod reg_lower;
mod expr;
mod assign;
use class::*;
#[cfg(feature = "mem-census")]
pub(crate) use class::census_stub_entries;
use func::*;

/// S-195: in-band sentinel (like `vm::calls::POS_AFTER_NAMED`) appended, with an index, to the SECOND occurrence of a
/// named argument in a run-time argument array, so that both occurrences reach the binder ("overwrites").
pub(crate) const DUP_NAME: &[u8] = b"\0\0phpr:dup\0";

/// A construct the proof-slice compiler does not yet lower. Carries the HIR
/// variant name so the coverage gap is legible (mirrors `lower::LowerError`).
#[derive(Debug, Clone, PartialEq)]
pub enum CompileError {
    Unsupported(String),
}

impl std::fmt::Display for CompileError {
    fn fmt(&self, f: &mut std::fmt::Formatter<'_>) -> std::fmt::Result {
        match self {
            CompileError::Unsupported(what) => write!(f, "VM compile: unsupported {what} (not yet ported)"),
        }
    }
}

type R<T> = Result<T, CompileError>;

/// The program-wide context every body compiles against: the function table (for
/// call resolution), the builtin registry (for classifying call names), the class
/// table (for compile-time method/constructor resolution and walking parents),
/// and a case-insensitive name→[`ClassId`] index (for resolving
/// [`ClassRef::Named`]). Bundled so a body's compiler can borrow it whole.
struct ProgramCtx<'a> {
    funcs: &'a [std::rc::Rc<FnDecl>],
    /// Indices into `funcs` that are conditional declarations: they do NOT resolve
    /// a call by name at compile time (dispatched dynamically, callable only once
    /// their `DeclareFn` runs).
    conditional_fns: &'a rustc_hash::FxHashSet<usize>,
    registry: &'a Registry,
    classes: &'a [std::rc::Rc<ClassDecl>],
    class_index: &'a rustc_hash::FxHashMap<Vec<u8>, ClassId>,
    /// Whether the register-lowering pass runs on every `compile_body` of this
    /// compile (S-100: il MODO è un input ESPLICITO del funnel, stampato una
    /// volta dall'entry di produzione via `reg_lower::enabled()`; i test di
    /// emissione lo passano a mano nei due valori — niente premesse ambientali
    /// nella batteria, KS-HO-101-3).
    reg_lower: bool,
}

/// Compile a lowered [`Program`] into an executable [`Module`].
///
/// Functions, classes and methods are compiled in the same index spaces as the
/// source [`Program`], so a call/`new`/method resolved to index `i` in the HIR
/// maps to index `i` here. Closures are still out of slice.
pub fn compile_program(program: &Program, registry: &Registry) -> R<Module> {
    compile_program_stubbed(program, registry, &[])
}

/// Like [`compile_program_stubbed`], but additionally reuses already-compiled
/// prelude functions: `prelude[i]` is the canonical (main-module, already
/// globally-relocated) compiled body for `program.functions[i]`. Every seeded
/// lowering places the prelude functions at the same leading indices, so a
/// name-checked index match is a safe identity — mismatches compile fresh.
/// Reuse skips ~1000 `compile_fndecl` calls AND ~1.5MB of retained bytecode
/// per included file (WP-20); shared bodies also share their `static $x`
/// cells with the main module's copies, which is Zend's semantics (one
/// function, one static set).
pub fn compile_program_seeded(
    program: &Program,
    registry: &Registry,
    stub_mask: &[bool],
    prelude: &[std::rc::Rc<Func>],
) -> R<Module> {
    compile_program_impl(program, registry, stub_mask, prelude, None)
}

/// WP-63 stub-elision (contract v2): the read-only view of the VM's symbol
/// table a seeded unit compiles against. `seed_len` is the seed-class count
/// captured BEFORE this unit's own delta was accumulated (an eval's own
/// classes are part of the seed by the time it compiles — they must NOT be
/// elided). Borrowed shared from the VM for the duration of the compile only
/// (H3': no mutation, no interior mutability, closed before leak/drive).
pub struct SeedLink {
    pub seed_len: usize,
}

/// Like [`compile_program_seeded`], but under the WP-63 stub-elision contract
/// (v2): program classes the running VM already links by name — and the whole
/// seed prefix, including still-undeclared conditionals of earlier units —
/// are NOT materialized in the Module at all (no interned stub push, no full
/// recompile of seed conditionals), and the per-unit `class_index` is not
/// retained (the compile-time map stays transient). Ops still bake unit-local
/// (program-space) ids exactly as the legacy path does; the link-time
/// relocation (`Vm::unit_remap_elided`) rewrites them into the global space
/// with the very same decisions `unit_class_remap` takes today, so the
/// retained bytecode is byte-identical to the legacy path's — the elision
/// removes dead weight, it never changes an emission.
pub fn compile_program_elided(
    program: &Program,
    registry: &Registry,
    stub_mask: &[bool],
    prelude: &[std::rc::Rc<Func>],
    link: &SeedLink,
) -> R<Module> {
    compile_program_impl(program, registry, stub_mask, prelude, Some(link))
}

/// Like [`compile_program`], but a class whose index is marked in `stub_mask`
/// compiles to an inert stub. An `include`/`eval` unit is lowered against the
/// whole accumulated seed image (`program.classes = [seed…, new…]`), yet
/// `drive_unit` dedups every already-linked class by name — so fully compiling
/// the seed portion again is pure waste: O(seed) bytecode per included file,
/// *quadratic* memory/time across a Composer autoload storm (PHPUnit's
/// `preload()` requires ~1200 files → gigabytes of duplicated, leaked class
/// bytecode). The VM passes a mask of the classes its `class_index` already
/// links; new / conditional classes always compile in full.
pub fn compile_program_stubbed(
    program: &Program,
    registry: &Registry,
    stub_mask: &[bool],
) -> R<Module> {
    compile_program_impl(program, registry, stub_mask, &[], None)
}

/// WP-62 M2.1 (Hejlsberg A1): per-compile net split into what scales with
/// the accumulated SEED PREFIX (name index + module tables, stub compiles,
/// prelude sharing) vs the unit's PROPER code (its own bodies/classes).
/// Parked by [`compile_program_impl`], consumed by the VM's census note.
#[cfg(feature = "mem-census")]
#[derive(Default, Clone, Copy)]
pub struct CompileSplit {
    /// class_index build + fn_ci + conditional-set clones + Module assembly.
    pub tables: u64,
    /// stub_class_shared over the masked seed classes.
    pub stub: u64,
    /// prelude-shared function entries (Rc clones — expected ≈0).
    pub fnshare: u64,
    /// the unit's own compiled bodies (functions/closures/main/classes/attrs).
    pub proper: u64,
}

#[cfg(feature = "mem-census")]
thread_local! {
    static COMPILE_SPLIT: std::cell::Cell<CompileSplit> =
        const { std::cell::Cell::new(CompileSplit { tables: 0, stub: 0, fnshare: 0, proper: 0 }) };
}

#[cfg(feature = "mem-census")]
thread_local! {
    /// WP-64 E1-64: cumulative wall-ns + entries of the eager-map build
    /// (`map_ns`, the first O(seed) pass per include — H5'').
    static MAP_NS: std::cell::Cell<(u64, u64)> = const { std::cell::Cell::new((0, 0)) };
}

/// WP-64 E1-64: read the cumulative eager-map (ns, entries) pair.
#[cfg(feature = "mem-census")]
pub fn census_map_ns_take() -> (u64, u64) {
    MAP_NS.with(|c| c.get())
}

/// Take (and reset) the split parked by the last seeded compile.
#[cfg(feature = "mem-census")]
pub fn census_take_split() -> CompileSplit {
    COMPILE_SPLIT.with(|c| c.replace(CompileSplit::default()))
}

/// Net allocator delta since `m0` (census-only sub-window; the segments
/// partition the compile sequentially, so Σ segments ≈ the unit net window).
#[cfg(feature = "mem-census")]
fn seg_net(m0: (u64, u64)) -> u64 {
    let (a1, f1) = php_types::memcensus::alloc_counters();
    a1.saturating_sub(m0.0).saturating_sub(f1.saturating_sub(m0.1))
}

fn compile_program_impl(
    program: &Program,
    registry: &Registry,
    stub_mask: &[bool],
    prelude: &[std::rc::Rc<Func>],
    link: Option<&SeedLink>,
) -> R<Module> {
    compile_program_impl_mode(program, registry, stub_mask, prelude, link, reg_lower::enabled())
}

/// Come [`compile_program_impl`] ma col modo register-lowering ESPLICITO:
/// l'entry per i test di emissione (i due modi senza toccare l'ambiente del
/// processo). La produzione passa sempre da `reg_lower::enabled()`.
/// SOLO test per costruzione (unico riferimento: reg_lower tests) — il
/// cfg(test) è il fix del dead-code svelato dal primo run vivo della corsia
/// census in CI (S-139).
#[cfg(test)]
pub(crate) fn compile_program_with_mode(
    program: &Program,
    registry: &Registry,
    reg_lower: bool,
) -> R<Module> {
    compile_program_impl_mode(program, registry, &[], &[], None, reg_lower)
}

fn compile_program_impl_mode(
    program: &Program,
    registry: &Registry,
    stub_mask: &[bool],
    prelude: &[std::rc::Rc<Func>],
    link: Option<&SeedLink>,
    reg_lower: bool,
) -> R<Module> {
    #[cfg(feature = "mem-census")]
    let mut split = CompileSplit::default();
    #[cfg(feature = "mem-census")]
    let mut m0 = php_types::memcensus::alloc_counters();
    // Case-insensitive name→id index for resolving `ClassRef::Named`; the first
    // declaration of a name wins (PHP forbids redeclaration).
    #[cfg(feature = "mem-census")]
    let map_t0 = std::time::Instant::now();
    let mut class_index: rustc_hash::FxHashMap<Vec<u8>, ClassId> = rustc_hash::FxHashMap::default();
    for (i, cd) in program.classes.iter().enumerate() {
        // A conditional declaration is not resolvable by name until its
        // `Op::DeclareClass` runs, so it stays out of the eager index (its
        // `new X` / static reference resolves dynamically at run time).
        if program.conditional_classes.contains(&i) {
            continue;
        }
        class_index.entry(cd.name.to_ascii_lowercase()).or_insert(i);
    }
    #[cfg(feature = "mem-census")]
    {
        // WP-64 E1-64 (B2/H5''): the transient eager map is the FIRST of the
        // two O(seed) per-include passes — timed apart from the compile
        // window so tranche 2's CPU quota reads per-channel, not inferred.
        MAP_NS.with(|c| {
            let (ns, n) = c.get();
            c.set((
                ns + map_t0.elapsed().as_nanos() as u64,
                n + program.classes.len() as u64,
            ));
        });
        split.tables += seg_net(m0);
        m0 = php_types::memcensus::alloc_counters();
    }
    let ctx = ProgramCtx {
        funcs: &program.functions,
        conditional_fns: &program.conditional_fns,
        registry,
        classes: &program.classes,
        class_index: &class_index,
        reg_lower,
    };

    // S-79.0.3 (A-TH2): on the MAIN path (no shared prelude, no elision link)
    // the leading fn/class indices are the prelude bodies compiled FRESH —
    // that cost is the a1 sub-channel. Seeded paths share them (fnshare ≈ 0
    // alloc) or elide them, so only this path opens the window.
    // S-80.0.3 (A-MS11): RAII — close() books at the prefix boundary, Drop
    // is the backstop on the `?` early-returns below (compile_body), which
    // under the manual pair silently lost the window and inflated a2.
    #[cfg(feature = "census-instrumentation")]
    let mut a1w: Option<crate::alloc_census::A1Window> = (prelude.is_empty()
        && link.is_none())
    .then(crate::alloc_census::A1Window::open);
    let mut functions: Vec<std::rc::Rc<Func>> = Vec::with_capacity(program.functions.len());
    for (idx, fd) in program.functions.iter().enumerate() {
        #[cfg(feature = "census-instrumentation")]
        if idx == crate::alloc_census::prelude_fn_count() {
            if let Some(mut w) = a1w.take() {
                w.close();
            }
        }
        // Prelude reuse (WP-20): a seeded unit's leading function indices are
        // the always-injected prelude, already compiled (and relocated into
        // the global id space) in the main module — share that body instead
        // of recompiling it. Name-checked so a layout surprise falls back to
        // a fresh compile rather than mis-binding.
        if let Some(pf) = prelude.get(idx) {
            if pf.name == fd.name && !program.conditional_fns.contains(&idx) {
                functions.push(std::rc::Rc::clone(pf));
                #[cfg(feature = "mem-census")]
                {
                    split.fnshare += seg_net(m0);
                    m0 = php_types::memcensus::alloc_counters();
                }
                continue;
            }
        }
        // Function bodies compile *tolerantly*: the always-injected PHP prelude
        // (exception classes, date API) uses not-yet-ported constructs, so a
        // failure becomes a stub that fatals only if the function is called —
        // rather than making every script uncompilable. `main`, below, is not
        // tolerant: if the script body itself is unsupported, the VM can't run it.
        match compile_fndecl(fd, &ctx, false) {
            Ok(f) => functions.push(std::rc::Rc::new(f)),
            Err(e) => functions.push(std::rc::Rc::new(stub_func(fd, &e))),
        }
        #[cfg(feature = "mem-census")]
        {
            split.proper += seg_net(m0);
            m0 = php_types::memcensus::alloc_counters();
        }
    }
    // a1 tail: a program whose functions are ALL prelude (bare `<?php`)
    // never crosses the prefix boundary inside the loop.
    #[cfg(feature = "census-instrumentation")]
    if let Some(mut w) = a1w.take() {
        w.close();
    }
    // Closure bodies compile tolerantly (like functions): an unsupported body
    // becomes a stub that fatals only if the closure is actually invoked. Same
    // index space as `program.closures`, so `MakeClosure { fn_idx }` lines up.
    let closures = program
        .closures
        .iter()
        .map(|fd| compile_fndecl(fd, &ctx, true).unwrap_or_else(|e| stub_func(fd, &e)))
        .collect();
    let mut main = compile_body(b"", &program.file, &program.body, program.slots.len() as u32, &[], &program.slots, false, false, None, 0, &ctx, None, false, true, 0)?;
    if link.is_some() {
        // WP-65 slot_names v2 (design65 §4.2): the elided unit's `{main}`
        // cedes its WHOLE name table to the VM's canonical seed_globals —
        // `program.slots = [seed…, new…]` is entirely in the seed table by
        // the time this module links (`apply_seed_delta` runs before the
        // compile on the include, eval and deferred paths alike), and the
        // seed is append-only + fp-guarded across cache epochs. Emission is
        // untouched: ops keep baking the same slot indices.
        main.seed_slots = main.slot_names.len() as u32;
        main.slot_names = Box::default();
        // tail∩seed=∅ invariant: `unit_slot_pos` prefers the prefix, so a
        // tail name shadowed by the seed would give one PHP variable TWO
        // cells. The WP-66 M-66.2 tripwire here iterated the just-emptied
        // tail and could never fire (Hoare c); the LIVE check now sits in
        // `vm::unit_slot_pos` on the real lookup (WP-67 H-67.3), with a
        // negative cargo test proving it can trip (M-67.6).
    }
    #[cfg(feature = "mem-census")]
    {
        split.proper += seg_net(m0);
        m0 = php_types::memcensus::alloc_counters();
    }
    // Classes are compiled tolerantly too (see `compile_class`); a seed class
    // the VM already links compiles to an inert stub (see the doc above).
    let mut classes: Vec<std::rc::Rc<CompiledClass>> = Vec::new();
    let mut elided_classes: u32 = 0;
    // Contract v2 (WP-63): rebased conditional set — indices into the
    // RETAINED `classes` vec, matching what `run_linked` walks.
    let mut cond_retained: rustc_hash::FxHashSet<usize> = Default::default();
    if link.is_none() {
        classes.reserve(program.classes.len());
    }
    // a1 prefix for classes — same contract as the functions loop above
    // (RAII per A-MS11, S-80.0.3).
    #[cfg(feature = "census-instrumentation")]
    let mut a1cw: Option<crate::alloc_census::A1Window> = (prelude.is_empty()
        && link.is_none())
    .then(crate::alloc_census::A1Window::open);
    for (cid, cd) in program.classes.iter().enumerate() {
        #[cfg(feature = "census-instrumentation")]
        if cid == crate::alloc_census::prelude_class_count() {
            if let Some(mut w) = a1cw.take() {
                w.close();
            }
        }
        if let Some(link) = link {
            // Stub-elision (contract v2): the masked classes (already linked
            // by the VM) and the WHOLE seed prefix — including the
            // still-undeclared conditionals of earlier units, which the
            // legacy path recompiles in full only for the link to discard
            // them — are not materialized at all. Ops referencing them keep
            // baking program-space ids; `unit_remap_elided` resolves those
            // at link time exactly like the legacy remap.
            let elide = stub_mask.get(cid).copied().unwrap_or(false) || cid < link.seed_len;
            if elide {
                elided_classes += 1;
                continue;
            }
            if program.conditional_classes.contains(&cid) {
                cond_retained.insert(classes.len());
            }
        }
        if stub_mask.get(cid).copied().unwrap_or(false) {
            classes.push(stub_class_shared(cd));
            #[cfg(feature = "mem-census")]
            {
                split.stub += seg_net(m0);
                m0 = php_types::memcensus::alloc_counters();
            }
        } else {
            classes.push(std::rc::Rc::new(compile_class(cid, cd, &ctx)));
            #[cfg(feature = "mem-census")]
            {
                split.proper += seg_net(m0);
                m0 = php_types::memcensus::alloc_counters();
            }
        }
    }
    #[cfg(feature = "census-instrumentation")]
    if let Some(mut w) = a1cw.take() {
        w.close();
    }
    let classes = classes;

    // Top-level `const` attributes, compiled name→thunks (free-function context,
    // so `cur_class = None`).
    let const_attributes = program
        .const_attributes
        .iter().rev() // a failed redeclaration changes nothing: the FIRST declaration's attributes stay
        .map(|(name, attrs)| (name.clone(), compile_attrs(attrs, &ctx, None)))
        .collect();
    #[cfg(feature = "mem-census")]
    {
        split.proper += seg_net(m0);
        m0 = php_types::memcensus::alloc_counters();
    }

    // WP-29 B2: case-insensitive function index (see `Module::fn_ci`).
    let mut fn_ci: Vec<(u64, u32)> = functions
        .iter()
        .enumerate().filter(|(_, f)| !crate::disabled_fns::gone(&f.file, &f.name)) // (lot 99)
        .map(|(i, f)| (crate::bytecode::ci_hash(&f.name), i as u32))
        .collect();
    fn_ci.sort_unstable();
    let fn_ci = fn_ci.into_boxed_slice();

    let mut m = Module {
        main,
        functions,
        fn_ci,
        conditional_fns: program.conditional_fns.clone(),
        // Contract v2: conditional indices live in RETAINED space (the only
        // space `run_linked` sees); the per-unit name index is not retained
        // at all — the VM resolves against its own table (the compile-time
        // map above stays transient and dies with this frame).
        conditional_classes: if link.is_some() {
            cond_retained
        } else {
            program.conditional_classes.clone()
        },
        conditional_traits: program.conditional_traits.clone(),
        deferred: program.deferred.clone(),
        closures,
        classes,
        file: program.file.clone(),
        class_index: if link.is_some() { Default::default() } else { class_index },
        static_count: program.static_count,
        strict: program.strict,
        const_attributes,
        elided: link.is_some().then_some(elided_classes),
    };
    // Fase 1.1 (WP-48): compiled modules are leaked for the life of the
    // process — release the push-growth capacity slack before linking.
    m.shrink();
    #[cfg(feature = "mem-census")]
    {
        split.tables += seg_net(m0);
        COMPILE_SPLIT.with(|c| c.set(split));
    }
    // Diagnostic bytecode dump (Leva B, gated on PHPR_DUMP_OPS — see
    // `reg_lower::dump_module_ops`). No-op when the env var is unset.
    reg_lower::dump_module_ops(&m);
    Ok(m)
}















/// Constant-fold a property-default expression to a [`Const`]. OOP-1 only handles
/// scalar literals; anything else (array, constant ref, arithmetic) yields `None`
/// and makes its class an uninstantiable stub.
fn const_eval(e: &Expr) -> Option<Const> {
    match &e.kind {
        ExprKind::Null => Some(Const::Null),
        ExprKind::Bool(b) => Some(Const::Bool(*b)),
        ExprKind::Int(i) => Some(Const::Int(*i)),
        ExprKind::Float(f) => Some(Const::Float(*f)),
        ExprKind::Str(s) => Some(Const::Str(php_types::PhpStr::new(s.clone()))),
        _ => None,
    }
}

/// If a parameter default is exactly a constant reference (a global `const` or a
/// `Class::CONST`), the constant's name as `ReflectionParameter::
/// getDefaultValueConstantName()` reports it — a class ref keeps its source text
/// (`self::bar`, `Foo2::bar`), not the resolved class. `None` for any other
/// default (a literal, an expression that merely contains a constant, …).
fn default_const_name(e: &Expr) -> Option<Box<[u8]>> {
    match &e.kind {
        ExprKind::Const { name, .. } => Some(name.clone()),
        ExprKind::ClassConst { class, name } if !name.eq_ignore_ascii_case(b"class") => { // (`X::class` is a string, not a constant)
            let cls: &[u8] = match class {
                ClassRef::Named(n) => n,
                ClassRef::SelfClass => b"self",
                ClassRef::Parent => b"parent",
                ClassRef::Static => b"static",
                ClassRef::Dynamic(_) => return None,
            };
            let mut s = cls.to_vec();
            s.extend_from_slice(b"::");
            s.extend_from_slice(name);
            Some(s.into_boxed_slice())
        }
        _ => None,
    }
}


/// Like [`const_eval`] but able to resolve a class-constant reference
/// (`Self::C`, `Iface::C`, `Parent::C`) against the HIR class table, evaluated in
/// the *declaring* class's context. Used to const-fold enum case backing values
/// that name an inherited interface constant (e.g. `case C = I::A;`), which a
/// context-free fold cannot reach. Walks the parent chain then interfaces
/// (transitively), mirroring `find_class_const`. `depth` guards against a cyclic
/// constant definition (a PHP error in its own right).
fn const_eval_in_class(e: &Expr, cur: ClassId, ctx: &ProgramCtx, depth: u32) -> Option<Const> {
    if depth > 32 {
        return None;
    }
    if let ExprKind::ClassConst { class, name } = &e.kind {
        if name.eq_ignore_ascii_case(b"class") {
            return None; // `E::class` is the class name string; not folded here.
        }
        let target = match class {
            ClassRef::Named(n) => *ctx.class_index.get(&n.to_ascii_lowercase())?,
            ClassRef::SelfClass => cur,
            ClassRef::Parent => ctx.classes[cur].parent?,
            ClassRef::Static | ClassRef::Dynamic(_) => return None,
        };
        let (decl_cid, value) = find_const_decl(target, name, ctx)?;
        return const_eval_in_class(value, decl_cid, ctx, depth + 1);
    }
    // S-195 lot 23: `case Baz = -1;` — a signed literal is a constant too.
    if let ExprKind::Unary(op @ (crate::hir::UnOp::Neg | crate::hir::UnOp::Plus), inner) = &e.kind {
        return match (op, const_eval_in_class(inner, cur, ctx, depth + 1)?) {
            (crate::hir::UnOp::Plus, c @ (Const::Int(_) | Const::Float(_))) => Some(c),
            (_, Const::Int(i)) => i.checked_neg().map(Const::Int),
            (_, Const::Float(f)) => Some(Const::Float(-f)),
            _ => None,
        };
    }
    const_eval(e)
}


/// Per-function emit state: the growing instruction stream, the constant pool,
/// the stack of enclosing loops (for `break N` / `continue N`), and the
/// program-wide [`ProgramCtx`] for resolving call / class targets.
struct FnCompiler<'a> {
    /// Inside a `list()` destructuring's element assignments: element reads
    /// compile to [`Op::FetchDimList`] (silent on a scalar base, unlike a plain
    /// `$x[k]` read — Zend's list path raises no offset-on-scalar warning).
    in_list_assign: bool,
    /// Pending `?->` short-circuit jump sites of the access chain being
    /// compiled: PHP's nullsafe skips to the end of the WHOLE chain
    /// (`$a?->b()->c()['d']` with null `$a` evaluates none of it), so every
    /// deref link routes its null-jump here and the chain's outermost link
    /// patches them all past itself. `None` outside a chain; detached
    /// (chain_pause) around non-chain subexpressions like call arguments.
    nullsafe_chain: Option<Vec<u32>>,
    ops: Vec<Op>,
    /// Source line of each emitted op, parallel to `ops` (EXC-3b). `emit` pushes
    /// the current line; `patch` overwrites an op in place and leaves this alone.
    lines: Vec<Line>,
    /// The line of the statement/expression currently being compiled; stamped
    /// onto every op `emit` appends. Updated at the top of `stmt`/`expr`.
    cur_line: Line, /** (compile/call_line) where the last expression compiled ended. */ expr_end: usize,
    consts: Vec<Const>,
    loops: Vec<LoopCtx>,
    ctx: &'a ProgramCtx<'a>,
    /// The class whose method (or constant thunk) is being compiled, for
    /// resolving `self::` / `parent::` at compile time; `None` for the script
    /// body and free functions.
    cur_class: Option<ClassId>,
    /// True while compiling a CLOSURE/arrow body: `self::`/`parent::` then
    /// compile to the run-time scope targets ([`ClassTarget::SelfScope`]/
    /// [`ClassTarget::ParentScope`]) instead of collapsing to `cur_class`,
    /// because `Closure::bind`/`bindTo`/`call` can rebind the scope after
    /// compilation. False for methods/functions, whose scope is fixed.
    closure_scope: bool,
    /// Added to every emitted closure index (see [`FnDecl::closure_shift`]); 0
    /// except for a trait body flattened in from another unit.
    closure_shift: i32, static_shift: i32, // (lot 50) added to the ids of the body's `static` variables: a method copied from a trait
    /// True only for the top-level script body: a destruction sweep
    /// ([`Op::Sweep`]) is emitted after each of its statements, mirroring the
    /// tree-walker's global-scope sweep (OOP-3d). Never set for functions/methods.
    is_main: bool, /** (lot 60) compiling a constant expression's thunk */ in_const: bool, /** (lot 60) a `function &f(): T` */ ref_typed: bool, /** (lot 67) a by-value `function f(): T` */ val_typed: bool, /** (lot 61) the receiver of a `?->m()` under `??` is read in silence */ quiet_recv: bool, /** (lot 61) inside a `const X = …;` statement */ gconst: bool, /** (lot 96) inside a constant expression of any kind */ cexpr: bool, /** (lot 99) a body of the prelude */ engine: bool,
    /// True when compiling a `function &f()` body — a plain `return <expr>;` (or
    /// bare `return;`) then raises the "Only variable references should be returned
    /// by reference" notice (the operand is a non-lvalue). Set by `compile_body`.
    returns_ref: bool, gen_ref: bool, // (lot 40) gen_ref: a by-reference GENERATOR — the & is the yield's, its `return` is plain
    /// Names of the HIR-allocated local slots (without the leading `$`), used to
    /// label the "Undefined variable" warning at a source-level `$x` read. Empty
    /// for bodies with no named locals (const / prop-init thunks).
    slot_names: &'a [Box<[u8]>],
    /// Number of named locals (HIR slots); compiler temporaries are allocated
    /// above this, so the frame's slot array is `n_locals + n_temps_max` wide.
    n_locals: u32,
    n_temps_cur: u32,
    n_temps_max: u32,
    /// Protected `try` regions accumulated while compiling this body (EXC); each
    /// is appended when its `try` finishes, so inner regions precede outer ones.
    exc_regions: Vec<ExcRegion>,
    /// Active `finally` scopes (EXC-2b), innermost last. A `return`/`break`/
    /// `continue` compiled while one is active is routed through the finally
    /// (parked, then a jump to the finally entry recorded for patching).
    finally_scopes: Vec<FinallyScope>,
    /// Resolved `label:` positions in this function body (step 45), by name: the
    /// op address and the block-scope path (innermost last) where the label sits,
    /// used to detect a `goto` *into* a transparent block (D-45.1).
    labels: HashMap<Vec<u8>, (Addr, Vec<u32>, usize)>,
    /// `goto` jump sites awaiting their label, patched once the whole body is
    /// compiled (labels may be forward references). Each records the two-op site
    /// (a placeholder + a trailing slot for finally routing) and the goto's
    /// block-scope path.
    pending_gotos: Vec<(Box<[u8]>, Addr, Vec<u32>, usize)>,
    /// Block-nesting path of the statement currently being compiled (a fresh id per
    /// `block()`), innermost last. A `goto` may only target a label whose scope is a
    /// prefix of the goto's (same block or an enclosing one); a deeper/divergent
    /// target is a jump *into* a transparent block (D-45.1).
    scope_path: Vec<u32>,
    /// Monotonic block-scope id source for `scope_path`.
    next_scope: u32,
    /// Per block-scope id: whether a `goto` may NOT jump into it. Loop and
    /// `switch` bodies (PHP: compile fatal) and `finally` bodies are opaque;
    /// if/else, plain `{}`, `try` and `catch` bodies are transparent — PHP
    /// allows jumping into those, and on this flat bytecode the jump is just a
    /// `Jump` to the label (exception handlers are positional `exc_regions`,
    /// so landing mid-`try` still finds its handler). WP's HTML API processor
    /// jumps from a `switch` case into a sibling `if` block (WP-18).
    scope_opaque: Vec<bool>,
    /// One entry per compiled `try` with a `finally`: the protected op range, the
    /// finally entry address, and the scope depth *outside* the try (its own level).
    /// `resolve_gotos` uses it to route a `goto` that leaves the protected region
    /// through the finally — the target is "outside" iff its scope depth is `<=` the
    /// outer depth (an address test breaks on a label marker at the try's boundary).
    goto_finally_meta: Vec<(std::ops::Range<Addr>, Addr, usize, usize)>,
    /// Function-local `static $v` declarations seen in this body (name, cell id,
    /// initial value), collected for `Func::static_vars` / `getStaticVariables()`.
    static_vars: Vec<crate::bytecode::StaticVarDecl>,
}

/// One active `finally` block, while its protected body/catches are compiled
/// (EXC-2b). Collects the jump sites of control transfers that must run this
/// finally first; they are patched to the finally entry once it is known.
#[derive(Default)]
struct FinallyScope {
    /// `Op::Jump` sites that should land at the finally entry.
    sites: Vec<Addr>,
    /// `self.loops.len()` when this finally was entered: a `break`/`continue`
    /// whose target loop index is `< loop_depth` exits past this finally (so it
    /// is routed through it); a deeper target stays inside the protected body.
    loop_depth: usize,
}

/// One enclosing loop's unresolved jump sites. `break` jumps land at the loop
/// exit; `continue` jumps land at the loop's step/condition re-entry. Both are
/// patched once those addresses are known.
#[derive(Default)]
struct LoopCtx {
    break_sites: Vec<Addr>,
    continue_sites: Vec<Addr>,
    /// `true` for a `foreach`: a `break`/`continue` that leaves this loop must
    /// first emit an [`Op::IterPop`] to free the iterator (Zend's `FE_FREE`).
    has_iter: bool,
}

impl<'a> FnCompiler<'a> {
    fn new(
        ctx: &'a ProgramCtx<'a>,
        n_locals: u32,
        cur_class: Option<ClassId>,
        is_main: bool,
        slot_names: &'a [Box<[u8]>],
    ) -> Self {
        FnCompiler {
            in_list_assign: false,
            nullsafe_chain: None,
            ops: Vec::new(),
            lines: Vec::new(),
            cur_line: 0, expr_end: 0,
            consts: Vec::new(),
            loops: Vec::new(),
            ctx,
            cur_class,
            closure_scope: false,
            closure_shift: 0, static_shift: 0,
            is_main, in_const: false, ref_typed: false, val_typed: false, quiet_recv: false, gconst: false, cexpr: false, engine: false,
            returns_ref: false, gen_ref: false,
            slot_names,
            n_locals,
            n_temps_cur: 0,
            n_temps_max: 0,
            exc_regions: Vec::new(),
            finally_scopes: Vec::new(),
            labels: HashMap::default(),
            pending_gotos: Vec::new(),
            scope_path: Vec::new(),
            next_scope: 0,
            scope_opaque: Vec::new(),
            goto_finally_meta: Vec::new(),
            static_vars: Vec::new(),
        }
    }

    /// Reserve a scratch slot above the named locals (for `switch`/`match`
    /// subjects). Freed with [`Self::free_temp`] so siblings reuse the space.
    fn alloc_temp(&mut self) -> crate::hir::Slot {
        let s = self.n_locals + self.n_temps_cur;
        self.n_temps_cur += 1;
        self.n_temps_max = self.n_temps_max.max(self.n_temps_cur);
        s
    }

    fn free_temp(&mut self) {
        self.n_temps_cur -= 1;
    }

    /// Rebind a temp slot to `null`, dropping a `Zval::Ref` left in it by an
    /// alias trick (`reset($this->prop)` binds the temp to the property's
    /// cell). A freed temp is REUSED, and the common `StoreSlot` writes
    /// *through* a ref it finds in the slot — a stale alias residue would
    /// silently corrupt the aliased place (ORM's ArrayHydrator saw its
    /// `resultPointers` overwritten by an unrelated temp value this way).
    fn clear_temp_binding(&mut self, tmp: crate::hir::Slot) {
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k));
        self.emit(Op::BindRefTo { base: FieldBase::Local(tmp), steps: [].into() });
        self.emit(Op::Pop);
    }

    /// Append `op`, returning its address. Records the current source line in the
    /// parallel `lines` table (EXC-3b).
    fn emit(&mut self, op: Op) -> Addr {
        let at = self.ops.len() as Addr;
        self.ops.push(op);
        self.lines.push(self.cur_line);
        at
    }

    /// Emit a binary operator, specializing `+` into [`Op::BinaryAdd`]
    /// (H-B2, S-98.0) — but ONLY when the register-lowering pass is off:
    /// its windows match `Op::Binary(Add)` and must keep fusing it (the
    /// mode already keys the unit cache, so the two emissions never mix).
    /// A-HO-102-1 (Concilio WP-102): il modo si legge da `ctx.reg_lower`,
    /// MAI da `enabled()` — questo era l'ultimo sito ambientale residuo e
    /// falsificava «il modo è un INPUT del funnel» per il braccio OFF
    /// in-process dei test (che emetteva Binary(Add) sotto default ON).
    fn emit_binary(&mut self, op: crate::hir::BinOp) -> Addr {
        if op == crate::hir::BinOp::Add && !self.ctx.reg_lower {
            self.emit(Op::BinaryAdd)
        } else {
            self.emit(Op::Binary(op))
        }
    }

    /// The address the next emitted op will occupy.
    fn here(&self) -> Addr {
        self.ops.len() as Addr
    }

    /// Overwrite the op at `at` (used to back-patch a jump once its target is known).
    fn patch(&mut self, at: Addr, op: Op) {
        self.ops[at as usize] = op;
    }

    /// Back-patch the TARGET of the jump-family op at `at` in place (WP-32):
    /// unlike [`Self::patch`], the caller doesn't need to know which jump
    /// variant sits there — `cond_jump` may have emitted either a plain
    /// conditional jump or a fused [`Op::CmpJmp`].
    fn patch_target(&mut self, at: Addr, target: Addr) {
        match &mut self.ops[at as usize] {
            Op::Jump(a)
            | Op::JumpIfFalse(a)
            | Op::JumpIfTrue(a)
            | Op::JumpIfNotNull(a)
            | Op::JumpIfNull(a) => *a = target,
            Op::CmpJmp { addr, .. } => *addr = target,
            Op::CmpJmpConst { addr, .. } => *addr = target,
            other => unreachable!("patch_target on non-jump op {other:?}"),
        }
    }

    /// Compile a branch on `cond` (WP-32): when the condition's AST ROOT is a
    /// comparison, emit the operands followed by a fused [`Op::CmpJmp`]
    /// (jump taken when the comparison result == `when`); otherwise compile
    /// the whole expression and emit a plain `JumpIfTrue`/`JumpIfFalse`.
    /// Root-matching only: an inner comparison whose boolean is consumed as a
    /// VALUE (ternary arms, assignments) is never fused. Returns the emitted
    /// jump's address for `patch_target`.
    fn cond_jump(&mut self, cond: &Expr, when: bool) -> R<Addr> {
        if let ExprKind::Binary(
            op @ (BinOp::Lt
            | BinOp::Le
            | BinOp::Gt
            | BinOp::Ge
            | BinOp::Eq
            | BinOp::NotEq
            | BinOp::Identical
            | BinOp::NotIdentical),
            a,
            b,
        ) = &cond.kind
        {
            // A literal operand is inlined into the op (WP-34): pushing a
            // literal has no observable effect, so eliding its PushConst —
            // even the lhs one, compiled "out of order" — is sound.
            if let Some(k) = self.lit_const_of(b) {
                self.expr(a)?;
                // The op keeps the line the literal's PushConst would have
                // stamped (expr() sets cur_line at entry) — trace parity.
                self.cur_line = b.line;
                return Ok(self.emit(Op::CmpJmpConst { op: *op, cidx: k, addr: Addr::MAX, when, const_lhs: false }));
            }
            if let Some(k) = self.lit_const_of(a) {
                self.expr(b)?;
                return Ok(self.emit(Op::CmpJmpConst { op: *op, cidx: k, addr: Addr::MAX, when, const_lhs: true }));
            }
            self.binary_operands(a, b)?;
            return Ok(self.emit(Op::CmpJmp { op: *op, addr: Addr::MAX, when }));
        }
        self.expr(cond)?;
        Ok(self.emit(if when {
            Op::JumpIfTrue(Addr::MAX)
        } else {
            Op::JumpIfFalse(Addr::MAX)
        }))
    }

    /// The constant-pool index of a LITERAL expression (`null`/bool/int/
    /// float/string written in source), or `None` for anything computed.
    /// Used to inline the literal operand of a fused compare (WP-34).
    fn lit_const_of(&mut self, e: &Expr) -> Option<ConstIdx> {
        match &e.kind {
            ExprKind::Null => Some(self.konst(Const::Null)),
            ExprKind::Bool(b) => Some(self.konst(Const::Bool(*b))),
            ExprKind::Int(i) => Some(self.konst(Const::Int(*i))),
            ExprKind::Float(f) => Some(self.konst(Const::Float(*f))),
            ExprKind::Str(s) => Some(self.konst(Const::Str(php_types::PhpStr::new(s.clone())))),
            _ => None,
        }
    }

    /// Intern a literal into the constant pool, returning its index.
    fn konst(&mut self, c: Const) -> ConstIdx {
        if let Some(i) = self.consts.iter().position(|e| *e == c) {
            return i as ConstIdx;
        }
        let i = self.consts.len() as ConstIdx;
        self.consts.push(c);
        i
    }

    /// Emit the default-parameter prologue (PAR): for each parameter with a
    /// default, `FillDefault` skips the default when the argument was supplied,
    /// else the default expression is evaluated and stored into the slot.
    /// Variadic / required parameters have no default and emit nothing.
    fn param_prologue(&mut self, params: &[Param], counted: bool) -> R<()> {
        // Arity guard (PAR): a required param is a non-variadic one with no
        // default. "exactly" when there are no optional/variadic params at all.
        // S-195: an optional parameter declared before a required one is required too (Zend's required_num_args).
        let required = params.iter().rposition(|p| p.default.is_none() && !p.variadic).map_or(0, |i| i + 1) as u32;
        if required > 0 || counted { // `counted` (lot 78): a prelude function refuses a surplus argument there, like an internal one
            let exactly = required as usize == params.iter().filter(|p| !p.variadic).count(); // Zend counts the variadic out: "exactly" when every fixed parameter is required
            self.emit(Op::CheckArity { required, exactly });
        }
        for p in params {
            let Some(default) = &p.default else { continue };
            let fill = self.emit(Op::FillDefault { slot: p.slot, skip: Addr::MAX });
            self.cexpr = true; self.expr(default)?; self.cexpr = false;
            self.emit(Op::StoreSlot(p.slot));
            // A scalar-hinted default is coerced to its type (`float $n = 0` →
            // 0.0, D-NEW-6); an unhinted / non-scalar param keeps the value.
            // Only a scalar-hinted default needs coercion; a non-scalar hint is a
            // run-time check on passed args, not on a (constant) default value.
            if let Some(hint @ TypeHint { kind: HintKind::Scalar(_), .. }) = &p.hint {
                self.emit(Op::CoerceParam { slot: p.slot, hint: hint.clone() });
            }
            let here = self.here();
            self.patch(fill, Op::FillDefault { slot: p.slot, skip: here });
        }
        Ok(())
    }

    fn block(&mut self, stmts: &[Stmt]) -> R<()> {
        self.block_of(stmts, false)
    }

    /// A [`Self::block`] a `goto` may not jump into: loop/`switch`/`finally`
    /// bodies (see `scope_opaque`).
    fn opaque_block(&mut self, stmts: &[Stmt]) -> R<()> {
        self.block_of(stmts, true)
    }

    fn block_of(&mut self, stmts: &[Stmt], opaque: bool) -> R<()> {
        // Open a fresh block scope so a `goto` *into* this block (from a shallower
        // scope) can be detected at `resolve_gotos` (D-45.1). Every compound body
        // (if/else, try/catch/finally, loops, plain `{ }`) and the function root
        // funnel through here, so sibling statements share one scope.
        let id = self.next_scope;
        self.next_scope += 1;
        debug_assert_eq!(self.scope_opaque.len(), id as usize);
        self.scope_opaque.push(opaque);
        self.scope_path.push(id);
        for s in stmts {
            let start = self.ops.len();
            self.stmt(s)?;
            // Sweep unreachable objects after EVERY statement, in every body
            // (OOP-3d): Zend destructs on refcount-zero anywhere, so a
            // temporary dying inside a function must run its `__destruct`
            // before the next statement — Symfony's DI configurators register
            // their definition in `__destruct` and the very next line reads it
            // (a deferred sweep silently dropped the service). The sweep is
            // O(buffered candidates), so a statement that allocated nothing
            // pays one no-op opcode. Global-scope sweeps are `main`: they also
            // re-examine what in-body sweeps demoted (see Vm::gc_sweep_impl).
            // WP-53 (Fase 2.2): the sweep is ELIDED AT EMIT TIME (never
            // removed after — no address ever shifts, WP-33) for a statement
            // that provably cannot feed the note buffer nor release an
            // object's last reference — see `sweep_elidable`.
            // S-97.0 H-A2: il Sweep di un BLOCCO FRA GRAFFE il cui ultimo
            // statement ha appena emesso il proprio Sweep dello stesso grado e'
            // un no-op PER COSTRUZIONE — fra i due non viene eseguito NESSUN
            // opcode, quindi lo stato del GC non puo' essere cambiato: il primo
            // ha drenato il buffer (anche riprendendo attraverso i distruttori
            // che schedula), e il secondo troverebbe `gc_buf_head >=
            // gc_buf.len()` e prenderebbe il ramo `noop`.
            //
            // Non e' un caso di laboratorio: OGNI corpo fra graffe lo paga. Il
            // lowering rende `for (...) { ... }` come UNO `StmtKind::Block`
            // (mago restituisce il blocco come singolo statement), quindi il
            // `block_of` interno emette il Sweep dell'ultimo statement e quello
            // esterno ne emette subito un altro per il blocco. Misurato sul
            // ciclo aritmetico: DUE Sweep per iterazione, il 10% degli opcode
            // dispatchati, di cui META' e' questo doppione.
            //
            // ⚠️ LA REGOLA VALE SOLO PER `Block`, e la restrizione e'
            // SOSTANZIALE, non prudenza. La versione generale «elidi qualunque
            // Sweep preceduto da un Sweep» e' SCORRETTA: in
            // `if (c) { ... }` il `JumpIfFalse` viene rattoppato ESATTAMENTE
            // alla posizione del Sweep dell'`if`, quindi il ramo FALSO ci
            // atterra sopra senza aver eseguito quello del corpo — eliderlo gli
            // toglierebbe il suo unico sweep, e la condizione puo' aver chiamato
            // una funzione che ha annotato oggetti. Un `Block` invece non
            // rattoppa nulla alla propria coda, e i costrutti che lo contengono
            // prendono `here()` DOPO l'intero blocco (il `continue` di un `for`
            // salta al passo, oltre entrambi i sweep, prima come dopo).
            //
            // Come per WP-53, l'elisione e' AL MOMENTO DELL'EMISSIONE e mai un
            // peephole a valle: nessun indirizzo si sposta. Il grado (`main`)
            // deve coincidere: un `main: true` fa anche il re-seed delle
            // demozioni leggere, che un `main: false` non farebbe.
            let dup_block_sweep = matches!(s.kind, StmtKind::Block(_))
                && matches!(self.ops.last(), Some(Op::Sweep { main }) if *main == self.is_main);
            if !dup_block_sweep && !self.sweep_elidable(&s.kind, start) {
                self.emit(Op::Sweep { main: self.is_main });
            }
        }
        self.scope_path.pop();
        Ok(())
    }

    /// WP-53 (Fase 2.2): true when the statement just compiled into
    /// `ops[start..]` cannot need its trailing [`Op::Sweep`].
    ///
    /// Two independent proofs:
    /// 1. **Control diverges** — `return`/`break`/`continue`/`goto` never fall
    ///    through to the trailing slot, and being kind-gated LINEAR statements
    ///    no later-patched jump can land there (compound statements — loops,
    ///    `if` — are NOT kind-gated: a `while`'s exit jump lands exactly on
    ///    its trailing sweep, which covers the FINAL failing condition's
    ///    releases, so they only qualify through proof 2).
    /// 2. **Container-inert ops only** — every emitted op is in a whitelist
    ///    that (a) never calls `gc_note`, (b) never runs user code (`Binary`/
    ///    `CmpJmp` are excluded: a loose `==`/concat against an object drives
    ///    `__toString`), and (c) never drops an object's last reference —
    ///    value-pushing ops only push CLONES of slots that stay alive for the
    ///    whole statement, so the pops (jumps' condition, `Pop`) can't hit
    ///    refcount zero. `Op::Pop` DOES note its operand, so it is admitted
    ///    only when nothing in the statement can have pushed a container
    ///    (`$i++;` = IncDecSlot+Pop: scalar/string by construction — a
    ///    container operand throws before pushing).
    ///
    /// Everything else keeps its sweep: the destructor SAFEPOINT contract
    /// (gc/dtor-order parity) stays byte-identical by construction.
    fn sweep_elidable(&self, kind: &StmtKind, start: usize) -> bool {
        if matches!(
            kind,
            StmtKind::Return(_)
                | StmtKind::ReturnRef(_)
                | StmtKind::Break(_)
                | StmtKind::Continue(_)
                | StmtKind::Goto(_)
        ) {
            return true;
        }
        let mut has_pop = false;
        let mut container_push = false;
        for op in &self.ops[start..] {
            match op {
                // No push, no note, no user code.
                Op::Jump(_) | Op::JumpIfFalse(_) | Op::JumpIfTrue(_) => {}
                // Scalar/string push only (container operands throw first).
                Op::IncDecSlot { .. } => {}
                // Push a CLONE of a value that outlives the statement (its
                // backing slot/const/`$this` cannot be cleared by whitelist
                // ops), so no pop in range can be a last reference.
                Op::LoadSlot(_)
                | Op::LoadVar { .. }
                | Op::LoadGlobal(_)
                | Op::This
                | Op::Dup
                | Op::PushConst(_) => container_push = true,
                // Notes its operand: admissible only for scalar operands.
                Op::Pop => has_pop = true,
                _ => return false,
            }
        }
        !(has_pop && container_push)
    }

    fn stmt(&mut self, s: &Stmt) -> R<()> {
        self.cur_line = s.line;
        match &s.kind {
            StmtKind::Nop => {}
            StmtKind::DeclareFn(idx) => {
                self.emit(Op::DeclareFn { func: *idx as u32 });
            }
            StmtKind::DeclareClass(idx) => {
                self.emit(Op::DeclareClass { class: *idx });
            }
            StmtKind::DeclareTrait(idx) => {
                self.emit(Op::DeclareTrait { idx: *idx as u32 });
            }
            StmtKind::DeclareDeferred(idx) => {
                self.emit(Op::DeclareDeferred { idx: *idx as u32 });
            }
            StmtKind::Echo(values) => {
                for e in values {
                    self.expr(e)?;
                    // A Str literal / concat result is already a string —
                    // its Stringify was a pure dispatch (WP-34).
                    if !matches!(&e.kind, ExprKind::Str(_) | ExprKind::Binary(BinOp::Concat, ..)) {
                        self.emit(Op::Stringify); // honour __toString (OOP-3c)
                    }
                    self.emit(Op::Echo);
                }
            }
            StmtKind::ConstDecl(items) => {
                for (name, value) in items {
                    self.gconst = true; self.cexpr = true; self.expr(value)?; self.gconst = false; self.cexpr = false;
                    self.emit(Op::DefineConst { name: name.clone().into() });
                }
            }
            StmtKind::InlineHtml(bytes) => {
                // Raw text outside `<?php … ?>` (and the newline after a closing
                // tag): emitted verbatim, like `eval`'s `emit(bytes)`. Reuses the
                // string-constant + `Echo` path (a `Str` stringifies to itself).
                let k = self.konst(Const::Str(php_types::PhpStr::new(bytes.clone())));
                self.emit(Op::PushConst(k));
                self.emit(Op::Echo);
            }
            StmtKind::Expr(e) => {
                // Every expression leaves exactly one value; a statement must
                // restore the stack depth, so discard it.
                self.expr(e)?;
                if matches!(e.kind, ExprKind::AssignPlace(..)) { self.unsweep_now(); }
                self.emit(Op::Pop);
            }
            StmtKind::Block(body) => self.block(body)?,
            StmtKind::If { cond, then, elseifs, otherwise } => {
                // Collect the (cond, body) arms; the final `else` has no cond.
                let mut end_jumps: Vec<Addr> = Vec::new();
                self.cond_chain(cond, then, &mut end_jumps)?;
                for (c, b) in elseifs {
                    self.cond_chain(c, b, &mut end_jumps)?;
                }
                self.block(otherwise)?;
                let end = self.here();
                for j in end_jumps {
                    self.patch(j, Op::Jump(end));
                }
            }
            StmtKind::While { cond, body } => {
                let top = self.here();
                let exit = self.cond_jump(cond, false)?;
                self.loops.push(LoopCtx::default());
                self.opaque_block(body)?;
                self.emit(Op::Jump(top));
                let end = self.here();
                self.patch_target(exit, end);
                self.close_loop(top, end);
            }
            StmtKind::DoWhile { body, cond } => {
                let top = self.here();
                self.loops.push(LoopCtx::default());
                self.opaque_block(body)?;
                let cont = self.here();
                let back = self.cond_jump(cond, true)?;
                self.patch_target(back, top);
                let end = self.here();
                // `continue` in a do-while re-tests the condition.
                self.close_loop(cont, end);
            }
            StmtKind::For { init, cond, step, body } => {
                for e in init {
                    self.expr(e)?;
                    self.emit(Op::Pop);
                }
                let top = self.here();
                let exit = self.cond_list(cond)?;
                self.loops.push(LoopCtx::default());
                self.opaque_block(body)?;
                let cont = self.here();
                for e in step {
                    self.expr(e)?;
                    self.emit(Op::Pop);
                }
                self.emit(Op::Jump(top));
                let end = self.here();
                if let Some(exit) = exit {
                    self.patch_target(exit, end);
                }
                self.close_loop(cont, end);
            }
            StmtKind::Foreach { iter, key, value, by_ref, body } => {
                if *by_ref {
                    // REF-3: by-ref iteration needs an lvalue source to write back
                    // to. Over a plain variable we rebind each element live. Over a
                    // non-lvalue source (a temporary array, a function return) PHP
                    // degrades to by-value iteration, where writes to `$value` land
                    // nowhere observable — so that case falls through to the
                    // by-value loop below.
                    if let ExprKind::Var(slot) = iter.kind {
                        self.emit(Op::IterInitRef(slot));
                        let cont = self.here();
                        let fetch = self.emit(Op::IterNextRef { value: *value, key: *key, end: Addr::MAX });
                        self.loops.push(LoopCtx { has_iter: true, ..LoopCtx::default() });
                        self.opaque_block(body)?;
                        self.emit(Op::Jump(cont));
                        let exhaust = self.here();
                        self.patch(fetch, Op::IterNextRef { value: *value, key: *key, end: exhaust });
                        self.emit(Op::IterPop);
                        let after = self.here();
                        self.close_loop(cont, after);
                        return Ok(());
                    }
                    // Any OTHER lvalue source — a property (`$o->p`), array element,
                    // static/`$this` property — is written back to too: bind a
                    // reference to the place into a temp local, then iterate that by
                    // reference so an element REPLACEMENT (`$v = …`) writes through to
                    // the source array (Doctrine QueryBuilder::indexBy rewrites
                    // `$this->dqlParts['from']` elements via `foreach (… as &$f)`).
                    // A static-property-rooted source (`foreach (self::$ids as
                    // &$id)` — Tests_Multisite_Site::wpSetUpBeforeClass — or a
                    // stepped `self::$m['p']`): alias the live storage cell via
                    // StaticPropRef into a temp, walk any steps through it with
                    // MakeRef, and iterate by reference so element writes land
                    // in the property. Dynamic-name (`C::${$n}`) or
                    // runtime-class sources still degrade to by-value below
                    // (documented divergence).
                    if let Some((class, name, steps)) = static_prop_root_place(iter) {
                        if !self.is_runtime_class(class) {
                            let target = self.resolve_target(class)?.0;
                            self.emit(Op::StaticPropRef { target, name: name.into() });
                            let root = self.alloc_temp();
                            self.emit(Op::BindRefTo { base: FieldBase::Local(root), steps: [].into() });
                            self.emit(Op::Pop);
                            let tmp = if steps.is_empty() {
                                root
                            } else {
                                let place = Place { base: PlaceBase::Local(root), steps };
                                let (base, fsteps) = self.field_path(&place)?;
                                self.emit(Op::MakeRef { base, steps: fsteps.into() });
                                let t = self.alloc_temp();
                                self.emit(Op::BindRefTo { base: FieldBase::Local(t), steps: [].into() });
                                self.emit(Op::Pop);
                                t
                            };
                            self.emit(Op::IterInitRef(tmp));
                            let cont = self.here();
                            let fetch = self.emit(Op::IterNextRef { value: *value, key: *key, end: Addr::MAX });
                            self.loops.push(LoopCtx { has_iter: true, ..LoopCtx::default() });
                            self.opaque_block(body)?;
                            self.emit(Op::Jump(cont));
                            let exhaust = self.here();
                            self.patch(fetch, Op::IterNextRef { value: *value, key: *key, end: exhaust });
                            self.emit(Op::IterPop);
                            let after = self.here();
                            if tmp != root {
                                self.clear_temp_binding(tmp);
                                self.free_temp();
                            }
                            self.clear_temp_binding(root);
                            self.free_temp();
                            self.close_loop(cont, after);
                            return Ok(());
                        }
                    }
                    return self.foreach_ref_other(iter, *value, *key, body);
                }
                self.expr(iter)?;
                self.emit(Op::IterInit);
                let cont = self.here(); // `continue` re-fetches
                let fetch = self.emit(Op::IterNext { value: *value, key: *key, end: Addr::MAX });
                self.loops.push(LoopCtx { has_iter: true, ..LoopCtx::default() });
                self.opaque_block(body)?;
                self.emit(Op::Jump(cont));
                let exhaust = self.here();
                self.patch(fetch, Op::IterNext { value: *value, key: *key, end: exhaust });
                self.emit(Op::IterPop); // normal exhaustion frees the iterator
                let after = self.here(); // `break` lands here (after its own IterPop)
                self.close_loop(cont, after);
            }
            StmtKind::Break(n) => self.loop_jump(*n, true)?,
            StmtKind::Continue(n) => self.loop_jump(*n, false)?,
            StmtKind::Label(name) => {
                // `label:` (step 45) marks a jump target; the lowerer already
                // validated that no `goto` jumps *into* a loop/switch. Record the
                // scope so `resolve_gotos` can reject a jump into a transparent block.
                let here = self.here();
                let it = self.loops.iter().filter(|l| l.has_iter).count();
                self.labels.insert(name.to_vec(), (here, self.scope_path.clone(), it));
            }
            StmtKind::Goto(name) => {
                // Unconditional jump to a (possibly forward) label, patched once the
                // whole body is compiled. Two op slots are reserved: a `goto` that
                // crosses a `finally` is patched to `ParkJump(target)` + a jump to the
                // finally entry (the finally runs, then `EndFinally` performs the
                // parked jump, EXC-2b); a plain or into-block goto only uses the first.
                // Room for what the jump may have to do on its way: free the iterator of every `foreach` it leaves (and
                // sweep) and run every `finally` it crosses — two ops each — then the jump itself.
                let it = self.loops.iter().filter(|l| l.has_iter).count();
                let site = self.emit(Op::Jump(Addr::MAX));
                for _ in 0..(2 * it + 2 * self.finally_scopes.len()).max(1) { self.emit(Op::Jump(self.here() + 1)); }
                self.pending_gotos.push((name.clone(), site, self.scope_path.clone(), it));
            }
            StmtKind::Return(opt) => {
                // A plain `return <expr>;` (or bare `return;`) inside a `function
                // &f()` means the operand is a non-lvalue: PHP raises a notice and
                // returns by value (D-13.4). The condition is known at compile time.
                if self.returns_ref && !self.gen_ref && !self.ref_typed && !assign::ret_is_call(opt) {
                    let k = self.konst(Const::Str(php_types::PhpStr::new(
                        &b"Only variable references should be returned by reference"[..],
                    )));
                    self.emit(Op::EmitNotice(k));
                }
                // S-195: in a function with delivery points (`Vm::diag_point`), what the body raised goes before it leaves —
                // but PHP's RETURN reads a plain variable itself, on the way out: its "Undefined variable" is the caller's.
                let plain = matches!(opt, Some(Expr { kind: ExprKind::Var(_), .. }));
                let early = plain && self.finally_scopes.is_empty(); // (lot 57) RETURN reads a plain variable after the loops are freed
                if plain { self.diag_point(); } if early { self.ret_frees_loops(); }
                match opt {
                    Some(e) => self.ret_operand(e)?,
                    None => {
                        let null = self.konst(Const::Null);
                        self.emit(Op::PushConst(null));
                    }
                }
                self.ret_ref_typed(); self.ret_ref_notice(assign::ret_is_call(opt)); if self.returns_ref && assign::ret_is_call(opt) { self.emit(Op::CallHostBuiltin { name: b"__ret_call"[..].into(), argc: 1 }); } if !plain { self.diag_point(); }
                // A `return` inside a try-with-finally runs the (innermost) finally
                // first: park the value, jump to the finally entry; `EndFinally`
                // then performs the return (EXC-2b).
                if early { self.emit(Op::Ret); } else { self.ret_val_typed(opt.is_some()); self.ret_through_finally(); }
            }
            StmtKind::ReturnRef(place) => {
                // `function &f()` returning an lvalue (REF-4b): push a reference
                // to the place's cell and return it raw, so `$y = &f()` aliases
                // it. `field_path`/`MakeRef` handle index, property and `[]`
                // steps; a static-property root takes its own path (no static
                // base in `field_path`).
                if !self.return_ref_static_prop(place)? {
                    let (base, steps) = self.field_path(place)?;
                    self.emit(Op::MakeRef { base, steps: steps.into() }); self.ret_ref_typed();
                    if self.finally_scopes.is_empty() { self.emit(Op::Ret); } else { self.ret_through_finally(); } // (lot 63) a `finally` still runs: the reference is parked
                }
            }
            StmtKind::Unset(places) => {
                for place in places {
                    self.unset_place(place)?;
                }
            }
            StmtKind::Switch { subject, cases } => self.switch(subject, cases)?,
            StmtKind::Try { body, catches, finally } => self.try_stmt(body, catches, finally)?,
            StmtKind::Global(items) => {
                // REF-1. At script scope the named variable *is* the global
                // (main's frame is the global frame), so `global` is a no-op —
                // matching the tree-walker (D-12.2). Inside a function, alias each
                // local slot to its global-frame cell via a shared reference.
                for item in items {
                    match item {
                        crate::hir::GlobalItem::Static(b) => {
                            if !self.is_main {
                                self.emit(Op::BindRef {
                                    target: DimBase::Local(b.local),
                                    source: DimBase::Global(b.global),
                                });
                                self.emit(Op::Pop); // statement: drop the BindRef value
                            } else {
                                // A main-style unit's top-level can also run
                                // inside a function frame (include from a
                                // function body — wp-settings.php/plugin.php):
                                // the alias must resolve by NAME at run time.
                                // At true global scope BindGlobalDyn is the
                                // oracle-verified near-no-op (creates the
                                // $GLOBALS entry, installs a self-alias).
                                let k = self.konst(Const::Str(php_types::PhpStr::new(b.name.clone())));
                                self.emit(Op::PushConst(k));
                                self.emit(Op::BindGlobalDyn);
                            }
                        }
                        // `global $$x`: the name resolves at run time; the op
                        // also creates the global cell (as NULL) when missing,
                        // so it runs at script scope too.
                        crate::hir::GlobalItem::Dyn(name) => {
                            self.expr(name)?;
                            self.emit(Op::BindGlobalDyn);
                        }
                    }
                }
            }
            StmtKind::StaticVar(bindings) => {
                // `static $a = init, …` (step 15 VM port): per binding, guard the
                // one-time initialiser behind the persistent cell's existence, then
                // alias the local slot to that cell on every call. `id` is the
                // program-global static index; sharing it across calls (and across
                // recursion) gives `static` its persistence.
                for b in bindings {
                    let id = (b.id as i64 + self.static_shift as i64) as u32;
                    let guard = self.emit(Op::StaticGuard { id, skip: Addr::MAX });
                    match &b.init {
                        Some(e) => self.expr(e)?,
                        None => {
                            let null = self.konst(Const::Null);
                            self.emit(Op::PushConst(null));
                        }
                    }
                    self.emit(Op::StaticStore { id });
                    let alias = self.here();
                    self.patch(guard, Op::StaticGuard { id, skip: alias });
                    self.emit(Op::StaticAlias { slot: b.slot, id });
                    // Record the declared initial value for getStaticVariables()
                    // (used until the runtime cell exists). A non-const initialiser
                    // that does not fold reads as NULL before the function runs.
                    let init = match &b.init {
                        Some(e) => const_eval(e).map_or(StaticInit::Const(Const::Null), StaticInit::Const),
                        None => StaticInit::Const(Const::Null),
                    };
                    self.static_vars.push(crate::bytecode::StaticVarDecl { name: b.name.clone(), id, init });
                }
            }
        }
        Ok(())
    }

    /// Emit one `if`/`elseif` arm: `cond`, a `JumpIfFalse` past the body, the
    /// body, and a `Jump` to the chain end (recorded for back-patching).
    fn cond_chain(&mut self, cond: &Expr, body: &[Stmt], end_jumps: &mut Vec<Addr>) -> R<()> {
        let skip = self.cond_jump(cond, false)?;
        self.block(body)?;
        end_jumps.push(self.emit(Op::Jump(Addr::MAX)));
        let after = self.here();
        self.patch_target(skip, after);
        Ok(())
    }

    /// Compile a `for`'s comma-separated condition list: all but the last are
    /// evaluated for side effects; the last drives the loop. Returns the address
    /// of the `JumpIfFalse` to back-patch, or `None` for an empty (infinite) list.
    fn cond_list(&mut self, conds: &[Expr]) -> R<Option<Addr>> {
        if conds.is_empty() {
            return Ok(None);
        }
        let (last, rest) = conds.split_last().unwrap();
        for e in rest {
            self.expr(e)?;
            self.emit(Op::Pop);
        }
        Ok(Some(self.cond_jump(last, false)?))
    }

    /// Patch every `goto` jump site to its label position, once the whole body is
    /// compiled (labels may be forward references). An unknown label should have
    /// been caught at lowering, but is surfaced defensively (step 45).
    fn resolve_gotos(&mut self) -> R<()> {
        let gotos = std::mem::take(&mut self.pending_gotos);
        for (name, site, goto_scope, it) in gotos {
            let Some((target, label_scope, label_it)) = self.labels.get(name.as_ref()).cloned() else {
                return Err(CompileError::Unsupported(format!(
                    "goto to undefined label '{}'",
                    String::from_utf8_lossy(&name)
                )));
            };
            // A `goto` may target a label in its own block, an enclosing one, or —
            // on this flat bytecode — inside any chain of TRANSPARENT blocks
            // (if/else, plain `{}`, try, catch): PHP allows those jumps and the
            // patched `Jump` lands correctly (exception handlers are positional).
            // Entering an OPAQUE block (loop/`switch` body — PHP: compile fatal —
            // or `finally`) keeps the run-time fatal (D-45.1), raised in place so
            // output before the goto still flushes.
            let common = goto_scope
                .iter()
                .zip(label_scope.iter())
                .take_while(|(a, b)| a == b)
                .count();
            let enters_opaque = label_scope[common..]
                .iter()
                .any(|&id| self.scope_opaque.get(id as usize).copied().unwrap_or(true));
            if enters_opaque {
                let k = self.konst(Const::Str(php_types::PhpStr::new(
                    format!(
                        "'goto' into a block is not supported (label '{}', D-45.1)",
                        String::from_utf8_lossy(&name)
                    )
                    .into_bytes(),
                )));
                self.patch(site, Op::Fatal(k));
                continue;
            }
            // If the goto leaves a `finally`'s protected region (the target sits
            // outside it), route it through that finally like break/continue: park
            // the target, jump to the finally entry; `EndFinally` performs the parked
            // jump afterwards (EXC-2b). The innermost crossed finally runs.
            // "goto inside the protected region" is decided by address (a real op);
            // "label outside the region" by scope, not address — a `label:` marker
            // just before the try shares the try's start address (it emits no op), so
            // an address test would wrongly read it as inside. The label is outside
            // the body iff its scope is at or above the try's own level.
            let mut crossed: Vec<(Addr, Addr, usize)> = self.goto_finally_meta.iter()
                .filter(|(protected, _entry, outer_len, _)| protected.contains(&site) && label_scope.len() <= *outer_len)
                .map(|(protected, entry, _, its)| (protected.end - protected.start, *entry, *its)).collect();
            crossed.sort();
            // Written in the room reserved at the site, innermost finally first: the loops inside a crossed try are
            // freed before its finally, the others after; `EndFinally` resumes at the op after each parked pair.
            let (mut p, mut open, sweep) = (site, it, Op::Sweep { main: self.is_main });
            let pop = |c: &mut Self, p: &mut Addr| {
                c.patch(*p, Op::IterPop);
                c.patch(*p + 1, sweep.clone()); *p += 2; // what it held is destroyed now, before anything else is released
            };
            for (_, entry, its) in crossed {
                for _ in its.max(label_it)..open { pop(self, &mut p); open -= 1; }
                self.patch(p, Op::ParkJump(p + 2));
                self.patch(p + 1, Op::Jump(entry));
                p += 2;
            }
            for _ in label_it..open { pop(self, &mut p); }
            self.patch(p, Op::Jump(target));
        }
        Ok(())
    }

    /// Free one `foreach` iterator on a jump out of its loop; between two of them a sweep, so that what the inner one
    /// held is destroyed first (Zend frees them one at a time).
    fn iter_pop(&mut self, again: &mut bool) {
        if std::mem::replace(again, true) { self.emit(Op::Sweep { main: self.is_main }); }
        self.emit(Op::IterPop);
    }

    /// The tail of a `return` (value on the stack): inside a try-with-finally, park it and run the innermost finally
    /// — after freeing the loops left INSIDE that try (Zend's order); the finally's own tail carries it further out.
    pub(super) fn ret_through_finally(&mut self) {
        let Some(d) = self.finally_scopes.last().map(|s| s.loop_depth) else { self.ret_frees_loops(); self.emit(Op::Ret); return };
        let mut again = false;
        for _ in 0..self.loops[d.min(self.loops.len())..].iter().filter(|l| l.has_iter).count() { self.iter_pop(&mut again); }
        if again { self.emit(Op::Sweep { main: self.is_main }); } // what the loops held is destroyed before the finally runs
        self.emit(Op::ParkReturn);
        let jmp = self.emit(Op::Jump(Addr::MAX));
        self.finally_scopes.last_mut().unwrap().sites.push(jmp);
    }

    /// Pop the just-compiled loop and resolve its `break`/`continue` jump sites.
    fn close_loop(&mut self, continue_target: Addr, break_target: Addr) {
        let ctx = self.loops.pop().expect("close_loop without an open loop");
        for at in ctx.break_sites {
            self.patch(at, Op::Jump(break_target));
        }
        for at in ctx.continue_sites {
            self.patch(at, Op::Jump(continue_target));
        }
    }

    /// Emit a `break N` / `continue N` as a placeholder `Jump`, registered with
    /// the N-th enclosing loop for back-patching. `level` is >= 1.
    fn loop_jump(&mut self, level: u32, is_break: bool) -> R<()> {
        let depth = self.loops.len();
        if level == 0 || (level as usize) > depth {
            // PHP rejects this at compile time; surface it the same way.
            let kw = if is_break { "break" } else { "continue" };
            return Err(CompileError::Unsupported(format!(
                "{kw} {level} with {depth} enclosing loop(s)"
            )));
        }
        let idx = depth - level as usize;
        // Free the iterator of every `foreach` this jump leaves: for `break`,
        // the target loop itself (idx..depth); for `continue`, only the inner
        // loops fully exited (idx+1..depth) — we stay inside the target.
        let first = if is_break { idx } else { idx + 1 };
        // If this jump exits past an enclosing `finally` (the target loop sits
        // outside it), route it through that finally: park the address of what
        // follows, jump to the finally entry; `EndFinally` resumes here afterwards
        // (EXC-2b) — the loops inside a try are freed before its finally, those
        // around it AFTER, as PHP does: its body runs with exactly its own loops
        // open. Every crossed finally runs, innermost first.
        let (mut hi, mut again) = (depth, false);
        for scope_i in (0..self.finally_scopes.len()).rev() {
            let d = self.finally_scopes[scope_i].loop_depth;
            if idx >= d { break; }
            let lo = d.max(first).min(hi);
            for _ in 0..self.loops[lo..hi].iter().filter(|l| l.has_iter).count() { self.iter_pop(&mut again); }
            hi = lo;
            if std::mem::take(&mut again) { self.emit(Op::Sweep { main: self.is_main }); } // destroyed before the finally runs
            self.emit(Op::ParkJump(self.here() + 2));
            let jmp = self.emit(Op::Jump(Addr::MAX));
            self.finally_scopes[scope_i].sites.push(jmp);
        }
        for _ in 0..self.loops[first.min(hi)..hi].iter().filter(|l| l.has_iter).count() {
            self.iter_pop(&mut again);
        }
        let at = self.emit(Op::Jump(Addr::MAX));
        if is_break {
            self.loops[idx].break_sites.push(at);
        } else {
            self.loops[idx].continue_sites.push(at);
        }
        Ok(())
    }

    /// Push the value of a `??` left-operand sub-expression using isset
    /// semantics: an undefined variable, a missing array element, or an unset
    /// dynamic property yields `null` *silently* (no "Undefined variable /
    /// index / property" warning), recursing through nested `$a[b][c]` chains.
    /// Mirrors PHP: `??` suppresses those notices along the whole access path.
    /// Non-access operands fall through to a normal read.
    fn coalesce_load(&mut self, a: &Expr) -> R<()> {
        match &a.kind {
            ExprKind::Var(slot) => {
                self.emit(Op::LoadSlot(*slot));
            }
            ExprKind::GlobalVar(s) => self.global_silent(*s),
            ExprKind::VarDyn(name) => { self.expr(name)?; self.emit(Op::CallHostBuiltin { name: b"__var_peek"[..].into(), argc: 1 }); } // `$$n ?? d` (cure 127)
            ExprKind::StaticProp { class, name } => self.sp_get_silent(class, &assign::SpName::Lit(name.clone()))?,
            ExprKind::StaticPropDyn { class, name } => self.sp_get_silent(class, &assign::SpName::Dyn((**name).clone()))?,
            ExprKind::Index { base, index } => {
                self.coalesce_load(base)?; self.const_operand(base, false);
                self.expr(index)?;
                self.emit(Op::CoalesceFetchDim);
            }
            ExprKind::PropGetDyn { object, name, nullsafe } => {
                self.coalesce_load(object)?; let skip = nullsafe.then(|| self.emit(Op::JumpIfNull(Addr::MAX)));
                self.expr(name)?;
                self.emit(Op::PropGetDynamicSilent); if let Some(s) = skip { let end = self.here(); self.patch(s, Op::JumpIfNull(end)); }
            }
            ExprKind::PropGet { object, name, nullsafe } => {
                // `$o->p[k] ?? d`: an unset `$o->p` must yield null silently (no
                // "Undefined property" warning, and `__get` runs only when
                // `__isset` says the property exists) — same gate the top-level
                // `$o->p ?? d` uses.
                self.coalesce_load(object)?; let skip = nullsafe.then(|| self.emit(Op::JumpIfNull(Addr::MAX))); // [obj] ((lot 61) `?->`: a null object is the answer, in silence)
                self.quiet_prop(name);
                if let Some(s) = skip { let end = self.here(); self.patch(s, Op::JumpIfNull(end)); }
            }
            _ => {
                self.quiet_recv = matches!(&a.kind, ExprKind::MethodCall { nullsafe: true, object, .. } if matches!(object.kind, ExprKind::Var(_))); self.expr(a)?;
            }
        }
        Ok(())
    }

    /// `[obj] -> [value or null]`: a property read for `??`, in silence.
    fn quiet_prop(&mut self, name: &[u8]) {
        self.emit(Op::Dup); // [obj, obj]
        // Fetch gate (BP_VAR_IS): `__get` without `__isset` serves the
        // base (`WP_Block->attributes['k'] ?? d`).
        self.emit(Op::PropIssetFetchGate { name: name.into() }); // [obj, isset]
        let to_null = self.emit(Op::JumpIfFalse(Addr::MAX)); // unset → null; [obj]
        self.emit(Op::PropGetSilent { name: name.into() }); // [value]
        let to_end = self.emit(Op::Jump(Addr::MAX));
        let null_at = self.here();
        self.patch(to_null, Op::JumpIfFalse(null_at));
        self.emit(Op::Pop); // drop the kept object
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k)); // [null]
        let end = self.here();
        self.patch(to_end, Op::Jump(end));
    }

    /// Open a nullsafe chain context if none is active; returns whether this
    /// link is the chain's outermost one (the root, which patches the skips).
    fn chain_enter(&mut self) -> bool {
        if self.nullsafe_chain.is_none() {
            self.nullsafe_chain = Some(Vec::new());
            true
        } else {
            false
        }
    }

    /// Root of an access chain: patch every collected `?->` skip to *here*
    /// (past the whole chain) and close the context.
    fn chain_exit(&mut self, root: bool) {
        if root {
            if let Some(sites) = self.nullsafe_chain.take() {
                let end = self.here();
                for s in sites {
                    self.patch(s, Op::JumpIfNull(end));
                }
            }
        }
    }

    /// Compile a non-chain subexpression (call arguments, a dynamic name, an
    /// index) with the chain context detached, so a `?->` inside it forms its
    /// own chain instead of short-circuiting the enclosing one.
    fn chain_pause<T>(&mut self, f: impl FnOnce(&mut Self) -> T) -> T {
        let saved = self.nullsafe_chain.take();
        let r = f(self);
        self.nullsafe_chain = saved;
        r
    }


}

/// Whether a place contains an object-property step — routing it to the mixed
/// field-path opcodes (OOP-2c) rather than the array-only path opcodes.
fn place_has_prop(place: &Place) -> bool {
    place.steps.iter().any(|s| matches!(s, PlaceStep::Prop(_) | PlaceStep::PropDyn(_)))
}

/// Whether a place has an `[]` append anywhere but the last step (`$a[][] = …`):
/// the array-only `Op::AssignPath` can't express it, so it routes through the
/// general field walker (which autovivifies through the appended child).
fn place_has_intermediate_append(place: &Place) -> bool {
    let last = place.steps.len().saturating_sub(1);
    place
        .steps
        .iter()
        .enumerate()
        .any(|(i, s)| i != last && matches!(s, PlaceStep::Append))
}

/// Map a [`Place`]'s base to the VM's write-cell selector. Only a single-step
/// array write on a local / `$GLOBALS` slot is in slice; `$this` and deeper
/// chains are rejected so the VM never sees an opcode it can't honour.
/// Extract the local slot from a `Local`-rooted, step-less place. Used by the
/// static-property by-reference-builtin RMW path, which materialises the
/// property into a temp local before running the in-place builtin on it.
fn local_slot(place: &Place) -> crate::hir::Slot {
    match place.base {
        PlaceBase::Local(s) if place.steps.is_empty() => s,
        _ => unreachable!("static_prop_rmw builds a step-less Local place for the by-ref builtin"),
    }
}

/// Convert a read expression into a `FieldBase`-rooted [`Place`] (local/global/
/// `$this` base plus property/index steps), for taking a non-variable place by
/// reference (`MakeRef`) as a by-ref builtin's first argument. Returns `None` for
/// anything not rooted at an addressable location (a call result, a literal, a
/// static property — handled separately, &c.). Nullsafe property reads are
/// excluded: `?->` is not an assignable place.
/// Declared parameter names for host builtins commonly called with named
/// arguments (php.net signatures), for the compile-time named→positional
/// rewrite in [`FnCompiler::call`]. By-reference and variadic builtins stay
/// out — their argument handling is positional-only.
pub(crate) fn builtin_param_names(name: &[u8]) -> Option<&'static [&'static [u8]]> {
    Some(match name.to_ascii_lowercase().as_slice() {
        b"debug_backtrace" => &[b"options", b"limit"],
        b"strlen" => &[b"string"],
        b"assert" => &[b"assertion", b"description"],
        b"htmlentities" | b"htmlspecialchars" => {
            &[b"string", b"flags", b"encoding", b"double_encode"]
        }
        b"json_encode" => &[b"value", b"flags", b"depth"],
        b"json_decode" => &[b"json", b"associative", b"depth", b"flags"],
        b"array_slice" => &[b"array", b"offset", b"length", b"preserve_keys"],
        b"array_chunk" => &[b"array", b"length", b"preserve_keys"],
        b"array_keys" => &[b"array", b"filter_value", b"strict"],
        b"array_column" => &[b"array", b"column_key", b"index_key"],
        b"array_fill" => &[b"start_index", b"count", b"value"],
        b"array_unique" => &[b"array", b"flags"],
        b"in_array" => &[b"needle", b"haystack", b"strict"],
        b"array_search" => &[b"needle", b"haystack", b"strict"],
        b"count" => &[b"value", b"mode"],
        b"implode" => &[b"separator", b"array"],
        b"explode" => &[b"separator", b"string", b"limit"],
        b"substr" => &[b"string", b"offset", b"length"],
        b"substr_count" => &[b"haystack", b"needle", b"offset", b"length"],
        b"str_pad" => &[b"string", b"length", b"pad_string", b"pad_type"],
        b"str_repeat" => &[b"string", b"times"],
        b"str_split" => &[b"string", b"length"],
        b"strpos" | b"stripos" | b"strrpos" | b"strripos" => {
            &[b"haystack", b"needle", b"offset"]
        }
        b"str_contains" | b"str_starts_with" | b"str_ends_with" => &[b"haystack", b"needle"],
        b"trim" | b"ltrim" | b"rtrim" => &[b"string", b"characters"],
        b"number_format" => {
            &[b"num", b"decimals", b"decimal_separator", b"thousands_separator"]
        }
        b"round" => &[b"num", b"precision", b"mode"],
        b"intdiv" => &[b"num1", b"num2"],
        b"intval" => &[b"value", b"base"],
        b"range" => &[b"start", b"end", b"step"],
        b"date" | b"gmdate" => &[b"format", b"timestamp"],
        b"strtotime" => &[b"datetime", b"baseTimestamp"],
        b"microtime" => &[b"as_float"],
        b"hrtime" => &[b"as_number"],
        b"iterator_to_array" => &[b"iterator", b"preserve_keys"],
        b"mb_substr" => &[b"string", b"start", b"length", b"encoding"],
        b"mb_strtolower" | b"mb_strtoupper" => &[b"string", b"encoding"],
        b"preg_split" => &[b"pattern", b"subject", b"limit", b"flags"],
        b"preg_quote" => &[b"str", b"delimiter"],
        b"file_get_contents" => {
            &[b"filename", b"use_include_path", b"context", b"offset", b"length"]
        }
        b"file_put_contents" => &[b"filename", b"data", b"flags", b"context"],
        b"str_replace" | b"str_ireplace" => &[b"search", b"replace", b"subject"],
        b"strtr" => &[b"string", b"from", b"to"],
        b"dirname" => &[b"path", b"levels"],
        b"basename" => &[b"path", b"suffix"],
        b"pathinfo" => &[b"path", b"flags"],
        b"http_build_query" => &[b"data", b"numeric_prefix", b"arg_separator", b"encoding_type"],
        b"get_object_vars" => &[b"object"],
        b"get_class_methods" => &[b"object_or_class"],
        b"class_exists" => &[b"class", b"autoload"],
        b"interface_exists" => &[b"interface", b"autoload"],
        b"enum_exists" => &[b"enum", b"autoload"], b"trait_exists" => &[b"trait", b"autoload"],
        _ => return None,
    })
}

/// Combine positional and named arguments against a builtin's declared
/// parameter names into a purely positional list. `None` when a named argument
/// is unknown, collides with a positional, repeats, or would leave a hole (the
/// builtin's default is not expressible at compile time).
fn reorder_named_args(
    args: &[Expr],
    named: &[(Box<[u8]>, Expr)],
    pnames: &[&[u8]],
) -> Option<Vec<Expr>> {
    if args.len() > pnames.len() || args.iter().any(|a| matches!(a.kind, ExprKind::Spread(_))) {
        return None;
    }
    let mut slots: Vec<Option<Expr>> = vec![None; pnames.len()];
    for (i, a) in args.iter().enumerate() {
        slots[i] = Some(a.clone());
    }
    for (nm, ex) in named {
        let p = pnames.iter().position(|pn| *pn == &nm[..])?;
        if slots[p].is_some() {
            return None; // collides with a positional / repeated name
        }
        slots[p] = Some(ex.clone());
    }
    let filled = slots.iter().take_while(|s| s.is_some()).count();
    if slots[filled..].iter().any(|s| s.is_some()) {
        return None; // a hole would need the builtin's default value
    }
    slots.truncate(filled);
    Some(slots.into_iter().map(|s| s.expect("prefix is Some")).collect())
}

/// Peel trailing `->prop` / `[idx]` steps off a chain whose ROOT is not itself
/// a writable place (a method call, `new`, …): `reset($this->rsm()->aliasMap)`.
/// Returns the root expression and the peeled steps (outermost last); `None`
/// when there is no step to peel (the argument really is a plain expression).
fn expr_rooted_field_chain(e: &Expr) -> Option<(&Expr, Vec<PlaceStep>)> {
    let mut steps_rev: Vec<PlaceStep> = Vec::new();
    let mut cur = e;
    loop {
        match &cur.kind {
            ExprKind::Index { base, index } => {
                steps_rev.push(PlaceStep::Index((**index).clone()));
                cur = base;
            }
            ExprKind::PropGet { object, name, nullsafe: false } => {
                steps_rev.push(PlaceStep::Prop(name.clone()));
                cur = object;
            }
            ExprKind::PropGetDyn { object, name, nullsafe: false } => {
                steps_rev.push(PlaceStep::PropDyn((**name).clone()));
                cur = object;
            }
            _ => break,
        }
    }
    if steps_rev.is_empty() {
        return None;
    }
    steps_rev.reverse();
    Some((cur, steps_rev))
}

/// A foreach-by-ref source rooted at a LITERAL static property: peel
/// `C::$prop` plus any index/property steps. Dynamic names (`C::${$n}`) are
/// excluded (no dynamic StaticPropRef op — documented by-value degrade).
fn static_prop_root_place(e: &Expr) -> Option<(&ClassRef, &[u8], Vec<PlaceStep>)> {
    match &e.kind {
        ExprKind::StaticProp { class, name } => Some((class, name, Vec::new())),
        ExprKind::Index { base, index } => {
            let (c, n, mut steps) = static_prop_root_place(base)?;
            steps.push(PlaceStep::Index((**index).clone()));
            Some((c, n, steps))
        }
        ExprKind::PropGet { object, name, nullsafe: false } => {
            let (c, n, mut steps) = static_prop_root_place(object)?;
            steps.push(PlaceStep::Prop(name.clone()));
            Some((c, n, steps))
        }
        _ => None,
    }
}

fn expr_field_place(e: &Expr) -> Option<Place> {
    match &e.kind {
        ExprKind::Var(s) => Some(Place { base: PlaceBase::Local(*s), steps: Vec::new() }),
        ExprKind::GlobalVar(s) => Some(Place { base: PlaceBase::Global(*s), steps: Vec::new() }),
        ExprKind::Superglobal(i) => Some(Place { base: PlaceBase::Superglobal(*i), steps: Vec::new() }),
        ExprKind::This => Some(Place { base: PlaceBase::This, steps: Vec::new() }),
        ExprKind::Index { base, index } => {
            let mut place = expr_field_place(base)?;
            place.steps.push(PlaceStep::Index((**index).clone()));
            Some(place)
        }
        // `$a[]` in argument position (lower_args guarantees a place-shaped
        // base): a trailing Append step, deferred to the dispatch binder.
        // (expr_name knows it as "AppendArg" for the Unsupported fallback.)
        ExprKind::AppendArg(base) => {
            let mut place = expr_field_place(base)?;
            place.steps.push(PlaceStep::Append);
            Some(place)
        }
        ExprKind::PropGet { object, name, nullsafe: false } => {
            let mut place = expr_field_place(object)?;
            place.steps.push(PlaceStep::Prop(name.clone()));
            Some(place)
        }
        ExprKind::PropGetDyn { object, name, nullsafe: false } => {
            let mut place = expr_field_place(object)?;
            place.steps.push(PlaceStep::PropDyn((**name).clone()));
            Some(place)
        }
        _ => None,
    }
}

fn dim_base(place: &Place) -> R<DimBase> {
    match place.base {
        PlaceBase::Local(s) => Ok(DimBase::Local(s)),
        PlaceBase::Global(s) => Ok(DimBase::Global(s)),
        PlaceBase::Superglobal(i) => Ok(DimBase::Superglobal(i)),
        PlaceBase::This => Err(CompileError::Unsupported("$this property write".into())),
        PlaceBase::StaticProp { .. } | PlaceBase::StaticPropDyn { .. } => {
            Err(CompileError::Unsupported("static property dim base".into()))
        }
        PlaceBase::ClassConst { .. } => {
            Err(CompileError::Unsupported("class constant dim base".into()))
        }
        PlaceBase::Value(_) => {
            Err(CompileError::Unsupported("call-result dim base".into()))
        }
        PlaceBase::VarDyn { .. } => Err(CompileError::Unsupported("variable-variable dim base".into())),
    }
}

/// ASCII-case-insensitive byte-string equality — PHP resolves function names
/// case-insensitively in ASCII (`STRLEN` == `strlen`).
fn ascii_eq_ignore_case(a: &[u8], b: &[u8]) -> bool {
    a.len() == b.len()
        && a.iter()
            .zip(b)
            .all(|(x, y)| x.eq_ignore_ascii_case(y))
}



/// HIR expression-variant name, for [`CompileError::Unsupported`].
fn expr_name(k: &ExprKind) -> String {
    let n = match k {
        ExprKind::Null => "Null",
        ExprKind::Bool(_) => "Bool",
        ExprKind::Int(_) => "Int",
        ExprKind::Float(_) => "Float",
        ExprKind::Str(_) => "Str",
        ExprKind::Const { .. } => "Const",
        ExprKind::Var(_) => "Var",
        ExprKind::AppendArg(_) => "AppendArg",
        ExprKind::VarDyn(_) => "VarDyn",
        ExprKind::VarDynAssign { .. } => "VarDynAssign",
        ExprKind::ClassConstDyn { .. } => "ClassConstDyn",
        ExprKind::StaticPropDyn { .. } => "StaticPropDyn",
        ExprKind::StaticPropDynAssign { .. } => "StaticPropDynAssign",
        ExprKind::GlobalVar(_) => "GlobalVar",
        ExprKind::Superglobal(_) => "Superglobal",
        ExprKind::GlobalsArray => "GlobalsArray",
        ExprKind::GlobalsDynAssign { .. } => "GlobalsDynAssign",
        ExprKind::Binary(..) => "Binary",
        ExprKind::And(..) => "And",
        ExprKind::Or(..) => "Or",
        ExprKind::Xor(..) => "Xor",
        ExprKind::Coalesce(..) => "Coalesce",
        ExprKind::Unary(..) => "Unary",
        ExprKind::Cast(..) => "Cast",
        ExprKind::Assign(..) => "Assign",
        ExprKind::AssignRef { .. } => "AssignRef",
        ExprKind::AssignRefCall { .. } => "AssignRefCall",
        ExprKind::AssignOp(..) => "AssignOp",
        ExprKind::AssignCoalesce(..) => "AssignCoalesce",
        ExprKind::IncDec { .. } => "IncDec",
        ExprKind::IncDecPlace { .. } => "IncDecPlace",
        ExprKind::Ternary { .. } => "Ternary",
        ExprKind::Call { .. } => "Call",
        ExprKind::Closure { .. } => "Closure",
        ExprKind::FirstClassCallable(_) => "FirstClassCallable",
        ExprKind::CallDynamic { .. } => "CallDynamic",
        ExprKind::Pipe { .. } => "Pipe",
        ExprKind::Spread(_) => "Spread",
        ExprKind::Array(_) => "Array",
        ExprKind::Index { .. } => "Index",
        ExprKind::ListAssign { .. } => "ListAssign",
        ExprKind::AssignPlace(..) => "AssignPlace",
        ExprKind::AssignOpPlace(..) => "AssignOpPlace",
        ExprKind::AssignCoalescePlace(..) => "AssignCoalescePlace",
        ExprKind::Isset(_) => "Isset",
        ExprKind::Empty(_) => "Empty",
        ExprKind::Suppress(_) => "Suppress",
        ExprKind::Print(_) => "Print",
        ExprKind::Exit(_) => "Exit",
        ExprKind::Clone(_) => "Clone",
        ExprKind::Eval(_) => "Eval",
        ExprKind::Include { .. } => "Include",
        ExprKind::Match { .. } => "Match",
        ExprKind::New { .. } => "New",
        ExprKind::NewAnonDeferred(_) => "NewAnonDeferred",
        ExprKind::MethodCall { .. } => "MethodCall",
        ExprKind::MethodCallDyn { .. } => "MethodCallDyn",
        ExprKind::PropGet { .. } => "PropGet",
        ExprKind::PropGetDyn { .. } => "PropGetDyn",
        ExprKind::This => "This",
        ExprKind::StaticCall { .. } => "StaticCall",
        ExprKind::StaticCallDyn { .. } => "StaticCallDyn",
        ExprKind::ParentHookCall { .. } => "ParentHookCall",
        ExprKind::ClassConst { .. } => "ClassConst",
        ExprKind::StaticProp { .. } => "StaticProp",
        ExprKind::StaticPropAssign { .. } => "StaticPropAssign",
        ExprKind::StaticPropIncDec { .. } => "StaticPropIncDec",
        ExprKind::InstanceOf { .. } => "InstanceOf",
        ExprKind::Throw(_) => "Throw",
        ExprKind::Yield { .. } => "Yield",
        ExprKind::YieldFrom(_) => "YieldFrom",
    };
    format!("expression {n}")
}
