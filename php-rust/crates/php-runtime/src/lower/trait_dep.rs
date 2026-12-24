//! S-195 lot 37 — `#[\Deprecated]` on a trait (PHP 8.5).
//!
//! Zend raises «Trait T used by C is deprecated[ since X][, message]» while it binds the traits of a class-like,
//! that is when its declaration is reached, at the line of its keyword. Traits are flattened into their users
//! here, so the lowering leaves a call of the hidden `__trait_dep` in front of the statement of the declaration
//! (`Vm::ho_trait_dep`). BUG(port): an anonymous class that uses a deprecated trait raises nothing.

use super::*;
use crate::hir::{Expr, ExprKind, Stmt, StmtKind};
use mago_syntax::ast::{ClassLikeMember, Statement};

impl Lowerer<'_> {
    /// The argument array of the `#[\Deprecated]` among `lists`, if there is one.
    pub(in crate::lower) fn trait_dep_args(
        &mut self,
        lists: &mago_syntax::ast::Sequence<mago_syntax::ast::AttributeList>,
        line: Line,
    ) -> Result<Option<Expr>, LowerError> {
        if lists.is_empty() {
            return Ok(None);
        }
        let attrs = self.lower_attributes(lists, line)?;
        Ok(attrs.into_iter().find(|a| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated")).map(|a| a.args_expr))
    }

    /// The class-like statement `s` is about to be lowered: one notice for each deprecated trait it uses.
    pub(in crate::lower) fn trait_dep_notes(&mut self, s: &Statement, out: &mut Vec<Stmt>) {
        let (name, members, kw) = match s {
            Statement::Class(c) => (c.name.value, &c.members, c.class.span),
            Statement::Enum(e) => (e.name.value, &e.members, e.r#enum.span),
            Statement::Trait(t) => (t.name.value, &t.members, t.r#trait.span),
            _ => return,
        };
        let line = self.line_of(kw);
        for m in members.iter() {
            let ClassLikeMember::TraitUse(u) = m else { continue };
            for tn in u.trait_names.iter() {
                let key = self.resolve_class(tn).to_ascii_lowercase();
                let Some((tname, args)) = self.traits.get(&key[..]).and_then(|t| t.dep.clone().map(|d| (t.name.clone(), d))) else { continue };
                let user = join_ns(&self.cur_namespace, name);
                let str_of = |b: &[u8]| Expr { line, kind: ExprKind::Str(b.into()) };
                let call = ExprKind::Call { name: b"__trait_dep"[..].into(), fallback: None, args: vec![str_of(&tname), str_of(&user), args, Expr { line, kind: ExprKind::Int(line as i64) }], named: Vec::new() };
                out.push(Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) });
            }
        }
    }
}
