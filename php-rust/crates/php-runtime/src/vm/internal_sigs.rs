//! S-195 lot 81 — the signatures of the internal functions, as PHP 8.5.7 reflects them (`internal_sigs.tsv`, taken
//! from the oracle: name, flags, return type, then one field per parameter).
//!
//! Read only by Reflection, at the first request: no call is checked against this table.

use super::*;

fn put(a: &mut PhpArray, k: &[u8], v: Zval) {
    a.insert(Key::Str(PhpStr::new(k.to_vec())), v);
}
fn text(s: &str) -> Zval {
    Zval::Str(PhpStr::new(s.as_bytes().to_vec()))
}

/// One named member of a type, as the prelude's `ReflectionNamedType::__fromInfo` reads it.
fn named(name: &str, nullable: bool) -> Zval {
    const BUILTIN: [&str; 15] =
        ["array", "bool", "callable", "false", "float", "int", "iterable", "mixed", "never", "null", "object", "string", "true", "void", "static"];
    let mut a = PhpArray::new();
    put(&mut a, b"name", text(name));
    put(&mut a, b"builtin", Zval::Bool(BUILTIN.contains(&name)));
    put(&mut a, b"nullable", Zval::Bool(nullable || name == "mixed" || name == "null"));
    Zval::Array(Rc::new(a))
}

/// The type as Zend prints it (`?int`, `array|string|null`, empty for none) → the descriptor of reflection.
fn type_descriptor(s: &str) -> Zval {
    if s.is_empty() {
        return Zval::Bool(false);
    }
    if let Some(inner) = s.strip_prefix('?') {
        return named(inner, true);
    }
    if !s.contains('|') {
        return named(s, false);
    }
    let mut types = PhpArray::new();
    for m in s.split('|') {
        let _ = types.append(named(m, false));
    }
    let mut a = PhpArray::new();
    put(&mut a, b"kind", text("union"));
    put(&mut a, b"types", Zval::Array(Rc::new(types)));
    put(&mut a, b"nullable", Zval::Bool(s.split('|').any(|m| m == "null")));
    Zval::Array(Rc::new(a))
}

impl Vm<'_> {
    /// The names of the non-variadic parameters of the internal function `name`, in order (S-195 lot 82: a call
    /// by name to a builtin the stub table of `zpp` does not have).
    pub(in crate::vm) fn internal_param_names(name: &[u8]) -> Option<Vec<&'static str>> {
        let line = include_str!("internal_sigs.tsv")
            .lines()
            .find(|l| l.split('\t').next().is_some_and(|f| f.as_bytes().eq_ignore_ascii_case(name)))?;
        let field = |c: &'static str, n: usize| c.split('\u{1f}').nth(n);
        line.split('\t').skip(3).filter(|c| !field(c, 0).is_some_and(|f| f.contains('v'))).map(|c| field(c, 1)).collect()
    }

    /// The reflection descriptor of internal function `name` (the shape of `build_func_descriptor`), or `None` when
    /// PHP 8.5.7 has no such function. A default is carried as text (`raw`) and as the serialized value the oracle
    /// gave (`default`, base64): the prelude evaluates it when asked.
    pub(in crate::vm) fn internal_sig(name: &[u8]) -> Option<PhpArray> {
        let name = name.strip_prefix(b"\\").unwrap_or(name);
        let line = include_str!("internal_sigs.tsv")
            .lines()
            .find(|l| l.split('\t').next().is_some_and(|f| f.as_bytes().eq_ignore_ascii_case(name)))?;
        let mut cols = line.split('\t');
        let (fname, flags, ret) = (cols.next()?, cols.next()?, cols.next()?);
        let mut params = PhpArray::new();
        for (i, col) in cols.enumerate() {
            let mut f = col.split('\u{1f}');
            let (pf, pname, ty, raw, ser) = (f.next()?, f.next()?, f.next()?, f.next()?, f.next()?);
            let has = pf.contains('D');
            let mut p = PhpArray::new();
            put(&mut p, b"name", text(pname));
            put(&mut p, b"position", Zval::Long(i as i64));
            put(&mut p, b"optional", Zval::Bool(pf.contains('o')));
            put(&mut p, b"variadic", Zval::Bool(pf.contains('v')));
            // `R`: by reference when it can (ZEND_SEND_PREFER_REF) — still passable by value.
            put(&mut p, b"byref", if pf.contains('R') { Zval::Long(2) } else { Zval::Bool(pf.contains('r')) });
            put(&mut p, b"type", type_descriptor(ty));
            put(&mut p, b"hasDefault", Zval::Bool(has));
            put(&mut p, b"default", text(ser));
            // `true`: optional with no default to show (the prelude prints `<default>`)
            put(&mut p, b"defaultError", Zval::Bool(pf.contains('o') && !has && !pf.contains('v')));
            put(&mut p, b"defaultConstant", if pf.contains('c') { text(raw) } else { Zval::Bool(false) });
            put(&mut p, b"promoted", Zval::Bool(false));
            put(&mut p, b"declClass", text(""));
            put(&mut p, b"declFunc", text(fname));
            if has {
                put(&mut p, b"raw", text(raw));
            }
            let _ = params.append(Zval::Array(Rc::new(p)));
        }
        let mut d = PhpArray::new();
        put(&mut d, b"name", text(fname));
        put(&mut d, b"returnType", type_descriptor(ret));
        put(&mut d, b"params", Zval::Array(Rc::new(params)));
        put(&mut d, b"doc", Zval::Bool(false));
        put(&mut d, b"isGenerator", Zval::Bool(false));
        put(&mut d, b"byRef", Zval::Bool(flags.contains('r')));
        put(&mut d, b"deprecated", Zval::Bool(flags.contains('d')));
        for k in [&b"file"[..], b"startLine", b"endLine"] {
            put(&mut d, k, Zval::Bool(false));
        }
        Some(d)
    }
}
