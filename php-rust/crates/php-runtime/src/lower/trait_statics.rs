//! A trait method flattened into a class gets its OWN `static $x` cells: Zend
//! copies the op_array per using class (language013), while a subclass shares
//! its parent's. The trait's lowered body carries the ids it was lowered with,
//! so each copy into a class is renumbered from the unit's static counter.

use crate::hir::{Stmt, StmtKind};

pub(super) fn renumber(body: &mut [Stmt], next: &mut usize) {
    for s in body {
        match &mut s.kind {
            StmtKind::StaticVar(bs) => {
                for b in bs {
                    b.id = *next;
                    *next += 1;
                }
            }
            StmtKind::Block(v) => renumber(v, next),
            StmtKind::If { then, elseifs, otherwise, .. } => {
                renumber(then, next);
                for (_, b) in elseifs {
                    renumber(b, next);
                }
                renumber(otherwise, next);
            }
            StmtKind::While { body, .. } | StmtKind::DoWhile { body, .. } | StmtKind::For { body, .. } | StmtKind::Foreach { body, .. } => renumber(body, next),
            StmtKind::Switch { cases, .. } => {
                for c in cases {
                    renumber(&mut c.body, next);
                }
            }
            StmtKind::Try { body, catches, finally } => {
                renumber(body, next);
                for c in catches {
                    renumber(&mut c.body, next);
                }
                renumber(finally, next);
            }
            _ => {}
        }
    }
}

/// Whether `body` declares any `static` variable (most methods don't: skip the copy work).
pub(super) fn has_statics(body: &[Stmt]) -> bool {
    body.iter().any(|s| match &s.kind {
        StmtKind::StaticVar(_) => true,
        StmtKind::Block(v) => has_statics(v),
        StmtKind::If { then, elseifs, otherwise, .. } => has_statics(then) || elseifs.iter().any(|(_, b)| has_statics(b)) || has_statics(otherwise),
        StmtKind::While { body, .. } | StmtKind::DoWhile { body, .. } | StmtKind::For { body, .. } | StmtKind::Foreach { body, .. } => has_statics(body),
        StmtKind::Switch { cases, .. } => cases.iter().any(|c| has_statics(&c.body)),
        StmtKind::Try { body, catches, finally } => has_statics(body) || catches.iter().any(|c| has_statics(&c.body)) || has_statics(finally),
        _ => false,
    })
}
