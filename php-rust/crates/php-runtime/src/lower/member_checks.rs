//! S-195 lot 24 — what a class-like may not declare (zend_compile_class_const_decl, zend_begin_method_decl,
//! zend_compile_prop_decl): a member declared twice, a constant called `class`, a private final constant, a property
//! less visible than its set visibility, and a class-like declared inside another.

use super::*;

impl<'ast, 'arena> Checker<'ast, 'arena> {
    /// The modifiers of a property: its visibility must not be weaker than its set visibility.
    fn weaker<'m>(mods: impl Iterator<Item = &'m Modifier<'arena>>) -> bool where 'arena: 'm {
        let flags = mods.fold(0u32, |f, m| f | bit(m).0);
        let read = if flags & PRIV != 0 { 0 } else if flags & PROT != 0 { 1 } else { 2 };
        let set = if flags & PRIV_SET != 0 { 0 } else if flags & PROT_SET != 0 { 1 } else if flags & PUB_SET != 0 { 2 } else { return false };
        set > read
    }

    fn members(&mut self, kind: Kind, name: &'arena [u8], members: &Sequence<'arena, ClassLikeMember<'arena>>, off: u32) {
        if self.s.class.is_some() && kind != Kind::Anon {
            return self.fail("Class declarations may not be nested".into(), off);
        }
        let class = self.class_name(kind, name);
        let (mut methods, mut props, mut consts): (Vec<Vec<u8>>, Vec<&[u8]>, Vec<&[u8]>) = (Vec::new(), Vec::new(), Vec::new());
        let weak = |class: &str, v: &[u8]| format!("Visibility of property {class}::{} must not be weaker than set visibility", lossy(v));
        for m in members.iter() {
            match m {
                ClassLikeMember::Method(f) => {
                    let lower = f.name.value.to_ascii_lowercase();
                    if methods.contains(&lower) {
                        return self.later(format!("Cannot redeclare {class}::{}()", lossy(f.name.value)), f.function.span.start.offset);
                    }
                    methods.push(lower);
                    if !f.name.value.eq_ignore_ascii_case(b"__construct") { continue; }
                    let mut own: Vec<&[u8]> = Vec::new();
                    for p in f.parameter_list.parameters.iter().filter(|p| !p.modifiers.is_empty()) {
                        let at = p.variable.span.start.offset;
                        if own.contains(&p.variable.name) { continue; } // (Zend: "Redefinition of parameter", decl_checks)
                        own.push(p.variable.name);
                        if props.contains(&p.variable.name) { return self.later(format!("Cannot redeclare {class}::{}", lossy(p.variable.name)), at); }
                        props.push(p.variable.name);
                        if Self::weaker(p.modifiers.iter()) { return self.later(weak(&class, p.variable.name), at); }
                    }
                }
                ClassLikeMember::Property(p) => {
                    let (mods, items): (_, Vec<&PropertyItem<'arena>>) = match p {
                        Property::Plain(p) => (&p.modifiers, p.items.iter().collect()),
                        Property::Hooked(p) => (&p.modifiers, vec![&p.item]),
                    };
                    // (Zend dates both at the declaration, not at the name.)
                    let at = mods.iter().next().map_or_else(|| p.span().start.offset, |m| m.span().start.offset);
                    for item in items {
                        let v = item.variable();
                        if props.contains(&v.name) { return self.later(format!("Cannot redeclare {class}::{}", lossy(v.name)), at); }
                        props.push(v.name);
                        if Self::weaker(mods.iter()) { return self.later(weak(&class, v.name), at); }
                    }
                }
                ClassLikeMember::Constant(c) => {
                    let flags = c.modifiers.iter().fold(0u32, |f, m| f | bit(m).0);
                    for item in c.items.iter() {
                        let (n, at) = (item.name.value, item.name.span.start.offset);
                        if n.eq_ignore_ascii_case(b"class") {
                            return self.later("A class constant must not be called 'class'; it is reserved for class name fetching".into(), at);
                        }
                        if flags & PRIV != 0 && flags & FINAL != 0 {
                            return self.later(format!("Private constant {class}::{} cannot be final as it is not visible to other classes", lossy(n)), at);
                        }
                        if consts.contains(&n) { return self.later(format!("Cannot redefine class constant {class}::{}", lossy(n)), at); }
                        consts.push(n);
                    }
                }
                ClassLikeMember::EnumCase(c) => {
                    let id = match &c.item { EnumCaseItem::Unit(u) => &u.name, EnumCaseItem::Backed(b) => &b.name };
                    if id.value.eq_ignore_ascii_case(b"class") {
                        return self.later("A class constant must not be called 'class'; it is reserved for class name fetching".into(), id.span.start.offset);
                    }
                    if consts.contains(&id.value) { return self.later(format!("Cannot redefine class constant {class}::{}", lossy(id.value)), id.span.start.offset); }
                    consts.push(id.value);
                }
                _ => {}
            }
        }
    }

    pub(super) fn class_likes(&mut self, node: Node<'ast, 'arena>) {
        match node {
            Node::Class(c) => self.members(Kind::Class, c.name.value, &c.members, c.class.span.start.offset),
            Node::AnonymousClass(c) => self.members(Kind::Anon, b"class@anonymous", &c.members, c.class.span.start.offset),
            Node::Interface(i) => self.members(Kind::Interface, i.name.value, &i.members, i.interface.span.start.offset),
            Node::Trait(t) => self.members(Kind::Trait, t.name.value, &t.members, t.r#trait.span.start.offset),
            Node::Enum(e) => self.members(Kind::Enum, e.name.value, &e.members, e.r#enum.span.start.offset),
            // The trait names of the adaptations (Zend dates them at the `use`).
            Node::TraitUse(t) => {
                let TraitUseSpecification::Concrete(spec) = &t.specification else { return };
                let mut names: Vec<&Identifier<'arena>> = Vec::new();
                for a in spec.adaptations.iter() {
                    match a {
                        TraitUseAdaptation::Precedence(p) => { names.push(&p.method_reference.trait_name); names.extend(p.trait_names.iter()); }
                        TraitUseAdaptation::Alias(a) => if let TraitUseMethodReference::Absolute(r) = &a.method_reference { names.push(&r.trait_name); },
                    }
                }
                for id in names {
                    let Identifier::Local(l) = id else { continue };
                    if [&b"self"[..], b"parent", b"static"].iter().any(|r| l.value.eq_ignore_ascii_case(r)) {
                        return self.fail(format!("Cannot use \"{}\" as trait name, as it is reserved", lossy(l.value)), t.r#use.span.start.offset);
                    }
                }
            }
            _ => {}
        }
    }
}
