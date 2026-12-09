//! S-195 p.71 — `[$a, $b] = <not an array>` (PHP 8.5): every element fetched from a scalar is null and warns
//! "Cannot use <type> as array"; null stays quiet; an object that is not ArrayAccess throws.

use super::*;

pub(super) fn fetch(base: &Zval, diags: &mut Diags) -> Result<Zval, PhpError> {
    let ty = match base {
        Zval::Null | Zval::Undef => return Ok(Zval::Null),
        Zval::Str(_) => "string",
        Zval::Long(_) => "int",
        Zval::Double(_) => "float",
        Zval::Bool(_) => "bool",
        Zval::Resource(_) => "resource",
        other => return Err(PhpError::Error(format!("Cannot use object of type {} as array", other.type_name_for_error()))),
    };
    diags.push(Diag::Warning(format!("Cannot use {ty} as array")));
    Ok(Zval::Null)
}
