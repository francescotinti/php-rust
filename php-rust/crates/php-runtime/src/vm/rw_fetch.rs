//! S-195 — the read half of a read-modify-write (`$u++`, `$u .= x`, `$a[k] += 1`). Zend fetches the target for
//! RW and reports what is missing — the variable, then every key on the way — BEFORE the write, so a handler that
//! throws leaves the target untouched. These used to be silent: the target was read as `null` without a word.

use super::*;
use super::php85::aa_path::RwStop;

impl<'m> Vm<'m> {
    /// The local `slot`, about to be read and rewritten, is not set. A compiler temporary (no name) stays silent.
    #[cold]
    #[inline(never)]
    pub(super) fn rw_undef(&mut self, top: usize, slot: usize) -> Result<(), PhpError> {
        let Some(name) = unit_slot_name(&self.seed_globals, self.frames[top].func, slot).filter(|n| !n.is_empty()) else { return Ok(()) };
        self.diags.push(Diag::Warning(format!("Undefined variable ${}", String::from_utf8_lossy(name))));
        self.flush_now(top)
    }

    /// (lot 61) `unset($u[0])`, `unset($u->p[0])`: the walk starts from a local that is not set. The compiler's own
    /// locals (unnamed, or `@…`: the copy a `$$n` path works on) stay silent.
    #[cold]
    #[inline(never)]
    pub(super) fn unset_undef(&mut self, top: usize, slot: usize) -> Result<(), PhpError> {
        if unit_slot_name(&self.seed_globals, self.frames[top].func, slot).is_some_and(|n| n.first() == Some(&b'@') || &n[..] == b"GLOBALS") { return Ok(()); } // (`unset($GLOBALS['k'])` walks the symbol table)
        self.rw_undef(top, slot)
    }

    /// `function() use ($u)` with `$u` not set: the warning carries the line of the `use` variable (S-195 p.67).
    #[cold]
    #[inline(never)]
    pub(super) fn capture_undef(&mut self, top: usize, slot: usize, line: Line) -> Result<(), PhpError> {
        let Some(name) = unit_slot_name(&self.seed_globals, self.frames[top].func, slot).filter(|n| !n.is_empty()) else { return Ok(()) };
        let from = self.diags.len();
        self.diags.push(Diag::Warning(format!("Undefined variable ${}", String::from_utf8_lossy(name))));
        self.mark_pending_diag_lines(from, line);
        self.flush_now(top)
    }

    /// `$GLOBALS['x']` read (alone, or as the read half of a write) while the global is not set.
    #[cold]
    #[inline(never)]
    pub(super) fn rw_global(&mut self, top: usize, slot: usize) -> Result<(), PhpError> {
        let Some(name) = self.frames[0].func.slot_names.get(slot).filter(|n| !n.is_empty()) else { return Ok(()) };
        self.diags.push(Diag::Warning(format!("Undefined global variable ${}", String::from_utf8_lossy(name))));
        self.flush_now(top)
    }

    /// A data superglobal read as a whole after `unset($_SERVER)` (S-195 lot 40).
    #[cold]
    #[inline(never)]
    pub(super) fn sg_undef(&mut self, top: usize, idx: u8) -> Result<(), PhpError> {
        // (an embedder that seeds no superglobal at all — the test runner, a bare module — keeps the silent null)
        if self.superglobals.iter().take(7).all(|v| matches!(v, Zval::Undef)) { return Ok(()); }
        self.diags.push(Diag::Warning(format!("Undefined global variable ${}", String::from_utf8_lossy(crate::bytecode::SUPERGLOBAL_NAMES[idx as usize]))));
        self.flush_now(top)
    }

    /// `$n->p++` / `$n->p OP= x` on what is not an object: the Error Zend throws, with its verb.
    #[cold]
    #[inline(never)]
    pub(super) fn rw_non_object(recv: &Zval, name: &[u8], verb: &str) -> PhpError {
        if matches!(recv, Zval::Closure(_)) { return PhpError::Error(format!("Cannot create dynamic property Closure::${}", String::from_utf8_lossy(name))); }
        PhpError::Error(format!("Attempt to {verb} property \"{}\" on {}", String::from_utf8_lossy(name), recv.value_name_for_error()))
    }

    /// `PropGet` met a receiver that is not an object. When it is the read of `$n->p OP= x` — the only emitter of
    /// `PropGet; [Stringify]; Swap; [Stringify]; <binary>; PropSet` on the same name — Zend never reads: it throws.
    #[cold]
    #[inline(never)]
    pub(super) fn rw_prop_read(&self, top: usize, recv: &Zval, name: &[u8]) -> Result<(), PhpError> {
        let f = &self.frames[top];
        let ops = &f.func.ops;
        let mut i = f.ip;
        if matches!(ops.get(i), Some(Op::Stringify)) { i += 1; }
        if !matches!(ops.get(i), Some(Op::Swap)) { return Ok(()); }
        let same = |o: &Op| matches!(o, Op::PropSet { name: n, .. } | Op::PropSetPop { name: n, .. } | Op::BinaryTCPropSetPop { name: n, .. } if &n[..] == name);
        if ops.iter().skip(i + 1).take(3).any(same) { Err(Self::rw_non_object(recv, name, "assign")) } else { Ok(()) }
    }

    /// One index step of an RW walk over the VALUE `cur`: what converting the key raises (once — the key is handed
    /// on already converted), then the missing key. `None`: not a container an RW fetch walks into.
    fn rw_index(&mut self, cur: &Zval, k: &mut Zval) -> Result<Option<Zval>, PhpError> {
        match cur {
            Zval::Array(_) | Zval::Null | Zval::Undef => {}
            Zval::Bool(false) => { self.diags.push(Diag::Deprecated("Automatic conversion of false to array is deprecated".to_string())); super::scalar_ref::f2a_said(1); }
            Zval::Str(_) if matches!(k, Zval::Str(s) if matches!(Key::from_zstr(s), Key::Str(_))) => {
                return Err(PhpError::TypeError("Cannot access offset of type string on string".to_string()));
            }
            _ => return Ok(None),
        }
        let n = self.diags.len();
        let Some(kk) = coerce_key_diag(k, &mut self.diags) else {
            self.diags.truncate(n); // not a key: the write funnel raises its error
            return Ok(None);
        };
        if self.diags.len() > n {
            *k = match &kk {
                Key::Int(i) => Zval::Long(*i),
                Key::Str(s) => Zval::Str(s.clone()),
            };
        }
        if let Zval::Array(a) = cur {
            if let Some(v) = a.get(&kk) {
                return Ok(Some(v.deref_clone()));
            }
        }
        self.diags.push(Diag::Warning(match kk {
            Key::Int(i) => format!("Undefined array key {i}"),
            Key::Str(s) => format!("Undefined array key \"{}\"", String::from_utf8_lossy(s.as_bytes())),
        }));
        Ok(Some(Zval::Null))
    }

    fn rw_base_local(&mut self, top: usize, s: usize) {
        if Self::slot_undef(&self.frames[top].slots[s]) {
            if let Some(name) = unit_slot_name(&self.seed_globals, self.frames[top].func, s).filter(|n| !n.is_empty()) {
                self.diags.push(Diag::Warning(format!("Undefined variable ${}", String::from_utf8_lossy(name))));
            }
        }
    }

    fn rw_base_global(&mut self, s: usize) {
        if Self::slot_undef(&self.frames[0].slots[s]) {
            if let Some(name) = self.frames[0].func.slot_names.get(s).filter(|n| !n.is_empty()) {
                self.diags.push(Diag::Warning(format!("Undefined global variable ${}", String::from_utf8_lossy(name))));
            }
        }
    }

    /// `$a[k1]…[kn] OP`: the base variable, then on the way down every key that is missing (a container that is
    /// `null` or `false` is about to become an array, so its key is missing too).
    pub(super) fn rw_path(&mut self, base: DimBase, top: usize, keys: &mut [Zval], key: &mut Zval) -> Result<(), PhpError> {
        let before = self.diags.len(); super::scalar_ref::f2a_said(0);
        match base {
            DimBase::Local(s) => self.rw_base_local(top, s as usize),
            DimBase::Global(s) => self.rw_base_global(s as usize),
            DimBase::Superglobal(_) => {}
        }
        let mut cur = self.base_cell(base, top).deref_clone();
        let mut out = Ok(());
        for k in keys.iter_mut().chain(std::iter::once(key)) {
            match self.rw_index(&cur, k) {
                Ok(Some(v)) => cur = v,
                Ok(None) => break,
                Err(e) => {
                    out = Err(e);
                    break;
                }
            }
        }
        if self.diags.len() > before {
            self.flush_now(top)?;
        }
        out
    }

    /// The same walk over a path with property steps (`$o->p[k]++`, `$o->q->r .= x`): every step of an RW chain is
    /// fetched for RW, so a property that is not there is reported too, and a step into what is not an object is
    /// the Error — `leaf` is the verb of the op on a last property step. A property the class may serve by magic,
    /// a hook or a visibility rule ends the walk: the funnel owns it.
    /// (lot 95) What it returns is where it stopped, for the caller to go on through the protocol (`vm/aa_path`).
    pub(super) fn rw_field(&mut self, base: FieldBase, top: usize, steps: &[FieldStep], keys: &mut [Zval], leaf: &str) -> Result<Option<RwStop>, PhpError> {
        let before = self.diags.len();
        let cur = match base {
            FieldBase::Local(s) => {
                self.rw_base_local(top, s as usize);
                self.frames[top].slots[s as usize].deref_clone()
            }
            FieldBase::Global(s) => {
                self.rw_base_global(s as usize);
                self.frames[0].slots[s as usize].deref_clone()
            }
            FieldBase::Superglobal(i) => self.superglobals[i as usize].deref_clone(),
            FieldBase::This => match &self.frames[top].this {
                Some(t) => t.deref_clone(),
                None => return Ok(None),
            },
        };
        let stop = self.rw_walk(cur, top, steps, 0, keys, 0, leaf);
        if self.diags.len() > before {
            self.flush_now(top)?; // (the base variable's own warning)
        }
        stop
    }

    /// The walk itself, from the value `cur` before `steps[at]` (whose key, if any, is `keys[k]`).
    pub(super) fn rw_walk(&mut self, mut cur: Zval, top: usize, steps: &[FieldStep], at: usize, keys: &mut [Zval], mut k: usize, leaf: &str) -> Result<Option<RwStop>, PhpError> {
        let before = self.diags.len(); super::scalar_ref::f2a_said(0);
        let (mut out, mut stop) = (Ok(()), None);
        for (i, step) in steps.iter().enumerate().skip(at) {
            let here = k;
            let owned;
            let name: &[u8] = match step {
                FieldStep::Append => break,
                FieldStep::Index => {
                    let Some(key) = keys.get_mut(k) else { break };
                    k += 1;
                    match self.rw_index(&cur, key) {
                        Ok(Some(v)) => cur = v,
                        Ok(None) => { stop = Some((i, here)); break }
                        Err(e) => {
                            out = Err(e);
                            break;
                        }
                    }
                    continue;
                }
                FieldStep::Prop(n) => n,
                FieldStep::PropDyn => {
                    let Some(key) = keys.get(k) else { break };
                    k += 1;
                    owned = php_types::convert::to_zstr(key, &mut Default::default());
                    owned.as_bytes()
                }
            };
            let Zval::Object(o) = &cur else {
                out = Err(Self::rw_non_object(&cur, name, if i + 1 == steps.len() { leaf } else { "modify" }));
                break;
            };
            let next = {
                let Ok(b) = o.try_borrow() else { break };
                let cid = b.class_id as usize;
                let fs = FieldScope { classes: &self.classes, scope: self.frames[top].class };
                let Some(key) = fs.prop_key_read(cid, name) else { stop = Some((i, here)); break };
                match b.props.get(key.as_ref()) {
                    Some(v) if !matches!(v, Zval::Undef) => Some(v.deref_clone()),
                    Some(_) => { stop = Some((i, here)); break }
                    None => {
                        if b.lazy.is_some()
                            || resolve_method_runtime(&self.classes, cid, b"__get").is_some() || self.magic_applies(o, name, self.frames[top].class, MagicKind::Get, b"__get").is_some()
                            || self.prop_hook(cid, name, false).is_some()
                            || self.prop_hook(cid, name, true).is_some()
                        {
                            stop = Some((i, here));
                            break;
                        }
                        let cls = String::from_utf8_lossy(b.class_name.as_bytes()).into_owned();
                        self.diags.push(Diag::Warning(format!("Undefined property: {cls}::${}", String::from_utf8_lossy(name))));
                        None
                    }
                }
            };
            cur = next.unwrap_or(Zval::Null);
        }
        if self.diags.len() > before {
            self.flush_now(top)?;
        }
        out.map(|()| stop.map(|(step, key)| RwStop { cur, step, key }))
    }
}
