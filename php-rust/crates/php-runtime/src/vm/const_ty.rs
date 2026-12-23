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

    /// The hidden `__scope_class`: `self::class` / `parent::class` where the scope is known only at run time (a
    /// closure, a trait method).
    pub(in crate::vm) fn ho_scope_class(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let target = if matches!(args.first(), Some(Zval::Bool(true))) { ClassTarget::ParentScope } else { ClassTarget::SelfScope };
        let cid = self.target_class_id(target, self.frames.len() - 1).map_err(class_name_err)?;
        Ok(Zval::Str(php_types::PhpStr::new(self.classes[cid].name.to_vec())))
    }
}
