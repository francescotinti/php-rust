//! A non-static method is not called statically (S-195, cure 105): zend_non_static_method_call.
//!
//! ZEND_INIT_STATIC_METHOD_CALL: a method that is found and is not static needs a $this that is an instance of
//! the class called; dispatch_static_call has already worked that $this out.

use super::*;

impl<'m> Vm<'m> {
    #[inline]
    pub(in crate::vm) fn static_call_allowed(&self, defc: ClassId, midx: usize, has_this: bool) -> Result<(), PhpError> {
        if has_this || self.classes[defc].methods[midx].is_static {
            return Ok(());
        }
        Err(self.non_static_call(defc, midx))
    }

    #[cold]
    #[inline(never)]
    fn non_static_call(&self, defc: ClassId, midx: usize) -> PhpError {
        PhpError::Error(format!(
            "Non-static method {}::{}() cannot be called statically",
            String::from_utf8_lossy(&self.classes[defc].name),
            String::from_utf8_lossy(&self.classes[defc].methods[midx].name),
        ))
    }

    /// (lot 64) ZEND_INIT_DYNAMIC_CALL: a callable VALUE that names a class (`$f = ['C', 'm']; $f()`, `"C::m"`) never
    /// takes the caller's `$this`, so a non-static method — or the `__call` the object would pick — is refused where
    /// `C::m()` written out would run on `$this`. A literal `'C::m'()` is compiled by Zend as that written-out call:
    /// the compiler marks it (`__lit_static`) and it passes.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn dyn_callee_static(&mut self, callee: &Zval) -> Result<(), PhpError> {
        if std::mem::take(&mut self.lit_static) {
            return Ok(());
        }
        let Some(f) = self.frames.last() else { return Ok(()) };
        if f.class.is_some_and(|c| self.classes[c].methods.iter().any(|m| m.is_static && std::ptr::eq(&m.func, f.func))) {
            return Ok(()); // (the frame of a static method may still hold the object it was reached through)
        }
        let (Some(this), scope) = (f.this.as_ref().and_then(object_class_id), f.class) else { return Ok(()) };
        let (cls, m): (Vec<u8>, Vec<u8>) = match callee {
            Zval::Str(s) => match s.as_bytes().windows(2).position(|w| w == b"::") {
                Some(p) => (s.as_bytes()[..p].to_vec(), s.as_bytes()[p + 2..].to_vec()),
                None => return Ok(()),
            },
            Zval::Array(a) if a.len() == 2 => match (a.get(&Key::Int(0)).map(|v| v.deref_clone()), a.get(&Key::Int(1)).map(|v| v.deref_clone())) {
                (Some(Zval::Str(c)), Some(Zval::Str(m))) => (c.as_bytes().to_vec(), m.as_bytes().to_vec()),
                _ => return Ok(()),
            },
            _ => return Ok(()),
        };
        let lc = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&lc[..]) else { return Ok(()) };
        if !self.instance_of(this, cid) {
            return Ok(());
        }
        match resolve_method_runtime(&self.classes, cid, &m) {
            Some((d, i)) if self.classes[d].methods[i].is_static => Ok(()),
            Some((d, i)) if super::oop::method_visible_from(&self.classes, scope, self.classes[d].methods[i].visibility, d, &m) => Err(self.non_static_call(d, i)),
            _ => match resolve_method_runtime(&self.classes, cid, b"__call") {
                Some((d, _)) => Err(PhpError::Error(format!(
                    "Non-static method {}::{}() cannot be called statically",
                    String::from_utf8_lossy(&self.classes[d].name),
                    String::from_utf8_lossy(&m)
                ))),
                None => Ok(()),
            },
        }
    }
}
