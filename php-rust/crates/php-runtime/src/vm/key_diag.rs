//! PHP 8.5 offset diagnostics shared by the key funnel ([`super::arrays::coerce_key_diag`])
//! and the `list()` element read, plus line stamping for queued dim diagnostics.

use php_types::{Diag, Key, PhpError, Zval};

use super::arrays::read_dim_warn;
use super::offset_err::illegal_offset;
use super::{DimBase, Diags, Vm};
use crate::bytecode::{FieldBase, FieldStep};

/// [`super::arrays::ensure_array`] for a write path with a diag channel:
/// vivifying `false` raises 8.1's deprecation.
pub(super) fn ensure_array_d(cell: &mut Zval, diags: &mut Diags) -> Result<(), PhpError> {
    if matches!(cell, Zval::Bool(false)) {
        diags.push(Diag::Deprecated("Automatic conversion of false to array is deprecated".to_string()));
    }
    super::arrays::ensure_array(cell)
}

/// "Undefined array key K" (read and read-write fetches of a missing key).
pub(super) fn undefined_key(k: &Key, diags: &mut Diags) {
    diags.push(Diag::Warning(match k {
        Key::Int(i) => format!("Undefined array key {i}"),
        Key::Str(s) => format!("Undefined array key \"{}\"", String::from_utf8_lossy(s.as_bytes())),
    }));
}

pub(super) const NULL_OFFSET_DEP: &str = "Using null as an array offset is deprecated, use an empty string instead";

/// The diagnostics a null (deprecated) or resource (cast warning) offset raises;
/// `Some(key)` when this funnel resolved the key itself.
pub(super) fn key_extra_diag(v: &Zval, diags: &mut Diags) -> Option<Option<Key>> {
    match v {
        Zval::Null | Zval::Undef => {
            diags.push(Diag::Deprecated(NULL_OFFSET_DEP.to_string()));
            None
        }
        Zval::Resource(r) => {
            let id = r.borrow().id;
            diags.push(Diag::Warning(format!("Resource ID#{id} used as offset, casting to integer ({id})")));
            Some(Some(Key::Int(id as i64)))
        }
        _ => None,
    }
}

/// [`read_dim_warn`] for a `list()` element read ([`crate::bytecode::Op::FetchDimList`]):
/// the undefined-key Warning stays; NULL is silent, another scalar warns
/// "Cannot use X as array" and yields NULL, a non-ArrayAccess object throws.
pub(super) fn read_dim_warn_list(base: &Zval, key: &Zval, diags: &mut Diags) -> Result<Zval, PhpError> {
    match base {
        Zval::Array(_) => Ok(read_dim_warn(base, key, diags).unwrap_or(Zval::Null)),
        Zval::Ref(rc) => read_dim_warn_list(&rc.borrow(), key, diags),
        Zval::Null | Zval::Undef => Ok(Zval::Null),
        Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_) => {
            Err(PhpError::Error(format!("Cannot use object of type {} as array", base.type_name_for_error())))
        }
        _ => {
            diags.push(Diag::Warning(format!("Cannot use {} as array", base.error_type_name())));
            Ok(Zval::Null)
        }
    }
}


impl Vm<'_> {
    /// Deliver diagnostics queued since `d0` now, at the current op's line:
    /// Zend raises offset diagnostics synchronously (a throwing error handler
    /// unwinds from this op, and the line is the op's, not a later flush's).
    pub(super) fn stamp_diags_since(&mut self, top: usize, d0: usize) -> Result<(), PhpError> {
        if self.diags.len() > d0 {
            let line = self.cur_line(top);
            self.flush_diags(line)?;
        }
        Ok(())
    }
}

/// BP_VAR_IS walks (isset/empty/`??`) are silent except for the key funnel's
/// own diagnostics (PHP 8.5 null-offset deprecation, resource-offset warning,
/// lossy-float deprecation), raised for each such key met on an array level —
/// a string level only reports the lossy float.
pub(super) fn is_walk_null_deps(base: &Zval, keys: &[Zval], diags: &mut Diags) {
    if !keys.iter().any(|k| matches!(k.deref_clone(), Zval::Null | Zval::Undef | Zval::Resource(_) | Zval::Double(_))) {
        return;
    }
    let mut cur = base.deref_clone();
    for k in keys {
        let k = k.deref_clone();
        let Zval::Array(a) = &cur else {
            if let (Zval::Str(_), Zval::Double(_)) = (&cur, &k) {
                let _ = super::arrays::coerce_key_diag(&k, diags);
            }
            return;
        };
        let Some(key) = super::arrays::coerce_key_diag(&k, diags) else { return };
        let next = a.get(&key).map(|v| v.deref_clone());
        match next {
            Some(v) => cur = v,
            None => return,
        }
    }
}

impl Vm<'_> {
    /// A reference (write) fetch `&$a[k]…`: each null `Index` key is deprecated
    /// and a resource key warns, as the write funnel does; an illegal first key
    /// on an array (or a null to autovivify) is php's TypeError.
    pub(super) fn ref_fetch_key_diags(&mut self, base: FieldBase, top: usize, steps: &[FieldStep], keys: &[Zval]) -> Result<(), PhpError> {
        let d0 = self.diags.len();
        if let Some(first @ (FieldStep::Index | FieldStep::Append)) = steps.first() {
            let cell = match base {
                FieldBase::Local(s) => self.frames[top].slots.get(s as usize).map(|v| v.deref_clone()),
                FieldBase::Global(s) => self.frames[0].slots.get(s as usize).map(|v| v.deref_clone()),
                _ => None,
            };
            let append = matches!(first, FieldStep::Append);
            match cell {
                Some(Zval::Array(_) | Zval::Null | Zval::Undef) if !append => {
                    if let Some(e) = keys.first().and_then(|k| illegal_offset(k, "access", "on array")) { return Err(e); }
                }
                Some(Zval::Bool(false)) => self.diags.push(Diag::Deprecated("Automatic conversion of false to array is deprecated".to_string())),
                Some(Zval::Bool(true) | Zval::Long(_) | Zval::Double(_)) => return Err(PhpError::Error("Cannot use a scalar value as an array".to_string())),
                Some(Zval::Str(_)) if append => return Err(PhpError::Error("[] operator not supported for strings".to_string())),
                Some(Zval::Str(_)) => return Err(PhpError::Error("Cannot create references to/from string offsets".to_string())),
                _ => {}
            }
        }
        let keyed = steps.iter().filter(|s| matches!(s, FieldStep::Index | FieldStep::PropDyn));
        for (s, k) in keyed.zip(keys) {
            if matches!(s, FieldStep::Index) {
                let _ = key_extra_diag(&k.deref_clone(), &mut self.diags);
            }
        }
        self.stamp_diags_since(top, d0)
    }

    /// `unset($a[k1]…[kn])`: the intermediate keys are write fetches (full key
    /// diagnostics on array levels); the unset key itself only warns for a resource.
    pub(super) fn unset_key_diags(&mut self, base: DimBase, top: usize, keys: &[Zval]) -> Result<(), PhpError> {
        let Some((last, inner)) = keys.split_last() else { return Ok(()) };
        let d0 = self.diags.len();
        let mut dd = Diags::new();
        is_walk_null_deps(self.base_cell(base, top), inner, &mut dd);
        self.diags.extend(dd);
        if let r @ Zval::Resource(_) = last.deref_clone() {
            let _ = key_extra_diag(&r, &mut self.diags);
        }
        self.stamp_diags_since(top, d0)
    }
}

impl Vm<'_> {
    /// A compound assignment / ++ through a field path (`$o->a['x'] += 1`) is a
    /// FETCH_DIM_RW at every `Index` level: a missing key (or one below a
    /// vivified level) warns "Undefined array key". Read-only pre-walk.
    pub(super) fn rmw_field_key_diags(&mut self, base: FieldBase, top: usize, steps: &[FieldStep], keys: &[Zval]) -> Result<(), PhpError> {
        if !steps.iter().any(|s| matches!(s, FieldStep::Index)) {
            return Ok(());
        }
        let d0 = self.diags.len();
        let (mut ki, mut missing) = (0usize, false);
        for (j, s) in steps.iter().enumerate() {
            match s {
                FieldStep::Index => {
                    let Some(k) = super::arrays::coerce_key_silent(&keys[ki]) else { break };
                    if !missing {
                        match self.field_value(base, top, &steps[..j], keys[..ki].to_vec()) {
                            Some(Zval::Array(a)) => missing = !a.contains_key(&k),
                            Some(Zval::Null) | Some(Zval::Undef) => missing = true,
                            // Unresolvable by a plain read (a magic `__get`, an
                            // undefined property): left to the full path.
                            None => break,
                            _ => break,
                        }
                    }
                    if missing {
                        undefined_key(&k, &mut self.diags);
                    }
                    ki += 1;
                }
                FieldStep::PropDyn => ki += 1,
                FieldStep::Prop(_) => {}
                FieldStep::Append => break,
            }
        }
        self.stamp_diags_since(top, d0)
    }
}

/// `settype()` converts in place and THEN stores: a user error handler run by
/// the conversion's diagnostic (NAN → bool/int/…) cannot overwrite the result.
/// Snapshot of the converted value to restore after the flush (`None` = n/a).
pub(super) fn settype_keep(name: &[u8], cell: &Zval, pending: bool) -> Option<Zval> {
    (pending && name.eq_ignore_ascii_case(b"settype")).then(|| cell.deref_clone())
}

/// Write `keep` back through `cell` (a slot or a reference cell).
pub(super) fn settype_restore(cell: &mut Zval, keep: Option<Zval>) {
    if let Some(v) = keep {
        match cell {
            Zval::Ref(rc) => *rc.borrow_mut() = v,
            other => *other = v,
        }
    }
}
