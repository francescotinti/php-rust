//! Lazy-object (PHP 8.4 ghost/proxy) gate of every property access, moved
//! out of the `mod.rs` monolith: an inline plain-object fast path plus the
//! out-of-line body. `pub(super)` replaces the former private visibility.

use super::*;

impl<'m> Vm<'m> {
    /// [`Self::lazy_prop_forward`] gated on *how* the access will be served:
    /// when the property dispatches a hook or a magic accessor, the wrapper is
    /// NOT initialized (PHP's `fetch_*_may_not_initialize` family — the hook /
    /// magic body's own accesses trigger instead). `hook_write` selects the
    /// hook side that intercepts this access kind (`None` checks both sides —
    /// compound ops and unset). `magic` is the access kind's magic interceptor
    /// (`__get`/`__set`/`__isset`/`__unset`).
    #[inline(always)]
    pub(super) fn lazy_prop_access(
        &mut self,
        target: Zval,
        name: &[u8],
        scope: Option<ClassId>,
        hook_write: Option<bool>,
        magic: (MagicKind, &'static [u8]),
    ) -> Result<Zval, PhpError> {
        // The plain-object fast path of the body below, in line at every
        // property site (the out-of-line call cost ~80 instructions a write).
        if let Zval::Object(o) = &target {
            let b = o.borrow();
            if b.lazy.is_none() && b.proxy_instance.is_none() {
                drop(b);
                return Ok(target);
            }
        }
        self.lazy_prop_access_slow(target, name, scope, hook_write, magic)
    }

    #[inline(never)]
    fn lazy_prop_access_slow(
        &mut self,
        target: Zval,
        name: &[u8],
        scope: Option<ClassId>,
        hook_write: Option<bool>,
        magic: (MagicKind, &'static [u8]),
    ) -> Result<Zval, PhpError> {
        let Some(o) = deref_object(&target) else { return Ok(target) };
        let (uninit, init_proxy, oid, cid) = {
            let b = o.borrow();
            // Fast path: a plain (never-lazy, non-proxy) object needs no
            // initialization, no forwarding and no guard transfer — the access
            // lands on `target` itself. This is every ordinary property access.
            if b.lazy.is_none() && b.proxy_instance.is_none() {
                return Ok(target);
            }
            (
                b.lazy.is_some() && b.proxy_instance.is_none(),
                b.lazy.is_some() && b.proxy_instance.is_some(),
                b.id,
                b.class_id as usize,
            )
        };
        if uninit {
            let hooked = !self.hook_guarded(oid, name)
                && match hook_write {
                    Some(w) => self.prop_hook(cid, name, w).is_some(),
                    None => {
                        self.prop_hook(cid, name, false).is_some()
                            || self.prop_hook(cid, name, true).is_some()
                    }
                };
            if hooked || self.magic_applies(&o, name, scope, magic.0, magic.1).is_some() {
                return Ok(target);
            }
        }
        let fwd = self.lazy_prop_forward(target.clone(), name)?;
        // An *initialized* proxy keeps its OWN magic accessors: the handler
        // resolves on the wrapper's class (a subclass override wins,
        // gh21478-proxy-get-override), while property PRESENCE is judged on
        // the real instance the access forwards to. When magic applies, the
        // dispatch happens on the wrapper — return it unforwarded.
        if init_proxy {
            if let Some(io) = deref_object(&fwd) {
                let (present, accessible, inst_oid) = {
                    let b = io.borrow();
                    let inst_cid = b.class_id as usize;
                    let (p, a) = match resolve_prop_access(&self.classes, inst_cid, name, scope) {
                        PropAccess::Slot { key: k, .. } => (b.props.contains(k), true),
                        PropAccess::Dynamic => (b.props.contains(name), true),
                        PropAccess::Denied { .. } => (b.props.contains(name), false),
                    };
                    (p, a, b.id)
                };
                let guarded = self.magic_guard.contains(&(oid, magic.0, name.to_vec()))
                    || self.magic_guard.contains(&(inst_oid, magic.0, name.to_vec()));
                if !(present && accessible)
                    && !guarded
                    && resolve_method_runtime(&self.classes, cid, magic.1).is_some()
                {
                    return Ok(target);
                }
            }
        }
        // A magic guard held on the wrapper carries over to the object the
        // access forwards to: `$this->$name = v` inside the wrapper's `__set`
        // writes the (possibly freshly initialized) instance raw instead of
        // re-dispatching (gh18038). The transferred key is released by the
        // same frame that releases the wrapper's.
        if let Some(fo) = deref_object(&fwd) {
            if !Rc::ptr_eq(&o, &fo) && !self.magic_guard.is_empty() {
                let old_key = (oid, magic.0, name.to_vec());
                if self.magic_guard.contains(&old_key) {
                    let new_key = (fo.borrow().id, magic.0, name.to_vec());
                    if self.magic_guard.insert(new_key.clone()) {
                        match self
                            .frames
                            .iter_mut()
                            .rev()
                            .find(|f| {
                                f.ext().is_some_and(|e| e.guard_release.iter().any(|k| *k == old_key))
                            }) {
                            Some(f) => f.ext_mut().guard_release.push(new_key),
                            None => {
                                if let Some(f) = self.frames.last_mut() {
                                    f.ext_mut().guard_release.push(new_key);
                                }
                            }
                        }
                    }
                }
            }
        }
        Ok(fwd)
    }
}
