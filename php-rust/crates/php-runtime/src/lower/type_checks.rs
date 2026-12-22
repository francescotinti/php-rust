//! Compile-time validation of a type declaration (S-195, cure 98): zend_compile_typename_ex.
//!
//! One judgement per declared type (parameter, return, property, class constant): duplicate and redundant
//! members, mixed/void/never as standalone types, what an intersection may hold, object beside a class.
//! Messages, their order and the line they are dated at follow zend_compile.c. A class name this pass
//! cannot resolve (a grouped import, parent) never matches another: the error is then left out, not guessed.

use super::*;

pub(super) const NULL: u32 = 1;
pub(super) const FALSE: u32 = 2;
pub(super) const TRUE: u32 = 4;
pub(super) const INT: u32 = 8;
pub(super) const FLOAT: u32 = 16;
pub(super) const STRING: u32 = 32;
pub(super) const ARRAY: u32 = 64;
pub(super) const OBJECT: u32 = 128;
pub(super) const CALLABLE: u32 = 256;
pub(super) const VOID: u32 = 512;
pub(super) const NEVER: u32 = 1024;
pub(super) const STATIC: u32 = 2048;

/// zend_lookup_builtin_type_by_name: the names a leading backslash is refused on.
const BUILTIN: [&[u8]; 12] = [
    b"null", b"void", b"never", b"iterable", b"object", b"mixed", b"int", b"float", b"string", b"bool", b"false", b"true",
];

/// Why a judgement stops: an error to raise, or (None) a shape this pass leaves to the lowering.
type Stop = Option<String>;

enum Single {
    Mask(u32),
    Mixed,
    Iterable,
    /// A class name as Zend prints it; one starting with NUL is unknown and equals nothing.
    Class(String),
    /// self / parent where the scope is not known while compiling: the keyword stays, as written.
    Keyword(String),
}

enum Entry {
    Name(String),
    Inter(Vec<String>),
}

pub(super) struct Names<'a> {
    pub ns: &'a [u8],
    /// The class self stands for, when Zend substitutes it while compiling.
    pub this: Option<String>,
    /// The class parent stands for, likewise.
    pub parent: Option<String>,
    /// Trait, anonymous class, closure: self and parent stay keywords.
    pub keywords: bool,
    /// The class imports of the unit; None when one of them has a form this pass does not read.
    pub uses: Option<&'a [(Vec<u8>, Vec<u8>)]>,
}

/// The scalar part of a declared type and whether it holds a class (zend_type masks, no judgement).
pub(super) fn shape(h: &Hint<'_>) -> (u32, bool) {
    match h {
        Hint::Nullable(n) => { let (m, c) = shape(n.hint); (m | NULL, c) }
        Hint::Parenthesized(p) => shape(p.hint),
        Hint::Union(u) => { let (a, b) = (shape(u.left), shape(u.right)); (a.0 | b.0, a.1 || b.1) }
        Hint::Null(_) => (NULL, false),
        Hint::True(_) => (TRUE, false),
        Hint::False(_) => (FALSE, false),
        Hint::Bool(_) => (FALSE | TRUE, false),
        Hint::Integer(_) => (INT, false),
        Hint::Float(_) => (FLOAT, false),
        Hint::String(_) => (STRING, false),
        Hint::Array(_) => (ARRAY, false),
        Hint::Object(_) => (OBJECT, false),
        Hint::Callable(_) => (CALLABLE, false),
        Hint::Void(_) => (VOID, false),
        Hint::Never(_) => (NEVER, false),
        Hint::Static(_) => (STATIC, false),
        Hint::Mixed(_) => (NULL | FALSE | TRUE | INT | FLOAT | STRING | ARRAY | OBJECT, false),
        Hint::Iterable(_) => (ARRAY, true),
        _ => (0, true),
    }
}

/// zend_type_to_string over the scalar part of a type.
fn mask_names(m: u32, out: &mut Vec<String>) {
    let table = [(STATIC, "static"), (CALLABLE, "callable"), (OBJECT, "object"), (ARRAY, "array"), (STRING, "string"), (INT, "int"), (FLOAT, "float")];
    for (bit, name) in table {
        if m & bit != 0 { out.push(name.into()); }
    }
    match m & (FALSE | TRUE) {
        x if x == FALSE | TRUE => out.push("bool".into()),
        FALSE => out.push("false".into()),
        TRUE => out.push("true".into()),
        _ => {}
    }
    for (bit, name) in [(VOID, "void"), (NEVER, "never"), (NULL, "null")] {
        if m & bit != 0 { out.push(name.into()); }
    }
}

fn mask_str(m: u32) -> String {
    let mut v = Vec::new();
    mask_names(m, &mut v);
    v.join("|")
}

fn same(a: &str, b: &str) -> bool {
    !a.starts_with('\0') && a.eq_ignore_ascii_case(b)
}

fn part(what: &str) -> Stop {
    Some(format!("Type {what} cannot be part of an intersection type"))
}

/// zend_assert_valid_class_name over a qualified name: its last segment may not be a reserved word.
fn valid(full: String) -> Result<Single, Stop> {
    let last = full.rsplit('\\').next().unwrap_or(&full);
    if BUILTIN.iter().chain([&b"array"[..], b"callable"].iter()).any(|b| last.as_bytes().eq_ignore_ascii_case(b)) {
        return Err(Some(format!("Cannot use \"{full}\" as a type name as it is reserved")));
    }
    Ok(Single::Class(full))
}

fn unknown() -> Single {
    Single::Class("\0".into())
}

impl Names<'_> {
    fn class(&self, id: &Identifier<'_>) -> Result<Single, Stop> {
        let v = id.value();
        if let Identifier::FullyQualified(_) = id {
            let v = v.strip_prefix(b"\\").unwrap_or(v);
            if BUILTIN.iter().any(|b| v.eq_ignore_ascii_case(b)) {
                return Err(Some(format!("Type declaration '{}' must be unqualified", lossy(v).to_ascii_lowercase())));
            }
            return valid(lossy(v).into_owned());
        }
        let within = |rest: &[u8]| if self.ns.is_empty() { lossy(rest).into_owned() } else { format!("{}\\{}", lossy(self.ns), lossy(rest)) };
        if v.len() > 10 && v[..10].eq_ignore_ascii_case(b"namespace\\") {
            if BUILTIN.iter().any(|b| v[10..].eq_ignore_ascii_case(b)) {
                return Err(Some(format!("Type declaration '{}' must be unqualified", lossy(&v[10..]).to_ascii_lowercase())));
            }
            return valid(within(&v[10..]));
        }
        let Some(uses) = self.uses else { return Ok(unknown()) };
        let cut = v.iter().position(|b| *b == b'\\').unwrap_or(v.len());
        let full = match uses.iter().find(|(alias, _)| alias.eq_ignore_ascii_case(&v[..cut])) {
            Some((_, full)) => format!("{}{}", lossy(full), lossy(&v[cut..])),
            None => within(v),
        };
        if cut < v.len() { valid(full) } else { Ok(Single::Class(full)) }
    }

    /// zend_compile_single_typename.
    fn single(&self, h: &Hint<'_>) -> Result<Single, Stop> {
        Ok(match h {
            Hint::Null(_) => Single::Mask(NULL),
            Hint::True(_) => Single::Mask(TRUE),
            Hint::False(_) => Single::Mask(FALSE),
            Hint::Bool(_) => Single::Mask(FALSE | TRUE),
            Hint::Integer(_) => Single::Mask(INT),
            Hint::Float(_) => Single::Mask(FLOAT),
            Hint::String(_) => Single::Mask(STRING),
            Hint::Array(_) => Single::Mask(ARRAY),
            Hint::Object(_) => Single::Mask(OBJECT),
            Hint::Callable(_) => Single::Mask(CALLABLE),
            Hint::Void(_) => Single::Mask(VOID),
            Hint::Never(_) => Single::Mask(NEVER),
            Hint::Static(_) => Single::Mask(STATIC),
            Hint::Mixed(_) => Single::Mixed,
            Hint::Iterable(_) => Single::Iterable,
            Hint::Self_(k) if self.keywords => Single::Keyword(lossy(k.value).into_owned()),
            Hint::Parent(k) if self.keywords => Single::Keyword(lossy(k.value).into_owned()),
            Hint::Self_(_) => Single::Class(self.this.clone().ok_or(None)?),
            Hint::Parent(_) => self.parent.clone().map_or_else(unknown, Single::Class),
            Hint::Identifier(id) => self.class(id)?,
            _ => return Err(None),
        })
    }

    /// The members of an intersection, each a class.
    fn inter(&self, h: &Hint<'_>) -> Result<Vec<String>, Stop> {
        fn flat<'h, 'a>(h: &'h Hint<'a>, out: &mut Vec<&'h Hint<'a>>) {
            match h {
                Hint::Intersection(i) => { flat(i.left, out); flat(i.right, out); }
                h => out.push(h),
            }
        }
        let mut members = Vec::new();
        flat(h, &mut members);
        let mut names: Vec<String> = Vec::new();
        for m in members {
            let name = match self.single(m)? {
                Single::Mask(x) => return Err(part(&mask_str(x))),
                Single::Mixed => return Err(part("mixed")),
                Single::Iterable => return Err(part("Traversable|array")),
                Single::Keyword(k) => return Err(part(&k)),
                Single::Class(n) => n,
            };
            if names.iter().any(|p| same(p, &name)) {
                return Err(Some(format!("Duplicate type {name} is redundant")));
            }
            names.push(name);
        }
        Ok(names)
    }

    /// The union branch: (scalar mask, holds a class).
    fn union(&self, h: &Hint<'_>) -> Result<(u32, bool), Stop> {
        fn flat<'h, 'a>(h: &'h Hint<'a>, out: &mut Vec<&'h Hint<'a>>) {
            match h {
                Hint::Union(u) => { flat(u.left, out); flat(u.right, out); }
                h => out.push(h),
            }
        }
        let restrictive = |more: &[String], less: &str| Some(format!("Type {} is redundant as it is more restrictive than type {less}", more.join("&")));
        let mut members = Vec::new();
        flat(h, &mut members);
        let (mut mask, mut only_iterable) = (0u32, true);
        let mut entries: Vec<Entry> = Vec::new();
        for m in members {
            let inner = match m { Hint::Parenthesized(p) => p.hint, m => m };
            if matches!(inner, Hint::Intersection(_)) {
                only_iterable = false;
                let new = self.inter(inner)?;
                for prev in &entries {
                    match prev {
                        // zend_are_intersection_types_redundant
                        Entry::Inter(old) => {
                            let (small, large) = if old.len() < new.len() { (old, &new) } else { (&new, old) };
                            if small.iter().all(|s| large.iter().any(|l| same(l, s))) {
                                return Err(if small.len() == large.len() {
                                    Some(format!("Type {} is redundant with type {}", small.join("&"), large.join("&")))
                                } else {
                                    restrictive(large, &small.join("&"))
                                });
                            }
                        }
                        Entry::Name(n) if new.iter().any(|x| same(x, n)) => return Err(restrictive(&new, n)),
                        Entry::Name(_) => {}
                    }
                }
                entries.push(Entry::Inter(new));
                continue;
            }
            let (bits, class) = match self.single(inner)? {
                Single::Mixed => return Err(Some("Type mixed can only be used as a standalone type".into())),
                Single::Mask(x) => (x, None),
                Single::Iterable => (ARRAY, Some("Traversable".to_string())),
                Single::Class(n) | Single::Keyword(n) => { only_iterable = false; (0, Some(n)) }
            };
            if mask & bits != 0 {
                return Err(Some(format!("Duplicate type {} is redundant", mask_str(mask & bits))));
            }
            if (mask & TRUE != 0 && bits == FALSE) || (mask & FALSE != 0 && bits == TRUE) {
                return Err(Some("Type contains both true and false, bool must be used instead".into()));
            }
            mask |= bits;
            let Some(name) = class else { continue };
            // zend_is_type_list_redundant_by_single_type
            for prev in &entries {
                match prev {
                    Entry::Inter(old) if old.iter().any(|x| same(x, &name)) => return Err(restrictive(old, &name)),
                    Entry::Name(n) if same(n, &name) => return Err(Some(format!("Duplicate type {name} is redundant"))),
                    _ => {}
                }
            }
            entries.push(Entry::Name(name));
        }
        if mask & OBJECT != 0 && ((!only_iterable && !entries.is_empty()) || mask & STATIC != 0) {
            let mut parts: Vec<String> = entries.iter().map(|e| match e {
                Entry::Name(n) => n.clone(),
                Entry::Inter(v) => format!("({})", v.join("&")),
            }).collect();
            mask_names(mask, &mut parts);
            return Err(Some(format!("Type {} contains both object and a class type, which is redundant", parts.join("|"))));
        }
        Ok((mask, !entries.is_empty()))
    }

    /// zend_type_to_string of a declared type (with null added when `nullable`); None where a name is unknown.
    pub(super) fn print(&self, h: &Hint<'_>, nullable: bool) -> Option<String> {
        fn flat<'h, 'a>(h: &'h Hint<'a>, out: &mut Vec<&'h Hint<'a>>) {
            match h {
                Hint::Union(u) => { flat(u.left, out); flat(u.right, out); }
                h => out.push(h),
            }
        }
        let (marked, inner) = match h { Hint::Nullable(n) => (true, n.hint), h => (false, h) };
        let mut members = Vec::new();
        flat(inner, &mut members);
        let union = members.len() > 1;
        let (mut parts, mut mask) = (Vec::new(), if marked || nullable { NULL } else { 0 });
        for m in members {
            let m = match m { Hint::Parenthesized(p) => p.hint, m => m };
            if matches!(m, Hint::Intersection(_)) {
                let names = self.inter(m).ok()?.join("&");
                parts.push(if union { format!("({names})") } else { names });
                continue;
            }
            match self.single(m).ok()? {
                Single::Mixed => return Some("mixed".into()),
                Single::Mask(x) => mask |= x,
                Single::Iterable => { parts.push("Traversable".into()); mask |= ARRAY; }
                Single::Class(n) | Single::Keyword(n) => parts.push(n),
            }
        }
        mask_names(mask & !NULL, &mut parts);
        let text = parts.join("|");
        let text = match mask & NULL != 0 {
            false => text,
            true if text.is_empty() => "null".into(),
            true if !text.contains('|') && !text.contains('&') => format!("?{text}"),
            true => format!("{text}|null"),
        };
        Some(text).filter(|t| !t.contains('\0'))
    }

    /// The first error of the declared type, if this pass can tell it.
    pub(super) fn judge(&self, h: &Hint<'_>) -> Option<String> {
        let (marked, inner) = match h { Hint::Nullable(n) => (true, n.hint), h => (false, h) };
        let run = || -> Result<(), Stop> {
            let (mut mask, class, mixed) = match inner {
                Hint::Union(_) => { let (m, c) = self.union(inner)?; (m, c, false) }
                Hint::Intersection(_) => { self.inter(inner)?; (0, true, false) }
                h => match self.single(h)? {
                    Single::Mask(x) => (x, false, false),
                    Single::Mixed => (0, false, true),
                    Single::Iterable => (ARRAY, true, false),
                    Single::Class(_) | Single::Keyword(_) => (0, true, false),
                },
            };
            if mixed && marked {
                return Err(Some("Type mixed cannot be marked as nullable since mixed already includes null".into()));
            }
            if mask & NULL != 0 && marked {
                return Err(Some("null cannot be marked as nullable".into()));
            }
            if marked { mask |= NULL; }
            if mask & VOID != 0 && (class || mask != VOID) {
                return Err(Some("Void can only be used as a standalone type".into()));
            }
            if mask & NEVER != 0 && (class || mask != NEVER) {
                return Err(Some("never can only be used as a standalone type".into()));
            }
            Ok(())
        };
        // A message that would have to print a name this pass does not know is left out.
        run().err().flatten().filter(|m| !m.contains('\0'))
    }
}

impl<'ast, 'arena> Checker<'ast, 'arena> {
    fn names(&self) -> Names<'_> {
        let (this, keywords) = match self.s.class {
            _ if self.s.closure => (None, true),
            Some((Kind::Anon | Kind::Trait, _)) => (None, true),
            Some((kind, name)) => (Some(self.class_name(kind, name)), false),
            None => (None, false),
        };
        let mut names = Names { ns: self.s.ns, this, parent: None, keywords, uses: if self.opaque { None } else { Some(&self.uses) } };
        if let (false, Some(id)) = (keywords, self.s.ext) {
            if let Ok(Single::Class(full)) = names.class(id) { names.parent = Some(full); }
        }
        names
    }

    /// A declared type as Zend prints it.
    pub(super) fn type_text(&self, h: &Hint<'_>, nullable: bool) -> Option<String> {
        self.names().print(h, nullable)
    }

    /// What a node means for the type declarations under it, and the judgement of a declared type.
    pub(super) fn types(&mut self, node: Node<'ast, 'arena>, off: u32) {
        match node {
            Node::Namespace(_) => self.uses.clear(),
            Node::Use(u) => match &u.items {
                UseItems::Sequence(seq) => {
                    for item in seq.items.iter() {
                        let full = item.name.value();
                        let full = full.strip_prefix(b"\\").unwrap_or(full);
                        let alias = item.alias.as_ref().map_or_else(|| full.rsplit(|b| *b == b'\\').next().unwrap_or(full), |a| a.identifier.value);
                        self.uses.push((alias.to_vec(), full.to_vec()));
                    }
                }
                UseItems::TypedSequence(_) => {}
                _ => self.opaque = true,
            },
            // Zend dates the error of a return type at the function, of a class constant at its name.
            Node::Function(f) => (self.s.fn_at, self.s.type_at) = (f.function.span.start.offset, None),
            Node::Method(m) => (self.s.fn_at, self.s.type_at) = (m.function.span.start.offset, None),
            Node::Closure(c) => (self.s.fn_at, self.s.type_at) = (c.function.span.start.offset, None),
            Node::ArrowFunction(a) => (self.s.fn_at, self.s.type_at) = (a.r#fn.span.start.offset, None),
            Node::FunctionLikeReturnTypeHint(_) => self.s.type_at = Some(self.s.fn_at),
            Node::ClassLikeConstant(c) => self.s.type_at = c.items.iter().next().map(|i| i.name.span.start.offset),
            // The class list of a catch is not a type declaration.
            Node::TryCatchClause(c) => self.lists.push(c.hint.span().start.offset),
            Node::Hint(h) if !self.s.typed && !self.lists.contains(&off) => {
                self.s.typed = true;
                if let Some(message) = self.names().judge(h) {
                    self.fail(message, self.s.type_at.unwrap_or(off));
                }
            }
            // zend_compile_params, after the type itself compiled.
            Node::FunctionLikeParameter(p) => {
                if let Some(h @ (Hint::Void(_) | Hint::Never(_))) = &p.hint {
                    let what = if matches!(h, Hint::Void(_)) { "void" } else { "never" };
                    self.fail(format!("{what} cannot be used as a parameter type"), h.span().start.offset);
                }
            }
            _ => {}
        }
    }
}
