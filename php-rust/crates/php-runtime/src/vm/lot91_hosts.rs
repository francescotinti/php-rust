//! S-195 lot 91 — two cold helpers: the integer `count()` makes of what a Countable's `count()` returned, and the
//! hidden `__zpp_callable` the prelude uses to refuse a callback with the reason Zend's argument parsing gives.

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

    /// `__zpp_callable($function, $position, $parameter, $value)`: Zend's `Z_PARAM_FUNC` for a method of the prelude.
    pub(in crate::vm) fn ho_zpp_callable(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let f = convert::to_zstr_cast(args.first().unwrap_or(&Zval::Null), &mut self.diags).as_bytes().to_vec();
        let i = convert::to_long_cast(args.get(1).unwrap_or(&Zval::Null), &mut self.diags).max(1) as usize - 1;
        let par = String::from_utf8_lossy(convert::to_zstr_cast(args.get(2).unwrap_or(&Zval::Null), &mut self.diags).as_bytes()).into_owned();
        self.zpp_callable(&f, i, &par, false, args.get(3).unwrap_or(&Zval::Null), None)?;
        Ok(Zval::Null)
    }
}
