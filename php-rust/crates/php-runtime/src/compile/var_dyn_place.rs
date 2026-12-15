//! `$$n` / `${expr}` as a place (S-195, cure 122): `isset($$n)`, `unset($$n)`, `$$n[] = v`, `$$n++`,
//! `$$n ??= v`, `$r = &$$n`, `$$n = &$v`, `[$$n] = …`, `foreach (… as $$n)`.
//!
//! Zend fetches the variable by name from the symbol table and works on it. Here the hidden `__var_bind`
//! (`vm/var_dyn_place`) binds the hidden local of the place to the variable of that name, and the operation is
//! compiled on that local. The local belongs to this place alone (the lowerer allots it), so a reference left
//! in it by an operation that threw is never written through by anything else; on the way out it is emptied.

use super::*;

/// How `__var_bind` fetches the variable. `READ`: a copy of its value, nothing is created (`isset`, `empty`).
/// `WRITE`: its cell, created as null when missing. `READ_WRITE`: as `WRITE`, with the warning of an
/// undefined variable. `EXISTING`: its cell when it is defined, nothing otherwise (`unset` of an element).
/// `COALESCE`: its cell, created undefined when missing. `CLEAR`: empties the hidden local.
pub(in crate::compile) const READ: i64 = 0;
pub(in crate::compile) const WRITE: i64 = 1;
pub(in crate::compile) const READ_WRITE: i64 = 2;
pub(in crate::compile) const EXISTING: i64 = 3;
pub(in crate::compile) const COALESCE: i64 = 4;
const CLEAR: i64 = 5;

/// The name expression and the hidden local of a place rooted at `$$n`.
pub(in crate::compile) fn var_dyn_base(place: &Place) -> Option<(Expr, crate::hir::Slot)> {
    match &place.base {
        PlaceBase::VarDyn { name, tmp } => Some(((**name).clone(), *tmp)),
        _ => None,
    }
}

impl<'a> super::super::FnCompiler<'a> {
    fn var_dyn_call(&mut self, host: &'static [u8], slot: crate::hir::Slot, mode: Option<i64>) {
        let k = self.konst(Const::Int(slot as i64));
        self.emit(Op::PushConst(k));
        if let Some(mode) = mode {
            let k = self.konst(Const::Int(mode));
            self.emit(Op::PushConst(k));
        }
        self.emit(Op::CallHostBuiltin { name: host.into(), argc: 2 + mode.is_some() as u32 });
        self.emit(Op::Pop);
    }

    /// Bind `tmp` to the variable named by `name`, run `core` over the place rooted at `tmp`, empty `tmp`.
    /// What `core` leaves on the stack stays there.
    pub(in crate::compile) fn var_dyn_rmw(
        &mut self,
        name: &Expr,
        tmp: crate::hir::Slot,
        steps: &[PlaceStep],
        mode: i64,
        core: impl FnOnce(&mut Self, &Place) -> R<()>,
    ) -> R<()> {
        self.expr(name)?;
        self.var_dyn_call(b"__var_bind", tmp, Some(mode));
        core(self, &Place { base: PlaceBase::Local(tmp), steps: steps.to_vec() })?;
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k));
        self.var_dyn_call(b"__var_bind", tmp, Some(CLEAR));
        Ok(())
    }

    /// `unset($$n)`.
    pub(in crate::compile) fn var_dyn_unset(&mut self, name: &Expr) -> R<()> {
        self.expr(name)?;
        self.emit(Op::CallHostBuiltin { name: b"__var_unset"[..].into(), argc: 1 });
        self.emit(Op::Pop);
        Ok(())
    }

    /// `$$n = &source`: `tmp` takes the reference of the source, and the hidden `__var_setref` makes its cell
    /// the storage of the variable. The value stays on the stack as the result.
    pub(in crate::compile) fn var_dyn_bind_ref(&mut self, name: &Expr, tmp: crate::hir::Slot, source: &Place) -> R<()> {
        self.assign_ref(&Place { base: PlaceBase::Local(tmp), steps: Vec::new() }, source)?; // [value]
        self.expr(name)?;
        self.var_dyn_call(b"__var_setref", tmp, None);
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k));
        self.var_dyn_call(b"__var_bind", tmp, Some(CLEAR));
        Ok(())
    }
}
