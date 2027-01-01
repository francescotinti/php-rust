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

    /// A generator hook runs its body after the call that made it returned: reading its own property there reaches the slot.
    pub(in crate::vm) fn in_hook_generator(&self, oid: u32, name: &[u8]) -> bool {
        self.frames.last().is_some_and(|f| {
            f.func.is_generator
                && f.func.name.strip_prefix(b"$").and_then(|n| n.strip_suffix(b"::get").or_else(|| n.strip_suffix(b"::set"))) == Some(name)
                && f.this.as_ref().is_some_and(|t| object_id(t) == oid)
        })
    }

    /// `isset($o->p)` over the `get` hook just called: its return is judged; the generator one hands back is set.
    pub(in crate::vm) fn hook_isset(&mut self, func: &Func, top: usize) {
        if func.is_generator {
            *self.frames[top].stack.last_mut().expect("the generator") = Zval::Bool(true);
        } else {
            self.frames.last_mut().expect("hook frame just pushed").flags.set(FrameFlags::RET_ISSET, true);
        }
    }

    /// The hidden `__hook_arg(prop, name, value)`: the named argument of `parent::$prop::set(name: value)`.
    pub(in crate::vm) fn ho_hook_arg(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let [Zval::Str(prop), Zval::Str(name), value] = &args[..] else { return Ok(Zval::Null) };
        let parent = self.frames.last().and_then(|f| f.class).and_then(|c| self.classes[c].parent);
        let hook = parent.and_then(|p| self.prop_hook(p, prop.as_bytes(), true));
        let takes = hook.and_then(|f| f.param_names.first()).map_or(&b"value"[..], |n| &n[..]);
        if takes != name.as_bytes() {
            return Err(PhpError::Error(format!("Unknown named parameter ${}", String::from_utf8_lossy(name.as_bytes()))));
        }
        Ok(value.deref_clone())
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
