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
    // (Of a class in the making only part is known: a «no» proves nothing.)
    let soft = all.iter().any(|n| in_making(n).is_some());
    let map = world(all, ancestors);
    let none = HashSet::new();
    let g = Graph { map: &map, cur_lc: String::new(), cur_ancestors: &none };
    let fail = || if soft { Ok(()) } else { Err(format!("Declaration of {} must be compatible with {}", method_sig(child_class, child, cs), method_sig(parent_class, parent, ps))) };
    let could = |open: &[String]| Err(format!("{OPEN}{}{OPEN}Could not check compatibility between {} and {}, because class {} is not available", open.join("\u{3}"), method_sig(child_class, child, cs), method_sig(parent_class, parent, ps), open[0]));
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
        Compat::Ok => {
            // `object` takes any class, but Zend has to find the class to know it is one.
            let mut open: Vec<String> = Vec::new();
            for (pp, cp) in parent.params.iter().zip(&child.params) {
                if let (Some(pt), Some(ct)) = (&pp.ty, &cp.ty) {
                    object_open(pt, ps, ct, cs, ancestors, &mut open);
                }
            }
            if let (Some(pt), Some(ct)) = (&parent.ret, &child.ret) {
                object_open(ct, cs, pt, ps, ancestors, &mut open);
            }
            if open.is_empty() { Ok(()) } else { could(&open) }
        }
        Compat::Mismatch | Compat::ReturnOnly => {
            // `callable` takes a Closure: Zend looks the class up, and a class nobody has leaves the check open —
            // unless another pair of types already says no.
            let mut open: Vec<String> = Vec::new();
            let mut pairs: Vec<(&Ty, &Scope, &Ty, &Scope)> = parent.params.iter().zip(&child.params).filter_map(|(pp, cp)| Some((pp.ty.as_ref()?, ps, cp.ty.as_ref()?, cs))).collect();
            pairs.extend(parent.ret.as_ref().zip(child.ret.as_ref()).map(|(pt, ct)| (ct, cs, pt, ps)));
            for (sub, ss, sup, sups) in pairs {
                if is_covariant(sub, ss, sup, sups, &g) == SubR::No {
                    let before = open.len();
                    if has_callable(sup) {
                        object_open(sub, ss, sup, sups, ancestors, &mut open);
                    }
                    if open.len() == before {
                        return fail();
                    }
                }
            }
            if open.is_empty() || soft { fail() } else { could(&open) }
        }
        // (`static` is not looked up: against a class nobody has it is a plain «no».)
        Compat::Unresolved(_) if matches!(&child.ret, Some(Ty::StaticTy | Ty::Nullable(_))) && child.ret.as_ref().is_some_and(only_static) && parent.params.iter().zip(&child.params).all(|(pp, cp)| !matches!((&pp.ty, &cp.ty), (Some(pt), Some(ct)) if matches!(is_covariant(pt, ps, ct, cs, &g), SubR::Unres(_)))) => fail(),
        Compat::Unresolved(n) => {
            // The classes Zend looks up and does not find, in its order: each parameter (the parent's type, then
            // the child's), then the return type (the child's, then the parent's).
            let mut open: Vec<String> = Vec::new();
            for (pp, cp) in parent.params.iter().zip(&child.params) {
                if let (Some(pt), Some(ct)) = (&pp.ty, &cp.ty) {
                    if matches!(is_covariant(pt, ps, ct, cs, &g), SubR::Unres(_)) {
                        unknown(pt, ps, ancestors, &mut open);
                        unknown(ct, cs, ancestors, &mut open);
                    }
                }
            }
            if let (Some(pt), Some(ct)) = (&parent.ret, &child.ret) {
                if matches!(is_covariant(ct, cs, pt, ps, &g), SubR::Unres(_)) {
                    unknown(ct, cs, ancestors, &mut open);
                    unknown(pt, ps, ancestors, &mut open);
                }
            }
            if open.is_empty() {
                if soft || known(&n, ancestors).is_some() {
                    return Ok(());
                }
                open.push(n);
            }
            could(&open)
        }
    }
}

/// What the prototype of an internal method says of the method that redeclares it: a Deprecated, or a Fatal (which
/// may be an open verdict, see [OPEN]).
pub enum Internal {
    Note(String),
    Fatal(String),
}

/// The child against the prototype of an INTERNAL method (lot 98): a Deprecated when all that does not fit is a
/// tentative return type and the child has no #[\ReturnTypeWillChange], the Fatal of any other pair otherwise.
pub fn check_internal(child: &MethodModel, cs: &Scope, parent: &MethodModel, ps: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<Internal> {
    let mut all = vec![cs.class.clone(), ps.class.clone()];
    for (m, s) in [(child, cs), (parent, ps)] {
        m.params.iter().filter_map(|p| p.ty.as_ref()).chain(m.ret.as_ref()).for_each(|t| names(t, s, &mut all));
    }
    // (Of a class in the making only part is known: a «no» proves nothing.)
    if all.iter().any(|n| in_making(n).is_some()) {
        return None;
    }
    let map = world(all, ancestors);
    let none = HashSet::new();
    let g = Graph { map: &map, cur_lc: String::new(), cur_ancestors: &none };
    match perform_impl_check(child, cs, parent, ps, &g) {
        Compat::ReturnOnly if parent.tentative_return => (!child.rtwc).then(|| {
            Internal::Note(format!(
                "Return type of {} should either be compatible with {}, or the #[\\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice",
                method_sig(&cs.class, child, cs),
                method_sig(&ps.class, parent, ps)
            ))
        }),
        // Parameters, a real return type, a class that is not available: the Fatals of the user-to-user rule.
        _ => check_pair(&cs.class, child, cs, &ps.class, parent, ps, ancestors).err().map(Internal::Fatal),
    }
}

/// Leads a verdict left open: `\x03name\x03name\x03message`, the classes to load before judging again and what
/// Zend says when they stay unknown.
pub const OPEN: char = '\u{3}';

thread_local! { static SILENT: std::cell::Cell<bool> = const { std::cell::Cell::new(false) }; }

/// The VM knows a class the lowering does not see: an open verdict raises nothing (correct or absent).
pub fn silent(on: bool) {
    SILENT.with(|s| s.set(on));
}

pub fn is_silent() -> bool {
    SILENT.with(|s| s.get())
}

thread_local! { static MAKING: std::cell::RefCell<Vec<(String, String)>> = const { std::cell::RefCell::new(Vec::new()) }; }

/// A class whose declaration waits for the autoload of a supertype (Zend has it in the class table, unlinked):
/// `Some((class, supertype))` when the wait starts, `None` when it ends.
pub fn making(start: Option<(&[u8], &[u8])>) {
    MAKING.with(|m| match start {
        Some((c, s)) => m.borrow_mut().push((lc(&String::from_utf8_lossy(c)), lc(&String::from_utf8_lossy(s)))),
        None => drop(m.borrow_mut().pop()),
    });
}

fn in_making(n: &str) -> Option<String> {
    let n = lc(n);
    MAKING.with(|m| m.borrow().iter().find(|e| e.0 == n).map(|e| e.1.clone()))
}

/// What the lowering knows of class `n`, plus the engine's classes that are not in its table and the classes in
/// the making (known by the one supertype they wait for).
fn known(n: &str, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<(String, HashSet<String>)> {
    if let Some(k) = ancestors(n) {
        return Some(k);
    }
    match lc(n).as_str() {
        "closure" => return Some(("closure".into(), HashSet::new())),
        "generator" => return Some(("generator".into(), ["iterator", "traversable"].iter().map(|s| s.to_string()).collect())),
        _ => {}
    }
    let up = in_making(n)?;
    let mut a: HashSet<String> = HashSet::new();
    if let Some((real, more)) = ancestors(&up) {
        a.insert(real);
        a.extend(more);
    }
    a.insert(up);
    Some((lc(n), a))
}

fn unknown(t: &Ty, s: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>, out: &mut Vec<String>) {
    let mut all = Vec::new();
    names(t, s, &mut all);
    for n in all {
        if known(&n, ancestors).is_none() && !out.iter().any(|o| o.eq_ignore_ascii_case(&n)) {
            out.push(n);
        }
    }
}

fn only_static(t: &Ty) -> bool {
    match t {
        Ty::StaticTy => true,
        Ty::Nullable(i) => only_static(i),
        _ => false,
    }
}

fn has_callable(t: &Ty) -> bool {
    match t {
        Ty::Callable => true,
        Ty::Nullable(i) => has_callable(i),
        Ty::Union(m) => m.iter().any(has_callable),
        _ => false,
    }
}

fn has_object(t: &Ty) -> bool {
    match t {
        Ty::Object | Ty::Callable => true,
        Ty::Nullable(i) => has_object(i),
        Ty::Union(m) => m.iter().any(has_object),
        _ => false,
    }
}

/// The classes of `sub` nobody knows, when `sup` takes them only as `object`.
fn object_open(sub: &Ty, ss: &Scope, sup: &Ty, sups: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>, out: &mut Vec<String>) {
    if !has_object(sup) {
        return;
    }
    let mut named = Vec::new();
    names(sup, sups, &mut named);
    let members: Vec<&Ty> = match sub {
        Ty::Union(m) => m.iter().collect(),
        Ty::Nullable(i) => vec![&**i],
        one => vec![one],
    };
    // (Of an intersection one loadable member is enough; once a member is open, Zend has looked every class up.)
    let open = members.into_iter().any(|m| {
        let (mut all, mut mine) = (Vec::new(), Vec::new());
        names(m, ss, &mut all);
        unknown(m, ss, ancestors, &mut mine);
        mine.retain(|n| !named.iter().any(|s| s.eq_ignore_ascii_case(n)));
        !mine.is_empty() && mine.len() == all.len()
    });
    if open {
        unknown(sub, ss, ancestors, out);
    }
}

/// Classes of PHP's own extensions this runtime does not declare: a verdict that waits for one is never given.
pub fn absent(n: &str) -> bool {
    ABSENT.binary_search(&lc(n).as_str()).is_ok()
}

#[rustfmt::skip]
const ABSENT: &[&str] = &["addressinfo", "cachingiterator", "collator", "curlfile", "curlmultihandle", "curlsharehandle", "curlsharepersistenthandle", "curlstringfile", "dateerror", "dateinvalidoperationexception", "datemalformedintervalstringexception", "datemalformedperiodstringexception", "datemalformedstringexception", "dateobjecterror", "dateperiod", "daterangeerror", "dba\\connection", "dom\\adjacentposition", "dom\\childnode", "dom\\documentfragment", "dom\\domexception", "dom\\dtdnamednodemap", "dom\\entity", "dom\\entityreference", "dom\\htmlcollection", "dom\\htmlelement", "dom\\implementation", "dom\\namespaceinfo", "dom\\notation", "dom\\parentnode", "dom\\tokenlist", "dom\\xmldocument", "dom\\xpath", "domchildnode", "domentity", "domentityreference", "domnamespacenode", "domnotation", "domparentnode", "ffi", "ffi\\cdata", "ffi\\ctype", "ffi\\exception", "ffi\\parserexception", "filter\\filterexception", "filter\\filterfailedexception", "ftp\\connection", "gdfont", "globiterator", "infiniteiterator", "internaliterator", "intlbreakiterator", "intlcalendar", "intlchar", "intlcodepointbreakiterator", "intldateformatter", "intldatepatterngenerator", "intlexception", "intlgregoriancalendar", "intliterator", "intllistformatter", "intlpartsiterator", "intlrulebasedbreakiterator", "intltimezone", "ldap\\connection", "ldap\\result", "ldap\\resultentry", "limititerator", "locale", "messageformatter", "multipleiterator", "norewinditerator", "numberformatter", "odbc\\connection", "odbc\\result", "opensslasymmetrickey", "opensslcertificate", "opensslcertificatesigningrequest", "parentiterator", "pcntl\\qosclass", "pdo\\dblib", "pdo\\mysql", "pdo\\odbc", "pdo\\pgsql", "pgsql\\connection", "pgsql\\lob", "pgsql\\result", "phar", "phardata", "pharfileinfo", "php_user_filter", "recursivecachingiterator", "recursivecallbackfilteriterator", "recursivetreeiterator", "requestparsebodyexception", "resourcebundle", "shmop", "simplexmliterator", "snmp", "snmpexception", "soap\\sdl", "soap\\url", "soapclient", "soapfault", "soapheader", "soapparam", "soapserver", "soapvar", "socket", "sodiumexception", "splheap", "splmaxheap", "splminheap", "splobserver", "splsubject", "spoofchecker", "streambucket", "sysvmessagequeue", "sysvsemaphore", "sysvsharedmemory", "transliterator", "uconverter", "uri\\invaliduriexception", "uri\\rfc3986\\uri", "uri\\uricomparisonmode", "uri\\urierror", "uri\\uriexception", "uri\\whatwg\\invalidurlexception", "uri\\whatwg\\url", "uri\\whatwg\\urlvalidationerror", "uri\\whatwg\\urlvalidationerrortype", "xmlwriter"];

/// An open verdict on two types: the unknown classes of `first`, then of `second`.
pub fn open(first: &Ty, fs: &Scope, second: &Ty, ss: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>, message: String) -> String {
    let mut names = Vec::new();
    unknown(first, fs, ancestors, &mut names);
    unknown(second, ss, ancestors, &mut names);
    format!("{OPEN}{}{OPEN}{message}", names.join("\u{3}"))
}

/// Property types are invariant: `Some(true)` when the two are the same type, `None` when a class one of them
/// names is not known (Zend would autoload it).
pub fn same_type(child: &Ty, cs: &Scope, parent: &Ty, ps: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<bool> {
    let mut all = vec![cs.class.clone(), ps.class.clone()];
    names(child, cs, &mut all);
    names(parent, ps, &mut all);
    let soft = all.iter().any(|n| in_making(n).is_some());
    let map = world(all, ancestors);
    let none = HashSet::new();
    let g = Graph { map: &map, cur_lc: String::new(), cur_ancestors: &none };
    match (is_covariant(child, cs, parent, ps, &g), is_covariant(parent, ps, child, cs, &g)) {
        (SubR::Yes, SubR::Yes) => Some(true),
        (SubR::Unres(_), _) | (_, SubR::Unres(_)) => None,
        _ => (!soft).then_some(false),
    }
}

/// A class constant may narrow its type: `Some(false)` when the child's is not a subtype of the parent's, `None`
/// when a class one of them names is not known.
pub fn covariant(child: &Ty, cs: &Scope, parent: &Ty, ps: &Scope, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> Option<bool> {
    let mut all = vec![cs.class.clone(), ps.class.clone()];
    names(child, cs, &mut all);
    names(parent, ps, &mut all);
    let soft = all.iter().any(|n| in_making(n).is_some());
    let map = world(all, ancestors);
    let none = HashSet::new();
    let g = Graph { map: &map, cur_lc: String::new(), cur_ancestors: &none };
    match is_covariant(child, cs, parent, ps, &g) {
        SubR::Yes => Some(true),
        SubR::Unres(_) => None,
        _ => (!soft).then_some(false),
    }
}

fn world(all: Vec<String>, ancestors: &dyn Fn(&str) -> Option<(String, HashSet<String>)>) -> HashMap<String, Linked> {
    let mut known: Vec<(String, String, HashSet<String>)> = Vec::new();
    for n in all {
        if !known.iter().any(|k| k.0 == lc(&n)) {
            if let Some((real, a)) = self::known(&n, ancestors) {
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
