//! S-195 p.86 — a named argument that landed in a variadic pack keeps its name in a trace: Zend stores it under the
//! name in the frame's `args` and prints `f(1, bar: 'x')` (`_build_trace_args`, `debug_backtrace_get_args`). phpr
//! flattened the pack and lost the names.

use super::{format_bt_arg, FrameFlags, Vm};
use php_types::{Key, PhpArray, Zval};

/// The arguments of one frame as a trace shows them, each with the name the call gave it (pack only).
#[derive(Default)]
pub(super) struct BtArgs(Vec<Zval>, Vec<Option<Key>>, Vec<bool>);

/// (S-195 cure 97) The key of the private one-element array that stands for the value of a `#[SensitiveParameter]`
/// argument between `into_array` (no `&mut Vm` there) and `seal_args`, which puts the object in its place.
const SENSITIVE: &[u8] = b"\0phpr\0sensitive";

impl BtArgs {
    /// Positional arguments only (an internal function's).
    pub(super) fn plain(args: Vec<Zval>) -> BtArgs {
        let (names, masked) = (vec![None; args.len()], vec![false; args.len()]);
        BtArgs(args, names, masked)
    }

    /// `1, bar: 'x'`.
    pub(super) fn joined(&self) -> String {
        let one = |((v, name), masked): ((&Zval, &Option<Key>), &bool)| {
            let shown = if *masked { "Object(SensitiveParameterValue)".to_string() } else { format_bt_arg(v) };
            match name {
                Some(Key::Str(n)) => format!("{}: {shown}", String::from_utf8_lossy(n.as_bytes())),
                _ => shown,
            }
        };
        self.0.iter().zip(&self.1).zip(&self.2).map(one).collect::<Vec<_>>().join(", ")
    }

    /// The `args` entry: positions appended, names as keys.
    pub(super) fn into_array(self) -> PhpArray {
        let mut out = PhpArray::new();
        for ((v, name), masked) in self.0.into_iter().zip(self.1).zip(self.2) {
            let v = if masked {
                let mut m = PhpArray::new();
                m.insert(Key::from_bytes(SENSITIVE), v);
                Zval::Array(std::rc::Rc::new(m))
            } else {
                v
            };
            match name {
                Some(k) => {
                    out.insert(k, v);
                }
                None => {
                    let _ = out.append(v);
                }
            }
        }
        out
    }
}

impl Vm<'_> {
    /// `current_frame_args(top, true)` with the names of the pack elements the call passed by name.
    pub(super) fn frame_args_named(&self, top: usize) -> BtArgs {
        let args = self.current_frame_args(top, true);
        let frame = &self.frames[top];
        let mut names: Vec<Option<Key>> = Vec::new();
        if let Some(vs) = frame.func.variadic_slot {
            if frame.flags.get(FrameFlags::PACK_NAMED) {
                if let Zval::Array(arr) = &frame.slots[vs as usize] {
                    // (the named elements are the tail of the pack, hence of the list)
                    let named: Vec<Key> = arr.iter().filter(|(k, _)| matches!(k, Key::Str(_))).map(|(k, _)| k.clone()).collect();
                    names.resize(args.len().saturating_sub(named.len()), None);
                    names.extend(named.into_iter().map(Some));
                }
            }
        }
        names.resize(args.len(), None);
        let mut masked = vec![false; args.len()];
        let sensitive = |i: usize| frame.func.param_attributes.get(i).is_some_and(|a| a.iter().any(|a| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"SensitiveParameter")));
        for (i, m) in masked.iter_mut().enumerate() {
            // (an argument beyond the last parameter belongs to the variadic one, if any)
            let p = match frame.func.variadic_slot { Some(_) => i.min((frame.func.n_params as usize).saturating_sub(1)), None => i };
            *m = sensitive(p);
        }
        if masked.contains(&true) {
            self.sens_mark.set(true);
        }
        BtArgs(args, names, masked)
    }

    /// The `args` of one frame, each placeholder of `into_array` replaced by its `SensitiveParameterValue`.
    pub(super) fn seal_args(&mut self, args: PhpArray) -> PhpArray {
        if !self.sens_mark.get() {
            return args;
        }
        let mut out = PhpArray::new();
        for (k, v) in args.iter() {
            let secret = match v {
                Zval::Array(a) if a.len() == 1 => a.iter().next().filter(|(mk, _)| *mk == Key::from_bytes(SENSITIVE)).map(|(_, s)| s.clone()),
                _ => None,
            };
            let v = match secret {
                Some(s) => self.call_callable(Zval::Str(php_types::PhpStr::new(b"__sensitive_wrap".to_vec())), vec![s]).unwrap_or(Zval::Null),
                None => v.clone(),
            };
            out.insert(k.clone(), v);
        }
        out
    }

    /// A whole trace (the array `capture_trace` built): `seal_args` on the `args` of every frame.
    pub(super) fn seal_sensitive(&mut self, trace: Zval) -> Zval {
        if !self.sens_mark.get() {
            return trace;
        }
        let Zval::Array(frames) = &trace else { return trace };
        let mut out = PhpArray::new();
        for (k, fr) in frames.iter() {
            let fr = match fr {
                Zval::Array(f) => {
                    let mut nf = PhpArray::new();
                    for (fk, fv) in f.iter() {
                        let fv = match fv {
                            Zval::Array(a) if fk == Key::from_bytes(b"args") => Zval::Array(std::rc::Rc::new(self.seal_args((**a).clone()))),
                            other => other.clone(),
                        };
                        nf.insert(fk.clone(), fv);
                    }
                    Zval::Array(std::rc::Rc::new(nf))
                }
                other => other.clone(),
            };
            out.insert(k.clone(), fr);
        }
        self.sens_mark.set(false);
        Zval::Array(std::rc::Rc::new(out))
    }
}
