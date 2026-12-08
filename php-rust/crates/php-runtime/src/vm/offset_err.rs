//! php 8.3+'s TypeErrors for array offsets of an illegal type
//! (`Cannot access offset of type Closure on array`).

use super::*;

/// php 8.3+'s TypeError for an array offset of an illegal type
/// (`Cannot access offset of type Closure on array`); `ctx` is the tail
/// ("on array", "in isset or empty"). `None` when `key` is not of an illegal
/// type (a busy reference cell, see [`coerce_key_diag`]).
pub(super) fn illegal_offset(key: &Zval, verb: &str, ctx: &str) -> Option<PhpError> {
    let key = key.deref_clone();
    matches!(key, Zval::Array(_) | Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_) | Zval::Resource(_))
        .then(|| PhpError::TypeError(format!("Cannot {verb} offset of type {} {ctx}", key.type_name_for_error())))
}

/// [`illegal_offset`] as the write paths' error ("Illegal offset type" when
/// the key is merely busy).
pub(super) fn offset_error(key: &Zval) -> PhpError {
    illegal_offset(key, "access", "on array").unwrap_or_else(|| PhpError::TypeError("Illegal offset type".to_string()))
}
