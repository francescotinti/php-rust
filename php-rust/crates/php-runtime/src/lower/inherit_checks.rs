//! S-195 lot 21 — the class-linking rules of zend_inheritance.c besides signature compatibility: redeclared
//! properties (static, readonly, set visibility, visibility, invariant type), constants (final, visibility, two
//! origins), methods (static, abstract, visibility) and the abstract methods a concrete class still owes.
//! Correct-or-absent: a prelude (internal) class is never judged, and neither is anything a class not lowered yet
//! could change.

use super::*;
use crate::hir::{ClassConstDecl, ClassDecl, PropDecl, StaticPropDecl};

#[path = "implements_rules.rs"]
mod implements_rules;

/// What the class declares besides its methods: properties, static properties, constants, the abstract methods it
/// (or a trait) asks for, «must implement everything», the kind word of the messages, the declaration line, «backed
/// enum».
pub(in crate::lower) type LinkMore<'a> = (&'a [PropDecl], &'a [StaticPropDecl], &'a [ClassConstDecl], &'a [Box<[u8]>], bool, &'static str, Line, bool);

type Key = (u32, u32, u32);

fn rank(v: Visibility) -> u8 {
    match v {
        Visibility::Public => 0,
        Visibility::Protected => 1,
        Visibility::Private => 2,
    }
}

fn word(v: Visibility) -> &'static str {
    ["public", "protected", "private"][rank(v) as usize]
}

fn weaker(v: Visibility) -> &'static str {
    if rank(v) == 0 { "" } else { " or weaker" }
}

fn internal(c: &ClassDecl) -> bool {
    &*c.file == b"prelude"
}

fn kind_of(c: &ClassDecl) -> &'static str {
    if c.is_interface { "interface" } else if c.is_enum { "enum" } else { "class" }
}

/// self and parent as the class names they stand for (zend_type_to_string_resolved).
fn pinned(t: &Ty, s: &LScope) -> Ty {
    match t {
        Ty::SelfTy => Ty::Named(s.class.clone()),
        Ty::ParentTy => s.parent.clone().map_or(Ty::ParentTy, Ty::Named),
        Ty::Nullable(i) => Ty::Nullable(Box::new(pinned(i, s))),
        Ty::Union(m) => Ty::Union(m.iter().map(|i| pinned(i, s)).collect()),
        Ty::Intersection(m) => Ty::Intersection(m.iter().map(|i| pinned(i, s)).collect()),
        o => o.clone(),
    }
}

/// One declared property, instance or static, as do_inherit_property reads it.
struct PView<'a> {
    vis: Visibility,
    set: Option<Visibility>,
    is_static: bool,
    readonly: bool,
    typed: bool,
    ty: Option<&'a Ty>,
    /// Not virtual: it has storage.
    backed: bool,
    is_abstract: bool,
    /// A virtual property nobody can write has no set visibility to keep.
    get_only: bool,
}

fn pview(p: &PropDecl) -> PView<'_> {
    // (readonly is implicitly protected(set); a set visibility equal to the visibility is none.)
    let set = p.set_visibility.or((p.readonly && p.visibility == Visibility::Public).then_some(Visibility::Protected)).filter(|s| *s != p.visibility);
    PView {
        vis: p.visibility,
        set,
        is_static: false,
        readonly: p.readonly,
        typed: p.ty.is_some() || p.hint.is_some() || p.reflect_type.is_some(),
        ty: p.ty.as_ref(),
        backed: p.backed,
        is_abstract: !p.abstract_hooks.is_empty(),
        get_only: !p.backed && p.set_hook.is_none() && !p.abstract_hooks.iter().any(|h| &**h == b"set"),
    }
}

fn sview(p: &StaticPropDecl) -> PView<'_> {
    PView { vis: p.visibility, set: p.set_visibility.filter(|s| *s != p.visibility), is_static: true, readonly: false, typed: p.typed || p.ty.is_some(), ty: p.ty.as_ref(), backed: true, is_abstract: false, get_only: false }
}

impl<'f> Lowerer<'f> {
    /// The declared type of a property, as the compatibility judge reads it.
    pub(in crate::lower) fn prop_ty(&self, h: Option<&Hint>) -> Option<Ty> {
        if &*self.unit_file() == b"prelude" {
            return None;
        }
        ty_of(self, h?)
    }

    /// Everything the linking of class name checks, in Zend's order: properties, constants, methods (each against
    /// its prototype: static, abstract, visibility, then the signature), abstract methods left.
    pub(super) fn link_judge(&self, name: &[u8], parent: Option<ClassId>, interfaces: &[ClassId], methods: [&[MethodDecl]; 2], uses: &[&TraitUse], fin: bool, more: &LinkMore) -> Result<(), (String, Line)> {
        let &(props, statics, consts, reqs, concrete, kind, line, backed) = more;
        // (The prelude declares the internal classes: the engine's own rules made them.)
        if &*self.unit_file() == b"prelude" {
            return self.sig_judge(name, parent, interfaces, methods, uses, fin);
        }
        let me = shown(name);
        // The interfaces the parent chain does not bring already.
        let mut inherited: HashSet<String> = HashSet::new();
        let mut whole = parent.is_none_or(|p| self.classes.get(p).is_some() && self.sig_ancestors(p, &mut inherited));
        let fresh: Vec<ClassId> = interfaces.iter().copied().filter(|&i| self.classes.get(i).is_some_and(|ic| !inherited.contains(&String::from_utf8_lossy(&ic.name).to_lowercase()))).collect();
        for &i in interfaces {
            whole &= self.classes.get(i).is_some() && self.sig_ancestors(i, &mut HashSet::new());
        }
        self.link_heads(&me, kind, backed, parent, interfaces, &inherited, methods[0], uses).map_err(|m| (m, line))?;
        // (A method answers to the interfaces of its interfaces too.)
        let mut fresh_all = fresh.clone();
        let mut at = 0;
        while let Some(&i) = fresh_all.get(at) {
            at += 1;
            for &up in &self.classes[i].interfaces {
                if !fresh_all.contains(&up) && self.classes.get(up).is_some_and(|c| !inherited.contains(&String::from_utf8_lossy(&c.name).to_lowercase())) {
                    fresh_all.push(up);
                }
            }
        }
        self.link_props(&me, parent, interfaces, uses, props, statics).map_err(|m| (m, line))?;
        self.link_consts(&me, kind, parent, &fresh, consts).map_err(|m| (m, line))?;
        let sig = self.sig_judge(name, parent, interfaces, methods, uses, fin).err();
        let mine = self.link_methods(&me, parent, &fresh_all, methods, uses);
        match (mine, sig) {
            (Some((k, m, l)), Some(s)) => {
                // (Declaration of C::m(…): the method the signature judge stopped at.)
                let n = s.0.split('(').next().and_then(|h| h.rsplit("::").next()).unwrap_or("").as_bytes().to_vec();
                let sk = if parent.and_then(|p| self.sig_table(p, &n)).is_some() { self.proto_key(parent, &n) } else { (1000, 0, 0) };
                return Err(if k <= sk { (m, l) } else { s });
            }
            (Some((_, m, l)), None) => return Err((m, l)),
            (None, Some(s)) => return Err(s),
            (None, None) => {}
        }
        if concrete && whole {
            self.link_abstract(&me, name, parent, &fresh, methods[0], reqs, kind).map_err(|m| (m, line))?;
        }
        Ok(())
    }

    fn prop_above(&self, mut up: Option<ClassId>, n: &[u8]) -> Option<(&ClassDecl, PView<'_>)> {
        while let Some(c) = up.and_then(|i| self.classes.get(i)) {
            if let Some(p) = c.props.iter().find(|p| &*p.name == n) {
                return Some((c, pview(p)));
            }
            if let Some(p) = c.static_props.iter().find(|p| &*p.name == n) {
                return Some((c, sview(p)));
            }
            up = c.parent;
        }
        None
    }

    fn link_props(&self, me: &str, parent: Option<ClassId>, interfaces: &[ClassId], uses: &[&TraitUse], props: &[PropDecl], statics: &[StaticPropDecl]) -> Result<(), String> {
        if parent.is_none() || (props.is_empty() && statics.is_empty()) {
            return Ok(());
        }
        // A property a trait brings answers to other rules (zend_do_bind_traits).
        let mut from_traits: Vec<&[u8]> = Vec::new();
        for tn in uses.iter().flat_map(|u| u.trait_names.iter()) {
            if let Some(lt) = self.traits.get(&self.resolve_class(tn).to_ascii_lowercase()) {
                from_traits.extend(lt.props.iter().map(|p| &*p.name).chain(lt.static_props.iter().map(|p| &*p.name)));
            }
        }
        let pname = |c: Option<ClassId>| c.and_then(|p| self.classes.get(p)).map(|p| shown(&p.name));
        let cs = LScope { class: me.to_string(), parent: pname(parent) };
        let mut mine: HashSet<String> = HashSet::new();
        let mut mine_whole = true;
        for &a in parent.iter().chain(interfaces) {
            match self.classes.get(a) {
                Some(ac) => {
                    mine.insert(String::from_utf8_lossy(&ac.name).to_lowercase());
                    mine_whole &= self.sig_ancestors(a, &mut mine);
                }
                None => mine_whole = false,
            }
        }
        let ancestors = |n: &str| -> Option<(String, HashSet<String>)> {
            if n.eq_ignore_ascii_case(me) {
                return mine_whole.then(|| (me.to_lowercase(), mine.clone()));
            }
            let cid = *self.class_index.get(n.to_ascii_lowercase().as_bytes())?;
            let real = String::from_utf8_lossy(&self.classes.get(cid)?.name).to_lowercase();
            let mut out = HashSet::new();
            self.sig_ancestors(cid, &mut out).then_some((real, out))
        };
        let own = props.iter().map(|p| (&*p.name, pview(p))).chain(statics.iter().map(|p| (&*p.name, sview(p))));
        for (n, c) in own {
            if from_traits.contains(&n) {
                continue;
            }
            let Some((pc, pp)) = self.prop_above(parent, n) else { continue };
            if internal(pc) || pp.vis == Visibility::Private {
                continue;
            }
            let (pn, n) = (shown(&pc.name), String::from_utf8_lossy(n));
            let st = |s: bool| if s { "static " } else { "non static " };
            if pp.is_static != c.is_static {
                return Err(format!("Cannot redeclare {}{pn}::${n} as {}{me}::${n}", st(pp.is_static), st(c.is_static)));
            }
            let ro = |r: bool| if r { "readonly" } else { "non-readonly" };
            if pp.readonly != c.readonly && !pp.is_abstract && !pc.is_readonly {
                return Err(format!("Cannot redeclare {} property {pn}::${n} as {} {me}::${n}", ro(pp.readonly), ro(c.readonly)));
            }
            if let (Some(cset), false) = (c.set, pp.get_only) {
                if rank(cset) > rank(pp.set.unwrap_or(pp.vis)) {
                    let (must, tail) = match pp.set {
                        Some(Visibility::Private) => ("private(set)", " or weaker"),
                        Some(Visibility::Protected) => ("protected(set)", " or weaker"),
                        Some(Visibility::Public) => ("public(set)", " or weaker"),
                        None => ("omitted", ""),
                    };
                    return Err(format!("Set access level of {me}::${n} must be {must} (as in class {pn}){tail}"));
                }
            }
            if rank(c.vis) > rank(pp.vis) {
                return Err(format!("Access level to {me}::${n} must be {} (as in class {pn}){}", word(pp.vis), weaker(pp.vis)));
            }
            if !pp.backed {
                continue;
            }
            if !pp.typed {
                if c.typed {
                    return Err(format!("Type of {me}::${n} must be omitted to match the parent definition in class {pn}"));
                }
                continue;
            }
            let Some(pt) = pp.ty else { continue };
            let ps = LScope { class: pn.clone(), parent: pname(pc.parent) };
            let same = match c.ty {
                Some(ct) => lsp::wire::same_type(ct, &cs, pt, &ps, &ancestors),
                None => if c.typed { None } else { Some(false) },
            };
            if same == Some(false) {
                return Err(format!("Type of {me}::${n} must be {} (as in class {pn})", lsp::fmt_type(&pinned(pt, &ps), &ps)));
            }
        }
        Ok(())
    }

    /// The entry n of the constant table of class cid: its own, else the parent's (not a private one), else an
    /// interface's.
    fn const_table(&self, cid: ClassId, n: &[u8]) -> Option<(&ClassDecl, &ClassConstDecl)> {
        let c = self.classes.get(cid)?;
        if let Some(k) = c.consts.iter().find(|k| &*k.name == n) {
            return Some((c, k));
        }
        c.parent.and_then(|p| self.const_table(p, n)).filter(|(_, k)| k.visibility != Visibility::Private).or_else(|| c.interfaces.iter().find_map(|&i| self.const_table(i, n)))
    }

    fn const_all<'s>(&'s self, cid: ClassId, out: &mut Vec<(&'s ClassDecl, &'s ClassConstDecl)>) {
        let Some(c) = self.classes.get(cid) else { return };
        for k in &c.consts {
            if !out.iter().any(|(_, o)| o.name == k.name) {
                out.push((c, k));
            }
        }
        for &i in &c.interfaces {
            self.const_all(i, out);
        }
    }

    fn link_consts(&self, me: &str, kind: &str, parent: Option<ClassId>, fresh: &[ClassId], consts: &[ClassConstDecl]) -> Result<(), String> {
        let up = |n: &[u8]| parent.and_then(|p| self.const_table(p, n)).filter(|(_, k)| k.visibility != Visibility::Private);
        for k in consts {
            for (pc, pk) in up(&k.name).into_iter().chain(fresh.iter().filter_map(|&i| self.const_table(i, &k.name))) {
                if internal(pc) {
                    continue;
                }
                let (pn, n) = (shown(&pc.name), String::from_utf8_lossy(&k.name));
                if pk.is_final {
                    return Err(format!("{me}::{n} cannot override final constant {pn}::{n}"));
                }
                if rank(k.visibility) > rank(pk.visibility) {
                    return Err(format!("Access level to {me}::{n} must be {} (as in {} {pn}){}", word(pk.visibility), kind_of(pc), weaker(pk.visibility)));
                }
            }
        }
        // A constant the class does not declare must come from one place.
        let mut seen: Vec<(&ClassDecl, &ClassConstDecl)> = Vec::new();
        for &i in fresh {
            let mut all = Vec::new();
            self.const_all(i, &mut all);
            for (oc, k) in all {
                if consts.iter().any(|o| o.name == k.name) {
                    continue;
                }
                match seen.iter().find(|(_, o)| o.name == k.name).copied().or_else(|| up(&k.name)) {
                    Some((prev, _)) if prev.name != oc.name => {
                        if internal(prev) || internal(oc) {
                            continue;
                        }
                        return Err(format!("{kind} {me} inherits both {}::{n} and {}::{n}, which is ambiguous", shown(&prev.name), shown(&oc.name), n = String::from_utf8_lossy(&k.name)));
                    }
                    Some(_) => {}
                    None => seen.push((oc, k)),
                }
            }
        }
        Ok(())
    }

    /// Where the prototype of method n sits in the function table of the parent (the order Zend inherits in).
    fn proto_key(&self, parent: Option<ClassId>, n: &[u8]) -> Key {
        let (mut d, mut up) = (0, parent);
        while let Some(c) = up.and_then(|i| self.classes.get(i)) {
            if let Some((ix, m)) = c.methods.iter().chain(&c.abstract_sigs).enumerate().find(|(_, m)| m.decl.name.eq_ignore_ascii_case(n)) {
                return (d, m.decl.line as u32, ix as u32);
            }
            d += 1;
            up = c.parent;
        }
        (999, 0, 0)
    }

    /// do_inheritance_check_on_method before the signature: the first method, in the parent's order, that changes
    /// static, turns abstract or narrows the visibility.
    fn link_methods(&self, me: &str, parent: Option<ClassId>, fresh: &[ClassId], methods: [&[MethodDecl]; 2], uses: &[&TraitUse]) -> Option<(Key, String, Line)> {
        let mut best: Option<(Key, String, Line)> = None;
        let mut offer = |k: Key, m: String, l: Line| {
            if best.as_ref().is_none_or(|b| k < b.0) {
                best = Some((k, m, l));
            }
        };
        let statics = |pn: &str, n: &str, child: bool| if child { format!("Cannot make non static method {pn}::{n}() static in class {me}") } else { format!("Cannot make static method {pn}::{n}() non static in class {me}") };
        for (abs, m) in methods[0].iter().map(|m| (false, m)).chain(methods[1].iter().map(|m| (true, m))) {
            let n = String::from_utf8_lossy(&m.decl.name);
            let ctor = m.decl.name.eq_ignore_ascii_case(b"__construct");
            'parent: {
                let Some((mut pc, mut pm, mut pabs)) = parent.and_then(|p| self.sig_table(p, &m.decl.name)) else { break 'parent };
                let key = self.proto_key(parent, &m.decl.name);
                if internal(&self.classes[pc]) || (pm.visibility == Visibility::Private && !pabs && !ctor) {
                    break 'parent;
                }
                let pn = shown(&self.classes[pc].name);
                if m.is_static != pm.is_static {
                    offer(key, statics(&pn, &n, m.is_static), m.decl.line);
                    break 'parent;
                }
                if abs && !pabs {
                    offer(key, format!("Cannot make non abstract method {pn}::{n}() abstract in class {me}"), m.decl.line);
                    break 'parent;
                }
                // A constructor answers only to an abstract prototype.
                while ctor && !pabs {
                    let c = &self.classes[pc];
                    match self.sig_above(c.parent, &c.interfaces, &m.decl.name) {
                        Some(up) => (pc, pm, pabs) = up,
                        None => break 'parent,
                    }
                }
                if internal(&self.classes[pc]) {
                    break 'parent;
                }
                if rank(m.visibility) > rank(pm.visibility) {
                    offer(key, format!("Access level to {me}::{n}() must be {} (as in class {}){}", word(pm.visibility), shown(&self.classes[pc].name), weaker(pm.visibility)), m.decl.line);
                }
            }
            for (ix, &i) in fresh.iter().enumerate() {
                let ic = &self.classes[i];
                let Some(im) = ic.abstract_sigs.iter().find(|x| x.decl.name.eq_ignore_ascii_case(&m.decl.name)) else { continue };
                if internal(ic) && im.is_static != m.is_static {
                    continue;
                }
                let key = (1000 + ix as u32, im.decl.line as u32, 0);
                if im.is_static != m.is_static {
                    offer(key, statics(&shown(&ic.name), &n, m.is_static), m.decl.line);
                } else if m.visibility != Visibility::Public {
                    offer(key, format!("Access level to {me}::{n}() must be public (as in class {})", shown(&ic.name)), m.decl.line);
                }
            }
        }
        // An abstract method of a used trait is a prototype too.
        for tn in uses.iter().flat_map(|u| u.trait_names.iter()) {
            let Some(lt) = self.traits.get(&self.resolve_class(tn).to_ascii_lowercase()) else { continue };
            for pm in &lt.abstract_lsp {
                if let Some(m) = methods[0].iter().find(|m| m.decl.name.eq_ignore_ascii_case(pm.name.as_bytes()) && m.is_static != pm.is_static) {
                    offer((2000, 0, 0), statics(&shown(&lt.name), &String::from_utf8_lossy(&m.decl.name), m.is_static), m.decl.line);
                }
            }
        }
        // A method the parent chain brings answers to a new interface too.
        for (ix, &i) in fresh.iter().enumerate() {
            let ic = &self.classes[i];
            for im in &ic.abstract_sigs {
                let n = &im.decl.name;
                if methods.iter().flat_map(|l| l.iter()).any(|m| m.decl.name.eq_ignore_ascii_case(n)) {
                    continue;
                }
                let Some((pc, pm, false)) = parent.and_then(|p| self.sig_table(p, n)) else { continue };
                if internal(&self.classes[pc]) || internal(ic) || pm.is_static != im.is_static {
                    continue;
                }
                if pm.visibility != Visibility::Public {
                    offer((1000 + ix as u32, im.decl.line as u32, 1), format!("Access level to {}::{}() must be public (as in class {})", shown(&self.classes[pc].name), String::from_utf8_lossy(&pm.decl.name), shown(&ic.name)), pm.decl.line);
                }
            }
        }
        best
    }

    /// The abstract methods class cid leaves to whoever extends or implements it: (declaring class, name).
    fn abstract_left<'s>(&'s self, cid: ClassId, out: &mut Vec<(&'s [u8], &'s [u8])>) {
        let Some(c) = self.classes.get(cid) else { return };
        if !c.is_interface && !c.is_abstract {
            return;
        }
        let mut all: Vec<(&[u8], &[u8])> = Vec::new();
        if c.is_interface {
            all.extend(c.abstract_sigs.iter().map(|m| (&*c.name, &*m.decl.name)));
        } else {
            all.extend(c.abstract_methods.iter().map(|n| (&*c.name, &**n)));
        }
        if let Some(p) = c.parent {
            self.abstract_left(p, &mut all);
        }
        for &i in &c.interfaces {
            self.abstract_left(i, &mut all);
        }
        for (o, n) in all {
            let done = !c.is_interface && self.sig_table(cid, n).is_some_and(|(_, _, abs)| !abs);
            if !done && !out.iter().any(|(_, x)| x.eq_ignore_ascii_case(n)) {
                out.push((o, n));
            }
        }
    }

    /// zend_verify_abstract_class, for what the class inherits (what it declares itself, or takes from a trait, is
    /// refused where the class is lowered: here it only joins the count).
    fn link_abstract(&self, me: &str, name: &[u8], parent: Option<ClassId>, fresh: &[ClassId], own: &[MethodDecl], reqs: &[Box<[u8]>], kind: &str) -> Result<(), String> {
        // An internal class may implement in the engine what its declaration does not show.
        let mut up = parent;
        while let Some(c) = up.and_then(|i| self.classes.get(i)) {
            if internal(c) {
                return Ok(());
            }
            up = c.parent;
        }
        // (cases(), from() and tryFrom() of an enum are the engine's.)
        let has = |n: &[u8]| (kind == "Enum" && [&b"cases"[..], b"from", b"tryfrom"].iter().any(|e| e.eq_ignore_ascii_case(n))) || own.iter().any(|m| m.decl.name.eq_ignore_ascii_case(n)) || parent.and_then(|p| self.sig_table(p, n)).is_some_and(|(_, _, abs)| !abs);
        let mut left: Vec<(&[u8], &[u8])> = Vec::new();
        let mut inherited = Vec::new();
        if let Some(p) = parent {
            self.abstract_left(p, &mut inherited);
        }
        let mut from_ifaces = Vec::new();
        for &i in fresh {
            self.abstract_left(i, &mut from_ifaces);
        }
        from_ifaces.retain(|(o, _)| !o.eq_ignore_ascii_case(b"UnitEnum") && !o.eq_ignore_ascii_case(b"BackedEnum"));
        let mut owed = 0;
        for (o, n) in inherited.iter().copied() {
            if !has(n) && !left.iter().any(|(_, x)| x.eq_ignore_ascii_case(n)) {
                left.push((o, n));
                owed += 1;
            }
        }
        for n in reqs {
            if !has(n) && !left.iter().any(|(_, x)| x.eq_ignore_ascii_case(n)) {
                left.push((name, n));
            }
        }
        for (o, n) in from_ifaces.iter().copied() {
            if !has(n) && !left.iter().any(|(_, x)| x.eq_ignore_ascii_case(n)) {
                left.push((o, n));
                owed += 1;
            }
        }
        if owed == 0 {
            return Ok(());
        }
        let mut list: Vec<String> = left.iter().take(3).map(|(o, n)| format!("{}::{}", shown(o), String::from_utf8_lossy(n))).collect();
        if left.len() > 3 {
            list.push("...".into());
        }
        let (cnt, s) = (left.len(), if left.len() > 1 { "s" } else { "" });
        Err(if kind == "Enum" || name.contains(&0) {
            format!("{kind} {me} must implement {cnt} abstract method{s} ({})", list.join(", "))
        } else {
            format!("{kind} {me} contains {cnt} abstract method{s} and must therefore be declared abstract or implement the remaining method{s} ({})", list.join(", "))
        })
    }
}
