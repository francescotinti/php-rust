//! S-195 — inheritance signature compatibility (`zend_do_perform_implementation_check`): «Declaration of B::m(…)
//! must be compatible with A::m(…)». The signature is modelled from the AST when the method is lowered (the HIR
//! hints are lossy: DNF, `parent`, `mixed`), kept on the `MethodDecl`, and judged by `lsp_check::wire` when the
//! class is linked. Prototypes come from the parent chain and from the interfaces; an engine (prelude) method is
//! never a party (its PHP signature is not Zend's arginfo): absent, not wrong.

use super::*;
use crate::hir::{ClassId, MethodDecl};
use crate::lsp_check::{self as lsp, MethodModel, Scope as LScope, Ty};
use mago_syntax::ast::{Expression, Hint, Method, MethodBody, TraitUse};
use std::collections::HashSet;
use std::rc::Rc;

#[path = "inherit_checks.rs"]
mod inherit_checks;
pub(in crate::lower) use inherit_checks::LinkMore;
#[path = "tentative_return.rs"]
mod tentative_return;
pub(in crate::lower) use tentative_return::reset as tentative_reset;
pub(crate) use tentative_return::{table_row, take_doomed};

fn ty_of(lo: &Lowerer, h: &Hint) -> Option<Ty> {
    fn union(lo: &Lowerer, h: &Hint, out: &mut Vec<Ty>) -> Option<()> {
        match h {
            Hint::Union(u) => {
                union(lo, u.left, out)?;
                union(lo, u.right, out)
            }
            Hint::Parenthesized(p) => union(lo, p.hint, out),
            o => {
                out.push(ty_of(lo, o)?);
                Some(())
            }
        }
    }
    fn inter(lo: &Lowerer, h: &Hint, out: &mut Vec<Ty>) -> Option<()> {
        match h {
            Hint::Intersection(i) => {
                inter(lo, i.left, out)?;
                inter(lo, i.right, out)
            }
            Hint::Parenthesized(p) => inter(lo, p.hint, out),
            o => {
                out.push(ty_of(lo, o)?);
                Some(())
            }
        }
    }
    Some(match h {
        Hint::Integer(_) => Ty::Int,
        Hint::Float(_) => Ty::Float,
        Hint::String(_) => Ty::Str,
        Hint::Bool(_) => Ty::Bool,
        Hint::Array(_) => Ty::Array,
        Hint::Callable(_) => Ty::Callable,
        Hint::Object(_) => Ty::Object,
        // (Zend spells `iterable` as the union it is.)
        Hint::Iterable(_) => Ty::Union(vec![Ty::named("Traversable"), Ty::Array]),
        Hint::Static(_) => Ty::StaticTy,
        Hint::Self_(_) => Ty::SelfTy,
        Hint::Parent(_) => Ty::ParentTy,
        Hint::Null(_) => Ty::Null,
        Hint::Mixed(_) => Ty::Mixed,
        Hint::Void(_) => Ty::Void,
        Hint::Never(_) => Ty::Never,
        Hint::True(_) => Ty::True,
        Hint::False(_) => Ty::False,
        Hint::Identifier(id) => {
            if is_reserved_type_name(bare_last_segment(id)) {
                return None;
            }
            Ty::Named(String::from_utf8_lossy(&lo.resolve_class(id)).into_owned())
        }
        Hint::Nullable(n) => Ty::Nullable(Box::new(ty_of(lo, n.hint)?)),
        Hint::Parenthesized(p) => ty_of(lo, p.hint)?,
        Hint::Union(_) => {
            let mut m = Vec::new();
            union(lo, h, &mut m)?;
            Ty::Union(m)
        }
        Hint::Intersection(_) => {
            let mut m = Vec::new();
            inter(lo, h, &mut m)?;
            Ty::Intersection(m)
        }
    })
}

fn has_null(t: &Ty) -> bool {
    match t {
        Ty::Null | Ty::Mixed | Ty::Nullable(_) => true,
        Ty::Union(m) => m.iter().any(has_null),
        _ => false,
    }
}

/// A default value as `zend_get_function_declaration` prints it.
fn default_repr(e: &Expr, me: Option<&[u8]>) -> String {
    fn lit(e: &Expr) -> bool {
        match &e.kind {
            ExprKind::Null | ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_) => true,
            ExprKind::Array(el) => el.iter().all(|x| !x.by_ref && lit(&x.value) && x.key.as_ref().is_none_or(lit)),
            _ => false,
        }
    }
    match &e.kind {
        ExprKind::Null => "null".into(),
        ExprKind::Bool(b) => b.to_string(),
        ExprKind::Int(i) => i.to_string(),
        ExprKind::Float(f) => format!("{:.13e}", f).parse::<f64>().map(|r| r.to_string()).unwrap_or_else(|_| f.to_string()),
        ExprKind::Str(s) => {
            let cut = String::from_utf8_lossy(&s[..s.len().min(10)]).into_owned();
            format!("'{cut}{}'", if s.len() > 10 { "..." } else { "" })
        }
        ExprKind::Unary(crate::hir::UnOp::Neg, x) if matches!(x.kind, ExprKind::Int(_) | ExprKind::Float(_)) => format!("-{}", default_repr(x, me)),
        ExprKind::Array(el) if el.is_empty() => "[]".into(),
        ExprKind::Array(_) if lit(e) => "[...]".into(),
        ExprKind::Const { name, .. } => String::from_utf8_lossy(name).into_owned(),
        // `X::class` is a string at compile time (`self::class` too, outside a trait).
        ExprKind::ClassConst { class: crate::hir::ClassRef::Named(n), name } if name.eq_ignore_ascii_case(b"class") => default_repr(&Expr { kind: ExprKind::Str(n.clone()), line: e.line }, me),
        ExprKind::ClassConst { class: crate::hir::ClassRef::SelfClass, name } if name.eq_ignore_ascii_case(b"class") && me.is_some() => default_repr(&Expr { kind: ExprKind::Str(me.unwrap_or_default().into()), line: e.line }, me),
        ExprKind::ClassConst { class, name } => {
            let c = match class {
                crate::hir::ClassRef::Named(n) => String::from_utf8_lossy(n).into_owned(),
                crate::hir::ClassRef::SelfClass => "self".into(),
                crate::hir::ClassRef::Parent => "parent".into(),
                crate::hir::ClassRef::Static => "static".into(),
                crate::hir::ClassRef::Dynamic(_) => return "<expression>".into(),
            };
            format!("{c}::{}", String::from_utf8_lossy(name))
        }
        _ => "<expression>".into(),
    }
}

fn self_to_static(t: &Ty, me: &str) -> Ty {
    match t {
        Ty::SelfTy => Ty::StaticTy,
        Ty::Named(n) if n.eq_ignore_ascii_case(me) => Ty::StaticTy,
        Ty::Nullable(i) => Ty::Nullable(Box::new(self_to_static(i, me))),
        Ty::Union(m) => Ty::Union(m.iter().map(|i| self_to_static(i, me)).collect()),
        o => o.clone(),
    }
}

fn shown(name: &[u8]) -> String {
    // (An anonymous class is named `class@anonymous\0…`: Zend prints up to the NUL.)
    String::from_utf8_lossy(name.split(|b| *b == 0).next().unwrap_or(name)).into_owned()
}

impl<'f> Lowerer<'f> {
    /// The declared signature of a method being lowered. `None` = never judged.
    pub(in crate::lower) fn sig_model(&self, method: &Method, params: &[Param], slots: &[Box<[u8]>], vis: Visibility, is_static: bool, is_final: bool) -> Option<Rc<MethodModel>> {
        if &*self.unit_file() == b"prelude" {
            return None;
        }
        let mut m = lsp::method(&String::from_utf8_lossy(method.name.value));
        m.visibility = match vis {
            Visibility::Public => lsp::Visibility::Public,
            Visibility::Protected => lsp::Visibility::Protected,
            Visibility::Private => lsp::Visibility::Private,
        };
        m.is_static = is_static;
        m.is_final = is_final;
        m.is_abstract = matches!(method.body, MethodBody::Abstract(_));
        m.by_ref_return = method.ampersand.is_some();
        m.rtwc = method.attribute_lists.iter().flat_map(|l| l.attributes.iter()).any(|a| self.resolve_class(&a.name).eq_ignore_ascii_case(b"returntypewillchange"));
        m.ret = match &method.return_type_hint {
            Some(r) => Some(ty_of(self, &r.hint)?),
            // Zend's implicit `: string`.
            None => method.name.value.eq_ignore_ascii_case(b"__tostring").then_some(Ty::Str),
        };
        for (p, ast) in params.iter().zip(method.parameter_list.parameters.iter()) {
            let mut ty = match &ast.hint {
                Some(h) => Some(ty_of(self, h)?),
                None => None,
            };
            // `T $x = null` is `?T $x = null`.
            if matches!(p.default.as_ref().map(|e| &e.kind), Some(ExprKind::Null)) {
                ty = ty.map(|t| if has_null(&t) { t } else { Ty::Nullable(Box::new(t)) });
            }
            m.params.push(lsp::Param {
                name: String::from_utf8_lossy(slots.get(p.slot as usize)?).into_owned(),
                ty,
                by_ref: p.by_ref,
                variadic: p.variadic,
                has_default: p.default.is_some(),
                default_literal: p.default.as_ref().map(|e| match ast.default_value.as_ref().map(|d| d.value) {
                    // A constant keeps its name (the lowering may have folded an engine one), as the namespace sees it.
                    Some(Expression::ConstantAccess(c)) if !matches!(e.kind, ExprKind::Null | ExprKind::Bool(_)) => {
                        String::from_utf8_lossy(&self.resolve_const_fetch(&c.name).0).into_owned()
                    }
                    _ => default_repr(e, self.cur_class.as_deref().filter(|_| self.cur_trait.is_none())),
                }),
            });
        }
        // An optional parameter before a required one is required (Zend drops its default).
        if let Some(last) = m.params.iter().rposition(|p| !p.has_default && !p.variadic) {
            for p in &mut m.params[..last] {
                p.has_default = false;
                p.default_literal = None;
            }
        }
        Some(Rc::new(m))
    }

    /// The entry `name` of the function table of class `cid`: its own declaration, else the parent's, else an
    /// interface's. The flag says «declared abstract» (an interface method, an `abstract` one).
    fn sig_table(&self, cid: ClassId, name: &[u8]) -> Option<(ClassId, &MethodDecl, bool)> {
        let c = self.classes.get(cid)?;
        let same = |m: &&MethodDecl| m.decl.name.eq_ignore_ascii_case(name);
        if let Some(m) = c.methods.iter().find(same) {
            return Some((cid, m, false));
        }
        if let Some(m) = c.abstract_sigs.iter().find(same) {
            return Some((cid, m, true));
        }
        self.sig_above(c.parent, &c.interfaces, name)
    }

    fn sig_above(&self, parent: Option<ClassId>, interfaces: &[ClassId], name: &[u8]) -> Option<(ClassId, &MethodDecl, bool)> {
        parent.and_then(|p| self.sig_table(p, name)).or_else(|| interfaces.iter().find_map(|&i| self.sig_table(i, name)))
    }

    /// Everything class `cid` extends or implements, transitively, lowercased; `false` when part of it is not lowered.
    fn sig_ancestors(&self, cid: ClassId, out: &mut HashSet<String>) -> bool {
        let Some(c) = self.classes.get(cid) else { return false };
        let mut whole = true;
        if c.is_enum {
            out.insert("unitenum".into());
            if c.enum_backing.is_some() {
                out.insert("backedenum".into());
            }
        }
        if c.methods.iter().chain(&c.abstract_sigs).any(|m| m.decl.name.eq_ignore_ascii_case(b"__tostring")) {
            out.insert("stringable".into());
        }
        for &a in c.parent.iter().chain(&c.interfaces) {
            match self.classes.get(a) {
                Some(ac) => {
                    if out.insert(String::from_utf8_lossy(&ac.name).to_lowercase()) {
                        whole &= self.sig_ancestors(a, out);
                    }
                }
                None => whole = false,
            }
        }
        whole
    }

    /// The methods class `name` declares (its own, the ones its traits bring, its abstract signatures) against
    /// their prototypes. A prototype that is private, or whose class is not lowered yet, raises nothing.
    pub(in crate::lower) fn check_signatures(&self, name: &[u8], parent: Option<ClassId>, interfaces: &[ClassId], methods: [&[MethodDecl]; 2], uses: &[&TraitUse], fin: bool, more: LinkMore) -> Result<(), LowerError> {
        // (lot 98) The internal prototypes speak when the methods are judged, after the properties and the constants.
        let (notes, inner) = self.internal_verdicts(name, parent, interfaces, methods, fin);
        let (inner, at_file) = inner.map_or((None, Box::default()), |(m, f, l)| (Some((m, l)), f));
        let mut judged = false;
        let mut found = self.link_judge(name, parent, interfaces, methods, uses, fin, &more, inner.as_ref(), &mut judged).err();
        if found.as_ref().is_some_and(|(m, _)| m.strip_prefix(lsp::wire::OPEN).is_some_and(|o| self.open_verdict(name, o).is_none())) {
            (found, judged) = (inner, true);
        }
        let linked = |notes| {
            self.note_tentative(name, parent, interfaces, methods, uses, more.6, notes);
            Ok(())
        };
        let Some((message, line)) = found else { return linked(notes) };
        if let Some(open) = message.strip_prefix(lsp::wire::OPEN) {
            // Zend autoloads what it could not resolve when the declaration executes, and judges again there.
            let Some(message) = self.open_verdict(name, open) else { return linked(notes) };
            if self.deferrable(name) {
                return Err(LowerError::UndefinedClass { name: name.into(), kind: MissingSym::Class, line });
            }
            return Err(LowerError::Fatal { message, line });
        }
        // Zend links at compile time only a class with no interface and no trait whose parent is already linked;
        // any other is linked when its declaration executes, and that is where the error belongs: the first
        // lowering defers the declaration, the re-lowering at that point raises.
        if !(self.hoisting && interfaces.is_empty() && uses.is_empty() && parent.is_some_and(|p| self.sig_early(p))) && self.deferrable(name) {
            return Err(LowerError::UndefinedClass { name: name.into(), kind: MissingSym::Class, line });
        }
        // Linked when the class is compiled: what compiling its body deprecated is already out.
        let end = methods.iter().flat_map(|l| l.iter()).map(|m| m.decl.end_line).max().unwrap_or(0);
        dollar_brace::fatal_horizon(end + 1);
        if judged && self.deferrable(name) {
            notes.into_iter().for_each(|(m, _, l)| dollar_brace::note_compile(end, l, false, m));
        } else if judged {
            tentative_return::doom(notes, at_file);
        }
        Err(LowerError::Fatal { message, line })
    }

    /// An open verdict (`name\x03…\x03message`) with only the classes nobody declared, or nothing when there is
    /// none: a class that is known but not whole is not Zend's «not available».
    fn open_verdict(&self, me: &[u8], open: &str) -> Option<String> {
        let (names, message) = open.rsplit_once(lsp::wire::OPEN)?;
        if &*self.unit_file() == b"prelude" || (!self.deferrable(me) && lsp::wire::is_silent()) {
            return None;
        }
        let all: Vec<&str> = names.split(lsp::wire::OPEN).collect();
        let missing: Vec<&str> = all.iter().copied().filter(|n| !n.is_empty() && !n.as_bytes().eq_ignore_ascii_case(me) && !self.class_index.contains_key(n.to_ascii_lowercase().as_bytes())).collect();
        let first = missing.first().filter(|_| !all.iter().any(|n| lsp::wire::absent(n)))?;
        let message = match message.rsplit_once(", because class ") {
            Some((head, _)) => format!("{head}, because class {first} is not available"),
            None => message.to_string(),
        };
        Some(format!("{}{}{}{message}", lsp::wire::OPEN, missing.join("\u{3}"), lsp::wire::OPEN))
    }

    fn sig_early(&self, cid: ClassId) -> bool {
        let Some(c) = self.classes.get(cid) else { return false };
        c.file != self.unit_file()
            || (!self.conditional_classes.contains(&cid) && c.interfaces.is_empty() && c.uses_traits.is_empty() && c.parent.is_none_or(|p| self.sig_early(p)))
    }

    fn sig_judge(&self, name: &[u8], parent: Option<ClassId>, interfaces: &[ClassId], methods: [&[MethodDecl]; 2], uses: &[&TraitUse], fin: bool) -> Result<(), (String, Line)> {
        if !methods.iter().flat_map(|l| l.iter()).any(|m| m.lsp.is_some()) && uses.is_empty() {
            return Ok(());
        }
        let me = shown(name);
        let pname = |c: Option<ClassId>| c.and_then(|p| self.classes.get(p)).map(|p| shown(&p.name));
        let cs = LScope { class: me.clone(), parent: pname(parent) };
        // The class graph: the class being linked is not in the table yet.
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
        if methods.iter().flat_map(|l| l.iter()).any(|m| m.decl.name.eq_ignore_ascii_case(b"__tostring")) {
            mine.insert("stringable".into());
        }
        let ancestors = |n: &str| -> Option<(String, HashSet<String>)> {
            if n.eq_ignore_ascii_case(&me) {
                return mine_whole.then(|| (me.to_lowercase(), mine.clone()));
            }
            // (The index knows a class by its aliases too.)
            let cid = *self.class_index.get(n.to_ascii_lowercase().as_bytes())?;
            let real = String::from_utf8_lossy(&self.classes.get(cid)?.name).to_lowercase();
            let mut out = HashSet::new();
            self.sig_ancestors(cid, &mut out).then_some((real, out))
        };
        // In a final class `self` (or the class's own name) is as good as `static`.
        let pair = |own: bool, who: &str, cm: &MethodModel, scope: &LScope, pshown: &str, pmodel: &MethodModel, ps: &LScope| -> Result<(), String> {
            if let (true, Some(r)) = (fin && own, &cm.ret) {
                let mut as_static = cm.clone();
                as_static.ret = Some(self_to_static(r, &me));
                if lsp::wire::check_pair(who, &as_static, scope, pshown, pmodel, ps, &ancestors).is_ok() {
                    return Ok(());
                }
            }
            lsp::wire::check_pair(who, cm, scope, pshown, pmodel, ps, &ancestors)
        };
        // An abstract method of a used trait is a prototype for the method the class ends up with — its own, another
        // trait's, an inherited one — whatever its visibility. `self` in the trait is the using class.
        for tn in uses.iter().flat_map(|u| u.trait_names.iter()) {
            let Some(lt) = self.traits.get(&self.resolve_class(tn).to_ascii_lowercase()) else { continue };
            for pmodel in &lt.abstract_lsp {
                let n = pmodel.name.as_bytes();
                let (who, scope, m) = match methods[0].iter().find(|m| m.decl.name.eq_ignore_ascii_case(n)) {
                    Some(m) => (String::new(), cs.clone(), m),
                    None => match parent.and_then(|p| self.sig_table(p, n)) {
                        Some((pc, m, false)) => {
                            let pcd = &self.classes[pc];
                            (shown(&pcd.name), LScope { class: shown(&pcd.name), parent: pname(pcd.parent) }, m)
                        }
                        _ => continue,
                    },
                };
                let Some(cm) = &m.lsp else { continue };
                if cm.is_static != pmodel.is_static {
                    continue;
                }
                let own = who.is_empty();
                pair(own, if own { &me } else { &who }, cm, &scope, &shown(&lt.name), pmodel, &cs).map_err(|message| (message, m.decl.line))?;
            }
        }
        let judge = |m: &MethodDecl, cm: &MethodModel, (pc, pm, _): (ClassId, &MethodDecl, bool)| -> Result<(), (String, Line)> {
            let Some(pmodel) = &pm.lsp else { return Ok(()) };
            // Other families (static/non-static, access level, private prototypes) are not this check's.
            if pmodel.visibility == lsp::Visibility::Private || pmodel.is_static != cm.is_static || (cm.visibility as u8) > (pmodel.visibility as u8) {
                return Ok(());
            }
            let pcd = &self.classes[pc];
            let ps = LScope { class: shown(&pcd.name), parent: pname(pcd.parent) };
            pair(true, &me, cm, &cs, &ps.class, pmodel, &ps).map_err(|message| (message, m.decl.line))
        };
        // What the parent chain already implements is the parent's business.
        let mut inherited: HashSet<String> = HashSet::new();
        if let Some(p) = parent {
            self.sig_ancestors(p, &mut inherited);
        }
        let mut ifaces: Vec<ClassId> = Vec::new();
        let mut queue: Vec<ClassId> = interfaces.iter().rev().copied().collect();
        while let Some(i) = queue.pop() {
            let Some(ic) = self.classes.get(i) else { continue };
            if ifaces.contains(&i) || inherited.contains(&String::from_utf8_lossy(&ic.name).to_lowercase()) {
                continue;
            }
            ifaces.push(i);
            queue.extend(ic.interfaces.iter().rev().copied());
        }
        for m in methods.iter().flat_map(|l| l.iter()) {
            let Some(cm) = &m.lsp else { continue };
            let n = &m.decl.name;
            if let Some(mut proto) = parent.and_then(|p| self.sig_table(p, n)) {
                let mut judged = true;
                if n.eq_ignore_ascii_case(b"__construct") {
                    // A constructor answers only to an abstract prototype (an interface's, an `abstract` one),
                    // which a concrete constructor in between does not hide.
                    while !proto.2 {
                        let c = &self.classes[proto.0];
                        match self.sig_above(c.parent, &c.interfaces, n) {
                            Some(up) => proto = up,
                            None => {
                                judged = false;
                                break;
                            }
                        }
                    }
                }
                if judged {
                    judge(m, cm, proto)?;
                }
            }
            for &i in &ifaces {
                if let Some(im) = self.classes[i].abstract_sigs.iter().find(|x| x.decl.name.eq_ignore_ascii_case(n)) {
                    judge(m, cm, (i, im, true))?;
                }
            }
        }
        Ok(())
    }
}
