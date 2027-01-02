//! S-195 lot 99 — the deprecation of a callable that names its class relatively (`"self::m"`, `["parent", "m"]`,
//! `[C, "parent::m"]`) is raised where Zend raises it: while the callable is being resolved, before the verdict. A user
//! handler that throws there decides the call (`zend_is_callable_ex` with an exception pending).

use super::*;
use crate::bytecode::Op;
use crate::hir::HintKind;

thread_local! {
    /// What the handler threw while a value was checked against a `callable` type, for the cold path that builds the
    /// TypeError; `true`: the type is refused all the same (a return type then chains it).
    static THROWN: std::cell::RefCell<Option<(PhpError, bool)>> = const { std::cell::RefCell::new(None) };
}

impl<'m> Vm<'m> {
    /// Whether `v` has the shape of a relative callable: all a plain callable pays.
    #[inline]
    pub(in crate::vm) fn relative_callable(v: &Zval) -> bool {
        match v {
            Zval::Str(s) => {
                let b = s.as_bytes();
                [&b"self::"[..], b"parent::", b"static::"].iter().any(|w| b.len() > w.len() && b[..w.len()].eq_ignore_ascii_case(w))
            }
            Zval::Array(a) if a.len() == 2 => {
                matches!(a.get(&Key::Int(0)).map(Zval::deref_clone), Some(Zval::Str(c)) if super::zpp::is_scope_word(c.as_bytes()))
                    || matches!(a.get(&Key::Int(1)).map(Zval::deref_clone), Some(Zval::Str(m)) if m.as_bytes().windows(2).any(|w| w == b"::"))
            }
            _ => false,
        }
    }

    /// Zend's deprecation for `v`, if it resolves; `true`: for a scope word given as the class.
    fn relative_msg(&self, v: &Zval) -> Option<(String, bool)> {
        let class = match v {
            Zval::Str(s) => s.as_bytes().windows(2).position(|w| w == b"::").map(|at| s.as_bytes()[..at].to_vec()),
            Zval::Array(a) => match a.get(&Key::Int(0)).map(Zval::deref_clone) { Some(Zval::Str(c)) => Some(c.as_bytes().to_vec()), _ => None },
            _ => None,
        };
        class.and_then(|c| self.scope_word_msg(&c)).map(|m| (m, true)).or_else(|| self.rel_msg(v).map(|m| (m, false)))
    }

    /// Raise it now, at `line`. `Err`: what the handler threw, and the flag of [`Self::relative_msg`].
    #[cold]
    #[inline(never)]
    fn relative_note(&mut self, v: &Zval, line: Line) -> Result<(), (PhpError, bool)> {
        let Some((msg, word)) = self.relative_msg(v) else { return Ok(()) };
        let from = self.diags.len();
        self.diag_line_marks.retain(|(i, _)| *i < from);
        self.diags.push(Diag::Deprecated(msg));
        if self.frames.is_empty() {
            return Ok(());
        }
        self.flush_diags(line).map_err(|e| (e, word))
    }

    /// For a builtin already marked as running, at the line of the running op.
    pub(in crate::vm) fn callable_note(&mut self, v: &Zval) -> Result<(), PhpError> {
        if !Self::relative_callable(v) {
            return Ok(());
        }
        let line = self.frames.len().checked_sub(1).map_or(0, |top| self.cur_line(top));
        self.relative_note(v, line).map_err(|(e, _)| e)
    }

    /// For the argument `v` of builtin `f`, not entered yet: `args` are its arguments, for the trace.
    /// `call_user_func[_array]` compiled into the call itself has no frame, and refuses the callable with a TypeError
    /// whose `previous` is what the handler threw.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn zpp_note(&mut self, f: &[u8], args: &[Zval], v: &Zval) -> Result<(), PhpError> {
        let Some(top) = self.frames.len().checked_sub(1) else { return self.callable_note(v) };
        let fr = &self.frames[top];
        let direct = matches!(f, b"call_user_func" | b"call_user_func_array")
            && matches!(fr.ip.checked_sub(1).and_then(|i| fr.func.ops.get(i)), Some(Op::CallHostBuiltin { name, .. }) if name.eq_ignore_ascii_case(f));
        let at = self.native_calls.len();
        if !direct {
            self.native_mark(f, args);
        }
        let line = self.cur_line(top);
        let r = self.relative_note(v, line);
        self.native_calls.truncate(at);
        let Err((e, word)) = r else { return Ok(()) };
        let reason = match word {
            _ if !direct => None,
            true => Some("(null)".to_string()),
            false if self.is_value_callable(v) => None,
            false => self.callable_reason(v),
        };
        let Some(reason) = reason else { return Err(e) };
        Err(self.chained_type_error(e, &format!("{}(): Argument #1 ($callback) must be a valid callback, {reason}", String::from_utf8_lossy(f))))
    }

    /// For a written-out `Closure::fromCallable($v)`. (The form `[C, "parent::m"]`, which phpr refuses there, stays silent.)
    pub(in crate::vm) fn from_callable_note(&mut self, v: &Zval, args: &[Zval]) -> Result<(), PhpError> {
        if !Self::relative_callable(v) || !self.relative_msg(v).is_some_and(|(_, word)| word) {
            return Ok(());
        }
        let at = self.native_from_callable(args);
        let line = self.cur_line(self.frames.len() - 1);
        let r = match self.relative_note(v, line) {
            Err((e, _)) => Err(self.chained_type_error(e, "Failed to create closure from callable")),
            Ok(()) => Ok(()),
        };
        self.native_calls.truncate(at);
        r
    }

    /// Whether `v` satisfies the type `callable`, read in the running frame: the function whose parameter or return
    /// value it is. `false` with a handler's exception kept aside: see [`Self::thrown_for_arg`], [`Self::thrown_for_return`].
    #[inline]
    pub(in crate::vm) fn callable_hint(&mut self, v: &Zval) -> bool {
        if Self::relative_callable(v) { self.relative_hint(v) } else { self.is_value_callable(v) }
    }

    #[cold]
    #[inline(never)]
    fn relative_hint(&mut self, v: &Zval) -> bool {
        // (the prelude stands for internal functions, whose arguments are parsed elsewhere)
        let Some(top) = self.frames.len().checked_sub(1).filter(|&t| &self.frames[t].func.file[..] != b"prelude") else { return self.is_value_callable(v) };
        let (ip, f) = (self.frames[top].ip, self.frames[top].func);
        let mut line = self.cur_line(top);
        if ip == 0 {
            // A parameter: the callee has run nothing yet, and a trace taken now shows its declaration.
            let at = f.lines.iter().position(|l| *l == f.line).or_else(|| f.lines.iter().position(|l| *l != 0));
            self.frames[top].ip = at.map_or(0, |i| i + 1);
            line = f.line;
        }
        if ip > 0 && resumed_return(&f.ops[..ip]) {
            return self.is_value_callable(v);
        }
        let r = self.relative_note(v, line);
        self.frames[top].ip = ip;
        let ok = self.is_value_callable(v);
        let thrown = r.err().map(|(e, word)| (e, word || !ok));
        let quiet = thrown.is_none();
        THROWN.with(|t| *t.borrow_mut() = thrown);
        ok && quiet
    }

    /// The `callable` member of a union, for a relative callable no other member took: `Some(false)` when the handler threw.
    #[inline]
    pub(in crate::vm) fn union_callable(&mut self, members: &[HintKind], v: &Zval) -> Option<bool> {
        if !Self::relative_callable(v) || !members.iter().any(|k| matches!(k, HintKind::Callable)) {
            return None;
        }
        if self.relative_hint(v) { return Some(true); }
        THROWN.with(|t| t.borrow().is_some()).then_some(false)
    }

    /// A refused argument: the handler's exception comes out alone.
    pub(in crate::vm) fn thrown_for_arg() -> Option<PhpError> {
        THROWN.with(|t| t.borrow_mut().take()).map(|(e, _)| e)
    }

    /// A refused return value, `refused` its TypeError: the handler's exception is its `previous`.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn thrown_for_return(&mut self, refused: PhpError) -> PhpError {
        match THROWN.with(|t| t.borrow_mut().take()) {
            None => refused,
            Some((e, false)) => e,
            Some((e, true)) => self.chained_type_error(e, &refused.message().to_owned()),
        }
    }

    /// A TypeError made here, with the exception `prev` as its `previous`; anything else `prev` is goes on as it is.
    fn chained_type_error(&mut self, prev: PhpError, msg: &str) -> PhpError {
        let PhpError::Thrown(p) = prev else { return prev };
        let cid = self.class_index.get(&b"typeerror"[..]).copied().filter(|_| !self.is_fiber_exit(&p));
        let Some(Ok(made)) = cid.map(|c| self.synthesize_throwable(c, msg)) else { return PhpError::Thrown(p) };
        if let (Some(n), Some(o)) = (deref_object(&made), deref_object(&p)) { self.set_previous(&n, &o, p); }
        PhpError::Thrown(made)
    }
}

/// Whether the last of `ops` is the `Ret` at the tail of a `finally`, resuming a `return` parked for it: `__ret_typed`
/// judged that value before the `finally` ran. Only the freeing of loops (`ret_frees_loops`) stands between the two.
fn resumed_return(ops: &[Op]) -> bool {
    let Some((Op::Ret, before)) = ops.split_last() else { return false };
    let freeing = |o: &&Op| matches!(o, Op::IterPop | Op::Pop) || matches!(o, Op::CallHostBuiltin { name, .. } if &name[..] == b"__sweep_now");
    matches!(before.iter().rev().find(|o| !freeing(o)), Some(Op::EndFinally { .. }))
}
