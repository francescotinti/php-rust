//! VM calls logic, extracted from vm/mod.rs (no semantic change).
use super::*;

/// Invoke a by-reference-first builtin, handing it `&mut Zval` for the slot cell
/// (following a `Zval::Ref` so the write lands in the shared target).
pub(super) fn builtin_ref_call(
    f: BuiltinRefFn,
    cell: &mut Zval,
    rest: &[Zval],
    out: &mut Vec<u8>,
    diags: &mut Diags,
    stringify: &std::collections::HashMap<u32, php_types::ZStr>,
) -> Result<Zval, PhpError> {
    // The ref-first family (sort/array_push/…) never writes to a stdout
    // stream, so its ob-bypass sink is a discarded local.
    let mut direct = Vec::new();
    let empty_debug = std::collections::HashMap::new();
    let mut ctx = Ctx {
        out,
        diags,
        direct_out: &mut direct,
        debug_info: &empty_debug,
        stringify,
    };
    let mark = ctx.diags.len();
    let r = if let Zval::Ref(rc) = cell {
        // The value leaves its cell for the call: an element that is a reference to the same variable
        // (`$a[] =& $a; sort($a)`) is read while the builtin works, and the cell must not be held.
        let mut v = std::mem::replace(&mut *rc.borrow_mut(), Zval::Null);
        let r = f(&mut v, rest, &mut ctx);
        *rc.borrow_mut() = v;
        r
    } else {
        f(cell, rest, &mut ctx)
    };
    match super::diag_points::unstringable(diags, mark) {
        Some(e) if !matches!(cell.deref_clone(), Zval::Array(a) if a.len() < 2) => Err(e), // (a lone element is never compared)
        _ => r,
    }
}

/// The value (non-ref) builtins that *unconditionally* string-coerce their
/// string parameters (all of them route through `string::str_at`): the VM
/// precomputes `__toString` for their Stringable object arguments before
/// dispatch so the pure builtin sees the coerced string. Every function here
/// takes only string/scalar parameters, so precomputing all object arguments is
/// safe (an object only ever lands on a string parameter). Introspection and
/// int/array builtins are intentionally excluded — no `__toString` runs for them.
pub(super) fn value_builtin_string_coerces(name: &[u8]) -> bool {
    matches!(
        name,
        // `strval` IS the coercion (symfony's array_map('strval', $cookies));
        // `explode` takes only string/int parameters, so a Stringable subject
        // (`explode("\r\n", $response)` on a Response) converts here too.
        b"strval"
            | b"explode"
            // Pure string-parameter family: PHP's ZPP coerces a Stringable
            // argument for every `string` parameter (wp-cli feeds a
            // DirectoryIterator to `substr($filename, -4)`).
            | b"substr"
            | b"strlen"
            | b"strtolower"
            | b"strtoupper"
            | b"ucfirst"
            | b"lcfirst"
            | b"ucwords"
            | b"trim"
            | b"ltrim"
            | b"rtrim"
            | b"strrev"
            | b"str_pad"
            | b"str_repeat"
            | b"strpos"
            | b"strrpos"
            | b"stripos"
            | b"strripos"
            | b"strstr"
            | b"stristr"
            | b"strrchr"
            | b"str_split"
            | b"md5"
            | b"sha1"
            | b"crc32"
            | b"urlencode"
            | b"rawurlencode"
            | b"urldecode"
            | b"rawurldecode"
            | b"base64_encode"
            | b"str_contains"
            | b"str_starts_with"
            | b"str_ends_with"
            | b"substr_count"
            | b"substr_compare"
            | b"substr_replace"
            // Comparison family: every parameter is a string, PHP's ZPP
            // coerces a Stringable (they already read via ctx.to_zstr).
            | b"strcmp"
            | b"strcasecmp"
            | b"strncmp"
            | b"strncasecmp"
            | b"strnatcmp"
            | b"strnatcasecmp"
            | b"similar_text"
            | b"bin2hex"
            | b"hex2bin"
            | b"addslashes"
            | b"addcslashes"
            | b"stripslashes"
            | b"stripcslashes"
            | b"str_increment"
            | b"str_decrement"
            | b"count_chars"
            | b"str_word_count"
            | b"nl2br"
            | b"wordwrap"
            | b"strtr"
            | b"chunk_split"
            | b"strip_tags"
            | b"quotemeta"
            | b"levenshtein"
            | b"htmlspecialchars"
            | b"htmlentities"
            | b"htmlspecialchars_decode"
            | b"html_entity_decode"
            // Filesystem path family: every parameter is a path/scalar (plus
            // at most a resource context), and PHP coerces a Stringable there
            // (`rename($from, new SplFileInfo($to))` — symfony File::move).
            | b"rename"
            | b"copy"
            | b"unlink"
            | b"file_exists"
            | b"is_file"
            | b"is_dir"
            | b"is_link"
            | b"is_readable"
            | b"is_writable"
            | b"is_writeable"
            | b"is_executable"
            | b"is_uploaded_file"
            | b"mkdir"
            | b"rmdir"
            | b"touch"
            | b"chmod"
            | b"filesize"
            | b"filemtime"
            | b"filectime"
            | b"fileatime"
            | b"fileperms"
            | b"filetype"
            | b"realpath"
            | b"basename"
            | b"dirname"
            | b"pathinfo"
            | b"readlink"
            | b"tempnam"
            | b"file_get_contents"
            | b"file"
            | b"stat"
            | b"lstat"
    )
}

/// Value builtins that string-coerce not only their direct string arguments but
/// also the *elements* of their array arguments (`str_replace` accepts array
/// search/replace/subject). Their `__toString` precompute recurses into arrays.
/// Excludes `sprintf`/`printf`, which coerce per format specifier (`%s` calls
/// `__toString`, `%d` does not), so an eager precompute there would run
/// `__toString` spuriously. (`implode`/`join` are host builtins with their own
/// VM-aware coercion, so they are handled in `ho_implode`, not here.)
pub(super) fn value_builtin_string_coerces_deep(name: &[u8], args: &[Zval]) -> bool {
    match name {
        b"str_replace" | b"str_ireplace" => true,
        // `array_unique` compares element string representations under its
        // default SORT_STRING flag (PHPUnit dedupes ExecutionOrderDependency
        // objects this way), so Stringable elements need the precompute. The
        // string-coercing flags: SORT_STRING (2), SORT_LOCALE_STRING (5),
        // either | SORT_FLAG_CASE (8). SORT_REGULAR/SORT_NUMERIC never call
        // `__toString`, so the eager precompute must not run for them.
        b"array_unique" if matches!(args.first().map(Zval::deref_clone), Some(Zval::Array(a)) if a.len() < 2) => false, b"array_unique" => match args.get(1).map(Zval::deref_clone) {
            None | Some(Zval::Undef) => true,
            Some(Zval::Long(f)) => matches!(f, 2 | 5 | 6 | 10 | 13 | 14),
            Some(_) => true,
        },
        _ => false,
    }
}

/// The by-ref-first builtins that *unconditionally* string-coerce every element
/// of their target array (natural-order sorts): the VM precomputes `__toString`
/// for their Stringable elements before dispatch. The value sorts do under a string
/// flag only ([`ref_stringify_roots`]): `SORT_REGULAR` compares objects structurally.
pub(super) fn ref_builtin_string_coerces(name: &[u8]) -> bool {
    matches!(name, b"natsort" | b"natcasesort" | b"sort" | b"rsort" | b"asort" | b"arsort")
}

pub(super) use super::diag_points::ref_stringify_roots;

/// §3.19-bis (S-127): the by-ref-out PROCESS builtins that also resolve as
/// dynamic string callables — `(canonical, by-ref positions (index, name))`.
/// `popen` stays absent (correct-or-absent: no pipe resource yet).
pub(super) fn host_builtin_out_dynamic(
    name: &[u8],
) -> Option<(&'static [u8], &'static [(usize, &'static [u8])])> {
    const T: &[(&[u8], &[(usize, &[u8])])] = &[
        (b"exec", &[(1, b"output"), (2, b"result_code")]),
        (b"system", &[(1, b"result_code")]),
        (b"passthru", &[(1, b"result_code")]),
        (b"proc_open", &[(2, b"pipes")]),
    ];
    T.iter().find(|(n, _)| name.eq_ignore_ascii_case(n)).map(|&(n, p)| (n, p))
}

/// The fatal a call raises when a name isn't a callable VM builtin (defensive:
/// the compiler already filters these, so this is a safety net).
pub(super) fn undefined_builtin(name: &[u8]) -> PhpError {
    log_missing_builtin(name);
    PhpError::Error(format!(
        "Call to undefined function {}()",
        String::from_utf8_lossy(name)
    ))
}

/// Coverage-audit aid: when the `PHPR_LOG_MISSING` env var names a file, append
/// each called-but-undefined function name to it (one per line). A framework run
/// then lists exactly which builtins it reached that phpr does not implement —
/// prioritizing stdlib work by real use. A no-op when the var is unset.
pub(super) fn log_missing_builtin(name: &[u8]) {
    if let Ok(path) = std::env::var("PHPR_LOG_MISSING") {
        use std::io::Write;
        if let Ok(mut f) = std::fs::OpenOptions::new().create(true).append(true).open(&path) {
            let _ = writeln!(f, "{}", String::from_utf8_lossy(name));
        }
    }
}

/// Flatten a runtime argument array into positional values for a spread call
/// (`...$arr` feeding a dynamic-dispatch call, Session A): keys are dropped and
/// each value deref-cloned. A non-array yields no arguments. Shared by the
/// `…Args` call opcodes and [`Op::CallArgs`].
/// Convert an engine constant's literal HIR value ([`crate::lower::resolve_constant`])
/// to a [`Zval`] for `constant()` (B3); `None` for a non-scalar form.
pub(super) fn const_literal_to_zval(kind: crate::hir::ExprKind) -> Option<Zval> {
    use crate::hir::ExprKind;
    Some(match kind {
        ExprKind::Null => Zval::Null,
        ExprKind::Bool(b) => Zval::Bool(b),
        ExprKind::Int(i) => Zval::Long(i),
        ExprKind::Float(f) => Zval::Double(f),
        ExprKind::Str(b) => Zval::Str(PhpStr::new(b.into_vec())),
        _ => return None,
    })
}

pub(super) fn args_from_array_value(v: Zval) -> Vec<Zval> {
    match v.deref_clone() {
        Zval::Array(a) => a.iter().map(|(_, v)| v.deref_clone()).collect(),
        _ => Vec::new(),
    }
}

/// Split a runtime argument array into positional (int-keyed, in order) and
/// **named** (string-keyed) arguments, mirroring how PHP treats a spread of a
/// string-keyed array (8.1) and how the compiler encodes `new C(named: …)` for
/// a class resolved only at run time: positional values ride on integer keys,
/// named values on their parameter-name string keys. A non-array yields nothing.
pub(super) fn split_args_from_array_value(v: Zval) -> (Vec<Zval>, Vec<(Box<[u8]>, Zval)>) {
    match v.deref_clone() {
        Zval::Array(a) => {
            let mut positional = Vec::new();
            let mut named = Vec::new();
            for (k, v) in a.iter() {
                // A reference element stays a live reference (Zend passes it
                // by-ref when the parameter is by-ref; the frame binder decays
                // it at a by-value position) — `build_args_array` pushes plain
                // variables as references for exactly this.
                let v = match v {
                    Zval::Ref(rc) => Zval::Ref(Rc::clone(rc)),
                    other => other.clone(),
                };
                match k {
                    Key::Int(_) if named.is_empty() => positional.push(v),
                    Key::Int(_) => named.push((POS_AFTER_NAMED.into(), v)), // S-195: a later spread's positional, as `split_spread`
                    Key::Str(s) => {
                        named.push((super::named_call::cut_dup(s.as_bytes()).to_vec().into_boxed_slice(), v))
                    }
                }
            }
            (positional, named)
        }
        _ => (Vec::new(), Vec::new()),
    }
}

/// Whether a numeric string reads as a float rather than an integer (Zend's `is_numeric_string` kind of its numeric
/// prefix): a fraction point or an exponent after the digits. Decides the member of an `int|float` union in weak mode.
pub(super) fn numeric_prefers_float(s: &[u8]) -> bool {
    let mut i = s.iter().position(|b| !matches!(b, b' ' | b'\t' | b'\n' | b'\r' | 0x0b | 0x0c)).unwrap_or(s.len());
    if matches!(s.get(i), Some(b'+' | b'-')) { i += 1; }
    let digits = |from: usize| s[from..].iter().take_while(|b| b.is_ascii_digit()).count();
    let d1 = digits(i);
    i += d1;
    let mut seen = d1;
    if s.get(i) == Some(&b'.') {
        let d2 = digits(i + 1);
        if d1 + d2 > 0 { return true; }
        seen += d2;
    }
    if seen > 0 && matches!(s.get(i), Some(b'e' | b'E')) {
        let j = i + 1 + usize::from(matches!(s.get(i + 1), Some(b'+' | b'-')));
        return digits(j) > 0;
    }
    false
}

/// S-195: `int|float` reading a numeric string as a float ([`numeric_prefers_float`]) is for values passed by copy. Through
/// a REFERENCE the parameter keeps the integer reading it had before the cure: the converted value is written back
/// through the reference, which a typed property may hold (Zend refuses that argument; BUG(port), like the strict widening).
#[cold]
#[inline(never)]
fn byref_str_reads_int(referent: &Zval, hint: &TypeHint, diags: &mut php_types::Diags, c: &mut Zval) {
    let (HintKind::Union(ms), Zval::Str(s)) = (&hint.kind, referent) else { return };
    if !numeric_prefers_float(s.as_bytes()) || !ms.iter().any(|k| matches!(k, HintKind::Scalar(ScalarType::Int))) { return; }
    let single = TypeHint { kind: HintKind::Scalar(ScalarType::Int), nullable: hint.nullable };
    if let Ok(v) = crate::coerce::coerce_to_hint(Zval::Str(s.clone()), &single, diags, false) { *c = v; }
}

pub(super) use crate::compile::DUP_NAME;

/// S-195: a non-empty variadic pack behind a required parameter left unbound — the body's "Too few arguments" comes
/// first (Zend checks the pack in RECV_VARIADIC, after every RECV), so the pack is neither checked nor converted.
#[cold]
#[inline(never)]
fn pack_behind_gap(func: &Func, slots: &[Zval], v: usize) -> bool {
    func.param_required.iter().take(v).enumerate().any(|(i, &r)| r && matches!(slots[i], Zval::Undef))
}

/// S-195: the argument number a TypeError of the variadic pack reports. Zend numbers every NAMED entry of the pack alike,
/// one past the positional arguments (`done` holds the entries already checked: the positional ones come first).
#[cold]
#[inline(never)]
fn pack_arg_pos(k: &Key, idx: usize, done: &PhpArray) -> usize {
    if matches!(k, Key::Int(_)) { idx } else { done.iter().take(idx).filter(|(k, _)| matches!(k, Key::Int(_))).count() }
}

#[cold]
#[inline(never)]
pub(super) fn dup_named(name: &[u8]) -> PhpError {
    PhpError::Error(format!("Named parameter ${} overwrites previous argument", String::from_utf8_lossy(name)))
}

/// An integer key after a string key inside ONE unpacking.
#[cold]
#[inline(never)]
pub(super) fn pos_after_named() -> PhpError {
    PhpError::Error("Cannot use positional argument after named argument during unpacking".to_string())
}

/// Pack call arguments into a 0-indexed list array — the second argument handed
/// to `__call` / `__callStatic` (OOP-3a), mirroring the tree-walker's `pack_args`.
pub(super) fn pack_args(args: Vec<Zval>) -> Zval {
    let mut arr = PhpArray::new();
    for a in args {
        let _ = arr.append(a);
    }
    Zval::Array(Rc::new(arr))
}

/// Bind positional `args` to a callee frame's leading parameter slots (PAR).
/// Omitted parameters are left `Undef` for the body's default prologue
/// ([`Op::FillDefault`]) to fill. For a **variadic** function the leading fixed
/// params are bound and every remaining argument is collected into an array in
/// the variadic slot (empty when there are none); otherwise surplus arguments
/// are dropped (PHP silently ignores them for a non-variadic function).
/// Decay a by-value argument (SEND_VAR_EX): a reference yields a clone of its
/// referent (the no-ref-to-ref invariant D-R11), anything else is moved as-is.
/// A dynamic call ([`crate::compile`]'s `push_dyn_args`) pushes a `Ref` for
/// every plain-variable argument so an undefined variable materialises and a
/// run-time by-reference parameter can bind; this un-aliases it wherever the
/// destination is by-value.
pub(super) fn decay_arg(a: Zval) -> Zval {
    match a {
        Zval::Ref(cell) => cell.borrow().clone(),
        // Backstop only: every dispatch funnel materializes deferred place
        // arguments before any decay, so one reaching here is a missed funnel
        // — degrade to NULL rather than leak the descriptor to user code.
        // S-106-D-12 (A-MA-107-2): the backstop is NOISY now — debug builds
        // abort at the missed funnel, census builds count the hits (a silent
        // NULL was indistinguishable from a legitimate absent argument).
        Zval::ArgPlace(_) => {
            debug_assert!(false, "ArgPlace reached decay_arg: missed materialization funnel");
            #[cfg(feature = "mem-census")]
            php_types::memcensus::argplace_decay_note();
            Zval::Null
        }
        other => other,
    }
}

/// [`decay_arg`] over a whole positional argument list, for a native/magic
/// receiver dispatched without a [`bind_params`] step (a generator/fiber/closure
/// method, `__call`, an enum `from`), which always wants values.
pub(super) fn decay_args(args: Vec<Zval>) -> Vec<Zval> {
    // S-144 tranche-2: gemello del funnel vecargs di `bind_params` per il
    // dispatch nativo/magic (perimetri disgiunti per costruzione — il
    // chiamante usa l'uno O l'altro); altri path nativi restano FUORI
    // perimetro, dichiarato nel criterio.
    #[cfg(feature = "mem-census")]
    if args.capacity() > 0 {
        php_types::memcensus::s144_vecargs_note();
    }
    args.into_iter().map(decay_arg).collect()
}

pub(super) fn bind_params(frame: &mut Frame, args: Vec<Zval>) {
    // S-105 H-D gate G2: arità al choke-point del perimetro della leva args.
    // Solo build census: la build di parità non contiene la chiamata.
    #[cfg(feature = "mem-census")]
    php_types::memcensus::arity_note(args.len());
    // S-144 tranche-2: una Vec argomenti CON buffer allocato che arriva al
    // bind è un evento `vecargs` (capacity>0 ⟺ almeno un alloc a monte; la
    // crescita sta nei realloc, disaggregati). Il path diretto stack→slot
    // non alloca e correttamente non passa di qui.
    #[cfg(feature = "mem-census")]
    if args.capacity() > 0 {
        php_types::memcensus::s144_vecargs_note();
    }
    // WP-37 fast path: a simple-call callee (no by-ref/variadic) receiving
    // EXACTLY its declared arity — every slot gets a by-value argument, no
    // surplus to snapshot, no `Undef` for the default prologue. Equal to the
    // generic non-variadic arm below with every `param_by_ref` false.
    if frame.func.simple_call && args.len() == frame.func.n_params as usize {
        frame.argc = args.len() as u32;
        for (i, a) in args.into_iter().enumerate() {
            frame.slots[i] = decay_arg(a);
        }
        return;
    }
    frame.argc = args.len() as u32;
    match frame.func.variadic_slot {
        None => {
            let n = frame.func.n_params as usize;
            // Snapshot arguments beyond the declared parameters: they have no slot,
            // so `func_get_args` (D1) could not otherwise recover them. Surplus
            // arguments are always by-value, so a reference is decayed here.
            if args.len() > n {
                frame.ext_mut().extra_args = args[n..].iter().map(|a| a.deref_clone()).collect();
            }
            for (i, a) in args.into_iter().enumerate() {
                if i < n {
                    // A by-reference parameter (`&$p`) keeps the caller's cell so
                    // mutations alias back; every other parameter is by-value, so a
                    // reference argument is decayed to a clone of its referent.
                    frame.slots[i] = if frame.func.param_by_ref.get(i).copied().unwrap_or(false) {
                        a
                    } else {
                        decay_arg(a)
                    };
                }
            }
        }
        Some(vslot) => {
            let v = vslot as usize;
            // Whether the variadic pack itself is declared `&...$rest` (its flag
            // sits at the variadic slot's index, parallel to `param_by_ref`).
            let variadic_by_ref = frame.func.param_by_ref.get(v).copied().unwrap_or(false);
            let mut it = args.into_iter().enumerate();
            for slot in frame.slots.iter_mut().take(v) {
                match it.next() {
                    Some((i, a)) => {
                        *slot = if frame.func.param_by_ref.get(i).copied().unwrap_or(false) {
                            a
                        } else {
                            decay_arg(a)
                        };
                    }
                    None => break, // omitted fixed params stay Undef (default prologue)
                }
            }
            let mut rest = PhpArray::new();
            for (_, a) in it {
                let _ = rest.append(if variadic_by_ref { a } else { decay_arg(a) });
            }
            frame.slots[v] = Zval::Array(Rc::new(rest));
        }
    }
}

/// The catchable `Error` PHP raises for a named argument with no place to go —
/// reported for the first name. Used when the target has no parameter list to
/// bind against (a `Generator`/`Fiber`'s native methods).
pub(super) fn unknown_named_param(named: &[(Box<[u8]>, Zval)]) -> PhpError {
    match named.first() {
        Some((name, _)) => PhpError::Error(format!(
            "Unknown named parameter ${}",
            String::from_utf8_lossy(name)
        )),
        None => PhpError::Error("Unknown named parameter".to_string()),
    }
}

/// Build a callee frame for a method call with **named** (and positional)
/// arguments, binding by name against `callee.param_names` at run time (Session
/// A). Positional values fill the leading fixed slots; each named value targets
/// its matching fixed parameter (gaps stay `Undef` for the default prologue) or,
/// with no match and a trailing `...$rest`, is collected into the variadic array
/// keyed by its name (string key) — surplus positional args are collected too (int
/// keys). Mirrors the evaluator's errors: a duplicate/positional collision is an
/// overwrite `Error`, a name with no home (and no variadic) is unknown, and a
/// required parameter left unbound is the named-call `ArgumentCountError`
/// (`f(): Argument #N ($name) not passed`, zend_handle_undef_args — the
/// positional-only "Too few arguments" form never applies here). `display_name`
/// is the `Class::method` used in that message; `frame.this`/`class`/
/// `static_class` are set by the caller.
/// The "name" of a positional argument that FOLLOWS a named one (a later spread:
/// `$f(...['a' => 1], ...[2])`): Zend sends it to the position after the highest
/// one bound so far. Never a parameter name.
pub(super) const POS_AFTER_NAMED: &[u8] = b"\0\0phpr:pos\0";
/// S-195: where one unpacking put a positional after a name. The error is the binder's to raise, in argument order:
/// an earlier name it refuses (unknown, overwriting) comes first, as in Zend.
pub(super) const POS_ORDER: &[u8] = b"\0\0phpr:ord\0";

#[cold]
#[inline(never)]
fn surplus_arg(frame: &mut Frame<'_>, a: Zval) {
    frame.ext_mut().extra_args.push(decay_arg(a));
}

#[cold]
#[inline(never)]
fn park_hole(frame: &mut Frame<'_>, display_name: &str, i: usize, hw: usize) {
    let msg = hole_msg(display_name, i, frame.func);
    (frame.ext_mut().named_hole, frame.argc) = (Some((hw as u32, msg.into())), 0);
}

/// Bits of a parked hole's argument count. `HOLE_AT_CALL`: a DIRECT call would have been refused at the call (see
/// `unbound`); `HOLE_GAP`: what is parked is a trailing gap, not a hole. A dynamic call clears them (`named_dyn_fixup`).
pub(super) const HOLE_AT_CALL: u32 = 1 << 31;
pub(super) const HOLE_GAP: u32 = 1 << 30;

/// The first required parameter left unbound, `i`. A hole (below the highest bound position `hw`) is parked for the
/// body's `CheckArity`: Zend raises it inside the callee. A trailing gap is left to the body's "Too few arguments". Two
/// refusals stay at the call, as before S-195: the trailing gap of a prelude function (it stands for an internal one),
/// raised here; and any of the two when a plain value sits on a by-reference parameter — BUG(port): Zend refuses that
/// value itself at the call ("could not be passed by reference"), a refusal missing on every pin — parked with
/// `HOLE_AT_CALL`. A dynamic call (`call_user_func_array`, a spread) is not refused by Zend: its caller clears the mark.
#[cold]
#[inline(never)]
fn unbound(frame: &mut Frame<'_>, display_name: &str, i: usize, hw: usize, fixed: usize) -> Option<PhpError> {
    let callee = frame.func;
    if i >= hw && callee.file.as_ref() == b"prelude" {
        return Some(PhpError::ArgumentCountError(hole_msg(display_name, i, callee)));
    }
    let at_call = value_at_by_ref(callee, frame, fixed);
    if i < hw || at_call {
        park_hole(frame, display_name, i, hw);
        if at_call {
            let bits = HOLE_AT_CALL | if i >= hw { HOLE_GAP } else { 0 };
            if let Some(h) = frame.ext_mut().named_hole.as_mut() { h.0 |= bits; }
        }
    }
    None
}

#[cold]
#[inline(never)]
fn value_at_by_ref(callee: &Func, frame: &Frame<'_>, fixed: usize) -> bool {
    let plain = |z: &Zval| !matches!(z, Zval::Undef | Zval::Ref(_));
    callee.param_by_ref.iter().take(fixed).enumerate().any(|(j, &r)| r && plain(&frame.slots[j]))
        || callee.variadic_slot.is_some_and(|v| callee.param_by_ref.get(v as usize).copied().unwrap_or(false) && matches!(&frame.slots[v as usize], Zval::Array(a) if a.iter().any(|(_, z)| plain(z))))
}

#[cold]
#[inline(never)]
fn hole_msg(display_name: &str, i: usize, callee: &Func) -> String {
    format!("{display_name}(): Argument #{} (${}) not passed", i + 1, String::from_utf8_lossy(&callee.param_names[i]))
}

pub(super) fn build_named_frame<'m>(
    callee: &'m Func,
    module: &'m Module,
    display_name: &str,
    positional: Vec<Zval>,
    named: Vec<(Box<[u8]>, Zval)>,
) -> Result<Frame<'m>, PhpError> {
    let n_params = callee.n_params as usize;
    let fixed = match callee.variadic_slot {
        Some(s) => s as usize,
        None => n_params,
    };
    let has_variadic = callee.variadic_slot.is_some();
    let mut hw = positional.len(); // Zend's num_args: the highest bound position, holes included
    let mut frame = Frame::new(callee, module);
    let mut variadic = PhpArray::new();
    // S-195: as in `bind_params`, only a by-reference parameter keeps the caller's cell; a reference argument (an
    // element of a `call_user_func_array` array) decays to its value everywhere else.
    let by_ref = |i: usize| callee.param_by_ref.get(i).copied().unwrap_or(false);
    let own = |i: usize, a: Zval| if matches!(a, Zval::Ref(_)) && !by_ref(i) { decay_arg(a) } else { a };
    let vs = callee.variadic_slot.map_or(usize::MAX, |s| s as usize);
    // Positional args fill the leading fixed slots; surplus goes to the variadic.
    for (i, a) in positional.into_iter().enumerate() {
        if i < fixed {
            frame.slots[i] = own(i, a);
        } else if has_variadic {
            let _ = variadic.append(own(vs, a));
        } else {
            surplus_arg(&mut frame, a); // as `bind_params`: `argc` counts it, `func_get_args` and a trace read it
        }
    }
    // Named args target a fixed parameter by name, or collect into the variadic.
    for (name, val) in named {
        if name.first() == Some(&0) && &name[..] == POS_ORDER { return Err(pos_after_named()); }
        if name.first() == Some(&0) && &name[..] == POS_AFTER_NAMED {
            if hw < fixed { frame.slots[hw] = own(hw, val); } else if has_variadic { super::named_call::pack_pos_after_named(&mut variadic, own(vs, val)); } else if callee.file.as_ref() == b"prelude" { frame.argc = u32::MAX; } else { surplus_arg(&mut frame, val); }
            hw += 1;
            continue;
        }
        match callee.param_names[..fixed].iter().position(|pn| pn[..] == name[..]) {
            Some(j) if !matches!(frame.slots[j], Zval::Undef) => {
                return Err(PhpError::Error(format!(
                    "Named parameter ${} overwrites previous argument",
                    String::from_utf8_lossy(&name)
                )))
            }
            Some(j) => (frame.slots[j], hw) = (own(j, val), hw.max(j + 1)),
            None if has_variadic => {
                let before = variadic.len(); // S-195: a name collected twice does not grow the pack
                frame.flags.set(FrameFlags::PACK_NAMED, true);
                variadic.insert(Key::Str(PhpStr::new(name.to_vec())), own(vs, val));
                if variadic.len() == before { return Err(dup_named(&name)); }
            }
            None => {
                return Err(PhpError::Error(format!(
                    "Unknown named parameter ${}",
                    String::from_utf8_lossy(&name)
                )))
            }
        }
    }
    if let Some(vs) = callee.variadic_slot {
        frame.slots[vs as usize] = Zval::Array(Rc::new(variadic));
    }
    // Every required (default-less, non-variadic) parameter must be bound.
    if frame.argc == u32::MAX { return Err(super::named_call::prelude_surplus(callee, display_name, hw)); } // S-195: a prelude callee stands for an internal one, which counts its arguments
    frame.argc = hw as u32; // a trailing gap is left to the body's `CheckArity`: "Too few arguments"
    // The first required parameter left unbound: see `unbound`.
    for (i, &required) in callee.param_required.iter().enumerate() {
        if required && matches!(frame.slots[i], Zval::Undef) {
            if let Some(e) = unbound(&mut frame, display_name, i, hw, fixed) { return Err(e); }
            break;
        }
    }
    Ok(frame)
}

impl<'m> Vm<'m> {
    /// Dispatch a dynamic call on a runtime callee value (CLO + B1): an anonymous
    /// closure runs its body (binding captures then args); a named closure / FCC or
    /// a plain string names a user function / builtin; a `"Class::method"` string or
    /// a `[target, method]` array is a static / instance method callable; an object
    /// is callable via `__invoke`; a reference is followed. Anything else is an
    /// uncatchable "not callable" error. A pushed frame runs via the main loop; a
    /// builtin result is pushed on the current frame's stack.
    pub(super) fn invoke_value(&mut self, callee: Zval, args: Vec<Zval>) -> Result<(), PhpError> {
        match callee {
            Zval::Closure(cl) => match &cl.named {
                None => self.push_closure_frame(&cl, args),
                Some(name) => {
                    let nb = name.as_bytes();
                    // A `Closure::fromCallable` method callable carries `Class::method`
                    // in `named` (a function name never contains `::`). Dispatch it as
                    // a pre-authorized method call — on the bound object for an instance
                    // callable, else statically on the named class.
                    if let Some(pos) = nb.windows(2).position(|w| w == b"::") {
                        let m = nb[pos + 2..].to_vec(); if let Some(Zval::Generator(g)) = &cl.bound_this { return self.gen_closure_call(Rc::clone(g), &m, args); }
                        if let Some(this) = cl.bound_this.clone().filter(|t| matches!(t, Zval::Object(_))) {
                            let cid = object_class_id(&this).expect("bound method object");
                            return self.enter_method_as((cl.scope.unwrap_or(cid), cl.fn_idx), cid, Some(this), &m, args);
                        }
                        // S-195: the class the closure was made for (`lsb`), not the one its name shows (the declaring one).
                        let cid = match cl.lsb { Some(c) => c, None => self.resolve_dynamic_class(&Zval::Str(PhpStr::new(nb[..pos].to_vec())))? };
                        return self.enter_method_as((cl.scope.unwrap_or(cid), cl.fn_idx), cid, None, &m, args);
                    }
                    Self::no_dynamic(nb, args.len())?; let name = nb.to_vec();
                    self.invoke_named(&name, args)
                }
            },
            Zval::Str(ref s) => {
                let bytes = s.as_bytes();
                // `"Class::method"` is a static method callable.
                if let Some(pos) = bytes.windows(2).position(|w| w == b"::") {
                    let cls = Zval::Str(PhpStr::new(bytes[..pos].to_vec()));
                    let method = bytes[pos + 2..].to_vec();
                    let cid = match self.resolve_dynamic_class(&cls) { Ok(c) => c, Err(e) => self.trait_class(&cls, e)? };
                    let top = self.frames.len() - 1;
                    self.dispatch_static_call(top, cid, &method, false, args, Vec::new(), None)
                } else {
                    Self::no_dynamic(bytes, args.len())?; // S-195 lot 32
                    let name = bytes.to_vec();
                    self.invoke_named(&name, args)
                }
            }
            Zval::Array(ref a) => self.invoke_array_callable(a, args),
            Zval::Object(ref o) => {
                // An object is callable iff its class defines `__invoke` (D-22.7).
                let cid = o.borrow().class_id as usize;
                if resolve_method_runtime(&self.classes, cid, b"__invoke").is_some() {
                    let top = self.frames.len() - 1;
                    let mut args = args;
                    self.settle_instance_places(top, &callee, b"__invoke", &mut args)?; // S-194 C4
                    // `deref: false` preserves the pre-WP-53 behaviour: no
                    // `DerefTop` ever followed the CallValue family.
                    if resolve_method_runtime(&self.classes, cid, b"__invoke").is_some_and(|(d, i)| self.classes[d].methods[i].visibility != Visibility::Public) { return self.enter_authorized_method(cid, Some(callee.clone()), b"__invoke", args); } self.dispatch_instance_call(top, cid, callee.clone(), b"__invoke", args, None, false)
                } else {
                    Err(PhpError::Error(format!(
                        "Object of type {} is not callable",
                        String::from_utf8_lossy(&self.classes[cid].name)
                    )))
                }
            }
            Zval::Ref(rc) => {
                let inner = rc.borrow().clone();
                self.invoke_value(inner, args)
            }
            other => Err(PhpError::Error(format!(
                "Value of type {} is not callable",
                other.type_name_for_error()
            ))),
        }
    }

    /// A `[target, method]` array callable: `target` is an object (instance call)
    /// or a class-name string (static call); `method` is a string. A malformed
    /// array is an uncatchable "not callable" error.
    pub(super) fn invoke_array_callable(&mut self, arr: &PhpArray, args: Vec<Zval>) -> Result<(), PhpError> {
        let not_callable =
            || PhpError::Error("Value of type array is not callable".to_string());
        // S-195: Zend's four refusals of a malformed array callable called directly.
        let refuse = |m: &str| Err(PhpError::Error(m.to_string()));
        if arr.len() != 2 {
            return refuse("Array callback must have exactly two elements");
        }
        let (Some(first), Some(second)) = (arr.get(&Key::Int(0)), arr.get(&Key::Int(1))) else {
            return refuse("Array callback has to contain indices 0 and 1");
        };
        let elems: Vec<Zval> = vec![first.deref_clone(), second.deref_clone()];
        if matches!(elems[0], Zval::Long(_) | Zval::Double(_) | Zval::Bool(_) | Zval::Null | Zval::Array(_)) {
            return refuse("First array member is not a valid class name or object");
        }
        let method = match &elems[1] {
            Zval::Str(s) => s.as_bytes().to_vec(),
            _ if matches!(elems[0], Zval::Object(_)) => return refuse("Second array member is not a valid method"),
            _ => return Err(not_callable()),
        };

        // S-73.2.1: Ensure frames is not empty before accessing frames[top].
        // During shutdown (when handlers are invoked), frames may be empty.
        // Push a synthetic caller frame if needed to provide context for method dispatch.
        let pushed_frame = if self.frames.is_empty() {
            // Find any class with at least one method to use for frame context
            let mut found_frame = false;
            for cid in 0..self.classes.len() {
                if !self.classes[cid].methods.is_empty() {
                    let m_mod = self.class_mod(cid);
                    let func = &self.classes[cid].methods[0].func;
                    let frame = self.pooled_frame(func, m_mod);
                    self.frames.push(frame);
                    found_frame = true;
                    break;
                }
            }
            found_frame
        } else {
            false
        };

        let top = self.frames.len() - 1;
        let result = match &elems[0] {
            Zval::Object(_) => {
                let cid = object_class_id(&elems[0]).expect("object class id");
                let mut args = args;
                self.settle_instance_places(top, &elems[0], &method, &mut args)?; // S-194 C4
                // `deref: false`: no `DerefTop` ever followed a callable-array
                // dispatch (pre-WP-53 behaviour preserved).
                self.dispatch_instance_call(top, cid, elems[0].clone(), &method, args, None, false)
            }
            Zval::Str(_) => {
                let cid = match self.resolve_dynamic_class(&elems[0]) { Ok(c) => c, Err(e) => self.trait_class(&elems[0], e)? };
                self.dispatch_static_call(top, cid, &method, false, args, Vec::new(), None)
            }
            c @ Zval::Closure(_) if Self::is_closure_invoke(c, &method) => self.invoke_value(c.clone(), args),
            g @ Zval::Generator(_) => self.method_call(top, g.clone(), &method, args, None, false),
            _ => Err(not_callable()),
        };

        // Pop the synthetic frame if we pushed one
        if pushed_frame {
            self.frames.pop();
        }

        result
    }

    /// Invoke a user callable (`$callable($args)`) from inside a host builtin and
    /// run it to completion, returning its value (B1). Resolves the callable via
    /// [`Self::invoke_value`], then — when that pushed a frame — drives a *nested*
    /// bounded [`Self::run_loop`] from the new baseline (mirrors `drive_fiber`):
    /// an exception caught inside the callable resumes there, an uncaught one
    /// unwinds out (its frames dropped) so it propagates through the host builtin.
    /// A value-builtin / generator-function callable pushes no frame — its result
    /// (or `Generator` handle) is taken straight off the caller's stack.
    /// S-194 B1: the "Undefined variable" warning of `Op::LoadVar`, out of the dispatcher.
    #[cold]
    #[inline(never)]
    pub(super) fn warn_undefined_var(&mut self, top: usize, name: u32) {
        if let crate::bytecode::Const::Str(b) = &self.frames[top].func.consts[name as usize] {
            let msg = format!("Undefined variable ${}", String::from_utf8_lossy(&Self::arg_name(top, b.as_bytes())));
            self.diag_stamped(top, Diag::Warning(msg));
        }
    }
    /// Queue `d` soft-stamped (see `flush_diags`) with the line of the op running in frame `top` (S-195): a delivery point elsewhere — a
    /// `try` boundary in a caller, see [`Self::diag_point`] — must not lend it its own line.
    #[cold]
    #[inline(never)]
    pub(super) fn diag_stamped(&mut self, top: usize, d: Diag) {
        let (from, line) = (self.diags.len(), self.cur_line(top));
        self.diags.push(d);
        self.diag_line_marks.retain(|(i, _)| *i < from);
        self.mark_pending_diag_lines(from, line | (1 << 31)); // the SOFT bit
    }
    #[cold]
    #[inline(never)]
    pub(super) fn push_undef_arg_place(&mut self, top: usize, slot: Slot) {
        // S-194 (`Op::PushRefArg`): the undefined variable becomes a step-less arg place named after its slot.
        let name = unit_slot_name(&self.seed_globals, self.frames[top].func, slot as usize).map(Into::into).unwrap_or_default();
        let place = ArgPlace { base: ArgPlaceBase::Local(slot), steps: Default::default(), keys: Default::default(), name };
        self.frames[top].stack.push(Zval::ArgPlace(Rc::new(place)));
    }
    pub(super) fn call_callable(&mut self, callee: Zval, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.host_weak = true; self.cb_refs = true; // S-194: the callee's declared parameter types are weak whatever the caller's unit
        self.call_callable_site(callee, args)
    }
    /// [`Self::call_callable`] for `call_user_func[_array]`: Zend compiles those into a direct call, so the calling unit's `strict_types` applies.
    pub(super) fn call_callable_site(&mut self, callee: Zval, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let baseline = self.frames.len(); let names = Self::cb_names_class(&callee);
        // S-195 cure 74: `self::m`, `[parent, m]`… given as a callable are a forwarding call (a direct `$f()` is not).
        let entered = match self.scope_word_callee(&callee).or_else(|| self.forwarded_callee(&callee)) {
            Some((cid, m)) => self.dispatch_static_call(baseline - 1, cid, &m, true, args, Vec::new(), None),
            None => match self.rel_callee(&callee) { Some((first, t, m)) => self.rel_call(&first, t, &m, args), None if matches!(&callee, Zval::Array(a) if matches!(a.iter().next(), Some((_, Zval::Closure(_))))) => self.via_method(|vm| vm.invoke_value(callee, args)), None => self.invoke_value(callee, args) }, // S-195 lot 32; (lot 61) `[$closure, '__invoke']`: no «called in»
        };
        self.host_weak = false; self.cb_refs = false; self.magic_refs = 0;
        entered?; if names && self.frames.len() == baseline + 1 { self.cb_called_class(baseline); }
        if self.frames.len() == baseline {
            // No frame pushed: a value builtin (or a generator-function callable,
            // whose `Generator` handle is the call's value) left its result on the
            // calling frame's operand stack.
            return Ok(self.frames[baseline - 1]
                .stack
                .pop()
                .expect("host callable result on the caller stack"));
        }
        self.drive_to_return(baseline)
    }

    /// L-AM1 (S-159): arity-1 mirror of [`Self::call_callable`] for a
    /// pre-admitted anonymous closure — same baseline/drive contract, no
    /// args-Vec. The caller has already checked, once per host call, that the
    /// closure is anonymous (`named.is_none()`) and its body is `simple_call`
    /// with exactly one parameter; every other callable shape stays on
    /// [`Self::call_callable`].
    pub(super) fn call_closure_one(&mut self, cl: &Closure, arg: Zval) -> Result<Zval, PhpError> {
        let baseline = self.frames.len();
        self.push_closure_frame_one(cl, arg)?;
        if self.frames.len() == baseline {
            // Mirror of call_callable's no-frame arm: unreachable for a user
            // closure body (which always pushes a frame); kept for structural
            // equality with the full path.
            return Ok(self.frames[baseline - 1]
                .stack
                .pop()
                .expect("host callable result on the caller stack"));
        }
        self.drive_to_return(baseline)
    }

    /// L-AM2 (S-162): once-per-host-call resolution of a plain string
    /// callable to a user function admitted for the arity-1 no-Vec path.
    /// Mirrors `invoke_named`'s user-function resolution (leading-backslash
    /// strip, `find_fn_ci`, then `linked_functions`); admission is
    /// `simple_call` with exactly one parameter. Any other shape — builtin,
    /// `"Class::method"` (never a function name), a name that does not
    /// resolve — returns `None` and stays on the generic loop. Hoisting is
    /// idempotent: a user name that already resolves cannot change its
    /// resolution mid-call (redefinition is fatal; linking only adds names).
    pub(super) fn resolve_fn_one(&self, name: &[u8]) -> Option<(&'m Module, usize)> {
        let name = name.strip_prefix(b"\\").unwrap_or(name);
        let hit = self
            .module
            .find_fn_ci(name)
            .map(|i| (self.module, i))
            .or_else(|| self.linked_functions.get(LcKey::new(name).as_slice()).copied())?;
        let f = &hit.0.functions[hit.1];
        (f.simple_call && f.n_params == 1).then_some(hit)
    }

    /// L-AM2 (S-162): arity-1 mirror of [`Self::call_callable`] for a
    /// pre-admitted user function named by a string callable — same
    /// baseline/drive contract as [`Self::call_closure_one`], no args-Vec.
    pub(super) fn call_fn_one(&mut self, fmod: &'m Module, idx: usize, arg: Zval) -> Result<Zval, PhpError> {
        let baseline = self.frames.len();
        self.push_fn_frame_one(fmod, idx, arg)?;
        if self.frames.len() == baseline {
            // Mirror of call_callable's no-frame arm: unreachable for a user
            // function body (which always pushes a frame); kept for
            // structural equality with the full path.
            return Ok(self.frames[baseline - 1]
                .stack
                .pop()
                .expect("host callable result on the caller stack"));
        }
        self.drive_to_return(baseline)
    }

    /// L-AU1 (S-163): arity-1 mirror of [`Self::call_callable`] for a
    /// pre-admitted `[object, method]` array callable — same baseline/drive
    /// contract as [`Self::call_fn_one`], no args-Vec, no elems-Vec, no
    /// method-name copy. Admission (per loader, per miss, by the caller in
    /// `try_autoload`): public non-static user method, `simple_call` with
    /// exactly one parameter, no private homonym in the receiver's ancestor
    /// chain — the `MethodIc` fill predicate, so the resolution is
    /// scope-independent and skipping `parent_private_rebind` + the
    /// visibility check is sound for every calling scope.
    pub(super) fn call_method_one(
        &mut self,
        defc: usize,
        midx: usize,
        cid: usize,
        this: Zval,
        arg: Zval,
    ) -> Result<Zval, PhpError> {
        let baseline = self.frames.len();
        self.push_method_frame_one(defc, midx, cid, this, arg)?;
        if self.frames.len() == baseline {
            // Mirror of call_callable's no-frame arm: unreachable for a user
            // method body (which always pushes a frame); kept for structural
            // equality with the full path.
            return Ok(self.frames[baseline - 1]
                .stack
                .pop()
                .expect("host callable result on the caller stack"));
        }
        self.drive_to_return(baseline)
    }

    /// Normalise the `$newThis` argument of `bindTo`/`bind`/`call`: an object
    /// binds, `null` (or anything else) clears the binding (step 19-6).
    fn closure_this_arg(v: Option<Zval>) -> Option<Zval> {
        match v.map(|v| v.deref_clone()) {
            Some(o @ Zval::Object(_)) => Some(o),
            _ => None,
        }
    }

    /// Build a copy of `cl` with a new bound `$this`, optional new class scope,
    /// and a fresh object id (step 19-6, mirrors `eval::rebind_closure`).
    /// `new_scope` of `None` keeps the closure's current scope; `Some(s)` sets it
    /// (where `s` of `None` means *unscoped*). The defining module id is preserved.
    fn rebind_closure(
        &mut self,
        cl: &Closure,
        bound_this: Option<Zval>,
        new_scope: Option<Option<usize>>,
    ) -> Zval {
        let id = self.next_id();
        // S-195, as Zend: `static::` is the bound object's class, else the scope (new or kept). An unscoped closure given
        // an object is in the dummy scope `Closure` (here: no scope, a called class) and stays there when the scope is kept.
        let scope = new_scope.unwrap_or(cl.scope);
        let lsb = bound_this.as_ref().and_then(object_class_id).or(scope).or(cl.lsb.filter(|_| new_scope.is_none() && cl.scope.is_none()));
        Zval::Closure(Rc::new(Closure {
            fn_idx: cl.fn_idx,
            captures: cl.captures.clone(),
            named: cl.named.clone(),
            bound_this,
            id,
            info: Rc::clone(&cl.info),
            module_id: cl.module_id,
            scope,
            is_static: cl.is_static,
            lsb,
            walk: Default::default(),
        }))
    }

    /// Resolve the `$newScope` argument of `Closure::bind`/`bindTo`. Returns
    /// `None` to *keep* the closure's current scope (argument omitted, or the
    /// sentinel string `"static"`); `Some(None)` for an explicit unscoped binding;
    /// and `Some(Some(class_id))` for an object (its class) or a class-name string.
    /// S-195: `Ok(None)` = the class is unknown (after autoload), the Warning is raised and the caller answers null; an
    /// array is a TypeError (`who` names the method and the argument), any other scalar is read as a class name.
    fn resolve_scope_arg(&mut self, v: Option<Zval>, who: &str) -> Result<Option<Option<Option<usize>>>, PhpError> {
        let v = match v.map(|v| v.deref_clone()) {
            None | Some(Zval::Closure(_)) => return Ok(Some(None)),
            Some(Zval::Null) => return Ok(Some(Some(None))),
            Some(Zval::Object(o)) => return Ok(Some(Some(Some(o.borrow().class_id as usize)))),
            Some(Zval::Array(_)) => return Err(PhpError::TypeError(format!("Closure::{who} ($newScope) must be of type object|string|null, array given"))),
            Some(v) => v,
        };
        let s = convert::to_zstr_cast(&v, &mut self.diags);
        let b = s.as_bytes();
        if b == b"static" {
            return Ok(Some(None));
        }
        if b.eq_ignore_ascii_case(b"closure") {
            return Ok(Some(Some(Some(usize::MAX)))); // refused by `reject_static_bind`
        }
        let bare = b.strip_prefix(b"\\").unwrap_or(b);
        let known = match self.class_index.get(&bare.to_ascii_lowercase()[..]).copied() {
            Some(cid) => Some(cid),
            None => self.resolve_class_autoload(&bare.to_vec())?,
        };
        match known {
            Some(cid) => Ok(Some(Some(Some(cid)))),
            // (a trait has no class id here: it stays the unscoped binding it was, without the Warning)
            None if self.seed_traits.iter().any(|(_, t)| t.name.eq_ignore_ascii_case(bare)) => Ok(Some(Some(None))),
            None => {
                self.diags.push(Diag::Warning(format!("Class \"{}\" not found", String::from_utf8_lossy(b))));
                Ok(None)
            }
        }
    }

    /// A static closure cannot take an instance `$this`; `bindTo`/`bind`/`call`
    /// with a non-null instance warns and yields `null` (step 19-6, PHP 8.x).
    /// S-195: the closure of a method (a name and a scope) follows Zend's rules too: its object stays an instance of the
    /// method's class, an instance method keeps an object, the scope stays (`new_scope` as [`Self::resolve_scope_arg`] gives it).
    fn reject_static_bind(&mut self, cl: &Closure, new_this: &mut Option<Zval>, new_scope: Option<Option<usize>>) -> Result<bool, PhpError> {
        let of_method = cl.scope.filter(|_| cl.named.is_some());
        let foreign = of_method.and_then(|s| new_this.as_ref().and_then(object_class_id).filter(|&oc| !super::oop::class_is_a(&self.classes, oc, s)));
        let msg = if cl.is_static && new_this.is_some() {
            "Cannot bind an instance to a static closure".to_string()
        } else if let (Some(oc), Some(n)) = (foreign, &cl.named) {
            format!("Cannot bind method {}() to object of class {}", String::from_utf8_lossy(n.as_bytes()), String::from_utf8_lossy(&self.classes[oc].name))
        } else if of_method.is_some() && new_this.is_none() && !cl.is_static {
            "Cannot unbind $this of method".to_string()
        } else if of_method.is_none() && new_this.is_none() && cl.bound_this.is_some() && self.closure_uses_this(cl) {
            "Cannot unbind $this of closure using $this".to_string()
        } else if let Some(s) = new_scope.flatten().filter(|&s| s == usize::MAX || (Some(s) != cl.scope && &self.classes[s].file[..] == b"prelude")) {
            format!("Cannot bind closure to scope of internal class {}", self.classes.get(s).map_or("Closure".into(), |c| String::from_utf8_lossy(&c.name)))
        } else if of_method.is_some() && new_scope.is_some_and(|s| s != cl.scope) {
            "Cannot rebind scope of closure created from method".to_string()
        } else if cl.scope.is_none() && matches!(cl.info.kind, ClosureRender::Function(_)) && new_scope.is_some_and(|s| s.is_some()) {
            "Cannot rebind scope of closure created from function".to_string()
        } else {
            return Ok(false);
        };
        // At once when nothing is pending (a throwing handler is caught around the bind itself); behind a pending
        // diagnostic it waits its turn, stamped with this line: the older one is not this call's to deliver (it
        // may be the caller's, or belong outside a `try` around the bind) — see [`Self::diag_point`].
        let (from, line) = (self.diags.len(), self.cur_line(self.frames.len() - 1));
        self.diags.push(Diag::Warning(msg + ", this will be an error in PHP 9"));
        if self.diags_rendered == from {
            self.flush_refused(line, new_this)?;
        } else {
            self.mark_pending_diag_lines(from, line);
        }
        Ok(true)
    }

    /// The callee whose signature decides SEND_VAR_EX for `$c->__invoke(...)`
    /// on a closure receiver; `None` for any other receiver or method.
    pub(super) fn closure_invoke_target(&self, this: &Zval, method: &[u8]) -> Option<&'m Func> {
        let Zval::Closure(cl) = this else { return None };
        if !method.eq_ignore_ascii_case(b"__invoke") {
            return None;
        }
        self.closure_func_mod(cl).map(|(f, _)| f)
    }

    /// S-195: the hint check of a typed-property write. The strict union widening (int to float) is always UNDONE here —
    /// the property's storage may be a reference cell shared with another typed property, which this function cannot see —
    /// and the float it would have produced is stashed. Every `Err` leaving this function refreshes the stash.
    /// S-195: a typed by-reference pack (`T &...$r`). Each element's referent is checked and the converted value written
    /// through the reference; a plain value a dynamic call left there is checked like any other argument.
    #[cold]
    #[inline(never)]
    fn check_byref_pack(&mut self, top: usize, func: &Func, v: usize, strict: bool, call_line: Line) -> Result<(), PhpError> {
        let Some(hint) = func.param_hints.get(v).and_then(|h| h.as_ref()) else { return Ok(()) };
        let arr = match &self.frames[top].slots[v] {
            Zval::Array(a) if a.len() > 0 => Rc::clone(a),
            _ => return Ok(()),
        };
        if (self.frames[top].argc as usize) < v && pack_behind_gap(func, &self.frames[top].slots, v) { return Ok(()); }
        let mut out: Option<PhpArray> = None; // rebuilt only when a plain value sits in the pack
        for (idx, (k, val)) in arr.iter().enumerate() {
            let cell = match val { Zval::Ref(c) => Some(Rc::clone(c)), _ => None };
            let cur = match &cell { Some(c) => c.borrow().clone(), None => val.clone() };
            let c = match self.coerce_or_check_hint(cur, hint, strict) {
                Ok(c) => c,
                Err(given) => return Err(self.arg_type_error(func, v + pack_arg_pos(&k, idx, &arr) + 1, None, hint, &given, call_line)),
            };
            let Some(cell) = cell else { out.get_or_insert_with(|| (*arr).clone()).insert(k.clone(), c); continue };
            // A referent some typed property may hold takes the converted value only if it fits that property as it is;
            // otherwise it is left alone, as before the cure (Zend refuses the argument: BUG(port)).
            let fits = self.typed_refs.is_empty()
                || std::mem::discriminant(&*cell.borrow()) == std::mem::discriminant(&c)
                || matches!(self.typed_ref_assign(&cell, c.clone(), strict), Ok(v) if std::mem::discriminant(&v) == std::mem::discriminant(&c));
            if fits { *cell.borrow_mut() = c; }
        }
        if let Some(out) = out { self.frames[top].slots[v] = Zval::Array(Rc::new(out)); }
        Ok(())
    }

    #[cold]
    #[inline(never)]
    fn byref_widen_error(&mut self, func: &Func, i: usize, hint: &TypeHint, given: &str, call_line: Line) -> PhpError {
        self.arg_type_error(func, i + 1, func.param_names.get(i).map(|n| &n[..]), hint, given, call_line)
    }


    #[inline(never)]
    pub(super) fn widen_long_strict(&mut self, value: Zval, nullable: bool) -> Result<Zval, String> {
        coerce_to_hint(value, &TypeHint { kind: HintKind::Scalar(ScalarType::Float), nullable }, &mut self.diags, true).map_err(str::to_string)
    }

    /// The slow side of `coerce_typed_prop_write`: `r` is a refusal, or an int that became a float. Every `Err` leaving
    /// this function refreshes the stash.
    #[cold]
    #[inline(never)]
    #[allow(clippy::too_many_arguments)]
    pub(super) fn prop_write_miss(&mut self, r: Result<Zval, String>, value: Zval, obj_name: Option<String>, strict: bool, ocid: ClassId, name: &[u8], decl: ClassId, hint: &TypeHint) -> Result<Zval, PhpError> {
        let given = match r {
            Ok(v) if strict && matches!(hint.kind, HintKind::Union(_)) => { self.widen_stash = Some(v); "int".to_string() } // (the strict union widening of an int)
            Ok(v) => return Ok(v),
            Err(given) => { self.widen_stash = None; given }
        };
        // Weak typing: a Stringable object assigned to a string-typed slot coerces via __toString — which may run arbitrary
        // code and even initialize a lazy object (setRawValueWithoutLazyInitialization_side_effect_toString).
        if !strict {
            let s = self.stringify_for_string_hint(&value, hint); self.widen_stash = None; // __toString may have run a write that left a stash
            if let Some(s) = s? {
                if let Ok(v) = self.coerce_or_check_hint(s, hint, strict) {
                    return Ok(v);
                }
            }
        }
        // Zend names the CLASS of an object value in the mismatch message; the scalar coercion layer only knows "object".
        let given = match (given.as_str(), obj_name, &value) {
            ("object", Some(n), _) => n,
            ("bool", _, Zval::Bool(b)) => b.to_string(), // Zend's zend_zval_value_name: "true" / "false"
            _ => given,
        };
        if self.widen_stash.is_some() && !self.prop_declared_once(ocid, name) { self.widen_stash = None; } // the hint is resolved by name
        Err(PhpError::TypeError(format!(
            "Cannot assign {given} to property {}::${} of type {}",
            String::from_utf8_lossy(&self.classes[decl].name),
            String::from_utf8_lossy(name),
            super::php85::prop_type_name(hint),
        )))
    }

    /// S-195: whether exactly one class of `ocid`'s chain declares a property called `name`. The hint of a property write is
    /// resolved by name, so with a same-named private in parent and child it may not be the hint of the slot written.
    pub(super) fn prop_declared_once(&self, ocid: ClassId, name: &[u8]) -> bool {
        let (mut c, mut n) = (Some(ocid), 0);
        while let Some(i) = c { n += usize::from(self.classes[i].prop_info.contains_key(name)); c = self.classes[i].parent; }
        n == 1
    }

    /// S-195: whether the set side of `name` is guarded (readonly, asymmetric visibility). The deferred nested leaf does not
    /// enforce those guards on any pin: there the refusal of the int is the only error left, and it stays.
    pub(super) fn prop_guarded_set(&self, ocid: ClassId, name: &[u8]) -> bool {
        super::prop_info(&self.classes, ocid, name).is_none_or(|pi| pi.readonly || pi.set_visibility.is_some())
    }

    /// The hook of `name` for an access made from scope `cur`: a hook runs only for an access the scope may make, so the
    /// visibility refusals come first, as in Zend (S-195 p.66; before, a private hooked property was writable from
    /// outside — the hook ran unchecked). An inaccessible property of a class with the magic accessor is left to it.
    pub(super) fn prop_hook_for(&self, cur: Option<ClassId>, cid: ClassId, name: &[u8], set: bool) -> Result<Option<&'m Func>, PhpError> {
        let Some(f) = self.prop_hook(cid, name, set) else { return Ok(None) };
        if let super::PropAccess::Denied { decl, vis } = super::resolve_prop_access(&self.classes, cid, name, cur) {
            let magic: &[u8] = if set { b"__set" } else { b"__get" };
            if super::resolve_method_runtime(&self.classes, cid, magic).is_some() {
                return Ok(None);
            }
            return Err(super::prop_access_error(&self.classes, decl, name, vis));
        }
        if set {
            if let Some(e) = super::asym_write_error(&self.classes, cur, cid, name, "modify") {
                return Err(e);
            }
        }
        Ok(Some(f))
    }

    /// `is_virtual_hooked` for the access `prop_hook_for` just declined: not when the property is out of the scope's
    /// reach and the magic accessor takes it (Zend/tests/property_hooks/hooked_with_magic_method.phpt).
    pub(super) fn virtual_hooked_for(&self, cur: Option<ClassId>, cid: ClassId, name: &[u8], set: bool) -> bool {
        self.is_virtual_hooked(cid, name)
            && !(matches!(super::resolve_prop_access(&self.classes, cid, name, cur), super::PropAccess::Denied { .. })
                && super::resolve_method_runtime(&self.classes, cid, if set { b"__set" } else { b"__get" }).is_some())
    }

    /// S-195: on the error path of a plain `$o->p = v`, the write site takes the stashed float back unless it `refuses`
    /// (a guarded set, or a reference cell whose holders cannot be trusted to judge: `slot_ref_unjudged`). A cell whose
    /// enrolled sources agree on an int widens: they then judge the float (cure 113).
    #[cold]
    #[inline(never)]
    pub(super) fn widened_for_plain_slot(&mut self, e: PhpError, refuses: impl FnOnce(&mut Self) -> bool) -> Result<Zval, PhpError> {
        match self.widen_stash.take() { Some(v) if !self.widen_off && !refuses(self) => Ok(v), _ => Err(e) }
    }

    /// Whether `[v, m]` names the `__invoke` of a closure value: every closure
    /// has one, although `Closure` is not a class with a method table here. So it is for the methods of a
    /// `Generator` value, or of the class named `Generator` (S-195 p.63).
    pub(super) fn is_closure_invoke(v: &Zval, m: &[u8]) -> bool {
        const GEN: [&[u8]; 8] = [b"current", b"key", b"next", b"valid", b"rewind", b"send", b"throw", b"getreturn"];
        match v {
            Zval::Closure(_) => m.eq_ignore_ascii_case(b"__invoke"),
            Zval::Generator(_) => GEN.iter().any(|g| m.eq_ignore_ascii_case(g)),
            Zval::Str(s) => s.as_bytes().eq_ignore_ascii_case(b"generator") && GEN.iter().any(|g| m.eq_ignore_ascii_case(g)),
            _ => false,
        }
    }

    /// Built-in methods on a closure value: `$c->bindTo($newThis)` (rebind) and
    /// `$c->call($newThis, ...$args)` (rebind then invoke). Mirrors
    /// `eval::closure_method`.
    pub(super) fn closure_instance_method(
        &mut self,
        cl: &Closure,
        method: &[u8],
        args: Vec<Zval>,
    ) -> Result<Zval, PhpError> {
        if method.eq_ignore_ascii_case(b"bindTo") {
            let mut it = args.into_iter();
            let mut new_this = Self::closure_this_arg(it.next());
            let Some(scope) = self.resolve_scope_arg(it.next(), "bindTo(): Argument #2")? else { return Ok(Zval::Null) };
            if self.reject_static_bind(cl, &mut new_this, scope)? {
                return Ok(Zval::Null);
            }
            Ok(self.rebind_closure(cl, new_this, scope))
        } else if method.eq_ignore_ascii_case(b"call") {
            // `$c->call($newThis, ...$args)` rebinds `$this` *and* the scope to the
            // class of `$newThis`, then invokes (step 19-6).
            let mut it = args.into_iter();
            let mut new_this = Self::closure_this_arg(it.next());
            let scope = Some(new_this.as_ref().and_then(object_class_id));
            if self.reject_static_bind(cl, &mut new_this, scope)? {
                return Ok(Zval::Null);
            }
            let rest: Vec<Zval> = it.collect();
            let bound = self.rebind_closure(cl, new_this, scope);
            self.call_callable(bound, rest)
        } else {
            Err(PhpError::Error(format!(
                "Call to undefined method Closure::{}()",
                String::from_utf8_lossy(method)
            )))
        }
    }

    /// Static methods on the `Closure` class: `Closure::bind($c, $newThis)` and
    /// `Closure::fromCallable($callable)`. Mirrors `eval::closure_static`.
    pub(super) fn closure_static_method(
        &mut self,
        method: &[u8],
        args: Vec<Zval>,
    ) -> Result<Zval, PhpError> {
        if method.eq_ignore_ascii_case(b"getCurrent") { return self.closure_current(&args); } if method.eq_ignore_ascii_case(b"bind") {
            let mut it = args.into_iter();
            let target = it.next().map(|v| v.deref_clone());
            let mut new_this = Self::closure_this_arg(it.next());
            let Some(scope) = self.resolve_scope_arg(it.next(), "bind(): Argument #3")? else { return Ok(Zval::Null) };
            match target {
                Some(Zval::Closure(cl)) => {
                    if self.reject_static_bind(&cl, &mut new_this, scope)? {
                        return Ok(Zval::Null);
                    }
                    Ok(self.rebind_closure(&cl, new_this, scope))
                }
                _ => Err(PhpError::Error(
                    "Closure::bind(): Argument #1 ($closure) must be of type Closure".to_string(),
                )),
            }
        } else if method.split(|&b| b == 0).next().is_some_and(|m| m.eq_ignore_ascii_case(b"fromCallable")) {
            // S-195: the lowering of `f(...)` puts a NUL after the name (no name in the source has one).
            // The scope creating the closure, governing the accessibility of a
            // private/protected method callable — checked once here; the resulting
            // closure is then invocable from anywhere (D-18.10 / PHP semantics).
            let (caller_class, explicit) = (self.frames[self.frames.len() - 1].class, !method.contains(&0));
            // `self::m(...)` / `static::m(...)` (an `s` after the NUL) forward the called class of the frame.
            let fwd = self.frames[self.frames.len() - 1].static_class.filter(|_| method.ends_with(b"\0s"));
            let ctx_for = |all: u8| if method.ends_with(b"\0v") { 0 } else if explicit { all } else { 2 }; // a callable value (`$x(...)`) takes no `$this` of the frame
            if explicit && args.len() != 1 {
                return Err(PhpError::ArgumentCountError(format!("Closure::fromCallable() expects exactly 1 argument, {} given", args.len())));
            }
            let nc = || {
                PhpError::Error(
                    "Closure::fromCallable(): Argument #1 ($callback) is not callable".to_string(),
                )
            };
            if explicit { if let Some(v) = args.first().map(|v| v.deref_clone()) { self.callable_class_autoload(&v)?; self.from_callable_note(&v, &args)?; } } if let Some(e) = args.first().filter(|_| explicit).and_then(|v| self.from_callable_refusal(&v.deref_clone())) { return Err(e); } if method.ends_with(b"\0v") { if let Some(v) = args.first().map(|v| v.deref_clone()) { self.fcc_value_refusal(&v)?; } }
            match args.into_iter().next().map(|v| v.deref_clone()) {
                // An existing closure passes through unchanged.
                Some(Zval::Closure(cl)) => Ok(Zval::Closure(cl)),
                Some(Zval::Str(s)) => {
                    let b = s.as_bytes();
                    // `"Class::method"` is a static-method callable.
                    if let Some(pos) = b.windows(2).position(|w| w == b"::") {
                        let cls = Zval::Str(PhpStr::new(b[..pos].to_vec()));
                        let m = b[pos + 2..].to_vec();
                        return self.make_method_closure(&cls, &m, caller_class, (explicit, ctx_for(1), None)).map_err(|e| e.unwrap_or_else(nc));
                    }
                    // A function-name string becomes a named (first-class-callable) closure, like `Op::MakeFcc`.
                    if let Some(e) = self.fcc_missing(b, explicit) { return Err(e); }
                    let id = self.next_id();
                    let user = self.module.functions.iter().find(|f| super::name_eq_ignore_case(&f.name, b)).filter(|f| !super::zpp::stub_wins(f));
                    let (shown, params) = user.map_or_else(|| super::zpp::builtin_closure(b), |f| (f.name.to_vec(), super::closure_params(f)));
                    let info = Rc::new(ClosureInfo {
                        kind: ClosureRender::Function(PhpStr::new(shown)),
                        params, uses: Vec::new(),
                    });
                    Ok(Zval::Closure(Rc::new(Closure {
                        fn_idx: 0,
                        captures: Vec::new(),
                        named: Some(s),
                        bound_this: None,
                        id,
                        info,
                        module_id: 0,
                        scope: None,
                        is_static: false,
                        lsb: None,
                        walk: Default::default(),
                    })))
                }
                // An invokable object: the callable is its `__invoke` method
                // (ControllerEvent's `$controller(...)` on an invokable
                // controller lowers to `fromCallable($controller)`).
                Some(v @ Zval::Object(_)) => {
                    self.make_method_closure(&v, b"__invoke", object_class_id(&v).and_then(|c| resolve_method_runtime(&self.classes, c, b"__invoke")).map(|(d, _)| d).or(caller_class), (explicit, 0, None)).map_err(|e| e.unwrap_or_else(nc))
                }
                // `[$object, 'method']` (instance) or `['Class', 'method']` (static).
                Some(Zval::Array(a)) => {
                    let elems: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
                    if elems.len() == 2 {
                        if let Zval::Str(m) = &elems[1] {
                            return self.make_method_closure(&elems[0], m.as_bytes(), caller_class, (explicit, ctx_for(2), fwd)).map_err(|e| e.unwrap_or_else(nc));
                        }
                    }
                    Err(nc())
                }
                _ => Err(nc()),
            }
        } else {
            Err(PhpError::Error(format!(
                "Call to undefined method Closure::{}()",
                String::from_utf8_lossy(method)
            )))
        }
    }

    /// Enter a method a `Closure::fromCallable` closure was pre-authorized to call,
    /// *without* re-checking visibility: accessibility was validated when the
    /// closure was created (see [`Self::make_method_closure`]), so a private /
    /// protected target stays callable wherever the closure travels. Also the
    /// engine behind `ReflectionMethod::invoke` (privileged, PHP 8.1+).
    pub(super) fn enter_authorized_method(
        &mut self,
        cid: usize,
        this: Option<Zval>,
        method: &[u8],
        args: Vec<Zval>,
    ) -> Result<(), PhpError> {
        self.enter_method_as((cid, 0), cid, this, method, args)
    }

    /// [`Self::enter_authorized_method`] for a method closure: `via` is the class the method is resolved on (the
    /// closure's declaring class) and its trampoline mark (non-zero: straight to the magic receiver of `cid`).
    pub(super) fn enter_method_as(&mut self, via: (usize, usize), cid: usize, this: Option<Zval>, method: &[u8], mut args: Vec<Zval>) -> Result<(), PhpError> {
        match (via.1 == 0).then(|| resolve_method_runtime(&self.classes, via.0, method).or_else(|| resolve_method_runtime(&self.classes, cid, method))).flatten() {
            Some((defc, midx)) => {
                let callee = &self.classes[defc].methods[midx].func;
                // Deferred place arguments (SEND_VAR_EX, from a dynamic call
                // through a method first-class callable) resolve against the
                // callee's by-ref mask now that the method is known.
                if self.settle_args(self.frames.len().wrapping_sub(1), &mut args, callee) { // S-194 C4c
                    let top = self.frames.len() - 1;
                    self.materialize_arg_places(top, &mut args, Some(callee))?;
                }
                let m = self.class_mod(defc);
                let mut frame = self.pooled_frame(callee, m);
                bind_params(&mut frame, args);
                frame.this = this;
                frame.class = Some(defc);
                frame.static_class = Some(cid); // LSB = the callable's class
                self.enter_callee(frame)
            }
            // A magic trampoline closure (`Closure::fromCallable` on a
            // `__call`/`__callStatic` name): dispatch the magic receiver with
            // `($method, $args)` — same packing as the regular magic-call path.
            None => {
                let magic: &[u8] = if this.is_some() { b"__call" } else { b"__callStatic" };
                if let Some((defc, midx)) = resolve_method_runtime(&self.classes, if via.1 > 0 { via.0 } else { cid }, magic) { // a trampoline keeps its receiver
                    // A magic route takes every argument by value: R-fetch any
                    // deferred place argument before packing.
                    if args.iter().any(|a| matches!(a, Zval::ArgPlace(_))) {
                        let top = self.frames.len() - 1;
                        self.materialize_arg_places(top, &mut args, None)?;
                    }
                    let margs = vec![Zval::Str(PhpStr::new(method.to_vec())), pack_args(args)];
                    let callee = &self.classes[defc].methods[midx].func;
                    let m = self.class_mod(defc);
                    let mut frame = self.pooled_frame(callee, m);
                    bind_params(&mut frame, margs);
                    frame.this = this;
                    frame.class = Some(defc);
                    frame.static_class = Some(cid);
                    return self.enter_callee(frame);
                }
                Err(undefined_method(&self.classes, cid, method))
            }
        }
    }

    /// Drive a *nested* bounded [`Self::run_loop`] from `baseline` (the frame count
    /// before a callee frame was pushed) until that callee returns, propagating an
    /// uncaught exception out with its frames dropped. Shared by [`Self::call_callable`]
    /// (B1) and [`Self::vm_stringify`] (D2) — both run a freshly-pushed frame to its
    /// `Ret` from inside a host builtin.
    pub(super) fn drive_to_return(&mut self, baseline: usize) -> Result<Zval, PhpError> {
        let mark = self.cb_log.1.len();
        self.cb_log.0 += 1;
        let r = self.drive_to_return_run(baseline);
        self.cb_log.0 -= 1;
        if self.cb_log.1.len() > mark {
            self.gc_reseed_cb(mark);
        }
        r
    }
    fn drive_to_return_run(&mut self, baseline: usize) -> Result<Zval, PhpError> {
        let outcome = loop {
            match self.run_loop(baseline) {
                Ok(exit) => break Ok(exit),
                Err(e) => match self.unwind(e, baseline) {
                    None => continue,
                    Some(e) => break Err(e),
                },
            }
        };
        match outcome {
            Ok(RunExit::Returned(v)) => Ok(v),
            Ok(_) => unreachable!("a synchronously driven callee does not yield/suspend at its own baseline"),
            Err(e) => {
                // Frames above the baseline die without a `Ret`: note their
                // contents like the unwind path does.
                while self.frames.len() > baseline {
                    let dead = self.frames.pop().expect("frames above baseline");
                    self.kill_unwound(dead);
                }
                Err(e)
            }
        }
    }

    /// Dispatch a call to a function *name* (a string callable / first-class
    /// callable / named closure): a user function (case-insensitive, shadows
    /// builtins) installs a frame; a value builtin runs and pushes its result.
    pub(super) fn invoke_named(&mut self, name: &[u8], mut args: Vec<Zval>) -> Result<(), PhpError> {
        // A fully-qualified name (`'\trim'`) resolves like the bare one; the
        // undefined-function message keeps the name as written, as PHP does.
        let written = name;
        let name = name.strip_prefix(b"\\").unwrap_or(name);
        // Only unconditionally-hoisted functions resolve by name eagerly;
        // conditional declarations become callable through `linked_functions`
        // once their `Op::DeclareFn` has run. (WP-29 B2: binary search on the
        // module's ci table — the old whole-table scan case-compared every
        // function, prelude included, per dynamic call.)
        if let Some(idx) = self.module.find_fn_ci(name) {
            let callee = &self.module.functions[idx];
            // Deferred place arguments (SEND_VAR_EX) resolve against the
            // callee's by-ref mask now that it is known.
            if self.settle_args(self.frames.len().wrapping_sub(1), &mut args, callee) { // S-194 C4c
                let top = self.frames.len() - 1;
                self.materialize_arg_places(top, &mut args, Some(callee))?;
            }
            let m = self.module;
            let mut frame = self.pooled_frame(callee, m);
            bind_params(&mut frame, args);
            self.enter_callee(frame)?;
            return Ok(());
        }
        // A function declared by a linked eval/include unit (step 57): resolve it
        // and run its frame in the module that defined it.
        if let Some(&(fmod, idx)) = self.linked_functions.get(LcKey::new(name).as_slice()) {
            let callee = &fmod.functions[idx];
            if self.settle_args(self.frames.len().wrapping_sub(1), &mut args, callee) { // S-194 C4c
                let top = self.frames.len() - 1;
                self.materialize_arg_places(top, &mut args, Some(callee))?;
            }
            let mut frame = self.pooled_frame(callee, fmod);
            bind_params(&mut frame, args);
            self.enter_callee(frame)?;
            return Ok(());
        }
        // Everything below (registry builtins, host builtins) takes arguments
        // by value: R-fetch any deferred place argument, like a native callee.
        // (S-195 cure 71: a builtin is found by its name in any case, like a user function.)
        let lower = LcKey::new(name);
        let name = lower.as_slice(); if crate::disabled_fns::is(name) { return Err(undefined_builtin(written)); } // (lot 99)
        if let Some(r) = self.dyn_ref_builtin(name, &mut args)? { let top = self.frames.len() - 1; self.frames[top].stack.push(r); return Ok(()); } // S-195 lot 19
        if args.iter().any(|a| matches!(a, Zval::ArgPlace(_))) {
            let top = self.frames.len() - 1;
            self.materialize_arg_places(top, &mut args, None)?;
        }
        if let Err(e) = self.zpp(self.frames.len() - 1, name, &mut args) { return Err(self.builtin_thrown(name, &args, e)); }
        match self.registry.get(name) {
            Some(Builtin::Value(f)) => {
                let f = *f;
                // Same __toString precompute as the compiled Op::CallBuiltin
                // path: a string-coercing builtin invoked as a CALLBACK
                // (`array_map('strval', $cookies)`) must still honor
                // Stringable objects.
                if value_builtin_string_coerces(name) {
                    self.stringify_args = self.compute_stringify(&args, false)?;
                } else if value_builtin_string_coerces_deep(name, &args) {
                    self.stringify_args = self.compute_stringify(&args, true)?;
                }
                let line = self.cur_line(self.frames.len() - 1);
                let result = match self.run_value_builtin(f, &args, line) { Ok(r) => r, Err(e) => return Err(self.builtin_thrown(name, &args, e)) };
                let top = self.frames.len() - 1;
                self.frames[top].stack.push(result);
                Ok(())
            }
            Some(Builtin::RefFirst(_)) => Err(PhpError::Error(format!(
                "VM: dynamic call to by-reference builtin {}() is out of slice",
                String::from_utf8_lossy(name)
            ))),
            None => {
                // Host builtins (call-a-callable / introspection / preg / date / …)
                // live outside the stateless `registry`; resolve the value-returning
                // family here so a host builtin works as a dynamic string callable
                // (`$fn='preg_quote'; $fn(...)`, `call_user_func`, `array_map`) and via
                // the namespaced-fallback path. Arguments are by value, exactly as the
                // compiled `Op::CallHostBuiltin` path passes them.
                if let Some(canon) = host_builtin_canonical(name) {
                    let at = self.native_enter(&Rc::from(canon), &args, None); // S-195 p.96: reached by NAME, a frame of the trace all the same
                    let r = self.dispatch_host_builtin(canon, args); let result = self.native_leave(at, r)?;
                    let top = self.frames.len() - 1;
                    self.frames[top].stack.push(result);
                    return Ok(());
                }
                // `current`/`key` read the cursor without moving it — their
                // parameter lost the `&` in PHP 8.1, so a dynamic string
                // callable (`array_map('current', $rows)`) passes the array
                // by value. The pointer-MOVING family keeps the error below,
                // exactly as PHP refuses a by-ref arg it cannot bind.
                // §3.19-bis (S-127): the by-ref-out process family resolves
                // as a DYNAMIC string callable too (Composer's
                // Silencer::call('exec', "sudo -K …")). Arguments travel BY
                // VALUE: a supplied by-ref position cannot bind, so it warns
                // exactly like Zend's trampoline ("must be passed by
                // reference, value given" — oracle-probed on
                // call_user_func('proc_open', …), which RUNS and returns the
                // resource with the pipes lost) and the call proceeds; the
                // out-values are discarded.
                if let Some((canon, refpos)) = host_builtin_out_dynamic(name) {
                    let line = self.cur_line(self.frames.len() - 1);
                    for &(i, pname) in refpos {
                        if args.len() > i {
                            let msg = format!(
                                "{}(): Argument #{} (${}) must be passed by reference, value given",
                                String::from_utf8_lossy(canon),
                                i + 1,
                                String::from_utf8_lossy(pname),
                            );
                            self.raise_diagnostic(2, &msg, line)?;
                        }
                    }
                    let (result, _out, _out2) =
                        self.dispatch_host_builtin_out(canon, args, 1)?;
                    let top = self.frames.len() - 1;
                    self.frames[top].stack.push(result);
                    return Ok(());
                }
                if name.eq_ignore_ascii_case(b"array_multisort") { let r = self.named_multisort(args)?; let top = self.frames.len() - 1; self.frames[top].stack.push(r); return Ok(()); }
                if let Some(canon) = host_builtin_ref_first(name) {
                    if canon == b"current" || canon == b"key" || canon == b"pos" {
                        let mut a0 = args
                            .into_iter()
                            .next()
                            .unwrap_or(Zval::Null)
                            .deref_clone();
                        let op =
                            if canon == b"current" { PtrOp::Current } else if canon == b"pos" { PtrOp::Pos } else { PtrOp::Key };
                        let r = array_pointer_apply(&mut a0, op); let result = if r.is_ok() { r? } else { self.object_pointer(&a0, op, r)? }; // (lot 98)
                        let top = self.frames.len() - 1;
                        self.frames[top].stack.push(result);
                        return Ok(());
                    }
                }
                // S-145 sonda-B: il builtin dei prezzi esiste SOLO nella
                // build probe `sonda-price` (mai in HOST_BUILTIN_NAMES: in
                // parità il nome resta undefined e get_defined_functions
                // non lo elenca). Il driver lo chiama come string-callable,
                // che arriva QUI per costruzione.
                #[cfg(feature = "sonda-price")]
                if name == b"__phpr_sonda_b" {
                    let result = self.ho_sonda_b(args)?;
                    let top = self.frames.len() - 1;
                    self.frames[top].stack.push(result);
                    return Ok(());
                }
                Err(undefined_builtin(written))
            }
        }
    }

    /// Dispatch an unqualified namespaced call by name, performing PHP's two-step
    /// lookup: try the namespaced `name` first, then the global `fallback`. A
    /// namespaced function defined in another compilation unit (autoloaded /
    /// included) is registered in `linked_functions`, so it binds here even though
    /// the compiler could not resolve it statically. When neither is callable the
    /// catchable "Call to undefined function" reports the namespaced `name`, exactly
    /// as PHP does (`N\foo()` rather than the bare `foo()`).
    pub(super) fn invoke_named_fallback(
        &mut self,
        name: &[u8],
        fallback: &[u8],
        args: Vec<Zval>,
    ) -> Result<(), PhpError> {
        if self.is_name_callable(name) {
            self.invoke_named(name, args)
        } else if self.is_name_callable(fallback) {
            self.invoke_named(fallback, args)
        } else {
            Err(undefined_builtin(name))
        }
    }

    /// Enter a freshly-built callee `frame`: if its body is a generator,
    /// materialise a `Generator` handle on the caller's operand stack instead of
    /// running it (GEN); otherwise push it to run. The caller is the current top
    /// frame, so this is called *before* `frame` is pushed.
    pub(super) fn enter_callee(&mut self, frame: Frame<'m>) -> Result<(), PhpError> {
        // WP-37 fast path: a simple-call callee has nothing per-call that can
        // raise or divert — no hint coercion (the call-line / strict-mode
        // captures below feed only its TypeError), no variadic pack, not a
        // generator. Just push the frame.
        if frame.func.simple_call {
            if log::log_enabled!(target: "phpr::call", log::Level::Trace) {
                log::trace!(
                    target: "phpr::call",
                    "enter {}() (depth {})",
                    String::from_utf8_lossy(&frame.func.name),
                    self.frames.len() + 1
                );
            }
            self.frames.push(frame);
            return Ok(());
        }
        // The call site is the caller's current line, reported in an arg TypeError
        // (captured before the callee frame is pushed). There may be NO caller
        // frame: an output-buffer callback (`ob_gzhandler`) invoked by the final
        // buffer flush runs after `main` has returned and the frame stack is
        // empty — treat that as line 0 rather than underflowing to `usize::MAX`.
        let call_line = self.frames.len().checked_sub(1).map(|i| self.cur_line(i)).unwrap_or(0);
        // strict_types governs the CALL SITE's unit (Zend: the caller's file
        // decides argument coercion) — captured before the callee is pushed. A
        // strict main script must not leak strictness into weak vendor units.
        // S-194: a callee entered by a host builtin (`array_map`, `usort`…) is always weak, like a call from a Zend internal function.
        let caller_strict =
            !self.host_weak && self.frames.last().map(|f| f.module.strict && f.func.file.as_ref() != b"prelude").unwrap_or(self.module.strict); if self.cb_refs { self.cb_ref_warn(&frame, call_line)?; }
        // Push the callee frame, then coerce/check each by-value argument against
        // its declared hint *within* that frame (step 14 / 16): PHP throws an
        // argument TypeError inside the function, so its stack trace shows this call
        // and "thrown in" reports the definition line. By-reference and variadic
        // slots are left untouched; an omitted (`Undef`) optional argument is
        // coerced later, when the default prologue fills it.
        if !frame.func.attributes.is_empty() && frame.ext().is_none_or(|e| e.named_hole.is_none()) { self.deprecated_notice(frame.func, frame.module, frame.class, call_line)?; self.nodiscard_notice(frame.func, frame.module, frame.class, call_line)?; } // S-195: `#[\Deprecated]`, raised in the caller before the callee exists
        self.frames.push(frame);
        let top = self.frames.len() - 1;
        let func = self.frames[top].func;
        if log::log_enabled!(target: "phpr::call", log::Level::Trace) {
            log::trace!(
                target: "phpr::call",
                "enter {}() (depth {})",
                String::from_utf8_lossy(&func.name),
                self.frames.len()
            );
        }
        // S-195: a hole speaks before any coercion of the other arguments: the body's `CheckArity` raises it (a generator's too, as a plain frame).
        if (func.has_hints || func.is_generator || func.variadic_slot.is_some()) && self.frames[top].ext().is_some_and(|e| e.named_hole.is_some()) {
            return Ok(());
        }
        if func.has_hints {
            let (strict, d0) = (caller_strict, self.diags.len());
            for i in 0..func.n_params as usize {
                if Some(i as Slot) == func.variadic_slot {
                    continue;
                }
                let Some(hint) = func.param_hints.get(i).and_then(|h| h.as_ref()) else {
                    continue;
                };
                if matches!(self.frames[top].slots[i], Zval::Undef) {
                    continue;
                }
                // S-194: a typed by-reference parameter checks the REFERENT and writes the coerced value through the reference (Zend's zend_verify_arg_type on the dereferenced zval).
                let by_ref = func.param_by_ref.get(i).copied().unwrap_or(false);
                let val = match (&self.frames[top].slots[i], by_ref) {
                    (Zval::Ref(cell), true) => cell.borrow().clone(),
                    (Zval::ArgPlace(_), true) => continue,
                    (v, _) => v.clone(), // S-195: a plain value a dynamic call left on a by-reference parameter is checked like any other
                };
                let val = if strict { val } else { self.internal_null_arg(func, i, hint, val) }; match self.coerce_or_check_hint(val, &hint, strict) {
                    // The frame stays pushed on the error path so the unwind's trace
                    // capture includes this call; unwind then pops it.
                    Ok(mut c) if by_ref => {
                        if let Zval::Ref(cell) = &self.frames[top].slots[i] {
                            // S-195: the strict union widening (int to float) is for values passed by copy; through a reference the argument is refused, as before the cure.
                            if strict && matches!(c, Zval::Double(_)) && matches!(hint.kind, HintKind::Union(_)) && matches!(&*cell.borrow(), Zval::Long(_)) && !self.ref_is_callers_own(top, cell) {
                                return Err(self.byref_widen_error(func, i, &hint, "int", call_line)); // (the strict union widening of an int)
                            }
                            // S-195 p.64: a reference some typed property holds is never converted (Zend: "We cannot have conversions for typed refs").
                            if !self.typed_refs.is_empty() && std::mem::discriminant(&*cell.borrow()) != std::mem::discriminant(&c) && self.typed_ref_live(cell) {
                                let given = cell.borrow().value_name_for_error().to_string();
                                return Err(self.byref_widen_error(func, i, &hint, &given, call_line));
                            }
                            if !strict && matches!(c, Zval::Double(_)) { byref_str_reads_int(&cell.borrow(), &hint, &mut self.diags, &mut c); }
                            *cell.borrow_mut() = c;
                        } else {
                            self.frames[top].slots[i] = c;
                        }
                    }
                    Ok(c) => self.frames[top].slots[i] = c,
                    Err(given) => {
                        return Err(self.arg_type_error(
                            func,
                            i + 1,
                            func.param_names.get(i).map(|n| &n[..]),
                            &hint,
                            &given,
                            call_line,
                        ))
                    }
                }
            }
            if self.diags.len() != d0 { self.callee_diags(top, d0); }
        }
        // The variadic pack (`T ...$rest`): each collected element is checked /
        // coerced against the element hint at its true call-argument position — the
        // fixed slots consumed args `0..v`, so pack element #k is argument `v+k+1`
        // (PHP omits the parameter name for a variadic element). A by-reference
        // variadic (`&...$rest`) is left untouched, like a by-ref fixed parameter.
        if let Some(vslot) = func.variadic_slot {
            let v = vslot as usize;
            let by_ref = func.param_by_ref.get(v).copied().unwrap_or(false);
            if !by_ref {
                if let Some(hint) = func.param_hints.get(v).and_then(|h| h.as_ref()) {
                    let strict = caller_strict;
                    let items: Vec<(Key, Zval)> = match &self.frames[top].slots[v] {
                        Zval::Array(a) if a.len() > 0 => { // S-195: the empty pack costs nothing whatever the inliner decides
                            a.iter().map(|(k, val)| (k.clone(), val.clone())).collect()
                        }
                        _ => Vec::new(),
                    };
                    if !items.is_empty() && !((self.frames[top].argc as usize) < v && pack_behind_gap(func, &self.frames[top].slots, v)) {
                        let mut coerced = PhpArray::new();
                        for (idx, (k, val)) in items.into_iter().enumerate() {
                            match self.coerce_or_check_hint(val, &hint, strict) {
                                Ok(c) => coerced.insert(k, c),
                                Err(given) => {
                                    return Err(self.arg_type_error(
                                        func,
                                        v + pack_arg_pos(&k, idx, &coerced) + 1,
                                        None,
                                        &hint,
                                        &given,
                                        call_line,
                                    ))
                                }
                            }
                        }
                        self.frames[top].slots[v] = Zval::Array(Rc::new(coerced));
                    }
                }
            } else if func.param_hints.get(v).is_some_and(|h| h.is_some()) {
                self.check_byref_pack(top, func, v, caller_strict, call_line)?;
            }
        }
        // A generator function materialises a `Generator` handle instead of running:
        // pop the (checked) frame back off and hand it to `make_generator`.
        if func.is_generator && !self.generator_short(func) {
            let mut frame = self.frames.pop().expect("just-pushed generator frame");
            // Honour a return cell (e.g. an `IteratorAggregate::getIterator()` that
            // is itself a generator): the handle goes to the cell, not the stack.
            let ret_cell = frame.ret_cell.take();
            let gen = self.make_generator(frame);
            match ret_cell {
                Some(cell) => *cell.borrow_mut() = gen,
                None => {
                    let caller = self.frames.len() - 1;
                    self.frames[caller].stack.push(gen);
                }
            }
        }
        Ok(())
    }

    /// S-194 C1b: whether the value on top of frame `top`'s operand stack ALREADY has the
    /// function's declared return type as it is — exactly the cases where
    /// `coerce_or_check_hint` hands its input back unchanged and raises nothing. Every
    /// other case (a reference, a union, a coercion, a mismatch, an empty stack) answers
    /// false and the return takes `ret_slow`, unchanged.
    #[inline(never)]
    pub(super) fn ret_hint_exact(&self, top: usize) -> bool {
        let f = &self.frames[top];
        // The structural admission of the fused return (run_loop, `Op::Ret`), shape apart.
        if !(top > 0 && f.flags.bits() == 0 && f.ret_cell.is_none() && f.iters.is_empty() && f.ext.is_none() && f.dyn_vars.is_none()) {
            return false;
        }
        let (Some(hint), Some(v)) = (f.func.ret_hint.as_ref(), f.stack.last()) else { return false };
        self.hint_exact(hint, v)
    }

    /// S-194 C1b/C2: `v` ALREADY has the declared type `hint` as it is — exactly the cases where
    /// `coerce_or_check_hint` hands its input back unchanged and raises nothing.
    #[inline]
    fn hint_exact(&self, hint: &TypeHint, v: &Zval) -> bool {
        use crate::hir::{HintKind, ScalarType};
        match (&hint.kind, v) {
            (_, Zval::Null) => hint.nullable,
            (HintKind::Scalar(ScalarType::Int), Zval::Long(_))
            | (HintKind::Scalar(ScalarType::Float), Zval::Double(_))
            | (HintKind::Scalar(ScalarType::String), Zval::Str(_))
            | (HintKind::Scalar(ScalarType::Bool), Zval::Bool(_))
            | (HintKind::Array, Zval::Array(_))
            | (HintKind::Object, Zval::Object(_)) => true,
            (HintKind::Class(name), Zval::Object(_)) => self.value_satisfies_class(v, name),
            _ => false,
        }
    }

    /// S-194 C2: the `n` arguments on top of frame `top`'s operand stack can enter `callee` (a
    /// [`Func::hints_only`] function, exact arity checked by the caller) through the fast entry: no
    /// deferred place among them, and every argument of a typed parameter already has the declared
    /// type as it is ([`Self::hint_exact`]: never a reference, never a coercion). An untyped
    /// parameter takes any value, as on the `simple_call` entry.
    #[inline(never)]
    pub(super) fn args_hints_exact(&self, callee: &Func, top: usize, n: usize) -> bool {
        let st = &self.frames[top].stack;
        let Some(base) = st.len().checked_sub(n) else { return false };
        callee.param_hints.len() >= n // S-194 C3a: the leading `n` parameters when fewer arguments are passed
            && callee.param_hints.iter().zip(&st[base..]).all(|(h, v)| match h {
                Some(hint) => self.hint_exact(hint, v),
                None => !matches!(v, Zval::ArgPlace(_)),
            })
    }

    /// S-194 C2: `Op::Call` of a [`Func::hints_only`] function at exact arity whose arguments
    /// [`Self::args_hints_exact`] admitted: the `simple_call` entry of `run_loop`, statement for
    /// statement (frame born inside `frames`, arguments decayed straight into the leading slots,
    /// `CheckArity` skipped). `false` = not admitted, nothing touched, the general path runs.
    #[inline(never)]
    pub(super) fn call_typed_fast(&mut self, callee: &'m Func, m: &'m Module, top: usize, n: usize) -> bool {
        if n > callee.n_params as usize || !self.args_hints_exact(callee, top, n) { // S-194 C3a: fewer arguments enter too, at ip 0
            return false;
        }
        if log::log_enabled!(target: "phpr::call", log::Level::Trace) {
            log::trace!(target: "phpr::call", "enter {}() (depth {})", String::from_utf8_lossy(&callee.name), self.frames.len() + 1);
        }
        let (slots, stack) = self.frame_pool.take();
        self.frames.push(Frame::with_buffers(callee, m, slots, stack));
        let (caller, entered) = self.frames.split_at_mut(top + 1);
        let cf = &mut entered[0];
        cf.argc = n as u32;
        for i in (0..n).rev() {
            let a = caller[top].stack.pop().expect("call argument");
            cf.slots[i] = decay_arg(a);
        }
        if n == callee.n_params as usize && matches!(callee.ops.first(), Some(Op::CheckArity { .. })) {
            cf.ip = 1;
        }
        true
    }

    /// S-194 C1b: the fused return of `run_loop`'s `Op::Ret` arm, statement for statement and in
    /// the same order (take, GC notes, `$this` note, clear, truncate, pool, leave probe), for a typed
    /// function whose value [`Self::ret_hint_exact`] admitted. `None` = value pushed on the caller.
    pub(super) fn ret_typed_fused(&mut self, top: usize, baseline: usize) -> Result<Option<RunExit>, PhpError> {
        let f = &mut self.frames[top];
        let ret = f.stack.pop().unwrap_or(Zval::Null);
        let mut slots = std::mem::take(&mut f.slots);
        let mut stack = std::mem::take(&mut f.stack);
        let (vs, this) = (f.func.variadic_slot, f.this.take());
        self.frames.truncate(top); // gone before its locals die (see the fused return of `run_loop`)
        let pr = self.gc_note_slots(vs, &mut slots, Some(top - 1));
        for v in &stack {
            self.gc_note(v);
        }
        if let Some(t) = &this { self.gc_note_this_val(t); }
        slots.clear();
        stack.clear();
        self.frame_pool.put(slots, stack);
        pr?;
        if self.gc_probe_mark < self.gc_buf.len() {
            self.gc_ret_probe(top - 1)?;
        }
        if self.frames.len() == baseline {
            return Ok(Some(RunExit::Returned(ret)));
        }
        self.frames[top - 1].stack.push(ret);
        Ok(None)
    }

    /// The callee's name as PHP renders it in a type error: `Class::method` for a
    /// method (the running callee frame's class), or the bare function name
    /// otherwise. The callee frame is the current top frame at both error sites.
    pub(super) fn qualified_callee_name(&self, f: &Func) -> String {
        let fname = String::from_utf8_lossy(&f.name);
        match self.frames.last().and_then(|fr| fr.class) {
            Some(cid) => format!(
                "{}::{}",
                String::from_utf8_lossy(&self.classes[cid].name),
                fname
            ),
            None => fname.into_owned(),
        }
    }

    /// The catchable `TypeError` PHP raises for a return value that failed scalar
    /// coercion (step 14). `getMessage()` carries no location ("…returned"); the
    /// throwable's file/line are left to default to the faulting `return`
    /// statement's site (PHP reports the *return* line, not the declaration), which
    /// `__toString` renders as the standard "… in <file>:<line>" suffix.
    pub(super) fn return_type_error(&self, f: &Func, hint: &TypeHint, given: &str) -> PhpError {
        // S-194: `static` is reported as the called class (`?P2`, `P|int`), like Zend.
        let called = self.frames.last().and_then(|fr| fr.static_class).and_then(|c| self.classes.get(c)).map(|c| c.name.to_vec());
        let named = |k: &HintKind| match (k, &called) {
            (HintKind::Class(n), Some(c)) if &n[..] == b"static" => HintKind::Class(c[..].into()),
            (HintKind::Class(n), _) => self.closure_scope_hint(n).flatten().map_or_else(|| k.clone(), |c| HintKind::Class(self.classes[c].name[..].into())), _ => k.clone(),
        };
        let kind = match &hint.kind {
            HintKind::Union(ms) => HintKind::Union(ms.iter().map(named).collect()),
            k => named(k),
        };
        PhpError::TypeError(format!(
            "{}(): Return value must be of type {}, {} returned",
            self.qualified_callee_name(f),
            TypeHint { kind, nullable: hint.nullable }.display_name(),
            given,
        ))
    }

    /// The catchable `TypeError` PHP raises for an argument that failed scalar
    /// coercion, matching PHP's exact wording (step 14). `getMessage()` names the
    /// *call* site ("… called in <file> on line <N>"); the throwable's file/line
    /// report the *definition* site, which `__toString` renders as the special
    /// "… and defined in <file>:<line>" suffix. `arg_num` is 1-based; `pname` is
    /// the parameter name (`Some` for a fixed parameter → "Argument #N ($name)…",
    /// `None` for a variadic-pack element → "Argument #N …", matching PHP which
    /// omits the name for a variadic element).
    pub(super) fn arg_type_error(
        &self,
        f: &Func,
        arg_num: usize,
        pname: Option<&[u8]>,
        hint: &TypeHint,
        given: &str,
        call_line: Line,
    ) -> PhpError {
        if let Some(e) = Self::thrown_for_arg() { return e; } // (lot 99)
        let file = String::from_utf8_lossy(&self.module.file).into_owned();
        let named = match pname {
            Some(n) => format!(" (${})", String::from_utf8_lossy(n)),
            None => String::new(),
        };
        let head = format!(
            "{}(): Argument #{}{} must be of type {}, {} given",
            self.qualified_callee_name(f).split('\0').next().unwrap_or_default(), // (Zend prints the whole name as a C string)
            arg_num,
            named,
            hint.display_name(),
            given,
        );
        // A prelude-defined function stands in for a PHP *internal* function,
        // whose argument TypeError has no ", called in …" suffix and reports the
        // call site (not a definition site) — a plain TypeError does exactly that.
        if f.file.as_ref() == b"prelude" {
            return PhpError::TypeError(head);
        }
        PhpError::TypeErrorAt {
            msg: if self.internal_caller() { head } else { format!("{head}, called in {file} on line {call_line}") },
            file: f.file.to_vec().into_boxed_slice(), // where the function is DEFINED (an included file, lot 59)
            line: f.line,
        }
    }
}
