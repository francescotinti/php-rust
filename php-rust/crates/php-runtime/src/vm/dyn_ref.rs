//! Dynamic (string-callable) calls to the by-reference-first builtins
//! (`$f = 'sort'; $f($a)`, `call_user_func('next', $a)`, `array_map('reset', …)`).
//! The compiled ops bind the first argument to a caller slot; a dynamic call has
//! no slot, so the argument is bound here (a deferred place becomes a reference
//! cell, a reference stays one, a plain value — the trampoline's "must be passed
//! by reference, value given" case — is worked on as a temporary) and handed to
//! the builtin through a scratch slot appended to the caller frame for the call.

use super::*;

/// Lowercased name and first-parameter name of a by-reference-first builtin.
/// `current`/`key`/`pos` lost their `&` in PHP 8.1 and are not part of it.
fn ref_first_kind(reg: &crate::builtin::Registry, name: &[u8]) -> Option<(Vec<u8>, Option<BuiltinRefFn>)> {
    let lc = name.strip_prefix(b"\\").unwrap_or(name).to_ascii_lowercase();
    if let Some(Builtin::RefFirst(f)) = reg.get(&lc) {
        return Some((lc, Some(*f)));
    }
    match host_builtin_ref_first(&lc) {
        Some(b"current" | b"key" | b"pos") | None => None,
        Some(_) => Some((lc, None)),
    }
}

impl<'m> Vm<'m> {
    /// By-ref signature of a by-reference-first builtin, for the trampoline's
    /// by-ref warning (see `warn_trampoline_byref`).
    pub(super) fn builtin_byref_sig(&self, name: &[u8]) -> Option<(String, Vec<bool>, Vec<Vec<u8>>)> {
        let (lc, _) = ref_first_kind(&self.registry, name)?;
        let p: &[u8] = if lc == b"settype" { b"var" } else { b"array" };
        Some((String::from_utf8_lossy(&lc).into_owned(), vec![true], vec![p.to_vec()]))
    }

    /// Run `name` when it is a by-reference-first builtin: `Ok(Ok(result))`, or
    /// the untouched arguments back (`Ok(Err(args))`) for any other name.
    pub(super) fn dyn_ref_first(&mut self, name: &[u8], mut args: Vec<Zval>) -> Result<Result<Zval, Vec<Zval>>, PhpError> {
        let Some((lc, f)) = ref_first_kind(&self.registry, name) else { return Ok(Err(args)) };
        if args.is_empty() {
            return Err(PhpError::ArgumentCountError(format!(
                "{}() expects at least 1 argument, 0 given",
                String::from_utf8_lossy(&lc)
            )));
        }
        let top = self.frames.len() - 1;
        let first = match args.remove(0) {
            Zval::ArgPlace(p) => {
                let base = match p.base {
                    ArgPlaceBase::Local(s) => FieldBase::Local(s),
                    ArgPlaceBase::Global(s) => FieldBase::Global(s),
                    ArgPlaceBase::Superglobal(x) => FieldBase::Superglobal(x),
                    ArgPlaceBase::This => FieldBase::This,
                };
                let steps: Vec<FieldStep> = p
                    .steps
                    .iter()
                    .map(|s| match s {
                        ArgPlaceStep::Index => FieldStep::Index,
                        ArgPlaceStep::Prop(n) => FieldStep::Prop(n.clone()),
                        ArgPlaceStep::Append => FieldStep::Append,
                    })
                    .collect();
                Zval::Ref(self.make_ref_cell(top, base, &steps, p.keys.clone())?)
            }
            v => v,
        };
        // The rest travels by value.
        self.materialize_arg_places(top, &mut args, None)?;
        let rest: Vec<Zval> = args.into_iter().map(|a| a.deref_clone()).collect();
        if self.diags_pending() {
            let line = self.cur_line(top);
            self.flush_diags(line)?;
        }
        let slot = self.frames[top].slots.len();
        self.frames[top].slots.push(first);
        let result = match f {
            None => self.dispatch_host_builtin_ref(&lc, slot as Slot, rest),
            Some(f) => {
                let stringify = if calls::ref_builtin_string_coerces(&lc) {
                    let roots = calls::ref_stringify_roots(&self.frames[top].slots[slot].clone());
                    self.compute_stringify(&roots, false)?
                } else {
                    std::collections::HashMap::new()
                };
                let mut produced = Vec::new();
                let r = calls::builtin_ref_call(f, &mut self.frames[top].slots[slot], &rest, &mut produced, &mut self.diags, &stringify);
                if !produced.is_empty() {
                    self.write_output(&produced)?;
                }
                if self.diags_pending() {
                    let line = self.cur_line(top);
                    self.flush_diags(line)?;
                }
                r
            }
        };
        self.frames[top].slots.truncate(slot);
        result.map(Ok)
    }
}
