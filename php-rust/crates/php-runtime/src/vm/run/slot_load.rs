//! `reg_load_slot` / `reg_store_slot`: the slot read and write of the fused
//! register ops, each with an inline fast path (moved out of `run.rs`, line cap).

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

    /// The read half of a read-modify-write (`$x op= …`, `$x .= …`, `$x++`) on
    /// a never-assigned variable warns like Zend's BP_VAR_RW fetch. Cold: the
    /// callers' fast arms never hold an Undef; unnamed temporaries stay silent.
    #[cold]
    #[inline(never)]
    pub(super) fn warn_undef_rmw(&mut self, top: usize, slot: usize) -> bool {
        let undef = match &self.frames[top].slots[slot] {
            Zval::Undef => true,
            Zval::Ref(c) => matches!(*c.borrow(), Zval::Undef),
            _ => false,
        };
        let f = self.frames[top].func;
        match super::unit_slot_name(&self.seed_globals, f, slot) {
            Some(n) if undef && !n.is_empty() => {
                let msg = format!("Undefined variable ${}", String::from_utf8_lossy(n));
                self.diags.push(Diag::Warning(msg));
                let (at, line) = (self.diags.len() - 1, self.cur_line(top));
                self.mark_pending_diag_lines(at, line);
                true
            }
            _ => false,
        }
    }

    #[inline(never)]
    fn reg_load_slot_slow(&mut self, top: usize, f: &crate::bytecode::Func, slot: u16) -> Zval {
        let i = slot as usize;
        // A unit (include/eval) bridges its variables to the includer's as
        // cells; a cell still holding Undef is a name never assigned there.
        let undef = match &self.frames[top].slots[i] {
            Zval::Undef => true,
            Zval::Ref(c) => matches!(*c.borrow(), Zval::Undef),
            _ => false,
        };
        if undef {
            let msg = format!(
                "Undefined variable ${}",
                String::from_utf8_lossy(
                    super::unit_slot_name(&self.seed_globals, f, i).unwrap_or(b"")
                )
            );
            self.diags.push(Diag::Warning(msg));
            let (at, line) = (self.diags.len() - 1, self.cur_line(top)); // the read's line, not the flush's
            self.mark_pending_diag_lines(at, line);
        }
        read_slot(&self.frames[top].slots[i])
    }

    /// Sink a fused result into a slot, replicating `Op::StoreSlot` in full:
    /// typed-ref coercion guard, write-through via [`store_slot`], `gc_note`
    /// on the overwritten value.
    #[inline(always)]
    pub(super) fn reg_store_slot(&mut self, top: usize, dst: u16, v: Zval) -> Result<(), PhpError> {
        // A non-Ref slot is store_slot's plain replace (typed refs only live
        // behind a Ref); a scalar old value needs no GC note (StoreSlot's shape).
        let cell = &mut self.frames[top].slots[dst as usize];
        if !matches!(cell, Zval::Ref(_)) {
            let old = std::mem::replace(cell, v);
            if let Err(old) = super::hot::drop_scalar(old) { self.gc_note(&old); }
            return Ok(());
        }
        self.reg_store_slot_slow(top, dst, v)
    }

    #[inline(never)]
    fn reg_store_slot_slow(&mut self, top: usize, dst: u16, v: Zval) -> Result<(), PhpError> {
        let i = dst as usize;
        let mut v = v;
        if !self.typed_refs.is_empty() {
            if let Zval::Ref(cell) = &self.frames[top].slots[i] {
                let cell = Rc::clone(cell);
                let strict = self.frames[top].module.strict;
                v = self.typed_ref_assign(&cell, v, strict)?;
            }
        }
        let old = store_slot(&mut self.frames[top].slots[i], v);
        self.gc_note(&old);
        Ok(())
    }
}
