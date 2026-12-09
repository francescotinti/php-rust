//! S-195 p.70 — `"${var}"`, `"${var[k]}"` and `"${expr}"` in a string (deprecated since PHP 8.2, still valid).
//!
//! The first two read the variable NAMED by the identifier; the third is a variable variable. Each raises its
//! deprecation when the file is COMPILED: the notes are collected while lowering and become the first statements
//! of the unit (a call to the hidden builtin `__compile_deprecated`, at the line of the string part).

use super::*;
use crate::hir::{Expr, ExprKind, Line, Stmt, StmtKind};
use mago_span::HasSpan;
use mago_syntax::ast::{BracedExpressionStringPart, Expression, StringPart, Variable};
use std::cell::RefCell;

thread_local! {
    static NOTES: RefCell<Vec<(Line, &'static str)>> = const { RefCell::new(Vec::new()) };
}

const VAR: &str = "Using ${var} in strings is deprecated, use {$var} instead";
const EXPR: &str = "Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead";

fn note(line: Line, msg: &'static str) {
    NOTES.with(|n| n.borrow_mut().push((line, msg)));
}

/// A lowering starts: nothing of a pass that failed is carried over.
pub(super) fn reset() {
    NOTES.with(|n| n.borrow_mut().clear());
}

/// The unit's top-level statements, preceded by what compiling it deprecated (in source order).
pub(super) fn with_deprecations(mut body: Vec<Stmt>) -> Vec<Stmt> {
    let mut notes = NOTES.with(|n| std::mem::take(&mut *n.borrow_mut()));
    if notes.is_empty() {
        return body;
    }
    notes.sort_by_key(|n| n.0);
    let mut out: Vec<Stmt> = notes
        .into_iter()
        .map(|(line, msg)| {
            let arg = Expr { line, kind: ExprKind::Str(msg.as_bytes().into()) };
            let call = ExprKind::Call { name: b"__compile_deprecated"[..].into(), fallback: None, args: vec![arg], named: Vec::new() };
            Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) }
        })
        .collect();
    out.append(&mut body);
    out
}

impl<'f> Lowerer<'f> {
    pub(super) fn lower_part(&mut self, part: &StringPart) -> Result<Expr, LowerError> {
        match part {
            // (the parser hands `${…}` over as an indirect variable)
            StringPart::Expression(Expression::Variable(Variable::Indirect(v))) => {
                let line = self.line_of(v.span());
                if let Some(x) = self.dollar_var(v.expression, line)? {
                    return Ok(x);
                }
                note(line, EXPR);
                Ok(Expr { line, kind: ExprKind::VarDyn(Box::new(self.lower_expr(v.expression)?)) })
            }
            StringPart::Expression(e) => self.lower_expr(e),
            StringPart::BracedExpression(b) => self.lower_braced(b),
            StringPart::Literal(l) => Ok(Expr { line: self.line_of(l.span), kind: ExprKind::Str(l.value.into()) }),
        }
    }

    /// `{$expr}` — or, when the part opens with `${`, one of the three deprecated forms.
    pub(super) fn lower_braced(&mut self, b: &BracedExpressionStringPart) -> Result<Expr, LowerError> {
        let line = self.line_of(b.left_brace);
        if let Some(x) = self.dollar_var(b.expression, line)? {
            return Ok(x);
        }
        let (src, at) = (&self.file.contents[..], b.left_brace.start.offset as usize);
        if src.get(at) != Some(&b'$') && !(at > 0 && src.get(at - 1) == Some(&b'$')) {
            return self.lower_expr(b.expression);
        }
        note(line, EXPR);
        Ok(Expr { line, kind: ExprKind::VarDyn(Box::new(self.lower_expr(b.expression)?)) })
    }

    /// `${name}` / `${name[k]}`: only there is a bare identifier an interpolated expression.
    fn dollar_var(&mut self, e: &Expression, line: Line) -> Result<Option<Expr>, LowerError> {
        let kind = match e {
            Expression::Identifier(id) => ExprKind::Var(self.slot_for(id.value())),
            Expression::ArrayAccess(aa) if matches!(aa.array, Expression::Identifier(_)) => {
                let Expression::Identifier(id) = aa.array else { unreachable!() };
                let base = Expr { line, kind: ExprKind::Var(self.slot_for(id.value())) };
                ExprKind::Index { base: Box::new(base), index: Box::new(self.lower_expr(aa.index)?) }
            }
            _ => return Ok(None),
        };
        note(line, VAR);
        Ok(Some(Expr { line, kind }))
    }
}
