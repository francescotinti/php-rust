//! Deprecated / Warning diagnostics Zend raises while COMPILING a unit (S-195, lot 3): "_" as the name of a
//! class-like, a parameter made nullable by its null default, an optional parameter before a required one, a
//! magic method that is not public, a private final method, "&" on a void function, continue targeting a switch,
//! a use of a non-compound name, the backtick operator, the non-canonical casts (those are the scanner's).
//!
//! One walk over the mago AST, before lowering. The notes join those of dollar_brace and become the first
//! statements of the unit, in the order Zend compiles: a function's parameters where it starts, the visibility
//! of a magic method once its body is compiled (zend_check_magic_method_implementation).

use super::dollar_brace::note_compile;
use mago_span::HasSpan;
use mago_syntax::ast::*;

/// The magic methods zend_check_magic_method_public judges.
const PUBLIC: [&[u8]; 14] = [
    b"__get", b"__set", b"__unset", b"__isset", b"__call", b"__callstatic", b"__tostring", b"__debuginfo",
    b"__serialize", b"__unserialize", b"__set_state", b"__invoke", b"__sleep", b"__wakeup",
];

#[derive(Clone)]
struct Scope<'a> {
    ns: &'a [u8],
    class: Option<String>,
    /// The enclosing function as get_function_or_method_name prints it; a closure's own synthetic name.
    func: Option<String>,
}

struct Walker<'f, 'a> {
    file: &'f mago_database::file::File,
    prog: &'f [u8],
    s: Scope<'a>,
    /// The loops around the current statement, innermost last; true: a switch (zend_compile_break_continue).
    loops: Vec<bool>,
    /// The class names imported in the current namespace block, lowercase (zend_is_not_imported).
    imports: Vec<Vec<u8>>,
    /// The type names already judged where Zend compiles them (return type, then each parameter), by offset.
    seen: std::cell::RefCell<Vec<u32>>,
}

fn lossy(b: &[u8]) -> std::borrow::Cow<'_, str> { String::from_utf8_lossy(b) }

fn is_null(e: &Expression<'_>) -> bool {
    match e {
        Expression::Parenthesized(p) => is_null(p.expression),
        Expression::Literal(Literal::Null(_)) => true,
        Expression::ConstantAccess(c) => c.name.value().eq_ignore_ascii_case(b"null") || c.name.value().eq_ignore_ascii_case(b"\\null"),
        _ => false,
    }
}

/// The type already admits null (zend_compile_typename_ex forces nothing).
fn nullable(h: &Hint<'_>) -> bool {
    match h {
        Hint::Nullable(_) | Hint::Null(_) | Hint::Mixed(_) => true,
        Hint::Union(u) => nullable(u.left) || nullable(u.right),
        Hint::Parenthesized(p) => nullable(p.hint),
        _ => false,
    }
}

impl<'f, 'a> Walker<'f, 'a> {
    fn line(&self, off: u32) -> u32 { self.file.line_number(off) + 1 }

    fn qualified(&self, name: &[u8]) -> String {
        if self.s.ns.is_empty() { lossy(name).into_owned() } else { format!("{}\\{}", lossy(self.s.ns), lossy(name)) }
    }

    fn underscore(&self, name: &LocalIdentifier<'_>, what: &str) {
        if name.value == b"_" {
            let line = self.line(name.span.start.offset);
            note_compile(line, line, false, format!("Using \"_\" as {what} name is deprecated since 8.4"));
        }
    }

    fn closure_name(&self, line: u32) -> String {
        match &self.s.func {
            Some(f) if f.ends_with("@anonymous") => format!("{{closure:{f}"), // (cut at the NUL of the class name)
            Some(f) if f.starts_with('{') => format!("{{closure:{f}:{line}}}"),
            Some(f) => format!("{{closure:{f}():{line}}}"),
            None => format!("{{closure:{}:{line}}}", lossy(self.prog)),
        }
    }

    /// zend_compile_params: the two deprecations of a parameter with a default value.
    fn params(&self, list: &FunctionLikeParameterList<'_>) {
        let Some(func) = &self.s.func else { return };
        let ps: Vec<&FunctionLikeParameter<'_>> = list.parameters.iter().collect();
        let last_required = ps.iter().rposition(|p| p.default_value.is_none() && p.ellipsis.is_none());
        for (i, p) in ps.iter().enumerate() {
            if let Some(h) = p.hint.as_ref() { self.hint(h); }
            let Some(d) = p.default_value.as_ref() else { continue };
            let (null, hint) = (is_null(d.value), p.hint.as_ref());
            let name = lossy(p.variable.name);
            let line = self.line(p.span().start.offset); // each is dated at its own parameter
            if let Some(last) = last_required.filter(|last| i < *last) {
                // "Type $param = null" is the PHP 5 way of writing "?Type $param": not this deprecation.
                if !(null && hint.is_some_and(|h| !nullable(h))) {
                    note_compile(line, line, false, format!("{func}(): Optional parameter {name} declared before required parameter {} is implicitly treated as a required parameter", lossy(ps[last].variable.name)));
                }
            }
            if null && p.modifiers.is_empty() && hint.is_some_and(|h| !nullable(h)) {
                note_compile(line, line, false, format!("{func}(): Implicitly marking parameter {name} as nullable is deprecated, the explicit nullable type must be used instead"));
            }
        }
    }

    /// "(boolean)" and its like: the SCANNER deprecates them, before anything is compiled.
    fn cast(&self, op: &UnaryPrefixOperator<'_>) {
        let (old, new, span) = match op {
            UnaryPrefixOperator::BooleanCast(s, _) => ("boolean", "bool", s),
            UnaryPrefixOperator::DoubleCast(s, _) => ("double", "float", s),
            UnaryPrefixOperator::IntegerCast(s, _) => ("integer", "int", s),
            UnaryPrefixOperator::BinaryCast(s, _) => ("binary", "string", s),
            _ => return,
        };
        note_compile(0, self.line(span.start.offset), false, format!("Non-canonical cast ({old}) is deprecated, use the ({new}) cast instead"));
    }

    /// The return type is compiled first: "&" on a void function.
    fn void_ref(&self, by_ref: bool, ret: Option<&FunctionLikeReturnTypeHint<'_>>, line: u32) {
        if let Some(r) = ret { self.hint(&r.hint); }
        if let (true, Some(Hint::Void(_)), Some(func)) = (by_ref, ret.map(|r| &r.hint), &self.s.func) {
            note_compile(line, line, false, format!("{func}(): Returning by reference from a void function is deprecated"));
        }
    }

    /// zend_compile_break_continue: a continue whose target is a switch.
    fn continues(&self, c: &Continue<'_>) {
        let depth = match c.level { None => 1, Some(Expression::Literal(Literal::Integer(i))) => i.value.unwrap_or(1) as usize, Some(_) => return };
        if depth == 0 || depth > self.loops.len() || !self.loops[self.loops.len() - depth] { return; }
        let line = self.line(c.span().start.offset);
        let (what, with) = if depth == 1 { ("\"continue\"".to_string(), "\"break\"".to_string()) } else { (format!("\"continue {depth}\""), format!("\"break {depth}\"")) };
        let hint = if self.loops.len() > depth { format!(". Did you mean to use \"continue {}\"?", depth + 1) } else { String::new() };
        note_compile(line, line, true, format!("{what} targeting switch is equivalent to {with}{hint}"));
    }

    /// zend_compile_use: an import without alias of a name without separator, outside any namespace.
    fn uses(&mut self, u: &Use<'_>) {
        if let UseItems::Sequence(s) = &u.items {
            for i in s.items.iter() {
                let n = i.alias.as_ref().map_or_else(|| i.name.value().rsplit(|b| *b == b'\\').next().unwrap_or_default(), |a| a.identifier.value);
                self.imports.push(n.to_ascii_lowercase());
            }
        }
        if !self.s.ns.is_empty() { return; }
        let mut names: Vec<&Identifier<'_>> = Vec::new();
        match &u.items {
            UseItems::Sequence(s) => names.extend(s.items.iter().filter(|i| i.alias.is_none()).map(|i| &i.name)),
            UseItems::TypedSequence(s) => names.extend(s.items.iter().filter(|i| i.alias.is_none()).map(|i| &i.name)),
            _ => {}
        }
        for id in names {
            let name = id.value().strip_prefix(b"\\").unwrap_or(id.value());
            if !name.contains(&b'\\') {
                let line = self.line(id.span().start.offset);
                note_compile(line, line, true, format!("The use statement with non-compound name '{}' has no effect", lossy(name)));
            }
        }
    }

    /// zend_compile_single_typename: an unqualified, not imported class name that looks like a scalar type (S-195 lot 17).
    fn hint(&self, h: &Hint<'_>) {
        match h {
            Hint::Identifier(Identifier::Local(l)) => self.confusable(l),
            Hint::Nullable(n) => self.hint(n.hint),
            Hint::Parenthesized(p) => self.hint(p.hint),
            Hint::Union(u) => { self.hint(u.left); self.hint(u.right); }
            Hint::Intersection(i) => { self.hint(i.left); self.hint(i.right); }
            _ => {}
        }
    }

    fn confusable(&self, l: &LocalIdentifier<'_>) {
        if self.seen.borrow().contains(&l.span.start.offset) { return; }
        self.seen.borrow_mut().push(l.span.start.offset);
        let lc = l.value.to_ascii_lowercase();
        let right = match l.value { b"integer" => Some("int"), b"double" => Some("float"), b"boolean" => Some("bool"), b"resource" => None, _ => return };
        if self.imports.contains(&lc) { return; }
        let (line, name, full) = (self.line(l.span.start.offset), lossy(l.value), self.qualified(l.value));
        let extra = if self.s.ns.is_empty() { "" } else { " or import the class with \"use\"" };
        note_compile(line, line, true, match right {
            Some(r) => format!("\"{name}\" will be interpreted as a class name. Did you mean \"{r}\"? Write \"\\{full}\"{extra} to suppress this warning"),
            None => format!("\"{name}\" is not a supported builtin type and will be interpreted as a class name. Write \"\\{full}\"{extra} to suppress this warning"),
        });
    }

    /// The scanner's warning for an octal escape above \377 in a double-quoted string or a heredoc (S-195 lot 17).
    fn octal(&self, raw: &[u8], off: u32) {
        let mut i = 0;
        while i + 1 < raw.len() {
            if raw[i] != b'\\' { i += 1; continue; }
            let d: Vec<u8> = raw[i + 1..].iter().take(3).take_while(|c| (b'0'..=b'7').contains(c)).copied().collect();
            if d.len() == 3 && d[0] > b'3' {
                let line = self.line(off + i as u32);
                note_compile(0, line, true, format!("Octal escape sequence overflow \\{} is greater than \\377", lossy(&d)));
            }
            i += 2;
        }
    }

    fn walk(&mut self, node: Node<'_, 'a>) {
        let saved = self.s.clone();
        let mut magic = None;
        let (mut looped, mut outer) = (false, None);
        match node {
            Node::UnaryPrefix(u) => self.cast(&u.operator),
            Node::CompositeString(CompositeString::ShellExecute(s)) => {
                let line = self.line(s.span().start.offset);
                note_compile(line, line, false, "The backtick (`) operator is deprecated, use shell_exec() instead".to_string());
            }
            Node::Use(u) => self.uses(u),
            Node::Hint(Hint::Identifier(Identifier::Local(l))) => self.confusable(l),
            Node::LiteralString(s) if s.raw.first() == Some(&b'"') => self.octal(s.raw, s.span.start.offset),
            Node::LiteralStringPart(p) => self.octal(p.value, p.span.start.offset),
            Node::Continue(c) => self.continues(c),
            Node::While(_) | Node::DoWhile(_) | Node::For(_) | Node::Foreach(_) => { self.loops.push(false); looped = true; }
            Node::Switch(_) => { self.loops.push(true); looped = true; }
            Node::Namespace(n) => { self.s.ns = n.name.as_ref().map_or(&b""[..], |i| i.value()); self.imports.clear(); }
            Node::Class(c) => { self.underscore(&c.name, "a class"); self.s.class = Some(self.qualified(c.name.value)); }
            Node::Interface(i) => { self.underscore(&i.name, "an interface"); self.s.class = Some(self.qualified(i.name.value)); }
            Node::Trait(t) => { self.underscore(&t.name, "a trait"); self.s.class = Some(self.qualified(t.name.value)); }
            Node::Enum(e) => { self.underscore(&e.name, "an enum"); self.s.class = Some(self.qualified(e.name.value)); }
            // (Zend prints the generated name as a C string: it stops at the NUL after "@anonymous")
            Node::AnonymousClass(c) => {
                let base = c.extends.as_ref().and_then(|e| e.types.iter().next()).or_else(|| c.implements.as_ref().and_then(|i| i.types.iter().next()));
                self.s.class = Some(format!("{}@anonymous", base.map_or("class".into(), |b| lossy(b.value().strip_prefix(b"\\").unwrap_or(b.value())).into_owned())));
            }
            Node::Method(m) => {
                let line = self.line(m.function.span.start.offset);
                let class = self.s.class.clone().unwrap_or_default();
                self.s.func = Some(if class.ends_with("@anonymous") { class.clone() } else { format!("{class}::{}", lossy(m.name.value)) });
                outer = Some(std::mem::take(&mut self.loops));
                let (private, fin) = (m.modifiers.iter().any(|x| matches!(x, Modifier::Private(_))), m.modifiers.iter().any(|x| matches!(x, Modifier::Final(_))));
                if private && fin && !m.name.value.eq_ignore_ascii_case(b"__construct") {
                    note_compile(line, line, true, "Private methods cannot be final as they are never overridden by other classes".to_string());
                }
                self.void_ref(m.ampersand.is_some(), m.return_type_hint.as_ref(), line);
                self.params(&m.parameter_list);
                let public = !m.modifiers.iter().any(|x| matches!(x, Modifier::Private(_) | Modifier::Protected(_)));
                if !public && PUBLIC.iter().any(|n| m.name.value.eq_ignore_ascii_case(n)) {
                    magic = Some((self.line(m.span().end.offset.saturating_sub(1)), line, format!("The magic method {class}::{}() must have public visibility", lossy(m.name.value))));
                }
            }
            Node::Function(f) => {
                self.s.class = None;
                self.s.func = Some(self.qualified(f.name.value));
                outer = Some(std::mem::take(&mut self.loops));
                self.void_ref(f.ampersand.is_some(), f.return_type_hint.as_ref(), self.line(f.function.span.start.offset));
                self.params(&f.parameter_list);
            }
            Node::Closure(c) => {
                let line = self.line(c.function.span.start.offset);
                self.s.func = Some(self.closure_name(line));
                outer = Some(std::mem::take(&mut self.loops));
                self.void_ref(c.ampersand.is_some(), c.return_type_hint.as_ref(), line);
                self.params(&c.parameter_list);
            }
            Node::ArrowFunction(a) => {
                let line = self.line(a.r#fn.span.start.offset);
                self.s.func = Some(self.closure_name(line));
                outer = Some(std::mem::take(&mut self.loops));
                self.void_ref(a.ampersand.is_some(), a.return_type_hint.as_ref(), line);
                self.params(&a.parameter_list);
            }
            // Zend raises nothing for what is compiled inside the arguments of assert().
            Node::FunctionCall(fc) if matches!(fc.function, Expression::Identifier(id) if id.value().rsplit(|b| *b == b'\\').next().is_some_and(|l| l.eq_ignore_ascii_case(b"assert"))) => return,
            _ => {}
        }
        node.visit_children(|c| self.walk(c));
        if looped { self.loops.pop(); }
        if let Some(outer) = outer { self.loops = outer; }
        if let Some((sort, line, msg)) = magic { note_compile(sort, line, true, msg); }
        self.s = saved;
    }
}

pub(super) fn collect<'a>(program: &Program<'a>, file: &mago_database::file::File, prog: &[u8]) {
    let mut w = Walker { file, prog, s: Scope { ns: b"", class: None, func: None }, loops: Vec::new(), imports: Vec::new(), seen: Default::default() };
    w.walk(Node::Program(program));
}
