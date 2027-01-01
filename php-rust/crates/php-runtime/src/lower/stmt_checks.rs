//! S-195 lot 24 — statements and declarations Zend refuses while compiling: the `use` list of a closure, a second
//! `default`, a `try` alone, variadic parameters, duplicate static variables, `declare`, and the return type of a
//! generator. Messages and lines follow zend_compile.c.

use super::*;

const MODIFY: &str = "$GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax";

fn is_globals(e: &Expression<'_>) -> bool {
    matches!(e, Expression::Variable(Variable::Direct(v)) if v.name == b"$GLOBALS")
}

/// A write target that is $GLOBALS itself, or a list() / [] pattern holding it (an element taken by reference
/// has an error of its own).
fn writes_globals(e: &Expression<'_>) -> bool {
    fn any<'m, 'a: 'm>(els: impl Iterator<Item = &'m ArrayElement<'a>>) -> bool {
        els.into_iter().any(|el| match el { ArrayElement::KeyValue(kv) => writes_globals(kv.value), ArrayElement::Value(v) => writes_globals(v.value), _ => false })
    }
    match e {
        _ if is_globals(e) => true,
        Expression::Array(a) => any(a.elements.iter()),
        Expression::List(l) => any(l.elements.iter()),
        Expression::LegacyArray(a) => any(a.elements.iter()),
        _ => false,
    }
}

/// A [] / list() pattern with an element taken by reference.
fn by_ref_pattern(e: &Expression<'_>) -> bool {
    fn any<'m, 'a: 'm>(els: impl Iterator<Item = &'m ArrayElement<'a>>) -> bool {
        els.into_iter().any(|el| {
            let v = match el { ArrayElement::KeyValue(kv) => kv.value, ArrayElement::Value(v) => v.value, _ => return false };
            matches!(v, Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_))) || by_ref_pattern(v)
        })
    }
    match e {
        Expression::Array(a) => any(a.elements.iter()),
        Expression::List(l) => any(l.elements.iter()),
        Expression::LegacyArray(a) => any(a.elements.iter()),
        _ => false,
    }
}

/// A variable whose chain of dimensions and properties holds a nullsafe step: no reference can be taken of it.
fn nullsafe_variable(e: &Expression<'_>) -> bool {
    let mut cur = e;
    loop {
        cur = match cur {
            Expression::ArrayAccess(a) => a.array,
            Expression::ArrayAppend(a) => a.array,
            Expression::Access(Access::Property(p)) => p.object,
            Expression::Access(Access::NullSafeProperty(_)) => return true,
            Expression::Call(Call::NullSafeMethod(_)) => return !std::ptr::eq(cur, e),
            _ => return false,
        };
    }
}

const AUTO_GLOBALS: [&[u8]; 9] = [b"$GLOBALS", b"$_GET", b"$_POST", b"$_COOKIE", b"$_SERVER", b"$_ENV", b"$_REQUEST", b"$_FILES", b"$_SESSION"];

/// The static variables a function body declares (not those of the functions and classes nested in it): the first
/// name declared twice, with where.
fn statics<'arena>(node: Node<'_, 'arena>, seen: &mut Vec<&'arena [u8]>, twice: &mut Option<(&'arena [u8], u32)>) {
    match node {
        Node::Function(_) | Node::Closure(_) | Node::ArrowFunction(_) | Node::Method(_) => return,
        Node::Class(_) | Node::AnonymousClass(_) | Node::Interface(_) | Node::Trait(_) | Node::Enum(_) => return,
        Node::Static(s) => {
            for item in s.items.iter() {
                let name = match item { StaticItem::Abstract(a) => a.variable.name, StaticItem::Concrete(c) => c.variable.name };
                if seen.contains(&name) { twice.get_or_insert((name, s.r#static.span.start.offset)); } else { seen.push(name); }
            }
        }
        _ => {}
    }
    node.visit_children(|c| statics(c, seen, twice));
}

impl<'ast, 'arena> Checker<'ast, 'arena> {
    /// Some(true): the type admits a Generator; Some(false): it surely does not; None: this pass cannot tell.
    pub(super) fn admits_generator(&self, h: &Hint<'arena>) -> Option<bool> {
        match h {
            Hint::Parenthesized(p) => self.admits_generator(p.hint),
            Hint::Nullable(n) => self.admits_generator(n.hint),
            Hint::Union(u) => match (self.admits_generator(u.left), self.admits_generator(u.right)) {
                (Some(true), _) | (_, Some(true)) => Some(true),
                (Some(false), Some(false)) => Some(false),
                _ => None,
            },
            Hint::Mixed(_) | Hint::Iterable(_) | Hint::Object(_) => Some(true),
            Hint::Void(_) | Hint::Never(_) | Hint::Null(_) | Hint::True(_) | Hint::False(_) | Hint::Array(_) | Hint::Callable(_) | Hint::Bool(_) | Hint::Integer(_) | Hint::Float(_) | Hint::String(_) => Some(false),
            Hint::Identifier(id) => {
                let name: Vec<u8> = match id {
                    Identifier::FullyQualified(f) => f.value.strip_prefix(b"\\").unwrap_or(f.value).to_vec(),
                    Identifier::Local(_) if self.opaque => return None,
                    Identifier::Local(l) => match self.uses.iter().rev().find(|(alias, _)| alias.eq_ignore_ascii_case(l.value)) {
                        Some((_, full)) => full.clone(),
                        None if self.s.ns.is_empty() => l.value.to_vec(),
                        None => return None,
                    },
                    _ => return None,
                };
                Some([&b"Generator"[..], b"Traversable", b"Iterator"].iter().any(|n| name.eq_ignore_ascii_case(n)))
            }
            _ => None,
        }
    }

    /// What zend_compile_func_decl refuses of a function, method or closure as a whole.
    fn function_like(&mut self, params: &FunctionLikeParameterList<'arena>, ret: Option<&FunctionLikeReturnTypeHint<'arena>>, body: Node<'ast, 'arena>, lexical: &[&'arena [u8]], off: u32) {
        let mut variadic = false;
        for p in params.parameters.iter() {
            let at = p.variable.span.start.offset;
            if AUTO_GLOBALS.contains(&p.variable.name) {
                return self.fail(format!("Cannot re-assign auto-global variable {}", lossy(&p.variable.name[1..])), at);
            }
            if variadic { return self.fail("Only the last parameter can be variadic".into(), at); }
            if p.ellipsis.is_some() {
                variadic = true;
                if p.default_value.is_some() { return self.fail("Variadic parameter cannot have a default value".into(), at); }
            }
        }
        if let Some(r) = ret {
            if has_yield(body) && self.admits_generator(&r.hint) == Some(false) {
                if let Some(t) = self.type_text(&r.hint, false) {
                    return self.fail(format!("Generator return type must be a supertype of Generator, {t} given"), off);
                }
            }
        }
        let (mut seen, mut twice) = (lexical.to_vec(), None);
        statics(body, &mut seen, &mut twice);
        if let Some((name, at)) = twice { self.later(format!("Duplicate declaration of static variable {}", lossy(name)), at); }
    }

    fn declare(&mut self, d: &Declare<'arena>) {
        let off = d.declare.span.start.offset;
        for item in d.items.iter() {
            let name = item.name.value;
            // (S-195 lot 47) zend_handle_encoding_declaration judges the value while parsing, zend_compile_declare the place.
            if name.eq_ignore_ascii_case(b"encoding") {
                let line = 1 + self.src[..(off as usize).min(self.src.len())].iter().filter(|b| **b == b'\n').count() as u32;
                let number = match item.value {
                    Expression::Literal(Literal::Integer(i)) => Some(match i.value.and_then(|v| i64::try_from(v).ok()) { Some(v) => php_types::Zval::Long(v), None => self.src.get(i.span.start.offset as usize..i.span.end.offset as usize).and_then(|t| std::str::from_utf8(t).ok()).and_then(|t| t.parse::<f64>().ok()).map_or(php_types::Zval::Null, php_types::Zval::Double) }),
                    Expression::Literal(Literal::Float(f)) => Some(php_types::Zval::Double(f.value.0)),
                    Expression::Literal(Literal::String(_)) => None,
                    // (What the parser folds — a concatenation of literals — is a literal too: nothing is said of it.)
                    Expression::Binary(_) | Expression::Parenthesized(_) => continue,
                    _ => return self.fail_parse("Encoding must be a literal".into(), off),
                };
                if !crate::ZEND_MULTIBYTE.load(std::sync::atomic::Ordering::Relaxed) {
                    crate::lower::dollar_brace::note_compile(0, line, true, "declare(encoding=...) ignored because Zend multibyte feature is turned off by settings".into());
                } else if let Some(n) = number.filter(|n| !matches!(n, php_types::Zval::Null)) {
                    // (A name is judged by the encodings of the build: left unsaid here.)
                    crate::lower::dollar_brace::note_compile(0, line, true, format!("Unsupported encoding [{}]", lossy(php_types::convert::to_zstr(&n, &mut Default::default()).as_bytes())));
                }
                if !self.lead.contains(&off) {
                    return self.fail("Encoding declaration pragma must be the very first statement in the script".into(), off);
                }
                continue;
            }
            if matches!(item.value, Expression::ConstantAccess(_) | Expression::Identifier(_)) {
                return self.fail(format!("declare({}) value must be a literal", lossy(name)), off);
            }
            if !name.eq_ignore_ascii_case(b"strict_types") { continue; }
            if !self.lead.contains(&off) {
                return self.fail("strict_types declaration must be the very first statement in the script".into(), off);
            }
            if !matches!(d.body, DeclareBody::Statement(Statement::Noop(_))) {
                return self.fail("strict_types declaration must not use block mode".into(), off);
            }
            if let Expression::Literal(Literal::Integer(i)) = item.value {
                if !matches!(i.value, Some(0 | 1)) { return self.fail("strict_types declaration must have 0 or 1 as its value".into(), off); }
            }
        }
    }

    /// A value a by-reference function returns or yields.
    fn by_ref_value(&mut self, value: Option<&Expression<'arena>>, off: u32) {
        if self.s.by_ref && value.is_some_and(nullsafe_variable) { self.fail("Cannot take reference of a nullsafe chain".into(), off); }
    }

    fn namespace(&mut self, n: &Namespace<'arena>) {
        let off = n.namespace.span.start.offset;
        let braced = matches!(n.body, NamespaceBody::BraceDelimited(_));
        if let Some(name) = n.name.as_ref().map(|i| i.value()).filter(|v| v.eq_ignore_ascii_case(b"namespace")) {
            return self.fail(format!("Cannot use '{}' as namespace name", lossy(name)), off);
        }
        if self.s.braced { return self.fail("Namespace declarations cannot be nested".into(), off); }
        if self.ns_braced.is_some_and(|b| b != braced) {
            return self.fail("Cannot mix bracketed namespace declarations with unbracketed namespace declarations".into(), off);
        }
        self.ns_braced = Some(braced);
        self.s.braced = braced;
    }

    pub(super) fn statements(&mut self, node: Node<'ast, 'arena>) {
        let off = node.span().start.offset;
        match node {
            Node::Function(f) => self.s.by_ref = f.ampersand.is_some(),
            Node::Method(m) => self.s.by_ref = m.ampersand.is_some(),
            Node::Closure(c) => self.s.by_ref = c.ampersand.is_some(),
            Node::ArrowFunction(a) => {
                self.s.by_ref = a.ampersand.is_some();
                self.by_ref_value(Some(a.expression), off);
            }
            _ => {}
        }
        match node {
            Node::Namespace(n) => self.namespace(n),
            Node::Return(r) => self.by_ref_value(r.value, off),
            Node::Yield(Yield::Value(y)) => self.by_ref_value(y.value, off),
            Node::Yield(Yield::Pair(y)) => self.by_ref_value(Some(y.value), off),
            Node::Yield(Yield::From(_)) if self.s.by_ref => self.fail("Cannot use \"yield from\" inside a by-reference generator".into(), off),
            Node::Assignment(a) => {
                let assign = matches!(a.operator, AssignmentOperator::Assign(_));
                if writes_globals(a.lhs) { return self.fail(MODIFY.into(), off); }
                if matches!(a.lhs, Expression::ArrayAppend(p) if is_globals(p.array)) { return self.fail("Cannot append to $GLOBALS".into(), off); }
                if assign && matches!(a.rhs, Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)) && is_globals(u.operand)) {
                    return self.fail("Cannot acquire reference to $GLOBALS".into(), off);
                }
                if assign && by_ref_pattern(a.lhs) && nullsafe_variable(a.rhs) { return self.fail("Cannot take reference of a nullsafe chain".into(), off); }
                if matches!(a.operator, AssignmentOperator::Coalesce(_)) && is_this(a.lhs) { return self.fail("Cannot re-assign $this".into(), off); }
            }
            Node::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::PreIncrement(_) | UnaryPrefixOperator::PreDecrement(_)) && is_globals(u.operand) => self.fail(MODIFY.into(), off),
            Node::UnaryPostfix(u) if is_globals(u.operand) => self.fail(MODIFY.into(), off),
            Node::Unset(u) if u.values.iter().any(|v| is_globals(v)) => self.fail(MODIFY.into(), off),
            Node::Foreach(f) => {
                let (value, key) = match &f.target { ForeachTarget::Value(v) => (v.value, None), ForeachTarget::KeyValue(kv) => (kv.value, Some(kv.key)) };
                let value = match value { Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)) => u.operand, v => v };
                if writes_globals(value) || key.is_some_and(writes_globals) { self.fail(MODIFY.into(), off); }
            }
            _ => {}
        }
        match node {
            // The declares that open the script (a shebang line is not a statement for Zend).
            Node::Program(p) => {
                for s in p.statements.iter() {
                    match s {
                        Statement::OpeningTag(_) | Statement::ClosingTag(_) | Statement::Noop(_) => {}
                        Statement::Inline(i) if i.value.starts_with(b"#!") || i.value.iter().all(|b| *b == b'\n' || *b == b'\r') => {}
                        Statement::Declare(d) => self.lead.push(d.declare.span.start.offset),
                        _ => break,
                    }
                }
                // After a namespace { } block only another one may follow.
                let mut braced = false;
                for s in p.statements.iter() {
                    match s {
                        Statement::Namespace(n) => braced = braced || matches!(n.body, NamespaceBody::BraceDelimited(_)),
                        Statement::Declare(_) | Statement::OpeningTag(_) | Statement::ClosingTag(_) | Statement::Inline(_) | Statement::Noop(_) | Statement::HaltCompiler(_) => {}
                        s if braced => { self.later("No code may exist outside of namespace {}".into(), s.span().start.offset); break; }
                        _ => {}
                    }
                }
            }
            Node::Declare(d) => self.declare(d),
            Node::Function(f) => {
                if f.name.value.eq_ignore_ascii_case(b"assert") {
                    return self.fail("Defining a custom assert() function is not allowed, as the function has special semantics".into(), f.function.span.start.offset);
                }
                self.function_like(&f.parameter_list, f.return_type_hint.as_ref(), Node::Block(&f.body), &[], f.function.span.start.offset)
            }
            Node::Method(m) => self.function_like(&m.parameter_list, m.return_type_hint.as_ref(), Node::MethodBody(&m.body), &[], m.function.span.start.offset),
            Node::ArrowFunction(a) => self.function_like(&a.parameter_list, None, Node::Expression(a.expression), &[], a.r#fn.span.start.offset),
            Node::Closure(c) => {
                let off = c.function.span.start.offset;
                let mut lexical: Vec<&'arena [u8]> = Vec::new();
                for v in c.use_clause.iter().flat_map(|u| u.variables.iter()) {
                    let name = v.variable.name;
                    if AUTO_GLOBALS.contains(&name) { return self.fail("Cannot use auto-global as lexical variable".into(), off); }
                    if lexical.contains(&name) { return self.fail(format!("Cannot use variable {} twice", lossy(name)), off); }
                    if c.parameter_list.parameters.iter().any(|p| p.variable.name == name) {
                        return self.fail(format!("Cannot use lexical variable {} as a parameter name", lossy(name)), off);
                    }
                    lexical.push(name);
                }
                self.function_like(&c.parameter_list, c.return_type_hint.as_ref(), Node::Block(&c.body), &lexical, off);
            }
            Node::Match(m) => {
                let mut defaults = m.arms.iter().filter_map(|a| match a { MatchArm::Default(d) => Some(d.default.span.start.offset), _ => None });
                if let Some(second) = defaults.nth(1) { self.fail("Match expressions may only contain one default arm".into(), second); }
            }
            Node::Switch(s) => {
                let mut defaults = s.body.cases().iter().filter_map(|c| match c { SwitchCase::Default(d) => Some(d.default.span.start.offset), _ => None });
                if let Some(second) = defaults.nth(1) { self.fail("Switch statements may only contain one default clause".into(), second); }
            }
            Node::Try(t) if t.catch_clauses.is_empty() && t.finally_clause.is_none() => self.fail("Cannot use try without catch or finally".into(), t.r#try.span.start.offset),
            _ => {}
        }
    }
}
