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

/// PHP's names of the by-reference out-parameters of the [`host_builtin_out_param`]
/// builtins (first, second), for the trampoline's "must be passed by reference" warning.
fn out_param_names(canon: &[u8]) -> (&'static [u8], &'static [u8]) {
    match canon {
        b"parse_str" => (b"result", b""),
        b"preg_replace" | b"preg_replace_callback" | b"str_replace" | b"str_ireplace" => (b"count", b""),
        b"flock" => (b"would_block", b""),
        b"proc_open" => (b"pipes", b""),
        b"pcntl_sigprocmask" => (b"old_signals", b""),
        b"system" | b"passthru" => (b"result_code", b""),
        b"exec" => (b"output", b"result_code"),
        b"grapheme_extract" => (b"next", b""),
        b"similar_text" => (b"percent", b""),
        b"is_callable" => (b"callable_name", b""),
        b"stream_socket_client" => (b"error_code", b"error_message"),
        b"headers_sent" => (b"filename", b"line"),
        b"getimagesize" | b"getimagesizefromstring" => (b"image_info", b""),
        b"getopt" => (b"rest_index", b""),
        b"openssl_encrypt" => (b"tag", b""),
        _ => (b"matches", b""),
    }
}

impl<'m> Vm<'m> {
    /// A deferred place argument bound by reference (the by-ref branch of
    /// `materialize_arg_places`, whatever the place's depth).
    fn place_cell(&mut self, top: usize, p: &ArgPlace) -> Result<Rc<RefCell<Zval>>, PhpError> {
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
        self.make_ref_cell(top, base, &steps, p.keys.clone())
    }

    /// Run `name` when it is a host builtin with by-reference out-parameters
    /// (`preg_match`'s `&$matches`, `similar_text`'s `&$percent`, …) called as a
    /// string callable: a supplied variable is bound and receives the out-value;
    /// a plain value (the trampoline, which already warned) gets nothing back.
    pub(super) fn dyn_out(&mut self, name: &[u8], mut args: Vec<Zval>) -> Result<Result<Zval, Vec<Zval>>, PhpError> {
        let Some((canon, i1)) = host_builtin_out_param(name.strip_prefix(b"\\").unwrap_or(name)) else { return Ok(Err(args)) };
        let i2 = host_builtin_out_param_second(canon);
        // Without the out argument the plain host arm (when there is one) is the call.
        if args.len() <= i1 && host_builtin_canonical(canon).is_some() {
            return Ok(Err(args));
        }
        let top = self.frames.len() - 1;
        let mut cells: [Option<Rc<RefCell<Zval>>>; 2] = [None, None];
        for (k, idx) in [Some(i1), i2].into_iter().enumerate() {
            let Some(a) = idx.and_then(|i| args.get_mut(i)) else { continue };
            let cell = match std::mem::replace(a, Zval::Null) {
                Zval::ArgPlace(p) => self.place_cell(top, &p)?,
                Zval::Ref(c) => c,
                v => {
                    *a = v;
                    continue;
                }
            };
            *a = cell.borrow().deref_clone();
            cells[k] = Some(cell);
        }
        self.materialize_arg_places(top, &mut args, None)?;
        let args: Vec<Zval> = args.into_iter().map(|a| a.deref_clone()).collect();
        let (result, out, out2) = self.dispatch_host_builtin_out(canon, args, i1)?;
        if self.diags_pending() {
            let line = self.cur_line(top);
            self.flush_diags(line)?;
        }
        if let Some(c) = &cells[0] {
            *c.borrow_mut() = out;
        }
        if let (Some(c), Some(v)) = (&cells[1], out2) {
            *c.borrow_mut() = v;
        }
        Ok(Ok(result))
    }

    /// By-ref signature of a by-reference-first builtin, for the trampoline's
    /// by-ref warning (see `warn_trampoline_byref`).
    pub(super) fn builtin_byref_sig(&self, name: &[u8]) -> Option<(String, Vec<bool>, Vec<Vec<u8>>)> {
        if let Some((canon, i)) = host_builtin_out_param(name) {
            let mut by_ref = vec![false; i + 1];
            let mut names = vec![Vec::new(); i + 1];
            by_ref[i] = true;
            names[i] = out_param_names(canon).0.to_vec();
            if let Some(j) = host_builtin_out_param_second(canon) {
                by_ref.resize(j + 1, false);
                names.resize(j + 1, Vec::new());
                by_ref[j] = true;
                names[j] = out_param_names(canon).1.to_vec();
            }
            return Some((String::from_utf8_lossy(canon).into_owned(), by_ref, names));
        }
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
            Zval::ArgPlace(p) => Zval::Ref(self.place_cell(top, &p)?),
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
