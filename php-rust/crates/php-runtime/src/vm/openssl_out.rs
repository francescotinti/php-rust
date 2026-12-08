use super::*;

impl Vm<'_> {
    /// `openssl_encrypt(..., &$tag, ...)`: the crypto lives in php-builtins
    /// (`__openssl_encrypt_tag` returns `[result, tag]`); this arm unpacks the
    /// pair so the VM writes `tag` into the caller's by-reference slot.
    pub(super) fn ho_openssl_encrypt_out(&mut self, args: Vec<Zval>) -> Result<(Zval, Zval), PhpError> {
        let f = match self.registry.get(&b"__openssl_encrypt_tag"[..]) {
            Some(crate::builtin::Builtin::Value(f)) => *f,
            _ => return Err(PhpError::Error("openssl_encrypt builtin unavailable".to_string())),
        };
        let args: Vec<Zval> = args.iter().map(|v| v.deref_clone()).collect();
        let line = self.cur_line(self.frames.len() - 1);
        let Zval::Array(pair) = self.run_value_builtin(f, &args, line)? else {
            return Ok((Zval::Bool(false), Zval::Null));
        };
        let at = |i| pair.get(&php_types::Key::Int(i)).cloned().unwrap_or(Zval::Null);
        Ok((at(0), at(1)))
    }
}
