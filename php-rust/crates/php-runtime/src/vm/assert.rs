//! `assert($assertion, $description = null)` under the runtime assertion
//! settings: `zend.assertions` <= 0 or `assert.active=0` skip the check
//! (true); a failure throws `AssertionError` (with Zend's internal `assert()`
//! frame in its trace) or, with `assert.exception=0`, warns per
//! `assert.warning` and returns false. A Throwable description is thrown
//! as-is. The lowerer injects the source text as the description of a
//! one-argument `assert($expr)`.

use super::*;

impl<'m> Vm<'m> {
    pub(super) fn ho_assert(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        if self.ini.get_long(b"zend.assertions") <= 0 || !self.ini.get_bool(b"assert.active") {
            return Ok(Zval::Bool(true));
        }
        let assertion = args.first().cloned().unwrap_or(Zval::Null);
        if convert::to_bool(&assertion, &mut self.diags) {
            return Ok(Zval::Bool(true));
        }
        let top = self.frames.len() - 1;
        let msg = match args.get(1).map(Zval::deref_clone) {
            Some(obj @ Zval::Object(_)) if self.ini.get_bool(b"assert.exception") => return Err(PhpError::Thrown(obj)),
            Some(d) if !matches!(d, Zval::Null) => convert::to_zstr_cast(&d, &mut self.diags).as_bytes().to_vec(),
            _ => b"assert()".to_vec(),
        };
        if !self.ini.get_bool(b"assert.exception") {
            if self.ini.get_bool(b"assert.warning") {
                self.diags.push(Diag::Warning(format!("assert(): {} failed", String::from_utf8_lossy(&msg))));
            }
            return Ok(Zval::Bool(false));
        }
        self.record_native_frame(top, b"assert", &args);
        self.throw_assertion_error(&msg)
    }
}
