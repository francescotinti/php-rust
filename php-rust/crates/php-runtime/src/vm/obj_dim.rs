//! S-195 p.72 — `isset($x->p['k'])` / `empty(...)` through a property path that meets an object where an array offset
//! is asked. The quiet field walker has no error channel: it NOTES the object here and answers "not set"; the op that
//! ran the walk turns the note into Zend's Error unless the object is ArrayAccess.

use super::*;

thread_local! {
    static HIT: RefCell<Option<Zval>> = const { RefCell::new(None) };
}

pub(super) fn note(v: &Zval) {
    HIT.with(|h| *h.borrow_mut() = Some(v.clone()));
}

pub(super) fn clear() {
    HIT.with(|h| *h.borrow_mut() = None);
    AT.with(|h| *h.borrow_mut() = None);
}

thread_local! {
    static AT: RefCell<Option<(Zval, Zval, usize)>> = const { RefCell::new(None) };
}

/// The by-reference walk met `v` at step `i`, asked for `key` (S-195 p.74, `vm/aa_ref`).
pub(super) fn note_ref(v: &Zval, key: &Zval, i: usize) {
    AT.with(|h| *h.borrow_mut() = Some((v.clone(), key.clone(), i)));
}

pub(super) fn take_ref() -> Option<(Zval, Zval, usize)> {
    AT.with(|h| h.borrow_mut().take())
}

impl<'m> Vm<'m> {
    pub(super) fn obj_dim_check(&mut self) -> Result<(), PhpError> {
        match HIT.with(|h| h.borrow_mut().take()) {
            Some(v) => self.not_array(&v),
            None => Ok(()),
        }
    }
}
