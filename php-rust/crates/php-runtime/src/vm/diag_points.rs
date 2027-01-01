//! S-195 — delivery of the pending diagnostics (the queue `Vm::diags` is global and deferred).
//!
//! `Op::Nop` is a delivery point ([`Vm::diag_point`]); the flush loop hands each diagnostic to the user handler
//! alone ([`Vm::raise_diagnostic_alone`]). Declared residues: wp195-harness/s195-criterio-promozione-c.md, p.55–56.

use super::*;

/// Mark bit of a pending diagnostic that belongs to the callee being entered ([`Vm::callee_diags`]).
const DIAG_CALLEE: Line = 1 << 30;

impl<'m> Vm<'m> {
    /// Deliver what is pending now, inside the op that raised it, at the line of that op.
    pub(super) fn flush_now(&mut self, top: usize) -> Result<(), PhpError> {
        let line = self.cur_line(top);
        self.flush_diags(line)
    }

    /// The leaf of `$a[..][k] OP= rhs`. For `.=` an object on either side is converted here, the element first, by
    /// the VM that can run `__toString` (the write funnel cannot: it appended the class name, or refused).
    pub(super) fn concat_last(&mut self, base: DimBase, top: usize, keys: &[Zval], key: Zval, op: BinOp, mut rhs: Zval) -> Result<Last, PhpError> {
        if op != BinOp::Concat {
            return Ok(Last::OpSet { key, op, rhs });
        }
        let mut cur = self.base_cell(base, top).deref_clone();
        for k in keys.iter().chain(std::iter::once(&key)) {
            cur = match (&cur, coerce_key_diag(k, &mut Default::default())) {
                (Zval::Array(a), Some(k)) => a.get(&k).map(|v| v.deref_clone()).unwrap_or(Zval::Null),
                _ => Zval::Null,
            };
        }
        let old = if matches!(cur, Zval::Object(_)) { Some(Zval::Str(self.vm_stringify(&cur)?)) } else { None };
        if matches!(rhs, Zval::Object(_)) {
            rhs = Zval::Str(self.vm_stringify(&rhs)?);
        }
        if old.is_none() && !matches!(rhs, Zval::Array(_)) {
            return Ok(Last::OpSet { key, op, rhs });
        }
        let value = apply_binop(op, old.as_ref().unwrap_or(&cur), &rhs, &mut self.diags)?;
        if self.diags_rendered < self.diags.len() {
            self.flush_now(top)?; // "Array to string conversion": before the store, as Zend
        }
        Ok(Last::Set { key, value })
    }

    /// The old value of a property `++`/`--` is about to rewrite. What reading it raises is delivered BEFORE the
    /// write, as Zend does (a handler that touches the property is overwritten: oss-fuzz 61469, 61865), preceded by
    /// the deprecation of the dynamic creation; the value is then read again, for the handler may have set it.
    pub(super) fn rmw_old(&mut self, top: usize, obj: &Zval, key: &[u8], slot: Option<u32>, name: &[u8]) -> Result<Zval, PhpError> {
        let before = self.diags.len();
        let old = read_property_at(obj, key, slot, &mut self.diags);
        if self.diags.len() == before {
            return Ok(old);
        }
        if let (None, Some(o)) = (slot, deref_object(obj)) {
            let (cid, cur) = (o.borrow().class_id as usize, self.frames[top].class);
            if matches!(resolve_prop_access(&self.classes, cid, name, cur), PropAccess::Dynamic)
                && self.magic_applies(&o, name, cur, MagicKind::Set, b"__set").is_none()
                && !self.dyn_prop_ok(cid, name).inspect_err(|_| self.diags.truncate(before))? // (refused: nothing was read)
            {
                let cls = String::from_utf8_lossy(&self.classes[cid].name).into_owned();
                let d = Diag::Deprecated(format!("Creation of dynamic property {cls}::${} is deprecated", String::from_utf8_lossy(name)));
                self.diags.insert(before, d);
            }
        }
        self.flush_now(top)?;
        Ok(read_property_at(obj, key, slot, &mut Default::default()))
    }

    /// [`Self::raise_diagnostic`] for the flush loop. What is pending AFTER this diagnostic is set aside while the
    /// user handler runs: the handler's own output re-enters the flush, which rendered it raw with the handler
    /// switched off. It comes back in place afterwards; when the handler throws it is dropped — PHP would not have
    /// got there. Left as it was (declared, S-195 p.55) when a warning that stands in for an Error PHP throws
    /// (`$s .= $object`) is among them: handing that one to the handler would hide the error altogether.
    pub(super) fn raise_diagnostic_alone(&mut self, errno: i64, message: &str, line: Line) -> Result<(), PhpError> {
        let (k0, outer) = (self.diags_rendered, !self.in_error_handler);
        // What the handler ITSELF raised and left pending renders the default way, at once: PHP never re-enters the handler for it.
        let own = |vm: &mut Self| {
            vm.raise_diagnostic(errno, message, line)?;
            if !outer || vm.diags.len() == vm.diags_rendered {
                return Ok(());
            }
            let k = vm.diags_rendered; // its "Undefined variable"s keep the line they were read at
            vm.diag_line_marks.iter_mut().filter(|m| m.0 >= k).for_each(|m| m.1 &= !(1 << 31));
            vm.in_error_handler = true;
            let r = vm.flush_diags(line);
            vm.in_error_handler = false;
            r
        };
        if k0 == self.diags.len() {
            own(self)
        } else if self.diags.iter().skip(k0).any(stand_in) {
            self.raise_diagnostic(errno, message, line)
        } else {
            self.with_diags_held(k0, own)
        }
    }

    /// Run `f` with the diagnostics from index `k0` on set aside; they come back in place, behind what `f` consumed.
    /// When `f` fails they are dropped — PHP would not have got there.
    pub(super) fn with_diags_held(&mut self, k0: usize, f: impl FnOnce(&mut Self) -> Result<(), PhpError>) -> Result<(), PhpError> {
        let k0 = k0.min(self.diags.len());
        let held = self.diags.split_off(k0);
        let (mut held_marks, kept): (Vec<_>, Vec<_>) = std::mem::take(&mut self.diag_line_marks).into_iter().partition(|(i, _)| *i >= k0);
        self.diag_line_marks = kept;
        f(self)?;
        let (k1, h) = (self.diags_rendered.max(k0), held.len());
        for m in self.diag_line_marks.iter_mut().filter(|(i, _)| *i >= k1) {
            m.0 += h;
        }
        held_marks.iter_mut().for_each(|m| m.0 += k1 - k0);
        self.diag_line_marks.append(&mut held_marks);
        self.diags.splice(k1..k1, held);
        Ok(())
    }

    /// `Op::Nop` with diagnostics pending (S-195): a delivery point. The PAIR of `Nop`s at the entry of a function
    /// that has a `try` delivers what the CALLER left pending, with the callee's frame set aside — reported at the
    /// call site, like PHP, and never inside one of the callee's `try`s — and then, in the callee's frame, what
    /// binding its typed parameters raised (`callee_diags`); the single `Nop`s around a try body (`try_stmt`),
    /// before a `yield` and before a `return` deliver what this activation raised since — the resume site delivers
    /// the resumer's (`resume_generator`). Nothing is delivered while an error handler runs.
    #[cold]
    #[inline(never)]
    pub(super) fn diag_point(&mut self, top: usize) -> Result<(), PhpError> {
        if self.in_error_handler {
            return Ok(());
        }
        let f = &self.frames[top];
        if top > 0 && matches!(f.func.ops.get(f.ip), Some(crate::bytecode::Op::Nop)) {
            let (k, n) = (self.diags_rendered, self.diags.len());
            let own = self.diag_line_marks.iter().filter(|(i, l)| (k..n).contains(i) && l & DIAG_CALLEE != 0).map(|m| m.0).min().unwrap_or(n);
            if own > k {
                self.flush_at_caller(top, own)?;
            }
        }
        let line = self.cur_line(top);
        self.flush_diags(line)
    }

    /// The op at `ip` of frame `top` left diagnostics pending (S-195, "correct first"): they are delivered at once, in
    /// its frame and at its line — a handler that throws does so THERE, before the statement goes on (a conversion
    /// warning turned into an ErrorException used to surface at the caller's next delivery point, after the side
    /// effects that follow it). Not when the op changed the frame (a call that bound its arguments, a return): the
    /// next op delivers. Nothing is delivered while an error handler runs.
    #[cold]
    #[inline(never)]
    pub(super) fn diag_after_op(&mut self, top: usize, ip: usize) -> Result<(), PhpError> {
        if self.in_error_handler || self.frames.len() != top + 1 {
            if self.in_error_handler && top < self.frames.len() {
                // S-195 p.66: what the handler itself raises is rendered at once, the default way (PHP does not
                // re-enter the handler for it), where it arises — not after the handler, at the outer line.
                let line = self.frames[top].func.lines.get(ip).copied().unwrap_or(0);
                return self.flush_diags(line);
            }
            return Ok(());
        }
        // A plain variable that `return`/`yield` takes as its operand is read BY that op in Zend: its "Undefined
        // variable" belongs to the leave, not to the `try` around it — left to the delivery points, as before.
        // (With a declared return type the variable is read by the type check, inside the `try`.) Internal PHP code
        // delivers nothing of its own accord either.
        use crate::bytecode::Op;
        let f = self.frames[top].func;
        let leave = |at: usize| match f.ops.get(at) {
            Some(Op::Ret | Op::ParkReturn) => f.ret_hint.is_none() || f.is_generator,
            Some(Op::Yield { .. }) => true,
            _ => false,
        };
        let var = |at: usize| matches!(f.ops.get(at), Some(Op::LoadVar { .. } | Op::LoadSlot(_)));
        let key = matches!(f.ops.get(ip), Some(Op::LoadVarPushConst { .. })) && matches!(f.ops.get(ip + 1), Some(Op::Yield { has_key: true }))
            || var(ip) && var(ip + 1) && matches!(f.ops.get(ip + 2), Some(Op::Yield { has_key: true }));
        // (a plain-variable key is loaded AFTER the value and swapped under it: `<value>; LoadVar k; Swap; Yield`)
        let sw = |at: usize| matches!(f.ops.get(at), Some(Op::Swap)) && matches!(f.ops.get(at + 1), Some(Op::Yield { has_key: true }));
        let key = key || sw(ip) || var(ip) && (sw(ip + 1) || var(ip + 1) && sw(ip + 2));
        if (var(ip) && leave(ip + 1)) || key || &f.file[..] == b"prelude" {
            return Ok(());
        }
        // (a jump has already moved `ip`: the op's own line, and its own `try` if the handler throws)
        let (line, at) = (self.frames[top].func.lines.get(ip).copied().unwrap_or(0), self.frames[top].ip);
        self.frames[top].ip = ip + 1;
        let r = self.flush_diags(line);
        if r.is_ok() && self.frames.len() == top + 1 {
            self.frames[top].ip = at;
        }
        r
    }

    /// Deliver the pending diagnostics before index `upto` at the call site of frame `top`, its frame set aside.
    fn flush_at_caller(&mut self, top: usize, upto: usize) -> Result<(), PhpError> {
        let line = self.cur_line(top - 1);
        let callee = self.frames.pop().expect("callee frame");
        let r = self.with_diags_held(upto, |vm| vm.flush_diags(line));
        self.frames.push(callee);
        r
    }

    /// The diagnostics from `from` on were raised binding the typed parameters of the callee in frame `top`: they carry
    /// its declaration line and, in a function with an entry delivery point, are delivered in its frame (S-195 p.56).
    #[cold]
    #[inline(never)]
    pub(super) fn callee_diags(&mut self, top: usize, from: usize) {
        let f = self.frames[top].func;
        let entry = f.ops.windows(2).any(|w| matches!(w, [crate::bytecode::Op::Nop, crate::bytecode::Op::Nop]));
        let line = f.lines.iter().copied().find(|l| *l != 0).unwrap_or(0);
        self.diag_line_marks.retain(|(i, _)| *i < from);
        self.mark_pending_diag_lines(from, if entry { line | DIAG_CALLEE } else { line });
    }

    /// The warning of a refused bind (`reject_static_bind`), delivered at once. The refused object is released HERE and,
    /// when this was its last holder, destroyed at once (a light sweep, as at a `Ret`) — not at the end of the
    /// statement. Noted again first: the sweep at the user handler's return spent its note while the callers held it.
    #[cold]
    #[inline(never)]
    pub(super) fn flush_refused(&mut self, line: Line, new_this: &mut Option<Zval>) -> Result<(), PhpError> {
        let r = self.flush_diags(line);
        if let Some(t) = new_this.take() {
            self.gc_note(&t);
        }
        r?;
        self.gc_sweep_impl(None, false)
    }
}

/// The warning that stands in, out of the infallible string funnel, for the Error PHP throws.
fn stand_in(d: &Diag) -> bool {
    matches!(d, Diag::Warning(m) if m.starts_with("Object of class ") && m.ends_with(" could not be converted to string"))
}

/// What a builtin that failed to convert an object to a string throws (lot 96): the first stand-in raised since `mark`; what
/// came after it was never said.
pub(super) fn unstringable(diags: &mut Diags, mark: usize) -> Option<PhpError> {
    let at = mark + diags.get(mark..)?.iter().position(stand_in)?;
    let Some(Diag::Warning(m)) = diags.drain(at..).next() else { return None };
    Some(PhpError::Error(m))
}

/// The values a [`ref_builtin_string_coerces`] builtin will string-coerce: the
/// elements of its target array (following a reference to it). One level only —
/// the sort coerces the top-level values, not anything nested inside them.
pub(super) fn ref_stringify_roots(name: &[u8], cell: &Zval, rest: &[Zval]) -> Vec<Zval> {
    let natural = matches!(name, b"natsort" | b"natcasesort");
    match cell {
        _ if !natural && !matches!(rest.first().map(Zval::deref_clone), Some(Zval::Long(f)) if matches!(f & !8, 2 | 5 | 6)) => Vec::new(),
        Zval::Array(a) if a.len() > 1 => a.iter().map(|(_, v)| v.clone()).collect(),
        Zval::Ref(c) => ref_stringify_roots(name, &c.borrow(), rest),
        _ => Vec::new(),
    }
}
