//! `$$n` / `${expr}` as a call argument (S-195, cure 128): `sort($$n)`, `f($$n)` with `f(&$p)`, `$$n["k"]`, `$$n->p`.
//!
//! Zend sends such an argument as the variable it names, by reference when the parameter asks for it. Here the
//! argument becomes a hidden local, which every call path already treats as a plain variable: the hidden
//! `__var_bind` (`vm/var_dyn_place`) binds it to the variable of that name before the expression that holds the
//! call, and empties it after. The bind sits right before the arguments (after the receiver of a method call), so
//! an argument that follows one that runs code is left alone: its name must not be read that early.

use super::*;
use crate::hir::{ArrayElem, ClassRef, Expr, Slot};
use mago_syntax::ast::Expression;
use std::cell::RefCell;

thread_local! {
    /// The binds waiting for the expression that encloses their call: (name, hidden local).
    static BINDS: RefCell<Vec<(Expr, Slot)>> = const { RefCell::new(Vec::new()) };
    /// One flag for each expression being lowered: an argument of its call that runs code has been seen.
    static IMPURE: RefCell<Vec<bool>> = const { RefCell::new(Vec::new()) };
}

/// `__var_bind` modes (`compile/var_dyn_place`): the cell of the variable, created undefined when missing; empty.
const ARG: i64 = 6;
const CLEAR: i64 = 5;

/// Whether evaluating `e` runs no code that could tell an earlier bind from a later one.
fn pure(e: &Expr) -> bool {
    match &e.kind {
        ExprKind::Null | ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_) => true,
        ExprKind::Var(_) | ExprKind::GlobalVar(_) | ExprKind::Superglobal(_) | ExprKind::This => true,
        ExprKind::Index { base, index } => pure(base) && pure(index),
        ExprKind::PropGet { object, .. } => pure(object),
        ExprKind::Array(items) => items.iter().all(|i| !i.by_ref && i.key.as_ref().is_none_or(pure) && pure(&i.value)),
        ExprKind::Binary(_, l, r) => pure(l) && pure(r),
        _ => false,
    }
}

/// The last expression a call evaluates before its arguments that is not [`pure`]: the binds go right after it.
fn before_args(k: &mut ExprKind) -> Option<&mut Expr> {
    fn dynamic(c: &mut ClassRef) -> Option<&mut Expr> {
        match c {
            ClassRef::Dynamic(e) => Some(&mut **e),
            _ => None,
        }
    }
    let mut seen: Vec<&mut Expr> = Vec::new();
    match k {
        ExprKind::MethodCall { object, .. } => seen.push(&mut **object),
        ExprKind::MethodCallDyn { object, method, .. } => seen.extend([&mut **object, &mut **method]),
        ExprKind::CallDynamic { callee, .. } => seen.push(&mut **callee),
        ExprKind::StaticCall { class, .. } | ExprKind::New { class, .. } => seen.extend(dynamic(class)),
        ExprKind::StaticCallDyn { class, method, .. } => {
            seen.extend(dynamic(class));
            seen.push(&mut **method);
        }
        _ => {}
    }
    seen.into_iter().rev().find(|e| !pure(e))
}

impl<'f> Lowerer<'f> {
    /// An expression, wrapped in the binds its call arguments asked for: `bind ?? [expr, clear][0]`.
    pub(in crate::lower) fn lower_expr(&mut self, e: &Expression) -> Result<Expr, LowerError> {
        let mark = BINDS.with(|b| b.borrow().len());
        IMPURE.with(|s| s.borrow_mut().push(false));
        let lowered = self.lower_expr_core(e);
        IMPURE.with(|s| s.borrow_mut().pop());
        let mut inner = match lowered {
            Ok(x) => x,
            Err(err) => {
                BINDS.with(|b| b.borrow_mut().truncate(mark));
                return Err(err);
            }
        };
        let binds: Vec<(Expr, Slot)> = BINDS.with(|b| b.borrow_mut().split_off(mark));
        if binds.is_empty() {
            return Ok(inner);
        }
        let line = inner.line;
        let int = |v: i64| Expr { line, kind: ExprKind::Int(v) };
        let bind = |name: Expr, tmp: Slot, mode: i64| Expr {
            line,
            kind: ExprKind::Call { name: b"__var_bind"[..].into(), fallback: None, args: vec![name, int(tmp as i64), int(mode)], named: Vec::new() },
        };
        let elem = |value: Expr| ArrayElem { key: None, value, by_ref: false };
        let first = |items: Vec<ArrayElem>| ExprKind::Index { base: Box::new(Expr { line, kind: ExprKind::Array(items) }), index: Box::new(int(0)) };
        let clears: Vec<ArrayElem> = binds.iter().map(|(_, tmp)| elem(bind(Expr { line, kind: ExprKind::Null }, *tmp, CLEAR))).collect();
        if let Some(r) = before_args(&mut inner.kind) {
            // `mk()->m($$n)`: the name is read once the receiver is there.
            let mut items = vec![elem(std::mem::replace(r, Expr { line, kind: ExprKind::Null }))];
            items.extend(binds.into_iter().map(|(name, tmp)| elem(bind(name, tmp, ARG))));
            r.kind = first(items);
            let mut items = vec![elem(inner)];
            items.extend(clears);
            return Ok(Expr { line, kind: first(items) });
        }
        let mut items = vec![elem(inner)];
        items.extend(clears);
        let mut out = Expr { line, kind: first(items) };
        for (name, tmp) in binds.into_iter().rev() {
            out = Expr { line, kind: ExprKind::Coalesce(Box::new(bind(name, tmp, ARG)), Box::new(out)) };
        }
        Ok(out)
    }

    /// A call argument: one rooted at a variable variable is rooted at a hidden local instead, unless an argument
    /// before it runs code (the bind would read the name too early: that argument stays as it was).
    pub(in crate::lower) fn lower_arg(&mut self, e: &Expression) -> Result<Expr, LowerError> {
        let mut x = self.lower_expr(e)?;
        let dirty = IMPURE.with(|s| s.borrow().last().copied().unwrap_or(true));
        fn root(x: &mut Expr) -> &mut Expr {
            if !matches!(x.kind, ExprKind::Index { .. } | ExprKind::PropGet { nullsafe: false, .. } | ExprKind::PropGetDyn { nullsafe: false, .. }) {
                return x;
            }
            match &mut x.kind {
                ExprKind::Index { base, .. } => root(base),
                ExprKind::PropGet { object, .. } | ExprKind::PropGetDyn { object, .. } => root(object),
                _ => unreachable!("checked above"),
            }
        }
        let cur = root(&mut x);
        if !dirty && matches!(cur.kind, ExprKind::VarDyn(_)) {
            let tmp = self.fresh_list_temp();
            if let ExprKind::VarDyn(name) = std::mem::replace(&mut cur.kind, ExprKind::Var(tmp)) {
                BINDS.with(|b| b.borrow_mut().push((*name, tmp)));
            }
        }
        if !pure(&x) {
            IMPURE.with(|s| {
                if let Some(top) = s.borrow_mut().last_mut() {
                    *top = true;
                }
            });
        }
        Ok(x)
    }
}
