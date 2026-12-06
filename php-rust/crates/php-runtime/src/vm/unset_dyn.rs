use super::*;

impl Vm<'_> {
    /// `unset($$name)` / `unset(${expr})` (lowered to a hidden host call): drop
    /// the variable named at run time from the current frame — the unset
    /// counterpart of `var_dyn_write`'s resolution (superglobal, named slot,
    /// then the dynamic side-table). Unsetting an unknown name is a no-op.
    pub(super) fn ho_unset_var(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let nv = args.first().map(|a| a.deref_clone()).unwrap_or(Zval::Null);
        let name = match &nv {
            Zval::Object(_) => self.vm_stringify(&nv)?.as_bytes().to_vec(),
            other => convert::to_zstr_cast(other, &mut self.diags).as_bytes().to_vec(),
        };
        // A runtime `$this` name is silently ignored (only the literal
        // `unset($this)` is Zend's compile error).
        if name == b"this" {
            return Ok(Zval::Null);
        }
        let top = self.frames.len() - 1;
        let old = if let Some(idx) = crate::bytecode::superglobal_index(&name) {
            std::mem::replace(&mut self.superglobals[idx as usize], Zval::Undef)
        } else if let Some(s) = unit_slot_pos(&self.seed_globals, self.frames[top].func, &name) {
            std::mem::replace(&mut self.frames[top].slots[s], Zval::Undef)
        } else {
            self.frames[top].dyn_vars.as_deref_mut().and_then(|d| d.remove(&name)).unwrap_or(Zval::Undef)
        };
        self.gc_note(&old);
        Ok(Zval::Null)
    }

    /// `__var_dyn_quiet(name)`: `$$name` read in BP_VAR_IS position (`??`,
    /// `isset`, `empty`) — the value, or null without a warning.
    pub(super) fn ho_var_dyn_quiet(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let nv = args.first().map(|a| a.deref_clone()).unwrap_or(Zval::Null);
        let name = match &nv {
            Zval::Object(_) => self.vm_stringify(&nv)?.as_bytes().to_vec(),
            other => convert::to_zstr_cast(other, &mut self.diags).as_bytes().to_vec(),
        };
        let top = self.frames.len() - 1;
        let v = if name == b"this" {
            self.frames[top].this.clone().unwrap_or(Zval::Null)
        } else if let Some(idx) = crate::bytecode::superglobal_index(&name) {
            self.superglobals[idx as usize].deref_clone()
        } else if let Some(s) = unit_slot_pos(&self.seed_globals, self.frames[top].func, &name) {
            self.frames[top].slots[s].deref_clone()
        } else {
            self.frames[top].dyn_vars.as_deref().and_then(|d| d.get(&name)).map(|v| v.deref_clone()).unwrap_or(Zval::Null)
        };
        Ok(if matches!(v, Zval::Undef) { Zval::Null } else { v })
    }
}
