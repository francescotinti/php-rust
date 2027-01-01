//! S-195 lot 19 — a builtin that takes an argument by reference, reached through a NAME (`$f = 'sort'; $f($a)`,
//! `call_user_func_array('preg_match', [$p, $s, &$m])`, `next(...)`): the deferred place of the argument is bound as a
//! reference, like Zend's SEND_VAR_EX against the arginfo of the internal function. A value where a reference is wanted
//! warns ("must be passed by reference, value given") and the call goes on over a copy, like Zend's trampoline.
//! Before, these calls died: "Call to undefined function next()", "dynamic call to by-reference builtin sort()".

use super::*;

enum Kind {
    /// A registry builtin whose first argument is by reference (`sort`, `array_push`, …).
    Reg,
    /// A host builtin of the same shape (`usort`, `array_walk`, `reset`, `next`, …).
    Host(&'static [u8]),
    /// A host builtin with one or two output parameters (`preg_match`, `exec`, …).
    Out(&'static [u8], usize),
    /// `sscanf` / `fscanf`: every argument from the third on receives a conversion.
    Scanf(&'static [u8]),
}

impl<'m> Vm<'m> {
    /// W-fetch of a deferred place: the argument becomes the shared cell of the variable, element or property.
    fn ref_place(&mut self, top: usize, a: &mut Zval) -> Result<(), PhpError> {
        let Zval::ArgPlace(p) = a else { return Ok(()) };
        let p = Rc::clone(p);
        let base = match p.base {
            ArgPlaceBase::Local(s) | ArgPlaceBase::LocalSnap(s) => FieldBase::Local(s),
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
        let keys = if steps.is_empty() { Vec::new() } else { p.keys.clone() };
        *a = Zval::Ref(self.make_ref_cell(top, base, &steps, keys)?);
        Ok(())
    }

    /// (lot 61) `call_user_func[_array]('str_replace', …)` with a VALUE where the builtin wants a reference: the
    /// by-value routes serve such a call without a word ([`Self::dyn_ref_builtin`] steps aside), so the trampoline
    /// asks here for the by-reference positions and warns as for a user function.
    pub(in crate::vm) fn quiet_out_sig(&self, name: &[u8]) -> Option<(String, Vec<bool>, Vec<Vec<u8>>)> {
        let lc = name.strip_prefix(b"\\").unwrap_or(name).to_ascii_lowercase();
        let (_, first) = host_builtin_out_param(&lc)?;
        let quiet = self.registry.get(&lc[..]).is_some_and(|b| !matches!(b, Builtin::RefFirst(_))) || host_builtin_canonical(&lc).is_some() || crate::vm::calls::host_builtin_out_dynamic(&lc).is_some();
        if !quiet {
            return None;
        }
        let pos: Vec<usize> = std::iter::once(first).chain(host_builtin_out_param_second(&lc)).collect();
        let n = pos.iter().max().map_or(0, |m| m + 1);
        let named = crate::vm::zpp::by_ref_names(&lc);
        let mut names = vec![Vec::new(); n];
        for (i, name) in named.iter() {
            if let Some(slot) = names.get_mut(*i) {
                *slot = name.to_string().into_bytes();
            }
        }
        Some((String::from_utf8_lossy(&lc).into_owned(), (0..n).map(|i| pos.contains(&i)).collect(), names))
    }

    /// The call of the by-reference builtin `name` (lower case) made through its name; `None` when `name` is not one
    /// (the arguments are then untouched) or when the by-value routes of [`Self::invoke_named`] already serve it.
    pub(in crate::vm) fn dyn_ref_builtin(&mut self, name: &[u8], args: &mut Vec<Zval>) -> Result<Option<Zval>, PhpError> {
        let (in_registry, ref_first) = match self.registry.get(name) {
            Some(Builtin::RefFirst(_)) => (true, true),
            Some(_) => (true, false),
            None => (false, false),
        };
        // (A builtin with an output parameter can be a plain registry one too: `str_replace` and its `&$count`.)
        let kind = if ref_first {
            Kind::Reg
        } else if let Some((c, i)) = (!in_registry || args.len() >= 2).then(|| host_builtin_out_param(name)).flatten() {
            Kind::Out(c, i)
        } else if in_registry {
            return Ok(None);
        } else if let Some(c) = host_builtin_ref_first(name).filter(|c| *c != &b"current"[..] && *c != &b"pos"[..] && *c != &b"key"[..]) {
            // (`current` / `key` lost their `&` in PHP 8.1: by value, served by the caller.)
            Kind::Host(c)
        } else if let Some(c) = host_builtin_scanf(name) {
            Kind::Scanf(c)
        } else {
            return Ok(None);
        };
        if args.is_empty() {
            return Ok(None);
        }
        let top = self.frames.len() - 1;
        let pos: Vec<usize> = match kind {
            Kind::Out(_, i) => std::iter::once(i).chain(host_builtin_out_param_second(name)).collect(),
            Kind::Scanf(_) => (2..args.len()).collect(),
            _ => vec![0],
        };
        if let Kind::Out(..) = kind {
            let bindable = pos.iter().any(|&i| matches!(args.get(i), Some(Zval::ArgPlace(_) | Zval::Ref(_))));
            if !bindable && (in_registry || host_builtin_canonical(name).is_some() || crate::vm::calls::host_builtin_out_dynamic(name).is_some()) {
                return Ok(None);
            }
        }
        // A plain local handed to a host builtin of the first shape: the builtin works on the slot itself.
        if let (Kind::Host(c), Some(Zval::ArgPlace(p))) = (&kind, args.first()) {
            if let (ArgPlaceBase::Local(s), true) = (p.base, p.steps.is_empty()) {
                let mut rest = args.split_off(1);
                args.clear();
                self.by_value(top, &mut rest, &[])?;
                let at = self.native_enter(&Rc::from(*c), &rest, Some(s as Slot));
                let r = self.dispatch_host_builtin_ref(c, s as Slot, rest);
                return self.native_leave(at, r).map(Some);
            }
        }
        let line = self.cur_line(top);
        let names = crate::vm::zpp::by_ref_names(name);
        for &i in &pos {
            if i >= args.len() {
                continue;
            }
            if matches!(args[i], Zval::ArgPlace(_)) {
                let mut a = std::mem::replace(&mut args[i], Zval::Null);
                self.ref_place(top, &mut a)?;
                args[i] = a;
            } else if !matches!(args[i], Zval::Ref(_)) {
                let shown = String::from_utf8_lossy(name);
                let msg = match names.iter().find(|(j, _)| *j == i) {
                    Some((_, n)) => format!("{shown}(): Argument #{} ({}{n}) must be passed by reference, value given", i + 1, '$'),
                    None => format!("{shown}(): Argument #{} must be passed by reference, value given", i + 1),
                };
                self.raise_diagnostic(2, &msg, line)?;
            }
        }
        self.by_value(top, args, &pos)?;
        match kind {
            Kind::Reg => {
                let mut cell = args.remove(0);
                let rest: Vec<Zval> = std::mem::take(args);
                let (f, sc) = crate::vm::builtin_fast::ref_parts_n(&self.registry, name, rest.len());
                let Some(f) = f else { return Err(crate::vm::zpp::ref_unresolved(name, rest.len() as u32)) };
                if self.diags_pending() {
                    self.flush_diags(line)?;
                }
                let stringify = if sc {
                    let roots = crate::vm::calls::ref_stringify_roots(name, &cell, &rest);
                    self.compute_stringify(&roots, false)?
                } else {
                    std::collections::HashMap::new()
                };
                let mut produced = Vec::new();
                let result = crate::vm::calls::builtin_ref_call(f.0, &mut cell, &rest, &mut produced, &mut self.diags, &stringify);
                if !produced.is_empty() {
                    self.write_output(&produced)?;
                }
                if self.diags_pending() {
                    self.flush_diags(line)?;
                }
                match result {
                    Err(e) => {
                        let mut shown = vec![cell.deref_clone()];
                        shown.extend(rest);
                        Err(self.builtin_thrown(name, &shown, e))
                    }
                    Ok(v) => Ok(Some(v)),
                }
            }
            Kind::Host(c) => {
                // The builtin wants a slot of the calling frame: a temporary one holds the cell (or the copy).
                let first = args.remove(0);
                let rest: Vec<Zval> = std::mem::take(args);
                self.frames[top].slots.push(first);
                let s = self.frames[top].slots.len() - 1;
                let at = self.native_enter(&Rc::from(c), &rest, Some(s as Slot));
                let r = self.dispatch_host_builtin_ref(c, s as Slot, rest);
                self.frames[top].slots.truncate(s);
                self.native_leave(at, r).map(Some)
            }
            Kind::Out(c, i) => {
                let cells: Vec<(usize, Rc<RefCell<Zval>>)> = pos
                    .iter()
                    .filter_map(|&k| match args.get(k) {
                        Some(Zval::Ref(rc)) => Some((k, Rc::clone(rc))),
                        _ => None,
                    })
                    .collect();
                // Like the compiled call: the output positions travel as null (`exec` appends to the array it is given).
                let keeps = c == &b"exec"[..];
                for &k in &pos {
                    if k < args.len() {
                        args[k] = if keeps { args[k].deref_clone() } else { Zval::Null };
                    }
                }
                self.flush_diags(line)?;
                self.zpp_native(top, c, args)?;
                let (result, out, out2) = match self.dispatch_host_builtin_out(c, args.clone(), i) {
                    Ok(r) => r,
                    Err(e) => return Err(self.builtin_thrown(c, args, e)),
                };
                self.flush_diags(line)?;
                for (k, rc) in cells {
                    if k == i {
                        *rc.borrow_mut() = out.clone();
                    } else if let Some(v) = &out2 {
                        *rc.borrow_mut() = v.clone();
                    }
                }
                Ok(Some(result))
            }
            Kind::Scanf(c) => {
                let outs: Vec<Zval> = args.split_off(2.min(args.len()));
                let Some(results) = self.dispatch_host_builtin_scanf(c, std::mem::take(args))? else { return Ok(Some(Zval::Bool(false))) };
                if outs.is_empty() {
                    let mut arr = PhpArray::new();
                    for v in results {
                        let _ = arr.append(v.unwrap_or(Zval::Null));
                    }
                    return Ok(Some(Zval::Array(Rc::new(arr))));
                }
                // Like the compiled call: the variables beyond the conversions are left as they are.
                let mut count = 0i64;
                for (v, out) in results.into_iter().zip(&outs) {
                    count += v.is_some() as i64;
                    if let Zval::Ref(rc) = out {
                        *rc.borrow_mut() = v.unwrap_or(Zval::Null);
                    }
                }
                Ok(Some(Zval::Long(count)))
            }
        }
    }

    /// The arguments outside `refs` are read: a deferred place is R-fetched, a reference is followed.
    fn by_value(&mut self, top: usize, args: &mut [Zval], refs: &[usize]) -> Result<(), PhpError> {
        self.materialize_arg_places(top, args, None)?;
        for (i, a) in args.iter_mut().enumerate() {
            if !refs.contains(&i) && matches!(a, Zval::Ref(_)) {
                *a = a.deref_clone();
            }
        }
        Ok(())
    }
}
