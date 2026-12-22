//! S-195 — the entry the class lowering uses: ONE child/prototype pair, judged by `perform_impl_check`.
//! Which pairs exist (parent chain, interfaces, the constructor exemption) is decided by the caller, on the real
//! class table; the class graph is handed in as a callback.

use super::*;

fn names(t: &Ty, s: &Scope, out: &mut Vec<String>) {
    match t {
        Ty::Named(n) => out.push(n.clone()),
        Ty::SelfTy | Ty::StaticTy => out.push(s.class.clone()),
        Ty::ParentTy => out.extend(s.parent.clone()),
        Ty::Nullable(i) => names(i, s, out),
        Ty::Union(m) | Ty::Intersection(m) => m.iter().for_each(|i| names(i, s, out)),
        _ => {}
    }
}

/// `Ok` when the child is compatible with the prototype, or when the question cannot be settled because a class
/// named by one of the two signatures is not known yet (Zend would autoload it: correct-or-absent, we stay silent).
/// `Err` carries Zend's core message. `ancestors` answers, for a class name, the lowercased name the class was
/// declared with (a name may be an alias) and the lowercased names of everything it extends or implements
/// (transitively), or `None` for a class it does not know.
pub fn check_pair(
    child_class: &str,
    child: &MethodModel,
    cs: &Scope,
    parent_class: &str,
    parent: &MethodModel,
    ps: &Scope,
    ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>,
) -> Result<(), String> {
    let mut all = vec![cs.class.clone(), ps.class.clone()];
    for (m, s) in [(child, cs), (parent, ps)] {
        m.params.iter().filter_map(|p| p.ty.as_ref()).chain(m.ret.as_ref()).for_each(|t| names(t, s, &mut all));
    }
    let map = world(all, ancestors);
    let none = HashSet::new();
    let g = Graph { map: &map, cur_lc: String::new(), cur_ancestors: &none };
    let fail = || Err(format!("Declaration of {} must be compatible with {}", method_sig(child_class, child, cs), method_sig(parent_class, parent, ps)));
    // What the child declares beyond the parent's fixed parameters must still take what the parent's variadic takes.
    if let Some(pv) = parent.params.iter().find(|p| p.variadic) {
        let fixed = parent.params.iter().filter(|p| !p.variadic).count();
        for cp in child.params.iter().filter(|p| !p.variadic).skip(fixed) {
            let narrower = match (&pv.ty, &cp.ty) {
                (_, None) => false,
                (pt, Some(ct)) => is_covariant(pt.as_ref().unwrap_or(&Ty::Mixed), ps, ct, cs, &g) == SubR::No,
            };
            if cp.by_ref != pv.by_ref || narrower {
                return fail();
            }
        }
    }
    match perform_impl_check(child, cs, parent, ps, &g) {
        Compat::Ok | Compat::Unresolved(_) => Ok(()),
        Compat::Mismatch | Compat::ReturnOnly => fail(),
    }
}

/// Property types are invariant: `Some(true)` when the two are the same type, `None` when a class one of them
/// names is not known (Zend would autoload it).
pub fn same_type(child: &Ty, cs: &Scope, parent: &Ty, ps: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<bool> {
    let mut all = vec![cs.class.clone(), ps.class.clone()];
    names(child, cs, &mut all);
    names(parent, ps, &mut all);
    let map = world(all, ancestors);
    let none = HashSet::new();
    let g = Graph { map: &map, cur_lc: String::new(), cur_ancestors: &none };
    match (is_covariant(child, cs, parent, ps, &g), is_covariant(parent, ps, child, cs, &g)) {
        (SubR::Yes, SubR::Yes) => Some(true),
        (SubR::Unres(_), _) | (_, SubR::Unres(_)) => None,
        _ => Some(false),
    }
}

/// A class constant may narrow its type: `Some(false)` when the child's is not a subtype of the parent's, `None`
/// when a class one of them names is not known.
pub fn covariant(child: &Ty, cs: &Scope, parent: &Ty, ps: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<bool> {
    let mut all = vec![cs.class.clone(), ps.class.clone()];
    names(child, cs, &mut all);
    names(parent, ps, &mut all);
    let map = world(all, ancestors);
    let none = HashSet::new();
    let g = Graph { map: &map, cur_lc: String::new(), cur_ancestors: &none };
    match is_covariant(child, cs, parent, ps, &g) {
        SubR::Yes => Some(true),
        SubR::Unres(_) => None,
        _ => Some(false),
    }
}

fn world(all: Vec<String>, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> HashMap<String, Linked> {
    let mut known: Vec<(String, String, HashSet<String>)> = Vec::new();
    for n in all {
        if !known.iter().any(|k| k.0 == lc(&n)) {
            if let Some((real, a)) = ancestors(&n) {
                known.push((lc(&n), real, a));
            }
        }
    }
    // Two names of one class are each other's subtype; a name of an ancestor is an ancestor.
    let mut map: HashMap<String, Linked> = HashMap::new();
    for (n, real, a) in &known {
        let more: Vec<String> = known.iter().filter(|k| k.1 == *real || a.contains(&k.1)).map(|k| k.0.clone()).collect();
        let mut a = a.clone();
        a.extend(more);
        map.insert(n.clone(), Linked { ancestors: a, methods: vec![], props: vec![], consts: vec![], ctor_proto: None });
    }
    map
}
