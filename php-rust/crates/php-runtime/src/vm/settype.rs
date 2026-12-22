//! S-195 lot 31 — the conversion of `settype` on a plain variable (see `compile/settype_var`).

use super::*;

impl<'m> Vm<'m> {
    /// The hidden `__settype(value, type)`: the value as `type`. With `warn` (`__settype_warn`) only the warning of
    /// a NAN that becomes an array, an object or null is raised: Zend reads the variable again after it.
    pub(in crate::vm) fn ho_settype(&mut self, args: &[Zval], warn: bool) -> Result<Zval, PhpError> {
        let (was_nan, args) = if warn { (false, args) } else { (matches!(args.first(), Some(Zval::Bool(true))), args.get(1..).unwrap_or(&[])) };
        let v = args.first().map(|v| v.deref_clone()).unwrap_or(Zval::Null);
        let ty = args.get(1).map(|t| convert::to_zstr(t, &mut self.diags).as_bytes().to_ascii_lowercase()).unwrap_or_default();
        let late = match ty.as_slice() {
            b"array" => Some("array"),
            b"object" => Some("object"),
            b"null" => Some("null"),
            _ => None,
        };
        if warn {
            if let (Some(what), Zval::Double(d)) = (late, &v) {
                if d.is_nan() {
                    self.diags.push(php_types::Diag::Warning(format!("unexpected NAN value was coerced to {what}")));
                    return Ok(Zval::Bool(true));
                }
            }
            return Ok(Zval::Bool(false));
        }
        // (Zend chose the scalar branch on the NAN: whatever the handler left in the variable is wrapped as one.)
        if was_nan && ty.as_slice() != b"null" {
            if ty.as_slice() == b"array" {
                let mut arr = PhpArray::new();
                arr.insert(Key::Int(0), v);
                return Ok(Zval::Array(Rc::new(arr)));
            }
            let obj = self.alloc_stdclass()?;
            if let Zval::Object(o) = &obj {
                o.borrow_mut().props.set(b"scalar", v);
            }
            return Ok(obj);
        }
        Ok(match ty.as_slice() {
            b"int" | b"integer" => apply_cast(CastKind::Int, &v, &mut self.diags),
            b"float" | b"double" => apply_cast(CastKind::Float, &v, &mut self.diags),
            b"bool" | b"boolean" => apply_cast(CastKind::Bool, &v, &mut self.diags),
            b"string" if matches!(v, Zval::Object(_)) => Zval::Str(self.vm_stringify(&v)?),
            b"string" => apply_cast(CastKind::String, &v, &mut self.diags),
            b"array" => apply_cast(CastKind::Array, &v, &mut self.diags),
            b"object" => self.object_cast(v)?,
            b"null" => Zval::Null,
            b"resource" => return Err(PhpError::ValueError("Cannot convert to resource type".into())),
            _ => return Err(PhpError::ValueError("settype(): Argument #2 ($type) must be a valid type".into())),
        })
    }
}
