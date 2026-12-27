//! S-195 lot 29 — the parser's refusal in Zend's words: «syntax error, unexpected token ";"», at the line of the
//! token the parser stopped at. What bison expected is named only where one token could follow; the rest of its
//! list depends on the automaton and is left out (correct-or-absent).

use super::*;
use mago_span::HasSpan;
use mago_syntax::ast::LiteralStringKind;
use mago_syntax::error::{Expected, ParseError, SyntaxError};
use mago_syntax::lexer::Lexer;
use mago_syntax::settings::LexerSettings;
use mago_syntax::token::TokenKind;
use mago_syntax_core::input::Input;

/// The mark of a message Zend throws as a ParseError (\x01 marks a CompileError: `compile_checks`).
pub(in crate::lower) const PARSE: char = '\u{2}';

/// The token as bison names it; None where the scanners disagree on what the token is (an open string).
fn found(kind: TokenKind, text: &[u8]) -> Option<String> {
    let t = String::from_utf8_lossy(text);
    if kind == TokenKind::PartialLiteralString || text.contains(&b'\n') {
        return (matches!(kind, TokenKind::DocumentStart(_))).then(|| "heredoc start".to_string());
    }
    Some(match kind {
        TokenKind::Identifier => format!("identifier \"{t}\""),
        TokenKind::QualifiedIdentifier => format!("namespaced name \"{t}\""),
        TokenKind::FullyQualifiedIdentifier => format!("fully qualified name \"{t}\""),
        TokenKind::Variable => format!("variable \"{t}\""),
        TokenKind::LiteralInteger => format!("integer \"{t}\""),
        TokenKind::LiteralFloat => format!("floating-point number \"{t}\""),
        TokenKind::LiteralString if text.len() >= 2 => {
            let inner = String::from_utf8_lossy(&text[1..text.len() - 1]);
            format!("{} string \"{inner}\"", if text[0] == b'"' { "double-quoted" } else { "single-quoted" })
        }
        TokenKind::Die | TokenKind::Exit => "token \"exit\"".to_string(),
        TokenKind::DoubleQuote => "double-quote mark".to_string(),
        TokenKind::DocumentStart(_) => "heredoc start".to_string(),
        _ => format!("token \"{}\"", t.to_ascii_lowercase()),
    })
}

/// What bison expected where its list hangs on the place and not on the token alone (S-195 lot 31): a closed list of
/// places, each proved on the oracle; anywhere else the tail stays out.
fn context(file: &File, src: &[u8], off: u32, exp: &Expected, found: TokenKind) -> Option<&'static str> {
    use TokenKind as K;
    const CLASSY: &str = "\"abstract\" or \"final\" or \"readonly\" or \"class\"";
    let mut lexer = Lexer::new(Input::from_file(file), LexerSettings::default());
    let mut toks: Vec<(K, u32)> = Vec::new();
    while let Some(Ok(t)) = lexer.advance() {
        if t.start.offset >= off {
            break;
        }
        if !t.kind.is_trivia() {
            toks.push((t.kind, t.start.offset));
        }
    }
    // The brackets still open and where the statement under the error starts (and how deep).
    let mut open: Vec<usize> = Vec::new();
    let mut stmt = (0usize, 0usize);
    for (i, (k, _)) in toks.iter().enumerate() {
        match k {
            K::LeftParenthesis | K::LeftBracket | K::HashLeftBracket | K::DollarLeftBrace => open.push(i),
            K::RightParenthesis | K::RightBracket => { open.pop(); }
            K::LeftBrace => { open.push(i); stmt = (i + 1, open.len()); }
            K::RightBrace => { open.pop(); stmt = (i + 1, open.len()); }
            K::Semicolon | K::OpenTag | K::CloseTag | K::InlineText | K::EchoTag if open.last().is_none_or(|&o| toks[o].0 == K::LeftBrace) => stmt = (i + 1, open.len()),
            _ => {}
        }
    }
    let prev = toks.last().map(|t| t.0);
    let inner = open.last().map(|&i| (toks[i].0, i.checked_sub(1).map(|j| toks[j].0), i));
    let call = |before: Option<K>| matches!(before, Some(K::Identifier | K::QualifiedIdentifier | K::FullyQualifiedIdentifier | K::Variable | K::RightBracket | K::Class | K::Exit | K::Die | K::Function | K::Fn | K::Array | K::List));
    let flat = open.len() == stmt.1;
    let head = toks.get(stmt.0..).unwrap_or(&[]);
    let mods = head.iter().take_while(|t| matches!(t.0, K::Public | K::Protected | K::Private | K::Static | K::Readonly | K::Var | K::Final | K::Abstract)).count();
    let first = head.get(mods).map(|t| t.0);
    // (lot 61) `new namespace`: as an argument `new` reads as the name of a named one; anywhere else an anonymous class may follow.
    if found == K::Namespace && prev == Some(K::New) {
        let lead = toks.len().checked_sub(2).map(|j| toks[j].0);
        let arg = matches!(inner, Some((K::LeftParenthesis, b, at)) if call(b) && (lead == Some(K::Comma) || at + 2 == toks.len()));
        return Some(if arg { "\":\"" } else { "\"class\"" });
    }
    if found == K::ColonColon && prev == Some(K::Namespace) && toks.len() == stmt.0 + 1 {
        return Some("\"{\"");
    }
    match exp {
        Expected::Exactly(K::RightBracket) => Some("\"]\""),
        // (lot 60) `"{$a{0}}"`: after the variable of an interpolation only a fetch may follow; an item of `use A\{ … }` is followed by `,` or the brace.
        Expected::Exactly(K::RightBrace) => match inner {
            Some((K::LeftBrace, Some(K::StringPart | K::DoubleQuote), _)) if matches!(prev, Some(K::Variable | K::Identifier | K::RightBracket)) => Some("\"->\" or \"?->\" or \"[\""),
            Some((K::LeftBrace, Some(K::NamespaceSeparator), _)) => Some("\"}\""),
            _ => None,
        },
        Expected::OneOf(v) if matches!(v[..], [K::Variable, K::DollarLeftBrace, K::Dollar]) && prev == Some(K::Dollar) => Some("variable or \"{\" or \"$\""),
        Expected::Exactly(K::EqualGreaterThan) => Some("\"=>\""),
        Expected::Exactly(K::LeftParenthesis) => Some("\"(\""),
        Expected::OneOf(v) if matches!(v[..], [K::Variable, K::DollarLeftBrace, K::Dollar, K::LeftBrace, K::Identifier]) && matches!(prev, Some(K::MinusGreaterThan | K::QuestionMinusGreaterThan)) => Some("identifier or variable or \"{\" or \"$\""),
        Expected::Exactly(K::Variable) => match (found, inner) {
            (K::Comma, Some((K::LeftParenthesis, Some(K::Use), _))) => Some("\")\""),
            (K::Extends | K::Implements, _) => None,
            _ => Some("variable"),
        },
        Expected::Exactly(K::LeftBrace) if flat && matches!(first, Some(K::Class | K::Trait | K::Interface | K::Enum)) => Some("\"{\""),
        Expected::Exactly(K::Class) if matches!(found, K::Enum | K::Interface | K::Trait) => Some(CLASSY),
        Expected::Exactly(K::RightParenthesis) => match inner {
            Some((K::LeftParenthesis, before, _)) if call(before) => Some("\")\""),
            _ => None,
        },
        Expected::OneOf(v) if v.is_empty() && prev == Some(K::Comma) => match inner {
            Some((K::LeftParenthesis, before, _)) if call(before) || matches!(before, Some(K::Isset | K::Unset)) => Some("\")\""),
            Some((K::LeftBracket, ..)) => Some("\"]\""),
            _ => None,
        },
        // `use A\{ … }`: the brace a namespace separator opens.
        Expected::OneOf(v) if matches!(v[..], [K::Identifier]) => match inner {
            Some((K::LeftBrace, _, at)) if toks[at].1 > 0 && src.get(toks[at].1 as usize - 1) == Some(&b'\\') => {
                if prev == Some(K::Comma) {
                    Some("\"}\"")
                } else if toks.len() == at + 1 {
                    let from = toks[..at].iter().rposition(|t| t.0 == K::Use)?;
                    Some(if toks[from..at].iter().any(|t| matches!(t.0, K::Function | K::Const)) { "identifier or namespaced name" } else { "identifier or namespaced name or \"function\" or \"const\"" })
                } else {
                    None
                }
            }
            _ => None,
        },
        Expected::OneOf(v) if matches!(v[..], [K::Semicolon, K::CloseTag]) && flat => match first {
            Some(K::Echo | K::Global) if mods == 0 => Some("\",\" or \";\""),
            Some(K::Const) => Some("\",\" or \";\""),
            Some(K::Variable) if mods > 0 => Some("\",\" or \";\""),
            Some(K::Return | K::Break | K::Continue | K::Goto) if mods == 0 => Some("\";\""),
            _ => None,
        },
        _ => None,
    }
}

/// How many bytes of line ending start at `at` (0: none).
fn next_line(src: &[u8], at: usize) -> usize {
    match (src.get(at), src.get(at + 1)) {
        (Some(b'\r'), Some(b'\n')) => 2,
        (Some(b'\r' | b'\n'), _) => 1,
        _ => usize::MAX / 2,
    }
}

fn line_at(src: &[u8], off: u32) -> Line {
    1 + src[..(off as usize).min(src.len())].iter().filter(|b| **b == b'\n').count() as Line
}

/// What zend_language_scanner raises by itself before the parser sees the token at `limit`: its stack of open
/// brackets (exit_nesting, check_nesting_at_end) and the comment nobody closes. The message and where.
fn scanner(file: &File, src: &[u8], limit: u32) -> Option<(String, u32)> {
    // (lot 53) a comment is never a token: the parser stopping on `/*` means nobody closed it (`y&/*`).
    if src.get(limit as usize..).is_some_and(|r| r.starts_with(b"/*")) { return Some((format!("Unterminated comment starting line {}", line_at(src, limit)), limit)); }
    let mut lexer = Lexer::new(Input::from_file(file), LexerSettings::default());
    let mut open: Vec<(char, u32)> = Vec::new();
    let mut end = 0u32;
    let mut in_doc = false;
    const DOC: &str = "syntax error, unexpected end of file, expecting variable or heredoc end or \"${\" or \"{$\"";
    let on = |at: u32, now: u32| if line_at(src, at) == line_at(src, now) { String::new() } else { format!(" on line {}", line_at(src, at)) };
    loop {
        let tok = match lexer.advance() {
            Some(Ok(tok)) => tok,
            Some(Err(_)) => {
                let rest = src.get(end as usize..).unwrap_or(&[]);
                let skip = rest.iter().take_while(|b| b.is_ascii_whitespace()).count();
                let at = end + skip as u32;
                if in_doc && open.is_empty() && limit >= src.len() as u32 {
                    return Some((DOC.to_string(), src.len() as u32));
                }
                return (at <= limit && rest[skip..].starts_with(b"/*")).then(|| (format!("Unterminated comment starting line {}", line_at(src, at)), at));
            }
            None => break,
        };
        let off = tok.start.offset;
        if off > limit {
            return None;
        }
        end = off + tok.value.len() as u32;
        let closer = match tok.kind {
            // (A heredoc opens only where a newline follows its label.)
            TokenKind::DocumentStart(_) => {
                let body = end as usize + if tok.value.ends_with(b"\n") { 0 } else { next_line(src, end as usize) };
                in_doc = body < src.len();
                continue;
            }
            TokenKind::DocumentEnd => { in_doc = false; continue }
            TokenKind::LeftBrace | TokenKind::DollarLeftBrace => { open.push(('{', off)); continue }
            TokenKind::LeftParenthesis => { open.push(('(', off)); continue }
            TokenKind::LeftBracket | TokenKind::HashLeftBracket => { open.push(('[', off)); continue }
            TokenKind::RightBrace => '}',
            TokenKind::RightParenthesis => ')',
            TokenKind::RightBracket => ']',
            _ => continue,
        };
        match open.pop() {
            None => return Some((format!("Unmatched '{closer}'"), off)),
            Some((o, at)) if !matches!((o, closer), ('{', '}') | ('(', ')') | ('[', ']')) => return Some((format!("Unclosed '{o}'{} does not match '{closer}'", on(at, off)), off)),
            Some(_) => {}
        }
    }
    let eof = src.len() as u32;
    if limit < eof {
        return None;
    }
    match open.last() {
        Some(&(o, at)) => Some((format!("Unclosed '{o}'{}", on(at, eof)), eof)),
        None => in_doc.then(|| (DOC.to_string(), eof)),
    }
}

/// S-195 lot 47 — `(...)` where Zend's grammar reads an argument list and its compiler refuses the closure: after
/// `new`, as the arguments of an attribute, on a method call of a nullsafe chain. The parser here stops at the `)`.
/// Gives the message and the offset whose line Zend reports (the declaration under the attribute, else what is called).
fn closure_refusal(file: &File, off: u32) -> Option<(&'static str, u32)> {
    use TokenKind as K;
    let mut lexer = Lexer::new(Input::from_file(file), LexerSettings::default());
    let mut toks: Vec<(K, u32)> = Vec::new();
    while let Some(Ok(t)) = lexer.advance() {
        if !t.kind.is_trivia() {
            toks.push((t.kind, t.start.offset));
        }
    }
    let at = toks.iter().position(|t| t.1 == off)?;
    if at < 3 || [toks[at].0, toks[at - 1].0, toks[at - 2].0] != [K::RightParenthesis, K::DotDotDot, K::LeftParenthesis] {
        return None;
    }
    let open = at - 2;
    let opens = |k: K| matches!(k, K::LeftParenthesis | K::LeftBracket | K::LeftBrace | K::HashLeftBracket);
    let closes = |k: K| matches!(k, K::RightParenthesis | K::RightBracket | K::RightBrace);
    // The bracket the closer at `i` answers.
    let opener = |mut i: usize| -> Option<usize> {
        let mut depth = 0usize;
        loop {
            if closes(toks[i].0) {
                depth += 1;
            } else if opens(toks[i].0) {
                depth -= 1;
                if depth == 0 {
                    return Some(i);
                }
            }
            i = i.checked_sub(1)?;
        }
    };
    // What is called, read backwards: names, arrows, and the bracketed groups between them.
    let (mut i, mut nullsafe) = (open, false);
    while let Some(p) = i.checked_sub(1) {
        match toks[p].0 {
            K::RightParenthesis | K::RightBracket => i = opener(p)?,
            K::QuestionMinusGreaterThan => (i, nullsafe) = (p, true),
            K::MinusGreaterThan | K::Identifier | K::QualifiedIdentifier | K::FullyQualifiedIdentifier | K::Variable | K::Static | K::Self_ | K::Parent | K::Class => i = p,
            _ => break,
        }
    }
    let method = matches!(toks[open - 1].0, K::Identifier | K::Variable) && matches!(toks[open - 2].0, K::MinusGreaterThan | K::QuestionMinusGreaterThan);
    // The brackets open around the argument list: an attribute group among them, and whether it is the nearest.
    let mut stack: Vec<usize> = Vec::new();
    for (j, (k, _)) in toks[..open].iter().enumerate() {
        if opens(*k) {
            stack.push(j);
        } else if closes(*k) {
            stack.pop();
        }
    }
    let attr = stack.iter().rposition(|&j| toks[j].0 == K::HashLeftBracket);
    let message = if i > 0 && toks[i - 1].0 == K::New {
        "Cannot create Closure for new expression"
    } else if attr.is_some_and(|a| a + 1 == stack.len()) {
        "Cannot create Closure as attribute argument"
    } else if method && nullsafe {
        "Cannot combine nullsafe operator with Closure creation"
    } else {
        return None;
    };
    let Some(a) = attr else { return Some((message, toks[open - 1].1)) };
    // Under an attribute the line is the one of what the attribute decorates: past the group, the groups after it
    // and the modifiers.
    let (mut depth, mut j) = (stack.len() - a, open);
    while depth > 0 && j < toks.len() {
        depth = if opens(toks[j].0) { depth + 1 } else if closes(toks[j].0) { depth - 1 } else { depth };
        j += 1;
    }
    while let Some(&(k, _)) = toks.get(j) {
        if k == K::HashLeftBracket {
            depth = 1;
            j += 1;
            while depth > 0 && j < toks.len() {
                depth = if opens(toks[j].0) { depth + 1 } else if closes(toks[j].0) { depth - 1 } else { depth };
                j += 1;
            }
        } else if matches!(k, K::Final | K::Abstract | K::Readonly | K::Public | K::Protected | K::Private | K::Static | K::Var | K::Const | K::Case) {
            j += 1;
        } else {
            break;
        }
    }
    Some((message, toks.get(j).map_or(off, |t| t.1)))
}

/// S-195 lot 47 — two statements Zend's grammar reads and its compiler refuses, where the parser here gives up:
/// `__halt_compiler();` inside a block, and `namespace name;` inside the braces of a bracketed namespace. Only when
/// nothing went wrong before them. Gives the message and the offset of the statement.
fn scope_refusal(file: &File, src: &[u8], first: u32) -> Option<(String, u32)> {
    use TokenKind as K;
    let mut lexer = Lexer::new(Input::from_file(file), LexerSettings::default());
    let mut toks: Vec<(K, u32, u32)> = Vec::new();
    while let Some(Ok(t)) = lexer.advance() {
        if !t.kind.is_trivia() {
            toks.push((t.kind, t.start.offset, t.start.offset + t.value.len() as u32));
        }
    }
    let name = |k: K| matches!(k, K::Identifier | K::QualifiedIdentifier);
    // The braces open so far; true for the one of a bracketed namespace.
    let mut open: Vec<bool> = Vec::new();
    for (j, &(k, at, end)) in toks.iter().enumerate() {
        if at > first {
            return None;
        }
        match k {
            K::LeftBrace => open.push(j >= 1 && (toks[j - 1].0 == K::Namespace || (j >= 2 && name(toks[j - 1].0) && toks[j - 2].0 == K::Namespace))),
            K::DollarLeftBrace => open.push(false),
            K::RightBrace => {
                open.pop();
            }
            K::HaltCompiler if !open.is_empty() && open != [true] => {
                let mut rest = src.get(end as usize..).unwrap_or(&[]).iter().filter(|b| !b.is_ascii_whitespace());
                if [rest.next(), rest.next(), rest.next()] == [Some(&b'('), Some(&b')'), Some(&b';')] {
                    return Some(("\u{1}__HALT_COMPILER() can only be used from the outermost scope".to_string(), at));
                }
                return None;
            }
            K::Namespace if open == [true] && toks.get(j + 1).is_some_and(|t| name(t.0)) && toks.get(j + 2).is_some_and(|t| t.0 == K::Semicolon) => {
                return Some(("Cannot mix bracketed namespace declarations with unbracketed namespace declarations".to_string(), at));
            }
            _ => {}
        }
    }
    None
}

/// (S-195 lot 60) `use const A\{B, const C}`: inside a group `use` that already names its kind, an item's own
/// `function`/`const` is the token Zend refuses; the parser here reads it and stops on the name after it. Gives the
/// keyword and its offset.
fn group_use_kind(file: &File, first: &ParseError) -> Option<(&'static str, u32, &'static str)> {
    use TokenKind as K;
    let ParseError::UnexpectedToken(Expected::Exactly(K::RightBrace), _, span) = first else { return None };
    let mut lexer = Lexer::new(Input::from_file(file), LexerSettings::default());
    let mut toks: Vec<(K, u32)> = Vec::new();
    while let Some(Ok(t)) = lexer.advance() {
        if t.start.offset >= span.start.offset {
            break;
        }
        if !t.kind.is_trivia() {
            toks.push((t.kind, t.start.offset));
        }
    }
    let &(kw, at) = toks.last()?;
    let kw = match kw { K::Function => "function", K::Const => "const", _ => return None };
    let brace = toks.iter().rposition(|t| t.0 == K::LeftBrace)?;
    let from = toks[..brace].iter().rposition(|t| matches!(t.0, K::Use | K::Semicolon | K::LeftBrace | K::RightBrace))?;
    (toks[from].0 == K::Use && brace >= 1 && toks[brace - 1].0 == K::NamespaceSeparator && toks[from..brace].iter().any(|t| matches!(t.0, K::Function | K::Const)) && !toks[brace..].iter().any(|t| t.0 == K::RightBrace)).then_some((kw, at, if toks.len() - 2 == brace { "identifier or namespaced name" } else { "\"}\"" })) // (the first item: a name is what Zend waits for)
}

/// The first error of the parser as the Fatal the unit ends with.
pub(in crate::lower) fn zend<'e>(errors: impl Iterator<Item = &'e ParseError>, file: &File, src: &[u8]) -> LowerError {
    let Some(first) = errors.min_by_key(|e| e.span().start.offset) else {
        return LowerError::Parse("parser failed".to_string());
    };
    let eof = src.len() as u32;
    if let Some((message, at)) = closure_refusal(file, first.span().start.offset) {
        return LowerError::Fatal { message: message.to_string(), line: line_at(src, at) };
    }
    if let Some((message, at)) = scope_refusal(file, src, first.span().start.offset) {
        return LowerError::Fatal { message, line: line_at(src, at) };
    }
    if let Some((kw, at, exp)) = group_use_kind(file, first) {
        return LowerError::Fatal { message: format!("{PARSE}syntax error, unexpected token \"{kw}\", expecting {exp}"), line: line_at(src, at) };
    }
    let (message, off) = match first {
        ParseError::UnexpectedToken(exp, kind, span) => {
            let text = src.get(span.start.offset as usize..span.end.offset as usize).unwrap_or(&[]);
            let tail = context(file, src, span.start.offset, exp, *kind).map(|x| format!(", expecting {x}")).unwrap_or_default();
            (found(*kind, text).map_or("syntax error".to_string(), |f| format!("syntax error, unexpected {f}{tail}")), span.start.offset)
        }
        ParseError::UnexpectedEndOfFile(..) | ParseError::SyntaxError(SyntaxError::UnexpectedEndOfFile(..)) => ("syntax error, unexpected end of file".to_string(), eof),
        ParseError::UnclosedLiteralString(LiteralStringKind::DoubleQuoted, _) => ("syntax error, unexpected end of file, expecting variable or \"${\" or \"{$\"".to_string(), eof),
        ParseError::SyntaxError(SyntaxError::UnexpectedToken(_, b, pos)) if b.is_ascii_digit() => ("Invalid numeric literal".to_string(), pos.offset),
        other => ("syntax error".to_string(), other.span().start.offset),
    };
    let (message, off) = scanner(file, src, off).unwrap_or((message, off));
    LowerError::Fatal { message: format!("{PARSE}{message}"), line: line_at(src, off) }
}
