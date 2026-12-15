//! `unset($x)` inside an included file or an `eval` removes the variable from the scope it shares (S-195, cure 117).
//!
//! Zend runs an include/eval on the symbol table of its caller, so `unset` there removes the caller's variable.
//! The scope bridge of `run_linked` gives the unit an alias of the includer's cell instead: unsetting the unit's
//! slot alone would only break the alias, as for a PHP reference.

use super::*;

impl<'m> Vm<'m> {
    /// Is the variable in this slot undefined? An include/eval that names a variable shares it through a cell, so
    /// the slot of a name nobody defined holds a reference to an undefined cell (cure 119): to PHP it is not set.
    #[inline]
    pub(in crate::vm) fn slot_undef(z: &Zval) -> bool {
        match z {
            Zval::Undef => true,
            Zval::Ref(c) => matches!(c.try_borrow().as_deref(), Ok(Zval::Undef)),
            _ => false,
        }
    }

    /// `unset` of the local slot `s` of frame `top`; hands back the displaced value.
    #[inline]
    pub(in crate::vm) fn unset_local(&mut self, top: usize, s: usize) -> Zval {
        let old = std::mem::replace(&mut self.frames[top].slots[s], Zval::Undef);
        if let (Zval::Ref(cell), Some(_)) = (&old, self.frames[top].bridge_caller()) {
            let cell = Rc::clone(cell);
            self.unset_bridged(top, s, &cell);
        }
        old
    }

    /// The frame whose scope a chain of includes runs on: the includer that is not itself an included unit.
    pub(in crate::vm) fn bridge_root(&self, mut f: usize) -> usize {
        while let Some(up) = self.frames[f].bridge_caller() {
            f = up;
        }
        f
    }

    /// The cell of `name` for a unit included from `caller`, when `caller` itself does not have the name: the
    /// includers further up are asked in turn (cure 118: an include inside an include shares the variables of the
    /// function). `true` with a fresh undefined cell when nobody has it.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn bridge_up(&mut self, caller: usize, name: &[u8]) -> (Rc<RefCell<Zval>>, bool) {
        let mut f = caller;
        while let Some(up) = self.frames[f].bridge_caller() {
            if let Some(p) = unit_slot_pos(&self.seed_globals, self.frames[up].func, name) {
                if let Some(slot) = self.frames[up].slots.get_mut(p) {
                    return (make_cell_bridge(slot), false);
                }
            }
            if let Some(slot) = self.frames[up].dyn_vars.as_deref_mut().and_then(|d| d.get_mut(name)) {
                return (make_cell_bridge(slot), false);
            }
            f = up;
        }
        (php_types::zcell(Zval::Undef), true)
    }

    /// Every slot up the chain of includers that shares `cell` gets ONE fresh undefined cell, the state of a name
    /// the unit mentions and nobody defined: a later assignment in the unit is seen by the includers again.
    #[cold]
    #[inline(never)]
    fn unset_bridged(&mut self, top: usize, s: usize, cell: &Rc<RefCell<Zval>>) {
        let Some(name) = unit_slot_name(&self.seed_globals, self.frames[top].func, s).map(|n| n.to_vec()) else { return };
        let fresh = php_types::zcell(Zval::Undef);
        let same = |z: &Zval| matches!(z, Zval::Ref(c) if Rc::ptr_eq(c, cell));
        let (mut f, mut shared) = (top, false);
        while let Some(caller) = self.frames[f].bridge_caller() {
            let pos = if caller == 0 && f == top && s < self.frames[0].slots.len() && same(&self.frames[0].slots[s]) {
                Some(s)
            } else {
                unit_slot_pos(&self.seed_globals, self.frames[caller].func, &name)
            };
            match pos {
                Some(p) if self.frames[caller].slots.get(p).is_some_and(same) => {
                    self.frames[caller].slots[p] = Zval::Ref(Rc::clone(&fresh));
                    shared = true;
                }
                _ => {
                    if self.frames[caller].dyn_vars.as_deref().and_then(|d| d.get(&name[..])).is_some_and(same) {
                        self.frames[caller].dyn_vars_mut().remove(&name[..]);
                    }
                }
            }
            f = caller;
        }
        // A global-scope chain keeps the name in the global table whatever the depth of the include.
        if let Some(p) = unit_slot_pos(&self.seed_globals, self.frames[0].func, &name) {
            if self.frames[0].slots.get(p).is_some_and(same) {
                self.frames[0].slots[p] = Zval::Ref(Rc::clone(&fresh));
                shared = true;
            }
        }
        if shared {
            self.frames[top].slots[s] = Zval::Ref(fresh);
        }
    }
}
