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

impl Lowerer<'_> {
    /// `__toString()` without a declared return type is implicitly `: string`
    /// (PHP 8, zend_add_magic_method's Stringable rule): enforced on return,
    /// "none returned" at the closing brace, and reflected.
    pub(super) fn implicit_tostring_ret(&self, name: &[u8], is_generator: bool, ret_hint: &mut Option<TypeHint>, body: &mut Vec<Stmt>, end_line: Line) {
        if ret_hint.is_some() || is_generator || !name.eq_ignore_ascii_case(b"__tostring") {
            return;
        }
        *ret_hint = Some(TypeHint { kind: HintKind::Scalar(ScalarType::String), nullable: false });
        if matches!(body.last().map(|s| &s.kind), Some(StmtKind::Return(_) | StmtKind::ReturnRef(_))) {
            return;
        }
        let line = end_line;
        let call = ExprKind::Call { name: b"__none_returned".to_vec().into(), fallback: None, args: vec![Expr { line, kind: ExprKind::Str(b"".as_slice().into()) }], named: Vec::new() };
        body.push(Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) });
    }
}

/// Whether a declared return type admits null (`?T`, `null`, `mixed`, `T|null`).
fn ret_admits_null(h: &Hint) -> bool {
    match h {
        Hint::Nullable(_) | Hint::Null(_) | Hint::Mixed(_) => true,
        Hint::Union(u) => ret_admits_null(u.left) || ret_admits_null(u.right),
        Hint::Parenthesized(p) => ret_admits_null(p.hint),
        _ => false,
    }
}

/// The line of the first bare `return;` in `body` (nested closures are
/// separate functions in HIR, so they are not visited).
fn first_bare_return(body: &[Stmt]) -> Option<Line> {
    body.iter().find_map(|s| match &s.kind {
        StmtKind::Return(None) => Some(s.line),
        StmtKind::Block(b) | StmtKind::While { body: b, .. } | StmtKind::DoWhile { body: b, .. } | StmtKind::For { body: b, .. } | StmtKind::Foreach { body: b, .. } => first_bare_return(b),
        StmtKind::If { then, elseifs, otherwise, .. } => first_bare_return(then).or_else(|| elseifs.iter().find_map(|(_, b)| first_bare_return(b))).or_else(|| first_bare_return(otherwise)),
        StmtKind::Switch { cases, .. } => cases.iter().find_map(|c| first_bare_return(&c.body)),
        StmtKind::Try { body, catches, finally } => first_bare_return(body).or_else(|| catches.iter().find_map(|c| first_bare_return(&c.body))).or_else(|| first_bare_return(finally)),
        _ => None,
    })
}

impl Lowerer<'_> {
    /// zend_compile_return: `return;` in a function declaring a (non-void,
    /// non-never) return type is a compile error; generators are exempt.
    pub(super) fn bare_return_check(&self, ret: Option<&FunctionLikeReturnTypeHint<'_>>, is_generator: bool, body: &[Stmt]) -> Result<(), LowerError> {
        let Some(r) = ret else { return Ok(()) };
        if is_generator || matches!(r.hint, Hint::Void(_) | Hint::Never(_)) {
            return Ok(());
        }
        let Some(line) = first_bare_return(body) else { return Ok(()) };
        let hint = if ret_admits_null(&r.hint) { " (did you mean \"return null;\" instead of \"return;\"?)" } else { "" };
        Err(LowerError::Fatal { message: format!("A function with return type must return a value{hint}"), line })
    }
}
