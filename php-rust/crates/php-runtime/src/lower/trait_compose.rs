//! Property / constant conflicts in trait composition (zend_do_traits_property_binding,
//! zend_do_traits_constant_binding): a trait member may redeclare one the
//! consumer (or an earlier trait) already has only when the declarations are
//! compatible — same static-ness, visibility, readonly/final, type and default
//! value. Otherwise: "A and B define the same property ($p) in the composition
//! of C. However, the definition differs and is considered incompatible. Class
//! was composed". Defaults are compared exactly when both are literals; a
//! non-literal default (a constant expression) is not evaluated here and is
//! taken as compatible.

use mago_syntax::ast::TraitUse;
use rustc_hash::FxHashMap as HashMap;

use crate::hir::{ClassConstDecl, Expr, ExprKind, Line, PropDecl, StaticPropDecl, TypeHint, Visibility};

use super::*;

/// The comparable shape of a property declaration.
#[derive(Clone, Copy)]
struct PropShape<'a> {
    is_static: bool,
    vis: Visibility,
    readonly: bool,
    hint: Option<&'a TypeHint>,
    default: Option<&'a Expr>,
}

fn is_lit(k: &ExprKind) -> bool {
    matches!(k, ExprKind::Null | ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_))
}

/// Identical defaults (`===`); an untyped property without default is NULL.
fn same_default(a: Option<&Expr>, b: Option<&Expr>, typed: bool) -> bool {
    let null = ExprKind::Null;
    let kind = |e: Option<&Expr>| -> Option<ExprKind> { e.map(|e| e.kind.clone()).or_else(|| (!typed).then(|| null.clone())) };
    match (kind(a), kind(b)) {
        (None, None) => true,
        (Some(x), Some(y)) => if is_lit(&x) && is_lit(&y) { x == y } else { true },
        _ => false,
    }
}

fn ishape(p: &PropDecl) -> PropShape<'_> {
    PropShape { is_static: false, vis: p.visibility, readonly: p.readonly, hint: p.hint.as_ref(), default: p.default.as_ref() }
}

fn sshape(s: &StaticPropDecl) -> PropShape<'_> {
    PropShape { is_static: true, vis: s.visibility, readonly: false, hint: s.hint.as_ref(), default: s.default.as_ref() }
}

fn props_compatible(a: &PropShape<'_>, b: &PropShape<'_>) -> bool {
    a.is_static == b.is_static
        && a.vis == b.vis
        && a.readonly == b.readonly
        && a.hint == b.hint
        && same_default(a.default, b.default, a.hint.is_some())
}

fn consts_compatible(a: &ClassConstDecl, b: &ClassConstDecl) -> bool {
    a.visibility == b.visibility && a.is_final == b.is_final && a.hint == b.hint && same_default(Some(&a.value), Some(&b.value), true)
}

impl<'f> Lowerer<'f> {
    pub(super) fn check_trait_compose(
        &self,
        uses: &[&TraitUse],
        consumer: &[u8],
        own: (&[PropDecl], &[StaticPropDecl], &[ClassConstDecl]),
        line: Line,
    ) -> Result<(), LowerError> {
        let (props, statics, consts) = own;
        let mut seen_p: HashMap<Vec<u8>, (Box<[u8]>, PropDecl, bool)> = HashMap::default();
        for p in props {
            seen_p.insert(p.name.to_vec(), (consumer.into(), p.clone(), false));
        }
        let mut seen_s: HashMap<Vec<u8>, (Box<[u8]>, StaticPropDecl)> = HashMap::default();
        for s in statics {
            seen_s.insert(s.name.to_vec(), (consumer.into(), s.clone()));
        }
        let mut seen_c: HashMap<Vec<u8>, (Box<[u8]>, ClassConstDecl)> = HashMap::default();
        for c in consts {
            seen_c.insert(c.name.to_vec(), (consumer.into(), c.clone()));
        }
        let fatal = |what: &str, a: &[u8], b: &[u8], name: String| LowerError::Fatal {
            message: format!(
                "{} and {} define the same {what} ({name}) in the composition of {}. However, the definition differs and is considered incompatible. Class was composed",
                String::from_utf8_lossy(a),
                String::from_utf8_lossy(b),
                String::from_utf8_lossy(consumer),
            ),
            line,
        };
        for u in uses {
            for tn in u.trait_names.iter() {
                let tkey = self.resolve_class(tn).to_ascii_lowercase();
                let Some(lt) = self.traits.get(&tkey) else { continue };
                let torig: Box<[u8]> = bare_last_segment(tn).into();
                for p in &lt.props {
                    let prev = seen_p.get(&p.name[..]).map(|(o, d, _)| (o.clone(), ishape(d)))
                        .or_else(|| seen_s.get(&p.name[..]).map(|(o, d)| (o.clone(), sshape(d))));
                    match prev {
                        Some((owner, shape)) => if !props_compatible(&shape, &ishape(p)) { return Err(fatal("property", &owner, &torig, format!("${}", String::from_utf8_lossy(&p.name)))) },
                        None => { seen_p.insert(p.name.to_vec(), (torig.clone(), p.clone(), true)); }
                    }
                }
                for s in &lt.static_props {
                    let prev = seen_s.get(&s.name[..]).map(|(o, d)| (o.clone(), sshape(d)))
                        .or_else(|| seen_p.get(&s.name[..]).map(|(o, d, _)| (o.clone(), ishape(d))));
                    match prev {
                        Some((owner, shape)) => if !props_compatible(&shape, &sshape(s)) { return Err(fatal("property", &owner, &torig, format!("${}", String::from_utf8_lossy(&s.name)))) },
                        None => { seen_s.insert(s.name.to_vec(), (torig.clone(), s.clone())); }
                    }
                }
                for c in &lt.consts {
                    match seen_c.get(&c.name[..]) {
                        Some((owner, d)) => if !consts_compatible(d, c) { return Err(fatal("constant", owner, &torig, String::from_utf8_lossy(&c.name).into_owned())) },
                        None => { seen_c.insert(c.name.to_vec(), (torig.clone(), c.clone())); }
                    }
                }
            }
        }
        Ok(())
    }
}

/// A composition conflict is raised when the class DECLARATION executes (a class
/// using traits is not early-bound): hoisting and the main pass defer it.
pub(super) fn defers(e: &LowerError) -> bool {
    matches!(e, LowerError::Fatal { message, .. } if message.contains(") in the composition of "))
}

impl<'f> Lowerer<'f> {
    /// `m as alias;` without a trait name, for a method two used traits both
    /// define (zend_traits_init_trait_structures): Zend refuses to guess.
    pub(super) fn alias_ambiguity(&self, uses: &[&TraitUse], method_lc: &[u8], method_orig: &[u8], line: Line) -> Result<(), LowerError> {
        let mut owners: Vec<Box<[u8]>> = Vec::new();
        for u in uses {
            for tn in u.trait_names.iter() {
                let tkey = self.resolve_class(tn).to_ascii_lowercase();
                if self.traits.get(&tkey).is_some_and(|t| t.methods.iter().any(|m| m.decl.name.eq_ignore_ascii_case(method_lc))) {
                    owners.push(bare_last_segment(tn).into());
                }
            }
        }
        if let [a, b, ..] = &owners[..] {
            let (a, b, m) = (String::from_utf8_lossy(a), String::from_utf8_lossy(b), String::from_utf8_lossy(method_orig));
            return Err(LowerError::Fatal {
                message: format!("An alias was defined for method {m}(), which exists in both {a} and {b}. Use {a}::{m} or {b}::{m} to resolve the ambiguity"),
                line,
            });
        }
        Ok(())
    }
}
