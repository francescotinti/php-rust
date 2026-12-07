//! `#[\Deprecated]` on a trait (PHP 8.5): each class using it *directly*
//! raises "Trait T used by C is deprecated[ since S][, M]" (E_USER_DEPRECATED)
//! when its declaration is reached — a hidden `__deprecated_trait(msg, args)`
//! call at the class statement (vm/deprecated_const.rs). Inheriting a class
//! that uses the trait raises nothing.

use mago_span::Span;
use mago_syntax::ast::ClassLikeMember;

use crate::hir::{Expr, ExprKind, Stmt, StmtKind};

use super::*;

impl Lowerer<'_> {
    pub(super) fn trait_deprecations<'a>(
        &mut self,
        span: Span,
        name: &[u8],
        members: impl Iterator<Item = &'a ClassLikeMember<'a>>,
    ) -> Option<Stmt> {
        let line = self.line_of(span);
        let cname = join_ns(&self.cur_namespace, name);
        let mut calls = Vec::new();
        for m in members {
            let ClassLikeMember::TraitUse(u) = m else { continue };
            for tn in u.trait_names.iter() {
                let key = self.resolve_class(tn).to_ascii_lowercase();
                let Some(t) = self.traits.get(&key) else { continue };
                let Some(args) = t.deprecated.clone() else { continue };
                let msg = format!(
                    "Trait {} used by {} is deprecated",
                    String::from_utf8_lossy(&t.name),
                    String::from_utf8_lossy(&cname)
                );
                let call = ExprKind::Call {
                    name: b"__deprecated_trait".to_vec().into(),
                    fallback: None,
                    args: vec![
                        Expr { line, kind: ExprKind::Str(msg.into_bytes().into()) },
                        args,
                        Expr { line, kind: ExprKind::Int(line as i64) },
                    ],
                    named: Vec::new(),
                };
                calls.push(Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) });
            }
        }
        match calls.len() {
            0 => None,
            1 => calls.pop(),
            _ => Some(Stmt { line, kind: StmtKind::Block(calls) }),
        }
    }

    /// The argument array of a `#[\Deprecated]` among `lists`, if any.
    pub(super) fn deprecated_attr_args(
        &mut self,
        lists: &mago_syntax::ast::Sequence<mago_syntax::ast::AttributeList>,
        line: crate::hir::Line,
    ) -> Result<Option<Expr>, LowerError> {
        Ok(self
            .lower_attributes(lists, line)?
            .into_iter()
            .find(|a| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated"))
            .map(|a| a.args_expr))
    }
}
