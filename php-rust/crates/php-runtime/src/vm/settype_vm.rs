//! The VM half of `settype()`: conversions the pure builtin cannot do — an
//! object operand (`__toString`, the property-table array view, conversion
//! warnings), the `object` target (needs the object table), and NAN → array,
//! whose wrapped value is read AFTER the warning (a user error handler that
//! reassigns the variable wins, Zend's convert_to_array order).

use php_types::{Diag, PhpError, Zval};

use super::{apply_cast, Vm};
use crate::hir::CastKind;

impl Vm<'_> {
    /// `Some(())` when the VM performed the conversion in `cell` (then the
    /// builtin must not run); `None` hands the call to the builtin.
    pub(super) fn settype_vm(&mut self, top: usize, slot: usize, rest: &[Zval]) -> Result<Option<()>, PhpError> {
        let Some(Zval::Str(ty)) = rest.first().map(|t| t.deref_clone()) else { return Ok(None) };
        let ty = ty.as_bytes().to_ascii_lowercase();
        let v = self.frames[top].slots[slot].deref_clone();
        let is_obj = matches!(v, Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_));
        let nan = matches!(v, Zval::Double(d) if d.is_nan());
        let new = match ty.as_slice() {
            b"object" if !nan => self.object_cast(v)?,
            // NAN: the warning first, then the (possibly handler-reassigned)
            // value is wrapped as-is — even a null becomes `[0 => null]`.
            b"array" | b"object" if nan => {
                let obj = ty.as_slice() == b"object";
                self.diags.push(Diag::Warning(format!("unexpected NAN value was coerced to {}", if obj { "object" } else { "array" })));
                let line = self.cur_line(top);
                self.flush_diags(line)?;
                let now = self.frames[top].slots[slot].deref_clone();
                let mut a = php_types::PhpArray::new();
                if obj { a.insert(php_types::Key::from_bytes(b"scalar"), now); } else { let _ = a.append(now); }
                let a = Zval::Array(std::rc::Rc::new(a));
                if obj { self.object_cast(a)? } else { a }
            }
            b"array" if is_obj => apply_cast(CastKind::Array, &v, &mut self.diags),
            b"string" if is_obj => Zval::Str(self.vm_stringify(&v)?),
            b"int" | b"integer" if is_obj => apply_cast(CastKind::Int, &v, &mut self.diags),
            b"float" | b"double" if is_obj => apply_cast(CastKind::Float, &v, &mut self.diags),
            _ => return Ok(None),
        };
        match &mut self.frames[top].slots[slot] {
            Zval::Ref(rc) => *rc.borrow_mut() = new,
            other => *other = new,
        }
        Ok(Some(()))
    }
}
