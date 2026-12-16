//! The `static` variables of closure bodies (S-195, cure 129).
//!
//! PHP binds them to the Closure object: a fresh closure from the same literal starts them over. Closures here are
//! told apart by their handle, and a handle is reused once its closure is dead: the cells of the dead closure go
//! when the handle is handed out again (`Vm::next_id`), so the closure that takes it starts from the initialisers.

use super::*;

impl<'m> Vm<'m> {
    /// The cell of static `sid` of the closure with handle `cid`, once its declaration has run.
    pub(in crate::vm) fn closure_static(&self, cid: u32, sid: u32) -> Option<&Rc<RefCell<Zval>>> {
        self.closure_statics.get(&cid)?.iter().find(|(s, _)| *s == sid).map(|(_, c)| c)
    }

    /// Stores the cell; the one it replaces is returned.
    pub(in crate::vm) fn closure_static_set(&mut self, cid: u32, sid: u32, cell: Rc<RefCell<Zval>>) -> Option<Rc<RefCell<Zval>>> {
        let cells = self.closure_statics.entry(cid).or_default();
        match cells.iter_mut().find(|(s, _)| *s == sid) {
            Some((_, c)) => Some(std::mem::replace(c, cell)),
            None => {
                cells.push((sid, cell));
                None
            }
        }
    }

    /// The handle `id` is handed out again: the statics of the closure that had it are released.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn closure_statics_forget(&mut self, id: u32) {
        for (_, cell) in self.closure_statics.remove(&id).unwrap_or_default() {
            if Rc::strong_count(&cell) == 1 {
                let inner = cell.borrow();
                self.gc_note(&inner);
            }
        }
    }

    /// `clone` of a closure: the copy starts from the current values.
    pub(in crate::vm) fn closure_statics_copy(&mut self, from: u32, to: u32) {
        let Some(cells) = self.closure_statics.get(&from) else { return };
        let copy: Vec<(u32, Rc<RefCell<Zval>>)> = cells.iter().map(|(sid, cell)| (*sid, php_types::zcell(cell.borrow().deref_clone()))).collect();
        self.closure_statics.insert(to, copy);
    }
}
