//! S-195 p.96 — internal functions in a trace. In Zend an internal function that is running is a frame like any other:
//! it shows with its name and arguments, and the user frame it calls has `[internal function]` for a call site
//! (`zend_fetch_debug_backtrace`). The VM has no frame for a native call, so each one that may re-enter PHP leaves a
//! mark here while it runs; the two trace builders interleave the marks with the frames.

use super::{trace_names::BtArgs, BtFrame, Slot, Vm};
use php_types::{Key, PhpArray, PhpStr, Zval};
use std::rc::Rc;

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
const METHODS: [&[u8]; 13] = [
    b"current", b"key", b"next", b"valid", b"rewind", b"send", b"throw", b"getReturn", b"start", b"resume", b"isStarted", b"isSuspended",
    b"isRunning",
];

impl<'m> Vm<'m> {
    /// Enter host builtin `name`: returns what [`Vec::truncate`] takes to leave it. `slot` is the by-reference first
    /// argument of the `usort` family, which lives in the caller's frame. `call_user_func[_array]` leave no mark:
    /// Zend compiles them into the call itself.
    pub(super) fn native_enter(&mut self, name: &Rc<[u8]>, args: &[Zval], slot: Option<Slot>) -> usize {
        let at = self.native_calls.len();
        if matches!(&name[..], b"call_user_func" | b"call_user_func_array") {
            return at;
        }
        let mut shown = Vec::with_capacity(args.len() + 1);
        if let (Some(s), Some(f)) = (slot, self.frames.last()) {
            shown.extend(f.slots.get(s as usize).map(|v| v.deref_clone()));
        }
        shown.extend(args.iter().cloned());
        self.native_calls.push(NativeCall { depth: self.frames.len(), name: NativeName::Host(Rc::clone(name)), args: shown });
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

    /// The marks frame `k` is running (innermost first), each with its call-site frame. `skip` leaves out the ones
    /// at that depth: the running `debug_backtrace()` itself.
    fn natives_of(&self, k: usize, skip: usize) -> Vec<(&NativeCall, usize)> {
        let marks = self.native_calls.iter().rev().filter(|m| m.depth == k + 1 && m.depth != skip);
        marks.filter_map(|m| self.native_caller(m).map(|site| (m, site))).collect()
    }

    /// `debug_backtrace()`: the entries of the internal functions frame `k` is running.
    pub(super) fn native_frames(&self, k: usize, top: usize, limit: usize, ignore_args: bool, out: &mut Vec<BtFrame>) {
        for (m, site) in self.natives_of(k, top + 1) {
            if limit != 0 && out.len() == limit {
                return;
            }
            let (class, function) = match &m.name {
                NativeName::Host(n) => (None, PhpStr::new(&n[..])),
                NativeName::Method(c, f) => (Some(PhpStr::new(&c[..])), PhpStr::new(&f[..])),
            };
            out.push(BtFrame {
                function,
                file: PhpStr::new(&self.frames[site].module.file[..]),
                line: self.cur_line(site),
                class,
                is_static: false, internal: false,
                object: None,
                args: if ignore_args { Default::default() } else { BtArgs::plain(m.args.clone()) },
                is_eval: false,
            });
        }
    }

    /// A Throwable's trace: the lines and the entries of the internal functions frame `k` is running.
    pub(super) fn native_trace(&self, k: usize, i: &mut usize, s: &mut Vec<u8>, arr: &mut PhpArray) {
        for (m, site) in self.natives_of(k, usize::MAX) {
            let caller_file = &self.frames[site].func.file;
            let file: &[u8] = if caller_file.is_empty() { &self.module.file } else { caller_file };
            let line = self.cur_line(site) as i64;
            let args = BtArgs::plain(m.args.clone());
            let (class, function): (Option<&[u8]>, &[u8]) = match &m.name {
                NativeName::Host(n) => (None, &n[..]),
                NativeName::Method(c, f) => (Some(c), f),
            };
            s.extend_from_slice(format!("#{i} ").as_bytes());
            s.extend_from_slice(file);
            s.extend_from_slice(format!("({line}): ").as_bytes());
            if let Some(c) = class {
                s.extend_from_slice(c);
                s.extend_from_slice(b"->");
            }
            s.extend_from_slice(function);
            s.extend_from_slice(format!("({})\n", args.joined()).as_bytes());
            let mut fr = PhpArray::new();
            fr.insert(Key::from_bytes(b"file"), Zval::Str(PhpStr::new(file.to_vec())));
            fr.insert(Key::from_bytes(b"line"), Zval::Long(line));
            fr.insert(Key::from_bytes(b"function"), Zval::Str(PhpStr::new(function.to_vec())));
            if let Some(c) = class {
                fr.insert(Key::from_bytes(b"class"), Zval::Str(PhpStr::new(c.to_vec())));
                fr.insert(Key::from_bytes(b"type"), Zval::Str(PhpStr::new(b"->".to_vec())));
            }
            fr.insert(Key::from_bytes(b"args"), Zval::Array(Rc::new(args.into_array())));
            let _ = arr.append(Zval::Array(Rc::new(fr)));
            *i += 1;
        }
    }
}
