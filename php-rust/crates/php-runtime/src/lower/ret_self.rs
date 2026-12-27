//! S-195: a method's declared return type that names `self` or `parent`.
//!
//! `lower_hint` resolves `self` to the declaring class, so a return typed
//! `self` is checked as PHP checks it, like parameters and properties. The
//! check was withheld on returns until lot 65 for its cost on the whole ORM
//! workload; measured again on 27/12 it sits inside the dispersion
//! (criterion wp195-harness/s195-criterio-promozione-c.md, lot 65).
use super::*;

pub(super) fn lower_ret_hint(lo: &Lowerer, hint: &Hint) -> Option<TypeHint> {
    lower_hint(lo, hint)
}

/// (lot 66) A closure's `self` / `parent` return type is the scope the closure is bound to when it runs
/// (`Closure::bind` moves it), so it lowers to the symbolic name and the VM judges it against the frame's class.
/// A union keeps them symbolic among its members; with no class scope (or in a trait) the hint lowers as it did.
pub(super) fn closure_ret_hint(lo: &Lowerer, hint: &Hint) -> Option<TypeHint> {
    let scoped = lo.cur_class.is_some() && lo.cur_trait.is_none() && &lo.unit_file()[..] != b"prelude";
    let sym = |n: &[u8]| Some(TypeHint { kind: HintKind::Class(n.into()), nullable: false });
    match hint {
        Hint::Self_(_) if scoped => sym(b"self"),
        Hint::Parent(_) if scoped && lo.cur_parent.is_some() => sym(b"parent"),
        Hint::Nullable(n) if names_self(n.hint) => closure_ret_hint(lo, n.hint).map(|h| TypeHint { nullable: true, ..h }),
        Hint::Parenthesized(p) if names_self(p.hint) => closure_ret_hint(lo, p.hint),
        Hint::Union(_) if scoped && names_self(hint) => {
            let (mut ms, mut nullable) = (Vec::new(), false);
            if !union_members(lo, hint, &mut ms, &mut nullable) { return None; }
            let kind = if ms.len() == 1 { ms.pop()? } else { HintKind::Union(ms) };
            Some(TypeHint { kind, nullable })
        }
        _ => lower_hint(lo, hint),
    }
}

/// The members of a closure's union return type, `self` / `parent` kept symbolic; `false` = a member is unenforced.
fn union_members(lo: &Lowerer, hint: &Hint, ms: &mut Vec<HintKind>, nullable: &mut bool) -> bool {
    match hint {
        Hint::Union(u) => union_members(lo, u.left, ms, nullable) && union_members(lo, u.right, ms, nullable),
        Hint::Parenthesized(p) => union_members(lo, p.hint, ms, nullable),
        Hint::Null(_) => { *nullable = true; true }
        h => match closure_ret_hint(lo, h) {
            Some(TypeHint { kind: HintKind::Union(m), nullable: n }) => { ms.extend(m); *nullable |= n; true }
            Some(t) => { *nullable |= t.nullable; ms.push(t.kind); true }
            None => false,
        },
    }
}

fn names_self(hint: &Hint) -> bool {
    match hint {
        Hint::Self_(_) | Hint::Parent(_) => true,
        Hint::Nullable(n) => names_self(n.hint),
        Hint::Parenthesized(p) => names_self(p.hint),
        Hint::Union(u) => names_self(u.left) || names_self(u.right),
        _ => false,
    }
}

/// (lot 68) A `get` hook returns the property's type: ZEND_VERIFY_RETURN_TYPE converts or refuses what the body returns
/// ("C::$p::get(): Return value must be of type int, string returned"). It used to hand the raw value out.
pub(super) fn hook_ret(lo: &mut Lowerer, get: Option<&mut FnDecl>, hint: Option<&Hint>) {
    if let (Some(g), Some(h)) = (get, hint) {
        if !g.by_ref { g.ret_hint = lower_ret_hint(lo, h); }
    }
}
