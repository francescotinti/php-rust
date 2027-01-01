//! (lot 97) Which class's hooks an access runs: a method of `A` reading its own private `$p` on a `B` that redeclares
//! `$p` reaches `A`'s property, hooks included, as `resolve_prop_access` already does for the slot.

use super::*;

/// The class whose table answers for the hooks of `name` on a `cid`, for an access made from `scope`; `None` when what
/// `cid` inherits is an ancestor's private property, out of the scope's reach: no property at all.
pub(in crate::vm) fn hook_class(classes: &[&CompiledClass], cid: ClassId, name: &[u8], scope: Option<ClassId>) -> Option<ClassId> {
    let private_in = |c: ClassId| prop_info(classes, c, name).filter(|pi| pi.visibility == crate::hir::Visibility::Private).map(|pi| pi.declaring_class);
    match scope {
        Some(s) if s != cid && private_in(s) == Some(s) && class_is_a(classes, cid, s) => Some(s),
        _ => private_in(cid).is_none_or(|d| d == cid).then_some(cid),
    }
}

impl<'m> Vm<'m> {
    /// [`hook_class`] for the running frame.
    pub(in crate::vm) fn hook_view(&self, cid: ClassId, name: &[u8]) -> Option<ClassId> {
        hook_class(&self.classes, cid, name, self.frames.last().and_then(|f| f.class))
    }

    /// The guard a running hook holds: a private property is another property than the one of the same name in a subclass.
    pub(in crate::vm) fn hook_key(&self, oid: u32, name: &[u8], scope: Option<ClassId>) -> (u32, MagicKind, Vec<u8>) {
        let own = scope.and_then(|s| prop_info(&self.classes, s, name).filter(|pi| pi.visibility == crate::hir::Visibility::Private && pi.declaring_class == s));
        (oid, MagicKind::Hook, own.map_or_else(|| name.to_vec(), |pi| pi.storage_key.to_vec()))
    }

    /// The `get` hook `get_object_vars` runs: none on an object whose own class shows no hooked property (Zend's fast path).
    pub(in crate::vm) fn vars_hook(&self, cid: ClassId, name: &[u8], cur: Option<ClassId>) -> Option<&'m Func> {
        let hooked = self.classes[cid].has_prop_hooks && self.classes[cid].prop_info.values().any(|pi| pi.hooks.is_some());
        hooked.then(|| self.prop_hook_in(hook_class(&self.classes, cid, name, cur)?, name)).flatten()
    }

    /// The class a hook body runs in: the one declaring the property the hook was taken from.
    pub(in crate::vm) fn hook_decl(&self, cid: ClassId, name: &[u8], func: &Func) -> ClassId {
        let mut at = Some(cid);
        while let Some(c) = at {
            if let Some(pi) = prop_info(&self.classes, c, name).filter(|pi| pi.hooks.as_ref().is_some_and(|h| [&h.get, &h.set].into_iter().flatten().any(|f| std::ptr::eq(f, func)))) {
                return pi.declaring_class;
            }
            at = self.classes[c].parent;
        }
        cid
    }
}
