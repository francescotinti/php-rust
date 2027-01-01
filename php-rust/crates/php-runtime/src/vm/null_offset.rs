//! S-195 p.69 — "Using null as an array offset is deprecated" (PHP 8.5) on the quiet fetches: `isset`, `empty`, `??`.
//!
//! The quiet walkers have no diagnostics queue at hand: a null key applied to an array is NOTED here, and the op
//! that ran the walk collects the notes ([`Vm::null_noted`]) — only when one of its keys is null, so a walk
//! without a null key pays one tag test per key and nothing else.

use super::*;
use std::cell::RefCell;

thread_local! {
    /// What the quiet walks met, in order: `None` = a null key, `Some(f)` = a float key (S-195 lot 41: its
    /// "loses precision" / "not representable" diagnostics are raised by isset, empty and ?? too).
    /// (lot 60) Where the key that cannot be an offset sat, when a quiet walk applied one to an array (0: none).
    static ILLEGAL: std::cell::Cell<usize> = const { std::cell::Cell::new(0) };
    static SEEN: RefCell<Vec<(Option<f64>, u8)>> = const { RefCell::new(Vec::new()) }; // (key, 1 = applied to a string, 2 = a resource id)
}

/// (lot 61) The key `$o[] = v` hands to `offsetSet`: null — a `WeakMap` refuses the append by name.
pub(super) fn append_key(obj: &Zval) -> Result<Zval, PhpError> {
    match super::oop::deref_object(obj) {
        Some(o) if o.try_borrow().is_ok_and(|b| b.class_name.as_bytes() == b"WeakMap") => Err(PhpError::Error("Cannot append to WeakMap".to_string())),
        _ => Ok(Zval::Null),
    }
}

/// The key of a quiet array fetch; a null or a float one is noted.
pub(super) fn key_is(k: &Zval) -> Option<Key> {
    // (lot 60) a resource is its id, with the Warning of the plain read
    if let Zval::Resource(r) = k { let id = r.borrow().id as i64; SEEN.with(|c| c.borrow_mut().push((Some(id as f64), 2))); return Some(Key::Int(id)); }
    if illegal(k) { ILLEGAL.with(|c| c.set(k as *const Zval as usize)); return None; }
    note(k, false);
    coerce_key_silent(k)
}

/// (lot 67) The key `unset($a[$k])` applies to an array: a resource is its id, noted for the Warning (the walk used
/// to take it for no key at all and removed nothing).
pub(super) fn unset_key(k: &Zval, last: bool, aa: &mut Option<super::arrays::UnsetAa>) -> Option<Key> {
    match k {
        Zval::Resource(r) => { let id = r.borrow().id as i64; SEEN.with(|c| c.borrow_mut().push((Some(id as f64), 2))); Some(Key::Int(id)) }
        // (lot 97) a float speaks, and a null on the way down, only where there is an array to apply it to
        Zval::Double(_) => { note(k, false); coerce_key_silent(k) }
        Zval::Null if !last => { note(k, false); coerce_key_silent(k) }
        // (lot 68) an array or an object is no key: the drain throws the TypeError (the walk used to remove nothing, in silence)
        Zval::Array(_) | Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_) => {
            UNSET_ILLEGAL.with(|c| *c.borrow_mut() = Some(format!("Cannot {} offset of type {} on array", if last { "unset" } else { "access" }, k.type_name_for_error())));
            *aa = Some(super::arrays::UnsetAa::Refused(""));
            None
        }
        _ => coerce_key_silent(k),
    }
}

thread_local! { static UNSET_ILLEGAL: std::cell::RefCell<Option<String>> = const { std::cell::RefCell::new(None) }; }

/// What a refused `unset` throws: the Error the walk named, or the TypeError [`unset_key`] left.
pub(super) fn refusal(m: &str) -> PhpError {
    if m.is_empty() { PhpError::TypeError(UNSET_ILLEGAL.with(|c| c.borrow_mut().take()).unwrap_or_default()) } else { PhpError::Error(m.to_string()) }
}

/// The same note for a key applied to a string offset.
#[inline]
pub(super) fn note(k: &Zval, on_str: bool) {
    match k {
        Zval::Null if !on_str => SEEN.with(|c| c.borrow_mut().push((None, 0))),
        Zval::Double(d) => SEEN.with(|c| c.borrow_mut().push((Some(*d), on_str as u8))),
        _ => {}
    }
}

pub(super) fn illegal(k: &Zval) -> bool {
    matches!(k, Zval::Array(_) | Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_))
}

pub(super) fn has_null(keys: &[Zval]) -> bool {
    keys.iter().any(|k| matches!(k, Zval::Null | Zval::Double(_) | Zval::Resource(_)))
}

#[cold]
#[inline(never)]
fn illegal_offset(keys: &[Zval]) -> Result<(), PhpError> {
    let at = ILLEGAL.with(|c| c.replace(0));
    match keys.iter().position(|k| k as *const Zval as usize == at) {
        Some(p) => Err(PhpError::TypeError(format!("Cannot access offset of type {} {}", keys[p].type_name_for_error(), if p + 1 == keys.len() { "in isset or empty" } else { "on array" }))),
        None => Ok(()),
    }
}

/// Forget the notes of a walk that decided nothing (the general path walks again).
pub(super) fn forget(keys: &[Zval]) {
    if has_null(keys) {
        SEEN.with(|c| c.borrow_mut().clear());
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

    /// `isset($a[[]])`, `empty($a[$obj])`: the key a quiet walk applied to an array cannot be an offset.
    #[inline]
    pub(super) fn illegal_noted(&mut self, keys: &[Zval]) -> Result<(), PhpError> {
        if keys.iter().any(illegal) { illegal_offset(keys) } else { Ok(()) }
    }

    #[cold]
    #[inline(never)]
    pub(super) fn null_offsets(&mut self) {
        for seen in SEEN.with(|c| std::mem::take(&mut *c.borrow_mut())) {
            match seen {
                (None, _) => self.diags.push(Diag::Deprecated("Using null as an array offset is deprecated, use an empty string instead".to_string())),
                (Some(id), 2) => self.diags.push(Diag::Warning(format!("Resource ID#{id} used as offset, casting to integer ({id})"))),
                (Some(d), on_str) => { let on_str = on_str == 1;
                    convert::dval_to_lval_safe(d, &mut self.diags);
                    // (a string offset out of the int range is, besides the Warning, also the lossy conversion)
                    if on_str && !d.is_nan() && !(d >= i64::MIN as f64 && d < -(i64::MIN as f64)) {
                        self.diags.push(Diag::Deprecated(format!("Implicit conversion from float {} to int loses precision", String::from_utf8_lossy(&php_types::dtoa::double_to_shortest(d)))));
                    }
                }
            }
        }
    }

    /// `$base[$key] ?? …` on a plain value.
    pub(super) fn read_dim_is(&mut self, base: &Zval, key: &Zval) -> Result<Zval, PhpError> {
        self.not_array(base)?;
        if illegal(key) { // (lot 97)
            if let t @ (Zval::Array(_) | Zval::Str(_)) = base { return Err(PhpError::TypeError(format!("Cannot access offset of type {} on {}", key.type_name_for_error(), if matches!(t, Zval::Str(_)) { "string" } else { "array" }))); }
        }
        if matches!(key, Zval::Null) && matches!(base, Zval::Array(_)) {
            self.diags.push(Diag::Deprecated("Using null as an array offset is deprecated, use an empty string instead".to_string()));
        }
        if let (Zval::Double(d), Zval::Array(_)) = (key, base) { convert::dval_to_lval_safe(*d, &mut self.diags); }
        if let (Zval::Resource(r), Zval::Array(_)) = (key, base) { let id = r.borrow().id as i64; self.diags.push(Diag::Warning(format!("Resource ID#{id} used as offset, casting to integer ({id})"))); return Ok(read_dim_nullable(base, &Zval::Long(id))); }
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

    /// (lot 59) `exit(null)` and `exit(1.5)`: the Deprecated a `string|int` parameter gives in weak mode, delivered before the exit.
    #[cold]
    pub(in crate::vm) fn exit_arg_said(&mut self, v: &Zval, top: usize) -> Result<(), PhpError> {
        match v {
            Zval::Null | Zval::Undef => self.diags.push(Diag::Deprecated("exit(): Passing null to parameter #1 ($status) of type string|int is deprecated".to_string())),
            Zval::Double(d) if d.is_finite() && d.fract() != 0.0 => self.diags.push(Diag::Deprecated(format!("Implicit conversion from float {} to int loses precision", String::from_utf8_lossy(&php_types::dtoa::double_to_shortest(*d))))),
            _ => return Ok(()),
        }
        self.flush_now(top)
    }
}
