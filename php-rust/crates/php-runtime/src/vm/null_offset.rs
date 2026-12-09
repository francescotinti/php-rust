//! S-195 p.69 — "Using null as an array offset is deprecated" (PHP 8.5) on the quiet fetches: `isset`, `empty`, `??`.
//!
//! The quiet walkers have no diagnostics queue at hand: a null key applied to an array is NOTED here, and the op
//! that ran the walk collects the notes ([`Vm::null_noted`]) — only when one of its keys is null, so a walk
//! without a null key pays one tag test per key and nothing else.

use super::*;
use std::cell::Cell;

thread_local! {
    static SEEN: Cell<u32> = const { Cell::new(0) };
}

/// The key of a quiet array fetch; a null one is noted.
pub(super) fn key_is(k: &Zval) -> Option<Key> {
    if matches!(k, Zval::Null) {
        SEEN.with(|c| c.set(c.get() + 1));
    }
    coerce_key_silent(k)
}

pub(super) fn has_null(keys: &[Zval]) -> bool {
    keys.iter().any(|k| matches!(k, Zval::Null))
}

/// Forget the notes of a walk that decided nothing (the general path walks again).
pub(super) fn forget(keys: &[Zval]) {
    if has_null(keys) {
        SEEN.with(|c| c.set(0));
    }
}

impl<'m> Vm<'m> {
    /// `v` is the outcome of a quiet walk over `keys`: what the walk noted becomes the deprecation.
    pub(super) fn null_noted<T>(&mut self, keys: &[Zval], v: T) -> T {
        if has_null(keys) {
            self.null_offsets();
        }
        v
    }

    #[cold]
    #[inline(never)]
    pub(super) fn null_offsets(&mut self) {
        for _ in 0..SEEN.with(|c| c.replace(0)) {
            self.diags.push(Diag::Deprecated("Using null as an array offset is deprecated, use an empty string instead".to_string()));
        }
    }

    /// `$base[$key] ?? …` on a plain value.
    pub(super) fn read_dim_is(&mut self, base: &Zval, key: &Zval) -> Result<Zval, PhpError> {
        self.not_array(base)?;
        if matches!(key, Zval::Null) && matches!(base, Zval::Array(_)) {
            self.diags.push(Diag::Deprecated("Using null as an array offset is deprecated, use an empty string instead".to_string()));
        }
        Ok(read_dim_nullable(base, key))
    }

    /// S-195 p.72: `$obj[k]` in a quiet fetch (`isset`, `empty`, `??`) on an object that is not ArrayAccess throws like
    /// the plain read: Zend has no quiet branch for it.
    pub(super) fn not_array(&self, base: &Zval) -> Result<(), PhpError> {
        match base {
            Zval::Ref(c) => { let v = c.borrow().clone(); self.not_array(&v) }
            Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_) if self.as_arrayaccess(base).is_none() => {
                Err(PhpError::Error(format!("Cannot use object of type {} as array", base.type_name_for_error())))
            }
            _ => Ok(()),
        }
    }
}
