//! S-195 lot 24 — the internal attributes judged while compiling (zend_compile_attributes and the validators of
//! zend_attributes.c): where each may be applied, that none is repeated, and what #[\Attribute],
//! #[\AllowDynamicProperties], #[\Deprecated] and #[\NoDiscard] refuse. Only a name this pass can resolve to an
//! internal attribute is judged; #[\DelayedTargetValidation] leaves target and validator errors to run time.

use super::*;

const CLASS: u32 = 1;
const FUNCTION: u32 = 2;
const METHOD: u32 = 4;
const PROPERTY: u32 = 8;
const CLASS_CONST: u32 = 16;
const PARAMETER: u32 = 32;
const CONSTANT: u32 = 64;
const ALL: u32 = 127;

/// Zend's target names, in the order of its "allowed targets" list.
const TARGETS: [(u32, &str); 7] = [(CLASS, "class"), (FUNCTION, "function"), (METHOD, "method"), (PROPERTY, "property"), (CLASS_CONST, "class constant"), (PARAMETER, "parameter"), (CONSTANT, "constant")];

/// The internal attributes and where each may be applied; none is repeatable.
const INTERNAL: [(&str, u32); 8] = [
    ("Attribute", CLASS), ("AllowDynamicProperties", CLASS), ("ReturnTypeWillChange", METHOD), ("SensitiveParameter", PARAMETER),
    ("Override", METHOD | PROPERTY), ("Deprecated", CLASS | FUNCTION | METHOD | CLASS_CONST | CONSTANT), ("NoDiscard", FUNCTION | METHOD),
    ("DelayedTargetValidation", ALL),
];

impl<'ast, 'arena> Checker<'ast, 'arena> {
    /// The internal attribute a written name resolves to, when this pass can tell.
    fn internal(&self, id: &Identifier<'arena>) -> Option<(&'static str, u32)> {
        let find = |name: &[u8]| INTERNAL.iter().find(|(n, _)| n.as_bytes().eq_ignore_ascii_case(name)).copied();
        match id {
            Identifier::FullyQualified(f) => find(f.value.strip_prefix(b"\\").unwrap_or(f.value)),
            Identifier::Local(l) if self.opaque => { let _ = l; None }
            Identifier::Local(l) => match self.uses.iter().rev().find(|(alias, _)| alias.eq_ignore_ascii_case(l.value)) {
                Some((_, full)) => find(full),
                None if self.s.ns.is_empty() => find(l.value),
                None => None,
            },
            _ => None,
        }
    }

    pub(super) fn attributes(&mut self, node: Node<'ast, 'arena>) {
        let (lists, target, off) = match node {
            Node::Class(c) => (&c.attribute_lists, CLASS, c.class.span.start.offset),
            Node::AnonymousClass(c) => (&c.attribute_lists, CLASS, c.class.span.start.offset),
            Node::Interface(i) => (&i.attribute_lists, CLASS, i.interface.span.start.offset),
            Node::Trait(t) => (&t.attribute_lists, CLASS, t.r#trait.span.start.offset),
            Node::Enum(e) => (&e.attribute_lists, CLASS, e.r#enum.span.start.offset),
            Node::Function(f) => (&f.attribute_lists, FUNCTION, f.function.span.start.offset),
            Node::Closure(c) => (&c.attribute_lists, FUNCTION, c.function.span.start.offset),
            Node::ArrowFunction(a) => (&a.attribute_lists, FUNCTION, a.r#fn.span.start.offset),
            Node::Method(m) => (&m.attribute_lists, METHOD, m.function.span.start.offset),
            Node::PropertyHook(h) => (&h.attribute_lists, METHOD, h.name.span.start.offset),
            Node::PlainProperty(p) => (&p.attribute_lists, PROPERTY, p.items.iter().next().map_or(0, |i| i.span().start.offset)),
            Node::HookedProperty(p) => (&p.attribute_lists, PROPERTY, p.item.span().start.offset),
            Node::ClassLikeConstant(c) => (&c.attribute_lists, CLASS_CONST, c.r#const.span.start.offset),
            Node::EnumCase(c) => (&c.attribute_lists, CLASS_CONST, c.case.span.start.offset),
            Node::FunctionLikeParameter(p) => (&p.attribute_lists, PARAMETER, p.variable.span.start.offset),
            Node::Constant(c) => (&c.attribute_lists, CONSTANT, c.r#const.span.start.offset),
            _ => return,
        };
        if lists.is_empty() { return; }
        // A named argument given twice (any attribute).
        for a in lists.iter().flat_map(|l| l.attributes.iter()) {
            let mut names: Vec<&[u8]> = Vec::new();
            for arg in a.argument_list.iter().flat_map(|l| l.arguments.iter()) {
                let Argument::Named(n) = arg else { continue };
                if names.contains(&n.name.value) { return self.fail(format!("Duplicate named parameter ${}", lossy(n.name.value)), off); }
                names.push(n.name.value);
            }
        }
        let found: Vec<(&'static str, u32)> = lists.iter().flat_map(|l| l.attributes.iter()).filter_map(|a| self.internal(&a.name)).collect();
        let delayed = found.iter().any(|(n, _)| *n == "DelayedTargetValidation");
        // A promoted constructor parameter is a property too.
        let promoted = matches!(node, Node::FunctionLikeParameter(p) if !p.modifiers.is_empty());
        for (ix, (name, allowed)) in found.iter().enumerate() {
            if !delayed && allowed & target == 0 && !(promoted && allowed & PROPERTY != 0) {
                let label = TARGETS.iter().find(|(bit, _)| *bit == target).map_or("", |t| t.1);
                let list: Vec<&str> = TARGETS.iter().filter(|(bit, _)| allowed & bit != 0).map(|t| t.1).collect();
                return self.fail(format!("Attribute \"{name}\" cannot target {label} (allowed targets: {})", list.join(", ")), off);
            }
            if found.iter().enumerate().any(|(other, (n, _))| other != ix && n == name) {
                return self.fail(format!("Attribute \"{name}\" must not be repeated"), off);
            }
        }
        if delayed { return; }
        let has = |n: &str| found.iter().any(|(name, _)| *name == n);
        // The class-like as the validators name it.
        let class = match node {
            Node::Class(c) => {
                let (ro, abs) = (c.modifiers.iter().any(|m| matches!(m, Modifier::Readonly(_))), c.modifiers.iter().any(|m| matches!(m, Modifier::Abstract(_))));
                Some((if abs { "abstract class" } else { "class" }, ro, self.class_name(Kind::Class, c.name.value)))
            }
            Node::AnonymousClass(c) => Some(("class", c.modifiers.iter().any(|m| matches!(m, Modifier::Readonly(_))), "class@anonymous".to_string())),
            Node::Interface(i) => Some(("interface", false, self.class_name(Kind::Interface, i.name.value))),
            Node::Trait(t) => Some(("trait", false, self.class_name(Kind::Trait, t.name.value))),
            Node::Enum(e) => Some(("enum", false, self.class_name(Kind::Enum, e.name.value))),
            _ => None,
        };
        if let Some((kind, readonly, name)) = class {
            if has("Attribute") && kind != "class" {
                return self.fail(format!("Cannot apply #[\\Attribute] to {kind} {name}"), off);
            }
            if has("AllowDynamicProperties") {
                match kind {
                    "trait" | "interface" | "enum" => return self.fail(format!("Cannot apply #[\\AllowDynamicProperties] to {kind} {name}"), off),
                    _ if readonly => return self.fail(format!("Cannot apply #[\\AllowDynamicProperties] to readonly class {name}"), off),
                    _ => {}
                }
            }
            if has("Deprecated") && kind != "trait" {
                let kind = if kind == "abstract class" { "class" } else { kind };
                return self.fail(format!("Cannot apply #[\\Deprecated] to {kind} {name}"), off);
            }
        }
        if !has("NoDiscard") { return; }
        let (ret, what) = match node {
            Node::Function(f) => (f.return_type_hint.as_ref(), "function"),
            Node::Closure(c) => (c.return_type_hint.as_ref(), "function"),
            Node::ArrowFunction(a) => (a.return_type_hint.as_ref(), "function"),
            Node::Method(m) => {
                if [&b"__construct"[..], b"__clone"].iter().any(|n| m.name.value.eq_ignore_ascii_case(n)) {
                    let Some((kind, class)) = self.s.class else { return };
                    return self.fail(format!("Method {}::{} cannot be #[\\NoDiscard]", self.class_name(kind, class), lossy(m.name.value)), off);
                }
                (m.return_type_hint.as_ref(), "method")
            }
            _ => return,
        };
        match ret.map(|r| &r.hint) {
            Some(Hint::Void(_)) => self.fail(format!("A void {what} does not return a value, but #[\\NoDiscard] requires a return value"), off),
            Some(Hint::Never(_)) => self.fail(format!("A never returning {what} does not return a value, but #[\\NoDiscard] requires a return value"), off),
            _ => {}
        }
    }
}
