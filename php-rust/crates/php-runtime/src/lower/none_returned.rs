//! A function with a return type (not `void`/`never`, not a generator) that
//! runs off the end of its body: Zend's VERIFY_RETURN_TYPE without a value,
//! "f(): Return value must be of type T, none returned". The lowerer appends a
//! hidden `__none_returned(type)` call at the closing brace (vm/static_types.rs);
//! `type` is only needed for `mixed`, which is otherwise unenforced.

use mago_syntax::ast::{FunctionLikeReturnTypeHint, Hint};

use crate::hir::{Expr, ExprKind, Line, Stmt, StmtKind};

use super::*;

impl Lowerer<'_> {
    pub(super) fn none_returned_epilogue(
        &self,
        ret: Option<&FunctionLikeReturnTypeHint<'_>>,
        is_generator: bool,
        body: &mut Vec<Stmt>,
        end_line: Line,
    ) {
        let Some(r) = ret else { return };
        if is_generator || matches!(r.hint, Hint::Void(_) | Hint::Never(_)) {
            return;
        }
        let shown: &[u8] = match (&r.hint, lower_hint(self, &r.hint)) {
            (_, Some(_)) => b"",
            (Hint::Mixed(_), None) => b"mixed",
            _ => return,
        };
        if matches!(body.last().map(|s| &s.kind), Some(StmtKind::Return(_) | StmtKind::ReturnRef(_))) {
            return;
        }
        let line = end_line;
        let call = ExprKind::Call {
            name: b"__none_returned".to_vec().into(),
            fallback: None,
            args: vec![Expr { line, kind: ExprKind::Str(shown.into()) }],
            named: Vec::new(),
        };
        body.push(Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) });
    }
}
