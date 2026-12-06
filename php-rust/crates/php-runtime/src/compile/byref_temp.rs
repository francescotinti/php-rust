//! A by-reference builtin argument that is not a place (Zend `zend_compile_args`):
//! a call result is sent with `Notice: Only variables should be passed by
//! reference` and the builtin works on the temporary; any other expression is
//! evaluated, then raises the catchable `Error` "f(): Argument #1 ($p) could not
//! be passed by reference" (when the parameter name is known here).

use super::*;

/// `zend_is_call`: the argument kinds PHP sends with the notice instead of the Error.
pub(super) fn is_call(e: &Expr) -> bool {
    matches!(
        e.kind,
        ExprKind::Call { .. }
            | ExprKind::CallDynamic { .. }
            | ExprKind::MethodCall { .. }
            | ExprKind::MethodCallDyn { .. }
            | ExprKind::StaticCall { .. }
            | ExprKind::StaticCallDyn { .. }
    )
}

/// The by-reference first parameter's name for the Error message (php.net
/// signatures of the array-mutating builtins).
fn first_param(name: &[u8]) -> Option<&'static str> {
    let n = name.to_ascii_lowercase();
    let arrayish = n.starts_with(b"array_")
        || matches!(
            n.as_slice(),
            b"sort" | b"rsort" | b"usort" | b"uasort" | b"uksort" | b"asort" | b"arsort" | b"ksort"
                | b"krsort" | b"natsort" | b"natcasesort" | b"shuffle" | b"reset" | b"end" | b"next"
                | b"prev"
        );
    arrayish.then_some("array")
}

impl FnCompiler<'_> {
    /// `Notice: Only variables should be passed by reference` (value already sent).
    pub(super) fn emit_byref_notice(&mut self) {
        let k = self.konst(Const::Str(php_types::PhpStr::new(
            b"Only variables should be passed by reference".to_vec(),
        )));
        self.emit(Op::EmitNotice(k));
    }

    /// Whether [`Self::byref_temp`] handles `first` for builtin `name`.
    pub(super) fn byref_temp_applies(name: &[u8], first: &Expr) -> bool {
        is_call(first) || first_param(name).is_some()
    }

    /// Evaluate `first` into a fresh temp slot bound by `BindRefTo` (replacing
    /// any stale binding) and emit the notice (call result, unless `quiet`) or
    /// the Error. The caller runs the builtin on the returned slot, then frees it.
    pub(super) fn byref_temp(&mut self, name: &[u8], first: &Expr, quiet: bool) -> R<crate::hir::Slot> {
        let tmp = self.alloc_temp();
        self.expr(first)?;
        self.emit(Op::BindRefTo { base: FieldBase::Local(tmp), steps: [].into() });
        self.emit(Op::Pop);
        if !quiet {
            if is_call(first) {
                self.emit_byref_notice();
            } else if let Some(p) = first_param(name) {
                let msg = format!(
                    "{}(): Argument #1 (${p}) could not be passed by reference",
                    String::from_utf8_lossy(name)
                );
                let k = self.konst(Const::Str(php_types::PhpStr::new(msg.into_bytes())));
                self.emit(Op::Fatal(k));
            }
        }
        Ok(tmp)
    }
}
