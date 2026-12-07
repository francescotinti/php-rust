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
        b"preg_grep" => &[0],
        _ => &[],
    }
}

/// PHP's name of string slot `i` and whether it also accepts an array
/// (`array|string`), for the zpp `TypeError`.
fn slot_param(name: &[u8], i: usize) -> (&'static str, bool) {
    match (name, i) {
        (b"preg_quote", 0) => ("str", false),
        (b"preg_quote", _) => ("delimiter", false),
        (b"preg_replace", 1) => ("replacement", true),
        (b"preg_replace" | b"preg_replace_callback", 0) => ("pattern", true),
        (b"preg_replace" | b"preg_replace_callback", _) => ("subject", true),
        (_, 0) => ("pattern", false),
        _ => ("subject", false),
    }
}

impl Vm<'_> {
    pub(super) fn preg_coerce_stringables(&mut self, name: &[u8], args: &mut [Zval]) -> Result<(), PhpError> {
        for &i in string_slots(name) {
            let Some(a) = args.get(i) else { continue };
            let v = a.deref_clone();
            let (pname, arrays) = slot_param(name, i);
            let bad = match &v {
                Zval::Array(_) => !arrays,
                _ => deref_object(&v).is_some_and(|o| {
                    resolve_method_runtime(&self.classes, o.borrow().class_id as usize, b"__toString").is_none()
                }),
            };
            if bad {
                return Err(PhpError::TypeError(format!(
                    "{}(): Argument #{} (${pname}) must be of type {}, {} given",
                    String::from_utf8_lossy(name),
                    i + 1,
                    if arrays { "array|string" } else { "string" },
                    v.type_name_for_error()
                )));
            }
            if deref_object(&v).is_none() {
                continue;
            }
            args[i] = self.call_method_sync(v, b"__toString", Vec::new())?.deref_clone();
        }
        Ok(())
    }
}
