//! S-195 lot 28 — what do_inherit_property asks of the hooks of a redeclared property: a final hook is not
//! overridden, get is covariant and set contravariant with the hook of the parent (or of the interface), and a
//! property answering an abstract set hook accepts everything that hook takes.

use super::*;
use crate::hir::HookMeta;
use mago_syntax::ast::PropertyHookList;

const KINDS: [&str; 2] = ["get", "set"];

/// Hook k (0 get, 1 set) of the property: declared at all, and its line when it has a body.
fn hook_of(p: &PropDecl, k: usize) -> Option<Option<Line>> {
    let concrete = if k == 0 { p.get_hook.as_ref() } else { p.set_hook.as_ref() };
    match concrete {
        Some(f) => Some(Some(f.line)),
        None => p.abstract_hooks.iter().any(|a| a.strip_prefix(b"&").unwrap_or(a) == KINDS[k].as_bytes()).then_some(None),
    }
}

/// The parameter of the set hook: the declared one, else `$value` of the property's type.
fn set_param(p: &PropDecl) -> (String, Option<&Ty>) {
    match p.hook_meta.as_ref().and_then(|m| m.set_param.as_ref()) {
        Some((n, t)) => (String::from_utf8_lossy(n).into_owned(), t.as_ref()),
        None => ("value".to_string(), p.ty.as_ref()),
    }
}

impl<'f> Lowerer<'f> {
    pub(in crate::lower) fn hook_meta(&self, list: &PropertyHookList) -> Option<Box<HookMeta>> {
        let mut meta = HookMeta::default();
        for h in list.hooks.iter() {
            let is_set = h.name.value.eq_ignore_ascii_case(b"set");
            meta.finals[is_set as usize] |= h.modifiers.iter().any(|m| m.is_final());
            if let (true, Some(p)) = (is_set, h.parameter_list.as_ref().and_then(|l| l.parameters.iter().next())) {
                // (An untyped parameter takes the type of the property.)
                if p.hint.is_some() {
                    meta.set_param = Some((strip_dollar(p.variable.name).into(), self.prop_ty(p.hint.as_ref())));
                }
            }
        }
        (meta != HookMeta::default()).then(|| Box::new(meta))
    }

    /// The hook rules between the property c of class me and the one it redeclares (p of pc); the line is that of
    /// the hook for a signature, else the class's.
    #[allow(clippy::too_many_arguments)]
    pub(super) fn hook_rules(&self, me: &str, cs: &LScope, c: &PropDecl, pc: &ClassDecl, ps: &LScope, p: &PropDecl, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<(String, Option<Line>)> {
        let (pn, n) = (shown(&pc.name), String::from_utf8_lossy(&c.name));
        for (k, kind) in KINDS.iter().enumerate() {
            if p.hook_meta.as_ref().is_some_and(|m| m.finals[k]) && hook_of(c, k).is_some() {
                return Some((format!("Cannot override final property hook {pn}::${n}::{kind}()"), None));
            }
        }
        let show = |t: &Ty, s: &LScope| lsp::fmt_type(&pinned(t, s), s);
        if let (Some(at), Some(_)) = (hook_of(c, 0), hook_of(p, 0)) {
            let untyped = c.ty.is_none() && c.hint.is_none() && c.reflect_type.is_none();
            if let (true, Some(pt)) = (untyped, p.ty.as_ref()) {
                return Some((format!("Declaration of {me}::${n}::get() must be compatible with {pn}::${n}::get(): {}", show(pt, ps)), at));
            }
            if let (Some(ct), Some(pt)) = (c.ty.as_ref(), p.ty.as_ref()) {
                if lsp::wire::covariant(ct, cs, pt, ps, ancestors) == Some(false) {
                    return Some((format!("Declaration of {me}::${n}::get(): {} must be compatible with {pn}::${n}::get(): {}", show(ct, cs), show(pt, ps)), at));
                }
            }
        }
        if let (Some(at), Some(_)) = (hook_of(c, 1), hook_of(p, 1)) {
            let ((cname, ct), (pname, pt)) = (set_param(c), set_param(p));
            if let (Some(ct), Some(pt)) = (ct, pt) {
                if lsp::wire::covariant(pt, ps, ct, cs, ancestors) == Some(false) {
                    return Some((format!("Declaration of {me}::${n}::set({} ${cname}): void must be compatible with {pn}::${n}::set({} ${pname}): void", show(ct, cs), show(pt, ps)), at));
                }
            }
        }
        None
    }

    /// zend_compile_property_hooks: the declared parameter of a set hook takes at least the type of the property
    /// (judged here, where the classes of the unit are known).
    pub(super) fn set_param_rule(&self, me: &str, cs: &LScope, c: &PropDecl, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<(String, Option<Line>)> {
        let (name, Some(t)) = c.hook_meta.as_ref()?.set_param.as_ref()? else { return None };
        (lsp::wire::covariant(c.ty.as_ref()?, cs, t, cs, ancestors) == Some(false)).then(|| (format!("Type of parameter ${} of hook {me}::${}::set must be compatible with property type", String::from_utf8_lossy(name), String::from_utf8_lossy(&c.name)), c.set_hook.as_ref().map(|f| f.line)))
    }

    /// A property with no set hook of its own answering an abstract set hook that declares its parameter.
    pub(super) fn set_type_rule(&self, me: &str, cs: &LScope, c: &PropDecl, pc: &ClassDecl, ps: &LScope, p: &PropDecl, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<String> {
        let (_, Some(pt)) = p.hook_meta.as_ref()?.set_param.as_ref()? else { return None };
        if p.set_hook.is_some() || hook_of(c, 1).is_some() {
            return None;
        }
        (lsp::wire::covariant(pt, ps, c.ty.as_ref()?, cs, ancestors) == Some(false)).then(|| format!("Set type of {me}::${} must be supertype of {} (as in {} {})", String::from_utf8_lossy(&c.name), lsp::fmt_type(&pinned(pt, ps), ps), kind_of(pc), shown(&pc.name)))
    }
}
