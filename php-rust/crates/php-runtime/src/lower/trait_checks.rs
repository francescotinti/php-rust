//! S-195 lot 26 — what the traits of a file owe to the other class-likes it declares.

use super::*;
use crate::hir::{Expr, PropDecl, StaticPropDecl};
use mago_syntax::ast::{ClassLikeMember, Statement, TraitUse, TraitUseAdaptation, TraitUseMethodReference, TraitUseSpecification};

fn disp(b: &[u8]) -> String {
    String::from_utf8_lossy(b.split(|c| *c == 0).next().unwrap_or(b)).into_owned()
}

/// One property a class or a trait declares, instance or static.
#[derive(Clone, Copy)]
enum Member<'a> {
    Instance(&'a PropDecl),
    Static(&'a StaticPropDecl),
}

impl Member<'_> {
    fn name(&self) -> &[u8] {
        match self {
            Member::Instance(p) => &p.name,
            Member::Static(p) => &p.name,
        }
    }
}

/// A default value as zend_do_traits_property_binding compares it (identity): known only for a scalar literal.
#[derive(PartialEq)]
enum Default<'a> {
    Uninit,
    Null,
    Lit(&'a ExprKind),
    Unknown,
}

fn default_of(e: Option<&Expr>, typed: bool) -> Default<'_> {
    match e.map(|e| &e.kind) {
        None if typed => Default::Uninit,
        None | Some(ExprKind::Null) => Default::Null,
        Some(k @ (ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_))) => Default::Lit(k),
        Some(_) => Default::Unknown,
    }
}

fn defaults_differ(a: Default<'_>, b: Default<'_>) -> bool {
    a != Default::Unknown && b != Default::Unknown && a != b
}

impl<'f> Lowerer<'f> {
    /// A trait and a class, interface or enum of one file under one name: Zend refuses the later declaration,
    /// naming the kind and the place of the earlier one (zend_class_redeclaration_error).
    pub(in crate::lower) fn name_clash(&self, stmts: &[Statement]) -> Result<(), LowerError> {
        let mut seen: Vec<(Vec<u8>, &str, Line)> = Vec::new();
        for s in stmts {
            let (kind, name, line) = match s {
                Statement::Class(c) => ("class", c.name.value, self.line_of(c.span())),
                Statement::Interface(i) => ("interface", i.name.value, self.line_of(i.span())),
                Statement::Enum(e) => ("enum", e.name.value, self.line_of(e.span())),
                Statement::Trait(t) => ("trait", t.name.value, self.line_of(t.span())),
                _ => continue,
            };
            let full = join_ns(&self.cur_namespace, name);
            if let Some((first, was, at)) = seen.iter().find(|o| o.0.eq_ignore_ascii_case(&full) && (o.1 == "trait") != (kind == "trait")) {
                return Err(LowerError::Fatal {
                    message: format!("Cannot redeclare {was} {} (previously declared in {}:{at})", String::from_utf8_lossy(first), String::from_utf8_lossy(&self.unit_file())),
                    line,
                });
            }
            seen.push((full.to_vec(), kind, line));
        }
        Ok(())
    }

    /// zend_fetch_class(…, ZEND_FETCH_CLASS_TRAIT) then zend_check_trait_usage, for a trait an adaptation names.
    fn adapted(&mut self, id: &Identifier, used: &[Vec<u8>], consumer: &[u8], line: Line) -> Result<Vec<u8>, LowerError> {
        let full = self.resolve_class(id);
        let key = full.to_ascii_lowercase();
        let Some(lt) = self.traits.get(key.as_slice()) else {
            // (The class being declared is not there yet for Zend.)
            let message = if let Some(&ci) = self.class_index.get(key.as_slice()).filter(|_| !key.eq_ignore_ascii_case(consumer)) {
                self.note_seed_super(key.as_slice(), ci);
                format!("Class {} is not a trait, Only traits may be used in 'as' and 'insteadof' statements", disp(&full))
            } else {
                format!("Could not find trait {}", disp(&full))
            };
            return Err(LowerError::Fatal { message, line });
        };
        if !used.contains(&key) {
            return Err(LowerError::Fatal { message: format!("Required Trait {} wasn't added to {}", disp(&lt.name), disp(consumer)), line });
        }
        Ok(key)
    }

    /// zend_traits_init_trait_structures: the precedence rules first, then the aliases. What the flattening
    /// already refuses (an alias of a method no trait has) stays there.
    pub(in crate::lower) fn adapt_rules(&mut self, uses: &[&TraitUse], consumer: &[u8], line: Line) -> Result<(), LowerError> {
        let used: Vec<Vec<u8>> = uses.iter().flat_map(|u| u.trait_names.iter()).map(|t| self.resolve_class(t).to_ascii_lowercase()).collect();
        // (A used trait not loaded yet: the flattening asks for it first.)
        if used.iter().any(|k| !self.traits.contains_key(k.as_slice())) {
            return Ok(());
        }
        let adaptations = || uses.iter().filter_map(|u| match &u.specification { TraitUseSpecification::Concrete(s) => Some(s.adaptations.iter()), _ => None }).flatten();
        let has = |me: &Self, k: &[u8], m: &[u8]| me.traits.get(k).is_some_and(|lt| lt.methods.iter().any(|x| x.decl.name.eq_ignore_ascii_case(m)) || lt.abstract_methods.iter().any(|x| x.eq_ignore_ascii_case(m)));
        let fatal = |message: String| Err(LowerError::Fatal { message, line });
        let mut out = std::collections::HashSet::new();
        for ad in adaptations() {
            let TraitUseAdaptation::Precedence(p) = ad else { continue };
            let key = self.adapted(&p.method_reference.trait_name, &used, consumer, line)?;
            let (t, m) = (disp(&self.traits[key.as_slice()].name), disp(p.method_reference.method_name.value));
            if !has(self, &key, p.method_reference.method_name.value) {
                return fatal(format!("A precedence rule was defined for {t}::{m} but this method does not exist"));
            }
            for loser in p.trait_names.iter() {
                let lost = self.adapted(loser, &used, consumer, line)?;
                if lost == key {
                    return fatal(format!("Inconsistent insteadof definition. The method {m} is to be used from {t}, but {t} is also on the exclude list"));
                }
                let of = disp(&self.traits[lost.as_slice()].name);
                if !out.insert((lost, p.method_reference.method_name.value.to_ascii_lowercase())) { // (lot 97)
                    return fatal(format!("Failed to evaluate a trait precedence ({m}). Method of trait {of} was defined to be excluded multiple times"));
                }
            }
        }
        for ad in adaptations() {
            let TraitUseAdaptation::Alias(a) = ad else { continue };
            match &a.method_reference {
                TraitUseMethodReference::Absolute(abs) => {
                    let key = self.resolve_class(&abs.trait_name).to_ascii_lowercase();
                    if let (Some(lt), false) = (self.traits.get(key.as_slice()), used.contains(&key)) {
                        return fatal(format!("Required Trait {} wasn't added to {}", disp(&lt.name), disp(consumer)));
                    }
                }
                TraitUseMethodReference::Identifier(id) => {
                    let mut both = used.iter().filter(|k| has(self, k, id.value)).map(|k| disp(&self.traits[k.as_slice()].name));
                    if let (Some(a), Some(b)) = (both.next(), both.next()) {
                        let m = disp(id.value);
                        return fatal(format!("An alias was defined for method {m}(), which exists in both {a} and {b}. Use {a}::{m} or {b}::{m} to resolve the ambiguity"));
                    }
                }
            }
        }
        Ok(())
    }

    /// zend_add_trait_method: an alias and a method another function of the traits brings under the same name
    /// collide; the one applied second (traits in order, the aliases of a method before the method) is refused.
    #[allow(clippy::type_complexity)]
    pub(in crate::lower) fn alias_clash(&self, uses: &[&TraitUse], applied: &HashMap<Vec<u8>, (Box<[u8]>, Box<[u8]>)>, source: (Option<&[u8]>, &[u8]), alias: &[u8], consumer: &[u8], line: Line) -> Result<(), LowerError> {
        let Some((b_trait, b_name)) = applied.get(&alias.to_ascii_lowercase()) else { return Ok(()) };
        let order: Vec<(Vec<u8>, &[u8])> = uses.iter().flat_map(|u| u.trait_names.iter()).map(|t| (self.resolve_class(t).to_ascii_lowercase(), bare_last_segment(t))).collect();
        let from = |k: &[u8]| source.0.is_none_or(|t| t == k) && self.traits.get(k).is_some_and(|lt| lt.methods.iter().any(|m| m.decl.name.eq_ignore_ascii_case(source.1)));
        let (Some(ia), Some(ib)) = (order.iter().position(|(k, _)| from(k)), order.iter().position(|(_, o)| **o == **b_trait)) else { return Ok(()) };
        // (An alias of the method itself is the same function twice.)
        if ia == ib && b_name.eq_ignore_ascii_case(source.1) {
            return Ok(());
        }
        let full = |i: usize| self.traits.get(order[i].0.as_slice()).map_or_else(|| disp(order[i].1), |lt| disp(&lt.name));
        let (a_trait, b_trait, c) = (full(ia), full(ib), disp(consumer));
        let (b_name, alias) = (disp(b_name), disp(alias));
        let message = if ia <= ib {
            format!("Trait method {b_trait}::{b_name} has not been applied as {c}::{b_name}, because of collision with {a_trait}::{alias}")
        } else {
            format!("Trait method {a_trait}::{} has not been applied as {c}::{alias}, because of collision with {b_trait}::{b_name}", disp(source.1))
        };
        Err(LowerError::Fatal { message, line })
    }

    /// Some(hooked) when the two declarations of one property cannot be composed; None when they agree or when the
    /// question is not settled here (a default that is not a literal, a set visibility).
    fn props_clash(&self, class: &[u8], old: Member<'_>, new: Member<'_>, own: bool) -> Option<bool> {
        match (old, new) {
            (Member::Instance(a), Member::Instance(b)) => {
                let hooked = |p: &PropDecl| p.get_hook.is_some() || p.set_hook.is_some() || !p.abstract_hooks.is_empty();
                if hooked(a) || hooked(b) {
                    return Some(true);
                }
                if a.set_visibility.is_some() || b.set_visibility.is_some() {
                    return None;
                }
                let typed = |p: &PropDecl| p.hint.is_some() || p.reflect_type.is_some() || p.ty.is_some();
                // (The class may be readonly as a whole: its own properties are marked later.)
                if a.visibility != b.visibility || (!own && a.readonly != b.readonly) || typed(a) != typed(b) {
                    return Some(false);
                }
                if let (Some(x), Some(y)) = (&a.ty, &b.ty) {
                    if self.tys_differ(class, x, y) {
                        return Some(false);
                    }
                }
                defaults_differ(default_of(a.default.as_ref(), typed(a)), default_of(b.default.as_ref(), typed(b))).then_some(false)
            }
            (Member::Static(a), Member::Static(b)) => {
                if a.set_visibility.is_some() || b.set_visibility.is_some() {
                    return None;
                }
                if a.visibility != b.visibility || a.typed != b.typed {
                    return Some(false);
                }
                if let (Some(x), Some(y)) = (&a.ty, &b.ty) {
                    if self.tys_differ(class, x, y) {
                        return Some(false);
                    }
                }
                defaults_differ(default_of(a.default.as_ref(), a.typed), default_of(b.default.as_ref(), b.typed)).then_some(false)
            }
            _ => Some(false),
        }
    }

    /// zend_do_traits_property_binding: a property a used trait brings must agree with the one the class (or an
    /// earlier trait) already has — same flags, same type, identical default.
    pub(in crate::lower) fn trait_prop_clash(&self, uses: &[&TraitUse], class: &[u8], props: &[PropDecl], statics: &[StaticPropDecl], line: Line) -> Result<(), LowerError> {
        let mut seen: Vec<(Vec<u8>, Member<'_>)> = props.iter().map(Member::Instance).chain(statics.iter().map(Member::Static)).map(|m| (class.to_vec(), m)).collect();
        let own = seen.len();
        for tn in uses.iter().flat_map(|u| u.trait_names.iter()) {
            let full = self.resolve_class(tn);
            let Some(lt) = self.traits.get(&full.to_ascii_lowercase()) else { continue };
            for new in lt.props.iter().map(Member::Instance).chain(lt.static_props.iter().map(Member::Static)) {
                let Some(at) = seen.iter().position(|(_, o)| o.name() == new.name()) else {
                    seen.push((lt.name.to_vec(), new));
                    continue;
                };
                let Some(hooked) = self.props_clash(class, seen[at].1, new, at < own) else { continue };
                // Zend binds the traits when the declaration executes: the first lowering defers it.
                if self.deferrable(&full) {
                    return Err(LowerError::UndefinedClass { name: full.clone(), kind: MissingSym::Trait, line });
                }
                let (who, t, n, c) = (disp(&seen[at].0), disp(&lt.name), disp(new.name()), disp(class));
                let message = if hooked {
                    format!("{who} and {t} define the same hooked property (${n}) in the composition of {c}. Conflict resolution between hooked properties is currently not supported. Class was composed")
                } else {
                    format!("{who} and {t} define the same property (${n}) in the composition of {c}. However, the definition differs and is considered incompatible. Class was composed")
                };
                return Err(LowerError::Fatal { message, line });
            }
        }
        Ok(())
    }

    /// A readonly class takes only readonly properties from its traits.
    pub(in crate::lower) fn ro_traits<'m>(&self, members: impl Iterator<Item = &'m ClassLikeMember<'m>>, class: &[u8], line: Line) -> Result<(), LowerError> {
        for member in members {
            let ClassLikeMember::TraitUse(u) = member else { continue };
            for tn in u.trait_names.iter() {
                let Some(lt) = self.traits.get(&self.resolve_class(tn).to_ascii_lowercase()) else { continue };
                if let Some(n) = lt.props.iter().find(|p| !p.readonly).map(|p| &p.name).or_else(|| lt.static_props.first().map(|p| &p.name)) {
                    return Err(LowerError::Fatal { message: format!("Readonly class {} cannot use trait with a non-readonly property {}::${}", disp(class), disp(&lt.name), disp(n)), line });
                }
            }
        }
        Ok(())
    }
}

/// (lot 97) One method reached through two traits that both use the trait declaring it: no collision.
pub(in crate::lower) fn same_method(a: &crate::hir::MethodDecl, b: &crate::hir::MethodDecl) -> bool {
    let at = |m: &crate::hir::MethodDecl| (m.decl.line, m.decl.end_line, m.visibility, m.is_static, m.is_final);
    a.decl.name == b.decl.name && at(a) == at(b) && a.decl.file == b.decl.file && a.decl.body == b.decl.body
}
