//! `reg_load_slot`: the owned slot read of folded `LoadVar`s, with an inline
//! fast path (moved out of `run.rs`, line cap).

use super::*;

impl<'m> Vm<'m> {
    /// Owned slot read with the semantics of the `LoadVar` the lowering pass
    /// folded away (WP-44 v3, re-armed S-97.1): queue the PHP 8 "Undefined
    /// variable" warning on `Undef` — the pass folds a slot only after
    /// proving the slot's name equals the LoadVar's name const, so the
    /// message is byte-identical — and deref-clone a Ref. The name resolves
    /// seed-aware (`unit_slot_name`): a linked `{main}` cedes its
    /// `slot_names` table to the VM seed prefix (WP-65) AFTER the pass ran,
    /// and the seed prefix is byte-identical to the ceded table by contract.
    /// Inline fast path (the `LoadVar` shape): a defined, non-reference slot
    /// is copied in line; `Undef`/`Ref` take the former body out of line.
    #[inline(always)]
    pub(super) fn reg_load_slot(&mut self, top: usize, f: &crate::bytecode::Func, slot: u16) -> Zval {
        #[cfg(feature = "zval-census")]
        return self.reg_load_slot_slow(top, f, slot); // census counts every read in read_slot
        #[cfg(not(feature = "zval-census"))]
        match &self.frames[top].slots[slot as usize] {
            Zval::Undef | Zval::Ref(_) => self.reg_load_slot_slow(top, f, slot),
            other => super::hot::clone_hot(other),
        }
    }

    #[inline(never)]
    fn reg_load_slot_slow(&mut self, top: usize, f: &crate::bytecode::Func, slot: u16) -> Zval {
        let i = slot as usize;
        if matches!(self.frames[top].slots[i], Zval::Undef) {
            let msg = format!(
                "Undefined variable ${}",
                String::from_utf8_lossy(
                    super::unit_slot_name(&self.seed_globals, f, i).unwrap_or(b"")
                )
            );
            self.diags.push(Diag::Warning(msg));
        }
        read_slot(&self.frames[top].slots[i])
    }
}
