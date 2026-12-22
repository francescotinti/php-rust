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

/// The one token that could follow, in bison's spelling.
fn expecting(e: &Expected) -> Option<&'static str> {
    let Expected::Exactly(kind) = e else { return None };
    Some(match kind {
        TokenKind::Variable => "variable",
        TokenKind::RightBracket => "\"]\"",
        TokenKind::EqualGreaterThan => "\"=>\"",
        _ => return None,
    })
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

/// The first error of the parser as the Fatal the unit ends with.
pub(in crate::lower) fn zend<'e>(errors: impl Iterator<Item = &'e ParseError>, file: &File, src: &[u8]) -> LowerError {
    let Some(first) = errors.min_by_key(|e| e.span().start.offset) else {
        return LowerError::Parse("parser failed".to_string());
    };
    let eof = src.len() as u32;
    let (message, off) = match first {
        ParseError::UnexpectedToken(exp, kind, span) => {
            let text = src.get(span.start.offset as usize..span.end.offset as usize).unwrap_or(&[]);
            let tail = expecting(exp).map(|x| format!(", expecting {x}")).unwrap_or_default();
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
