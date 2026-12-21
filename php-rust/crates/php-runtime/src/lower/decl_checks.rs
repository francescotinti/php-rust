//! Declarations judged while compiling (S-195, cure 101): properties (zend_compile_prop_decl), class
//! constants (zend_compile_class_const_decl) and parameters (zend_compile_params).
//!
//! Zend judges each after its type compiled, so the judgement runs when the walk LEAVES the node; only the
//! redefinition of a parameter comes before its type. A default value is judged only when it is a literal:
//! Zend also folds expressions and internal constants while compiling, and there this pass stays silent.

use super::type_checks::{shape, ARRAY, CALLABLE, FALSE, FLOAT, INT, NEVER, NULL, STRING, TRUE, VOID};
use super::*;

#[derive(Clone, Copy, PartialEq)]
enum Lit { Null, True, False, Int, Float, Str, Array }

fn lit(e: &Expression<'_>) -> Option<Lit> {
    Some(match e {
        Expression::Parenthesized(p) => lit(p.expression)?,
        Expression::Literal(Literal::Null(_)) => Lit::Null,
        Expression::Literal(Literal::True(_)) => Lit::True,
        Expression::Literal(Literal::False(_)) => Lit::False,
        // An integer literal past PHP_INT_MAX is a float.
        Expression::Literal(Literal::Integer(i)) => if i.value? <= i64::MAX as u64 { Lit::Int } else { Lit::Float },
        Expression::Literal(Literal::Float(_)) => Lit::Float,
        Expression::Literal(Literal::String(_)) => Lit::Str,
        Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Negation(_) | UnaryPrefixOperator::Plus(_)) => {
            match lit(u.operand)? { n @ (Lit::Int | Lit::Float) => n, _ => return None }
        }
        Expression::Array(a) => elements(a.elements.iter())?,
        Expression::LegacyArray(a) => elements(a.elements.iter())?,
        _ => return None,
    })
}

fn elements<'m, 'a: 'm>(els: impl Iterator<Item = &'m ArrayElement<'a>>) -> Option<Lit> {
    for e in els {
        match e {
            ArrayElement::KeyValue(kv) => { lit(kv.key)?; lit(kv.value)?; }
            ArrayElement::Value(v) => { lit(v.value)?; }
            _ => return None,
        }
    }
    Some(Lit::Array)
}

/// zend_is_valid_default_value.
fn fits(mask: u32, v: Lit) -> bool {
    let bit = match v { Lit::Null => NULL, Lit::True => TRUE, Lit::False => FALSE, Lit::Int => INT, Lit::Float => FLOAT, Lit::Str => STRING, Lit::Array => ARRAY };
    mask & bit != 0 || (v == Lit::Int && mask & FLOAT != 0)
}

/// zend_zval_value_name; zend_zval_type_name says bool for both booleans.
fn value_name(v: Lit, by_type: bool) -> &'static str {
    match v {
        Lit::Null => "null",
        Lit::True | Lit::False if by_type => "bool",
        Lit::True => "true",
        Lit::False => "false",
        Lit::Int => "int",
        Lit::Float => "float",
        Lit::Str => "string",
        Lit::Array => "array",
    }
}

fn has(mods: &Sequence<'_, Modifier<'_>>, want: fn(&Modifier<'_>) -> bool) -> bool {
    mods.iter().any(want)
}

fn at(hint: Option<&Hint<'_>>, variable: &DirectVariable<'_>) -> u32 {
    hint.map_or(variable.span.start.offset, |h| h.span().start.offset)
}

impl<'ast, 'arena> Checker<'ast, 'arena> {
    /// What a node sets for the declarations under it; the one check Zend makes before a parameter's type.
    pub(super) fn entering(&mut self, node: Node<'ast, 'arena>) {
        match node {
            Node::Method(m) => self.s.method = Some(m),
            Node::Function(_) | Node::Closure(_) | Node::ArrowFunction(_) => self.s.method = None,
            Node::FunctionLikeParameterList(l) => self.s.params = Some(l),
            Node::FunctionLikeParameter(p) => {
                let Some(list) = self.s.params else { return };
                let start = p.span().start.offset;
                if list.parameters.iter().any(|q| q.span().start.offset < start && q.variable.name == p.variable.name) {
                    let name = lossy(p.variable.name).into_owned();
                    self.fail(format!("Redefinition of parameter {name}"), at(p.hint.as_ref(), &p.variable));
                }
            }
            _ => {}
        }
    }

    /// The judgement of a declaration, once what it holds has been walked.
    pub(super) fn leaving(&mut self, node: Node<'ast, 'arena>) {
        match node {
            Node::PlainProperty(p) => self.property(p),
            Node::ClassLikeConstant(c) => self.class_constant(c),
            Node::FunctionLikeParameter(p) => self.parameter(p),
            _ => {}
        }
    }

    fn property(&mut self, p: &PlainProperty<'arena>) {
        let Some((kind, class)) = self.s.class else { return };
        // Zend refuses the property itself there, before any of this.
        if matches!(kind, Kind::Enum | Kind::Interface) { return; }
        let class = self.class_name(kind, class);
        let hint = p.hint.as_ref();
        let readonly = self.s.ro || has(&p.modifiers, |m| matches!(m, Modifier::Readonly(_)));
        let is_static = has(&p.modifiers, |m| matches!(m, Modifier::Static(_)));
        let Some(first) = p.items.iter().next() else { return };
        let off = at(hint, first.variable());
        for item in p.items.iter() {
            let name = lossy(item.variable().name).into_owned();
            let value = match item { PropertyItem::Concrete(c) => Some(c.value), _ => None };
            let error = 'found: {
                if let Some(h) = hint {
                    let (mask, _) = shape(h);
                    if mask & (VOID | NEVER | CALLABLE) != 0 {
                        break 'found self.type_text(h, false).map(|t| format!("Property {class}::{name} cannot have type {t}"));
                    }
                    if let Some(v) = value.and_then(lit) {
                        if !fits(mask, v) {
                            let Some(t) = self.type_text(h, false) else { break 'found None };
                            if v == Lit::Null && !matches!(h, Hint::Intersection(_)) {
                                let Some(n) = self.type_text(h, true) else { break 'found None };
                                break 'found Some(format!("Default value for property of type {t} may not be null. Use the nullable type {n} to allow null default value"));
                            }
                            break 'found Some(format!("Cannot use {} as default value for property {class}::{name} of type {t}", value_name(v, false)));
                        }
                    }
                }
                if readonly {
                    if hint.is_none() { break 'found Some(format!("Readonly property {class}::{name} must have type")); }
                    if value.is_some() { break 'found Some(format!("Readonly property {class}::{name} cannot have default value")); }
                    if is_static { break 'found Some(format!("Static property {class}::{name} cannot be readonly")); }
                }
                None
            };
            if let Some(message) = error { self.fail(message, off); }
        }
    }

    fn class_constant(&mut self, c: &ClassLikeConstant<'arena>) {
        let (Some((kind, class)), Some(h)) = (self.s.class, c.hint.as_ref()) else { return };
        let class = self.class_name(kind, class);
        let (mask, _) = shape(h);
        for item in c.items.iter() {
            let name = lossy(item.name.value).into_owned();
            let error = if !matches!(h, Hint::Mixed(_)) && mask & (VOID | NEVER | CALLABLE) != 0 {
                self.type_text(h, false).map(|t| format!("Class constant {class}::{name} cannot have type {t}"))
            } else {
                match lit(item.value) {
                    Some(v) if !fits(mask, v) => self.type_text(h, false).map(|t| format!("Cannot use {} as value for class constant {class}::{name} of type {t}", value_name(v, true))),
                    _ => None,
                }
            };
            if let Some(message) = error { self.fail(message, item.name.span.start.offset); }
        }
    }

    fn parameter(&mut self, p: &FunctionLikeParameter<'arena>) {
        let hint = p.hint.as_ref();
        let off = at(hint, &p.variable);
        let name = lossy(p.variable.name).into_owned();
        let promoted = !p.modifiers.is_empty();
        let error = 'found: {
            if let (Some(h), Some(d)) = (hint, p.default_value.as_ref()) {
                // null on a parameter that is not promoted makes its type implicitly nullable.
                if let Some(v) = lit(d.value).filter(|v| *v != Lit::Null || promoted) {
                    if !fits(shape(h).0, v) {
                        break 'found self.type_text(h, false).map(|t| format!("Cannot use {} as default value for parameter {name} of type {t}", value_name(v, true)));
                    }
                }
            }
            if !promoted { break 'found None; }
            let ctor = self.s.method.filter(|m| m.name.value.eq_ignore_ascii_case(b"__construct"));
            let (Some(m), Some((kind, class))) = (ctor, self.s.class) else {
                break 'found Some("Cannot declare promoted property outside a constructor".to_string());
            };
            if kind == Kind::Interface || has(&m.modifiers, |x| matches!(x, Modifier::Abstract(_))) {
                break 'found Some("Cannot declare promoted property in an abstract constructor".to_string());
            }
            if p.ellipsis.is_some() {
                break 'found Some("Cannot declare variadic promoted property".to_string());
            }
            // An enum refuses the property itself.
            if kind == Kind::Enum { break 'found None; }
            let class = self.class_name(kind, class);
            match hint {
                Some(h) if shape(h).0 & CALLABLE != 0 => self.type_text(h, false).map(|t| format!("Property {class}::{name} cannot have type {t}")),
                None if self.s.ro || has(&p.modifiers, |x| matches!(x, Modifier::Readonly(_))) => Some(format!("Readonly property {class}::{name} must have type")),
                _ => None,
            }
        };
        if let Some(message) = error { self.fail(message, off); }
    }
}
