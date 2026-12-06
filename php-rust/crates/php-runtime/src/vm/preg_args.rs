use super::*;

/// String-typed parameter positions of the `preg_*` host builtins: a Stringable
/// object passed there converts via `__toString()` as PHP's weak typing does
/// (`preg_match('/b/', $stringable)`). Array-accepting slots convert only a
/// top-level object, never the elements.
fn string_slots(name: &[u8]) -> &'static [usize] {
    match name {
        b"preg_match" | b"preg_match_all" | b"preg_split" | b"preg_quote" => &[0, 1],
        b"preg_replace" => &[0, 1, 2],
        b"preg_replace_callback" => &[0, 2],
        _ => &[],
    }
}

impl Vm<'_> {
    pub(super) fn preg_coerce_stringables(&mut self, name: &[u8], args: &mut [Zval]) -> Result<(), PhpError> {
        for &i in string_slots(name) {
            let Some(a) = args.get(i) else { continue };
            let v = a.deref_clone();
            let Some(cid) = deref_object(&v).map(|o| o.borrow().class_id as usize) else { continue };
            if resolve_method_runtime(&self.classes, cid, b"__toString").is_none() {
                continue;
            }
            args[i] = self.call_method_sync(v, b"__toString", Vec::new())?.deref_clone();
        }
        Ok(())
    }
}
