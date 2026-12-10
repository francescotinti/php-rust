//! S-195 p.84 — a reference taken INSIDE a scalar (`f($x[0])` towards `&$a` with `$x = 1`, `$r = &$s[1]` on a
//! string, `$x[] ` by reference): Zend throws; the walk used to hand back a detached cell and carry on in silence.

use super::*;

/// The outcome of a reference step on a base that cannot become an array: an `Error` on a scalar, the detached
/// cell on anything else (an object: the caller fetches from an ArrayAccess, else throws).
pub(super) fn refuse(target: &Zval, append: bool) -> Result<CellWalk, PhpError> {
    let msg = match target {
        Zval::Str(_) if append => "[] operator not supported for strings",
        Zval::Str(_) => "Cannot create references to/from string offsets",
        Zval::Long(_) | Zval::Double(_) | Zval::Bool(true) => "Cannot use a scalar value as an array",
        _ => return Ok(CellWalk::Done(php_types::zcell(Zval::Null))),
    };
    Err(PhpError::Error(msg.to_string()))
}
