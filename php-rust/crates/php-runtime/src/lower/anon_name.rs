//! S-195 p.73 — the name of an anonymous class: `<Parent>@anonymous\0…` when it extends a class, else the first
//! interface it implements, else `class@anonymous\0…` (zend_generate_anon_class_name).

use super::*;
use mago_syntax::ast::AnonymousClass;

pub(super) fn prefix(lo: &Lowerer, anon: &AnonymousClass, line: Line) -> Vec<u8> {
    let base: Option<Box<[u8]>> = match (&anon.extends, &anon.implements) {
        (Some(ext), _) => parent_name(lo, ext, line).ok(),
        (None, Some(imp)) => imp.types.iter().next().map(|id| lo.resolve_class(id)),
        _ => None,
    };
    [base.as_deref().unwrap_or(b"class"), b"@anonymous\0"].concat()
}
