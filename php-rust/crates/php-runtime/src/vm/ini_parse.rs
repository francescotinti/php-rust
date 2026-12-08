//! `parse_ini_string()` / `parse_ini_file()`: a port of Zend's INI scanner
//! (zend_ini_scanner.l: per-state longest match, ties to the earlier rule) and
//! grammar (zend_ini_parser.y: sections, `key[offset]`, `|&^~!()` integer
//! expressions, constants, `${var}`), with the three scanner modes and
//! ext/standard's array-building callbacks. Syntax errors are bison-style
//! warnings and make the call return false.
use super::*;

#[derive(Clone, Copy, PartialEq)]
enum Mode {
    Normal,
    Raw,
    Typed,
}

#[derive(Clone, Debug, PartialEq)]
enum Tok {
    Section,
    Label(Vec<u8>),
    Offset(Vec<u8>),
    Eq,
    Eol,
    End,
    True,
    False,
    Null,
    Str(Vec<u8>),
    Ws(Vec<u8>),
    Raw(Vec<u8>),
    Num(Vec<u8>),
    Const(Vec<u8>),
    Quoted(Vec<u8>),
    DollarCurly,
    VarName(Vec<u8>),
    Fallback,
    Ch(u8),
}

impl Tok {
    fn name(&self) -> String {
        match self {
            Tok::Section => "TC_SECTION".into(),
            Tok::Label(_) => "TC_LABEL".into(),
            Tok::Offset(_) => "TC_OFFSET".into(),
            Tok::Eq => "'='".into(),
            Tok::Eol => "END_OF_LINE".into(),
            Tok::End => "end of file".into(),
            Tok::True => "BOOL_TRUE".into(),
            Tok::False => "BOOL_FALSE".into(),
            Tok::Null => "NULL_NULL".into(),
            Tok::Str(_) => "TC_STRING".into(),
            Tok::Ws(_) => "TC_WHITESPACE".into(),
            Tok::Raw(_) => "TC_RAW".into(),
            Tok::Num(_) => "TC_NUMBER".into(),
            Tok::Const(_) => "TC_CONSTANT".into(),
            Tok::Quoted(_) => "TC_QUOTED_STRING".into(),
            Tok::DollarCurly => "TC_DOLLAR_CURLY".into(),
            Tok::VarName(_) => "TC_VARNAME".into(),
            Tok::Fallback => "TC_FALLBACK".into(),
            Tok::Ch(c) => format!("'{}'", *c as char),
        }
    }
}

#[derive(Clone, Copy, PartialEq)]
enum St {
    Initial,
    Value,
    Raw,
    SectionValue,
    SectionRaw,
    Offset,
    Dq,
    VarName,
    /// After `${NAME:-`: value tokens up to `}`.
    Fallback,
}

struct Lexer<'a> {
    s: &'a [u8],
    i: usize,
    st: St,
    stack: Vec<St>,
    mode: Mode,
    line: u32,
}

fn is_label_ch(c: u8) -> bool {
    !b"=\n\r\t;&|^$~(){}!\"[]\0".contains(&c)
}

fn trim(s: &[u8]) -> Vec<u8> {
    let mut a = 0;
    let mut b = s.len();
    while a < b && matches!(s[a], b' ' | b'\t') {
        a += 1;
    }
    while b > a && matches!(s[b - 1], b' ' | b'\t') {
        b -= 1;
    }
    s[a..b].to_vec()
}

impl<'a> Lexer<'a> {
    fn at(&self, j: usize) -> Option<u8> {
        self.s.get(j).copied()
    }
    fn tabs(&self, mut j: usize) -> usize {
        let st = j;
        while matches!(self.at(j), Some(b' ' | b'\t')) {
            j += 1;
        }
        j - st
    }
    fn nl(&self, j: usize) -> usize {
        match (self.at(j), self.at(j + 1)) {
            (Some(b'\r'), Some(b'\n')) => 2,
            (Some(b'\r' | b'\n'), _) => 1,
            _ => 0,
        }
    }
    /// `{TABS}*{NEWLINE}` length (0 = no match).
    fn eol_len(&self, j: usize) -> usize {
        let t = self.tabs(j);
        match self.nl(j + t) {
            0 => 0,
            n => t + n,
        }
    }
    /// `{TABS}*[;][^\r\n]*{NEWLINE}` length.
    fn comment_len(&self, j: usize) -> usize {
        let t = self.tabs(j);
        if self.at(j + t) != Some(b';') {
            return 0;
        }
        let mut k = j + t + 1;
        while !matches!(self.at(k), None | Some(b'\r' | b'\n')) {
            k += 1;
        }
        match self.nl(k) {
            0 => 0,
            n => k + n - j,
        }
    }
    /// A `;` comment that reaches the end of input without a newline: re2c
    /// reads the terminating NUL looking for the newline, so no token (EOF).
    fn comment_eof_len(&self, j: usize) -> usize {
        let t = self.tabs(j);
        if self.at(j + t) != Some(b';') || self.s[j + t..].iter().any(|&c| c == b'\n' || c == b'\r') {
            return 0;
        }
        self.s.len() - j
    }
    fn label_run(&self, j: usize) -> usize {
        let mut k = j;
        while self.at(k).is_some_and(is_label_ch) {
            k += 1;
        }
        k - j
    }
    fn kw(&self, j: usize) -> Option<(usize, Tok)> {
        for (w, t) in [
            (&b"true"[..], Tok::True),
            (b"on", Tok::True),
            (b"yes", Tok::True),
            (b"false", Tok::False),
            (b"off", Tok::False),
            (b"none", Tok::False),
            (b"no", Tok::False),
            (b"null", Tok::Null),
        ] {
            if self.s.len() >= j + w.len() && self.s[j..j + w.len()].eq_ignore_ascii_case(w) {
                return Some((w.len() + self.tabs(j + w.len()), t));
            }
        }
        None
    }
    fn const_len(&self, j: usize) -> usize {
        if !self.at(j).is_some_and(|c| c.is_ascii_alphabetic() || c == b'_') {
            return 0;
        }
        let mut k = j + 1;
        while self.at(k).is_some_and(|c| c.is_ascii_alphanumeric() || c == b'_') {
            k += 1;
        }
        k - j
    }
    fn number_len(&self, j: usize) -> usize {
        let digits = |mut k: usize| {
            let st = k;
            while self.at(k).is_some_and(|c| c.is_ascii_digit()) {
                k += 1;
            }
            k - st
        };
        let mut best = 0;
        let neg = usize::from(self.at(j) == Some(b'-'));
        let d = digits(j + neg);
        if d > 0 {
            best = neg + d;
        }
        // DNUM: [0-9]*\.[0-9]+ | [0-9]+\.[0-9]*
        let d0 = digits(j);
        if self.at(j + d0) == Some(b'.') {
            let d1 = digits(j + d0 + 1);
            if d0 > 0 || d1 > 0 {
                best = best.max(d0 + 1 + d1);
            }
        }
        best
    }
    /// One LITERAL_DOLLAR (`$` not starting `${`), its length.
    fn literal_dollar(&self, j: usize) -> usize {
        match self.at(j + 1) {
            Some(b'\\') if j + 2 < self.s.len() => 3,
            Some(c) if c != b'{' && c != 0 => 2,
            _ => 0,
        }
    }
    fn value_chars(&self, j: usize) -> usize {
        let mut k = j;
        while let Some(c) = self.at(k) {
            if c == b'$' {
                match self.literal_dollar(k) {
                    0 => break,
                    n => k += n,
                }
            } else if b"$= \t\n\r;&|^~()!\"'\0".contains(&c) {
                break;
            } else {
                k += 1;
            }
        }
        k - j
    }
    fn section_chars(&self, j: usize) -> usize {
        let mut k = j;
        while let Some(c) = self.at(k) {
            if c == b'$' {
                match self.literal_dollar(k) {
                    0 => break,
                    n => k += n,
                }
            } else if c == b'\\' && k + 1 < self.s.len() {
                k += 2;
            } else if b"$\n\r;\"'\\]".contains(&c) {
                break;
            } else {
                k += 1;
            }
        }
        k - j
    }
    /// `'` [^']+ `'`.
    fn raw_sq(&self, j: usize) -> usize {
        if self.at(j) != Some(b'\'') || self.at(j + 1) == Some(b'\'') || j + 1 >= self.s.len() {
            return 0;
        }
        match self.s[j + 1..].iter().position(|&c| c == b'\'') {
            Some(p) => p + 2,
            None => 0,
        }
    }
    fn count_lines(&mut self, b: &[u8]) {
        for (k, &c) in b.iter().enumerate() {
            if c == b'\n' || (c == b'\r' && b.get(k + 1) != Some(&b'\n')) {
                self.line += 1;
            }
        }
    }
    fn push(&mut self, to: St) {
        self.stack.push(self.st);
        self.st = to;
    }
    fn pop(&mut self) {
        self.st = self.stack.pop().unwrap_or(St::Initial);
    }

    /// Longest candidate (ties: the earliest listed rule).
    fn pick(c: &[(usize, u8)]) -> Option<u8> {
        let mut best: Option<(usize, u8)> = None;
        for &(len, id) in c {
            if len > 0 && best.is_none_or(|(bl, _)| len > bl) {
                best = Some((len, id));
            }
        }
        best.map(|b| b.1)
    }

    fn next(&mut self) -> Tok {
        loop {
            let i = self.i;
            if self.st != St::Initial && self.st != St::Value && self.st != St::Raw && i >= self.s.len() {
                return Tok::End;
            }
            match self.st {
                St::Initial => {
                    let Some(c) = self.at(i) else { return Tok::End };
                    if c == b'[' {
                        self.i += 1;
                        self.st = if self.mode == Mode::Raw { St::SectionRaw } else { St::SectionValue };
                        return Tok::Section;
                    }
                    let l = self.label_run(i);
                    let off = if l > 0 && self.at(i + l) == Some(b'[') { l + 1 + self.tabs(i + l + 1) } else { 0 };
                    let kw = self.kw(i);
                    let t = self.tabs(i);
                    let eq = if self.at(i + t) == Some(b'=') { t + 1 + self.tabs(i + t + 1) } else { 0 };
                    let tok1 = usize::from(b":,.[]\"'()&|^+-/*=%$!~<>?@{}".contains(&c));
                    let cands = [
                        (off, 0),
                        (kw.as_ref().map_or(0, |k| k.0), 1),
                        (l, 2),
                        (eq, 3),
                        (t, 4),
                        (self.eol_len(i), 5),
                        (self.comment_len(i), 6),
                        (tok1, 7),
                        (self.comment_eof_len(i), 8),
                    ];
                    let Some(id) = Self::pick(&cands) else { return Tok::End };
                    let len = cands.iter().find(|x| x.1 == id).unwrap().0;
                    self.i += len;
                    match id {
                        0 => {
                            self.st = St::Offset;
                            return Tok::Offset(trim(&self.s[i..i + l]));
                        }
                        1 => return kw.unwrap().1,
                        2 => return Tok::Label(trim(&self.s[i..i + l])),
                        3 => {
                            self.st = if self.mode == Mode::Raw { St::Raw } else { St::Value };
                            return Tok::Eq;
                        }
                        4 => continue,
                        5 | 6 => {
                            self.line += 1;
                            return Tok::Eol;
                        }
                        // re2c reads the terminating NUL looking for the newline: no token.
                        8 => return Tok::End,
                        _ => return Tok::Ch(c),
                    }
                }
                St::Value => {
                    let Some(c) = self.at(i) else {
                        self.st = St::Initial;
                        return Tok::Eol;
                    };
                    if c == b'=' {
                        self.st = St::Initial;
                        return Tok::Eol;
                    }
                    // `$\` + the terminating NUL: re2c reads past the end (no token).
                    // `''` ends the value: the rest of the line is dropped.
                    if self.s[i..].starts_with(b"''") {
                        while !matches!(self.at(self.i), None | Some(b'\n' | b'\r')) {
                            self.i += 1;
                        }
                        self.st = St::Initial;
                        return Tok::Eol;
                    }
                    let vc = self.value_chars(i);
                    if i + vc == self.s.len() && self.s[i..].ends_with(b"$\\") {
                        return Tok::End;
                    }
                    let kw = self.kw(i);
                    let t = self.tabs(i);
                    let dq = if self.at(i + t) == Some(b'"') { t + 1 } else { 0 };
                    let op = if b"&|^~()!".contains(&c) { 1 + self.tabs(i + 1) } else { 0 };
                    let cands = [
                        (self.raw_sq(i), 0),
                        (if self.s[i..].starts_with(b"${") { 2 } else { 0 }, 1),
                        (kw.as_ref().map_or(0, |k| k.0), 2),
                        (self.eol_len(i), 3),
                        (self.const_len(i), 4),
                        (self.number_len(i), 5),
                        (op, 6),
                        (self.value_chars(i), 7),
                        (dq, 8),
                        (t, 9),
                        (self.comment_len(i), 10),
                        (self.comment_eof_len(i), 11),
                    ];
                    let Some(id) = Self::pick(&cands) else {
                        // A last unmatched byte (a lone `$`) is the end of input.
                        if i + 1 == self.s.len() && c == b'$' {
                            self.i += 1;
                            self.st = St::Initial;
                            return Tok::Eol;
                        }
                        return Tok::End;
                    };
                    let len = cands.iter().find(|x| x.1 == id).unwrap().0;
                    self.i += len;
                    let text = self.s[i..i + len].to_vec();
                    return match id {
                        0 => Tok::Raw(text[1..text.len() - 1].to_vec()),
                        1 => {
                            self.push(St::VarName);
                            Tok::DollarCurly
                        }
                        2 => kw.unwrap().1,
                        3 | 10 => {
                            self.st = St::Initial;
                            self.line += 1;
                            Tok::Eol
                        }
                        11 => Tok::End,
                        4 => Tok::Const(text),
                        5 => Tok::Num(text),
                        6 => Tok::Ch(c),
                        7 => Tok::Str(text),
                        8 => {
                            self.push(St::Dq);
                            Tok::Ch(b'"')
                        }
                        _ => Tok::Ws(text),
                    };
                }
                St::Raw => {
                    let Some(c) = self.at(i) else {
                        self.st = St::Initial;
                        return Tok::Eol;
                    };
                    let (e, cm) = (self.eol_len(i), self.comment_len(i));
                    if e > 0 || cm > 0 {
                        self.i += e.max(cm);
                        self.st = St::Initial;
                        self.line += 1;
                        return Tok::Eol;
                    }
                    let t = self.tabs(i);
                    if t > 0 && self.at(i + t).is_none_or(|c| matches!(c, b'\n' | b'\r' | b';' | 0)) {
                        self.i += t;
                        continue;
                    }
                    if matches!(c, b';' | 0) {
                        return Tok::End;
                    }
                    let start = i + t;
                    let mut j = start;
                    let mut sc = None;
                    while let Some(ch) = self.at(j) {
                        match ch {
                            b'\n' | b'\r' => break,
                            b';' => {
                                sc.get_or_insert(j);
                            }
                            b'"' if self.s[start] == b'"' => sc = None,
                            _ => {}
                        }
                        j += 1;
                    }
                    self.i = j;
                    let mut v = trim(&self.s[start..sc.unwrap_or(j)]);
                    if v.len() > 1 && v[0] == b'"' && v[v.len() - 1] == b'"' {
                        v = v[1..v.len() - 1].to_vec();
                    }
                    return Tok::Raw(v);
                }
                St::SectionValue | St::Offset => {
                    let c = self.s[i];
                    let t = self.tabs(i);
                    let close = if self.st == St::Offset {
                        if self.at(i + t) == Some(b']') { t + 1 } else { 0 }
                    } else if c == b']' {
                        let t2 = self.tabs(i + 1);
                        1 + t2 + self.nl(i + 1 + t2)
                    } else {
                        0
                    };
                    let dq = if self.at(i + t) == Some(b'"') { t + 1 } else { 0 };
                    let cands = [
                        (self.raw_sq(i), 0),
                        (close, 1),
                        (if self.s[i..].starts_with(b"${") { 2 } else { 0 }, 2),
                        (self.const_len(i), 3),
                        (self.number_len(i), 4),
                        (self.section_chars(i), 5),
                        (dq, 6),
                        (t, 7),
                    ];
                    let Some(id) = Self::pick(&cands) else { return Tok::End };
                    let len = cands.iter().find(|x| x.1 == id).unwrap().0;
                    self.i += len;
                    let text = self.s[i..i + len].to_vec();
                    return match id {
                        0 => Tok::Raw(text[1..text.len() - 1].to_vec()),
                        1 => {
                            if self.st == St::SectionValue {
                                self.line += 1;
                            }
                            self.st = St::Initial;
                            Tok::Ch(b']')
                        }
                        2 => {
                            self.push(St::VarName);
                            Tok::DollarCurly
                        }
                        3 => Tok::Const(text),
                        4 => Tok::Num(text),
                        5 => Tok::Str(text),
                        6 => {
                            self.push(St::Dq);
                            Tok::Ch(b'"')
                        }
                        _ => Tok::Ws(text),
                    };
                }
                St::SectionRaw => {
                    if self.s[i] == b']' {
                        let t2 = self.tabs(i + 1);
                        self.i += 1 + t2 + self.nl(i + 1 + t2);
                        self.st = St::Initial;
                        self.line += 1;
                        return Tok::Ch(b']');
                    }
                    let mut j = i;
                    while !matches!(self.at(j), None | Some(b']' | b'\n' | b'\r')) {
                        j += 1;
                    }
                    if j == i {
                        return Tok::End;
                    }
                    self.i = j;
                    return Tok::Raw(self.s[i..j].to_vec());
                }
                St::Dq => {
                    if self.s[i] == b'"' {
                        self.i += 1 + self.tabs(i + 1);
                        self.pop();
                        return Tok::Ch(b'"');
                    }
                    if self.s[i..].starts_with(b"${") {
                        self.i += 2;
                        self.push(St::VarName);
                        return Tok::DollarCurly;
                    }
                    let n = self.s.len();
                    let mut j = i;
                    while j < n {
                        let c = self.s[j];
                        j += 1;
                        match c {
                            b'"' => {
                                j -= 1;
                                break;
                            }
                            b'$' if j < n && self.s[j] == b'{' => {
                                j -= 1;
                                break;
                            }
                            b'\\' if j < n => {
                                let e = self.s[j];
                                j += 1;
                                if e == b'"' && (j >= n || matches!(self.s[j], b'\n' | b'\r')) {
                                    j -= 1;
                                    break;
                                }
                            }
                            _ => {}
                        }
                    }
                    self.i = j;
                    let raw = self.s[i..j].to_vec();
                    self.count_lines(&raw);
                    return Tok::Quoted(escape(&raw));
                }
                St::Fallback => {
                    if self.s[i] == b'}' {
                        self.i += 1;
                        self.pop();
                        return Tok::Ch(b'}');
                    }
                    let t = self.tabs(i);
                    let dq = if self.at(i + t) == Some(b'"') { t + 1 } else { 0 };
                    let mut vc = self.value_chars(i);
                    if let Some(p) = self.s[i..i + vc].iter().position(|&c| c == b'}') {
                        vc = p;
                    }
                    let cands = [
                        (self.raw_sq(i), 0),
                        (if self.s[i..].starts_with(b"${") { 2 } else { 0 }, 1),
                        (self.const_len(i), 4),
                        (self.number_len(i), 5),
                        (vc, 7),
                        (dq, 8),
                        (t, 9),
                    ];
                    let Some(id) = Self::pick(&cands) else { return Tok::End };
                    let len = cands.iter().find(|x| x.1 == id).unwrap().0;
                    self.i += len;
                    let text = self.s[i..i + len].to_vec();
                    return match id {
                        0 => Tok::Raw(text[1..text.len() - 1].to_vec()),
                        1 => {
                            self.push(St::VarName);
                            Tok::DollarCurly
                        }
                        4 => Tok::Const(text),
                        5 => Tok::Num(text),
                        7 => Tok::Str(text),
                        8 => {
                            self.push(St::Dq);
                            Tok::Ch(b'"')
                        }
                        _ => Tok::Ws(text),
                    };
                }
                St::VarName => {
                    if self.s[i] == b'}' {
                        self.i += 1;
                        self.pop();
                        return Tok::Ch(b'}');
                    }
                    if self.s[i..].starts_with(b":-") {
                        self.i += 2;
                        self.st = St::Fallback;
                        return Tok::Fallback;
                    }
                    let mut l = self.label_run(i);
                    if let Some(p) = self.s[i..i + l].windows(2).position(|w| w == b":-") {
                        l = p;
                    }
                    if l == 0 {
                        return Tok::End;
                    }
                    self.i += l;
                    return Tok::VarName(trim(&self.s[i..i + l]));
                }
            }
        }
    }
}

/// zend_ini_escape_string for `"`: `\"`, `\\`, `\$` lose the backslash.
fn escape(s: &[u8]) -> Vec<u8> {
    let mut o = Vec::with_capacity(s.len());
    let mut k = 0;
    while k < s.len() {
        if s[k] == b'\\' {
            k += 1;
            match s.get(k) {
                None => o.push(b'\\'),
                Some(&c @ (b'"' | b'\\' | b'$')) => o.push(c),
                Some(&c) => o.extend_from_slice(&[b'\\', c]),
            }
        } else {
            o.push(s[k]);
        }
        k += 1;
    }
    o
}

#[derive(Clone, Debug)]
enum V {
    S(Vec<u8>),
    L(i64),
    D(f64),
    B(bool),
    N,
}

/// The result tree: ordered, with PHP symtable keys and next-free index.
#[derive(Default)]
struct Arr {
    items: Vec<(Key, Node)>,
    next: Option<i64>,
}

enum Node {
    Val(V),
    Arr(Arr),
}

fn sym_key(b: &[u8]) -> Key {
    Key::from_bytes(b)
}

impl Arr {
    fn pos(&self, k: &Key) -> Option<usize> {
        self.items.iter().position(|(x, _)| x == k)
    }
    fn set(&mut self, k: Key, n: Node) -> usize {
        if let Key::Int(i) = k {
            self.next = Some(match self.next {
                Some(m) if i < m => m,
                _ => i.wrapping_add(1),
            });
        }
        match self.pos(&k) {
            Some(p) => {
                self.items[p].1 = n;
                p
            }
            None => {
                self.items.push((k, n));
                self.items.len() - 1
            }
        }
    }
    fn append(&mut self, n: Node) {
        let k = self.next.unwrap_or(0);
        self.set(Key::Int(k), n);
    }
}

impl<'m> Vm<'m> {
    pub(super) fn ho_parse_ini(&mut self, args: Vec<Zval>, file: bool) -> Result<Zval, PhpError> {
        let fname = if file { "parse_ini_file" } else { "parse_ini_string" };
        if args.is_empty() || args.len() > 3 {
            let q = if args.is_empty() { "at least 1 argument" } else { "at most 3 arguments" };
            return Err(PhpError::ArgumentCountError(format!("{fname}() expects {q}, {} given", args.len())));
        }
        let src = convert::to_zstr_cast(&args[0], &mut self.diags).as_bytes().to_vec();
        let sections = args.get(1).is_some_and(|v| convert::to_bool(v, &mut self.diags));
        let mode = match args.get(2).map_or(0, |v| convert::to_long_cast(v, &mut self.diags)) {
            0 => Mode::Normal,
            1 => Mode::Raw,
            2 => Mode::Typed,
            _ => {
                self.diags.push(Diag::Warning("Invalid scanner mode".to_string()));
                return Ok(Zval::Bool(false));
            }
        };
        let (text, unit) = if file {
            if src.is_empty() {
                return Err(PhpError::ValueError(format!("{fname}(): Argument #1 ($filename) must not be empty")));
            }
            match std::fs::read(std::ffi::OsStr::from_encoded_bytes_unchecked_safe(&src)) {
                Ok(t) => (t, String::from_utf8_lossy(&src).into_owned()),
                Err(e) => {
                    let why = e.to_string();
                    let why = why.split(" (os error").next().unwrap_or("");
                    self.diags.push(Diag::Warning(format!("{fname}({}): Failed to open stream: {why}", String::from_utf8_lossy(&src))));
                    return Ok(Zval::Bool(false));
                }
            }
        } else {
            (src, "Unknown".to_string())
        };
        let mut p = Parser { lx: Lexer { s: &text, i: 0, st: St::Initial, stack: Vec::new(), mode, line: 1 }, tok: Tok::End, tok_line: 1, err_line: 1, vm: self };
        p.bump();
        let mut root = Arr::default();
        match p.run(&mut root, sections) {
            Ok(()) => Ok(to_zval(Node::Arr(root))),
            Err(msg) => {
                let line = p.err_line;
                // zend_ini_parser's error buffer ends with a newline.
                self.diags.push(Diag::Warning(format!("{msg} in {unit} on line {line}\n")));
                Ok(Zval::Bool(false))
            }
        }
    }
}

trait FromBytesSafe {
    fn from_encoded_bytes_unchecked_safe(b: &[u8]) -> &std::ffi::OsStr;
}
impl FromBytesSafe for std::ffi::OsStr {
    fn from_encoded_bytes_unchecked_safe(b: &[u8]) -> &std::ffi::OsStr {
        use std::os::unix::ffi::OsStrExt;
        std::ffi::OsStr::from_bytes(b)
    }
}

fn to_zval(n: Node) -> Zval {
    match n {
        Node::Val(V::S(s)) => Zval::Str(PhpStr::new(s)),
        Node::Val(V::L(l)) => Zval::Long(l),
        Node::Val(V::D(d)) => Zval::Double(d),
        Node::Val(V::B(b)) => Zval::Bool(b),
        Node::Val(V::N) => Zval::Null,
        Node::Arr(a) => {
            let mut out = PhpArray::new();
            for (k, v) in a.items {
                out.insert(k, to_zval(v));
            }
            Zval::Array(Rc::new(out))
        }
    }
}

struct Parser<'a, 'v, 'm> {
    lx: Lexer<'a>,
    tok: Tok,
    /// Scanner line when `tok` was read, and the line an error reports.
    tok_line: u32,
    err_line: u32,
    vm: &'v mut Vm<'m>,
}

type PR<T> = Result<T, String>;

impl<'a, 'v, 'm> Parser<'a, 'v, 'm> {
    fn bump(&mut self) -> Tok {
        let t = std::mem::replace(&mut self.tok, self.lx.next());
        self.tok_line = self.lx.line;
        t
    }
    fn unexpected(&mut self, expecting: &str) -> String {
        self.err_line = self.tok_line;
        format!("syntax error, unexpected {}{expecting}", self.tok.name())
    }
    fn expect(&mut self, c: u8, expecting: &str) -> PR<()> {
        if self.tok == Tok::Ch(c) {
            self.bump();
            Ok(())
        } else {
            Err(self.unexpected(expecting))
        }
    }
    fn to_s(&mut self, v: V) -> Vec<u8> {
        match v {
            V::S(s) => s,
            V::L(l) => l.to_string().into_bytes(),
            V::D(d) => convert::to_zstr_cast(&Zval::Double(d), &mut self.vm.diags).as_bytes().to_vec(),
            V::B(true) => b"1".to_vec(),
            V::B(false) | V::N => Vec::new(),
        }
    }
    fn concat(&mut self, a: Option<V>, b: V) -> V {
        match a {
            None => b,
            Some(a) => {
                let mut s = self.to_s(a);
                s.extend(self.to_s(b));
                V::S(s)
            }
        }
    }

    fn run(&mut self, root: &mut Arr, sections: bool) -> PR<()> {
        let mut section: Option<usize> = None;
        loop {
            let line_t = self.tok_line;
            match self.bump() {
                Tok::End => return Ok(()),
                Tok::Eol => {}
                Tok::Section => {
                    let v = self.list(true)?.unwrap_or(V::S(Vec::new()));
                    self.expect(b']', ", expecting ']'")?;
                    if sections {
                        let name = self.to_s(v);
                        section = Some(root.set(sym_key(&name), Node::Arr(Arr::default())));
                    }
                }
                Tok::Label(l) => {
                    if self.tok == Tok::Eq {
                        self.bump();
                        let v = self.string_or_value()?;
                        let tgt = target(root, section);
                        tgt.set(sym_key(&l), Node::Val(v));
                    }
                }
                Tok::Offset(l) => {
                    let off = if self.tok == Tok::Ch(b']') { None } else { self.list(false)? };
                    self.expect(b']', ", expecting ']'")?;
                    if self.tok != Tok::Eq {
                        return Err(self.unexpected(", expecting '='"));
                    }
                    self.bump();
                    let v = self.string_or_value()?;
                    let off = off.map(|o| match o {
                        V::L(l) => Key::Int(l),
                        o => {
                            let s = self.to_s(o);
                            if s.is_empty() { Key::Int(i64::MIN) } else { sym_key(&s) }
                        }
                    });
                    let tgt = target(root, section);
                    let k = sym_key(&l);
                    let p = match tgt.pos(&k) {
                        Some(p) if matches!(tgt.items[p].1, Node::Arr(_)) => p,
                        _ => tgt.set(k, Node::Arr(Arr::default())),
                    };
                    let Node::Arr(a) = &mut tgt.items[p].1 else { unreachable!() };
                    match off {
                        Some(k) if k != Key::Int(i64::MIN) => {
                            a.set(k, Node::Val(v));
                        }
                        _ => a.append(Node::Val(v)),
                    }
                }
                t => {
                    // Put the token back for the message.
                    let next = std::mem::replace(&mut self.tok, t);
                    let m = self.unexpected("");
                    self.err_line = line_t;
                    self.tok = next;
                    return Err(m);
                }
            }
        }
    }

    fn string_or_value(&mut self) -> PR<V> {
        let typed = self.lx.mode == Mode::Typed;
        match self.tok {
            Tok::True | Tok::False => {
                let b = self.bump() == Tok::True;
                Ok(if typed { V::B(b) } else { V::S(if b { b"1".to_vec() } else { Vec::new() }) })
            }
            Tok::Null => {
                self.bump();
                Ok(if typed { V::N } else { V::S(Vec::new()) })
            }
            Tok::Eol => {
                self.bump();
                Ok(V::S(Vec::new()))
            }
            _ => self.expr(),
        }
    }

    fn expr(&mut self) -> PR<V> {
        let mut l = self.unary()?;
        while let Tok::Ch(op @ (b'|' | b'&' | b'^')) = self.tok {
            self.bump();
            let r = self.unary()?;
            l = self.op(op, l, Some(r));
        }
        Ok(l)
    }

    fn unary(&mut self) -> PR<V> {
        match self.tok {
            Tok::Ch(op @ (b'~' | b'!')) => {
                self.bump();
                let v = self.unary()?;
                Ok(self.op(op, v, None))
            }
            Tok::Ch(b'(') => {
                self.bump();
                let v = self.expr()?;
                self.expect(b')', ", expecting '^' or '|' or '&' or ')'")?;
                Ok(v)
            }
            _ => match self.list(false)? {
                Some(v) => Ok(v),
                None => Err(self.unexpected("")),
            },
        }
    }

    /// zend_ini_do_op: C `int` arithmetic on atoi() of each operand.
    fn op(&mut self, op: u8, a: V, b: Option<V>) -> V {
        let int = |v: V, p: &mut Self| -> i32 {
            match v {
                V::L(l) => l as i32,
                V::D(d) => d as i32,
                v => {
                    let s = p.to_s(v);
                    let t = s.iter().position(|c| !matches!(c, b' ' | b'\t' | b'\n' | b'\r' | 0x0b | 0x0c)).unwrap_or(s.len());
                    let (neg, mut k) = match s.get(t) {
                        Some(b'-') => (true, t + 1),
                        Some(b'+') => (false, t + 1),
                        _ => (false, t),
                    };
                    let mut n: i64 = 0;
                    while let Some(d) = s.get(k).filter(|c| c.is_ascii_digit()) {
                        n = n.saturating_mul(10).saturating_add((d - b'0') as i64);
                        k += 1;
                    }
                    (if neg { n.saturating_neg() } else { n }) as i32
                }
            }
        };
        let x = int(a, self);
        let y = b.map_or(0, |b| int(b, self));
        let r = match op {
            b'|' => x | y,
            b'&' => x & y,
            b'^' => x ^ y,
            b'~' => !x,
            _ => i32::from(x == 0),
        };
        if self.lx.mode == Mode::Typed { V::L(r as i64) } else { V::S(r.to_string().into_bytes()) }
    }

    /// var_string_list (value/offset: constants expand) or
    /// var_string_list_section (`section`: literal); `None` when empty.
    fn list(&mut self, section: bool) -> PR<Option<V>> {
        let mut acc: Option<V> = None;
        let mut first_num = false;
        loop {
            let v = match &self.tok {
                Tok::DollarCurly => self.list_one_var()?,
                Tok::Ch(b'"') => {
                    self.bump();
                    let mut s: Option<V> = None;
                    loop {
                        match self.tok.clone() {
                            Tok::Quoted(q) => {
                                self.bump();
                                s = Some(self.concat(s, V::S(q)));
                            }
                            Tok::DollarCurly => {
                                let v = self.list_one_var()?;
                                s = Some(self.concat(s, v));
                            }
                            _ => break,
                        }
                    }
                    self.expect(b'"', ", expecting TC_DOLLAR_CURLY or TC_QUOTED_STRING or '\"'")?;
                    s.unwrap_or(V::S(Vec::new()))
                }
                Tok::Const(c) => {
                    let c = c.clone();
                    self.bump();
                    if section { V::S(c) } else { self.constant(c) }
                }
                Tok::Num(n) => {
                    let n = n.clone();
                    self.bump();
                    if acc.is_none() {
                        first_num = true;
                    }
                    V::S(n)
                }
                Tok::Raw(s) | Tok::Str(s) | Tok::Ws(s) => {
                    let s = s.clone();
                    self.bump();
                    V::S(s)
                }
                _ => {
                    // TYPED: a value that starts with a number and is numeric as a
                    // whole (trailing whitespace allowed) becomes int/float.
                    if let (true, Mode::Typed, false, Some(V::S(t))) = (first_num, self.lx.mode, section, &acc) {
                        match php_types::numstr::parse_numeric_ex(t, false) {
                            Some(php_types::numstr::NumStrInfo { num: php_types::numstr::Num::Long(l), .. }) => return Ok(Some(V::L(l))),
                            Some(php_types::numstr::NumStrInfo { num: php_types::numstr::Num::Double(d), oflow: 0, .. }) => return Ok(Some(V::D(d))),
                            _ => {}
                        }
                    }
                    return Ok(acc);
                }
            };
            acc = Some(self.concat(acc, v));
        }
    }

    /// cfg_var_ref: `${NAME}` or `${NAME:-fallback}` (env value, else fallback, else "").
    fn list_one_var(&mut self) -> PR<V> {
        self.bump();
        let Tok::VarName(n) = self.tok.clone() else { return Err(self.unexpected(", expecting TC_VARNAME")) };
        self.bump();
        let fallback = if self.tok == Tok::Fallback {
            self.bump();
            Some(self.list(false)?.unwrap_or(V::S(Vec::new())))
        } else {
            None
        };
        if self.tok != Tok::Ch(b'}') {
            return Err(self.unexpected(if fallback.is_some() { ", expecting '}'" } else { ", expecting TC_FALLBACK or '}'" }));
        }
        self.bump();
        let env = std::env::var_os(std::ffi::OsStr::from_encoded_bytes_unchecked_safe(&n)).map(|v| v.into_encoded_bytes());
        Ok(match (env, fallback) {
            (Some(e), _) => V::S(e),
            (None, Some(f)) => f,
            (None, None) => V::S(Vec::new()),
        })
    }

    /// zend_ini_get_constant: a defined constant's string value, else the name.
    fn constant(&mut self, name: Vec<u8>) -> V {
        match self.vm.ho_constant(vec![Zval::Str(PhpStr::new(name.clone()))]) {
            Ok(v) => V::S(convert::to_zstr_cast(&v, &mut self.vm.diags).as_bytes().to_vec()),
            Err(_) => V::S(name),
        }
    }
}

fn target(root: &mut Arr, section: Option<usize>) -> &mut Arr {
    match section.filter(|&p| matches!(root.items[p].1, Node::Arr(_))) {
        Some(p) => match &mut root.items[p].1 {
            Node::Arr(a) => a,
            Node::Val(_) => unreachable!(),
        },
        None => root,
    }
}
