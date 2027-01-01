//! The hidden __sp_ok(class, name) of a silent static read (S-195, cure 104; see compile/static_silent).

use super::*;

impl<'m> Vm<'m> {
    /// Whether class::$name may be read from the calling scope: declared along the chain and visible. A class
    /// that does not exist throws, as in Zend.
    pub(in crate::vm) fn ho_sp_ok(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(class), Some(name)) = (args.first(), args.get(1)) else { return Ok(Zval::Bool(false)) };
        let start = match self.resolve_dynamic_class(class) { Ok(c) => c, Err(e) => self.member_class(class, e)? };
        let name = convert::to_zstr_cast(name, &mut self.diags);
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name.as_bytes()) else { return Ok(Zval::Bool(false)) };
        let scope = self.frames.last().and_then(|f| f.class);
        Ok(Zval::Bool(super::oop::static_visible(&self.classes, scope, self.classes[decl].static_props[idx].visibility, decl, name.as_bytes()) && !self.sp_is_uninit(decl, idx)))
    }

    /// The hidden __has_this (compile/static_silent): whether the calling frame has $this; negated when called
    /// with an argument.
    pub(in crate::vm) fn ho_has_this(&mut self, args: &[Zval]) -> Zval {
        Zval::Bool(self.frames.last().is_some_and(|f| f.this.is_some()) == args.is_empty())
    }

    /// The hidden __no_this, first thing in the body of a static method (S-195 lot 45): the frame forgets the
    /// object the call came through. The called class stays in `static_class`.
    pub(in crate::vm) fn ho_no_this(&mut self) -> Zval {
        if let Some(f) = self.frames.last_mut() { f.this = None; }
        Zval::Null
    }
}
