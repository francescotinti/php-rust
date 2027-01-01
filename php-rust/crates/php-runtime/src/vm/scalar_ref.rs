//! S-195 p.84 — a reference taken INSIDE a scalar (`f($x[0])` towards `&$a` with `$x = 1`, `$r = &$s[1]` on a
//! string, `$x[] ` by reference): Zend throws; the walk used to hand back a detached cell and carry on in silence.

use super::*;

const F2A: &str = "Automatic conversion of false to array is deprecated";
thread_local!(static F2A_PENDING: std::cell::Cell<u32> = const { std::cell::Cell::new(0) });
thread_local!(static F2A_SAID: std::cell::Cell<u32> = const { std::cell::Cell::new(0) });

/// The RW walk announced `n` conversions (0: a new walk, or an error: nothing is owed any more).
pub(super) fn f2a_said(n: u32) {
    F2A_SAID.with(|c| c.set(if n == 0 { 0 } else { c.get() + n }));
}

/// (S-195 lot 59) `false` is about to become an array under a write: Zend deprecates it, once per conversion.
/// The walks that carry the diagnostics say it at once ([`ensure_array_d`]); the reference walks, which carry none,
/// leave a note the VM drains right after ([`Vm::f2a_drain`]).
pub(super) fn ensure_array_d(cell: &mut Zval, diags: &mut Diags) -> Result<(), PhpError> {
    // An RW walk (vm/rw_fetch) that went ahead of this write has said it already, in its place among the diagnostics.
    if matches!(cell, Zval::Bool(false)) && !F2A_SAID.with(|c| c.get() > 0 && { c.set(c.get() - 1); true }) {
        diags.push(Diag::Deprecated(F2A.to_string()));
    }
    ensure_array(cell)
}

pub(super) fn f2a_note(target: &Zval) {
    if matches!(target, Zval::Bool(false)) && !F2A_SAID.with(|c| c.get() > 0 && { c.set(c.get() - 1); true }) {
        F2A_PENDING.with(|c| c.set(c.get() + 1));
    }
}

pub(super) fn f2a_clear() {
    F2A_PENDING.with(|c| c.set(0));
}

impl<'m> Vm<'m> {
    #[inline]
    pub(super) fn f2a_drain(&mut self) {
        for _ in 0..F2A_PENDING.with(|c| c.replace(0)) {
            self.diags.push(Diag::Deprecated(F2A.to_string()));
        }
    }
}

/// The outcome of a reference step on a base that cannot become an array: an `Error` on a scalar, the detached
/// cell on anything else (an object: the caller fetches from an ArrayAccess, else throws).
pub(super) fn refuse(target: &Zval, append: bool) -> Result<CellWalk, PhpError> {
    let msg = match target {
        Zval::Str(_) if append => "[] operator not supported for strings",
        Zval::Str(_) => "Cannot create references to/from string offsets",
        Zval::Long(_) | Zval::Double(_) | Zval::Bool(true) | Zval::Resource(_) => "Cannot use a scalar value as an array",
        _ => return Ok(CellWalk::Done(php_types::zcell(Zval::Null))),
    };
    Err(PhpError::Error(msg.to_string()))
}
