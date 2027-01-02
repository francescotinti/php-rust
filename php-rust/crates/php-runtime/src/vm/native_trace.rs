//! S-195 p.96 — internal functions in a trace. In Zend an internal function that is running is a frame like any other:
//! it shows with its name and arguments, and the user frame it calls has `[internal function]` for a call site
//! (`zend_fetch_debug_backtrace`). The VM has no frame for a native call, so each one that may re-enter PHP leaves a
//! mark here while it runs; the two trace builders interleave the marks with the frames.

use super::{trace_names::BtArgs, BtFrame, PhpError, Slot, Vm};

thread_local! {
    /// (lot 61) See [`Vm::via_method`].
    static VIA_METHOD: std::cell::Cell<bool> = const { std::cell::Cell::new(false) };
}
use php_types::{Key, PhpArray, PhpStr, Zval};
use std::rc::Rc;

#[path = "debug_info.rs"]
mod debug_info;
#[path = "reflect_trace.rs"]
mod reflect_trace;

/// What a mark shows as the function: a host builtin by its name, or a native method of `Generator` / `Fiber`.
pub(super) enum NativeName {
    Host(Rc<[u8]>),
    Method(&'static [u8], &'static [u8]),
}

/// One native call in flight. `depth` is the frame count when it was entered: frame `depth - 1` called it, the frames
/// from `depth` up are what it called.
pub(super) struct NativeCall {
    pub(super) depth: usize,
    name: NativeName,
    args: Vec<Zval>,
}

/// The native methods a trace names, as Zend spells them.
const METHODS: [&[u8]; 15] = [
    b"current", b"key", b"next", b"valid", b"rewind", b"send", b"throw", b"getReturn", b"start", b"resume", b"isStarted", b"isSuspended",
    b"isRunning", b"suspend", b"__construct",
];

impl<'m> Vm<'m> {
    /// Enter host builtin `name`: returns what [`Vec::truncate`] takes to leave it. `slot` is the by-reference first
    /// argument of the `usort` family, which lives in the caller's frame. `call_user_func[_array]` leave no mark:
    /// Zend compiles them into the call itself.
    pub(super) fn native_enter(&mut self, name: &Rc<[u8]>, args: &[Zval], slot: Option<Slot>) -> usize {
        let at = self.native_calls.len();
        if matches!(&name[..], b"call_user_func" | b"call_user_func_array" | b"__fiber_cb" | b"__sp_ok" | b"__sp_undef" | b"__sp_bind" | b"__var_bind" | b"__var_unset" | b"__var_setref" | b"__var_peek" | b"__ret_none" | b"__ret_typed" | b"__tmp_args" | b"__class_val" | b"__const_ty" | b"__scope_class" | b"__trait_dep" | b"__link_note" | b"__ce_obj" | b"__ce_name" | b"__ce_hold" | b"__ce_operand" | b"__hook_dep" | b"__hook_arg" | b"__sweep_now" | b"__spl_it" | b"__spl_gone" | b"__spl_iter") { // (__sp_ok: the hidden guard of a silent static read)
            return at;
        }
        let mut shown = Vec::with_capacity(args.len() + 1);
        if let (Some(s), Some(f)) = (slot, self.frames.last()) {
            shown.extend(f.slots.get(s as usize).map(|v| v.deref_clone()));
        }
        shown.extend(args.iter().cloned());
        self.native_calls.push(NativeCall { depth: self.frames.len(), name: NativeName::Host(match name.strip_prefix(b"\\") { Some(n) => n.into(), None => Rc::clone(name) }), args: shown }); // the weak alias `\call_user_func` shows unqualified
        at
    }

    /// Enter a native method of `Generator` or `Fiber` (same contract as [`Self::native_enter`]).
    pub(super) fn native_method(&mut self, class: &'static [u8], method: &[u8], args: &[Zval]) -> usize {
        let at = self.native_calls.len();
        if let Some(m) = METHODS.iter().find(|m| m.eq_ignore_ascii_case(method)) {
            self.native_calls.push(NativeCall { depth: self.frames.len(), name: NativeName::Method(class, m), args: args.to_vec() });
        }
        at
    }

    /// Mark builtin `name` as running, whatever it is (lot 99: [`Self::native_enter`] leaves `call_user_func` out), unless it is marked.
    pub(super) fn native_mark(&mut self, name: &[u8], args: &[Zval]) {
        if matches!(self.native_calls.last(), Some(NativeCall { depth, name: NativeName::Host(n), .. }) if *depth == self.frames.len() && &n[..] == name) { return; }
        self.native_calls.push(NativeCall { depth: self.frames.len(), name: NativeName::Host(Rc::from(name)), args: args.to_vec() });
    }

    /// Mark `Closure::fromCallable()` as running (lot 99; same contract as [`Self::native_enter`]).
    pub(super) fn native_from_callable(&mut self, args: &[Zval]) -> usize {
        let at = self.native_calls.len();
        self.native_calls.push(NativeCall { depth: self.frames.len(), name: NativeName::Method(b"Closure", b"fromCallable"), args: args.to_vec() });
        at
    }

    /// Leave a native call. One that throws of its own is a frame of the trace: its engine error becomes the Throwable
    /// here, while the mark still stands (`unwind` would only make it once the mark is gone).
    #[inline]
    pub(super) fn native_leave<T>(&mut self, at: usize, r: Result<T, PhpError>) -> Result<T, PhpError> {
        let r = match r {
            Err(e) if self.native_calls.len() > at => Err(self.native_failed(at, e)),
            r => r,
        };
        self.native_calls.truncate(at);
        r
    }

    /// The arguments of a host builtin are refused: a frame of the trace like any other failure of its own.
    pub(super) fn zpp_native(&mut self, top: usize, name: &[u8], args: &mut [Zval]) -> Result<(), PhpError> {
        match self.zpp(top, name, args) {
            Err(e) => Err(self.builtin_thrown(name, args, e)),
            ok => ok,
        }
    }

    /// The native call marked at `at` failed. `get_class` with at most one argument is an opcode in Zend: no frame.
    #[cold]
    #[inline(never)]
    fn native_failed(&mut self, at: usize, e: PhpError) -> PhpError {
        if matches!(&self.native_calls[at], NativeCall { name: NativeName::Host(n), args, .. } if &n[..] == b"get_class" && args.len() <= 1) {
            return e;
        }
        self.native_thrown(e)
    }

    /// The Throwable of an engine error, made now (the resolution of `unwind`) and left in the stash `unwind` takes it
    /// from: the error itself travels on unchanged. One already made deeper (under a callback) stays.
    #[cold]
    #[inline(never)]
    fn native_thrown(&mut self, e: PhpError) -> PhpError {
        if matches!(e, PhpError::Thrown(_) | PhpError::Exit(_) | PhpError::FatalAt { .. }) {
            return e;
        }
        self.uncaught_throwable = self.premade(&e).or_else(|| {
            let loc = e.loc_override().map(|(f, l)| (f.to_vec(), l));
            let cid = self.class_index.get(e.class_name().to_ascii_lowercase().as_bytes()).copied()?;
            self.synthesize_throwable_at(cid, &e.message().to_owned(), loc).ok()
        });
        e
    }

    /// The stashed Throwable, if it is the one of engine error `e` (its class, its message); any other is stale — its
    /// error was dropped on the way — and is forgotten.
    pub(super) fn premade(&mut self, e: &PhpError) -> Option<Zval> {
        let pre = self.uncaught_throwable.take()?;
        let msg = e.message();
        let msg = php_types::anon_scrub(msg).unwrap_or_else(|| msg.to_owned());
        let same = match &pre {
            Zval::Object(o) => {
                let o = o.borrow();
                o.class_name.as_bytes().eq_ignore_ascii_case(e.class_name().as_bytes())
                    && matches!(o.props.get(b"message"), Some(Zval::Str(s)) if s.as_bytes() == msg.as_bytes())
            }
            _ => false,
        };
        if !same {
            self.gc_note(&pre);
        }
        same.then_some(pre)
    }

    /// Throwable `v` is in flight: a stash that is not `v` is stale. Returns `v`.
    pub(super) fn premade_only(&mut self, v: &Zval) -> Zval {
        if let (Some(Zval::Object(s)), Zval::Object(o)) = (&self.uncaught_throwable, v) {
            if !Rc::ptr_eq(s, o) {
                let stale = self.uncaught_throwable.take();
                stale.iter().for_each(|s| self.gc_note(s));
            }
        }
        v.clone()
    }

    /// A compiled call of a registry builtin failed. The functions Zend compiles into an opcode of their own
    /// (`zend_try_compile_special_func_ex`, at that arity) are no call there, hence no frame.
    #[cold]
    #[inline(never)]
    pub(super) fn builtin_failed(&mut self, name: &[u8], args: &[Zval], e: PhpError) -> PhpError {
        const OPCODES: [(&[u8], usize); 6] = [(b"strlen", 1), (b"count", 1), (b"sizeof", 1), (b"get_class", 1), (b"array_key_exists", 2), (b"strval", 1)];
        if OPCODES.iter().any(|(n, argc)| *argc == args.len() && name.eq_ignore_ascii_case(n)) {
            return e;
        }
        self.builtin_thrown(name, args, e)
    }

    /// A registry builtin failed: it has no mark while it runs (it never re-enters PHP), so it gets one for the time
    /// its error becomes a Throwable.
    /// [`Self::builtin_thrown`] for a builtin whose first argument is by reference (lot 96).
    #[cold]
    #[inline(never)]
    pub(super) fn ref_thrown(&mut self, name: &[u8], first: Zval, rest: Vec<Zval>, e: PhpError) -> PhpError {
        let args: Vec<Zval> = std::iter::once(first.deref_clone()).chain(rest).collect();
        self.builtin_thrown(name, &args, e)
    }

    #[cold]
    #[inline(never)]
    pub(super) fn builtin_thrown(&mut self, name: &[u8], args: &[Zval], e: PhpError) -> PhpError {
        if name == b"__array_slice_sent" { return e; } // (lot 97) an opcode in Zend: no frame
        let at = self.native_calls.len();
        self.native_calls.push(NativeCall { depth: self.frames.len(), name: NativeName::Host(Rc::from(name)), args: args.to_vec() });
        let e = self.native_thrown(e);
        self.native_calls.truncate(at);
        e
    }

    /// The frame whose line is the call site of mark `m`; `None` when the caller is the prelude (machinery Zend has
    /// no frame for) or an inert filler.
    fn native_caller(&self, m: &NativeCall) -> Option<usize> {
        let site = self.trace_caller(m.depth)?;
        (self.frames[site].func.file.as_ref() != b"prelude").then_some(site)
    }

    /// Whether frame `k` was entered by an internal function that a trace shows: its call site is `[internal function]`.
    pub(super) fn native_site(&self, k: usize) -> bool {
        self.native_calls.iter().any(|m| m.depth == k && self.native_caller(m).is_some())
    }

    /// (lot 61) `$closure->__invoke(…)` and `$closure->call(…)` reach the closure through an internal method: its
    /// argument TypeError has no «called in». The mark lives for the binding of that one call.
    pub(super) fn via_method<T>(&mut self, f: impl FnOnce(&mut Self) -> T) -> T {
        let outer = VIA_METHOD.with(|c| c.replace(true));
        let r = f(self);
        VIA_METHOD.with(|c| c.set(outer));
        r
    }

    /// Whether the running frame was called by internal code — a host builtin that a trace shows, or the prelude standing
    /// in for one: Zend's argument TypeError then has no «called in» (S-195 lot 40).
    pub(super) fn internal_caller(&self) -> bool {
        let top = self.frames.len() - 1;
        VIA_METHOD.with(|c| c.get()) || self.native_site(top) || self.trace_caller(top).is_some_and(|c| self.frames[c].func.file.as_ref() == b"prelude")
    }

    /// The marks frame `k` is running (innermost first), each with its call-site frame — `None` when another internal
    /// function called it (`array_map('strlen', …)`: `[internal function]`). `skip` leaves out the ones at that
    /// depth: the running `debug_backtrace()` itself.
    fn natives_of(&self, k: usize, skip: usize) -> Vec<(&NativeCall, Option<usize>)> {
        let marks = self.native_calls.iter().rev().filter(|m| m.depth == k + 1 && m.depth != skip);
        let mut shown: Vec<_> = marks.filter_map(|m| self.native_caller(m).map(|site| (m, Some(site)))).collect();
        let outer = shown.len().saturating_sub(1);
        shown[..outer].iter_mut().for_each(|s| s.1 = None);
        shown
    }

    /// `debug_backtrace()`: the entries of the internal functions frame `k` is running (`skip`: see [`Self::natives_of`]).
    pub(super) fn native_frames(&self, k: usize, skip: usize, limit: usize, ignore_args: bool, out: &mut Vec<BtFrame>) {
        for (m, site) in self.natives_of(k, skip) {
            if limit != 0 && out.len() == limit {
                return;
            }
            let (class, function) = match &m.name {
                NativeName::Host(n) => (None, PhpStr::new(&n[..])),
                NativeName::Method(c, f) => (Some(PhpStr::new(&c[..])), PhpStr::new(&f[..])),
            };
            out.push(BtFrame {
                function,
                file: PhpStr::new(site.map_or(&b""[..], |s| &self.frames[s].module.file[..])),
                line: site.map_or(0, |s| self.cur_line(s)),
                class,
                is_static: matches!(&m.name, NativeName::Method(_, f) if matches!(*f, b"suspend" | b"fromCallable")), internal: site.is_none(),
                object: match &m.name {
                    // (lot 99) the fiber this call is running
                    NativeName::Method(b"Fiber", b"start" | b"resume" | b"throw") => self.fiber_stack.iter().find(|c| c.baseline == m.depth).map(|c| c.obj.clone()),
                    _ => None,
                },
                args: if ignore_args { Default::default() } else { BtArgs::plain(m.args.clone()) },
                is_eval: false,
            });
        }
    }

    /// A Throwable's trace: the lines and the entries of the internal functions frame `k` is running.
    pub(super) fn native_trace(&self, k: usize, i: &mut usize, s: &mut Vec<u8>, arr: &mut PhpArray) {
        for (m, site) in self.natives_of(k, usize::MAX) {
            let at = site.map(|s| {
                let caller_file = &self.frames[s].func.file;
                (if caller_file.is_empty() { &self.module.file[..] } else { &caller_file[..] }, self.cur_line(s) as i64)
            });
            let args = BtArgs::plain(m.args.clone());
            let (class, function): (Option<&[u8]>, &[u8]) = match &m.name {
                NativeName::Host(n) => (None, &n[..]),
                NativeName::Method(c, f) => (Some(c), f),
            };
            s.extend_from_slice(format!("#{i} ").as_bytes());
            match at {
                Some((file, line)) => {
                    s.extend_from_slice(file);
                    s.extend_from_slice(format!("({line}): ").as_bytes());
                }
                None => s.extend_from_slice(b"[internal function]: "),
            }
            let ty: &[u8] = if matches!(function, b"suspend" | b"fromCallable") { b"::" } else { b"->" }; // the static native methods
            if let Some(c) = class {
                s.extend_from_slice(c);
                s.extend_from_slice(ty);
            }
            s.extend_from_slice(function);
            let no_args = super::ini::BT_NO_ARGS.with(|c| c.get());
            s.extend_from_slice(if no_args { "()\n".to_string() } else { format!("({})\n", args.joined()) }.as_bytes());
            let mut fr = PhpArray::new();
            if let Some((file, line)) = at {
                fr.insert(Key::from_bytes(b"file"), Zval::Str(PhpStr::new(file.to_vec())));
                fr.insert(Key::from_bytes(b"line"), Zval::Long(line));
            }
            fr.insert(Key::from_bytes(b"function"), Zval::Str(PhpStr::new(function.to_vec())));
            if let Some(c) = class {
                fr.insert(Key::from_bytes(b"class"), Zval::Str(PhpStr::new(c.to_vec())));
                fr.insert(Key::from_bytes(b"type"), Zval::Str(PhpStr::new(ty.to_vec())));
            }
            if !no_args { fr.insert(Key::from_bytes(b"args"), Zval::Array(Rc::new(args.into_array()))); }
            let _ = arr.append(Zval::Array(Rc::new(fr)));
            *i += 1;
        }
    }
}
