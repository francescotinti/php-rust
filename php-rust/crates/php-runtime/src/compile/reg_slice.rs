//! S-195 register slice (criterion `wp195-harness/s195-criterio-fetta-registri.md`): the register forms the measured ceiling
//! says are still missing, one at a time, behind `PHPR_REG_SLICE` (absent or `0` = off, `1` = on; off by default until judged).
//! Form A: the direct return. `PushConst(c); Ret` becomes `RetConst(c); Ret` and `LoadVar(s); Ret` becomes `RetSlot(s); Ret`:
//! the first op of the pair is rewritten IN PLACE and the `Ret` stays where it was, now dead on the straight path and still
//! valid for any jump that lands on it, so no address moves and nothing is remapped.

use crate::bytecode::{Func, Op};

/// Process mode of the slice, read once. The unit cache lives inside the process, so a cached unit never meets another mode.
pub(crate) fn enabled() -> bool {
    static V: std::sync::OnceLock<bool> = std::sync::OnceLock::new();
    *V.get_or_init(|| std::env::var_os("PHPR_REG_SLICE").is_some_and(|v| v == "1"))
}

/// Form A. A pair is taken only on one source line and only when no exception region starts, ends or lands between the two
/// ops: a return-time error is then attributed to the same line and looked up in the same regions as before.
pub(super) fn lower_returns(f: &mut Func) {
    for i in 0..f.ops.len().saturating_sub(1) {
        if !matches!(f.ops[i + 1], Op::Ret) || f.lines[i + 1] != f.lines[i] {
            continue;
        }
        let at = (i + 1) as crate::bytecode::Addr;
        if f.exc_table.iter().any(|r| r.start == at || r.end == at || r.target == at) {
            continue;
        }
        if let Some(c) = super::reg_lower::fold_const(f, i) {
            f.ops[i] = Op::RetConst(c);
        } else if let Some(s) = super::reg_lower::fold_slot(f, i) {
            f.ops[i] = Op::RetSlot(s);
        }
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
    fn direct_returns_are_rewritten_in_place_and_keep_the_ret() {
        let m = compiled(b"<?php function k() { return 7; } function v($a) { return $a; } function e($a) { return $a + 1; }");
        let mut seen = (0, 0);
        for f in m.functions.iter() {
            let mut f = (**f).clone();
            let f = &mut f;
            let before = f.ops.len();
            lower_returns(f);
            assert_eq!(f.ops.len(), before, "no address moves");
            for (i, op) in f.ops.iter().enumerate() {
                match op {
                    Op::RetConst(_) => { seen.0 += 1; assert!(matches!(f.ops[i + 1], Op::Ret)); }
                    Op::RetSlot(_) => { seen.1 += 1; assert!(matches!(f.ops[i + 1], Op::Ret)); }
                    _ => {}
                }
            }
        }
        assert!(seen.0 >= 1 && seen.1 >= 1, "both forms emitted: {seen:?}");
    }
}
