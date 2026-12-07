//! One step of the Iterator protocol for the synchronous collectors
//! (`iterator_to_array`, `iterator_count`, spread): Zend fetches `current()`
//! then `key()`, but skips `key()` for `iterator_to_array($it, false)` and
//! both for `iterator_count()` — observable through the methods' side effects.

use std::cell::Cell;

use super::*;

thread_local! {
    /// Bit 1: skip `key()`; bit 2: skip `current()`.
    static SKIP: Cell<u8> = const { Cell::new(0) };
}

pub(super) const SKIP_KEY: u8 = 1;
pub(super) const SKIP_ALL: u8 = 3;

impl<'m> Vm<'m> {
    pub(super) fn iter_step(&mut self, obj: &Zval) -> Result<(Zval, Key), PhpError> {
        let skip = SKIP.with(Cell::get);
        let val = if skip & 2 == 0 { self.call_method_sync(obj.clone(), b"current", Vec::new())? } else { Zval::Null };
        if skip & SKIP_KEY != 0 {
            return Ok((val, Key::Int(0)));
        }
        let key = self.call_method_sync(obj.clone(), b"key", Vec::new())?;
        Ok((val, coerce_key_silent(&key).unwrap_or(Key::Int(0))))
    }

    /// `iter_pairs` with protocol calls skipped per `skip`.
    pub(super) fn iter_pairs_skip(&mut self, src: Zval, skip: u8) -> Result<Vec<(Key, Zval)>, PhpError> {
        let saved = SKIP.with(|s| s.replace(skip));
        let r = self.iter_pairs(src);
        SKIP.with(|s| s.set(saved));
        r
    }
}
