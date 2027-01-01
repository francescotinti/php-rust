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
    static NOTES: RefCell<Vec<(Line, Line, bool, std::borrow::Cow<'static, str>)>> = const { RefCell::new(Vec::new()) };
    /// A Fatal raised when a class is LINKED comes after everything its body compiled: notes up to here precede it.
    static HORIZON: std::cell::Cell<Line> = const { std::cell::Cell::new(0) };
}

pub(super) fn fatal_horizon(line: Line) {
    HORIZON.with(|h| h.set(line));
}

const VAR: &str = "Using ${var} in strings is deprecated, use {$var} instead";
const EXPR: &str = "Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead";

fn note(line: Line, msg: &'static str) {
    NOTES.with(|n| n.borrow_mut().push((line, line, false, msg.into())));
}

/// A note of compile_warns: raised at `line`, in the order of `sort` (the line where Zend compiles it); `warn`: a Warning.
pub(super) fn note_compile(sort: Line, line: Line, warn: bool, msg: String) {
    NOTES.with(|n| n.borrow_mut().push((sort, line, warn, msg.into())));
}

/// Zend raises nothing for the arguments of `assert()`: the notes taken since `mark` are dropped.
pub(super) fn mark() -> usize {
    NOTES.with(|n| n.borrow().len())
}

pub(super) fn back_to(mark: usize) {
    NOTES.with(|n| n.borrow_mut().truncate(mark));
}

/// The unit died of a compile Fatal at `line`: what Zend had raised before reaching it (line, is a Warning, text).
pub(crate) fn take_before(line: Line) -> Vec<(Line, bool, String)> {
    let mut notes = NOTES.with(|n| std::mem::take(&mut *n.borrow_mut()));
    notes.sort_by_key(|n| n.0);
    let line = line.max(HORIZON.with(|h| h.take()));
    notes.into_iter().filter(|n| n.0 < line).map(|(_, l, w, m)| (l, w, m.into_owned())).collect()
}

/// A lowering starts: nothing of a pass that failed is carried over.
pub(super) fn reset() {
    HORIZON.with(|h| h.set(0));
    NOTES.with(|n| n.borrow_mut().clear());
    php85::sig_compat::tentative_reset();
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
        .map(|(_, line, warn, msg)| {
            let mut args = vec![Expr { line, kind: ExprKind::Str(msg.as_bytes().into()) }];
            if warn { args.push(Expr { line, kind: ExprKind::Bool(true) }); }
            let call = ExprKind::Call { name: b"__compile_deprecated"[..].into(), fallback: None, args, named: Vec::new() };
            Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) }
        })
        .collect();
    out.append(&mut body);
    out
}

/// The key a bare number is in `"$a[N]"` (lot 95): the scanner takes it as text, and only the canonical decimal form
/// of an int is one — `-0`, `00`, `0x1F`, `07` and what overflows are string keys.
fn num_string(raw: &[u8]) -> Option<ExprKind> {
    let digits = raw.strip_prefix(b"-").unwrap_or(raw);
    if !digits.first().is_some_and(u8::is_ascii_digit) {
        return None;
    }
    let text = std::str::from_utf8(raw).ok()?;
    Some(match text.parse::<i64>() {
        Ok(n) if n.to_string() == text => ExprKind::Int(n),
        _ => ExprKind::Str(raw.into()),
    })
}

impl<'f> Lowerer<'f> {
    /// `prev`: the part before this one. Zend dates the deprecation of a `${…}` that follows literal text at the
    /// line where that text STARTS (the scanner counts the text's newlines late).
    pub(super) fn lower_part(&mut self, part: &StringPart, prev: Option<&StringPart>) -> Result<Expr, LowerError> {
        let text = match prev { Some(StringPart::Literal(l)) => Some(self.line_of(l.span)), _ => None };
        match part {
            // (the parser hands `${…}` over as an indirect variable)
            StringPart::Expression(Expression::Variable(Variable::Indirect(v))) => {
                let line = self.line_of(v.span());
                // `${name}` / `${name[` exactly: anything else (a space, a newline) is an expression, where a
                // bare name is a CONSTANT naming the variable.
                let src = &self.file.contents[v.span().start.offset as usize..];
                let label = src.get(2..).map_or(0, |s| s.iter().take_while(|b| b.is_ascii_alphanumeric() || **b == b'_' || **b >= 0x80).count());
                if label > 0 && matches!(src.get(2 + label), Some(b'}' | b'[')) {
                    if let Some(x) = self.dollar_var(v.expression, line, text.unwrap_or(line))? {
                        return Ok(x);
                    }
                }
                note(text.unwrap_or_else(|| self.line_of(v.expression.span())), EXPR);
                let name = match v.expression {
                    Expression::Identifier(id) => Expr { line, kind: ExprKind::Const { name: id.value().into(), fallback: None } },
                    e => self.lower_expr(e)?,
                };
                Ok(Expr { line, kind: ExprKind::VarDyn(Box::new(name)) })
            }
            StringPart::Expression(e) => {
                let mut x = self.lower_expr(e)?;
                if let Expression::ArrayAccess(aa) = e {
                    let sp = aa.index.span();
                    if let (ExprKind::Index { index, .. }, Some(k)) = (&mut x.kind, num_string(&self.file.contents[sp.start.offset as usize..sp.end.offset as usize])) {
                        index.kind = k;
                    }
                }
                Ok(x)
            }
            StringPart::BracedExpression(b) => self.lower_braced(b),
            StringPart::Literal(l) => Ok(Expr { line: self.line_of(l.span), kind: ExprKind::Str(l.value.into()) }),
        }
    }

    /// `{$expr}` — or, when the part opens with `${`, one of the three deprecated forms.
    pub(super) fn lower_braced(&mut self, b: &BracedExpressionStringPart) -> Result<Expr, LowerError> {
        let line = self.line_of(b.left_brace);
        if let Some(x) = self.dollar_var(b.expression, line, line)? {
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
    fn dollar_var(&mut self, e: &Expression, line: Line, at: Line) -> Result<Option<Expr>, LowerError> {
        let kind = match e {
            Expression::Identifier(id) => ExprKind::Var(self.slot_for(id.value())),
            Expression::ArrayAccess(aa) if matches!(aa.array, Expression::Identifier(_)) => {
                let Expression::Identifier(id) = aa.array else { unreachable!() };
                let base = Expr { line, kind: ExprKind::Var(self.slot_for(id.value())) };
                ExprKind::Index { base: Box::new(base), index: Box::new(self.lower_expr(aa.index)?) }
            }
            _ => return Ok(None),
        };
        note(at, VAR);
        Ok(Some(Expr { line, kind }))
    }
}
