//! Compile-time Fatals that Zend raises while compiling a unit (S-195, form 88).
//!
//! One walk over the mago AST, before lowering: reserved class names, writes to
//! $this, member and class modifiers, the rules of zend_begin_method_decl,
//! break/continue outside a loop, yield outside a function, return against the
//! declared return type, write contexts (calls, nullsafe chains, temporaries,
//! list() patterns, isset), self/parent/static where the scope is known, constant expressions. Messages and their order follow zend_compile.c; an
//! error the Zend PARSER throws (modifier lists) wins over a compile one.

use mago_span::HasSpan;
use mago_syntax::ast::*;

#[path = "type_checks.rs"]
mod type_checks;
#[path = "magic_checks.rs"]
mod magic_checks;
#[path = "decl_checks.rs"]
mod decl_checks;
#[path = "attr_checks.rs"]
mod attr_checks;
#[path = "stmt_checks.rs"]
mod stmt_checks;
#[path = "member_checks.rs"]
mod member_checks;
#[path = "use_checks.rs"]
mod use_checks;
#[path = "hook_checks.rs"]
mod hook_checks;
#[path = "syntax_checks.rs"]
mod syntax_checks;
#[path = "fold_checks.rs"]
mod fold_checks;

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
    /// Inside a closure or arrow function (it can be rebound: no known scope).
    closure: bool,
    /// The current class-like has a parent class.
    parent: bool,
    /// The class it extends, as written (type_checks: `parent` in a declared type).
    ext: Option<&'ast Identifier<'arena>>,
    /// Inside a constant expression (constant, default value, enum case).
    constexpr: bool,
    /// Where Zend reports the constant expressions of the current declaration.
    decl: u32,
    /// Inside a declared type already judged as a whole (type_checks).
    typed: bool,
    /// The enclosing function keyword, and where the error of the type being declared is dated.
    fn_at: u32,
    type_at: Option<u32>,
    /// The enclosing class is `readonly`: every property of it is.
    ro: bool,
    /// The enclosing function returns by reference; inside a `namespace { }` block (stmt_checks).
    by_ref: bool,
    braced: bool,
    /// The method and the parameter list being declared (decl_checks).
    /// The hooked property being declared and, inside one of its hooks, the hook (hook_checks).
    prop: Option<&'arena [u8]>,
    hook: Option<(&'arena [u8], &'arena [u8])>,
    method: Option<&'ast Method<'arena>>,
    params: Option<&'ast FunctionLikeParameterList<'arena>>,
}

#[derive(Clone, Copy, PartialEq)]
enum Mode { Write, Ref, Unset }

/// Calls zend_try_compile_special_func always compiles inline: no IS_VAR result.
const SPECIAL: [&[u8]; 24] = [
    b"strlen", b"is_null", b"is_bool", b"is_long", b"is_int", b"is_integer", b"is_float", b"is_double",
    b"is_string", b"is_array", b"is_object", b"is_resource", b"is_scalar", b"boolval", b"intval",
    b"floatval", b"doubleval", b"strval", b"gettype", b"func_num_args", b"func_get_args", b"get_called_class",
    b"count", b"sizeof",
];
const BUILTIN: &str = "Cannot use result of built-in function in write context";

/// A class reference Zend folds to a constant that is not a string (zend_compile_class_ref).
fn illegal_class(e: &Expression<'_>) -> bool {
    match e {
        Expression::Parenthesized(p) => illegal_class(p.expression),
        Expression::Literal(Literal::Integer(_) | Literal::Float(_) | Literal::Null(_) | Literal::True(_) | Literal::False(_)) => true,
        Expression::UnaryPrefix(u) => matches!(u.operator, UnaryPrefixOperator::Negation(_) | UnaryPrefixOperator::Plus(_)) && matches!(u.operand, Expression::Literal(Literal::Integer(_) | Literal::Float(_))),
        Expression::Array(Array { elements, .. }) | Expression::LegacyArray(LegacyArray { elements, .. }) => elements.is_empty(),
        _ => false,
    }
}

/// A method name Zend folds to a constant that is not a string.
fn nonstring_name(m: &ClassLikeMemberSelector<'_>) -> bool {
    matches!(m, ClassLikeMemberSelector::Expression(x) if matches!(x.expression, Expression::Literal(Literal::Integer(_) | Literal::Float(_) | Literal::Null(_) | Literal::True(_) | Literal::False(_))))
}

struct Checker<'ast, 'arena> {
    /// Start offsets of nodes judged where they were met: the [] / list()
    /// expressions that are assignment patterns, the parent of a hook call.
    lists: Vec<u32>,
    s: Scope<'ast, 'arena>,
    parse: Option<(String, u32)>,
    compile: Option<(String, u32)>,
    /// The source of the unit (syntax_checks reads what the AST does not keep).
    src: &'ast [u8],
    /// The class imports met so far (alias, full name); opaque: one of them was not read.
    uses: Vec<(Vec<u8>, Vec<u8>)>,
    opaque: bool,
    /// Where the declares that open the script start (stmt_checks).
    lead: Vec<u32>,
    /// The form of the namespace declarations met so far: braces or not.
    ns_braced: Option<bool>,
    pending: Vec<(u32, String)>,
    /// The import tables of the current namespace and the symbols the file has declared (use_checks).
    imports: [Vec<(Vec<u8>, Vec<u8>)>; 3],
    seen: Vec<(usize, Vec<u8>)>,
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

/// What Zend may fold to a string before it looks at a class position.
fn foldable(e: &Expression<'_>) -> bool {
    match e {
        Expression::Parenthesized(p) => foldable(p.expression),
        e => matches!(e, Expression::Literal(_) | Expression::ConstantAccess(_) | Expression::MagicConstant(_) | Expression::Access(Access::ClassConstant(_))),
    }
}

/// A literal that is not a string where a class is expected (`[]::{A}`, `(1)::A`): Zend folds it and refuses it by itself.
fn lit_non_string(e: &Expression<'_>) -> bool {
    match e {
        Expression::Parenthesized(p) => lit_non_string(p.expression),
        Expression::Array(Array { elements, .. }) | Expression::LegacyArray(LegacyArray { elements, .. }) => elements.iter().all(|el| matches!(el, ArrayElement::Value(v) if matches!(v.value, Expression::Literal(_)))),
        Expression::Literal(l) => !matches!(l, Literal::String(_)),
        _ => false,
    }
}

/// (an array literal before `::class` keeps the "(expression)::class" wording; a scalar one is an illegal name there too)
fn scalar_lit(e: &Expression<'_>) -> bool {
    match e {
        Expression::Parenthesized(p) => scalar_lit(p.expression),
        e => matches!(e, Expression::Literal(Literal::Integer(_) | Literal::Float(_))), // (numbers only: null and booleans keep the wording too)
    }
}

fn is_null(e: &Expression<'_>) -> bool {
    match e {
        Expression::Parenthesized(p) => is_null(p.expression),
        e => matches!(e, Expression::Literal(Literal::Null(_))),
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

    /// An error found ahead of where Zend meets it: raised when the walk gets there, so that an earlier one wins.
    fn later(&mut self, message: String, off: u32) { self.pending.push((off, message)); }

    fn due(&mut self, off: u32) {
        while let Some(ix) = self.pending.iter().position(|(at, _)| *at <= off) {
            let (at, message) = self.pending.remove(ix);
            self.fail(message, at);
        }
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

    /// zend_ensure_valid_class_fetch_type, where zend_is_scope_known().
    fn class_ref(&mut self, which: &str, off: u32) {
        let known = !self.s.closure && match self.s.class { None => self.s.in_fn, Some((kind, _)) => kind != Kind::Trait };
        if known && self.s.class.is_none() {
            self.fail(format!("Cannot use \"{which}\" when no class scope is active"), off);
        } else if known && which == "parent" && !self.s.parent {
            self.fail("Cannot use \"parent\" when current class scope has no parent".into(), off);
        }
    }

    /// '\self' and friends: a reserved name cannot be fully qualified.
    fn qualified(&mut self, id: &Identifier<'arena>) {
        let Identifier::FullyQualified(q) = id else { return };
        if [&b"\\self"[..], b"\\parent", b"\\static"].iter().any(|r| q.value.eq_ignore_ascii_case(r)) {
            self.fail(format!("'{}' is an invalid class name", lossy(q.value)), q.span.start.offset);
        }
    }

    /// self, parent and static before '::' in a constant expression.
    fn const_class(&mut self, c: &ClassConstantAccess<'arena>, off: u32) {
        let name = matches!(&c.constant, ClassLikeConstantSelector::Identifier(i) if i.value.eq_ignore_ascii_case(b"class"));
        match c.class {
            Expression::Static(_) if name => {
                self.class_ref("static", off);
                self.fail("static::class cannot be used for compile-time class name resolution".into(), off);
            }
            Expression::Static(_) => self.fail("\"static::\" is not allowed in compile-time constants".into(), off),
            Expression::Self_(_) if name => self.class_ref("self", off),
            Expression::Parent(_) if name => self.class_ref("parent", off),
            _ => {}
        }
    }

    /// zend_compile_const_expr_args, then the arguments themselves.
    fn cargs(&mut self, args: &ArgumentList<'arena>, unpack: &str, off: u32) {
        let mut named = false;
        for a in args.arguments.iter() {
            match a {
                Argument::Positional(p) if p.ellipsis.is_some() => return self.fail(unpack.into(), off),
                Argument::Positional(_) if named => return self.fail("Cannot use positional argument after named argument".into(), off),
                Argument::Named(_) => named = true,
                Argument::Positional(_) => {}
            }
        }
        for a in args.arguments.iter() {
            match a {
                Argument::Positional(p) => self.cexpr(p.value, true, off),
                Argument::Named(n) => self.cexpr(n.value, true, off),
            }
        }
    }

    /// zend_compile_const_expr: what a constant expression may hold. `dynamic` is
    /// Zend's allow_dynamic (parameter defaults, global constants, attributes);
    /// `off` is where Zend reports from, the declaration and not the operand.
    /// Zend folds first, so an operand a constant condition cuts off is never
    /// judged; where the fold cannot be told from here the operand is left alone.
    fn cexpr(&mut self, e: &Expression<'arena>, dynamic: bool, off: u32) {
        const INVALID: &str = "Constant expression contains invalid operations";
        const DYN_CLASS: &str = "Cannot use dynamic class name in constant expression";
        const STATIC: &str = "\"static\" is not allowed in compile-time constants";
        match e {
            Expression::Literal(_) | Expression::ConstantAccess(_) | Expression::MagicConstant(_) | Expression::Identifier(_) => {}
            Expression::Self_(_) | Expression::Static(_) | Expression::Parent(_) | Expression::Error(_) | Expression::List(_) => {}
            Expression::Parenthesized(p) => self.cexpr(p.expression, dynamic, off),
            Expression::Binary(b) => {
                if matches!(b.operator, BinaryOperator::Instanceof(_)) { return self.fail(INVALID.into(), off); }
                self.cexpr(b.lhs, dynamic, off);
                let seen = match b.operator {
                    BinaryOperator::And(_) | BinaryOperator::LowAnd(_) => truth(b.lhs) == Some(true),
                    BinaryOperator::Or(_) | BinaryOperator::LowOr(_) => truth(b.lhs) == Some(false),
                    BinaryOperator::NullCoalesce(_) => is_null(b.lhs),
                    _ => true,
                };
                if seen { self.cexpr(b.rhs, dynamic, off); }
            }
            Expression::UnaryPrefix(u) => {
                match u.operator {
                    UnaryPrefixOperator::ErrorControl(_) | UnaryPrefixOperator::Reference(_) | UnaryPrefixOperator::PreIncrement(_) | UnaryPrefixOperator::PreDecrement(_) => return self.fail(INVALID.into(), off),
                    UnaryPrefixOperator::ObjectCast(..) if !dynamic => return self.fail("Object casts are not supported in this context".into(), off),
                    _ => {}
                }
                self.cexpr(u.operand, dynamic, off);
            }
            Expression::CompositeString(c) => {
                let parts = match c {
                    CompositeString::ShellExecute(_) => return self.fail(INVALID.into(), off),
                    CompositeString::Interpolated(i) => &i.parts,
                    CompositeString::Document(d) => &d.parts,
                };
                if parts.iter().any(|p| !matches!(p, StringPart::Literal(_))) { self.fail(INVALID.into(), off); }
            }
            Expression::Conditional(c) => {
                self.cexpr(c.condition, dynamic, off);
                match truth(c.condition) {
                    Some(true) => { if let Some(then) = c.then { self.cexpr(then, dynamic, off); } }
                    Some(false) => self.cexpr(c.r#else, dynamic, off),
                    None => {}
                }
            }
            Expression::Array(Array { elements, .. }) | Expression::LegacyArray(LegacyArray { elements, .. }) => {
                for el in elements.iter() {
                    match el {
                        ArrayElement::KeyValue(kv) => { self.cexpr(kv.value, dynamic, off); self.cexpr(kv.key, dynamic, off); }
                        ArrayElement::Value(v) => self.cexpr(v.value, dynamic, off),
                        ArrayElement::Variadic(v) => self.cexpr(v.value, dynamic, off),
                        ArrayElement::Missing(_) => {}
                    }
                }
            }
            Expression::ArrayAccess(a) => { self.cexpr(a.array, dynamic, off); self.cexpr(a.index, dynamic, off); }
            Expression::ArrayAppend(a) => self.cexpr(a.array, dynamic, off),
            Expression::Access(Access::ClassConstant(c)) => {
                self.const_class(c, off);
                if lit_non_string(c.class) { let name = matches!(&c.constant, ClassLikeConstantSelector::Identifier(i) if i.value.eq_ignore_ascii_case(b"class")); return self.fail(if name && !scalar_lit(c.class) { "(expression)::class cannot be used in constant expressions" } else if matches!(&c.constant, ClassLikeConstantSelector::Identifier(_)) { "Illegal class name" } else { "Class name must be a valid object or a string" }.into(), off); } // (lot 43)
                if !matches!(c.class, Expression::Identifier(_) | Expression::Self_(_) | Expression::Static(_) | Expression::Parent(_)) && !foldable(c.class) {
                    let name = matches!(&c.constant, ClassLikeConstantSelector::Identifier(i) if i.value.eq_ignore_ascii_case(b"class"));
                    return self.fail(if name { "(expression)::class cannot be used in constant expressions" } else { "Dynamic class names are not allowed in compile-time class constant references" }.into(), off);
                }
                if let ClassLikeConstantSelector::Expression(x) = &c.constant { self.cexpr(x.expression, dynamic, off); }
            }
            Expression::Access(Access::Property(PropertyAccess { object, property, .. }) | Access::NullSafeProperty(NullSafePropertyAccess { object, property, .. })) => {
                self.cexpr(object, dynamic, off); super::php85::ce_prop::note(property.span().start.offset);
                match property {
                    ClassLikeMemberSelector::Variable(_) => self.fail(INVALID.into(), off),
                    ClassLikeMemberSelector::Expression(x) => self.cexpr(x.expression, dynamic, off),
                    _ => {}
                }
            }
            Expression::Instantiation(_) | Expression::AnonymousClass(_) if !dynamic => self.fail("New expressions are not supported in this context".into(), off),
            Expression::AnonymousClass(_) => self.fail("Cannot use anonymous class in constant expression".into(), off),
            Expression::Instantiation(i) => {
                match i.class {
                    Expression::Identifier(_) | Expression::Self_(_) | Expression::Parent(_) => {}
                    Expression::Static(_) => return self.fail(STATIC.into(), off),
                    Expression::AnonymousClass(_) => return self.fail("Cannot use anonymous class in constant expression".into(), off),
                    c if foldable(c) => {}
                    _ => return self.fail(DYN_CLASS.into(), off),
                }
                if let Some(args) = &i.argument_list { self.cargs(args, "Argument unpacking in constant expressions is not supported", off); }
            }
            Expression::Closure(c) => {
                if c.r#static.is_none() {
                    self.fail("Closures in constant expressions must be static".into(), off);
                } else if c.use_clause.is_some() {
                    self.fail("Cannot use(...) variables in constant expression".into(), off);
                }
            }
            Expression::PartialApplication(p) => {
                fn fcc(list: &PartialArgumentList<'_>) -> bool {
                    list.arguments.len() == 1 && list.arguments.iter().all(|a| matches!(a, PartialArgument::VariadicPlaceholder(_)))
                }
                match p {
                    PartialApplication::Method(_) => self.fail(INVALID.into(), off),
                    PartialApplication::Function(f) if fcc(&f.argument_list) => {
                        if !matches!(f.function, Expression::Identifier(_)) { let mut e = f.function; while let Expression::Parenthesized(p) = e { e = p.expression; } let lit = matches!(e, Expression::Literal(Literal::Integer(_) | Literal::Float(_))); self.fail(if lit { "Illegal function name" } else { "Cannot use dynamic function name in constant expression" }.into(), off); }
                    }
                    PartialApplication::StaticMethod(m) if fcc(&m.argument_list) => match m.class {
                        Expression::Identifier(_) | Expression::Self_(_) | Expression::Parent(_) => {
                            if !matches!(m.method, ClassLikeMemberSelector::Identifier(_)) { self.fail("Cannot use dynamic method name in constant expression".into(), off); }
                        }
                        Expression::Static(_) => self.fail(STATIC.into(), off),
                        c if foldable(c) => {}
                        _ => self.fail(DYN_CLASS.into(), off),
                    },
                    _ => {}
                }
            }
            _ => self.fail(INVALID.into(), off),
        }
    }

    fn special(&self, f: &FunctionCall<'arena>) -> bool {
        let name = match f.function {
            Expression::Identifier(Identifier::Local(l)) if self.s.ns.is_empty() => l.value,
            Expression::Identifier(Identifier::FullyQualified(q)) => &q.value[1..],
            _ => return false,
        };
        SPECIAL.iter().any(|s| name.eq_ignore_ascii_case(s)) && !crate::disabled_fns::is(name) // (lot 99: a disabled one is an ordinary unknown call)
    }

    /// zend_ensure_writable_variable and the write fetch of the chain under 'e'.
    fn writable(&mut self, e: &Expression<'arena>, mode: Mode) {
        let off = e.span().start.offset;
        match e {
            Expression::Call(Call::Function(_)) | Expression::Pipe(_) if mode != Mode::Ref => return self.fail("Can't use function return value in write context".into(), off),
            Expression::Call(_) if mode != Mode::Ref => return self.fail("Can't use method return value in write context".into(), off),
            Expression::Call(Call::Function(f)) if self.special(f) => return self.fail(BUILTIN.into(), off),
            Expression::ArrayAppend(_) if mode == Mode::Unset => return self.fail("Cannot use [] for unsetting".into(), off),
            _ => {}
        }
        let (mut cur, mut past_call) = (e, false);
        loop {
            cur = match cur {
                Expression::ArrayAccess(a) => a.array,
                Expression::ArrayAppend(a) => a.array,
                Expression::Access(Access::Property(p)) => p.object,
                Expression::Parenthesized(p) => p.expression,
                Expression::Access(Access::NullSafeProperty(_)) | Expression::Call(Call::NullSafeMethod(_)) => {
                    let msg = if mode == Mode::Ref { "Cannot take reference of a nullsafe chain" } else { "Can't use nullsafe operator in write context" };
                    return self.fail(msg.into(), off);
                }
                Expression::Call(Call::Function(f)) if !past_call && self.special(f) => return self.fail(BUILTIN.into(), off),
                // (a clone at the first level is mago's reading of 'clone $a = …')
                Expression::Clone(_) if !past_call && !std::ptr::eq(cur, e) => return self.fail(BUILTIN.into(), off),
                Expression::Call(Call::Method(m)) => { past_call = true; m.object }
                Expression::Variable(_) | Expression::Call(_) | Expression::Access(Access::StaticProperty(_)) => return,
                _ if past_call || std::ptr::eq(cur, e) => return,
                _ => return self.fail("Cannot use temporary expression in write context".into(), off),
            };
        }
    }

    /// zend_can_write_to_variable.
    fn can_write(e: &Expression<'arena>) -> bool {
        let mut cur = e;
        loop {
            cur = match cur {
                Expression::ArrayAccess(a) => a.array,
                Expression::ArrayAppend(a) => a.array,
                Expression::Access(Access::Property(p)) => p.object,
                Expression::Variable(_) | Expression::Access(Access::StaticProperty(_)) | Expression::Pipe(_) => return true,
                Expression::Call(c) => return !matches!(c, Call::NullSafeMethod(_)),
                _ => return false,
            };
        }
    }

    /// zend_compile_list_expr: a [] / list() assignment pattern.
    fn pattern<'m>(&mut self, els: impl Iterator<Item = &'m ArrayElement<'arena>> + std::clone::Clone, list_kw: bool, off: u32) where 'arena: 'm {
        self.lists.push(off);
        let keyed = els.clone().find(|e| !matches!(e, ArrayElement::Missing(_))).is_some_and(|e| matches!(e, ArrayElement::KeyValue(_)));
        let mut has = false;
        for el in els {
            let var = match el {
                ArrayElement::Missing(_) if keyed => return self.fail("Cannot use empty array entries in keyed array assignment".into(), off),
                ArrayElement::Missing(_) => continue,
                ArrayElement::Variadic(v) => return self.fail("Spread operator is not supported in assignments".into(), v.ellipsis.start.offset),
                ArrayElement::KeyValue(kv) if keyed => kv.value,
                ArrayElement::Value(v) if !keyed => v.value,
                _ => return self.fail("Cannot mix keyed and unkeyed array entries in assignments".into(), el.span().start.offset),
            };
            has = true;
            let var = match var {
                Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)) => u.operand,
                other => other,
            };
            let at = var.span().start.offset;
            match var {
                Expression::LegacyArray(_) => return self.fail("Cannot assign to array(), use [] instead".into(), at),
                Expression::Array(_) if list_kw => return self.fail("Cannot mix [] and list()".into(), at),
                Expression::List(_) if !list_kw => return self.fail("Cannot mix [] and list()".into(), at),
                Expression::Array(a) => self.pattern(a.elements.iter(), false, at),
                Expression::List(l) => self.pattern(l.elements.iter(), true, at),
                _ if !Self::can_write(var) => return self.fail("Assignments can only happen to writable values".into(), at),
                _ => self.writable(var, Mode::Write),
            }
        }
        if !has { self.fail("Cannot use empty list".into(), off); }
    }

    /// An assignment or foreach target that is not a reference.
    fn assigned(&mut self, e: &Expression<'arena>) {
        match e {
            Expression::Array(a) => self.pattern(a.elements.iter(), false, e.span().start.offset),
            Expression::List(l) => self.pattern(l.elements.iter(), true, e.span().start.offset),
            _ => self.writable(e, Mode::Write),
        }
    }

    /// An array literal that is not a pattern: no holes (the line is the one of
    /// the element before the hole, as Zend reports it).
    fn holes<'m>(&mut self, els: impl Iterator<Item = &'m ArrayElement<'arena>>, off: u32) where 'arena: 'm {
        if self.lists.contains(&off) { return; }
        let mut at = off;
        for el in els {
            if matches!(el, ArrayElement::Missing(_)) { return self.fail("Cannot use empty array elements in arrays".into(), at); }
            at = el.span().start.offset;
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
        self.s.constexpr = false;
    }

    fn walk(&mut self, node: Node<'ast, 'arena>) {
        let saved = self.s;
        let off = node.span().start.offset;
        if !self.pending.is_empty() { self.due(off); }
        self.types(node, off);
        self.entering(node);
        self.attributes(node);
        self.statements(node);
        self.class_likes(node);
        self.symbols(node);
        self.hooks(node, off);
        self.syntax(node);
        match node {
            Node::Namespace(n) => self.s.ns = n.name.as_ref().map_or(&b""[..], |i| i.value()),
            Node::Class(c) => {
                self.class_mods(c.modifiers.iter(), false);
                self.declared(&c.name, "a class name");
                if let Some(e) = &c.extends { self.named(e.types.iter(), "class"); }
                if let Some(i) = &c.implements { self.named(i.types.iter(), "interface"); }
                let kind = if c.modifiers.iter().any(|m| matches!(m, Modifier::Abstract(_))) { Kind::Abstract } else { Kind::Class };
                self.s.class = Some((kind, c.name.value));
                self.s.parent = c.extends.is_some();
                self.s.ext = c.extends.as_ref().and_then(|e| e.types.iter().next());
                self.s.ro = c.modifiers.iter().any(|m| matches!(m, Modifier::Readonly(_)));
                self.s.decl = c.class.span.start.offset;
            }
            Node::AnonymousClass(c) => {
                self.class_mods(c.modifiers.iter(), true);
                if let Some(e) = &c.extends { self.named(e.types.iter(), "class"); }
                if let Some(i) = &c.implements { self.named(i.types.iter(), "interface"); }
                self.s.class = Some((Kind::Anon, b"class@anonymous"));
                self.s.parent = c.extends.is_some();
                self.s.ro = c.modifiers.iter().any(|m| matches!(m, Modifier::Readonly(_)));
            }
            Node::Interface(i) => {
                self.declared(&i.name, "an interface name");
                if let Some(e) = &i.extends { self.named(e.types.iter(), "interface"); }
                self.s.class = Some((Kind::Interface, i.name.value));
                (self.s.parent, self.s.ro) = (false, false);
            }
            Node::Trait(t) => {
                self.declared(&t.name, "a trait name");
                self.s.class = Some((Kind::Trait, t.name.value));
                (self.s.parent, self.s.ro) = (false, false);
            }
            Node::Enum(e) => {
                self.declared(&e.name, "an enum name");
                if let Some(i) = &e.implements { self.named(i.types.iter(), "interface"); }
                self.s.class = Some((Kind::Enum, e.name.value));
                (self.s.parent, self.s.ro) = (false, false);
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
                self.s.closure = false;
                self.s.decl = m.function.span.start.offset;
            }
            Node::Function(f) => {
                self.s.class = None;
                self.enter(f.return_type_hint.as_ref(), Node::Block(&f.body));
                self.s.closure = false;
                self.s.decl = f.function.span.start.offset;
            }
            Node::Closure(c) => {
                self.enter(c.return_type_hint.as_ref(), Node::Block(&c.body));
                self.s.closure = true;
                self.s.decl = c.function.span.start.offset;
            }
            Node::ArrowFunction(a) => {
                self.enter(a.return_type_hint.as_ref(), Node::Expression(a.expression));
                self.s.closure = true;
                // GH-7900: a never arrow function is checked at run time, not here.
                if !matches!(a.return_type_hint.as_ref().map(|r| &r.hint), Some(Hint::Never(_))) {
                    self.returns(Some(a.expression), a.expression.span().start.offset);
                }
            }
            Node::FunctionLikeParameter(p) => {
                self.member_mods(p.modifiers.iter(), Target::Cpp);
                self.s.decl = p.variable.span.start.offset;
                if p.variable.name == b"$this" { self.fail("Cannot use $this as parameter".into(), off); }
            }
            Node::PlainProperty(p) => {
                self.member_mods(p.modifiers.iter(), Target::Property);
                if p.modifiers.iter().any(|m| matches!(m, Modifier::Abstract(_))) {
                    self.fail("Only hooked properties may be declared abstract".into(), off);
                }
                self.s.decl = p.items.iter().next().map_or(off, |i| i.span().start.offset);
                // A hooked property has errors of its own that come first: left to the lowering.
                for item in p.items.iter() { if let PropertyItem::Concrete(c) = item { self.cexpr(c.value, false, self.s.decl); } }
            }
            Node::HookedProperty(p) => {
                self.member_mods(p.modifiers.iter(), Target::Property);
                for h in p.hook_list.hooks.iter() {
                    let has = |n: &[u8]| h.attribute_lists.iter().flat_map(|l| l.attributes.iter()).any(|a| a.name.value().strip_prefix(b"\\").unwrap_or(a.name.value()).eq_ignore_ascii_case(n));
                    if has(b"NoDiscard") && !has(b"DelayedTargetValidation") { self.fail("#[\\NoDiscard] is not supported for property hooks".into(), h.span().start.offset); }
                }
            }
            Node::ClassLikeConstant(c) => {
                self.member_mods(c.modifiers.iter(), Target::Constant);
                self.s.decl = c.items.iter().next().map_or(off, |i| i.name.span.start.offset);
            }
            Node::Assignment(a) if matches!(a.operator, AssignmentOperator::Assign(_)) => {
                self.target(a.lhs);
                match a.rhs {
                    Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)) => {
                        self.writable(a.lhs, Mode::Write);
                        self.writable(u.operand, Mode::Ref);
                    }
                    _ => self.assigned(a.lhs),
                }
            }
            Node::Assignment(a) => {
                if matches!((&a.operator, a.lhs), (AssignmentOperator::Coalesce(_), Expression::ArrayAppend(_))) {
                    self.fail("Cannot use [] for reading".into(), off);
                }
                self.writable(a.lhs, Mode::Write);
            }
            Node::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::PreIncrement(_) | UnaryPrefixOperator::PreDecrement(_)) => self.writable(u.operand, Mode::Write),
            Node::UnaryPostfix(u) => self.writable(u.operand, Mode::Write),
            Node::Construct(Construct::Isset(i)) => {
                for v in i.values.iter() {
                    match v {
                        Expression::ArrayAppend(_) => self.fail("Cannot use [] for reading".into(), off),
                        Expression::Variable(_) | Expression::ArrayAccess(_) => {}
                        Expression::Access(a) if !matches!(a, Access::ClassConstant(_)) => {}
                        _ => self.fail("Cannot use isset() on the result of an expression (you can use \"null !== expression\" instead)".into(), off),
                    }
                }
            }
            Node::Construct(Construct::Empty(e)) if matches!(e.value, Expression::ArrayAppend(_)) => self.fail("Cannot use [] for reading".into(), off),
            Node::Array(a) => self.holes(a.elements.iter(), off),
            Node::LegacyArray(a) => self.holes(a.elements.iter(), off),
            Node::Foreach(f) => {
                let (value, key) = match &f.target {
                    ForeachTarget::Value(v) => (v.value, None),
                    ForeachTarget::KeyValue(kv) => (kv.value, Some(kv.key)),
                };
                match key {
                    Some(Expression::UnaryPrefix(u)) if matches!(u.operator, UnaryPrefixOperator::Reference(_)) => self.fail("Key element cannot be a reference".into(), off),
                    Some(Expression::Array(_) | Expression::List(_)) => self.fail("Cannot use list as key element".into(), off),
                    _ => {}
                }
                self.target(value);
                match value {
                    Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)) => self.writable(u.operand, Mode::Write),
                    _ => self.assigned(value),
                }
                if let Some(k) = key { self.target(k); self.writable(k, Mode::Write); }
                self.s.loops += 1;
            }
            Node::While(_) | Node::DoWhile(_) | Node::For(_) | Node::Switch(_) => self.s.loops += 1,
            Node::TryCatchClause(c) => {
                fn reserved(h: &Hint<'_>) -> bool {
                    match h {
                        Hint::Self_(_) | Hint::Static(_) | Hint::Parent(_) => true,
                        Hint::Union(u) => reserved(u.left) || reserved(u.right),
                        _ => false,
                    }
                }
                if reserved(&c.hint) { self.fail("Bad class name in the catch statement".into(), off); }
                if c.variable.as_ref().is_some_and(|v| v.name == b"$this") { self.fail("Cannot re-assign $this".into(), off); }
            }
            // In a constant expression Zend resolves only '::class' while compiling.
            Node::Expression(Expression::Self_(_)) | Node::Hint(Hint::Self_(_)) if !self.s.constexpr => self.class_ref("self", off),
            Node::Expression(Expression::Static(_)) | Node::Hint(Hint::Static(_)) if !self.s.constexpr => self.class_ref("static", off),
            Node::Expression(Expression::Parent(_)) | Node::Hint(Hint::Parent(_)) if !self.s.constexpr && !self.lists.contains(&off) => self.class_ref("parent", off),
            // (S-195 lot 47) The closure of a method reached through a nullsafe step.
            Node::Expression(Expression::PartialApplication(PartialApplication::Method(m))) if nullsafe_chain(m.object) => self.fail("Cannot combine nullsafe operator with Closure creation".into(), m.method.span().start.offset),
            // parent::$prop::get() is a parent hook call: its own errors come first (lowering).
            Node::Expression(Expression::Call(Call::Method(MethodCall { method, .. }) | Call::NullSafeMethod(NullSafeMethodCall { method, .. }))) if nonstring_name(method) => self.fail("Method name must be a string".into(), off),
            Node::Expression(Expression::Call(Call::StaticMethod(c))) => {
                if illegal_class(c.class) { self.fail("Illegal class name".into(), off); }
                if nonstring_name(&c.method) { self.fail("Method name must be a string".into(), off); }
                if let Expression::Access(Access::StaticProperty(p)) = c.class {
                    if matches!(p.class, Expression::Parent(_)) { self.lists.push(p.class.span().start.offset); }
                }
            }
            Node::Hint(Hint::Identifier(id)) => self.qualified(id),
            Node::Instantiation(i) => { if illegal_class(i.class) { self.fail("Illegal class name".into(), off); } if let Expression::Identifier(id) = i.class { self.qualified(id); } }
            Node::PropertyConcreteItem(_) => self.s.constexpr = true,
            Node::Constant(c) => self.s.decl = c.items.iter().next().map_or(off, |i| i.name.span.start.offset),
            Node::ClassLikeConstantItem(i) => { self.s.constexpr = true; self.cexpr(i.value, false, self.s.decl); }
            Node::EnumCaseBackedItem(i) => { self.s.constexpr = true; self.cexpr(i.value, false, i.name.span.start.offset); }
            Node::FunctionLikeParameterDefaultValue(d) => { self.s.constexpr = true; self.cexpr(d.value, true, self.s.decl); }
            Node::ConstantItem(i) => { self.s.constexpr = true; self.cexpr(i.value, true, self.s.decl); }
            Node::Attribute(a) => {
                self.s.constexpr = true;
                let at = self.s.decl.max(off);
                if let Some(args) = &a.argument_list { self.cargs(args, "Cannot use unpacking in attribute argument list", at); }
            }
            Node::Expression(Expression::Access(Access::ClassConstant(c))) if self.s.constexpr => self.const_class(c, off),
            Node::Expression(Expression::Access(Access::ClassConstant(c))) if matches!(&c.constant, ClassLikeConstantSelector::Identifier(i) if i.value.eq_ignore_ascii_case(b"class")) => self.class_folded(c.class, off),
            Node::Expression(Expression::Array(Array { elements, .. }) | Expression::LegacyArray(LegacyArray { elements, .. })) if !self.s.constexpr => self.spread_folded(elements.iter(), off),
            Node::Expression(Expression::Access(Access::ClassConstant(ClassConstantAccess { class, .. }) | Access::StaticProperty(StaticPropertyAccess { class, .. }))) if illegal_class(class) => self.fail("Illegal class name".into(), off),
            Node::Use(u) => {
                if let UseItems::Sequence(seq) = &u.items {
                    for item in seq.items.iter() {
                        let full = item.name.value();
                        let full = full.strip_prefix(b"\\").unwrap_or(full);
                        let alias = item.alias.as_ref().map_or_else(|| full.rsplit(|b| *b == b'\\').next().unwrap_or(full), |a| a.identifier.value);
                        if RESERVED.iter().any(|r| alias.eq_ignore_ascii_case(r)) {
                            self.fail(format!("Cannot use {} as {} because '{}' is a special class name", lossy(full), lossy(alias), lossy(alias)), off);
                        }
                    }
                }
            }
            Node::Global(g) => {
                if g.variables.iter().any(|v| matches!(v, Variable::Direct(d) if d.name == b"$this")) {
                    self.fail("Cannot use $this as global variable".into(), off);
                }
            }
            Node::StaticAbstractItem(i) if i.variable.name == b"$this" => self.fail("Cannot use $this as static variable".into(), off),
            Node::StaticConcreteItem(i) if i.variable.name == b"$this" => self.fail("Cannot use $this as static variable".into(), off),
            Node::Unset(u) => {
                if u.values.iter().any(|e| is_this(e)) { self.fail("Cannot unset $this".into(), off); }
                for v in u.values.iter() { self.writable(v, Mode::Unset); }
            }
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
        if let Node::Method(m) = node { self.magic(m); }
        self.leaving(node);
        self.s = saved;
    }
}

/// The declared type admits float and not int: an integer default becomes a float (float_default).
pub(super) fn wants_float(h: &Hint<'_>) -> bool {
    let (mask, _) = type_checks::shape(h);
    mask & type_checks::FLOAT != 0 && mask & type_checks::INT == 0
}

/// The first compile-time Fatal of the unit, as (message, byte offset).
pub(super) fn check<'ast, 'arena>(program: &'ast Program<'arena>, src: &'ast [u8]) -> Option<(String, u32)> {
    let s = Scope { ext: None, prop: None, hook: None, ns: b"", class: None, in_fn: false, loops: 0, ret: None, body: None, closure: false, parent: false, constexpr: false, decl: 0, typed: false, fn_at: 0, type_at: None, ro: false, by_ref: false, braced: false, method: None, params: None };
    let mut c = Checker { lists: Vec::new(), s, src, parse: None, compile: None, uses: Vec::new(), opaque: false, lead: Vec::new(), ns_braced: None, pending: Vec::new(), imports: Default::default(), seen: Vec::new() };
    super::php85::ce_prop::reset();
    c.walk(Node::Program(program));
    c.due(u32::MAX);
    c.parse.or(c.compile)
}

/// A chain of properties, dimensions and method calls that holds a nullsafe step (a static step ends the chain).
fn nullsafe_chain(e: &Expression<'_>) -> bool {
    let mut cur = e;
    loop {
        cur = match cur {
            Expression::ArrayAccess(a) => a.array,
            Expression::Access(Access::Property(p)) => p.object,
            Expression::Call(Call::Method(m)) => m.object,
            Expression::Access(Access::NullSafeProperty(_)) | Expression::Call(Call::NullSafeMethod(_)) => return true,
            _ => return false,
        };
    }
}
