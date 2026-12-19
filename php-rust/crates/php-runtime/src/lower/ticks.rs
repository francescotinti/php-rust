//! S-195 lot 18 — `declare(ticks=N)`: Zend emits a ZEND_TICKS after every statement compiled while the
//! directive is on (zend_compile_stmt), two in a row collapsing into one (zend_emit_tick). Here the tick is
//! a call of the prelude's `__tick(N)`, which runs the functions of `register_tick_function()`.

use crate::hir::{Expr, ExprKind, Line, Stmt, StmtKind};
use std::cell::Cell;

thread_local! {
    /// The `ticks` directive of the unit being lowered (0 = off). Reset when a unit starts.
    static TICKS: Cell<u32> = const { Cell::new(0) };
}

pub(in crate::lower) fn get() -> u32 {
    TICKS.with(|t| t.get())
}

pub(in crate::lower) fn set(n: u32) {
    TICKS.with(|t| t.set(n))
}

pub(in crate::lower) fn stmt(line: Line) -> Stmt {
    let arg = Expr { line, kind: ExprKind::Int(get() as i64) };
    let call = ExprKind::Call { name: b"__tick"[..].into(), fallback: None, args: vec![arg], named: Vec::new() };
    Stmt { line, kind: StmtKind::Expr(Expr { line, kind: call }) }
}

fn is_tick(s: &Stmt) -> bool {
    matches!(&s.kind, StmtKind::Expr(Expr { kind: ExprKind::Call { name, .. }, .. }) if name.as_ref() == b"__tick")
}

/// Whether the code of `s` ends with a tick (zend_emit_tick drops a tick that follows another).
pub(in crate::lower) fn ends_in_tick(s: &Stmt) -> bool {
    let tail = |v: &Vec<Stmt>| v.last().is_some_and(ends_in_tick);
    match &s.kind {
        StmtKind::Expr(_) => is_tick(s),
        StmtKind::Block(v) => tail(v),
        StmtKind::If { then, elseifs, otherwise, .. } => {
            if !otherwise.is_empty() {
                tail(otherwise)
            } else if let Some((_, body)) = elseifs.last() {
                tail(body)
            } else {
                tail(then)
            }
        }
        StmtKind::Switch { cases, .. } => cases.iter().rev().find(|c| !c.body.is_empty()).is_some_and(|c| tail(&c.body)),
        StmtKind::Try { catches, finally, .. } if finally.is_empty() => catches.last().is_some_and(|c| tail(&c.body)),
        _ => false,
    }
}

/// `echo a, b;` is one statement per operand for Zend: each gets its own tick.
pub(in crate::lower) fn split_echo(st: Stmt, out: &mut Vec<Stmt>) {
    match st.kind {
        StmtKind::Echo(v) if v.len() > 1 => {
            let n = v.len();
            for (i, e) in v.into_iter().enumerate() {
                out.push(Stmt { line: st.line, kind: StmtKind::Echo(vec![e]) });
                if i + 1 < n {
                    out.push(stmt(st.line));
                }
            }
        }
        kind => out.push(Stmt { line: st.line, kind }),
    }
}
