//! By-reference `foreach` over an array walks the LIVE array by position,
//! like Zend's hash iterator: elements appended or assigned during the loop
//! are visited, removed ones skipped. Zend moves its iterators along when a
//! function rebuilds the table (array_unshift, splice, compaction); here the
//! last visited element — already a reference cell — is found again instead.

use std::cell::RefCell;
use std::rc::{Rc, Weak};

use php_types::{Key, Zval};

#[derive(Default)]
pub(crate) struct RefIter {
    next: usize,
    last: Option<Key>,
    /// The cell bound to `$v` on the last step.
    pub(super) cell: Weak<RefCell<Zval>>,
}

impl RefIter {
    /// Advance over `src`: the next key to bind, or `None` at the end.
    pub(super) fn step(&mut self, src: &Zval) -> Option<Key> {
        let arr = match src {
            Zval::Array(a) => a.clone(),
            Zval::Ref(c) => match &*c.borrow() {
                Zval::Array(a) => a.clone(),
                _ => return None,
            },
            _ => return None,
        };
        if let Some(cell) = self.cell.upgrade() {
            let same = |v: Option<&Zval>| matches!(v, Some(Zval::Ref(r)) if Rc::ptr_eq(r, &cell));
            let in_place = self.next > 0
                && arr.live_from(self.next - 1).is_some_and(|(p, k)| p == self.next - 1 && same(arr.get(&k)));
            if !in_place {
                // The table was rebuilt or the element moved: follow it.
                if let Some(k) = arr.iter().find(|(_, v)| same(Some(v))).map(|(k, _)| k) {
                    if let Some(p) = arr.pos_of(&k) {
                        self.next = p + 1;
                    }
                } else if let Some(p) = self.last.as_ref().and_then(|k| arr.pos_of(k)) {
                    self.next = p + 1;
                }
            }
        }
        let (p, k) = arr.live_from(self.next)?;
        self.next = p + 1;
        self.last = Some(k.clone());
        Some(k)
    }
}
