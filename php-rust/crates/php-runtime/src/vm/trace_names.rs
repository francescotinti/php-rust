//! S-195 p.86 — a named argument that landed in a variadic pack keeps its name in a trace: Zend stores it under the
//! name in the frame's `args` and prints `f(1, bar: 'x')` (`_build_trace_args`, `debug_backtrace_get_args`). phpr
//! flattened the pack and lost the names.

use super::{format_bt_arg, FrameFlags, Vm};
use php_types::{Key, PhpArray, Zval};

/// The arguments of one frame as a trace shows them, each with the name the call gave it (pack only).
#[derive(Default)]
pub(super) struct BtArgs(Vec<Zval>, Vec<Option<Key>>);

impl BtArgs {
    /// Positional arguments only (an internal function's).
    pub(super) fn plain(args: Vec<Zval>) -> BtArgs {
        let names = vec![None; args.len()];
        BtArgs(args, names)
    }

    /// `1, bar: 'x'`.
    pub(super) fn joined(&self) -> String {
        let one = |(v, name): (&Zval, &Option<Key>)| match name {
            Some(Key::Str(n)) => format!("{}: {}", String::from_utf8_lossy(n.as_bytes()), format_bt_arg(v)),
            _ => format_bt_arg(v),
        };
        self.0.iter().zip(&self.1).map(one).collect::<Vec<_>>().join(", ")
    }

    /// The `args` entry: positions appended, names as keys.
    pub(super) fn into_array(self) -> PhpArray {
        let mut out = PhpArray::new();
        for (v, name) in self.0.into_iter().zip(self.1) {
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
        BtArgs(args, names)
    }
}
