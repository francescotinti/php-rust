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
                        self.frames[caller].dyn_vars_mut().shift_remove(&name[..]);
                    }
                }
            }
            f = caller;
        }
        // A global-scope chain keeps the name in the global table whatever the depth of the include.
        // Only there: under a function, a unit's `global $g; unset($g);` drops the alias and leaves the global (cure 121).
        if let Some(p) = (f == 0).then(|| unit_slot_pos(&self.seed_globals, self.frames[0].func, &name)).flatten() {
            if self.frames[0].slots.get(p).is_some_and(same) {
                self.frames[0].slots[p] = Zval::Ref(Rc::clone(&fresh));
                shared = true;
            }
        }
        if shared {
            self.frames[top].slots[s] = Zval::Ref(fresh);
        }
    }

    /// An included unit ends (S-195, cure 125): a variable it bound by reference (`$r = &$x`, `foreach (.. as &$v)`,
    /// `[&$a] = ..`) left the cell it shared with its includers, which Zend would have rebound too — the unit runs on
    /// their symbol table. Every includer up the chain takes the unit's cell; a name none of them has is created in
    /// the frame at the root of the chain.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn unit_rebind(&mut self, top: usize) {
        let n = unit_slot_count(self.frames[top].func).min(self.frames[top].slots.len());
        let given = std::mem::take(&mut self.frames[top].ext_mut().bridge_cells);
        for s in 0..n {
            // (a plain value: the unit unset the name and wrote it again, with no includer sharing it)
            let (cell, bound) = match &self.frames[top].slots[s] {
                Zval::Ref(cell) => (Rc::clone(cell), true),
                Zval::Undef => continue,
                v => (php_types::zcell(v.clone()), false),
            };
            let Some(name) = unit_slot_name(&self.seed_globals, self.frames[top].func, s).map(|n| n.to_vec()) else { continue };
            if name == b"this" || !name.first().is_some_and(|c| c.is_ascii_alphabetic() || *c == b'_' || *c >= 0x80) {
                continue;
            }
            // Only a slot the unit itself rebound moves its includers: the cell it was given may have left them by
            // another hand (`$GLOBALS["q"] = &$w` in a function), and a holder that is no longer a reference was unset.
            let moved = !given.get(s).is_some_and(|w| std::ptr::eq(w.as_ptr(), Rc::as_ptr(&cell)));
            let differs = |z: &Zval| moved && matches!(z, Zval::Ref(c) if !Rc::ptr_eq(c, &cell));
            let (mut f, mut found) = (top, false);
            while let Some(up) = self.frames[f].bridge_caller() {
                let pos = unit_slot_pos(&self.seed_globals, self.frames[up].func, &name).filter(|&p| p < self.frames[up].slots.len());
                let holder = match pos {
                    Some(p) => Some(&mut self.frames[up].slots[p]),
                    None => self.frames[up].dyn_vars.as_deref_mut().and_then(|d| d.get_mut(&name[..])),
                };
                if let Some(h) = holder {
                    found = true;
                    if bound && differs(h) {
                        let old = std::mem::replace(h, Zval::Ref(Rc::clone(&cell)));
                        self.gc_note(&old);
                    }
                }
                f = up;
            }
            if !found && f != top && !matches!(&*cell.borrow(), Zval::Undef) {
                self.frames[f].dyn_vars_mut().insert(name, Zval::Ref(cell));
            }
        }
    }

    /// The value of `name` in the scope an included unit shares, for a by-name read (`$$n`, `compact`, `extract`) of
    /// a name the unit itself does not mention: the includers up the chain are asked in turn (cure 120).
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn bridge_read(&self, top: usize, name: &[u8]) -> Option<Zval> {
        let mut f = top;
        while let Some(up) = self.frames[f].bridge_caller() {
            let fr = &self.frames[up];
            let slot = unit_slot_pos(&self.seed_globals, fr.func, name).and_then(|p| fr.slots.get(p)).filter(|z| !Self::slot_undef(z));
            if let Some(z) = slot.or_else(|| fr.dyn_vars.as_deref().and_then(|d| d.get(name)).filter(|z| !Self::slot_undef(z))) {
                return Some(z.deref_clone());
            }
            f = up;
        }
        None
    }

    /// A by-name write (`$$n = v`, `extract`) of a name the frame does not have. In a unit included from a function
    /// it lands in the scope the unit shares: the includer that has the name, else the frame at the root of the chain
    /// (cure 120). Anywhere else the name is created in the frame itself.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn scope_define(&mut self, top: usize, name: &[u8], v: Zval) {
        let root = self.bridge_root(top);
        if root == 0 || root == top {
            self.frames[top].dyn_vars_mut().insert(name.to_vec(), v);
            return;
        }
        let mut f = top;
        while let Some(up) = self.frames[f].bridge_caller() {
            let pos = unit_slot_pos(&self.seed_globals, self.frames[up].func, name).filter(|&p| p < self.frames[up].slots.len());
            let cell = match pos {
                Some(p) => Some(&mut self.frames[up].slots[p]),
                None => self.frames[up].dyn_vars.as_deref_mut().and_then(|d| d.get_mut(name)),
            };
            if let Some(cell) = cell {
                let old = store_slot(cell, v);
                self.gc_note(&old);
                return;
            }
            f = up;
        }
        self.frames[root].dyn_vars_mut().insert(name.to_vec(), v);
    }

    /// `get_defined_vars()`: the named locals of the calling scope in declaration order (undefined ones omitted,
    /// values by snapshot), then the names created at run time. Host builtins run frameless, so the top frame IS the
    /// caller. An elided unit main names its slots from the seed prefix (`unit_slot_name`, WP-65/66). In an included
    /// unit the scope is the one it shares (cure 120): the frame at the root of the chain first, then what each unit
    /// down the chain introduced.
    pub(in crate::vm) fn defined_vars(&self) -> PhpArray {
        let mut chain = vec![self.frames.len() - 1];
        while let Some(up) = self.frames[chain[chain.len() - 1]].bridge_caller() {
            chain.push(up);
        }
        let mut arr = PhpArray::new();
        if chain.last() == Some(&0) {
            // (lot 70) the global scope opens with what the SAPI put there, in Zend's order, named by the script or not.
            let sg = |n: &[u8]| crate::bytecode::superglobal_index(n).map(|i| self.superglobals[i as usize].deref_clone());
            let server = sg(b"_SERVER");
            for n in [&b"argv"[..], b"argc"] {
                if let Some(Zval::Array(s)) = &server {
                    if let Some(v) = s.get(&Key::from_bytes(n)) {
                        arr.insert(Key::from_bytes(n), v.deref_clone());
                    }
                }
            }
            for n in [&b"_GET"[..], b"_POST", b"_COOKIE", b"_FILES", b"_SERVER"] {
                if let Some(v) = sg(n).filter(|v| !matches!(v, Zval::Undef)) {
                    arr.insert(Key::from_bytes(n), v);
                }
            }
        }
        let mut sapi: Vec<&[u8]> = if arr.is_empty() { Vec::new() } else { vec![b"argv", b"argc"] }; // the script's own value replaces them, in place
        for &f in chain.iter().rev() {
            let fr = &self.frames[f];
            for i in 0..unit_slot_count(fr.func) {
                let (Some(name), Some(v)) = (unit_slot_name(&self.seed_globals, fr.func, i), fr.slots.get(i)) else { continue };
                let (key, v) = (Key::from_bytes(name), v.deref_clone());
                let own = sapi.iter().position(|n| *n == &name[..]);
                if !matches!(v, Zval::Undef) && (own.is_some() || !arr.contains_key(&key)) {
                    own.map(|p| sapi.remove(p));
                    arr.insert(key, v);
                }
            }
            for (k, v) in fr.dyn_vars.as_deref().into_iter().flatten() {
                let (key, v) = (Key::from_bytes(k), v.deref_clone());
                let own = sapi.iter().position(|n| *n == &k[..]);
                if !matches!(v, Zval::Undef) && (own.is_some() || !arr.contains_key(&key)) {
                    own.map(|p| sapi.remove(p));
                    arr.insert(key, v);
                }
            }
        }
        arr
    }
}
