//! S-195 lot 18 — parse_ini_string() / parse_ini_file(): the three scanner modes of Zend/zend_ini_scanner.l
//! (NORMAL, RAW, TYPED) and the two callbacks of ext/standard/basic_functions.c (flat, with sections).
//! Behaviour pinned against PHP 8.5.7 form by form; the texts of a syntax error follow bison's where a
//! probe fixed them, and a few exotic shapes (see the criterio) keep a generic one.

use super::*;

#[derive(Clone)]
enum Atom {
    Str(Vec<u8>),
    Bool(bool),
    Null,
    Num(Vec<u8>),
}

fn text(a: Atom) -> Vec<u8> {
    match a {
        Atom::Str(v) | Atom::Num(v) => v,
        Atom::Bool(true) => b"1".to_vec(),
        Atom::Bool(false) | Atom::Null => Vec::new(),
    }
}

/// strtol(…, 10) of an operand of the operators.
fn num(a: &Atom) -> i64 {
    let t = text(a.clone());
    let mut i = 0;
    while i < t.len() && matches!(t[i], b' ' | b'\t') {
        i += 1;
    }
    let neg = t.get(i) == Some(&b'-');
    if matches!(t.get(i), Some(b'-' | b'+')) {
        i += 1;
    }
    let mut n: i64 = 0;
    while let Some(d) = t.get(i).filter(|c| c.is_ascii_digit()) {
        n = n.saturating_mul(10).saturating_add((d - b'0') as i64);
        i += 1;
    }
    if neg { -n } else { n }
}

/// The result of an operator: printed with "%d" by zend_ini_do_op.
fn fmt(v: i64) -> Atom {
    Atom::Num((v as i32).to_string().into_bytes())
}

fn unexpected(c: u8) -> String {
    format!("syntax error, unexpected '{}'", c as char)
}

fn is_label(c: u8) -> bool {
    !matches!(c, b'=' | b'\n' | b'\r' | b'\t' | b';' | b'&' | b'|' | b'^' | b'$' | b'~' | b'(' | b')' | b'{' | b'}' | b'!' | b'"' | b'[' | b']' | 0)
}

fn store(t: &mut PhpArray, key: &[u8], sub: Option<Vec<u8>>, val: Zval) {
    let k = Key::from_bytes(key);
    match sub {
        None => t.insert(k, val),
        Some(sub) => {
            let mut inner = match t.get(&k) {
                Some(Zval::Array(a)) => (**a).clone(),
                _ => PhpArray::new(),
            };
            if sub.is_empty() {
                let _ = inner.append(val);
            } else {
                inner.insert(Key::from_bytes(&sub), val);
            }
            t.insert(k, Zval::Array(Rc::new(inner)));
        }
    }
}

struct Ini<'a> {
    s: &'a [u8],
    i: usize,
    line: u32,
    mode: i64,
    konst: &'a dyn Fn(&[u8]) -> Option<Vec<u8>>,
}

type R<T> = Result<T, String>;

impl Ini<'_> {
    fn peek(&self) -> Option<u8> {
        self.s.get(self.i).copied()
    }
    fn at(&self, k: usize) -> u8 {
        self.s.get(self.i + k).copied().unwrap_or(0)
    }
    fn skip_ws(&mut self) {
        while matches!(self.peek(), Some(b' ' | b'\t')) {
            self.i += 1;
        }
    }
    fn newline(&mut self) -> bool {
        match self.peek() {
            Some(b'\r') => {
                self.i += if self.at(1) == b'\n' { 2 } else { 1 };
            }
            Some(b'\n') => self.i += 1,
            _ => return false,
        }
        self.line += 1;
        true
    }
    fn skip_comment(&mut self) {
        while !matches!(self.peek(), None | Some(b'\n' | b'\r')) {
            self.i += 1;
        }
    }

    fn run(&mut self, sections: bool) -> R<PhpArray> {
        let mut out = PhpArray::new();
        let mut cur: Option<(Key, PhpArray)> = None;
        loop {
            self.skip_ws();
            let Some(c) = self.peek() else { break };
            if self.newline() {
                continue;
            }
            match c {
                b';' => self.skip_comment(),
                b'[' => {
                    let name = self.section()?;
                    if sections {
                        if let Some((k, a)) = cur.take() {
                            out.insert(k, Zval::Array(Rc::new(a)));
                        }
                        cur = Some((Key::from_bytes(&name), PhpArray::new()));
                    }
                }
                _ => {
                    if let Some((key, sub, val)) = self.entry()? {
                        let target = match &mut cur {
                            Some((_, a)) => a,
                            None => &mut out,
                        };
                        store(target, &key, sub, val);
                    }
                }
            }
        }
        if let Some((k, a)) = cur.take() {
            out.insert(k, Zval::Array(Rc::new(a)));
        }
        Ok(out)
    }

    /// The pieces between brackets, of a section or of an offset: quoted strings and variable references outside RAW.
    fn bracket(&mut self, raw: bool) -> R<Vec<u8>> {
        let mut v = Vec::new();
        loop {
            match self.peek() {
                None | Some(b'\n' | b'\r') => return Err("syntax error, unexpected end of file, expecting ']'".to_string()),
                Some(b']') => {
                    self.i += 1;
                    return Ok(v);
                }
                Some(b'"') if !raw => {
                    self.i += 1;
                    v.extend(self.dquote()?);
                }
                Some(b'\'') if !raw => v.extend(self.squote()),
                Some(b'$') if !raw && self.at(1) == b'{' => v.extend(self.var()?),
                Some(c) => {
                    v.push(c);
                    self.i += 1;
                }
            }
        }
    }

    fn section(&mut self) -> R<Vec<u8>> {
        self.i += 1;
        let name = self.bracket(self.mode == 1)?;
        self.skip_ws();
        if self.peek() == Some(b';') {
            self.skip_comment();
        }
        self.newline();
        Ok(name)
    }

    /// One "label = value" statement; None for a label alone (Zend's callbacks drop it).
    #[allow(clippy::type_complexity)]
    fn entry(&mut self) -> R<Option<(Vec<u8>, Option<Vec<u8>>, Zval)>> {
        let start = self.i;
        while self.peek().is_some_and(is_label) {
            self.i += 1;
        }
        if self.i == start {
            return Err(unexpected(self.s[start]));
        }
        let mut label = self.s[start..self.i].to_vec();
        while label.last() == Some(&b' ') {
            label.pop();
        }
        let mut sub = None;
        if self.peek() == Some(b'[') {
            self.i += 1;
            self.skip_ws();
            let mut off = self.bracket(false)?;
            while matches!(off.last(), Some(b' ' | b'\t')) {
                off.pop();
            }
            sub = Some(off);
            if self.peek() == Some(b'[') {
                return Err("syntax error, unexpected TC_SECTION, expecting '='".to_string());
            }
        }
        self.skip_ws();
        match self.peek() {
            Some(b'=') => {
                self.i += 1;
                self.skip_ws();
                let v = if self.mode == 1 { self.raw() } else { self.value()? };
                Ok(Some((label, sub, v)))
            }
            None | Some(b'\n' | b'\r') => Ok(None),
            Some(b';') => {
                self.skip_comment();
                Ok(None)
            }
            Some(c) if is_label(c) => Ok(None), // a tab ended the label: the next one starts here
            Some(c) => Err(unexpected(c)),
        }
    }

    /// RAW: the rest of the line, cut at the first ';' that no closing quote of a quoted value follows.
    fn raw(&mut self) -> Zval {
        let start = self.i;
        let mut sc: Option<usize> = None;
        while let Some(c) = self.peek() {
            match c {
                b'\n' | b'\r' => break,
                b';' if sc.is_none() => sc = Some(self.i),
                b'"' if self.s[start] == b'"' => sc = None,
                _ => {}
            }
            self.i += 1;
        }
        let mut end = sc.unwrap_or(self.i);
        while end > start && matches!(self.s[end - 1], b' ' | b'\t') {
            end -= 1;
        }
        let mut t = &self.s[start..end];
        if t.len() > 1 && t[0] == b'"' && t[t.len() - 1] == b'"' {
            t = &t[1..t.len() - 1];
        }
        Zval::Str(PhpStr::new(t.to_vec()))
    }

    fn value(&mut self) -> R<Zval> {
        let a = self.expr()?;
        self.skip_ws();
        match self.peek() {
            None | Some(b'\n' | b'\r') => {}
            Some(b';') => self.skip_comment(),
            Some(c) => return Err(unexpected(c)),
        }
        Ok(match a {
            Atom::Bool(b) if self.mode == 2 => Zval::Bool(b),
            Atom::Null if self.mode == 2 => Zval::Null,
            Atom::Num(t) if self.mode == 2 => {
                let s = String::from_utf8_lossy(&t);
                let s = s.trim_end();
                match (s.contains('.'), s.parse::<i64>(), s.parse::<f64>()) {
                    (false, Ok(n), _) => Zval::Long(n),
                    (true, _, Ok(d)) => Zval::Double(d),
                    _ => Zval::Str(PhpStr::new(t)),
                }
            }
            a => Zval::Str(PhpStr::new(text(a))),
        })
    }

    /// What ends an operand before its time: the end of the line is bison's END_OF_LINE, on the next line.
    fn cut_short(&mut self) -> String {
        match self.peek() {
            None => "syntax error, unexpected end of file".to_string(),
            Some(b'\n' | b'\r') => {
                self.newline();
                "syntax error, unexpected END_OF_LINE".to_string()
            }
            Some(c) => unexpected(c),
        }
    }

    fn expr(&mut self) -> R<Atom> {
        let mut lhs = self.unary(false)?;
        loop {
            self.skip_ws();
            let op = match self.peek() {
                Some(c @ (b'|' | b'&' | b'^')) => c,
                _ => return Ok(lhs),
            };
            self.i += 1;
            self.skip_ws();
            let rhs = self.unary(true)?;
            let (a, b) = (num(&lhs), num(&rhs));
            lhs = fmt(match op {
                b'|' => a | b,
                b'&' => a & b,
                _ => a ^ b,
            });
        }
    }

    /// One operand; "owed" when an operator or a parenthesis waits for it (an empty one is then an error).
    fn unary(&mut self, owed: bool) -> R<Atom> {
        match self.peek() {
            Some(c @ (b'~' | b'!')) => {
                self.i += 1;
                self.skip_ws();
                let v = num(&self.unary(true)?);
                Ok(fmt(if c == b'~' { !v } else { (v == 0) as i64 }))
            }
            Some(b'(') => {
                self.i += 1;
                self.skip_ws();
                let e = self.unary(true).and_then(|first| self.expr_from(first))?;
                self.skip_ws();
                if self.peek() != Some(b')') {
                    return Err(self.cut_short());
                }
                self.i += 1;
                Ok(e)
            }
            None | Some(b'\n' | b'\r' | b';' | b')' | b'|' | b'&' | b'^') if owed => Err(self.cut_short()),
            _ => self.list(),
        }
    }

    /// [Self::expr] with its first operand already read.
    fn expr_from(&mut self, first: Atom) -> R<Atom> {
        let mut lhs = first;
        loop {
            self.skip_ws();
            let op = match self.peek() {
                Some(c @ (b'|' | b'&' | b'^')) => c,
                _ => return Ok(lhs),
            };
            self.i += 1;
            self.skip_ws();
            let rhs = self.unary(true)?;
            let (a, b) = (num(&lhs), num(&rhs));
            lhs = fmt(match op {
                b'|' => a | b,
                b'&' => a & b,
                _ => a ^ b,
            });
        }
    }

    /// Adjacent pieces of a value, concatenated; a keyword stands alone.
    fn list(&mut self) -> R<Atom> {
        let mut atoms: Vec<Atom> = Vec::new();
        loop {
            let ws_start = self.i;
            self.skip_ws();
            let ws = self.s[ws_start..self.i].to_vec();
            let Some(c) = self.peek() else {
                // (Blanks before the end of the FILE are kept; a typed number swallows them.)
                if !ws.is_empty() && !atoms.is_empty() && !(self.mode == 2 && atoms.len() == 1 && matches!(atoms[0], Atom::Num(_))) {
                    atoms.push(Atom::Str(ws));
                }
                break;
            };
            if matches!(c, b'\n' | b'\r' | b';' | b'|' | b'&' | b'^' | b'~' | b'!' | b'(' | b')' | b'=') {
                break;
            }
            if !ws.is_empty() && !atoms.is_empty() && c != b'"' {
                atoms.push(Atom::Str(ws));
            }
            let (atom, token) = match c {
                b'"' => {
                    self.i += 1;
                    (Atom::Str(self.dquote()?), "'\"'")
                }
                b'\'' => (Atom::Str(self.squote()), "TC_STRING"),
                b'$' if self.at(1) == b'{' => (Atom::Str(self.var()?), "TC_DOLLAR_CURLY"),
                _ => self.bare(),
            };
            if atoms.iter().any(|a| matches!(a, Atom::Bool(_) | Atom::Null)) {
                return Err(format!("syntax error, unexpected {token}"));
            }
            if !atoms.is_empty() && matches!(atom, Atom::Bool(_) | Atom::Null) {
                return Err(format!("syntax error, unexpected {token}"));
            }
            atoms.push(atom);
        }
        Ok(match atoms.len() {
            0 => Atom::Str(Vec::new()),
            1 => atoms.pop().unwrap(),
            _ => Atom::Str(atoms.into_iter().flat_map(text).collect()),
        })
    }

    /// A run of value characters: a keyword, a constant, a number or plain text (the longest match decides).
    fn bare(&mut self) -> (Atom, &'static str) {
        let start = self.i;
        while let Some(c) = self.peek() {
            let ok = match c {
                b'$' => self.at(1) != b'{',
                b'=' | b' ' | b'\t' | b'\n' | b'\r' | b';' | b'&' | b'|' | b'^' | b'~' | b'(' | b')' | b'!' | b'"' | b'\'' | 0 => false,
                _ => true,
            };
            if !ok {
                break;
            }
            self.i += 1;
        }
        if self.i == start {
            self.i += 1; // (a byte no rule takes: kept as text)
        }
        let t = &self.s[start..self.i];
        let ident = !t[0].is_ascii_digit() && t.iter().all(|c| c.is_ascii_alphanumeric() || *c == b'_');
        if ident {
            return match t.to_ascii_lowercase().as_slice() {
                b"true" | b"on" | b"yes" => (Atom::Bool(true), "BOOL_TRUE"),
                b"false" | b"off" | b"no" | b"none" => (Atom::Bool(false), "BOOL_FALSE"),
                b"null" => (Atom::Null, "NULL_NULL"),
                _ => (Atom::Str((self.konst)(t).unwrap_or_else(|| t.to_vec())), "TC_CONSTANT"),
            };
        }
        let digits = |d: &[u8]| !d.is_empty() && d.iter().all(|c| c.is_ascii_digit());
        let lnum = digits(t.strip_prefix(b"-").unwrap_or(t));
        let dnum = t.iter().filter(|c| **c == b'.').count() == 1 && t.len() > 1 && t.iter().all(|c| c.is_ascii_digit() || *c == b'.');
        if lnum || dnum {
            (Atom::Num(t.to_vec()), "TC_NUMBER")
        } else {
            (Atom::Str(t.to_vec()), "TC_STRING")
        }
    }

    /// After the opening quote: zend_ini_escape_string's escapes (\" \\ \'), variable references, any line.
    fn dquote(&mut self) -> R<Vec<u8>> {
        let mut v = Vec::new();
        loop {
            match self.peek() {
                None => return Err("syntax error, unexpected end of file, expecting TC_DOLLAR_CURLY or TC_QUOTED_STRING or '\"'".to_string()),
                Some(b'"') => {
                    self.i += 1;
                    return Ok(v);
                }
                Some(b'\\') if matches!(self.at(1), b'"' | b'\\' | b'\'') => {
                    v.push(self.at(1));
                    self.i += 2;
                }
                Some(b'$') if self.at(1) == b'{' => v.extend(self.var()?),
                Some(c) => {
                    if c == b'\n' {
                        self.line += 1;
                    }
                    v.push(c);
                    self.i += 1;
                }
            }
        }
    }

    /// A single-quoted piece, verbatim; a quote nothing closes is dropped.
    fn squote(&mut self) -> Vec<u8> {
        self.i += 1;
        let Some(len) = self.s[self.i..].iter().position(|c| *c == b'\'') else { return Vec::new() };
        let v = self.s[self.i..self.i + len].to_vec();
        self.line += v.iter().filter(|c| **c == b'\n').count() as u32;
        self.i += len + 1;
        v
    }

    /// A reference to NAME, with an optional ":-fallback": the environment variable, else the fallback, else nothing.
    fn var(&mut self) -> R<Vec<u8>> {
        self.i += 2;
        let start = self.i;
        let mut fallback: Option<usize> = None;
        loop {
            match self.peek() {
                None | Some(b'\n' | b'\r') => {
                    let what = if fallback.is_some() { "'}'" } else { "TC_FALLBACK or '}'" };
                    return Err(format!("syntax error, unexpected end of file, expecting {what}"));
                }
                Some(b'}') => break,
                Some(b':') if fallback.is_none() && self.at(1) == b'-' => {
                    fallback = Some(self.i);
                    self.i += 2;
                }
                _ => self.i += 1,
            }
        }
        let name = &self.s[start..fallback.unwrap_or(self.i)];
        let dflt = fallback.map(|f| self.s[f + 2..self.i].to_vec());
        self.i += 1;
        use std::os::unix::ffi::{OsStrExt, OsStringExt};
        let env = if name.is_empty() || name.contains(&0) || name.contains(&b'=') { None } else { std::env::var_os(std::ffi::OsStr::from_bytes(name)) };
        Ok(env.map(|v| v.into_vec()).or(dflt).unwrap_or_default())
    }
}

impl<'m> Vm<'m> {
    pub(in crate::vm) fn ho_parse_ini(&mut self, file: bool, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let f = if file { "parse_ini_file" } else { "parse_ini_string" };
        let Some(a0) = args.first() else {
            return Err(PhpError::ArgumentCountError(format!("{f}() expects at least 1 argument, 0 given")));
        };
        let arg = convert::to_zstr_cast(&a0.deref_clone(), &mut self.diags).as_bytes().to_vec();
        let sections = args.get(1).is_some_and(|a| convert::to_bool(&a.deref_clone(), &mut self.diags));
        let mode = args.get(2).map_or(0, |a| convert::to_long_cast(&a.deref_clone(), &mut self.diags));
        let line = self.cur_line(self.frames.len() - 1);
        let (src, fname) = if file {
            if arg.is_empty() {
                return Err(PhpError::ValueError("parse_ini_file(): Argument #1 ($filename) must not be empty".to_string()));
            }
            use std::os::unix::ffi::OsStrExt;
            let shown = String::from_utf8_lossy(&arg).into_owned();
            match std::fs::read(std::ffi::OsStr::from_bytes(&arg)) {
                Ok(b) => (b, shown),
                Err(e) => {
                    let why = match e.kind() {
                        std::io::ErrorKind::NotFound => "No such file or directory".to_string(),
                        std::io::ErrorKind::PermissionDenied => "Permission denied".to_string(),
                        _ => e.to_string(),
                    };
                    self.raise_diagnostic(2, &format!("parse_ini_file({shown}): Failed to open stream: {why}"), line)?;
                    return Ok(Zval::Bool(false));
                }
            }
        } else {
            (arg, "Unknown".to_string())
        };
        if !(0..=2).contains(&mode) {
            self.raise_diagnostic(2, "Invalid scanner mode", line)?;
            return Ok(Zval::Bool(false));
        }
        let parsed = {
            let consts = &self.constants;
            let konst = |n: &[u8]| -> Option<Vec<u8>> {
                let z = consts.get(n).cloned().or_else(|| crate::lower::resolve_constant(n).and_then(const_literal_to_zval))?;
                Some(match z {
                    Zval::Str(s) => s.as_bytes().to_vec(),
                    Zval::Long(n) => n.to_string().into_bytes(),
                    Zval::Bool(true) => b"1".to_vec(),
                    Zval::Bool(false) | Zval::Null => Vec::new(),
                    other => convert::to_zstr_cast(&other, &mut Default::default()).as_bytes().to_vec(),
                })
            };
            let mut p = Ini { s: &src, i: 0, line: 1, mode, konst: &konst };
            let r = p.run(sections);
            r.map_err(|msg| format!("{msg} in {fname} on line {}\n", p.line))
        };
        match parsed {
            Ok(a) => Ok(Zval::Array(Rc::new(a))),
            Err(msg) => {
                self.raise_diagnostic(2, &msg, line)?;
                Ok(Zval::Bool(false))
            }
        }
    }
}
