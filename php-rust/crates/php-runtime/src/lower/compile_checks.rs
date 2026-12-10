//! Compile-time Fatals that Zend raises while compiling a unit (S-195, form 88).
//!
//! One walk over the mago AST, before lowering: reserved class names, writes to
//! $this, member and class modifiers, the rules of zend_begin_method_decl,
//! break/continue outside a loop, yield outside a function, return against the
//! declared return type. Messages and their order follow zend_compile.c; an
//! error the Zend PARSER throws (modifier lists) wins over a compile one.

use mago_span::HasSpan;
use mago_syntax::ast::*;

#[derive(Clone, Copy, PartialEq)]
enum Kind { Class, Abstract, Anon, Interface, Trait, Enum }

#[derive(Clone, Copy, PartialEq)]
enum Target { Method, Property, Constant, Cpp }

#[derive(Clone, Copy)]
struct Scope<'ast, 'arena> {
    ns: &'arena [u8],
    class: Option<(Kind, &'arena [u8])>,
    in_fn: bool,
    loops: u64,
    ret: Option<&'ast Hint<'arena>>,
    body: Option<Node<'ast, 'arena>>,
}

struct Checker<'ast, 'arena> {
    s: Scope<'ast, 'arena>,
    parse: Option<(String, u32)>,
    compile: Option<(String, u32)>,
}

const PUB: u32 = 1; const PROT: u32 = 2; const PRIV: u32 = 4; const PPP: u32 = 7;
const STATIC: u32 = 8; const FINAL: u32 = 16; const ABSTRACT: u32 = 32; const READONLY: u32 = 64;
const PUB_SET: u32 = 128; const PROT_SET: u32 = 256; const PRIV_SET: u32 = 512; const PPP_SET: u32 = 896;

fn bit(m: &Modifier<'_>) -> (u32, &'static str) {
    match m {
        Modifier::Static(_) => (STATIC, "static"),
        Modifier::Final(_) => (FINAL, "final"),
        Modifier::Abstract(_) => (ABSTRACT, "abstract"),
        Modifier::Readonly(_) => (READONLY, "readonly"),
        Modifier::Public(_) => (PUB, "public"),
        Modifier::PublicSet(_) => (PUB_SET, "public(set)"),
        Modifier::Protected(_) => (PROT, "protected"),
        Modifier::ProtectedSet(_) => (PROT_SET, "protected(set)"),
        Modifier::Private(_) => (PRIV, "private"),
        Modifier::PrivateSet(_) => (PRIV_SET, "private(set)"),
    }
}

fn allowed(target: Target) -> u32 {
    match target {
        Target::Method => PPP | ABSTRACT | FINAL | STATIC,
        Target::Property => PPP | PPP_SET | READONLY | ABSTRACT | FINAL | STATIC,
        Target::Constant => PPP | FINAL,
        Target::Cpp => PPP | PPP_SET | READONLY | FINAL,
    }
}

fn lossy(b: &[u8]) -> std::borrow::Cow<'_, str> { String::from_utf8_lossy(b) }

fn is_this(e: &Expression<'_>) -> bool {
    matches!(e, Expression::Variable(Variable::Direct(v)) if v.name == b"$this")
}

/// True when 'node' holds a yield that belongs to the function it is the body of.
fn has_yield(node: Node<'_, '_>) -> bool {
    match node {
        Node::Yield(_) => return true,
        Node::Function(_) | Node::Closure(_) | Node::ArrowFunction(_) | Node::Method(_) => return false,
        Node::Class(_) | Node::AnonymousClass(_) | Node::Interface(_) | Node::Trait(_) | Node::Enum(_) => return false,
        _ => {}
    }
    let mut found = false;
    node.visit_children(|c| found = found || has_yield(c));
    found
}

/// The truth of a literal, as zend_is_true sees the folded constant.
fn truth(e: &Expression<'_>) -> Option<bool> {
    match e {
        Expression::Parenthesized(p) => truth(p.expression),
        Expression::Literal(Literal::True(_)) => Some(true),
        Expression::Literal(Literal::False(_) | Literal::Null(_)) => Some(false),
        Expression::Literal(Literal::Integer(i)) => Some(i.value != Some(0)),
        Expression::Literal(Literal::Float(f)) => Some(f.value.0 != 0.0),
        Expression::Literal(Literal::String(s)) => s.value.map(|v| !v.is_empty() && v != b"0"),
        _ => None,
    }
}

fn nullable(h: &Hint<'_>) -> bool {
    match h {
        Hint::Nullable(_) | Hint::Null(_) | Hint::Mixed(_) => true,
        Hint::Union(u) => nullable(u.left) || nullable(u.right),
        Hint::Parenthesized(p) => nullable(p.hint),
        _ => false,
    }
}

const RESERVED: [&[u8]; 15] = [
    b"bool", b"false", b"float", b"int", b"null", b"parent", b"self", b"static", b"string", b"true",
    b"void", b"never", b"iterable", b"object", b"mixed",
];

impl<'ast, 'arena> Checker<'ast, 'arena> {
    fn fail(&mut self, message: String, off: u32) {
        if self.compile.is_none() { self.compile = Some((message, off)); }
    }

    fn fail_parse(&mut self, message: String, off: u32) {
        if self.parse.is_none() { self.parse = Some((format!("\u{1}{message}"), off)); }
    }

    /// zend_modifier_list_to_flags over a member's modifier list.
    fn member_mods<'m>(&mut self, mods: impl Iterator<Item = &'m Modifier<'arena>>, target: Target) where 'arena: 'm {
        let mut flags = 0u32;
        for m in mods {
            let (new, name) = bit(m);
            let off = m.span().start.offset;
            if allowed(target) & new == 0 {
                let member = match target { Target::Method => "method", Target::Property => "property", Target::Constant => "class constant", Target::Cpp => "parameter" };
                return self.fail_parse(format!("Cannot use the {name} modifier on a {member}"), off);
            }
            let both = flags | new;
            if (flags & PPP != 0 && new & PPP != 0) || (flags & PPP_SET != 0 && new & PPP_SET != 0) {
                return self.fail_parse("Multiple access type modifiers are not allowed".into(), off);
            }
            if both & ABSTRACT != 0 && both & FINAL != 0 && target != Target::Cpp && target != Target::Constant {
                let member = if target == Target::Method { "method" } else { "property" };
                return self.fail_parse(format!("Cannot use the final modifier on an abstract {member}"), off);
            }
            if flags & new != 0 {
                return self.fail_parse(format!("Multiple {name} modifiers are not allowed"), off);
            }
            flags = both;
        }
    }

    /// zend_add_class_modifier / zend_add_anonymous_class_modifier.
    fn class_mods<'m>(&mut self, mods: impl Iterator<Item = &'m Modifier<'arena>>, anon: bool) where 'arena: 'm {
        let mut flags = 0u32;
        for m in mods {
            let (new, name) = bit(m);
            let off = m.span().start.offset;
            if anon && new & (ABSTRACT | FINAL) != 0 {
                return self.fail_parse(format!("Cannot use the {name} modifier on an anonymous class"), off);
            }
            if flags & new != 0 {
                return self.fail_parse(format!("Multiple {name} modifiers are not allowed"), off);
            }
            flags |= new;
            if flags & ABSTRACT != 0 && flags & FINAL != 0 {
                return self.fail_parse("Cannot use the final modifier on an abstract class".into(), off);
            }
        }
    }

    fn declared(&mut self, name: &LocalIdentifier<'arena>, what: &str) {
        // 'static' is a syntax error in Zend, not this Fatal: left alone.
        if !name.value.eq_ignore_ascii_case(b"static") && RESERVED.iter().any(|r| name.value.eq_ignore_ascii_case(r)) {
            self.fail(format!("Cannot use \"{}\" as {what} as it is reserved", lossy(name.value)), name.span.start.offset);
        }
    }

    fn named<'m>(&mut self, names: impl Iterator<Item = &'m Identifier<'arena>>, what: &str) where 'arena: 'm {
        for id in names {
            let Identifier::Local(l) = id else { continue };
            if [&b"self"[..], b"parent", b"static"].iter().any(|r| l.value.eq_ignore_ascii_case(r)) {
                self.fail(format!("Cannot use \"{}\" as {what} name, as it is reserved", lossy(l.value)), l.span.start.offset);
            }
        }
    }

    /// A write target: $this itself, or a list() / [] pattern holding it.
    fn target(&mut self, e: &Expression<'arena>) {
        match e {
            _ if is_this(e) => self.fail("Cannot re-assign $this".into(), e.span().start.offset),
            Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)) => self.target(u.operand),
            Expression::Array(a) => self.elements(a.elements.iter()),
            Expression::List(l) => self.elements(l.elements.iter()),
            Expression::LegacyArray(a) => self.elements(a.elements.iter()),
            _ => {}
        }
    }

    fn elements<'m>(&mut self, els: impl Iterator<Item = &'m ArrayElement<'arena>>) where 'arena: 'm {
        for el in els {
            match el {
                ArrayElement::KeyValue(kv) => self.target(kv.value),
                ArrayElement::Value(v) => self.target(v.value),
                _ => {}
            }
        }
    }

    fn class_name(&self, kind: Kind, name: &[u8]) -> String {
        if kind == Kind::Anon || self.s.ns.is_empty() {
            lossy(name).into_owned()
        } else {
            format!("{}\\{}", lossy(self.s.ns), lossy(name))
        }
    }

    /// zend_begin_method_decl.
    fn method(&mut self, m: &Method<'arena>) {
        let Some((kind, cname)) = self.s.class else { return };
        let flags = m.modifiers.iter().fold(0u32, |f, x| f | bit(x).0);
        let has_body = matches!(m.body, MethodBody::Concrete(_));
        let class = self.class_name(kind, cname);
        let name = lossy(m.name.value);
        let off = m.function.span.start.offset;
        let iface = kind == Kind::Interface;
        if flags & ABSTRACT != 0 && kind != Kind::Abstract && kind != Kind::Trait {
            return self.fail(match kind {
                Kind::Anon => format!("Anonymous class method {name}() must not be abstract"),
                Kind::Enum => format!("Enum method {class}::{name}() must not be abstract"),
                Kind::Interface => format!("Interface method {class}::{name}() must not be abstract"),
                _ => format!("Class {class} declares abstract method {name}() and must therefore be declared abstract"),
            }, off);
        }
        if iface && flags & (PRIV | PROT) != 0 {
            return self.fail(format!("Access type for interface method {class}::{name}() must be public"), off);
        }
        if iface && flags & FINAL != 0 {
            return self.fail(format!("Interface method {class}::{name}() must not be final"), off);
        }
        let what = if iface { "Interface" } else { "Abstract" };
        if iface || flags & ABSTRACT != 0 {
            if flags & PRIV != 0 && kind != Kind::Trait {
                return self.fail(format!("{what} function {class}::{name}() cannot be declared private"), off);
            }
            if has_body {
                return self.fail(format!("{what} function {class}::{name}() cannot contain body"), off);
            }
        } else if !has_body {
            self.fail(format!("Non-abstract method {class}::{name}() must contain body"), off);
        }
    }

    /// zend_compile_break_continue.
    fn jump(&mut self, kw: &str, level: Option<&Expression<'arena>>, off: u32) {
        let mut level = level;
        while let Some(Expression::Parenthesized(p)) = level { level = Some(p.expression); }
        let depth = match level {
            None => 1,
            Some(Expression::Literal(Literal::Integer(i))) if i.value.is_some_and(|v| v >= 1) => i.value.unwrap_or(1),
            Some(Expression::Literal(_)) => return self.fail(format!("'{kw}' operator accepts only positive integers"), off),
            Some(_) => return self.fail(format!("'{kw}' operator with non-integer operand is no longer supported"), off),
        };
        if self.s.loops == 0 {
            self.fail(format!("'{kw}' not in the 'loop' or 'switch' context"), off);
        } else if depth > self.s.loops {
            self.fail(format!("Cannot '{kw}' {depth} level{}", if depth == 1 { "" } else { "s" }), off);
        }
    }

    /// zend_emit_return_type_check, for an explicit return.
    fn returns(&mut self, value: Option<&Expression<'arena>>, off: u32) {
        let Some(hint) = self.s.ret else { return };
        if self.s.body.is_some_and(has_yield) { return; }
        let what = if self.s.class.is_some() { "method" } else { "function" };
        let null = matches!(value, Some(Expression::Literal(Literal::Null(_))));
        match (hint, value) {
            (Hint::Void(_), Some(_)) if null => self.fail(format!("A void {what} must not return a value (did you mean \"return;\" instead of \"return null;\"?)"), off),
            (Hint::Void(_), Some(_)) => self.fail(format!("A void {what} must not return a value"), off),
            (Hint::Void(_), None) => {}
            (Hint::Never(_), _) => self.fail(format!("A never-returning {what} must not return"), off),
            (_, None) if nullable(hint) => self.fail(format!("A {what} with return type must return a value (did you mean \"return null;\" instead of \"return;\"?)"), off),
            (_, None) => self.fail(format!("A {what} with return type must return a value"), off),
            _ => {}
        }
    }

    fn enter(&mut self, ret: Option<&'ast FunctionLikeReturnTypeHint<'arena>>, body: Node<'ast, 'arena>) {
        self.s.in_fn = true;
        self.s.loops = 0;
        self.s.ret = ret.map(|r| &r.hint);
        self.s.body = Some(body);
    }

    fn walk(&mut self, node: Node<'ast, 'arena>) {
        let saved = self.s;
        let off = node.span().start.offset;
        match node {
            Node::Namespace(n) => self.s.ns = n.name.as_ref().map_or(&b""[..], |i| i.value()),
            Node::Class(c) => {
                self.class_mods(c.modifiers.iter(), false);
                self.declared(&c.name, "a class name");
                if let Some(e) = &c.extends { self.named(e.types.iter(), "class"); }
                if let Some(i) = &c.implements { self.named(i.types.iter(), "interface"); }
                let kind = if c.modifiers.iter().any(|m| matches!(m, Modifier::Abstract(_))) { Kind::Abstract } else { Kind::Class };
                self.s.class = Some((kind, c.name.value));
            }
            Node::AnonymousClass(c) => {
                self.class_mods(c.modifiers.iter(), true);
                if let Some(e) = &c.extends { self.named(e.types.iter(), "class"); }
                if let Some(i) = &c.implements { self.named(i.types.iter(), "interface"); }
                self.s.class = Some((Kind::Anon, b"class@anonymous"));
            }
            Node::Interface(i) => {
                self.declared(&i.name, "an interface name");
                if let Some(e) = &i.extends { self.named(e.types.iter(), "interface"); }
                self.s.class = Some((Kind::Interface, i.name.value));
            }
            Node::Trait(t) => {
                self.declared(&t.name, "a trait name");
                self.s.class = Some((Kind::Trait, t.name.value));
            }
            Node::Enum(e) => {
                self.declared(&e.name, "an enum name");
                if let Some(i) = &e.implements { self.named(i.types.iter(), "interface"); }
                self.s.class = Some((Kind::Enum, e.name.value));
            }
            Node::TraitUse(t) => self.named(t.trait_names.iter(), "trait"),
            // mago reads a lone modifier keyword after 'as' as the alias name.
            Node::TraitUseAdaptation(TraitUseAdaptation::Alias(a)) => match (&a.visibility, a.alias.as_ref().map(|i| i.value)) {
                (Some(Modifier::Static(_)), _) | (None, Some(b"static")) => self.fail("Cannot use \"static\" as method modifier in trait alias".into(), off),
                (Some(Modifier::Abstract(_)), _) | (None, Some(b"abstract")) => self.fail("Cannot use \"abstract\" as method modifier in trait alias".into(), off),
                (Some(Modifier::Readonly(_)), _) | (None, Some(b"readonly")) => self.fail_parse("Cannot use the readonly modifier on a method".into(), off),
                _ => {}
            },
            Node::Method(m) => {
                self.member_mods(m.modifiers.iter(), Target::Method);
                self.method(m);
                self.enter(m.return_type_hint.as_ref(), Node::MethodBody(&m.body));
            }
            Node::Function(f) => {
                self.s.class = None;
                self.enter(f.return_type_hint.as_ref(), Node::Block(&f.body));
            }
            Node::Closure(c) => self.enter(c.return_type_hint.as_ref(), Node::Block(&c.body)),
            Node::ArrowFunction(a) => {
                self.enter(a.return_type_hint.as_ref(), Node::Expression(a.expression));
                self.returns(Some(a.expression), a.expression.span().start.offset);
            }
            Node::FunctionLikeParameter(p) => {
                self.member_mods(p.modifiers.iter(), Target::Cpp);
                if p.variable.name == b"$this" { self.fail("Cannot use $this as parameter".into(), off); }
            }
            Node::PlainProperty(p) => {
                self.member_mods(p.modifiers.iter(), Target::Property);
                if p.modifiers.iter().any(|m| matches!(m, Modifier::Abstract(_))) {
                    self.fail("Only hooked properties may be declared abstract".into(), off);
                }
            }
            Node::HookedProperty(p) => self.member_mods(p.modifiers.iter(), Target::Property),
            Node::ClassLikeConstant(c) => self.member_mods(c.modifiers.iter(), Target::Constant),
            Node::Assignment(a) if matches!(a.operator, AssignmentOperator::Assign(_)) => self.target(a.lhs),
            Node::Foreach(f) => {
                match &f.target {
                    ForeachTarget::Value(v) => self.target(v.value),
                    ForeachTarget::KeyValue(kv) => { self.target(kv.value); self.target(kv.key); }
                }
                self.s.loops += 1;
            }
            Node::While(_) | Node::DoWhile(_) | Node::For(_) | Node::Switch(_) => self.s.loops += 1,
            Node::TryCatchClause(c) if c.variable.as_ref().is_some_and(|v| v.name == b"$this") => self.fail("Cannot re-assign $this".into(), off),
            Node::Global(g) => {
                if g.variables.iter().any(|v| matches!(v, Variable::Direct(d) if d.name == b"$this")) {
                    self.fail("Cannot use $this as global variable".into(), off);
                }
            }
            Node::StaticAbstractItem(i) if i.variable.name == b"$this" => self.fail("Cannot use $this as static variable".into(), off),
            Node::StaticConcreteItem(i) if i.variable.name == b"$this" => self.fail("Cannot use $this as static variable".into(), off),
            Node::Unset(u) if u.values.iter().any(|e| is_this(e)) => self.fail("Cannot unset $this".into(), off),
            Node::ClosureUseClauseVariable(v) if v.variable.name == b"$this" => self.fail("Cannot use $this as lexical variable".into(), off),
            Node::Break(b) => self.jump("break", b.level, off),
            Node::Continue(c) => self.jump("continue", c.level, off),
            Node::Yield(_) if !self.s.in_fn => self.fail("The \"yield\" expression can only be used inside a function".into(), off),
            Node::Return(r) => self.returns(r.value, off),
            _ => {}
        }
        // zend_compile_short_circuiting: a constant left side that decides
        // the result leaves the right side uncompiled, errors included.
        if let Node::Binary(b) = node {
            let and = matches!(b.operator, BinaryOperator::And(_) | BinaryOperator::LowAnd(_));
            let or = matches!(b.operator, BinaryOperator::Or(_) | BinaryOperator::LowOr(_));
            if truth(b.lhs).is_some_and(|t| (and && !t) || (or && t)) {
                self.s = saved;
                return;
            }
        }
        node.visit_children(|c| self.walk(c));
        // A namespace statement without braces scopes what follows it: mago
        // nests those statements under it, so restoring is right in both forms.
        self.s = saved;
    }
}

/// The first compile-time Fatal of the unit, as (message, byte offset).
pub(super) fn check<'ast, 'arena>(program: &'ast Program<'arena>) -> Option<(String, u32)> {
    let s = Scope { ns: b"", class: None, in_fn: false, loops: 0, ret: None, body: None };
    let mut c = Checker { s, parse: None, compile: None };
    c.walk(Node::Program(program));
    c.parse.or(c.compile)
}
