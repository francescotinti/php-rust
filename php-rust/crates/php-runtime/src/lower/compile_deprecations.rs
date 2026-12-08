//! Deprecations Zend raises while COMPILING a unit (zend_compile.c), before
//! any of it runs: implicitly nullable parameters, optional-before-required
//! parameters, `${var}` interpolation. The lowerer collects them; the unit body
//! then starts with one `__deprecated_const(msg, null)` per diagnostic, at the
//! diagnostic's line — so they surface when the unit (main script, include,
//! eval) is loaded, ahead of its first statement, like Zend's compile step.

use mago_syntax::ast::{Expression, FunctionLikeParameterList, Hint, Literal};

use crate::hir::{Expr, ExprKind, Line, Stmt, StmtKind};

use super::*;

/// Whether a declared type already admits null (`?T`, `null`, `mixed`, `T|null`).
fn admits_null(h: &Hint) -> bool {
    match h {
        Hint::Nullable(_) | Hint::Null(_) | Hint::Mixed(_) => true,
        Hint::Union(u) => admits_null(u.left) || admits_null(u.right),
        Hint::Parenthesized(p) => admits_null(p.hint),
        _ => false,
    }
}

impl Lowerer<'_> {
    pub(super) fn compile_deprecated(&mut self, msg: String, line: Line) {
        self.compile_deprecations.push((msg, line));
    }

    /// zend_check_magic_method_public: a non-public magic method only warns
    /// ("must have public visibility") at compile time; it stays non-public.
    pub(super) fn magic_visibility_warning(&mut self, name: &[u8], public: bool, line: Line) {
        const MAGIC: &[&[u8]] = &[b"__get", b"__set", b"__isset", b"__unset", b"__call", b"__callstatic", b"__tostring", b"__debuginfo", b"__serialize", b"__unserialize", b"__set_state", b"__invoke", b"__sleep", b"__wakeup"];
        if public || !MAGIC.iter().any(|m| name.eq_ignore_ascii_case(m)) {
            return;
        }
        let c = self.cur_class.as_ref().or(self.cur_trait.as_ref()).map(|c| String::from_utf8_lossy(c).into_owned()).unwrap_or_default();
        let msg = format!("{WARN}The magic method {c}::{}() must have public visibility", String::from_utf8_lossy(name));
        self.compile_deprecations.push((msg, line));
    }

    /// The function name Zend prefixes (`f()`, `C::m()`, `{closure:file:line}()`).
    fn deprecation_fn_name(&self) -> String {
        let f = self.cur_function.as_deref().unwrap_or(b"");
        let mut v = Vec::new();
        if !f.starts_with(b"{") {
            if let Some(c) = self.cur_class.as_ref().or(self.cur_trait.as_ref()).or(self.dep_scope.as_ref()) {
                v.extend_from_slice(c);
                v.extend_from_slice(b"::");
            }
        }
        v.extend_from_slice(f);
        String::from_utf8_lossy(&v).into_owned()
    }

    /// zend_compile_params' two parameter deprecations, in parameter order.
    pub(super) fn param_deprecations(&mut self, plist: &FunctionLikeParameterList) {
        // Both rules need a default value somewhere (the common list has none).
        if !plist.parameters.iter().any(|p| p.default_value.is_some()) {
            return;
        }
        let params: Vec<_> = plist.parameters.iter().collect();
        let null_default = |p: &&mago_syntax::ast::FunctionLikeParameter| {
            p.default_value.as_ref().is_some_and(|d| matches!(d.value, Expression::Literal(Literal::Null(_))))
        };
        // The last required parameter: every optional one before it is required in effect.
        let last_required = params.iter().rposition(|p| p.default_value.is_none() && p.ellipsis.is_none());
        let fname = self.deprecation_fn_name();
        for (i, p) in params.iter().enumerate() {
            let line = self.line_of(mago_span::HasSpan::span(*p));
            let pname = String::from_utf8_lossy(strip_dollar(p.variable.name)).into_owned();
            // `T $x = null` (T not admitting null) is the legacy implicit-nullable idiom.
            let implicit_nullable = null_default(p) && p.hint.as_ref().is_some_and(|h| !admits_null(h));
            if implicit_nullable && !p.is_promoted_property() {
                self.compile_deprecated(format!("{fname}(): Implicitly marking parameter ${pname} as nullable is deprecated, the explicit nullable type must be used instead"), line);
            }
            if let Some(r) = last_required {
                if i < r && p.default_value.is_some() && !implicit_nullable {
                    let rname = String::from_utf8_lossy(strip_dollar(params[r].variable.name)).into_owned();
                    self.compile_deprecated(format!("{fname}(): Optional parameter ${pname} declared before required parameter ${rname} is implicitly treated as a required parameter"), line);
                }
            }
        }
    }
}

/// Prepend the collected deprecations to the unit body (never for the prelude).
/// Marks a collected message as a compile warning, not a deprecation.
const WARN: &str = "\u{1}W";

pub(super) fn prologue(name: &[u8], mut deps: Vec<(String, Line)>, body: Vec<Stmt>) -> Vec<Stmt> {
    if deps.is_empty() || name == b"prelude" {
        return body;
    }
    // Classes are hoisted (lowered first); Zend compiles in source order.
    deps.sort_by_key(|d| d.1);
    let mut out: Vec<Stmt> = deps
        .into_iter()
        .map(|(msg, line)| {
            Stmt { line, kind: StmtKind::Expr(Expr {
                line,
                kind: ExprKind::Call {
                    name: b"__deprecated_const".to_vec().into(),
                    fallback: None,
                    args: match msg.strip_prefix(WARN) {
                        // A compile WARNING rides the same channel, flagged by a third argument.
                        Some(w) => vec![Expr { line, kind: ExprKind::Str(w.as_bytes().into()) }, Expr { line, kind: ExprKind::Null }, Expr { line, kind: ExprKind::Bool(true) }],
                        None => vec![Expr { line, kind: ExprKind::Str(msg.into_bytes().into()) }, Expr { line, kind: ExprKind::Null }],
                    },
                    named: Vec::new(),
                },
            }) }
        })
        .collect();
    out.extend(body);
    out
}
