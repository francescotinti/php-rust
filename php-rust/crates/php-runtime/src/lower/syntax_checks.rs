//! S-195 lot 29 — what Zend's scanner and grammar refuse and mago reads: the body of a flexible heredoc against
//! its closing indentation (strip_multiline_string_indentation), a reserved word where the grammar wants a name,
//! an empty echo, the (real) cast. All of them are ParseErrors: the first one in source order ends the unit.

use super::*;

const RESERVED: [&[u8]; 66] = [
    b"abstract", b"and", b"array", b"as", b"break", b"callable", b"case", b"catch", b"class", b"clone", b"const",
    b"continue", b"declare", b"default", b"do", b"echo", b"else", b"elseif", b"empty", b"enddeclare", b"endfor",
    b"endforeach", b"endif", b"endswitch", b"endwhile", b"eval", b"exit", b"extends", b"final", b"finally", b"fn",
    b"for", b"foreach", b"function", b"global", b"goto", b"if", b"implements", b"include", b"include_once",
    b"instanceof", b"insteadof", b"interface", b"isset", b"list", b"match", b"namespace", b"new", b"or", b"print",
    b"private", b"protected", b"public", b"require", b"require_once", b"return", b"static", b"switch", b"throw",
    b"trait", b"try", b"unset", b"use", b"var", b"while", b"xor",
];
const MAGIC: [&[u8]; 9] = [b"__CLASS__", b"__TRAIT__", b"__FUNCTION__", b"__METHOD__", b"__LINE__", b"__FILE__", b"__DIR__", b"__NAMESPACE__", b"__PROPERTY__"];
const NAMES: &str = "identifier or namespaced name or \"function\" or \"const\"";

/// The token the scanner makes of a reserved word, in its canonical spelling.
fn reserved(name: &[u8]) -> Option<String> {
    let lc = name.to_ascii_lowercase();
    if lc == b"die" {
        return Some("exit".to_string());
    }
    let hit = RESERVED.iter().find(|r| ***r == *lc).or(MAGIC.iter().find(|m| m.eq_ignore_ascii_case(name)))?;
    Some(String::from_utf8_lossy(hit).into_owned())
}

fn next_newline(s: &[u8], from: usize) -> Option<(usize, usize)> {
    let at = from + s.get(from..)?.iter().position(|b| matches!(b, b'\r' | b'\n'))?;
    Some((at, if s[at] == b'\r' && s.get(at + 1) == Some(&b'\n') { 2 } else { 1 }))
}

/// strip_multiline_string_indentation over one literal segment of a heredoc body: (tabs and spaces mixed, where).
fn bad_indent(seg: &[u8], indentation: usize, spaces: bool, nl_start: bool, nl_end: bool) -> Option<(bool, usize)> {
    let end = seg.len();
    let (mut at, mut nl) = (0, Some(0));
    if !nl_start {
        let (p, len) = next_newline(seg, 0)?;
        (at, nl) = (p + len, Some(p));
    }
    while at <= end && nl.is_some() {
        let found = next_newline(seg, at);
        nl = found.map(|f| f.0).or(nl_end.then_some(end));
        let mut whole = true;
        for _ in 0..indentation {
            if Some(at) == nl {
                // (A whitespace-only line owes no indentation.)
                whole = false;
                break;
            }
            if at == end || !matches!(seg[at], b' ' | b'\t') {
                return Some((false, at));
            }
            if (seg[at] == b'\t') == spaces {
                return Some((true, at));
            }
            at += 1;
        }
        if whole && at == end {
            break;
        }
        at = match (nl, found) {
            (Some(n), Some((_, len))) => n + len,
            _ => end + 1,
        };
    }
    None
}

impl<'ast, 'arena> Checker<'ast, 'arena> {
    fn fail_syntax(&mut self, message: String, off: u32) {
        if self.parse.is_none() { self.parse = Some((format!("\u{2}{message}"), off)); }
    }

    fn name_wanted(&mut self, name: &LocalIdentifier<'arena>, wanted: &str) {
        if let Some(kw) = reserved(name.value) {
            self.fail_syntax(format!("syntax error, unexpected token \"{kw}\", expecting {wanted}"), name.span.start.offset);
        }
    }

    fn heredoc(&mut self, d: &DocumentString<'arena>) {
        const MIXED: &str = "Invalid indentation - tabs and spaces cannot be mixed";
        let src = self.src;
        let (n, spaces) = match d.indentation {
            DocumentIndentation::None => return,
            DocumentIndentation::Whitespace(n) => (n, true),
            DocumentIndentation::Tab(n) => (n, false),
            DocumentIndentation::Mixed(..) => {
                // (The scanner meets the closing label while it reads the first line of the body.)
                let open = d.open.start.offset as usize;
                let Some(nl) = src.get(open..).and_then(|s| s.iter().position(|b| *b == b'\n')) else { return };
                return self.fail_syntax(MIXED.to_string(), (open + nl + 1) as u32);
            }
        };
        // The body ends before the newline of the line the closing label is on.
        let mut body_end = (d.close.start.offset as usize).min(src.len());
        while body_end > 0 && matches!(src[body_end - 1], b' ' | b'\t') { body_end -= 1; }
        if body_end > 0 && src[body_end - 1] == b'\n' { body_end -= 1; }
        if body_end > 0 && src[body_end - 1] == b'\r' { body_end -= 1; }
        // One segment per run of literal text between two interpolations (mago keeps a literal per line).
        let mut runs: Vec<(usize, usize)> = Vec::new();
        for part in d.parts.iter() {
            let StringPart::Literal(l) = part else { continue };
            let (a, b) = (l.span.start.offset as usize, l.span.end.offset as usize);
            match runs.last_mut() {
                Some(last) if last.1 == a => last.1 = b,
                _ => runs.push((a, b)),
            }
        }
        for (a, whole) in runs {
            let b = whole.min(body_end);
            if a == 0 || a >= b {
                continue;
            }
            let (nl_start, nl_end) = (matches!(src[a - 1], b'\n' | b'\r'), whole >= body_end);
            if let Some((mixed, at)) = bad_indent(&src[a..b], n, spaces, nl_start, nl_end) {
                let message = if mixed { MIXED.to_string() } else { format!("Invalid body indentation level (expecting an indentation level of at least {n})") };
                return self.fail_syntax(message, (a + at) as u32);
            }
        }
    }

    pub(super) fn syntax(&mut self, node: Node<'ast, 'arena>) {
        match node {
            Node::DocumentString(d) => self.heredoc(d),
            Node::Constant(c) => {
                if self.s.in_fn {
                    return self.fail_syntax("syntax error, unexpected token \"const\"".to_string(), c.r#const.span.start.offset);
                }
                for item in c.items.iter() {
                    self.name_wanted(&item.name, "identifier");
                }
            }
            Node::Function(f) => self.name_wanted(&f.name, "\"(\""),
            Node::Class(c) => self.name_wanted(&c.name, "identifier"),
            Node::Interface(i) => self.name_wanted(&i.name, "identifier"),
            Node::Trait(t) => self.name_wanted(&t.name, "identifier"),
            Node::Enum(e) => self.name_wanted(&e.name, "identifier"),
            Node::Goto(g) => self.name_wanted(&g.label, "identifier"),
            // (`die:` reads as the exit expression: the colon is what the grammar stops at.)
            Node::Label(l) if matches!(reserved(l.name.value).as_deref(), Some("exit")) => self.fail_syntax("syntax error, unexpected token \":\"".to_string(), l.colon.start.offset),
            Node::Echo(e) if e.values.is_empty() => {
                if let Terminator::Semicolon(s) = &e.terminator {
                    self.fail_syntax("syntax error, unexpected token \";\"".to_string(), s.start.offset);
                }
            }
            Node::Namespace(n) => match (&n.name, &n.body) {
                (None, NamespaceBody::Implicit(b)) => {
                    if let Terminator::Semicolon(s) = &b.terminator {
                        self.fail_syntax("syntax error, unexpected token \";\", expecting \"{\"".to_string(), s.start.offset);
                    }
                }
                (Some(name), _) if name.value().len() > 10 && name.value()[..10].eq_ignore_ascii_case(b"namespace\\") => {
                    self.fail_syntax(format!("syntax error, unexpected namespace-relative name \"{}\", expecting \"{{\"", String::from_utf8_lossy(name.value())), name.span().start.offset);
                }
                _ => {}
            },
            Node::Use(u) => {
                let UseItems::MixedList(list) = &u.items else { return };
                if list.items.is_empty() {
                    return self.fail_syntax(format!("syntax error, unexpected token \"}}\", expecting {NAMES}"), list.right_brace.start.offset);
                }
                for (i, item) in list.items.iter().enumerate() {
                    if let Identifier::FullyQualified(q) = &item.item.name {
                        let wanted = if i == 0 { NAMES } else { "\"}\"" };
                        return self.fail_syntax(format!("syntax error, unexpected fully qualified name \"{}\", expecting {wanted}", String::from_utf8_lossy(q.value)), q.span.start.offset);
                    }
                }
            }
            Node::UnaryPrefix(u) => {
                if let UnaryPrefixOperator::RealCast(span, _) = &u.operator {
                    self.fail_syntax("The (real) cast has been removed, use (float) instead".to_string(), span.start.offset);
                }
            }
            Node::PlainProperty(p) => self.no_static(p.hint.as_ref()),
            Node::HookedProperty(p) => self.no_static(p.hint.as_ref()),
            Node::FunctionLikeParameter(p) => self.no_static(p.hint.as_ref()),
            _ => {}
        }
    }

    /// `?static` is a return type only: anywhere else the grammar reads the modifier.
    fn no_static(&mut self, hint: Option<&Hint<'arena>>) {
        if let Some(Hint::Nullable(n)) = hint {
            if let Hint::Static(kw) = n.hint {
                self.fail_syntax("syntax error, unexpected token \"static\"".to_string(), kw.span.start.offset);
            }
        }
    }
}
