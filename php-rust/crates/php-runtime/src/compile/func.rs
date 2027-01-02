//! Function/method/thunk compilation. Split from compile/mod.rs.

use super::*;

/// Whether `stmts` (one function's own body, nested blocks included) has a `try` statement.
fn contains_try(stmts: &[Stmt]) -> bool {
    stmts.iter().any(|s| match &s.kind {
        StmtKind::Try { .. } => true,
        StmtKind::Block(b)
        | StmtKind::While { body: b, .. }
        | StmtKind::DoWhile { body: b, .. }
        | StmtKind::For { body: b, .. }
        | StmtKind::Foreach { body: b, .. } => contains_try(b),
        StmtKind::If { then, elseifs, otherwise, .. } => {
            contains_try(then) || elseifs.iter().any(|(_, b)| contains_try(b)) || contains_try(otherwise)
        }
        StmtKind::Switch { cases, .. } => cases.iter().any(|c| contains_try(&c.body)),
        _ => false,
    })
}

/// Compile a user [`FnDecl`] into a [`Func`], resolving calls in its body against
/// the program context (for forward references and recursion). A free function
/// has no enclosing class (`cur_class = None`).
pub(super) fn compile_fndecl(fd: &FnDecl, ctx: &ProgramCtx, is_closure: bool) -> R<Func> {
    // A closure/arrow inherits its lexically enclosing class (recorded by the
    // lowerer) so `new self` and visibility still know the lexical class; but a
    // closure's `self::`/`parent::` *ops* compile to run-time scope targets
    // (`is_closure`), because `Closure::bind` can rebind the scope afterwards.
    // Free functions carry no defining class → `cur_class = None`.
    let cur_class = fd
        .defining_class
        .as_ref()
        .and_then(|n| ctx.class_index.get(&n.to_ascii_lowercase()).copied());
    compile_body(
        &fd.name,
        &fd.file,
        &fd.body,
        fd.slots.len() as u32,
        &fd.params,
        &fd.slots,
        fd.by_ref,
        fd.is_generator,
        fd.ret_hint.clone(),
        fd.line,
        ctx,
        cur_class,
        is_closure,
        false,
        fd.closure_shift,
    )
    .map(|mut f| {
        f.attributes = compile_attrs(&fd.attributes, ctx, cur_class);
        mark_deprecated(&mut f);
        f.ret_reflect_type = fd.ret_reflect_type.clone();
        f.doc = fd.doc.clone();
        f.end_line = fd.end_line; ret_none_line(&mut f);
        f
    })
}

/// S-195: a function carrying `#[\Deprecated]` is never a simple call, so every
/// entry goes through `Vm::enter_callee`, which raises the notice.
pub(super) fn mark_deprecated(f: &mut Func) {
    let n = |a: &crate::bytecode::CompiledAttribute, w: &[u8]| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(w);
    if f.attributes.iter().any(|a| n(a, b"Deprecated") || n(a, b"NoDiscard")) {
        (f.simple_call, f.hints_only) = (false, false);
    }
}

/// The implicit "none returned" (`__ret_none`) is reported at the closing brace, like Zend.
pub(super) fn ret_none_line(f: &mut Func) {
    // A `never` function that runs off its end (S-195 lot 17): its implicit return is the refusal.
    let n = f.ops.len();
    if n >= 2 && matches!(&f.ret_reflect_type, Some(crate::hir::ReflectType::Single(t, _)) if &t.name[..] == b"never" || (&t.name[..] == b"mixed" && !f.is_generator && !f.by_ref)) && matches!(f.ops[n - 2], Op::PushConst(_)) && matches!(f.ops[n - 1], Op::Ret) {
        f.ops[n - 2] = Op::CallHostBuiltin { name: b"__ret_none"[..].into(), argc: 0 };
        if f.lines[n - 2] == 0 { f.lines[n - 2] = f.line; }
    }
    let at = f.ops.iter().rposition(|op| matches!(op, Op::CallHostBuiltin { name, .. } if &name[..] == b"__ret_none"));
    if let (Some(i), true) = (at, f.end_line != 0) { f.lines[i] = f.end_line; }
}

/// Compile one body (the script's, a function's, or a method's) into a [`Func`].
/// `cur_class` is the enclosing class id for a method body (so `self`/`parent`
/// resolve at compile time), `None` for the script body and free functions.
#[allow(clippy::too_many_arguments)]
pub(super) fn compile_body(
    name: &[u8],
    file: &[u8],
    body: &[Stmt],
    n_locals: u32,
    params: &[Param],
    slot_names: &[Box<[u8]>],
    by_ref: bool,
    is_generator: bool,
    ret_hint: Option<TypeHint>,
    def_line: Line,
    ctx: &ProgramCtx,
    cur_class: Option<ClassId>,
    closure_scope: bool,
    is_main: bool,
    closure_shift: i32,
) -> R<Func> {
    let n_params = params.len() as u32;
    let no_this = super::assign::STATIC_BODY.take(); let mut c = FnCompiler::new(ctx, n_locals, cur_class, is_main, slot_names); c.static_shift = super::assign::STATIC_SHIFT.take();
    c.returns_ref = by_ref; c.gen_ref = by_ref && is_generator; c.ref_typed = by_ref && !is_generator && ret_hint.is_some(); c.val_typed = !by_ref && !is_generator && ret_hint.is_some();
    c.closure_scope = closure_scope || (is_main && cur_class.is_none()); // (lot 40) a unit's own code: the scope is the includer's, known when it runs
    c.closure_shift = closure_shift; c.engine = file == b"prelude";
    // Default-parameter prologue (PAR): fill any omitted optional parameter with
    // its default before the body runs. Runs in the callee frame, so a default
    // may reference earlier parameters.
    c.param_prologue(params, file == b"prelude" && !is_main && !name.starts_with(b"{closure") && !params.iter().any(|p| p.variadic))?;
    if matches!(c.ops.first(), Some(Op::CheckArity { .. })) { c.lines[0] = def_line; } // S-194 C3a: an ArgumentCountError reports the declaration line, like PHP
    let nt = c.ops.len(); if no_this { c.emit(Op::CallHostBuiltin { name: b"__no_this"[..].into(), argc: 0 }); c.emit(Op::Pop); } // (S-195 lot 45) a static method has no $this
    if contains_try(body) {
        // S-195: the entry delivery point of a function with a `try` — a PAIR of `Nop`s (`Vm::diag_point`).
        c.emit(Op::Nop);
        c.emit(Op::Nop);
    }
    c.block(body)?; if no_this { let l = c.lines.get(nt + 2).copied().filter(|l| *l != 0).unwrap_or(def_line); (c.lines[nt], c.lines[nt + 1]) = (l, l); } // (entry diagnostics keep their line)
    c.resolve_gotos()?;
    // A body that runs off the end returns NULL (PHP's implicit return) — with a declared type: "none returned".
    if ret_hint.is_some() && !is_generator { let at = c.emit(Op::CallHostBuiltin { name: b"__ret_none"[..].into(), argc: 0 }) as usize; if c.lines[at] == 0 { c.lines[at] = def_line; } }
    let null = c.konst(Const::Null);
    if by_ref && !is_generator && !is_main { // (lot 40) running off the end of a `function &f()` returns no variable: the notice of RETURN_BY_REF
        let k = c.konst(Const::Str(php_types::PhpStr::new(&b"Only variable references should be returned by reference"[..])));
        let at = c.emit(Op::EmitNotice(k)) as usize;
        if c.lines[at] == 0 { c.lines[at] = def_line; }
    }
    c.emit(Op::PushConst(null));
    c.emit(Op::Ret);
    // In-place jump threading (WP-34) — every target is final here (blocks
    // compiled, gotos resolved). Skipped for a body with exception regions:
    // `Ret` can raise (return-hint coercion) and the raise site's ip selects
    // the protecting region, so moving a `Ret` into a `try` range could
    // change which handler sees it.
    if c.exc_regions.is_empty() {
        thread_jumps(&mut c.ops, &c.lines);
    }
    let asks_self = c.ops.iter().any(|op| matches!(op, Op::ClosureStatic { method, .. } if method.eq_ignore_ascii_case(b"getCurrent"))); // (the one-argument callback path does not hold the closure)
    let mut f = Func {
        name: name.into(),
        file: file.into(),
        // Set by `compile_fndecl` (compile_body only sees the pieces).
        doc: None,
        ops: c.ops,
        lines: c.lines,
        consts: c.consts,
        static_vars: c.static_vars,
        // Named locals plus the high-water mark of compiler temporaries.
        n_slots: n_locals + c.n_temps_max,
        // Register temps (Leva B): none until the reg_lower pass emits
        // register forms (stage 2+).
        max_temps: 0,
        n_params,
        slot_names: slot_names.to_vec().into_boxed_slice(),
        // WP-65: 0 everywhere; the elided-unit `{main}` is rewritten by
        // `compile_program_impl` (slot_names ceded to the VM seed table).
        seed_slots: 0,
        // Parameter names / required-ness for run-time named-argument binding (A):
        // a param's name is its slot's name (`params[i].slot == i`).
        param_names: params
            .iter()
            .map(|p| slot_names[p.slot as usize].clone())
            .collect(),
        param_required: {
            let n = params.iter().rposition(|p| p.default.is_none() && !p.variadic).map_or(0, |i| i + 1); // S-195: up to the last default-less one
            (0..params.len()).map(|i| i < n).collect()
        },
        param_by_ref: params.iter().map(|p| p.by_ref).collect(),
        param_hints: params.iter().map(|p| p.hint.clone()).collect(),
        has_hints: params.iter().any(|p| p.hint.is_some()),
        simple_call: !params.iter().any(|p| p.hint.is_some() || p.by_ref || p.variadic)
            && !is_generator && !asks_self,
        hints_only: params.iter().any(|p| p.hint.is_some()) && !params.iter().any(|p| p.by_ref || p.variadic) && !is_generator,
        asks_self,
        // Default-value thunks for `ReflectionParameter::getDefaultValue()` (run in
        // this body's class context). A required/variadic param, or a default that
        // does not compile, has `None`.
        param_defaults: params
            .iter()
            .map(|p| {
                p.default
                    .as_ref()
                    .filter(|_| !p.variadic)
                    .and_then(|e| compile_default_thunk(e, ctx, cur_class))
                    .map(|f| Func { doc: p.default_text.clone(), ..f }) // (lot 95: its text)
            })
            .collect(),
        // Constant-reference name of each default (for isDefaultValueConstant).
        param_default_const: params
            .iter()
            .map(|p| p.default.as_ref().filter(|_| !p.variadic).and_then(default_const_name))
            .collect(),
        param_promoted: params.iter().map(|p| p.promoted).collect(),
        // Per-parameter `#[Attr]` thunks for `ReflectionParameter::getAttributes()`,
        // compiled in this body's class context (so a `self::C` argument resolves).
        param_attributes: params
            .iter()
            .map(|p| compile_attrs(&p.attributes, ctx, cur_class))
            .collect(),
        // Composite (union/intersection) reflection types; the return one is set by
        // `compile_fndecl` (compile_body only sees a `TypeHint` return).
        param_reflect_types: params.iter().map(|p| p.reflect_type.clone()).collect(),
        ret_reflect_type: None,
        ret_shape: Func::ret_shape_of(&ret_hint, by_ref, is_generator),
        ret_hint,
        variadic_slot: params.iter().find(|p| p.variadic).map(|p| p.slot),
        by_ref,
        is_generator,
        line: def_line,
        end_line: 0,
        attributes: Vec::new(),
        exc_table: c.exc_regions,
    };
    // Register-lowering pass (Leva B, doc/plans-archive/REGISTER_BYTECODE_PLAN.md §5).
    // S-100: il modo è un INPUT del funnel (ctx.reg_lower), stampato una sola
    // volta dall'entry di produzione da `reg_lower::enabled()` (contratto
    // value-parsed di PHPR_REG_LOWER); i test di emissione lo passano
    // esplicito nei due valori via `compile_program_with_mode`.
    if ctx.reg_lower {
        super::reg_lower::lower_func(&mut f);
        if super::reg_slice::mode() & 2 != 0 {
            super::reg_slice::lower_calls(&mut f); // S-195 register slice, form C
        }
    }
    Ok(f)
}

/// In-place jump threading (WP-34, bigram Jump→Ret 29M/run): a `Jump` whose
/// target is another `Jump` retargets to the chain's final destination, and a
/// `Jump` landing on `Ret` BECOMES that `Ret` (ternary/`&&`/`??` in return
/// position). Strictly in-place — no op is inserted or removed, so no address
/// shifts (the WP-32 "never peephole" lesson stands). Conditional jumps and
/// the fused compare families only collapse Jump chains. The `Ret`
/// replacement additionally requires the jump and the `Ret` to carry the SAME
/// source line: `Ret` can raise (return-hint coercion) and the faulting op's
/// line feeds `getLine()` — trace parity over the last dispatch saved.
fn thread_jumps(ops: &mut [Op], lines: &[Line]) {
    /// Follow a chain of unconditional `Jump`s to its final landing address
    /// (bounded: a self-jump — `while(true);` — or a jump cycle stops it).
    /// An out-of-range target (`Addr::MAX` on a DEAD, never-executed jump —
    /// e.g. the unreachable fallthrough jump after a `goto`) is terminal:
    /// returned unchanged, never followed.
    fn final_target(ops: &[Op], mut a: Addr) -> Addr {
        let mut hops = 0u32;
        while let Some(Op::Jump(next)) = ops.get(a as usize) {
            if *next == a || hops > 64 {
                break;
            }
            a = *next;
            hops += 1;
        }
        a
    }
    for i in 0..ops.len() {
        let new = match &ops[i] {
            Op::Jump(a) => {
                let t = final_target(ops, *a);
                if matches!(ops.get(t as usize), Some(Op::Ret)) && lines[t as usize] == lines[i] {
                    Some(Op::Ret)
                } else if t != *a {
                    Some(Op::Jump(t))
                } else {
                    None
                }
            }
            Op::JumpIfFalse(a) => {
                let t = final_target(ops, *a);
                (t != *a).then_some(Op::JumpIfFalse(t))
            }
            Op::JumpIfTrue(a) => {
                let t = final_target(ops, *a);
                (t != *a).then_some(Op::JumpIfTrue(t))
            }
            Op::JumpIfNull(a) => {
                let t = final_target(ops, *a);
                (t != *a).then_some(Op::JumpIfNull(t))
            }
            Op::JumpIfNotNull(a) => {
                let t = final_target(ops, *a);
                (t != *a).then_some(Op::JumpIfNotNull(t))
            }
            Op::CmpJmp { op, addr, when } => {
                let t = final_target(ops, *addr);
                (t != *addr).then_some(Op::CmpJmp { op: *op, addr: t, when: *when })
            }
            Op::CmpJmpConst { op, cidx, addr, when, const_lhs } => {
                let t = final_target(ops, *addr);
                (t != *addr).then_some(Op::CmpJmpConst {
                    op: *op,
                    cidx: *cidx,
                    addr: t,
                    when: *when,
                    const_lhs: *const_lhs,
                })
            }
            _ => None,
        };
        if let Some(n) = new {
            ops[i] = n;
        }
    }
}

/// A placeholder body for a function that could not be compiled yet: it raises
/// a fatal naming the gap if (and only if) the function is actually called. Its
/// slot/param counts mirror the real declaration so the call ABI stays valid.
pub(super) fn stub_func(fd: &FnDecl, err: &CompileError) -> Func {
    let msg = format!(
        "VM: call to `{}` — {}",
        String::from_utf8_lossy(&fd.name),
        err
    );
    Func {
        name: fd.name.clone(),
        file: fd.file.clone(),
        doc: fd.doc.clone(),
        // S-195: the arity guard first, as in a compiled body: a named hole parked by the binder is raised by it.
        ops: match fd.params.iter().rposition(|p| p.default.is_none() && !p.variadic).map_or(0, |i| i + 1) as u32 {
            0 => vec![Op::Fatal(0)],
            required => vec![Op::CheckArity { required, exactly: required as usize == fd.params.iter().filter(|p| !p.variadic).count() }, Op::Fatal(0)],
        },
        lines: vec![fd.line, fd.line],
        consts: vec![Const::Str(php_types::PhpStr::new(msg.into_bytes()))],
        static_vars: Vec::new(),
        slot_names: fd.slots.to_vec().into_boxed_slice(),
        seed_slots: 0,
        n_slots: fd.slots.len() as u32,
        max_temps: 0,
        n_params: fd.params.len() as u32,
        param_names: fd
            .params
            .iter()
            .map(|p| fd.slots[p.slot as usize].clone())
            .collect(),
        param_required: {
            let n = fd.params.iter().rposition(|p| p.default.is_none() && !p.variadic).map_or(0, |i| i + 1);
            (0..fd.params.len()).map(|i| i < n).collect()
        },
        param_by_ref: fd.params.iter().map(|p| p.by_ref).collect(),
        param_hints: fd.params.iter().map(|p| p.hint.clone()).collect(),
        has_hints: fd.params.iter().any(|p| p.hint.is_some()),
        simple_call: !fd.params.iter().any(|p| p.hint.is_some() || p.by_ref || p.variadic)
            && !fd.is_generator,
        hints_only: fd.params.iter().any(|p| p.hint.is_some()) && !fd.params.iter().any(|p| p.by_ref || p.variadic) && !fd.is_generator,
        asks_self: false,
        param_defaults: fd.params.iter().map(|_| None).collect(),
        param_default_const: fd.params.iter().map(|_| None).collect(),
        param_promoted: fd.params.iter().map(|_| false).collect(),
        param_attributes: fd.params.iter().map(|_| Vec::new()).collect(),
        param_reflect_types: fd.params.iter().map(|p| p.reflect_type.clone()).collect(),
        ret_reflect_type: fd.ret_reflect_type.clone(),
        ret_shape: Func::ret_shape_of(&fd.ret_hint, fd.by_ref, fd.is_generator),
        ret_hint: fd.ret_hint.clone(),
        variadic_slot: fd.params.iter().find(|p| p.variadic).map(|p| p.slot),
        by_ref: fd.by_ref,
        is_generator: fd.is_generator,
        line: fd.line,
        end_line: 0,
        attributes: Vec::new(),
        exc_table: Vec::new(),
    }
}

/// The `uninitialized(T)` display for a declared type only the reflection-side
/// record models (`mixed`, unions, intersections — the enforced [`TypeHint`]
/// covers the rest).
pub(super) fn reflect_type_display(rt: &crate::hir::ReflectType) -> Vec<u8> {
    use crate::hir::ReflectType;
    let join = |ms: &[crate::hir::ReflectNamed], sep: u8| -> Vec<u8> {
        let mut out = Vec::new();
        for (i, m) in ms.iter().enumerate() {
            if i > 0 {
                out.push(sep);
            }
            out.extend_from_slice(&m.name);
        }
        out
    };
    match rt {
        ReflectType::Single(n, _) => n.name.to_vec(),
        ReflectType::Union(ms) => join(ms, b'|'),
        ReflectType::Intersection(ms) => join(ms, b'&'),
    }
}

/// Compile one property-hook body (step 50) to a [`Func`], in its class's context
/// (so `self::`/`$this` resolve). Mirrors the method-body path; a hook that does
/// not compile becomes a fatal stub, like a method.
pub(super) fn compile_hook(fd: &crate::hir::FnDecl, ctx: &ProgramCtx, cid: ClassId) -> Func {
    // (lot 53) a hook carrying `#[\Deprecated]` says so itself: the hidden `__hook_dep()` opens its body.
    let dep = fd.attributes.iter().any(|a| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated"));
    let announced = dep.then(|| {
        let call = crate::hir::ExprKind::Call { name: b"__hook_dep"[..].into(), fallback: None, args: Vec::new(), named: Vec::new() };
        let mut d = fd.clone();
        d.body.insert(0, crate::hir::Stmt { line: fd.line, kind: crate::hir::StmtKind::Expr(crate::hir::Expr { line: fd.line, kind: call }) });
        d
    });
    let mut f = compile_hook_body(announced.as_ref().unwrap_or(fd), ctx, cid);
    (f.attributes, f.end_line) = (compile_attrs(&fd.attributes, ctx, Some(cid)), fd.end_line); // (lot 52) Reflection reads them
    f
}
fn compile_hook_body(fd: &crate::hir::FnDecl, ctx: &ProgramCtx, cid: ClassId) -> Func {
    compile_body(
        &fd.name,
        &fd.file,
        &fd.body,
        fd.slots.len() as u32,
        &fd.params,
        &fd.slots,
        fd.by_ref,
        fd.is_generator,
        fd.ret_hint.clone(),
        fd.line,
        ctx,
        Some(cid),
        false,
        false,
        fd.closure_shift,
    )
    .unwrap_or_else(|e| stub_func(fd, &e))
}

/// Compile the prop-init thunk: for each non-constant property default, `This;
/// <expr>; PropSet{name}; Pop`, ending `PushConst(null); Ret`. Run with `$this` =
/// the new object (see [`Op::InitProps`]); compiled in the class's own context so
/// a `self::CONST` default resolves.
pub(super) fn compile_prop_init(items: &[(Box<[u8]>, &Expr, ClassId)], ctx: &ProgramCtx, cid: ClassId) -> R<Func> {
    let mut c = FnCompiler::new(ctx, 0, Some(cid), false, &[]);
    c.cexpr = true;
    for (name, expr, decl) in items {
        c.cur_class = Some(*decl); // (lot 44: an inherited default keeps the `self` of the class that wrote it)
        c.emit(Op::This);
        c.expr(expr)?;
        c.emit(Op::PropSet { name: name.clone().into(), ic: PropIc::default() });
        c.emit(Op::Pop); // PropSet leaves the assigned value; discard it
    }
    let null = c.konst(Const::Null);
    c.emit(Op::PushConst(null));
    c.emit(Op::Ret);
    Ok(Func {
        name: Box::from(&b"{prop-init}"[..]),
        file: Box::default(),
        doc: None,
        ops: c.ops,
        lines: c.lines,
        consts: c.consts,
        static_vars: Vec::new(),
        n_slots: c.n_temps_max,
        max_temps: 0,
        n_params: 0,
        slot_names: Box::default(),
        seed_slots: 0,
        param_names: Box::default(),
        param_required: Box::default(),
        param_by_ref: Box::default(),
        param_hints: Box::default(),
        has_hints: false,
        simple_call: true,
        hints_only: false,
        asks_self: false,
        param_defaults: Box::default(),
        param_default_const: Box::default(),
        param_promoted: Box::default(),
        param_attributes: Box::default(),
        param_reflect_types: Box::default(),
        ret_reflect_type: None,
        ret_shape: 0,
        ret_hint: None,
        variadic_slot: None,
        by_ref: false,
        is_generator: false,
        line: 0,
        end_line: 0,
        attributes: Vec::new(),
        exc_table: c.exc_regions,
    })
}

/// Compile a parameter default expression into a value thunk (`<expr>; Ret`) run
/// in the function's class context (`cur_class`, `None` for a free function so
/// `self::` is unavailable — as it is in PHP). Returns `None` if the expression
/// does not compile, so the parameter simply reports no available default rather
/// than failing the whole class. Used only by reflection, never the call ABI.
pub(super) fn compile_default_thunk(value: &Expr, ctx: &ProgramCtx, cur_class: Option<ClassId>) -> Option<Func> {
    let mut c = FnCompiler::new(ctx, 0, cur_class, false, &[]);
    c.expr(value).ok()?;
    c.emit(Op::Ret);
    Some(Func {
        name: Box::default(),
        file: Box::default(),
        doc: None,
        ops: c.ops,
        lines: c.lines,
        consts: c.consts,
        static_vars: Vec::new(),
        n_slots: c.n_temps_max,
        max_temps: 0,
        n_params: 0,
        slot_names: Box::default(),
        seed_slots: 0,
        param_names: Box::default(),
        param_required: Box::default(),
        param_by_ref: Box::default(),
        param_hints: Box::default(),
        has_hints: false,
        simple_call: true,
        hints_only: false,
        asks_self: false,
        param_defaults: Box::default(),
        param_default_const: Box::default(),
        param_promoted: Box::default(),
        param_attributes: Box::default(),
        param_reflect_types: Box::default(),
        ret_reflect_type: None,
        ret_shape: 0,
        ret_hint: None,
        variadic_slot: None,
        by_ref: false,
        is_generator: false,
        line: 0,
        end_line: 0,
        attributes: Vec::new(),
        exc_table: Vec::new(),
    })
}

/// Compile a class-constant value expression into a thunk [`Func`] (`<expr>; Ret`)
/// evaluated in `decl_class`'s context (so a `self::OTHER` inside resolves).
pub(super) fn compile_const_thunk(name: &[u8], value: &Expr, ctx: &ProgramCtx, decl_class: ClassId) -> R<Func> {
    let mut c = FnCompiler::new(ctx, 0, Some(decl_class), false, &[]);
    c.in_const = true;
    c.cexpr = true;
    c.expr(value)?;
    c.emit(Op::Ret);
    Ok(Func {
        name: name.into(),
        file: Box::default(),
        doc: None,
        ops: c.ops,
        lines: c.lines,
        consts: c.consts,
        static_vars: Vec::new(),
        n_slots: c.n_temps_max,
        max_temps: 0,
        n_params: 0,
        slot_names: Box::default(),
        seed_slots: 0,
        param_names: Box::default(),
        param_required: Box::default(),
        param_by_ref: Box::default(),
        param_hints: Box::default(),
        has_hints: false,
        simple_call: true,
        hints_only: false,
        asks_self: false,
        param_defaults: Box::default(),
        param_default_const: Box::default(),
        param_promoted: Box::default(),
        param_attributes: Box::default(),
        param_reflect_types: Box::default(),
        ret_reflect_type: None,
        ret_shape: 0,
        ret_hint: None,
        variadic_slot: None,
        by_ref: false,
        is_generator: false,
        line: 0,
        end_line: 0,
        attributes: Vec::new(),
        exc_table: c.exc_regions,
    })
}

/// Compile a slice of HIR attributes into runtime [`CompiledAttribute`]s (the
/// two-thunk `new`/`args` scheme), in `cur_class`'s context so a `self::CONST`
/// in a method-attribute argument resolves. Shared by the function / method
/// class / property attribute reflection paths.
pub(super) fn compile_attrs(
    attrs: &[crate::hir::HirAttribute],
    ctx: &ProgramCtx,
    cur_class: Option<ClassId>,
) -> Vec<CompiledAttribute> {
    let decl = cur_class.unwrap_or(0);
    attrs
        .iter()
        .map(|a| {
            let new_thunk = compile_const_thunk(&a.name, &a.new_expr, ctx, decl)
                .unwrap_or_else(|e| const_stub(&a.name, &e));
            let mut args_thunk = compile_const_thunk(&a.name, &a.args_expr, ctx, decl)
                .unwrap_or_else(|e| const_stub(&a.name, &e));
            args_thunk.doc = a.args_text.clone(); // (lot 95)
            CompiledAttribute { name: a.name.clone(), new_thunk, args_thunk }
        })
        .collect()
}

/// A placeholder thunk for a constant whose value couldn't be compiled: fatals
/// (naming the gap) only if the constant is read.
pub(super) fn const_stub(name: &[u8], err: &CompileError) -> Func {
    let msg = format!("VM: constant `{}` — {}", String::from_utf8_lossy(name), err);
    Func {
        name: name.into(),
        file: Box::default(),
        doc: None,
        ops: vec![Op::Fatal(0)],
        lines: vec![0],
        consts: vec![Const::Str(php_types::PhpStr::new(msg.into_bytes()))],
        static_vars: Vec::new(),
        n_slots: 0,
        max_temps: 0,
        n_params: 0,
        slot_names: Box::default(),
        seed_slots: 0,
        param_names: Box::default(),
        param_required: Box::default(),
        param_by_ref: Box::default(),
        param_hints: Box::default(),
        has_hints: false,
        simple_call: true,
        hints_only: false,
        asks_self: false,
        param_defaults: Box::default(),
        param_default_const: Box::default(),
        param_promoted: Box::default(),
        param_attributes: Box::default(),
        param_reflect_types: Box::default(),
        ret_reflect_type: None,
        ret_shape: 0,
        ret_hint: None,
        variadic_slot: None,
        by_ref: false,
        is_generator: false,
        line: 0,
        end_line: 0,
        attributes: Vec::new(),
        exc_table: Vec::new(),
    }
}
