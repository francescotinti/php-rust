//! S-195 lot 18 — builtins the Zend corpus calls and that need the VM's own state.

use super::*;

impl<'m> Vm<'m> {
    /// `get_included_files()` / `get_required_files()`: the main script, then every file loaded, in load order.
    pub(in crate::vm) fn ho_get_included_files(&mut self) -> Result<Zval, PhpError> {
        let main = self.frame_file(0).to_vec();
        let mut out = PhpArray::new();
        let mut n = 0i64;
        for f in std::iter::once(&main).chain(self.included_files.iter().filter(|f| **f != main)) {
            out.insert(Key::Int(n), Zval::Str(PhpStr::new(f.clone())));
            n += 1;
        }
        Ok(Zval::Array(Rc::new(out)))
    }
}
