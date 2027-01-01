//! (lot 98) The tentative return types of the internal methods: a method that redeclares one with a return type that
//! does not fit, and without #[\ReturnTypeWillChange], is a Deprecated when its class is LINKED. The prototypes come
//! from a table made from PHP's own reflection (vm/internal_methods.tsv), never from the prelude, whose
//! declarations are not Zend's. A class bound while its unit compiles leaves the notice among the unit's compile
//! notes; any other is followed by a call of the hidden __link_note (vm/link_note.rs) at its declaration.
//! The same walk finds what Zend refuses against an internal prototype (FATALS): final, static, abstract, access
//! level, signature. The first Fatal ends it: only the notes before it are out.

use super::*;
use crate::hir::Stmt;
use mago_syntax::ast::Statement;
use std::cell::RefCell;
use std::collections::HashMap;
use std::sync::LazyLock;

/// The Fatals against an internal prototype; off, only the tentative notes are left.
const FATALS: bool = false;

/// One line of the table: an internal method, in the class that declares it.
pub(super) struct Row {
    name: &'static str,
    flags: &'static str,
    /// T:type (tentative), R:type (real) or "-".
    ret: &'static str,
    /// Tab-separated flags US name US type US default.
    params: &'static str,
}

static TABLE: LazyLock<HashMap<String, Vec<Row>>> = LazyLock::new(|| {
    let mut t: HashMap<String, Vec<Row>> = HashMap::new();
    for l in include_str!("../vm/internal_methods.tsv").lines() {
        let mut f = l.splitn(4, '\t');
        let (Some((class, name)), Some(flags), Some(ret)) = (f.next().and_then(|m| m.split_once("::")), f.next(), f.next()) else { continue };
        t.entry(class.to_lowercase()).or_default().push(Row { name, flags, ret, params: f.next().unwrap_or("") });
    }
    t
});

/// The flags, return type and parameters the table gives method name of class, for Reflection (vm/internal_sigs.rs).
pub(crate) fn table_row(class: &[u8], name: &[u8]) -> Option<(&'static str, &'static str, &'static str)> {
    let rows = TABLE.get(&String::from_utf8_lossy(class).to_lowercase())?;
    rows.iter().find(|r| r.name.as_bytes().eq_ignore_ascii_case(name)).map(|r| (r.flags, r.ret, r.params))
}

fn parse_ty(s: &str) -> Ty {
    if let Some(t) = s.strip_prefix('?') {
        return Ty::Nullable(Box::new(parse_ty(t)));
    }
    if s.contains('|') {
        return Ty::Union(s.split('|').map(parse_ty).collect());
    }
    let s = s.trim_start_matches('(').trim_end_matches(')');
    if s.contains('&') {
        return Ty::Intersection(s.split('&').map(parse_ty).collect());
    }
    match s {
        "self" => Ty::SelfTy,
        "parent" => Ty::ParentTy,
        "static" => Ty::StaticTy,
        "callable" => Ty::Callable,
        "object" => Ty::Object,
        "array" => Ty::Array,
        "iterable" => Ty::Union(vec![Ty::named("Traversable"), Ty::Array]),
        "string" => Ty::Str,
        "int" => Ty::Int,
        "float" => Ty::Float,
        "bool" => Ty::Bool,
        "false" => Ty::False,
        "true" => Ty::True,
        "null" => Ty::Null,
        "void" => Ty::Void,
        "never" => Ty::Never,
        "mixed" => Ty::Mixed,
        n => Ty::named(n),
    }
}

impl Row {
    fn model(&self) -> MethodModel {
        let mut m = lsp::method(self.name);
        m.is_static = self.flags.contains('s');
        if self.flags.contains('P') {
            m.visibility = lsp::Visibility::Protected;
        }
        m.tentative_return = self.ret.starts_with("T:");
        m.ret = self.ret.split_once(':').map(|(_, t)| parse_ty(t));
        for p in self.params.split('\t').filter(|p| !p.is_empty()) {
            let mut f = p.splitn(4, '\u{1f}');
            let (flags, name, ty, default) = (f.next().unwrap_or(""), f.next().unwrap_or(""), f.next().unwrap_or(""), f.next().unwrap_or(""));
            let variadic = flags.contains('v');
            let has_default = flags.contains('o') && !variadic;
            m.params.push(lsp::Param {
                name: name.into(),
                ty: (!ty.is_empty()).then(|| parse_ty(ty)),
                by_ref: flags.contains(['r', 'R']),
                variadic,
                has_default,
                default_literal: has_default.then(|| if flags.contains('D') { default.into() } else { "<default>".into() }),
            });
        }
        m
    }

    /// do_inheritance_check_on_method before the signature, for method cm of class me against this one of class pn.
    fn refuses(&self, pn: &str, cm: &MethodModel, me: &str) -> Option<String> {
        let (n, is) = (&cm.name, |f: char| self.flags.contains(f));
        if is('f') {
            return Some(format!("Cannot override final method {pn}::{n}()"));
        }
        if is('s') != cm.is_static {
            let (to, from) = if cm.is_static { ("non static", "static") } else { ("static", "non static") };
            return Some(format!("Cannot make {to} method {pn}::{n}() {from} in class {me}"));
        }
        if cm.is_abstract && !is('a') {
            return Some(format!("Cannot make non abstract method {pn}::{n}() abstract in class {me}"));
        }
        let (least, word, tail) = if is('P') { (lsp::Visibility::Protected, "protected", " or weaker") } else { (lsp::Visibility::Public, "public", "") };
        (!self.ctor() && (cm.visibility as u8) > (least as u8)).then(|| format!("Access level to {me}::{n}() must be {word} (as in class {pn}){tail}"))
    }

    fn ctor(&self) -> bool {
        self.name.eq_ignore_ascii_case("__construct")
    }
}

/// What PHP's classes extend or implement and the prelude's do not say: a «no» that comes from there is no Fatal.
const UNSAID: &[(&str, &[&str])] = &[
    ("regexiterator", &["filteriterator", "iteratoriterator", "outeriterator"]),
    ("spldoublylinkedlist", &["serializable"]),
    ("splobjectstorage", &["seekableiterator", "serializable"]),
    ("arrayiterator", &["serializable"]),
    ("arrayobject", &["serializable"]),
    ("reflectionattribute", &["reflector"]),
    ("reflectionconstant", &["reflector"]),
    ("simplexmlelement", &["recursiveiterator"]),
    ("throwable", &["stringable"]),
];

/// What one class has to say: the message, the file of the method when it is not the unit's, its line.
pub(super) type Note = (String, Box<[u8]>, Line);

thread_local! {
    /// The notes of the classes lowered and not declared yet, by name and line of the declaration.
    static PENDING: RefCell<Vec<(Box<[u8]>, Line, Vec<Note>)>> = const { RefCell::new(Vec::new()) };
    /// The class died of a link Fatal where its declaration executes: the notes due before it, and the file of the
    /// method at fault when it is not the unit's.
    static DOOMED: RefCell<(Vec<Note>, Box<[u8]>)> = RefCell::default();
}

pub(super) fn doom(notes: Vec<Note>, file: Box<[u8]>) {
    DOOMED.with(|d| d.replace((notes, file)));
}

/// For the VM, which raises them (vm/link_note.rs).
pub(crate) fn take_doomed() -> (Vec<(String, Box<[u8]>, Line)>, Box<[u8]>) {
    DOOMED.with(|d| d.take())
}

/// A lowering starts.
pub(in crate::lower) fn reset() {
    PENDING.with(|p| p.borrow_mut().clear());
    take_doomed();
}

/// An entry of a class's function table: the name, the class that declares it, its line of the table when internal.
type Entry<'a> = (&'a [u8], ClassId, Option<&'static Row>);

impl<'f> Lowerer<'f> {
    fn has_internal(&self, cid: ClassId) -> bool {
        self.classes.get(cid).is_some_and(|c| &*c.file == b"prelude" || c.parent.iter().chain(&c.interfaces).any(|&a| self.has_internal(a)))
    }

    /// The function table of class cid in Zend's order: its own methods, the parent's, the interfaces'.
    fn link_table<'a>(&'a self, cid: ClassId, out: &mut Vec<Entry<'a>>) {
        let Some(c) = self.classes.get(cid) else { return };
        let mut add = |e: Entry<'a>| {
            if !out.iter().any(|o| o.0.eq_ignore_ascii_case(e.0)) {
                out.push(e);
            }
        };
        if &*c.file == b"prelude" {
            for r in TABLE.get(&String::from_utf8_lossy(&c.name).to_lowercase()).into_iter().flatten() {
                add((r.name.as_bytes(), cid, Some(r)));
            }
        } else {
            c.methods.iter().chain(&c.abstract_sigs).for_each(|m| add((&m.decl.name, cid, None)));
            c.abstract_methods.iter().for_each(|n| add((n, cid, None)));
        }
        for &a in c.parent.iter().chain(&c.interfaces) {
            self.link_table(a, out);
        }
    }

    /// What the internal prototypes above class name say of its methods: the notes, and the Fatal that ends them.
    pub(super) fn internal_verdicts(&self, name: &[u8], parent: Option<ClassId>, interfaces: &[ClassId], methods: [&[MethodDecl]; 2], fin: bool) -> (Vec<Note>, Option<Note>) {
        if !parent.iter().chain(interfaces).any(|&a| self.has_internal(a)) || &*self.unit_file() == b"prelude" {
            return (Vec::new(), None);
        }
        self.tentative_notes(name, parent, interfaces, methods, fin)
    }

    /// The class name is linked without error: what its methods owe to the tentative types above them.
    #[allow(clippy::too_many_arguments)]
    pub(super) fn note_tentative(&self, name: &[u8], parent: Option<ClassId>, interfaces: &[ClassId], methods: [&[MethodDecl]; 2], uses: &[&TraitUse], line: Line, notes: Vec<Note>) {
        if !parent.iter().chain(interfaces).any(|&a| self.has_internal(a)) || &*self.unit_file() == b"prelude" {
            return;
        }
        // Bound while the unit compiles (the condition of a compile-time link Fatal, see check_signatures).
        let own = || methods.iter().flat_map(|l| l.iter());
        if self.hoisting && self.deferrable(name) && interfaces.is_empty() && uses.is_empty() && parent.is_some_and(|p| self.sig_early(p)) && !own().any(|m| m.decl.name.eq_ignore_ascii_case(b"__tostring")) {
            let end = own().map(|m| m.decl.end_line).max().unwrap_or(0).max(line);
            notes.into_iter().for_each(|(m, _, l)| dollar_brace::note_compile(end, l, false, m));
            return;
        }
        PENDING.with(|p| {
            let mut p = p.borrow_mut();
            p.retain(|n| n.1 != line || *n.0 != *name);
            if !notes.is_empty() {
                p.push((name.into(), line, notes));
            }
        });
    }

    fn tentative_notes(&self, name: &[u8], parent: Option<ClassId>, interfaces: &[ClassId], methods: [&[MethodDecl]; 2], fin: bool) -> (Vec<Note>, Option<Note>) {
        let more = |out: &mut HashSet<String>, me: &str| {
            for (c, ups) in UNSAID {
                if me == *c || out.contains(*c) {
                    out.extend(ups.iter().map(|u| u.to_string()));
                }
            }
        };
        let scope = |n: &[u8], up: Option<ClassId>| LScope { class: shown(n), parent: up.and_then(|p| self.classes.get(p)).map(|p| shown(&p.name)) };
        let mut mine: HashSet<String> = HashSet::new();
        let mut whole = true;
        for &a in parent.iter().chain(interfaces) {
            whole &= self.classes.get(a).is_some_and(|ac| {
                mine.insert(String::from_utf8_lossy(&ac.name).to_lowercase());
                self.sig_ancestors(a, &mut mine)
            });
        }
        more(&mut mine, "");
        let cs = scope(name, parent);
        let ancestors = |n: &str| -> Option<(String, HashSet<String>)> {
            if n.eq_ignore_ascii_case(&cs.class) {
                return whole.then(|| (cs.class.to_lowercase(), mine.clone()));
            }
            let cid = *self.class_index.get(n.to_ascii_lowercase().as_bytes())?;
            let real = String::from_utf8_lossy(&self.classes.get(cid)?.name).to_lowercase();
            let mut out = HashSet::new();
            let all = self.sig_ancestors(cid, &mut out);
            more(&mut out, &real);
            all.then_some((real, out))
        };
        let mut notes: Vec<Note> = Vec::new();
        let mut fatal: Option<Note> = None;
        let mut judge = |m: &MethodDecl, scope_of: &LScope, own: bool, pc: ClassId, row: &Row| {
            if fatal.is_some() {
                return;
            }
            let Some(mut cm) = m.lsp.as_deref().cloned() else { return };
            cm.name = String::from_utf8_lossy(&m.decl.name).into_owned(); // (a trait's alias)
            let pcd = &self.classes[pc];
            let ps = scope(&pcd.name, pcd.parent);
            let at = |text: String| (text, if *m.decl.file == *self.unit_file() { Box::default() } else { m.decl.file.clone() }, m.decl.line);
            if let Some(text) = row.refuses(&ps.class, &cm, &scope_of.class) {
                fatal = FATALS.then(|| at(text));
                return;
            }
            // (No internal constructor is abstract: none is a prototype.)
            if row.ctor() {
                return;
            }
            let pm = row.model();
            // (In a final class self is as good as static.)
            if let (true, Some(r)) = (fin && own, &cm.ret) {
                let mut as_static = cm.clone();
                as_static.ret = Some(self_to_static(r, &scope_of.class));
                if lsp::wire::check_internal(&as_static, scope_of, &pm, &ps, &ancestors).is_none() {
                    return;
                }
            }
            match lsp::wire::check_internal(&cm, scope_of, &pm, &ps, &ancestors) {
                Some(lsp::wire::Internal::Note(text)) => notes.push(at(text)),
                // (An open verdict nobody can settle raises nothing, and the walk goes on.)
                Some(lsp::wire::Internal::Fatal(text)) if FATALS => {
                    fatal = match text.strip_prefix(lsp::wire::OPEN) {
                        Some(open) => self.open_verdict(name, open).map(at),
                        None => Some(at(text)),
                    };
                }
                _ => {}
            }
        };
        let own = |n: &[u8]| methods.iter().flat_map(|l| l.iter()).find(|m| m.decl.name.eq_ignore_ascii_case(n));
        // (A private method is nobody's prototype; a private final constructor is still final.)
        let judged = |r: &&'static Row| (!r.flags.contains('V') || r.ctor()) && (FATALS || r.ret.starts_with("T:"));
        let mut above: Vec<Entry> = Vec::new();
        if let Some(p) = parent {
            self.link_table(p, &mut above);
        }
        for &(n, pc, row) in &above {
            if let (Some(row), Some(m)) = (row.filter(|r| judged(r)), own(n)) {
                judge(m, &cs, true, pc, row);
            }
        }
        // Each interface named here that the parent does not bring, with its whole table: what two of them share is
        // judged twice, as Zend does. An inherited method answers too, in the name of the class that declares it.
        let mut inherited: HashSet<String> = HashSet::new();
        if let Some(p) = parent {
            self.sig_ancestors(p, &mut inherited);
        }
        for &i in interfaces {
            if self.classes.get(i).is_none_or(|ic| inherited.contains(&String::from_utf8_lossy(&ic.name).to_lowercase())) {
                continue;
            }
            let mut table: Vec<Entry> = Vec::new();
            self.link_table(i, &mut table);
            for (n, pc, row) in table {
                let Some(row) = row.filter(|r| judged(r)) else { continue };
                if let Some(m) = own(n) {
                    judge(m, &cs, true, pc, row);
                } else if let Some((c, m, _)) = parent.and_then(|p| self.sig_table(p, n)) {
                    judge(m, &scope(&self.classes[c].name, self.classes[c].parent), false, pc, row);
                }
            }
        }
        (notes, fatal)
    }

    /// __link_note(once, message, file, line, …): the notes waiting for the class name declared at line.
    fn link_call(name: &[u8], line: Line, once: bool) -> Option<Expr> {
        let notes = PENDING.with(|p| {
            let mut p = p.borrow_mut();
            let at = p.iter().position(|n| n.1 == line && *n.0 == *name)?;
            Some(p.swap_remove(at).2)
        })?;
        let text = |b: &[u8]| Expr { line, kind: ExprKind::Str(b.into()) };
        let mut args = vec![text(if once { name } else { b"" })];
        for (m, file, l) in notes {
            args.extend([text(m.as_bytes()), text(&file), Expr { line, kind: ExprKind::Int(l as i64) }]);
        }
        Some(Expr { line, kind: ExprKind::Call { name: b"__link_note"[..].into(), fallback: None, args, named: Vec::new() } })
    }

    /// The statement s has been lowered: when it declares a class with notes, they follow it.
    pub(in crate::lower) fn link_notes(&self, s: &Statement, out: &mut Vec<Stmt>) {
        if PENDING.with(|p| p.borrow().is_empty()) {
            return;
        }
        let (name, kw) = match s {
            Statement::Class(c) => (c.name.value, c.class.span),
            Statement::Interface(i) => (i.name.value, i.interface.span),
            Statement::Enum(e) => (e.name.value, e.r#enum.span),
            _ => return,
        };
        let line = self.line_of(kw);
        if let Some(call) = Self::link_call(&join_ns(&self.cur_namespace, name), line, false) {
            out.push(Stmt { line, kind: crate::hir::StmtKind::Expr(call) });
        }
    }

    /// An anonymous class is linked the first time its new executes: the notes come before it, once.
    pub(in crate::lower) fn link_anon(&self, name: Box<[u8]>, args: Vec<Expr>, named: Vec<(Box<[u8]>, Expr)>, line: Line) -> ExprKind {
        let call = Self::link_call(&name, line, true);
        let new = ExprKind::New { class: crate::hir::ClassRef::Named(name), args, named };
        match call {
            Some(call) => ExprKind::Coalesce(Box::new(call), Box::new(Expr { line, kind: new })),
            None => new,
        }
    }
}
