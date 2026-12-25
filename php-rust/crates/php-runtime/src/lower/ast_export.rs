//! S-195 p.83 — the text Zend puts in an `assert()` failure: not the source, but the AST printed back
//! (`zend_ast_export`, Zend/zend_ast.c): spacing normalised, parentheses re-derived from operator priority,
//! `array()` / `list()` as `[]`, literals re-quoted, `and` / `or` as `&&` / `||`.
//!
//! Expressions here, statements in `ast_export_stmt`: a node not covered (an anonymous class, a heredoc)
//! makes the whole export `None` and the caller keeps the source text.

use mago_syntax::ast::{
    Access, Argument, ArgumentList, ArrayElement, ArrowFunction, AssignmentOperator, AttributeList, BinaryOperator,
    Call, ClassLikeConstantSelector, ClassLikeMemberSelector, CompositeString, Construct, Expression,
    FunctionLikeParameterList, Hint, Literal, MagicConstant, MatchArm, Modifier, PartialApplication, PartialArgument,
    PartialArgumentList, StringPart, UnaryPostfixOperator, UnaryPrefixOperator, Variable, Yield,
};

#[path = "ast_export_stmt.rs"]
mod stmt;

type R = Option<()>;

/// `assert(<expr>)` as Zend words it, or `None` when `e` holds a node not covered yet.
pub(super) fn export_assert(e: &Expression, src: &[u8]) -> Option<Vec<u8>> {
    let mut x = Exporter { out: b"assert(".to_vec(), src };
    x.expr(e, 0, 0)?;
    x.out.push(b')');
    // (the message is a C string to Zend: a NUL inside a literal ends it)
    if let Some(at) = x.out.iter().position(|&c| c == 0) {
        x.out.truncate(at);
    }
    Some(x.out)
}

struct Exporter<'s> {
    out: Vec<u8>,
    src: &'s [u8],
}

fn strip<'a>(mut e: &'a Expression<'a>) -> &'a Expression<'a> {
    while let Expression::Parenthesized(p) = e {
        e = p.expression;
    }
    e
}

fn valid_var_char(c: u8) -> bool {
    c == b'_' || c >= 127 || c.is_ascii_alphanumeric()
}

fn valid_var_name(s: &[u8]) -> bool {
    match s.split_first() {
        Some((&c, rest)) => (c == b'_' || c >= 127 || c.is_ascii_alphabetic()) && rest.iter().all(|&c| valid_var_char(c)),
        None => false,
    }
}

/// One element of an interpolated string, as Zend's encaps list holds it.
enum Enc<'a> {
    Lit(Vec<u8>),
    /// `$name` (also the dollar-brace form of a bare name): the only form printed without braces.
    Name(&'a [u8]),
    /// The dollar-brace form of `name[k]`.
    NameDim(&'a [u8], &'a Expression<'a>),
    /// The dollar-brace form of an expression: a variable variable.
    Dyn(&'a Expression<'a>),
    /// `$a[k]` / `$a->p` (simple syntax: a bare key is a string) or `{$expr}`.
    Expr(&'a Expression<'a>, bool),
}

impl<'s> Exporter<'s> {
    fn s(&mut self, t: &str) {
        self.out.extend_from_slice(t.as_bytes());
    }
    fn b(&mut self, t: &[u8]) {
        self.out.extend_from_slice(t);
    }
    fn indent(&mut self, n: usize) {
        for _ in 0..n {
            self.s("    ");
        }
    }

    /// `zend_ast_export_str`: a single-quoted literal.
    fn sq(&mut self, v: &[u8]) {
        self.out.push(b'\'');
        for &c in v {
            if c == b'\'' || c == b'\\' {
                self.out.push(b'\\');
            }
            self.out.push(c);
        }
        self.out.push(b'\'');
    }

    /// `zend_ast_export_qstr`: text inside a quoted (interpolated) string.
    fn qstr(&mut self, quote: u8, v: &[u8]) {
        for &c in v {
            match c {
                b'\n' => self.s("\\n"),
                b'\r' => self.s("\\r"),
                b'\t' => self.s("\\t"),
                0x0c => self.s("\\f"),
                0x0b => self.s("\\v"),
                0x1b => self.s("\\e"),
                c if c < b' ' => {
                    self.s("\\0");
                    self.out.push(b'0' + c / 8);
                    self.out.push(b'0' + c % 8);
                }
                c => {
                    if c == quote || c == b'$' || c == b'\\' {
                        self.out.push(b'\\');
                    }
                    self.out.push(c);
                }
            }
        }
    }

    fn binary(&mut self, l: &Expression, op: &str, r: &Expression, prio: i32, p: (i32, i32, i32), indent: usize) -> R {
        if prio > p.0 {
            self.s("(");
        }
        self.expr(l, p.1, indent)?;
        self.s(op);
        self.expr(r, p.2, indent)?;
        if prio > p.0 {
            self.s(")");
        }
        Some(())
    }

    fn prefix(&mut self, op: &str, e: &Expression, prio: i32, p: (i32, i32), indent: usize) -> R {
        if prio > p.0 {
            self.s("(");
        }
        self.s(op);
        self.expr(e, p.1, indent)?;
        if prio > p.0 {
            self.s(")");
        }
        Some(())
    }

    fn func(&mut self, op: &str, e: &Expression, indent: usize) -> R {
        self.s(op);
        self.s("(");
        self.expr(e, 0, indent)?;
        self.s(")");
        Some(())
    }

    /// `zend_ast_export_ns_name`: a name as written, else the expression.
    fn ns_name(&mut self, e: &Expression, indent: usize) -> R {
        match strip(e) {
            Expression::Identifier(id) => self.b(id.value()),
            Expression::Self_(k) | Expression::Static(k) | Expression::Parent(k) => self.b(k.value),
            other => self.expr(other, 0, indent)?,
        }
        Some(())
    }

    fn variable(&mut self, v: &Variable, indent: usize) -> R {
        match v {
            Variable::Direct(d) => self.b(d.name),
            Variable::Indirect(i) => {
                self.s("$");
                self.var(i.expression, indent)?;
            }
            Variable::Nested(n) => {
                self.s("$");
                self.variable(n.variable, indent)?;
            }
        }
        Some(())
    }

    /// `zend_ast_export_var`: what follows `$`, `->` or `::`.
    fn var(&mut self, e: &Expression, indent: usize) -> R {
        match strip(e) {
            Expression::Literal(Literal::String(l)) => {
                let v = l.value?;
                if valid_var_name(v) {
                    self.b(v);
                } else {
                    self.s("{");
                    self.b(v);
                    self.s("}");
                }
            }
            Expression::Identifier(id) => self.b(id.value()),
            Expression::Variable(v) => self.variable(v, indent)?,
            other => {
                self.s("{");
                self.expr(other, 0, indent)?;
                self.s("}");
            }
        }
        Some(())
    }

    fn member(&mut self, sel: &ClassLikeMemberSelector, indent: usize) -> R {
        match sel {
            ClassLikeMemberSelector::Identifier(l) => self.b(l.value),
            ClassLikeMemberSelector::Variable(v) => self.variable(v, indent)?,
            ClassLikeMemberSelector::Expression(x) => self.var(x.expression, indent)?,
            ClassLikeMemberSelector::Missing(_) => return None,
        }
        Some(())
    }

    fn args(&mut self, list: &ArgumentList, indent: usize) -> R {
        self.s("(");
        for (i, a) in list.arguments.iter().enumerate() {
            if i != 0 {
                self.s(", ");
            }
            self.arg(a, indent)?;
        }
        self.s(")");
        Some(())
    }

    fn arg(&mut self, a: &Argument, indent: usize) -> R {
        match a {
            Argument::Positional(p) => {
                if p.ellipsis.is_some() {
                    self.s("...");
                }
                self.expr(p.value, 20, indent)
            }
            Argument::Named(n) => {
                self.b(n.name.value);
                self.s(": ");
                self.expr(n.value, 20, indent)
            }
        }
    }

    /// `f(...)`: only the first-class callable form.
    fn partial_args(&mut self, list: &PartialArgumentList) -> R {
        let mut it = list.arguments.iter();
        match (it.next(), it.next()) {
            (Some(PartialArgument::VariadicPlaceholder(_)), None) => self.s("(...)"),
            _ => return None,
        }
        Some(())
    }

    fn callee(&mut self, f: &Expression, indent: usize) -> R {
        if matches!(strip(f), Expression::ArrowFunction(_) | Expression::Closure(_)) {
            self.s("(");
            self.ns_name(f, indent)?;
            self.s(")");
            Some(())
        } else {
            self.ns_name(f, indent)
        }
    }

    fn elements<'a>(&mut self, it: impl Iterator<Item = &'a ArrayElement<'a>>, indent: usize) -> R {
        self.s("[");
        for (i, el) in it.enumerate() {
            if i != 0 {
                self.s(", ");
            }
            match el {
                ArrayElement::KeyValue(kv) => {
                    self.expr(kv.key, 80, indent)?;
                    self.s(" => ");
                    self.expr(kv.value, 80, indent)?;
                }
                ArrayElement::Value(v) => self.expr(v.value, 80, indent)?,
                ArrayElement::Variadic(v) => {
                    self.s("...");
                    self.expr(v.value, 20, indent)?;
                }
                ArrayElement::Missing(_) => {}
            }
        }
        self.s("]");
        Some(())
    }

    fn hint(&mut self, h: &Hint) -> R {
        match h {
            Hint::Identifier(id) => self.b(id.value()),
            Hint::Parenthesized(p) => self.hint(p.hint)?,
            Hint::Nullable(n) => {
                self.s("?");
                self.hint(n.hint)?;
            }
            Hint::Union(u) => {
                self.hint(u.left)?;
                self.s("|");
                self.hint(u.right)?;
            }
            Hint::Intersection(i) => {
                self.hint(i.left)?;
                self.s("&");
                self.hint(i.right)?;
            }
            Hint::Array(_) => self.s("array"),
            Hint::Callable(_) => self.s("callable"),
            Hint::Static(_) => self.s("static"),
            Hint::Mixed(_) => self.s("mixed"),
            Hint::Null(k) | Hint::True(k) | Hint::False(k) | Hint::Self_(k) | Hint::Parent(k) => self.b(k.value),
            Hint::Void(l) | Hint::Never(l) | Hint::Float(l) | Hint::Bool(l) | Hint::Integer(l) | Hint::String(l)
            | Hint::Object(l) | Hint::Iterable(l) => self.b(l.value),
        }
        Some(())
    }

    /// `zend_ast_export_attributes` on one line (closures, parameters).
    fn attributes<'a>(&mut self, lists: impl Iterator<Item = &'a AttributeList<'a>>, indent: usize) -> R {
        for list in lists {
            self.s("#[");
            for (i, a) in list.attributes.iter().enumerate() {
                if i != 0 {
                    self.s(", ");
                }
                self.b(a.name.value());
                if let Some(args) = &a.argument_list {
                    self.args(args, indent)?;
                }
            }
            self.s("] ");
        }
        Some(())
    }

    fn params(&mut self, list: &FunctionLikeParameterList, indent: usize) -> R {
        self.s("(");
        for (i, p) in list.parameters.iter().enumerate() {
            if i != 0 {
                self.s(", ");
            }
            self.attributes(p.attribute_lists.iter(), indent)?;
            let has = |f: fn(&Modifier) -> bool| p.modifiers.iter().any(f);
            if has(|m| matches!(m, Modifier::Public(_))) {
                self.s("public ");
            } else if has(|m| matches!(m, Modifier::Protected(_))) {
                self.s("protected ");
            } else if has(|m| matches!(m, Modifier::Private(_))) {
                self.s("private ");
            }
            if has(|m| matches!(m, Modifier::PrivateSet(_))) {
                self.s("private(set) ");
            } else if has(|m| matches!(m, Modifier::ProtectedSet(_))) {
                self.s("protected(set) ");
            } else if has(|m| matches!(m, Modifier::PublicSet(_))) {
                self.s("public(set) ");
            }
            if has(|m| matches!(m, Modifier::Final(_))) {
                self.s("final ");
            }
            if let Some(h) = &p.hint {
                self.hint(h)?;
                self.s(" ");
            }
            if p.ampersand.is_some() {
                self.s("&");
            }
            if p.ellipsis.is_some() {
                self.s("...");
            }
            self.b(p.variable.name);
            if let Some(d) = &p.default_value {
                self.s(" = ");
                self.expr(d.value, 0, indent)?;
            }
            if let Some(h) = &p.hooks {
                self.hooks(h, indent)?;
            }
        }
        self.s(")");
        Some(())
    }

    fn arrow(&mut self, f: &ArrowFunction, parenthesized: bool, indent: usize) -> R {
        if parenthesized {
            self.s("(");
        }
        self.attributes(f.attribute_lists.iter(), indent)?;
        if f.r#static.is_some() {
            self.s("static ");
        }
        self.s("fn");
        if f.ampersand.is_some() {
            self.s("&");
        }
        self.params(&f.parameter_list, indent)?;
        if let Some(r) = &f.return_type_hint {
            self.s(": ");
            self.hint(&r.hint)?;
        }
        self.s(" => ");
        self.expr(f.expression, 0, indent)?;
        if parenthesized {
            self.s(")");
        }
        Some(())
    }

    fn float(&mut self, v: f64) {
        let t = php_types::dtoa::double_to_precision(v, 14);
        let whole = v.is_finite() && !t.iter().any(|c| matches!(c, b'.' | b'e' | b'E'));
        self.b(&t);
        if whole {
            self.s(".0");
        }
    }

    /// The inside of a dollar-brace interpolation: a bare name is the variable itself.
    fn dollar<'a>(e: &'a Expression<'a>) -> Enc<'a> {
        match e {
            Expression::Identifier(id) => Enc::Name(id.value()),
            Expression::ArrayAccess(aa) => match aa.array {
                Expression::Identifier(id) => Enc::NameDim(id.value(), aa.index),
                _ => Enc::Dyn(e),
            },
            e => Enc::Dyn(e),
        }
    }

    /// `zend_ast_export_encaps_list`.
    fn encaps<'a>(&mut self, quote: u8, parts: impl Iterator<Item = &'a StringPart<'a>>, indent: usize) -> R {
        let mut items: Vec<Enc> = Vec::new();
        for part in parts {
            let item = match part {
                StringPart::Literal(l) => {
                    let mut v = super::unescape_double_quoted(l.value, quote == b'"');
                    if quote == b'`' {
                        // (the one escape of its own a backtick string has)
                        let mut i = 0;
                        while i + 1 < v.len() {
                            if v[i] == b'\\' && v[i + 1] == b'`' {
                                v.remove(i);
                            }
                            i += 1;
                        }
                    }
                    if v.is_empty() {
                        continue;
                    }
                    if let Some(Enc::Lit(prev)) = items.last_mut() {
                        prev.extend_from_slice(&v);
                        continue;
                    }
                    Enc::Lit(v)
                }
                StringPart::Expression(Expression::Variable(Variable::Indirect(i))) => Self::dollar(i.expression),
                StringPart::Expression(e) => match e {
                    Expression::Variable(Variable::Direct(d)) => Enc::Name(d.name.get(1..)?),
                    e => Enc::Expr(e, true),
                },
                StringPart::BracedExpression(b) => {
                    let at = b.left_brace.start.offset as usize;
                    if self.src.get(at) == Some(&b'$') || (at > 0 && self.src.get(at - 1) == Some(&b'$')) {
                        Self::dollar(b.expression)
                    } else {
                        match strip(b.expression) {
                            Expression::Variable(Variable::Direct(d)) => Enc::Name(d.name.get(1..)?),
                            e => Enc::Expr(e, false),
                        }
                    }
                }
            };
            items.push(item);
        }
        for i in 0..items.len() {
            match &items[i] {
                Enc::Lit(v) => {
                    let v = v.clone();
                    self.qstr(quote, &v);
                }
                Enc::Name(n) => {
                    let braces = matches!(items.get(i + 1), Some(Enc::Lit(next)) if next.first().is_some_and(|&c| c == b'[' || valid_var_char(c)));
                    let n = *n;
                    if braces {
                        self.s("{$");
                        self.b(n);
                        self.s("}");
                    } else {
                        self.s("$");
                        self.b(n);
                    }
                }
                Enc::NameDim(n, k) => {
                    let (n, k) = (*n, *k);
                    self.s("{$");
                    self.b(n);
                    self.s("[");
                    self.expr(k, 0, indent)?;
                    self.s("]}");
                }
                Enc::Dyn(e) => {
                    let e = *e;
                    // (a variable named by a literal is a plain variable to Zend: braces only if the text goes on)
                    let bare = matches!(strip(e), Expression::Literal(Literal::String(_)))
                        && !matches!(items.get(i + 1), Some(Enc::Lit(next)) if next.first().is_some_and(|&c| c == b'[' || valid_var_char(c)));
                    self.s(if bare { "$" } else { "{$" });
                    self.var(e, indent)?;
                    if !bare {
                        self.s("}");
                    }
                }
                Enc::Expr(e, simple) => {
                    let (e, simple) = (*e, *simple);
                    self.s("{");
                    match e {
                        // "$a[key]": the bare key is a string
                        Expression::ArrayAccess(aa) if simple => {
                            self.expr(aa.array, 260, indent)?;
                            self.s("[");
                            match aa.index {
                                Expression::Identifier(id) => self.sq(id.value()),
                                Expression::ConstantAccess(c) => self.sq(c.name.value()),
                                k => self.expr(k, 0, indent)?,
                            }
                            self.s("]");
                        }
                        e => self.expr(e, 0, indent)?,
                    }
                    self.s("}");
                }
            }
        }
        Some(())
    }

    /// A literal as the parser's constant folding of `.` sees it (`zend_ast_create_concat_op`): its string value.
    fn folded(e: &Expression) -> Option<Vec<u8>> {
        match strip(e) {
            Expression::Literal(Literal::String(s)) => Some(s.value?.to_vec()),
            Expression::Literal(Literal::Integer(i)) => Some(match i64::try_from(i.value?) {
                Ok(v) => v.to_string().into_bytes(),
                Err(_) => php_types::dtoa::double_to_precision(i.value? as f64, 14),
            }),
            Expression::Literal(Literal::Float(f)) => Some(php_types::dtoa::double_to_precision(f.value.0, 14)),
            Expression::Binary(b) if matches!(b.operator, BinaryOperator::StringConcat(_)) => {
                let (mut l, r) = (Self::folded(b.lhs)?, Self::folded(b.rhs)?);
                l.extend_from_slice(&r);
                Some(l)
            }
            _ => None,
        }
    }

    fn expr(&mut self, e: &Expression, prio: i32, indent: usize) -> R {
        // (`print 'x' and 0` is `(print 'x') and 0`: see lower/low_prec)
        if let Some(b) = super::low_prec::tail_low(e) {
            let (op, p) = match b.operator {
                BinaryOperator::LowAnd(_) => (" && ", (130, 130, 131)),
                BinaryOperator::LowOr(_) => (" || ", (120, 120, 121)),
                _ => (" xor ", (40, 40, 41)),
            };
            if prio > p.0 {
                self.s("(");
            }
            super::low_prec::with_cut(b, || self.expr(e, p.1, indent))?;
            self.s(op);
            self.expr(b.rhs, p.2, indent)?;
            if prio > p.0 {
                self.s(")");
            }
            return Some(());
        }
        match e {
            Expression::Parenthesized(p) => {
                return match strip(p.expression) {
                    Expression::ArrowFunction(f) => self.arrow(f, true, indent),
                    inner => self.expr(inner, prio, indent),
                };
            }
            Expression::Literal(l) => match l {
                Literal::String(s) => self.sq(s.value?),
                Literal::Integer(i) => match i64::try_from(i.value?) {
                    Ok(v) => self.s(&v.to_string()),
                    Err(_) => self.float(i.value? as f64),
                },
                Literal::Float(f) => self.float(f.value.0),
                Literal::True(k) | Literal::False(k) | Literal::Null(k) => self.b(k.value),
            },
            Expression::ConstantAccess(c) => self.b(c.name.value()),
            Expression::Identifier(id) => self.b(id.value()),
            Expression::Self_(k) | Expression::Static(k) | Expression::Parent(k) => self.b(k.value),
            Expression::Variable(v) => self.variable(v, indent)?,
            Expression::MagicConstant(m) => self.s(match m {
                MagicConstant::Line(_) => "__LINE__",
                MagicConstant::File(_) => "__FILE__",
                MagicConstant::Directory(_) => "__DIR__",
                MagicConstant::Trait(_) => "__TRAIT__",
                MagicConstant::Method(_) => "__METHOD__",
                MagicConstant::Function(_) => "__FUNCTION__",
                MagicConstant::Property(_) => "__PROPERTY__",
                MagicConstant::Namespace(_) => "__NAMESPACE__",
                MagicConstant::Class(_) => "__CLASS__",
            }),
            Expression::Binary(b) => {
                if matches!(b.operator, BinaryOperator::StringConcat(_)) {
                    if let Some(v) = Self::folded(e) {
                        self.sq(&v);
                        return Some(());
                    }
                }
                let (op, p) = match &b.operator {
                    BinaryOperator::Addition(_) => (" + ", (200, 200, 201)),
                    BinaryOperator::Subtraction(_) => (" - ", (200, 200, 201)),
                    BinaryOperator::Multiplication(_) => (" * ", (210, 210, 211)),
                    BinaryOperator::Division(_) => (" / ", (210, 210, 211)),
                    BinaryOperator::Modulo(_) => (" % ", (210, 210, 211)),
                    BinaryOperator::LeftShift(_) => (" << ", (190, 190, 191)),
                    BinaryOperator::RightShift(_) => (" >> ", (190, 190, 191)),
                    BinaryOperator::StringConcat(_) => (" . ", (185, 185, 186)),
                    BinaryOperator::BitwiseOr(_) => (" | ", (140, 140, 141)),
                    BinaryOperator::BitwiseAnd(_) => (" & ", (160, 160, 161)),
                    BinaryOperator::BitwiseXor(_) => (" ^ ", (150, 150, 151)),
                    BinaryOperator::Identical(_) => (" === ", (170, 171, 171)),
                    BinaryOperator::NotIdentical(_) => (" !== ", (170, 171, 171)),
                    BinaryOperator::Equal(_) => (" == ", (170, 171, 171)),
                    BinaryOperator::NotEqual(_) | BinaryOperator::AngledNotEqual(_) => (" != ", (170, 171, 171)),
                    BinaryOperator::LessThan(_) => (" < ", (180, 181, 181)),
                    BinaryOperator::LessThanOrEqual(_) => (" <= ", (180, 181, 181)),
                    BinaryOperator::GreaterThan(_) => (" > ", (180, 181, 181)),
                    BinaryOperator::GreaterThanOrEqual(_) => (" >= ", (180, 181, 181)),
                    BinaryOperator::Spaceship(_) => (" <=> ", (180, 181, 181)),
                    BinaryOperator::Exponentiation(_) => (" ** ", (250, 251, 250)),
                    BinaryOperator::NullCoalesce(_) => (" ?? ", (110, 111, 110)),
                    BinaryOperator::And(_) | BinaryOperator::LowAnd(_) => (" && ", (130, 130, 131)),
                    BinaryOperator::Or(_) | BinaryOperator::LowOr(_) => (" || ", (120, 120, 121)),
                    BinaryOperator::LowXor(_) => (" xor ", (40, 40, 41)),
                    BinaryOperator::Instanceof(_) => {
                        self.expr(b.lhs, 0, indent)?;
                        self.s(" instanceof ");
                        // (a constant string on the right is a fully qualified class name)
                        if let Some(v) = Self::folded(b.rhs) {
                            self.s("\\");
                            self.b(&v);
                            return Some(());
                        }
                        return self.ns_name(b.rhs, indent);
                    }
                };
                return self.binary(b.lhs, op, b.rhs, prio, p, indent);
            }
            Expression::Pipe(p) => return self.binary(p.input, " |> ", p.callable, prio, (183, 183, 184), indent),
            Expression::Assignment(a) => {
                let op = match a.operator {
                    AssignmentOperator::Assign(_) => {
                        if let Expression::UnaryPrefix(u) = strip(a.rhs) {
                            if matches!(u.operator, UnaryPrefixOperator::Reference(_)) {
                                return self.binary(a.lhs, " =& ", u.operand, prio, (90, 91, 90), indent);
                            }
                        }
                        " = "
                    }
                    AssignmentOperator::Addition(_) => " += ",
                    AssignmentOperator::Subtraction(_) => " -= ",
                    AssignmentOperator::Multiplication(_) => " *= ",
                    AssignmentOperator::Division(_) => " /= ",
                    AssignmentOperator::Modulo(_) => " %= ",
                    AssignmentOperator::Exponentiation(_) => " **= ",
                    AssignmentOperator::Concat(_) => " .= ",
                    AssignmentOperator::BitwiseAnd(_) => " &= ",
                    AssignmentOperator::BitwiseOr(_) => " |= ",
                    AssignmentOperator::BitwiseXor(_) => " ^= ",
                    AssignmentOperator::LeftShift(_) => " <<= ",
                    AssignmentOperator::RightShift(_) => " >>= ",
                    AssignmentOperator::Coalesce(_) => " ??= ",
                };
                return self.binary(a.lhs, op, a.rhs, prio, (90, 91, 90), indent);
            }
            Expression::UnaryPrefix(u) => {
                let op = match &u.operator {
                    UnaryPrefixOperator::Reference(_) => {
                        self.s("&");
                        return self.expr(u.operand, prio, indent);
                    }
                    UnaryPrefixOperator::ErrorControl(_) => "@",
                    UnaryPrefixOperator::ArrayCast(..) => "(array)",
                    UnaryPrefixOperator::BoolCast(..) | UnaryPrefixOperator::BooleanCast(..) => "(bool)",
                    UnaryPrefixOperator::DoubleCast(..) | UnaryPrefixOperator::RealCast(..) | UnaryPrefixOperator::FloatCast(..) => "(float)",
                    UnaryPrefixOperator::IntCast(..) | UnaryPrefixOperator::IntegerCast(..) => "(int)",
                    UnaryPrefixOperator::ObjectCast(..) => "(object)",
                    UnaryPrefixOperator::UnsetCast(..) => "(unset)",
                    UnaryPrefixOperator::StringCast(..) | UnaryPrefixOperator::BinaryCast(..) => "(string)",
                    UnaryPrefixOperator::VoidCast(..) => "(void)",
                    UnaryPrefixOperator::BitwiseNot(_) => "~",
                    UnaryPrefixOperator::Not(_) => "!",
                    UnaryPrefixOperator::PreIncrement(_) => "++",
                    UnaryPrefixOperator::PreDecrement(_) => "--",
                    UnaryPrefixOperator::Plus(_) => "+",
                    UnaryPrefixOperator::Negation(_) => "-",
                };
                return self.prefix(op, u.operand, prio, (240, 241), indent);
            }
            Expression::UnaryPostfix(u) => {
                if prio > 240 {
                    self.s("(");
                }
                self.expr(u.operand, 241, indent)?;
                self.s(match u.operator {
                    UnaryPostfixOperator::PostIncrement(_) => "++",
                    UnaryPostfixOperator::PostDecrement(_) => "--",
                });
                if prio > 240 {
                    self.s(")");
                }
            }
            Expression::Conditional(c) => {
                if prio > 100 {
                    self.s("(");
                }
                self.expr(c.condition, 100, indent)?;
                match c.then {
                    Some(t) => {
                        self.s(" ? ");
                        self.expr(t, 101, indent)?;
                        self.s(" : ");
                    }
                    None => self.s(" ?: "),
                }
                self.expr(c.r#else, 101, indent)?;
                if prio > 100 {
                    self.s(")");
                }
            }
            Expression::Array(a) => self.elements(a.elements.iter(), indent)?,
            Expression::LegacyArray(a) => self.elements(a.elements.iter(), indent)?,
            Expression::List(a) => self.elements(a.elements.iter(), indent)?,
            Expression::ArrayAccess(a) => {
                self.expr(a.array, 260, indent)?;
                self.s("[");
                self.expr(a.index, 0, indent)?;
                self.s("]");
            }
            Expression::ArrayAppend(a) => {
                self.expr(a.array, 260, indent)?;
                self.s("[]");
            }
            Expression::CompositeString(CompositeString::Interpolated(i)) => {
                self.s("\"");
                self.encaps(b'"', i.parts.iter(), indent)?;
                self.s("\"");
            }
            Expression::CompositeString(CompositeString::ShellExecute(x)) => {
                self.s("`");
                self.encaps(b'`', x.parts.iter(), indent)?;
                self.s("`");
            }
            Expression::CompositeString(_) => return None,
            Expression::Match(m) => {
                self.s("match (");
                self.expr(m.expression, 0, indent)?;
                self.s(") {\n");
                for arm in m.arms.iter() {
                    self.indent(indent + 1);
                    let body = match arm {
                        MatchArm::Expression(a) => {
                            for (i, c) in a.conditions.iter().enumerate() {
                                if i != 0 {
                                    self.s(", ");
                                }
                                self.expr(c, 0, indent + 1)?;
                            }
                            self.s(" => ");
                            a.expression
                        }
                        MatchArm::Default(d) => {
                            self.s("default => ");
                            d.expression
                        }
                    };
                    self.expr(body, 0, 0)?;
                    self.s(",\n");
                }
                self.indent(indent);
                self.s("}");
            }
            Expression::Yield(y) => match y {
                Yield::Value(v) => {
                    if prio > 70 {
                        self.s("(");
                    }
                    self.s("yield ");
                    if let Some(v) = v.value {
                        self.expr(super::low_prec::eff(v), 70, indent)?;
                    }
                    if prio > 70 {
                        self.s(")");
                    }
                }
                Yield::Pair(p) => {
                    if prio > 70 {
                        self.s("(");
                    }
                    self.s("yield ");
                    self.expr(p.key, 70, indent)?;
                    self.s(" => ");
                    self.expr(super::low_prec::eff(p.value), 70, indent)?;
                    if prio > 70 {
                        self.s(")");
                    }
                }
                Yield::From(f) => return self.prefix("yield from ", super::low_prec::eff(f.iterator), prio, (85, 86), indent),
            },
            Expression::Construct(c) => match c {
                // (the parser chains an isset of several values as a conjunction of single ones)
                Construct::Isset(i) => {
                    let n = i.values.len();
                    if n > 1 && prio > 130 {
                        self.s("(");
                    }
                    for (k, v) in i.values.iter().enumerate() {
                        if k != 0 {
                            self.s(" && ");
                        }
                        self.func("isset", v, indent)?;
                    }
                    if n > 1 && prio > 130 {
                        self.s(")");
                    }
                }
                Construct::Empty(x) => self.func("empty", x.value, indent)?,
                Construct::Eval(x) => self.func("eval", x.value, indent)?,
                Construct::Include(x) => self.func("include", x.value, indent)?,
                Construct::IncludeOnce(x) => self.func("include_once", x.value, indent)?,
                Construct::Require(x) => self.func("require", x.value, indent)?,
                Construct::RequireOnce(x) => self.func("require_once", x.value, indent)?,
                Construct::Print(x) => return self.prefix("print ", super::low_prec::eff(x.value), prio, (60, 61), indent),
                // (8.4: exit / die are a call of the function \exit)
                Construct::Exit(x) => {
                    self.s("\\exit");
                    match &x.arguments {
                        Some(a) => self.args(a, indent)?,
                        None => self.s("()"),
                    }
                }
                Construct::Die(x) => {
                    self.s("\\exit");
                    match &x.arguments {
                        Some(a) => self.args(a, indent)?,
                        None => self.s("()"),
                    }
                }
            },
            Expression::Throw(t) => {
                self.s("throw ");
                return self.expr(t.exception, prio, indent);
            }
            // (8.5: a clone expression is a call of the function \clone)
            Expression::Clone(c) => {
                self.s("\\clone(");
                self.expr(c.object, 20, indent)?;
                self.s(")");
            }
            Expression::Call(c) => match c {
                Call::Function(f) => {
                    self.callee(f.function, indent)?;
                    self.args(&f.argument_list, indent)?;
                }
                Call::Method(m) => {
                    self.expr(m.object, 0, indent)?;
                    self.s("->");
                    self.member(&m.method, indent)?;
                    self.args(&m.argument_list, indent)?;
                }
                Call::NullSafeMethod(m) => {
                    self.expr(m.object, 0, indent)?;
                    self.s("?->");
                    self.member(&m.method, indent)?;
                    self.args(&m.argument_list, indent)?;
                }
                Call::StaticMethod(m) => {
                    self.ns_name(m.class, indent)?;
                    self.s("::");
                    self.member(&m.method, indent)?;
                    self.args(&m.argument_list, indent)?;
                }
            },
            Expression::PartialApplication(p) => match p {
                PartialApplication::Function(f) => {
                    self.callee(f.function, indent)?;
                    self.partial_args(&f.argument_list)?;
                }
                PartialApplication::Method(m) => {
                    self.expr(m.object, 0, indent)?;
                    self.s("->");
                    self.member(&m.method, indent)?;
                    self.partial_args(&m.argument_list)?;
                }
                PartialApplication::StaticMethod(m) => {
                    self.ns_name(m.class, indent)?;
                    self.s("::");
                    self.member(&m.method, indent)?;
                    self.partial_args(&m.argument_list)?;
                }
            },
            Expression::Access(a) => match a {
                Access::Property(p) => {
                    self.expr(p.object, 0, indent)?;
                    self.s("->");
                    self.member(&p.property, indent)?;
                }
                Access::NullSafeProperty(p) => {
                    self.expr(p.object, 0, indent)?;
                    self.s("?->");
                    self.member(&p.property, indent)?;
                }
                Access::StaticProperty(p) => {
                    self.ns_name(p.class, indent)?;
                    self.s("::");
                    self.variable(&p.property, indent)?;
                }
                Access::ClassConstant(c) => {
                    self.ns_name(c.class, indent)?;
                    self.s("::");
                    match &c.constant {
                        ClassLikeConstantSelector::Identifier(l) => self.b(l.value),
                        ClassLikeConstantSelector::Expression(x) => self.expr(x.expression, 0, indent)?,
                        ClassLikeConstantSelector::Missing(_) => return None,
                    }
                }
            },
            Expression::AnonymousClass(a) => self.anon_class(a, indent)?,
            Expression::Instantiation(n) => {
                self.s("new ");
                self.ns_name(n.class, indent)?;
                match &n.argument_list {
                    Some(a) => self.args(a, indent)?,
                    None => self.s("()"),
                }
            }
            Expression::ArrowFunction(f) => return self.arrow(f, false, indent),
            Expression::Closure(c) => self.closure(c, indent)?,
            // (an anonymous class is not covered; `Expression` is non-exhaustive)
            _ => return None,
        }
        Some(())
    }
}
