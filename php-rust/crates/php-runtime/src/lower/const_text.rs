//! S-195 lot 95: the text Zend prints for a constant expression it keeps as an AST (`zend_ast_export` over the
//! COMPILED tree): names resolved, literal operands folded, parentheses re-derived from operator priority. It backs
//! `ReflectionParameter::__toString()` and `ReflectionAttribute::__toString()`, which never evaluate the expression.
//!
//! The text travels as the `doc` of the reflection thunk (a thunk has no doc comment of its own).

use crate::hir::{BinOp, ExprKind, HirAttribute, Line};
use crate::lower::{join_ns, LowerError, Lowerer};
use mago_syntax::ast::{
    Access, Argument, ArgumentList, ArrayElement, AttributeList, BinaryOperator, ClassLikeConstantSelector, ClassLikeMemberSelector,
    CompositeString, Expression, Identifier, Instantiation, Literal, MagicConstant, PartialApplication, Sequence, UnaryPrefixOperator,
};
use php_types::{convert, ops, Diags, Key, PhpArray, PhpStr, Zval};
use std::rc::Rc;

/// A compiled constant expression: a value, or the text of what is still an expression with its priority.
enum Node {
    Val(Zval),
    Text(i32, Vec<u8>),
}
/// The priority of what is never parenthesised.
const ATOM: i32 = 1000;

fn atom(t: impl Into<Vec<u8>>) -> Node {
    Node::Text(ATOM, t.into())
}

fn float(v: f64) -> Vec<u8> {
    let mut t = php_types::dtoa::double_to_precision(v, 14);
    if v.is_finite() && !t.iter().any(|c| matches!(c, b'.' | b'e' | b'E')) {
        t.extend_from_slice(b".0");
    }
    t
}

/// `zend_ast_export_str` inside an expression, `smart_str_append_escaped` for a plain value.
fn quoted(s: &[u8], ast: bool) -> Vec<u8> {
    let mut o = vec![b'\''];
    for &c in s {
        match c {
            b'\'' | b'\\' if ast => o.extend([b'\\', c]),
            c if ast => o.push(c),
            b'\n' => o.extend(b"\\n"),
            b'\r' => o.extend(b"\\r"),
            b'\t' => o.extend(b"\\t"),
            0x0c => o.extend(b"\\f"),
            0x0b => o.extend(b"\\v"),
            0x1b => o.extend(b"\\e"),
            b'\\' => o.extend(b"\\\\"),
            c if !(32..=126).contains(&c) => o.extend(format!("\\x{c:02X}").bytes()),
            c => o.push(c),
        }
    }
    o.push(b'\'');
    o
}

/// A value: `ast` = an operand of an expression (`zend_ast_export_zval`), else `format_default_value`.
fn value(v: &Zval, ast: bool) -> Vec<u8> {
    match v {
        Zval::Bool(b) => b.to_string().into_bytes(),
        Zval::Long(n) => n.to_string().into_bytes(),
        Zval::Double(d) => float(*d),
        Zval::Str(s) => quoted(s.as_bytes(), ast),
        Zval::Array(a) => {
            let list = !ast && a.iter().enumerate().all(|(i, (k, _))| matches!(k, Key::Int(n) if n == i as i64));
            let items: Vec<Vec<u8>> = a
                .iter()
                .map(|(k, x)| match k {
                    _ if list => value(x, ast),
                    Key::Int(n) => [n.to_string().as_bytes(), b" => ", &value(x, ast)].concat(),
                    Key::Str(s) => [&quoted(s.as_bytes(), ast)[..], b" => ", &value(x, ast)].concat(),
                })
                .collect();
            [b"[", &items.join(&b", "[..])[..], b"]"].concat()
        }
        _ => if ast { b"null".to_vec() } else { b"NULL".to_vec() },
    }
}

impl Node {
    /// The text as an operand under priority `prio`.
    fn under(&self, prio: i32) -> Vec<u8> {
        match self {
            Node::Val(v) => value(v, true),
            Node::Text(p, t) if prio > *p => [b"(", &t[..], b")"].concat(),
            Node::Text(_, t) => t.clone(),
        }
    }
}

impl<'f> Lowerer<'f> {
    /// The attributes of a declaration, in its own scope: the class it is (or keeps) and the function it is.
    pub(in crate::lower) fn attrs_in(&mut self, class: Option<&[u8]>, func: Option<&[u8]>, lists: &Sequence<AttributeList>, line: Line) -> Result<Vec<HirAttribute>, LowerError> {
        if lists.is_empty() {
            return Ok(Vec::new());
        }
        let saved = (self.cur_class.clone(), std::mem::replace(&mut self.cur_function, func.map(Into::into)));
        // (a class's own attributes are compiled before its constants)
        let seen = class.map(|_| std::mem::take(&mut self.consts_seen));
        if let Some(c) = class {
            self.cur_class = Some(c.into());
        }
        let r = self.lower_attributes(lists, line);
        (self.cur_class, self.cur_function) = saved;
        if let Some(s) = seen {
            self.consts_seen = s;
        }
        r
    }

    /// A class constant with a literal value: the attributes AFTER it in the same class body carry the value itself.
    pub(in crate::lower) fn note_const(&mut self, name: &[u8], e: &Expression) {
        let Some(class) = self.cur_class.clone().filter(|_| self.cur_trait.is_none() && &*self.unit_file() != b"prelude") else { return };
        if let Some(Node::Val(v)) = self.const_node(e, true) {
            self.consts_seen.push((class, name.into(), v));
        }
    }

    /// The text of a parameter default, `None` for a plain value (and for the prelude).
    pub(in crate::lower) fn default_text(&mut self, e: &Expression) -> Option<Box<[u8]>> {
        if matches!(e, Expression::Literal(l) if !matches!(l, Literal::Float(_))) || &*self.unit_file() == b"prelude" {
            return None;
        }
        match self.const_node(e, false)? {
            Node::Text(_, t) => Some(t.into()),
            // (a float inside a value has the `precision` of the ini, not the 17 digits of `var_export`)
            Node::Val(v @ Zval::Double(_)) => Some(value(&v, false).into()),
            Node::Val(v @ Zval::Array(_)) if value(&v, false) != b"[]" => Some(value(&v, false).into()),
            Node::Val(_) => None,
        }
    }

    /// The `- Arguments` block of an attribute, `None` without arguments or with one that has no text.
    pub(in crate::lower) fn attr_text(&mut self, list: &ArgumentList) -> Option<Box<[u8]>> {
        if list.arguments.is_empty() || &*self.unit_file() == b"prelude" {
            return None;
        }
        let mut out = format!("  - Arguments [{}] {{\n", list.arguments.len()).into_bytes();
        for (i, a) in list.arguments.iter().enumerate() {
            let (name, e) = match a {
                Argument::Positional(p) if p.ellipsis.is_none() => (None, p.value),
                Argument::Positional(_) => return None,
                Argument::Named(n) => (Some(n.name.value), n.value),
            };
            out.extend(format!("    Argument #{i} [ ").bytes());
            if let Some(n) = name {
                out.extend_from_slice(n);
                out.extend(b" = ");
            }
            out.extend(match self.const_node(e, true)? {
                Node::Val(v) => value(&v, false),
                Node::Text(_, t) => t,
            });
            out.extend(b" ]\n");
        }
        out.extend(b"  }\n");
        Some(out.into())
    }

    /// A class name as an expression carries it: `self` / `parent` as such, any other fully qualified.
    fn const_class(&mut self, e: &Expression) -> Option<Vec<u8>> {
        Some(match e {
            Expression::Identifier(id) => [b"\\", &self.resolve_class(id)[..]].concat(),
            Expression::Self_(_) => b"self".to_vec(),
            Expression::Parent(_) => b"parent".to_vec(),
            _ => return None,
        })
    }

    fn const_args(&mut self, list: &ArgumentList, engine: bool) -> Option<Vec<u8>> {
        let mut parts = Vec::new();
        for a in list.arguments.iter() {
            parts.push(match a {
                Argument::Positional(p) if p.ellipsis.is_none() => self.const_node(p.value, engine)?.under(20),
                Argument::Positional(_) => return None,
                Argument::Named(n) => [n.name.value, b": ", &self.const_node(n.value, engine)?.under(20)].concat(),
            });
        }
        Some([b"(", &parts.join(&b", "[..])[..], b")"].concat())
    }

    /// `engine`: the engine's own constants are folded (attribute arguments), else kept by name (parameter defaults).
    fn const_node(&mut self, e: &Expression, engine: bool) -> Option<Node> {
        Some(match e {
            Expression::Parenthesized(p) => self.const_node(p.expression, engine)?,
            Expression::MagicConstant(MagicConstant::Class(_)) if self.cur_trait.is_some() && self.cur_class.is_none() => atom(*b"__CLASS__"),
            Expression::ConstantAccess(c) => match self.lower_expr(e).ok()?.kind {
                k @ (ExprKind::Null | ExprKind::Bool(_)) if !engine => {
                    let last = c.name.value().rsplit(|b| *b == b'\\').next()?.to_ascii_lowercase();
                    if matches!(&last[..], b"null" | b"true" | b"false") { Node::Val(plain(k)?) } else { atom(self.resolve_const_fetch(&c.name).0) }
                }
                ExprKind::Const { .. } => atom(self.resolve_const_fetch(&c.name).0),
                k if engine => Node::Val(plain(k)?),
                _ => atom(self.resolve_const_fetch(&c.name).0),
            },
            Expression::CompositeString(CompositeString::Document(_)) => Node::Val(joined(self.lower_expr(e).ok()?.kind)?),
            Expression::Literal(_) | Expression::MagicConstant(_) => Node::Val(plain(self.lower_expr(e).ok()?.kind)?),
            Expression::Binary(b) => self.const_binary(b.lhs, &b.operator, b.rhs, engine)?,
            Expression::UnaryPrefix(u) => self.const_unary(&u.operator, u.operand, engine)?,
            Expression::Conditional(c) => {
                let cond = self.const_node(c.condition, engine)?;
                if let Node::Val(v) = &cond {
                    return match (truth(v), c.then) {
                        (true, Some(t)) => self.const_node(t, engine),
                        (true, None) => Some(cond),
                        (false, _) => self.const_node(c.r#else, engine),
                    };
                }
                let mut t = cond.under(100);
                match c.then {
                    Some(x) => t.extend([b" ? ", &self.const_node(x, engine)?.under(101)[..], b" : "].concat()),
                    None => t.extend(b" ?: "),
                }
                t.extend(self.const_node(c.r#else, engine)?.under(101));
                Node::Text(100, t)
            }
            Expression::Array(a) => self.const_array(a.elements.iter(), engine)?,
            Expression::LegacyArray(a) => self.const_array(a.elements.iter(), engine)?,
            Expression::ArrayAccess(a) => {
                let (base, key) = (self.const_node(a.array, engine)?, self.const_node(a.index, engine)?);
                if let (Node::Val(b), Node::Val(k)) = (&base, &key) {
                    let hit = match (b, k) {
                        (Zval::Array(a), k) => crate::vm::const_key(k).and_then(|k| a.get(&k).cloned()),
                        (Zval::Str(s), Zval::Long(n)) => {
                            let at = if *n < 0 { *n + s.as_bytes().len() as i64 } else { *n };
                            usize::try_from(at).ok().and_then(|i| s.as_bytes().get(i)).map(|c| Zval::Str(PhpStr::new(vec![*c])))
                        }
                        _ => None,
                    };
                    if let Some(v) = hit {
                        return Some(Node::Val(v));
                    }
                }
                atom([&base.under(260)[..], b"[", &key.under(0), b"]"].concat())
            }
            Expression::Instantiation(n) => self.const_new(n, engine)?,
            Expression::Closure(c) => {
                let line = self.line_of(c.function.span);
                atom([b"Closure(", &self.closure_name(line)[..], b")"].concat())
            }
            Expression::PartialApplication(PartialApplication::Function(f)) => {
                let Expression::Identifier(id) = f.function else { return None };
                let name = self.resolve_fn_name(id);
                // (only an unqualified name, not imported, stays without the leading `\`)
                let plain = matches!(id, Identifier::Local(l) if !self.use_functions.contains_key(&l.value.to_ascii_lowercase()));
                let name = if plain && !self.cur_namespace.is_empty() { join_ns(&self.cur_namespace, id.value()) } else { name };
                atom([if plain { &b""[..] } else { b"\\" }, &name, b"(...)"].concat())
            }
            Expression::PartialApplication(PartialApplication::StaticMethod(m)) => {
                let ClassLikeMemberSelector::Identifier(name) = &m.method else { return None };
                atom([&self.const_class(m.class)?[..], b"::", name.value, b"(...)"].concat())
            }
            Expression::Access(Access::ClassConstant(c)) => {
                let name = match &c.constant {
                    ClassLikeConstantSelector::Identifier(l) => l.value.to_vec(),
                    ClassLikeConstantSelector::Expression(x) => match self.const_node(x.expression, engine)? {
                        Node::Val(Zval::Str(s)) => s.as_bytes().to_vec(),
                        n => n.under(0),
                    },
                    ClassLikeConstantSelector::Missing(_) => return None,
                };
                let class = self.const_class(c.class)?;
                if name.eq_ignore_ascii_case(b"class") {
                    match (c.class, &self.cur_class) {
                        (Expression::Identifier(_), _) => return Some(Node::Val(Zval::Str(PhpStr::new(class[1..].to_vec())))),
                        (Expression::Parent(_), Some(_)) if self.cur_trait.is_none() => {
                            if let Some(p) = &self.cur_parent {
                                return Some(Node::Val(Zval::Str(PhpStr::new(p.to_vec()))));
                            }
                        }
                        (Expression::Self_(_), Some(me)) if self.cur_trait.is_none() => return Some(Node::Val(Zval::Str(PhpStr::new(me.to_vec())))),
                        _ => {}
                    }
                }
                if let Some(me) = self.cur_class.as_ref().filter(|m| engine && (matches!(c.class, Expression::Self_(_)) || class[1..].eq_ignore_ascii_case(m))) {
                    if let Some((_, _, v)) = self.consts_seen.iter().rev().find(|(k, n, _)| k == me && **n == name[..]) {
                        return Some(Node::Val(v.clone()));
                    }
                }
                // (an unqualified name stays bare, a namespaced one is fully qualified)
                let class = if matches!(c.class, Expression::Identifier(Identifier::FullyQualified(_))) || class[1..].contains(&b'\\') { &class[..] } else { class.strip_prefix(b"\\").unwrap_or(&class) };
                atom([class, b"::", &name].concat())
            }
            Expression::Access(Access::Property(p)) => self.const_prop(p.object, b"->", &p.property, engine)?,
            Expression::Access(Access::NullSafeProperty(p)) => self.const_prop(p.object, b"?->", &p.property, engine)?,
            _ => return None,
        })
    }

    fn const_new(&mut self, n: &Instantiation, engine: bool) -> Option<Node> {
        let args = match &n.argument_list {
            Some(l) => self.const_args(l, engine)?,
            None => b"()".to_vec(),
        };
        Some(atom([b"new ", &self.const_class(n.class)?[..], &args].concat()))
    }

    fn const_prop(&mut self, object: &Expression, arrow: &[u8], sel: &ClassLikeMemberSelector, engine: bool) -> Option<Node> {
        let object = self.const_node(object, engine)?.under(0);
        let name = match sel {
            ClassLikeMemberSelector::Identifier(l) => l.value.to_vec(),
            ClassLikeMemberSelector::Variable(_) | ClassLikeMemberSelector::Missing(_) => return None,
            ClassLikeMemberSelector::Expression(x) => match self.const_node(x.expression, engine)? {
                Node::Val(Zval::Str(s)) => s.as_bytes().to_vec(),
                n => [b"{", &n.under(0)[..], b"}"].concat(),
            },
        };
        Some(atom([&object[..], arrow, &name].concat()))
    }

    fn const_array<'a>(&mut self, it: impl Iterator<Item = &'a ArrayElement<'a>>, engine: bool) -> Option<Node> {
        let mut items = Vec::new();
        for el in it {
            items.push(match el {
                ArrayElement::KeyValue(kv) => (Some(self.const_node(kv.key, engine)?), self.const_node(kv.value, engine)?, false),
                ArrayElement::Value(v) => (None, self.const_node(v.value, engine)?, false),
                ArrayElement::Variadic(v) => (None, self.const_node(v.value, engine)?, true),
                ArrayElement::Missing(_) => return None,
            });
        }
        let fold = || {
            let mut a = PhpArray::new();
            for (k, v, spread) in &items {
                match (k, v) {
                    (None, Node::Val(Zval::Array(s))) if *spread => s.iter().try_for_each(|(k, x)| match k {
                        Key::Int(_) => a.append(x.clone()).ok().map(|_| ()),
                        k => { a.insert(k.clone(), x.clone()); Some(()) }
                    })?,
                    (None, Node::Val(v)) if !spread => { a.append(v.clone()).ok()?; }
                    (Some(Node::Val(k)), Node::Val(v)) if !matches!(k, Zval::Double(d) if d.fract() != 0.0) => { a.insert(crate::vm::const_key(k)?, v.clone()); }
                    _ => return None,
                }
            }
            Some(a)
        };
        if let Some(a) = fold() {
            return Some(Node::Val(Zval::Array(Rc::new(a))));
        }
        let parts: Vec<Vec<u8>> = items
            .iter()
            .map(|(k, v, spread)| match k {
                Some(k) => [&k.under(80)[..], b" => ", &v.under(80)].concat(),
                None if *spread => [b"...", &v.under(20)[..]].concat(),
                None => v.under(80),
            })
            .collect();
        Some(atom([b"[", &parts.join(&b", "[..])[..], b"]"].concat()))
    }

    fn const_unary(&mut self, op: &UnaryPrefixOperator, operand: &Expression, engine: bool) -> Option<Node> {
        use UnaryPrefixOperator as U;
        let n = self.const_node(operand, engine)?;
        let text: &[u8] = match op {
            U::ArrayCast(..) => b"(array)",
            U::BoolCast(..) | U::BooleanCast(..) => b"(bool)",
            U::DoubleCast(..) | U::RealCast(..) | U::FloatCast(..) => b"(float)",
            U::IntCast(..) | U::IntegerCast(..) => b"(int)",
            U::ObjectCast(..) => b"(object)",
            U::StringCast(..) | U::BinaryCast(..) => b"(string)",
            U::BitwiseNot(_) => b"~",
            U::Not(_) => b"!",
            U::Plus(_) => b"+",
            U::Negation(_) => b"-",
            _ => return None,
        };
        if let Node::Val(v) = &n {
            let mut d = Diags::default();
            let r = match op {
                U::Not(_) => Some(Zval::Bool(!truth(v))),
                U::Negation(_) => ops::mul(v, &Zval::Long(-1), &mut d).ok(),
                U::Plus(_) => ops::mul(v, &Zval::Long(1), &mut d).ok(),
                U::BitwiseNot(_) => ops::bw_not(v, &mut d).ok(),
                U::ObjectCast(..) => None,
                U::ArrayCast(..) => Some(match v {
                    Zval::Array(_) => v.clone(),
                    Zval::Null => Zval::Array(Rc::new(PhpArray::new())),
                    v => { let mut a = PhpArray::new(); let _ = a.append(v.clone()); Zval::Array(Rc::new(a)) }
                }),
                U::BoolCast(..) | U::BooleanCast(..) => Some(Zval::Bool(truth(v))),
                U::IntCast(..) | U::IntegerCast(..) => Some(Zval::Long(convert::to_long_cast(v, &mut d))),
                U::StringCast(..) | U::BinaryCast(..) if matches!(v, Zval::Double(_)) => None, // (it depends on the ini `precision`)
                U::StringCast(..) | U::BinaryCast(..) => Some(Zval::Str(convert::to_zstr_cast(v, &mut d))),
                _ => Some(Zval::Double(convert::to_double_cast(v))),
            };
            if let (Some(r), true) = (r, d.is_empty()) {
                return Some(Node::Val(r));
            }
        }
        Some(Node::Text(240, [text, &n.under(241)].concat()))
    }

    fn const_binary(&mut self, l: &Expression, op: &BinaryOperator, r: &Expression, engine: bool) -> Option<Node> {
        use BinaryOperator as B;
        let a = self.const_node(l, engine)?;
        // (a literal left operand decides a short circuit at once)
        if let Node::Val(v) = &a {
            match op {
                B::And(_) | B::LowAnd(_) if !truth(v) => return Some(Node::Val(Zval::Bool(false))),
                B::Or(_) | B::LowOr(_) if truth(v) => return Some(Node::Val(Zval::Bool(true))),
                B::NullCoalesce(_) => return if matches!(v, Zval::Null) { self.const_node(r, engine) } else { Some(a) },
                _ => {}
            }
        }
        let b = self.const_node(r, engine)?;
        let (text, p, hir): (&[u8], (i32, i32, i32), Option<BinOp>) = match op {
            B::Addition(_) => (b" + ", (200, 200, 201), Some(BinOp::Add)),
            B::Subtraction(_) => (b" - ", (200, 200, 201), Some(BinOp::Sub)),
            B::Multiplication(_) => (b" * ", (210, 210, 211), Some(BinOp::Mul)),
            B::Division(_) => (b" / ", (210, 210, 211), Some(BinOp::Div)),
            B::Modulo(_) => (b" % ", (210, 210, 211), Some(BinOp::Mod)),
            B::LeftShift(_) => (b" << ", (190, 190, 191), Some(BinOp::Shl)),
            B::RightShift(_) => (b" >> ", (190, 190, 191), Some(BinOp::Shr)),
            B::StringConcat(_) => (b" . ", (185, 185, 186), Some(BinOp::Concat)),
            B::BitwiseOr(_) => (b" | ", (140, 140, 141), Some(BinOp::BitOr)),
            B::BitwiseAnd(_) => (b" & ", (160, 160, 161), Some(BinOp::BitAnd)),
            B::BitwiseXor(_) => (b" ^ ", (150, 150, 151), Some(BinOp::BitXor)),
            B::Identical(_) => (b" === ", (170, 171, 171), Some(BinOp::Identical)),
            B::NotIdentical(_) => (b" !== ", (170, 171, 171), Some(BinOp::NotIdentical)),
            B::Equal(_) => (b" == ", (170, 171, 171), Some(BinOp::Eq)),
            B::NotEqual(_) | B::AngledNotEqual(_) => (b" != ", (170, 171, 171), Some(BinOp::NotEq)),
            B::LessThan(_) => (b" < ", (180, 181, 181), Some(BinOp::Lt)),
            B::LessThanOrEqual(_) => (b" <= ", (180, 181, 181), Some(BinOp::Le)),
            B::GreaterThan(_) => (b" > ", (180, 181, 181), Some(BinOp::Gt)),
            B::GreaterThanOrEqual(_) => (b" >= ", (180, 181, 181), Some(BinOp::Ge)),
            B::Spaceship(_) => (b" <=> ", (180, 181, 181), Some(BinOp::Spaceship)),
            B::Exponentiation(_) => (b" ** ", (250, 251, 250), Some(BinOp::Pow)),
            B::NullCoalesce(_) => (b" ?? ", (110, 111, 110), None),
            B::And(_) | B::LowAnd(_) => (b" && ", (130, 130, 131), None),
            B::Or(_) | B::LowOr(_) => (b" || ", (120, 120, 121), None),
            B::LowXor(_) => (b" xor ", (40, 40, 41), None),
            B::Instanceof(_) => return None,
        };
        if let (Node::Val(x), Node::Val(y)) = (&a, &b) {
            let mut d = Diags::default();
            let v = match (hir, op) {
                (Some(h), _) => crate::vm::apply_binop(h, x, y, &mut d).ok(),
                (_, B::LowXor(_)) => Some(Zval::Bool(truth(x) != truth(y))),
                _ => Some(Zval::Bool(truth(y))), // (`true && y`, `false || y`)
            };
            if let (Some(v), true) = (v, d.is_empty()) {
                return Some(Node::Val(v));
            }
        }
        Some(Node::Text(p.0, [&a.under(p.1)[..], text, &b.under(p.2)].concat()))
    }
}

/// The pieces of a heredoc without variables.
fn joined(k: ExprKind) -> Option<Zval> {
    match k {
        ExprKind::Binary(BinOp::Concat, a, b) => ops::concat(&joined(a.kind)?, &joined(b.kind)?, &mut Diags::default()).ok(),
        k => plain(k),
    }
}

fn truth(v: &Zval) -> bool {
    convert::to_bool(v, &mut Diags::default())
}

/// The value of a lowered literal.
fn plain(k: ExprKind) -> Option<Zval> {
    Some(match k {
        ExprKind::Null => Zval::Null,
        ExprKind::Bool(b) => Zval::Bool(b),
        ExprKind::Int(i) => Zval::Long(i),
        ExprKind::Float(f) => Zval::Double(f),
        ExprKind::Str(s) => Zval::Str(PhpStr::new(s.to_vec())),
        _ => return None,
    })
}
