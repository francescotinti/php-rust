//! S-195 lot 60 — `function &f(): T`: the declared type judges what a by-reference function returns
//! (ZEND_VERIFY_RETURN_TYPE runs before RETURN_BY_REF, so a refused value is never noticed as a non-variable).

use super::*;

impl super::FnCompiler<'_> {
    /// The hidden `__ret_typed` over the returned value, a reference or not: converted in place or refused.
    pub(in crate::compile) fn ret_ref_typed(&mut self) {
        if self.ref_typed {
            self.emit(Op::CallHostBuiltin { name: b"__ret_typed"[..].into(), argc: 1 });
        }
    }

    /// (lot 67) `return $v` inside a `try` with a `finally`: the declared type judges and converts the value BEFORE
    /// the finally runs (ZEND_VERIFY_RETURN_TYPE precedes the jump to it); the `Ret` after it then finds it converted.
    pub(in crate::compile) fn ret_val_typed(&mut self, has_value: bool) {
        if self.val_typed && has_value && !self.finally_scopes.is_empty() {
            self.emit(Op::CallHostBuiltin { name: b"__ret_typed"[..].into(), argc: 1 });
        }
    }

    /// `$f([0, 1][0])`: an offset or a property of a temporary sent where the callee, known when the call runs, takes a
    /// reference — Zend refuses the fetch. The hidden `__tmp_args` looks at the callee under the positions given.
    pub(in crate::compile) fn tmp_args(&mut self, args: &[Expr]) {
        let mask = args.iter().take(62).enumerate().filter(|(_, a)| super::temp_root(a)).fold(0i64, |m, (i, _)| m | 1 << i);
        // (lot 67) the positions that send a plain value (a literal, a constant, an operation): SEND_VAL_EX refuses
        // them when the callee takes that position by reference ("could not be passed by reference").
        let vals = args.iter().take(62).enumerate().filter(|(_, a)| matches!(a.kind, ExprKind::Null | ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_) | ExprKind::Const { .. } | ExprKind::ClassConst { .. } | ExprKind::Array(_) | ExprKind::Binary(..))).fold(0i64, |m, (i, _)| m | 1 << i);
        if mask != 0 || vals != 0 {
            for m in [mask, vals] { let k = self.konst(Const::Int(m)); self.emit(Op::PushConst(k)); }
            self.emit(Op::CallHostBuiltin { name: b"__tmp_args"[..].into(), argc: 2 });
            self.emit(Op::Pop);
        }
    }

    /// (lot 64) Marks the dynamic call that follows as the literal `'C::m'()`: it keeps the caller's `$this`.
    pub(in crate::compile) fn lit_static(&mut self) {
        self.emit(Op::CallHostBuiltin { name: b"__lit_static"[..].into(), argc: 0 });
        self.emit(Op::Pop);
    }

    /// After the check, the notice of a non-variable operand that the untyped function raises before it.
    pub(in crate::compile) fn ret_ref_notice(&mut self, is_call: bool) {
        if self.ref_typed && !is_call {
            let k = self.konst(Const::Str(php_types::PhpStr::new(&b"Only variable references should be returned by reference"[..])));
            self.emit(Op::EmitNotice(k));
        }
    }
}
