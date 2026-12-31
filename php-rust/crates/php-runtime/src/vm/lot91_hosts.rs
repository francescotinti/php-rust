//! S-195 lot 91 — the integer `count()` makes of what a Countable's `count()` returned.

use super::*;

impl Vm<'_> {
    /// `count($countable)`: the method's result as an integer, the way `zval_get_long` converts it (a string by its
    /// leading number, an array to 0 or 1, an object to 1 with a warning).
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn count_int(&mut self, v: Zval) -> Result<Zval, PhpError> {
        let v = v.deref_clone();
        if let Zval::Object(o) = &v {
            let name = String::from_utf8_lossy(&self.classes[o.borrow().class_id as usize].name).into_owned();
            self.diags.push(Diag::Warning(format!("Object of class {name} could not be converted to int")));
            return Ok(Zval::Long(1));
        }
        Ok(Zval::Long(convert::to_long_cast(&v, &mut self.diags)))
    }

}
