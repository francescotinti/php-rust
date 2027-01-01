//! S-195 p.75 — PHP 8.5 forms: `clone($o, [...])` (clone with), `(void) expr;`, and the arrow function that must be
//! parenthesized on the right of `|>`.

use super::*;
use crate::hir::Expr;
use mago_syntax::ast::{Argument, Expression, FunctionCall, Identifier, UnaryPrefixOperator};

#[path = "float_default.rs"]
mod float_default;
#[path = "trait_dep.rs"]
mod trait_dep;
#[path = "ticks.rs"]
pub(in crate::lower) mod ticks;
#[path = "arg_var_dyn.rs"]
mod arg_var_dyn;
#[path = "sig_compat.rs"]
pub(super) mod sig_compat;
#[path = "zend_test.rs"]
pub(in crate::lower) mod zend_test;
#[path = "trait_checks.rs"]
pub(super) mod trait_checks;
#[path = "parse_msg.rs"]
pub(in crate::lower) mod parse_msg;
#[path = "halt.rs"]
pub(in crate::lower) mod halt;
#[path = "const_ty.rs"]
mod const_ty;
#[path = "ce_prop.rs"]
pub(in crate::lower) mod ce_prop;
#[path = "ref_read.rs"]
mod ref_read;
#[path = "const_text.rs"]
mod const_text;
#[path = "trait_order.rs"]
pub(in crate::lower) mod trait_order;

/// (S-195 lot 51) `opcache.enable` and `opcache.enable_cli` both on (set by the VM when the INI is applied).
pub(crate) fn opcache_cli(set: Option<bool>) -> bool {
    thread_local! { static ON: std::cell::Cell<bool> = const { std::cell::Cell::new(false) }; }
    if let Some(v) = set { ON.with(|c| c.set(v)); }
    ON.with(|c| c.get())
}

impl<'f> Lowerer<'f> {
    /// (S-195 lot 51) Zend binds a top-level class when it is compiled only if it has no interface (`Stringable` by
    /// contract and the enum interfaces included), uses no trait, and its parent — when it has one — is already bound.
    /// Any other class exists from the point its declaration executes. The classes the engine declares are exempt.
    pub(super) fn late_bound(&self, d: &ClassDecl) -> bool {
        &*self.unit_file() != b"prelude"
            && matches!(self.defer, DeferConf::All)
            && (d.is_enum
                || !d.interfaces.is_empty()
                || !d.uses_traits.is_empty()
                || d.methods.iter().chain(&d.abstract_sigs).any(|m| m.decl.name.eq_ignore_ascii_case(b"__tostring"))
                // (with OPcache on, a parent declared further down still binds the class when the file is loaded)
                || d.parent.is_some_and(|p| self.conditional_classes.contains(&p) || (p >= self.classes.len() && !opcache_cli(None))))
    }

    /// (S-195 lot 50) A trait method copied into a class-like (or aliased): the copy takes `static` variables of its
    /// own — fresh ids for the range its body was lowered with, applied when the body is compiled.
    pub(super) fn own_statics(&mut self, d: &mut crate::hir::FnDecl) {
        let (a, b, _) = d.statics;
        if b > a {
            d.statics.2 = self.static_count as i32 - a as i32;
            self.static_count += (b - a) as usize;
        }
    }

    /// (S-195 lot 35) The line Zend reports a call at: the method name of `->m()` / `::m()`, the class of `new C`, the
    /// opening parenthesis of a dynamic callee; a named function call starts at its name already (compile/call_line).
    pub(super) fn call_line(&self, e: &Expression, line: Line) -> Line {
        use mago_syntax::ast::Call;
        match e {
            Expression::Call(Call::Method(c)) => self.line_of(c.method.span()),
            Expression::Call(Call::NullSafeMethod(c)) => self.line_of(c.method.span()),
            Expression::Call(Call::StaticMethod(c)) => self.line_of(c.method.span()),
            Expression::Call(Call::Function(f)) if !matches!(f.function, Expression::Identifier(_)) => self.line_of(f.argument_list.span()),
            Expression::Instantiation(i) => self.line_of(i.class.span()),
            _ => line,
        }
    }

    /// zend_do_traits_constant_binding: a constant a used trait brings must agree with the one the class (or an
    /// earlier trait) already has — same visibility, same finality, same value. Values are compared only when both
    /// are literals: what Zend evaluates first is taken as agreeing.
    pub(super) fn trait_const_clash(&self, uses: &[&mago_syntax::ast::TraitUse], class: &[u8], own: &[crate::hir::ClassConstDecl], line: Line) -> Result<(), LowerError> {
        let lit = |e: &Expr| matches!(e.kind, ExprKind::Null | ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_));
        let mut seen: Vec<(Vec<u8>, &crate::hir::ClassConstDecl)> = own.iter().map(|c| (class.to_vec(), c)).collect();
        for u in uses {
            for tn in u.trait_names.iter() {
                let full = self.resolve_class(tn);
                let Some(lt) = self.traits.get(&full.to_ascii_lowercase()) else { continue };
                for c in &lt.consts {
                    match seen.iter().find(|(_, o)| o.name == c.name) {
                        Some((who, o)) if o.visibility != c.visibility || o.is_final != c.is_final || self.const_types_differ(class, o, c) || (lit(&o.value) && lit(&c.value) && o.value.kind != c.value.kind) => {
                            // Zend binds the traits when the declaration executes: the first lowering defers it.
                            if self.deferrable(&full) { return Err(LowerError::UndefinedClass { name: full.clone(), kind: MissingSym::Trait, line }); }
                            let s = |b: &[u8]| String::from_utf8_lossy(b.split(|c| *c == 0).next().unwrap_or(b)).into_owned();
                            return Err(LowerError::Fatal { message: format!("{} and {} define the same constant ({}) in the composition of {}. However, the definition differs and is considered incompatible. Class was composed", s(who), s(&full), s(&c.name), s(class)), line });
                        }
                        Some(_) => {}
                        None => seen.push((full.to_vec(), c)),
                    }
                }
            }
        }
        Ok(())
    }

    /// `clone($o, $with)`: the copy is made by the clone op (and its `__clone`), then the hidden `__clone_with`
    /// assigns the properties from the scope of the call.
    pub(super) fn clone_with(&mut self, fc: &FunctionCall, line: Line) -> Result<Option<ExprKind>, LowerError> {
        let Expression::Identifier(id) = fc.function else { return Ok(None) };
        let name = match id {
            Identifier::Local(l) => l.value,
            Identifier::FullyQualified(f) => strip_leading_backslash(f.value),
            Identifier::Qualified(_) => return Ok(None),
        };
        let args: Vec<&Argument> = fc.argument_list.arguments.iter().collect();
        let [Argument::Positional(o), Argument::Positional(w)] = args[..] else { return Ok(None) };
        if !name.eq_ignore_ascii_case(b"clone") || o.ellipsis.is_some() || w.ellipsis.is_some() {
            return Ok(None);
        }
        let copy = Expr { line, kind: ExprKind::Clone(Box::new(self.lower_expr(o.value)?)) };
        let with = self.lower_expr(w.value)?;
        Ok(Some(ExprKind::Call { name: b"__clone_with"[..].into(), fallback: None, args: vec![copy, with], named: Vec::new() }))
    }

    /// An expression statement; `(void) expr;` evaluates `expr` and USES its value (no `#[\NoDiscard]` warning).
    pub(super) fn expr_stmt(&mut self, e: &Expression) -> Result<Expr, LowerError> {
        if let Expression::UnaryPrefix(u) = e {
            if matches!(u.operator, UnaryPrefixOperator::VoidCast(..)) {
                let inner = self.lower_expr(u.operand)?;
                return Ok(Expr { line: inner.line, kind: ExprKind::Unary(crate::hir::UnOp::Not, Box::new(inner)) });
            }
        }
        // A bare `$x;` compiles to nothing: no read, so no "Undefined variable" (S-195 lot 18).
        if let Expression::Variable(Variable::Direct(_)) = e {
            return Ok(Expr { line: self.line_of(e.span()), kind: ExprKind::Null });
        }
        let mut x = self.lower_expr(e)?;
        // (lot 56) `$a = &$b;` as a statement: nobody reads the value, so nothing is read back.
        if let ExprKind::AssignRef { read, .. } = &mut x.kind {
            *read = None;
        }
        Ok(x)
    }
}

/// A parenthesized intersection inside a union (DNF, 8.2): one member, spelled `(A&B)`.
pub(super) fn dnf_member(lo: &Lowerer, hint: &Hint) -> Option<crate::hir::ReflectNamed> {
    match hint {
        Hint::Parenthesized(p) => dnf_member(lo, p.hint),
        Hint::Intersection(_) => {
            let mut members = Vec::new();
            collect_intersection_members(lo, hint, &mut members);
            let names: Vec<Vec<u8>> = members.iter().map(|n| n.name.to_vec()).collect();
            Some(crate::hir::ReflectNamed { name: [&b"("[..], &names.join(&b'&'), b")"].concat().into(), builtin: false })
        }
        other => reflect_named(lo, other),
    }
}

/// (lot 98) A literal `null` default makes a parameter's reflected type nullable: `A&B $x = null` is `(A&B)|null`.
pub(super) fn implicit_null(rt: Option<crate::hir::ReflectType>, default: Option<&Expr>) -> Option<crate::hir::ReflectType> {
    use crate::hir::{ReflectNamed, ReflectType};
    if !matches!(default.map(|e| &e.kind), Some(ExprKind::Null)) {
        return rt;
    }
    let null = || ReflectNamed { name: b"null"[..].into(), builtin: true };
    Some(match rt? {
        ReflectType::Single(n, _) => ReflectType::Single(n, true),
        ReflectType::Union(mut ms) => {
            if !ms.iter().any(|m| &m.name[..] == b"null") {
                ms.push(null());
            }
            ReflectType::Union(ms)
        }
        ReflectType::Intersection(ms) => {
            let names: Vec<&[u8]> = ms.iter().map(|m| &m.name[..]).collect();
            ReflectType::Union(vec![ReflectNamed { name: [&b"("[..], &names.join(&b'&'), b")"].concat().into(), builtin: false }, null()])
        }
    })
}

/// `E_STRICT` (deprecated since 8.4) is read through the hidden `__e_strict()`, which raises the notice.
pub(super) fn e_strict(name: &[u8], folded: ExprKind) -> ExprKind {
    match name {
        b"E_STRICT" => ExprKind::Call { name: b"__e_strict"[..].into(), fallback: None, args: Vec::new(), named: Vec::new() },
        b"MT_RAND_PHP" => ExprKind::Call { name: b"__mt_rand_php"[..].into(), fallback: None, args: Vec::new(), named: Vec::new() },
        _ => folded,
    }
}

pub(super) fn pipe_rhs(callable: &Expression, line: Line) -> Result<(), LowerError> {
    match callable {
        Expression::ArrowFunction(_) => Err(LowerError::Fatal { message: "Arrow functions on the right hand side of |> must be parenthesized".to_string(), line }),
        _ => Ok(()),
    }
}

/// S-195 lot 33: the literal types (`false`, `true`, a standalone `null`) and the intersections (`A&B`, `(A&B)|null`),
/// which used to lower to "no type" and switched the whole check off — also for every union that named one. The prelude
/// is exempt: its internal classes declare such types over bodies that were never held to them.
pub(super) fn lower_hint_more(lo: &Lowerer, hint: &Hint) -> Option<TypeHint> {
    if &lo.unit_file()[..] == b"prelude" {
        return None;
    }
    let kind = match hint {
        Hint::False(_) => HintKind::Lit(Some(false)),
        Hint::True(_) => HintKind::Lit(Some(true)),
        Hint::Null(_) => return Some(TypeHint { kind: HintKind::Lit(None), nullable: true }),
        Hint::Parenthesized(p) => return super::lower_hint(lo, p.hint),
        Hint::Intersection(_) => {
            let mut names = Vec::new();
            if !inter_members(lo, hint, &mut names) {
                return None;
            }
            HintKind::Inter(names)
        }
        _ => return None,
    };
    Some(TypeHint { kind, nullable: false })
}

fn inter_members(lo: &Lowerer, hint: &Hint, out: &mut Vec<Box<[u8]>>) -> bool {
    match hint {
        Hint::Intersection(i) => inter_members(lo, i.left, out) && inter_members(lo, i.right, out),
        Hint::Parenthesized(p) => inter_members(lo, p.hint, out),
        Hint::Identifier(id) if !super::is_reserved_type_name(super::bare_last_segment(id)) => {
            out.push(lo.resolve_class(id));
            true
        }
        _ => false,
    }
}

/// The prologue statement of a promoted constructor parameter: `$this->p = $p`, and for a by-reference parameter
/// `$this->p =& $p` (lot 69+1: the property and the caller's variable are one storage, as in Zend).
pub(in crate::lower) fn promo_bind(name: Box<[u8]>, slot: crate::hir::Slot, by_ref: bool, line: u32) -> crate::hir::ExprKind {
    use crate::hir::{Expr, ExprKind, Place, PlaceBase, PlaceStep};
    let target = Place { base: PlaceBase::This, steps: vec![PlaceStep::Prop(name)] };
    if by_ref {
        ExprKind::AssignRef { target, source: Place { base: PlaceBase::Local(slot), steps: Vec::new() }, read: None }
    } else {
        ExprKind::AssignPlace(target, Box::new(Expr { line, kind: ExprKind::Var(slot) }))
    }
}

/// (lot 97) `parent::$p::set(value: 1)`: the one argument, its name judged at run time by the hidden `__hook_arg` (the
/// hook that answers is known only there).
pub(super) fn hook_named_arg(prop: &[u8], set: bool, mut args: Vec<Expr>, named: Vec<(Box<[u8]>, Expr)>, line: Line) -> Vec<Expr> {
    if let (true, true, Some((name, value))) = (set, args.is_empty(), named.into_iter().next()) {
        let s = |b: &[u8]| Expr { line, kind: ExprKind::Str(b.to_vec().into()) };
        args.push(Expr { line, kind: ExprKind::Call { name: b"__hook_arg"[..].into(), fallback: None, args: vec![s(prop), s(&name), value], named: Vec::new() } });
    }
    args
}

/// (lot 97) The index of `$GLOBALS[$k]` is a variable's name: a string whatever `$k` is, with the messages of that cast.
pub(super) fn globals_name(base: &Expression, key: Expr) -> Expr {
    match base {
        Expression::Variable(Variable::Direct(d)) if d.name == b"$GLOBALS" && !matches!(key.kind, ExprKind::Str(_) | ExprKind::Int(_)) => {
            Expr { line: key.line, kind: ExprKind::Cast(crate::hir::CastKind::String, Box::new(key)) }
        }
        _ => key,
    }
}
