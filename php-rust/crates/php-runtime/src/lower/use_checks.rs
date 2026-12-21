//! S-195 lot 24 — imports against the names a file declares (zend_compile_use, zend_compile_class_decl,
//! zend_begin_func_decl, zend_compile_const_decl): an alias already taken by a declaration or by another import, and
//! a class, function or constant declared under a name the namespace imports from elsewhere.

use super::*;

/// The three import tables of Zend: classes, functions, constants.
const TYPES: [&str; 3] = ["", " function", " const"];

/// Classes and functions are looked up case-insensitively, constants as written.
fn key(kind: usize, name: &[u8]) -> Vec<u8> {
    if kind == 2 { name.to_vec() } else { name.to_ascii_lowercase() }
}

impl<'ast, 'arena> Checker<'ast, 'arena> {
    /// The name in the current namespace: as Zend keys the symbols a file declares, and as written.
    fn in_ns(&self, kind: usize, name: &[u8]) -> (Vec<u8>, Vec<u8>) {
        let (mut k, mut shown) = (self.s.ns.to_ascii_lowercase(), self.s.ns.to_vec());
        if !k.is_empty() { k.push(b'\\'); shown.push(b'\\'); }
        k.extend(key(kind, name));
        shown.extend_from_slice(name);
        (k, shown)
    }

    fn import(&mut self, kind: usize, old: Vec<u8>, alias: Option<&[u8]>, off: u32) {
        let new = alias.map_or_else(|| old.rsplit(|b| *b == b'\\').next().unwrap_or(&old).to_vec(), <[u8]>::to_vec);
        let (seen, _) = self.in_ns(kind, &new);
        let lookup = key(kind, &new);
        let declared = self.seen.iter().any(|(k, n)| *k == kind && *n == seen) && !old.eq_ignore_ascii_case(&seen);
        if declared || self.imports[kind].iter().any(|(k, _)| *k == lookup) {
            return self.fail(format!("Cannot use{} {} as {} because the name is already in use", TYPES[kind], lossy(&old), lossy(&new)), off);
        }
        self.imports[kind].push((lookup, old));
    }

    fn declares(&mut self, kind: usize, name: &[u8], off: u32) {
        let (full, shown) = self.in_ns(kind, name);
        let lookup = key(kind, name);
        if let Some((_, old)) = self.imports[kind].iter().find(|(k, _)| *k == lookup) {
            let same = if kind == 2 { *old == shown } else { old.eq_ignore_ascii_case(&full) };
            if !same {
                let shown = lossy(&shown).into_owned();
                return self.fail(match kind {
                    0 => format!("Cannot redeclare class {shown} (previously declared as local import)"),
                    1 => format!("Cannot redeclare function {shown}() (previously declared as local import)"),
                    _ => format!("Cannot declare const {shown} because the name is already in use"),
                }, off);
            }
        }
        self.seen.push((kind, full));
    }

    pub(super) fn symbols(&mut self, node: Node<'ast, 'arena>) {
        let strip = |v: &[u8]| v.strip_prefix(b"\\").unwrap_or(v).to_vec();
        let kind_of = |t: &UseType<'_>| match t { UseType::Function(_) => 1, UseType::Const(_) => 2 };
        match node {
            // (the end of a namespace resets the imports and the symbols seen)
            Node::Namespace(_) => { for table in &mut self.imports { table.clear(); } self.seen.clear(); }
            Node::Use(u) => {
                let off = u.r#use.span.start.offset;
                let under = |ns: &Identifier<'_>, item: &UseItem<'_>| { let mut n = strip(ns.value()); n.push(b'\\'); n.extend(strip(item.name.value())); n };
                match &u.items {
                    UseItems::Sequence(s) => for i in s.items.iter() { self.import(0, strip(i.name.value()), i.alias.as_ref().map(|a| a.identifier.value), off); },
                    UseItems::TypedSequence(s) => for i in s.items.iter() { self.import(kind_of(&s.r#type), strip(i.name.value()), i.alias.as_ref().map(|a| a.identifier.value), off); },
                    UseItems::TypedList(l) => for i in l.items.iter() { self.import(kind_of(&l.r#type), under(&l.namespace, i), i.alias.as_ref().map(|a| a.identifier.value), off); },
                    UseItems::MixedList(l) => for i in l.items.iter() {
                        self.import(i.r#type.as_ref().map_or(0, kind_of), under(&l.namespace, &i.item), i.item.alias.as_ref().map(|a| a.identifier.value), off);
                    },
                }
            }
            Node::Class(c) => self.declares(0, c.name.value, c.class.span.start.offset),
            Node::Interface(i) => self.declares(0, i.name.value, i.interface.span.start.offset),
            Node::Trait(t) => self.declares(0, t.name.value, t.r#trait.span.start.offset),
            Node::Enum(e) => self.declares(0, e.name.value, e.r#enum.span.start.offset),
            Node::Function(f) => self.declares(1, f.name.value, f.function.span.start.offset),
            Node::Constant(c) => {
                let off = c.r#const.span.start.offset;
                for item in c.items.iter() {
                    let name = item.name.value;
                    if [&b"true"[..], b"false", b"null"].iter().any(|s| name.eq_ignore_ascii_case(s)) {
                        return self.fail(format!("Cannot redeclare constant '{}'", lossy(name)), off);
                    }
                    self.declares(2, name, off);
                }
            }
            _ => {}
        }
    }
}
