//! S-195 register slice (criterion `wp195-harness/s195-criterio-fetta-registri.md`, p.15): the register forms the measured
//! ceiling says are still missing, behind `PHPR_REG_SLICE` (`B`, `C`, `BC` or `1`; absent or anything else = off).
//! Form B (the return value handed to the caller's `Pop` / `StoreSlot`) has no op of its own and lives in `vm/ret_deliver`.
//! Form C, here: `LoadVar(s); CallBuiltin` (the variable is the last argument) becomes `CallBuiltinSlot; CallBuiltin` and
//! `LoadVar(s); MethodCall` becomes `MethodCallSlot; MethodCall`, whatever the variable is there: in practice the receiver of
//! a call without arguments (`$o->m()`), since a variable argument of a method is a `PushRefArg`. The first op of
//! the pair is rewritten IN PLACE and the call stays where it was, skipped on the straight path and still valid for any jump
//! that lands on it and for every scan that looks for a call by name, so no address moves and nothing is remapped.

use crate::bytecode::{Func, Op};

/// Process mode of the slice, read once: bit 0 = form B, bit 1 = form C. The unit cache lives inside the process, so a cached
/// unit never meets another mode.
#[inline]
pub(crate) fn mode() -> u8 {
    static V: std::sync::OnceLock<u8> = std::sync::OnceLock::new();
    *V.get_or_init(|| match std::env::var_os("PHPR_REG_SLICE").as_deref().and_then(|v| v.to_str()) {
        Some("B") => 1,
        Some("C") => 2,
        Some("BC") | Some("1") => 3,
        _ => 0,
    })
}

/// Form C. A pair is taken only on one source line and only when no exception region starts, ends or lands between the two
/// ops: an error raised by the call is then attributed to the same line and looked up in the same regions as before.
pub(super) fn lower_calls(f: &mut Func) {
    for i in 0..f.ops.len().saturating_sub(1) {
        let Some(slot) = super::reg_lower::fold_slot(f, i) else { continue };
        if f.lines[i + 1] != f.lines[i] {
            continue;
        }
        let at = (i + 1) as crate::bytecode::Addr;
        if f.exc_table.iter().any(|r| r.start == at || r.end == at || r.target == at) {
            continue;
        }
        f.ops[i] = match &f.ops[i + 1] {
            Op::CallBuiltin { name, argc, f: bf, fl } if *argc >= 1 => {
                Op::CallBuiltinSlot { name: name.clone(), argc: *argc, f: bf.clone(), fl: *fl, slot }
            }
            Op::MethodCall { method, argc, ic, deref } => {
                Op::MethodCallSlot { method: method.clone(), argc: *argc, ic: ic.clone(), deref: *deref, slot }
            }
            _ => continue,
        };
    }
}

#[cfg(test)]
mod tests {
    use super::*;
    use crate::Registry;

    fn compiled(src: &[u8]) -> crate::bytecode::Module {
        let program = crate::lower_source(b"t.php", src).expect("lowers");
        crate::compile::compile_program_with_mode(&program, &Registry::default(), true).expect("compiles")
    }

    #[test]
    fn a_method_call_right_after_a_variable_is_rewritten_in_place_and_keeps_the_call() {
        let m = compiled(b"<?php function f($o, $a, $b) { $o->m($a); $o->n(1, $b); $o->z(); $a->p($b + 1); return $o; }");
        let mut seen = 0;
        for f in m.functions.iter() {
            let mut f = (**f).clone();
            let f = &mut f;
            let before = f.ops.len();
            lower_calls(f);
            assert_eq!(f.ops.len(), before, "no address moves");
            for (i, op) in f.ops.iter().enumerate() {
                if let Op::MethodCallSlot { method, argc, .. } = op {
                    if &method[..] != b"z" {
                        assert!(!matches!(&method[..], b"m" | b"n" | b"p"), "a variable argument is a PushRefArg, p($b + 1) does not end with a variable");
                        continue; // the prelude compiles along
                    }
                    seen += 1;
                    assert_eq!(*argc, 0, "the receiver of z()");
                    assert!(matches!(&f.ops[i + 1], Op::MethodCall { argc: n, .. } if n == argc), "the call stays behind it");
                }
            }
        }
        assert_eq!(seen, 1, "the receiver of z()");
    }
}
