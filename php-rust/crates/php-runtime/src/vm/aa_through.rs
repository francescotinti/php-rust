//! ArrayAccess classes whose element is writable in place.
//!
//! A user `offsetGet` returns by value, so `$o[$k]['x'] = 1` would only touch a
//! temporary (PHP's "Indirect modification" notice). The engine's own
//! ArrayObject / ArrayIterator / WeakMap dimension handlers instead hand out the
//! stored slot (spl_array `get_dimension_ptr`, `zend_weakmap_read_dimension`
//! for BP_VAR_W), so nested writes, compound assignments and unsets land. Our
//! prelude ports emulate that with read → modify → `offsetSet`. Exact classes
//! only: a subclass may override `offsetGet` (PHP then uses it and notices).
use super::*;

pub(super) fn writes_through(cname: &str) -> bool {
    matches!(cname, "ArrayObject" | "ArrayIterator" | "RecursiveArrayIterator" | "WeakMap")
}

/// The receiver's class name for the notice (empty if unborrowable).
pub(super) fn aa_class_name(obj: &Zval) -> String {
    deref_object(obj)
        .and_then(|o| o.try_borrow().ok().map(|b| String::from_utf8_lossy(b.class_name.as_bytes()).into_owned()))
        .unwrap_or_default()
}
