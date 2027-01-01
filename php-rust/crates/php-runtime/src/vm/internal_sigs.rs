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
    // (lot 98) Not `static`: to reflection it is a class type.
    const BUILTIN: [&str; 14] =
        ["array", "bool", "callable", "false", "float", "int", "iterable", "mixed", "never", "null", "object", "string", "true", "void"];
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

/// (lot 98) The value of a default of internal_methods.tsv, when it is a literal.
fn literal(raw: &str) -> Option<Zval> {
    Some(match raw {
        "null" => Zval::Null,
        "true" | "false" => Zval::Bool(raw == "true"),
        "[]" => Zval::Array(Rc::new(PhpArray::new())),
        _ => match raw.strip_prefix('"').and_then(|s| s.strip_suffix('"')) {
            Some(s) => Zval::Str(PhpStr::new(super::super::zpp::unescape(s.as_bytes()))),
            None => Zval::Long(raw.parse().ok()?),
        },
    })
}

impl Vm<'_> {
    /// (lot 98) What PHP's table (internal_methods.tsv) says of method name of the internal class, over the descriptor d
    /// of its prelude body: the return type, real or tentative, `final`, and the parameters' types and default texts.
    /// The parameters stay as the prelude has them where theirs are not PHP's, by count or by name.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn overlay_method(d: &mut PhpArray, class: &[u8], name: &[u8]) {
        let Some((flags, ret, cols)) = crate::lower::table_row(class, name) else { return };
        let of = |kind: &str| type_descriptor(ret.strip_prefix(kind).unwrap_or(""));
        put(d, b"returnType", of("R:"));
        put(d, b"tentativeType", of("T:"));
        put(d, b"final", Zval::Bool(flags.contains('f')));
        let field = |p: &PhpArray, k: &[u8]| p.get(&Key::Str(PhpStr::new(k.to_vec()))).cloned();
        let Some(Zval::Array(mine)) = field(d, b"params") else { return };
        let cols: Vec<Vec<&str>> = cols.split('\t').filter(|c| !c.is_empty()).map(|c| c.split('\u{1f}').collect()).collect();
        let mut params = PhpArray::new();
        for (i, c) in cols.iter().enumerate() {
            let (Some(Zval::Array(p)), &[pf, pname, ty, raw]) = (mine.get(&Key::Int(i as i64)), &c[..]) else { return };
            let is = |k: &[u8]| matches!(field(p, k), Some(Zval::Bool(true)));
            if !matches!(field(p, b"name"), Some(Zval::Str(s)) if s.as_bytes() == pname.as_bytes()) || is(b"variadic") != pf.contains('v') {
                return;
            }
            let mut p = (**p).clone();
            put(&mut p, b"type", type_descriptor(ty));
            if !pf.contains('o') {
                // Required in PHP: a default here only tells the prelude that the argument is missing.
                put(&mut p, b"optional", Zval::Bool(false));
            } else if is(b"hasDefault") && pf.contains('D') {
                put(&mut p, b"text", text(raw));
                if let Some(v) = literal(raw) {
                    put(&mut p, b"default", v);
                } else if !raw.contains(' ') && !raw.ends_with("::class") {
                    // A constant: read by its name when the value is asked for.
                    put(&mut p, b"raw", text(raw));
                    put(&mut p, b"defaultConstant", text(raw));
                }
            } else if is(b"hasDefault") {
                // Optional with no default to show (`<default>`): ours is the prelude's own.
                put(&mut p, b"hasDefault", Zval::Bool(false));
                put(&mut p, b"defaultError", Zval::Bool(true));
            }
            let _ = params.append(Zval::Array(Rc::new(p)));
        }
        if params.len() == mine.len() {
            put(d, b"params", Zval::Array(Rc::new(params)));
        }
    }

    /// (lot 98) Method name of class cid is the prelude's own machinery (`__offsetRef`), not a method of PHP: reflection
    /// has no such method. Asked of the two array classes only.
    pub(in crate::vm) fn engine_method(&self, cid: ClassId, name: &[u8]) -> bool {
        let c = &self.classes[cid];
        name.starts_with(b"__") && matches!(&c.name[..], b"ArrayIterator" | b"ArrayObject") && &c.file[..] == b"prelude" && crate::lower::table_row(&c.name, name).is_none()
    }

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
