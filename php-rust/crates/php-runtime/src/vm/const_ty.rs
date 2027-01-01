//! S-195 lot 34 — the hidden `__const_ty` (see `lower/const_ty`): the value of a typed class constant, judged when
//! the constant is first read.

use super::{class_name_err, PhpError, Vm};
use crate::vm::ClassTarget;
use crate::hir::{HintKind, ScalarType, TypeHint};
use php_types::Zval;

/// The declared type back from the text Zend shows (`?int`, `A|B|null`, `X&Y`, `(X&Y)|null`, `static`).
fn parse(ty: &str, class: &[u8]) -> TypeHint {
    let (ty, mut nullable) = match ty.strip_prefix('?') {
        Some(rest) => (rest, true),
        None => (ty, false),
    };
    let mut members = Vec::new();
    for m in ty.split('|') {
        let m = m.trim_start_matches('(').trim_end_matches(')');
        members.push(match m {
            "null" => {
                nullable = true;
                continue;
            }
            "int" => HintKind::Scalar(ScalarType::Int),
            "float" => HintKind::Scalar(ScalarType::Float),
            "string" => HintKind::Scalar(ScalarType::String),
            "bool" => HintKind::Scalar(ScalarType::Bool),
            "array" => HintKind::Array,
            "callable" => HintKind::Callable,
            "object" => HintKind::Object,
            "false" => HintKind::Lit(Some(false)),
            "true" => HintKind::Lit(Some(true)),
            "static" => HintKind::Class(class.into()),
            m if m.contains('&') => HintKind::Inter(m.split('&').map(|n| n.as_bytes().into()).collect()),
            m => HintKind::Class(m.as_bytes().into()),
        });
    }
    let kind = match members.len() {
        0 => HintKind::Lit(None),
        1 => members.pop().expect("one member"),
        _ => HintKind::Union(members),
    };
    TypeHint { kind, nullable }
}

impl<'m> Vm<'m> {
    pub(in crate::vm) fn ho_const_ty(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let [v, Zval::Str(class), Zval::Str(name), Zval::Str(ty)] = args else { return Ok(args.first().cloned().unwrap_or(Zval::Null)) };
        let shown = String::from_utf8_lossy(ty.as_bytes()).into_owned();
        let hint = parse(&shown, class.as_bytes());
        self.coerce_or_check_hint(v.clone(), &hint, true).map_err(|given| {
            PhpError::TypeError(format!(
                "Cannot assign {given} to class constant {}::{} of type {shown}",
                String::from_utf8_lossy(class.as_bytes()),
                String::from_utf8_lossy(name.as_bytes())
            ))
        })
    }

    /// `defined()` / `constant()` given `self::X`, `static::X` or `parent::X` (S-195 lot 40): the name with the class
    /// of the calling scope in place of the keyword.
    pub(in crate::vm) fn scoped_const(&self, name: Vec<u8>) -> Result<Vec<u8>, PhpError> {
        let Some(p) = name.windows(2).position(|w| w == b"::") else { return Ok(name) };
        let word = match &name[..p].to_ascii_lowercase()[..] {
            b"self" => "self",
            b"static" => "static",
            b"parent" => "parent",
            _ => return Ok(name),
        };
        let f = &self.frames[self.frames.len() - 1];
        let Some(scope) = f.class else { return Err(PhpError::Error(format!("Cannot access \"{word}\" when no class scope is active"))) };
        let cid = match word {
            "static" => f.static_class.unwrap_or(scope),
            "parent" => self.classes[scope].parent.ok_or_else(|| PhpError::Error("Cannot access \"parent\" when current class scope has no parent".to_string()))?,
            _ => scope,
        };
        Ok([&self.classes[cid].name[..], &name[p..]].concat())
    }

    /// `constant()` / `defined()`: the refusal of a `Class::NAME` the calling scope may not see (`shown` as written).
    pub(in crate::vm) fn const_refusal(&self, shown: &[u8], cname: &[u8]) -> Option<String> {
        let (decl, idx) = self.class_const_ref(cname)?;
        let p = cname.windows(2).position(|w| w == b"::")?;
        let cls = cname[..p].strip_prefix(b"\\").unwrap_or(&cname[..p]);
        let looked = *self.class_index.get(super::LcKey::new(cls).as_slice())?;
        let shown = String::from_utf8_lossy(shown.strip_prefix(b"\\").unwrap_or(shown));
        self.vis_refusal(looked, decl, idx, self.frames.len() - 1, &shown)
    }

    /// A class constant read as `C::X` in frame `top` (S-195 lot 41): its visibility, then its `#[\Deprecated]`.
    #[inline]
    pub(in crate::vm) fn const_seen(&mut self, looked: super::ClassId, decl: super::ClassId, idx: usize, top: usize) -> Result<(), PhpError> {
        if self.classes[decl].consts[idx].visibility != crate::hir::Visibility::Public { self.const_hidden(looked, decl, idx, top)?; }
        self.const_deprecated(decl, idx, top)
    }

    #[cold]
    #[inline(never)]
    fn const_hidden(&self, looked: super::ClassId, decl: super::ClassId, idx: usize, top: usize) -> Result<(), PhpError> {
        let shown = format!("{}::{}", String::from_utf8_lossy(&self.classes[looked].name), String::from_utf8_lossy(&self.classes[decl].consts[idx].name));
        self.vis_refusal(looked, decl, idx, top, &shown).map_or(Ok(()), |m| Err(PhpError::Error(m)))
    }

    /// Zend's rule: private = the declaring class itself, asked by name of that class; protected = a related scope.
    fn vis_refusal(&self, looked: super::ClassId, decl: super::ClassId, idx: usize, top: usize, shown: &str) -> Option<String> {
        use crate::hir::Visibility;
        if self.frames[top].func.file.as_ref() == b"prelude" { return None; } // (Reflection reads every constant)
        let scope = self.frames[top].class;
        match self.classes[decl].consts[idx].visibility {
            Visibility::Public => None,
            // (a private constant is not inherited: through a child it does not exist)
            Visibility::Private if looked != decl => Some(format!("Undefined constant {shown}")),
            Visibility::Private => (scope != Some(decl)).then(|| format!("Cannot access private constant {shown}")),
            Visibility::Protected => (!scope.is_some_and(|s| super::oop::class_is_a(&self.classes, s, decl) || super::oop::class_is_a(&self.classes, decl, s)))
                .then(|| format!("Cannot access protected constant {shown}")),
        }
    }

    /// The hidden `__scope_class`: `self::class` / `parent::class` where the scope is known only at run time (a
    /// closure, a trait method).
    pub(in crate::vm) fn ho_scope_class(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let target = if matches!(args.first(), Some(Zval::Bool(true))) { ClassTarget::ParentScope } else { ClassTarget::SelfScope };
        // (lot 61) a `const X = self::class;` statement keeps Zend's run-time wording, and says "self" for `parent` too
        let cid = self.target_class_id(target, self.frames.len() - 1).map_err(class_name_err).map_err(|e| match e {
            PhpError::Error(m) if args.len() > 1 && m.ends_with("in the global scope") => PhpError::Error("Cannot use \"self\" when no class scope is active".to_string()),
            e => e,
        })?;
        Ok(Zval::Str(php_types::PhpStr::new(self.classes[cid].name.to_vec())))
    }

    /// The hidden `__ce_obj` (lower/ce_prop): the object of a `->` in a constant expression. An object that is not
    /// an enum case is refused; a computed name (second argument) is kept for `__ce_name`.
    pub(in crate::vm) fn ho_ce_obj(&mut self, mut args: Vec<Zval>) -> Result<Zval, PhpError> {
        if args.len() > 1 {
            // (the name is converted first: an object without __toString speaks before the judgement)
            let name = args.pop().expect("the computed name");
            self.ce_name = Some(Zval::Str(self.vm_stringify(&name.deref_clone())?));
        }
        let obj = args.pop().unwrap_or(Zval::Null);
        if let Zval::Object(o) = &obj.deref_clone() {
            if self.classes[o.borrow().class_id as usize].enum_cases.is_empty() {
                return Err(PhpError::Error("Fetching properties on non-enums in constant expressions is not allowed".to_string()));
            }
        }
        Ok(obj)
    }

    /// The hidden `__ce_operand` (lot 96): `[operand, spread]` of an `[…]` or a `...` in a constant expression, where Zend runs
    /// neither `offsetGet` nor an iterator.
    pub(in crate::vm) fn ho_ce_operand(&mut self, mut args: Vec<Zval>) -> Result<Zval, PhpError> {
        let what = args.pop();
        let spread = matches!(what, Some(Zval::Bool(true)));
        let v = args.pop().unwrap_or(Zval::Null).deref_clone();
        if matches!(what, Some(Zval::Null)) {
            return self.ce_callable(v);
        }
        match &v {
            Zval::Array(_) => Ok(v),
            _ if spread => Err(PhpError::Error("Only arrays can be unpacked in constant expression".to_string())),
            Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_) => Err(PhpError::Error("Cannot use [] on objects in constant expression".to_string())),
            _ => Ok(v),
        }
    }

    /// The namespace of a constant's name folds its case, the name itself does not (asked only after a miss).
    pub(in crate::vm) fn const_ns(&self, name: &[u8]) -> Option<&Zval> {
        if self.ns_consts.is_empty() {
            return None;
        }
        let at = name.iter().rposition(|b| *b == b'\\')?;
        let same = |k: &[u8]| k.len() == name.len() && k[at..] == name[at..] && k[..at].eq_ignore_ascii_case(&name[..at]);
        self.ns_consts.iter().find(|k| same(k)).and_then(|k| self.constants.get(&k[..]))
    }

    /// A constant enters the table; the names with a namespace are also listed for [`Self::const_ns`].
    pub(in crate::vm) fn const_insert(&mut self, name: Vec<u8>, value: Zval) {
        if name.contains(&b'\\') {
            self.ns_consts.push(name.clone());
        }
        self.constants.insert(name, value);
    }

    /// The name as the "already defined" warning prints it: the namespace in lower case.
    pub(in crate::vm) fn const_shown(name: &[u8]) -> String {
        let at = name.iter().rposition(|b| *b == b'\\').unwrap_or(0);
        let mut n = name.to_vec();
        n[..at].make_ascii_lowercase();
        String::from_utf8_lossy(&n).into_owned()
    }

    fn ce_callable(&mut self, v: Zval) -> Result<Zval, PhpError> {
        self.callable_class_autoload(&v)?;
        if let Zval::Array(a) = &v {
            let parts: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
            if let [c @ Zval::Str(_), Zval::Str(m)] = &parts[..] {
                let missing = self.class_id_from_value(c).filter(|c| {
                    let here = self.frames.last().and_then(|f| f.class);
                    !super::resolve_method_runtime(&self.classes, *c, m.as_bytes()).is_some_and(|(d, i)| super::oop::method_visible_from(&self.classes, here, self.classes[d].methods[i].visibility, d, m.as_bytes()))
                });
                if missing.is_some_and(|c| super::resolve_method_runtime(&self.classes, c, b"__callStatic").is_some()) {
                    return Err(PhpError::Error("Creating a callable for the magic __callStatic() method is not supported in constant expressions".to_string()));
                }
            }
        }
        Ok(Zval::Null)
    }

    /// The hidden `__ce_hold` (lot 42): the object of a `?->{…}` in a constant expression. The judgement waits for
    /// the name (`__ce_name` with an argument), which a null object never evaluates.
    pub(in crate::vm) fn ho_ce_hold(&mut self, mut args: Vec<Zval>) -> Zval {
        let obj = args.pop().unwrap_or(Zval::Null);
        if let Zval::Object(o) = &obj.deref_clone() {
            self.ce_name = Some(Zval::Bool(self.classes[o.borrow().class_id as usize].enum_cases.is_empty()));
        }
        obj
    }

    /// The hidden `__ce_name`: the name kept by `__ce_obj`, or (one argument) the name of a held `?->{…}`.
    pub(in crate::vm) fn ho_ce_name(&mut self, mut args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(name) = args.pop() else { return Ok(self.ce_name.take().unwrap_or(Zval::Null)) };
        let name = Zval::Str(self.vm_stringify(&name.deref_clone())?);
        if matches!(self.ce_name.take(), Some(Zval::Bool(true))) {
            return Err(PhpError::Error("Fetching properties on non-enums in constant expressions is not allowed".to_string()));
        }
        Ok(name)
    }
}
