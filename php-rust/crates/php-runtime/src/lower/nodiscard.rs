//! `#[\NoDiscard]` (PHP 8.5) on a function or method: Zend's compile-time
//! checks, plus the hidden `__nodiscard(args)` call prepended to the body that
//! warns when the caller discards the result (vm/nodiscard.rs).

use mago_syntax::ast::{FunctionLikeReturnTypeHint, Hint};

use crate::hir::{Expr, ExprKind, HirAttribute, Line, Stmt, StmtKind};

use super::*;

impl<'f> Lowerer<'f> {
    pub(super) fn nodiscard_prologue(
        &self,
        attrs: &[HirAttribute],
        ret: Option<&FunctionLikeReturnTypeHint<'_>>,
        ctor: bool,
        body: &mut Vec<Stmt>,
        line: Line,
    ) -> Result<(), LowerError> {
        // `#[\Deprecated]` (PHP 8.4): a hidden `__deprecated_fn(args)` first in
        // the body raises Zend's "Function f() is deprecated…" (vm/deprecated_fn.rs).
        let named = |n: &'static [u8]| move |a: &&HirAttribute| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(n);
        let deprecated = attrs.iter().find(named(b"Deprecated")).map(|attr| {
            let call = ExprKind::Call { name: b"__deprecated_fn".to_vec().into(), fallback: None, args: vec![attr.args_expr.clone()], named: Vec::new() };
            Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) }
        });
        let res = self.nodiscard_only(attrs, ret, ctor, body, line);
        if let Some(st) = deprecated {
            body.insert(0, st);
        }
        res
    }

    fn nodiscard_only(
        &self,
        attrs: &[HirAttribute],
        ret: Option<&FunctionLikeReturnTypeHint<'_>>,
        ctor: bool,
        body: &mut Vec<Stmt>,
        line: Line,
    ) -> Result<(), LowerError> {
        let is_nd = |a: &&HirAttribute| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"NoDiscard");
        let Some(attr) = attrs.iter().find(is_nd) else { return Ok(()) };
        let fatal = |message: String| Err(LowerError::Fatal { message, line });
        if ctor {
            let cls = String::from_utf8_lossy(self.cur_class.as_deref().unwrap_or(b"")).into_owned();
            return fatal(format!("Method {cls}::__construct cannot be #[\\NoDiscard]"));
        }
        match ret.map(|r| &r.hint) {
            Some(Hint::Void(_)) => {
                return fatal("A void function does not return a value, but #[\\NoDiscard] requires a return value".into())
            }
            Some(Hint::Never(_)) => {
                return fatal("A never returning function does not return a value, but #[\\NoDiscard] requires a return value".into())
            }
            _ => {}
        }
        let call = ExprKind::Call {
            name: b"__nodiscard".to_vec().into(),
            fallback: None,
            args: vec![attr.args_expr.clone()],
            named: Vec::new(),
        };
        body.insert(0, Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) });
        Ok(())
    }
}
