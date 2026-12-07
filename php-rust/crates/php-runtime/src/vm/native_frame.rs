//! The internal-function frame of a Zend trace (`#0 f.php(3): max(Array)`).
//!
//! A builtin runs without a VM frame, so an engine error it raises (a
//! `ValueError` from `max([])`, a `TypeError` from its ZPP) used to get a
//! trace starting at its caller. The call site records the builtin's name and
//! arguments when it fails; the throwable synthesized for that error at the
//! same frame and op renders them as the innermost frame, like Zend's
//! internal-function `zend_execute_data`.

use super::*;

/// The failed builtin call: frame depth, op index and function (address) of
/// its call site, name, args.
pub(super) type NativeFrame = (usize, usize, usize, Box<[u8]>, Vec<Zval>);

/// A running builtin that may call back into PHP: the depth its callees'
/// frames get, its name and args. Zend renders such a callee's call site as
/// `[internal function]` followed by the builtin's own frame.
pub(super) type HostCall = (usize, &'static [u8], Vec<Zval>);

/// The builtins whose callbacks/magic methods get a builtin frame in traces
/// (`call_user_func(_array)` compile to direct calls in Zend: none).
fn calls_back(name: &[u8]) -> Option<&'static [u8]> {
    macro_rules! names { ($($n:literal),* $(,)?) => { match name { $( $n => Some($n), )* _ => None } } }
    names!(
        b"array_all", b"array_any", b"array_diff_uassoc", b"array_diff_ukey", b"array_filter", b"array_find",
        b"array_find_key", b"array_intersect_uassoc", b"array_intersect_ukey", b"array_map", b"array_reduce",
        b"array_udiff", b"array_udiff_assoc", b"array_udiff_uassoc", b"array_uintersect", b"array_uintersect_assoc",
        b"array_uintersect_uassoc", b"array_walk", b"array_walk_recursive", b"class_exists", b"enum_exists",
        b"forward_static_call", b"forward_static_call_array", b"interface_exists", b"iterator_apply",
        b"iterator_count", b"iterator_to_array", b"json_encode", b"mb_ereg_replace_callback",
        b"preg_replace_callback", b"preg_replace_callback_array", b"serialize", b"spl_autoload_call",
        b"trait_exists", b"uasort", b"uksort", b"unserialize", b"usort",
    )
}

impl Vm<'_> {
    /// Pass `r` through; an engine error (not a user throw, exit or fatal)
    /// first records the builtin's frame for the trace.
    pub(super) fn native_err(&mut self, top: usize, name: &[u8], args: &[Zval], r: Result<Zval, PhpError>) -> Result<Zval, PhpError> {
        if let Err(e) = &r {
            if !matches!(e, PhpError::Thrown(_) | PhpError::Exit(_) | PhpError::FatalAt { .. }) {
                // Zend compiles call_user_func(_array) to a direct call: no frame.
                if matches!(name, b"call_user_func" | b"call_user_func_array") {
                    return r;
                }
                // A compile-time arity error names the builtin in its message;
                // the call's own args are gone (exact for the common 0-arg case).
                if name == b"__arity_error" {
                    let msg = match e { PhpError::ArgumentCountError(m) | PhpError::Error(m) | PhpError::TypeError(m) => m.as_bytes(), _ => b"" };
                    let Some(p) = msg.windows(2).position(|w| w == b"()") else { return r };
                    let (shown, func) = (msg[..p].to_vec().into_boxed_slice(), &*self.frames[top].func as *const _ as usize);
                    self.native_frame = Some((top + 1, self.frames[top].ip, func, shown, Vec::new()));
                    return r;
                }
                if name.starts_with(b"__") {
                    return r;
                }
                self.record_native_frame(top, name, args);
            }
        }
        r
    }

    /// Record builtin `name`'s frame for the trace of the error it raises at
    /// frame `top` (also for a builtin that synthesizes its own exception).
    pub(super) fn record_native_frame(&mut self, top: usize, name: &[u8], args: &[Zval]) {
        let display = name.rsplit(|&b| b == b'\\').next().unwrap_or(name);
        let func = &*self.frames[top].func as *const _ as usize;
        self.native_frame = Some((top + 1, self.frames[top].ip, func, display.into(), args.iter().map(Zval::deref_clone).collect()));
    }

    /// A frame's backtrace args; an include/require unit frame (no params)
    /// carries the included file, like Zend's ZEND_INCLUDE_OR_EVAL frame.
    pub(super) fn unit_frame_args(&self, k: usize) -> Vec<Zval> {
        let f = &self.frames[k];
        match f.unit_call() {
            Some(_) if f.func.name.is_empty() => vec![Zval::Str(PhpStr::new(f.func.file.to_vec()))],
            _ => self.current_frame_args(k),
        }
    }

    /// The recorded builtin frame, if it belongs to the op now faulting.
    pub(super) fn native_frame_here(&self) -> Option<&NativeFrame> {
        let n = self.frames.len();
        self.native_frame.as_ref().filter(|nf| {
            n > 0 && nf.0 == n && nf.1 == self.frames[n - 1].ip && nf.2 == &*self.frames[n - 1].func as *const _ as usize
        })
    }

    /// Render the recorded frame as trace entry `#0` (string + array form).
    pub(super) fn push_native_frame(&self, s: &mut Vec<u8>, arr: &mut PhpArray) -> bool {
        let Some((n, _, _, name, args)) = self.native_frame_here() else { return false };
        let file = self.frame_file(n - 1).to_vec();
        let line = self.cur_line(n - 1) as i64;
        let joined = args.iter().map(format_bt_arg).collect::<Vec<_>>().join(", ");
        s.extend_from_slice(&file);
        s.extend_from_slice(format!("({line}): ").as_bytes());
        s.extend_from_slice(name);
        s.extend_from_slice(format!("({joined})\n").as_bytes());
        let mut fr = PhpArray::new();
        fr.insert(Key::from_bytes(b"file"), Zval::Str(PhpStr::new(file)));
        fr.insert(Key::from_bytes(b"line"), Zval::Long(line));
        insert_fn_name(&mut fr, name);
        let mut a = PhpArray::new();
        for v in args {
            let _ = a.append(v.clone());
        }
        fr.insert(Key::from_bytes(b"args"), Zval::Array(Rc::new(a)));
        let _ = arr.append(Zval::Array(Rc::new(fr)));
        true
    }

    /// Record a running builtin that may call back (see [`HostCall`]); returns
    /// whether it was recorded (the caller pops it after the call).
    pub(super) fn host_call_enter(&mut self, name: &[u8], args: &[Zval]) -> bool {
        let Some(name) = calls_back(name) else { return false };
        self.host_calls.push((self.frames.len(), name, args.iter().map(Zval::deref_clone).collect()));
        true
    }

    /// The running builtin whose callee is frame `k`, if any.
    pub(super) fn host_call_at(&self, k: usize) -> Option<&HostCall> {
        self.host_calls.iter().rev().find(|h| h.0 == k)
    }

    /// [`Self::host_call_enter`] for a by-reference-first builtin (`usort`):
    /// the shown first arg is the array in the caller's slot.
    pub(super) fn host_call_enter_ref(&mut self, name: &[u8], slot: Slot, rest: &[Zval]) -> bool {
        if calls_back(name).is_none() {
            return false;
        }
        let top = self.frames.len() - 1;
        let mut shown = vec![self.frames[top].slots.get(slot as usize).map(Zval::deref_clone).unwrap_or(Zval::Null)];
        shown.extend(rest.iter().cloned());
        self.host_call_enter(name, &shown)
    }

    /// Pop the record [`Self::host_call_enter`] pushed (if it did), passing `r` through.
    /// An engine error raised in the called-back frame (still on the stack: an
    /// argument TypeError) becomes its throwable NOW, while the record still
    /// puts `[internal function]` + the builtin's frame into its trace.
    pub(super) fn host_call_leave<T: HostResult>(&mut self, rec: bool, mut r: T) -> T {
        if rec {
            if self.host_calls.last().is_some_and(|h| self.frames.len() > h.0) {
                if let Some(e) = r.host_err() {
                    self.eager_throwable(e);
                }
            }
            self.host_calls.pop();
        }
        r
    }

    /// Synthesize engine error `e`'s throwable at the current frames (as
    /// `unwind` would), replacing `e` by the thrown object.
    pub(super) fn eager_throwable(&mut self, e: &mut PhpError) {
        if matches!(e, PhpError::Thrown(_) | PhpError::Exit(_) | PhpError::FatalAt { .. }) {
            return;
        }
        let name = e.class_name().to_ascii_lowercase();
        let msg = e.message().to_owned();
        let loc = e.loc_override().map(|(f, l)| (f.to_vec(), l));
        let Some(cid) = self.class_index.get(name.as_bytes()).copied() else { return };
        if let Ok(v) = self.synthesize_throwable_at(cid, &msg, loc) {
            *e = PhpError::Thrown(v);
        }
    }

    /// Trace entry `#i` for the builtin `h` that called the previous entry back.
    pub(super) fn push_host_frame(s: &mut Vec<u8>, arr: &mut PhpArray, i: &mut usize, file: &[u8], line: i64, h: &HostCall) {
        let (_, name, args) = h;
        let joined = args.iter().map(format_bt_arg).collect::<Vec<_>>().join(", ");
        s.extend_from_slice(format!("#{i} ").as_bytes());
        s.extend_from_slice(file);
        s.extend_from_slice(format!("({line}): ").as_bytes());
        s.extend_from_slice(name);
        s.extend_from_slice(format!("({joined})\n").as_bytes());
        let mut fr = PhpArray::new();
        fr.insert(Key::from_bytes(b"file"), Zval::Str(PhpStr::new(file.to_vec())));
        fr.insert(Key::from_bytes(b"line"), Zval::Long(line));
        insert_fn_name(&mut fr, name);
        let mut a = PhpArray::new();
        for v in args {
            let _ = a.append(v.clone());
        }
        fr.insert(Key::from_bytes(b"args"), Zval::Array(Rc::new(a)));
        let _ = arr.append(Zval::Array(Rc::new(fr)));
        *i += 1;
    }

    /// The `debug_backtrace` entry of builtin `h` (see [`Self::push_host_frame`]).
    pub(super) fn host_bt_frame(h: &HostCall, file: php_types::ZStr, line: Line, ignore_args: bool) -> BtFrame {
        let (class, function) = split_method(h.1);
        BtFrame {
            internal: false,
            function: PhpStr::new(function.to_vec()),
            file,
            line,
            class: class.map(PhpStr::new),
            is_static: h.1.windows(2).any(|w| w == b"::"),
            object: None,
            args: if ignore_args { Vec::new() } else { h.2.clone() },
            is_eval: false,
        }
    }
}

/// The error of a host builtin's result, whatever its shape.
pub(super) trait HostResult {
    fn host_err(&mut self) -> Option<&mut PhpError>;
}
impl<T> HostResult for Result<T, PhpError> {
    fn host_err(&mut self) -> Option<&mut PhpError> {
        self.as_mut().err()
    }
}
impl<T> HostResult for Option<Result<T, PhpError>> {
    fn host_err(&mut self) -> Option<&mut PhpError> {
        self.as_mut().and_then(|r| r.as_mut().err())
    }
}

/// A shown builtin name `Class->method` as (class, function).
fn split_method(name: &[u8]) -> (Option<&[u8]>, &[u8]) {
    match name.windows(2).position(|w| w == b"->" || w == b"::") {
        Some(p) => (Some(&name[..p]), &name[p + 2..]),
        None => (None, name),
    }
}

/// The `function` (and `class`/`type`) keys of a builtin's trace frame.
fn insert_fn_name(fr: &mut PhpArray, name: &[u8]) {
    let (class, function) = split_method(name);
    fr.insert(Key::from_bytes(b"function"), Zval::Str(PhpStr::new(function.to_vec())));
    if let Some(c) = class {
        fr.insert(Key::from_bytes(b"class"), Zval::Str(PhpStr::new(c.to_vec())));
        let ty: &[u8] = if name.windows(2).any(|w| w == b"::") { b"::" } else { b"->" };
        fr.insert(Key::from_bytes(b"type"), Zval::Str(PhpStr::new(ty.to_vec())));
    }
}

/// `#[\SensitiveParameter]` (by its resolved name).
fn is_sensitive(a: &crate::bytecode::CompiledAttribute) -> bool {
    a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"SensitiveParameter")
}

impl<'m> Vm<'m> {
    /// Zend replaces each argument bound to a `#[\SensitiveParameter]`
    /// parameter (every argument of a sensitive variadic) by a fresh
    /// `SensitiveParameterValue` when it captures a trace, innermost frame
    /// first. Returns `(frame, arg index, wrapper)` for [`Self::apply_sensitive`].
    pub(super) fn sensitive_args(&mut self) -> Vec<(usize, usize, Zval)> {
        let mut out = Vec::new();
        for k in (1..self.frames.len()).rev() {
            let func: &'m Func = self.frames[k].func;
            if !func.param_attributes.iter().any(|v| v.iter().any(is_sensitive)) {
                continue;
            }
            let flags: Vec<bool> = func.param_attributes.iter().map(|v| v.iter().any(is_sensitive)).collect();
            let variadic = func.variadic_slot.map(|v| v as usize);
            for (i, a) in self.unit_frame_args(k).into_iter().enumerate() {
                let p = match variadic {
                    Some(v) if i >= v => v,
                    _ => i,
                };
                if flags.get(p).copied().unwrap_or(false) {
                    if let Some(w) = self.sensitive_value(a) {
                        out.push((k, i, w));
                    }
                }
            }
        }
        out
    }

    fn sensitive_value(&mut self, v: Zval) -> Option<Zval> {
        let cid = self.class_index.get(&b"sensitiveparametervalue"[..]).copied()?;
        let obj = self.alloc_object(cid).ok()?;
        if let Zval::Object(o) = &obj {
            o.borrow_mut().props.set(self.host_prop_key(cid, b"value").as_slice(), v);
        }
        Some(obj)
    }

    /// Frame `k`'s trace args with its sensitive ones swapped for their wrappers.
    pub(super) fn apply_sensitive(mut args: Vec<Zval>, k: usize, sens: &[(usize, usize, Zval)]) -> Vec<Zval> {
        for (_, i, w) in sens.iter().filter(|s| s.0 == k) {
            if let Some(slot) = args.get_mut(*i) {
                *slot = w.clone();
            }
        }
        args
    }
}
