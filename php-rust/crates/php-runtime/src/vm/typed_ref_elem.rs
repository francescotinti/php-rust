//! Writes through an ARRAY ELEMENT that holds a typed-property reference
//! (`$_ = [&$o->p]; $_[0] .= "x"; $_[0]--;`): Zend enforces the property type
//! on the shared cell whichever path reaches it. The dim write ops consult
//! this only while some typed reference is alive (`Vm::typed_refs`).

use super::*;

/// The write a dim op performs on its leaf.
pub(super) enum TrMode {
    Set,
    Op(crate::hir::BinOp),
    IncDec { inc: bool, pre: bool },
}

impl<'m> Vm<'m> {
    /// Handle the dim write on top of frame `top` (operands still on its stack)
    /// when its leaf element is a registered typed reference. `false` = not
    /// such a leaf: the caller runs its ordinary path.
    pub(super) fn typed_ref_dim_write(&mut self, top: usize, base: DimBase, nkeys: u32, mode: TrMode) -> Result<bool, PhpError> {
        let extra = usize::from(!matches!(mode, TrMode::IncDec { .. }));
        let nk = nkeys as usize;
        let n = self.frames[top].stack.len();
        if nk == 0 || n < nk + extra {
            return Ok(false);
        }
        let mut cur = match base {
            DimBase::Local(s) => self.frames[top].slots[s as usize].deref_clone(),
            DimBase::Global(s) => self.frames[0].slots[s as usize].deref_clone(),
            DimBase::Superglobal(i) => self.superglobals[i as usize].deref_clone(),
        };
        let mut scratch = Diags::default();
        let mut leaf = None;
        for (i, kz) in self.frames[top].stack[n - extra - nk..n - extra].iter().enumerate() {
            let Zval::Array(a) = &cur else { return Ok(false) };
            let Some(k) = coerce_key_diag(kz, &mut scratch) else { return Ok(false) };
            let Some(v) = a.get(&k) else { return Ok(false) };
            if i + 1 == nk {
                let Zval::Ref(c) = v else { return Ok(false) };
                leaf = Some(Rc::clone(c));
            } else {
                cur = v.deref_clone();
            }
        }
        let Some(cell) = leaf else { return Ok(false) };
        let ptr = Rc::as_ptr(&cell);
        let sources: Vec<(TypeHint, Box<[u8]>, Box<[u8]>)> = self
            .typed_refs
            .iter()
            .filter(|t| t.cell.strong_count() > 0 && std::ptr::eq(t.cell.as_ptr(), ptr) && t.obj.strong_count() > 1)
            .map(|t| (t.hint.clone(), t.class_name.clone(), t.prop.clone()))
            .collect();
        if sources.is_empty() {
            return Ok(false);
        }
        let operand = if extra == 1 { self.frames[top].stack.pop() } else { None };
        let keep = n - extra - nk;
        let popped: Vec<Zval> = self.frames[top].stack.drain(keep..).collect();
        for k in &popped {
            self.gc_note(k);
        }
        let strict = self.frames[top].module.strict;
        let old = cell.borrow().clone();
        let (newv, result) = match mode {
            TrMode::Set => {
                let v = self.typed_ref_assign(&cell, operand.unwrap_or(Zval::Null), strict)?;
                (v.clone(), v)
            }
            TrMode::Op(op) => {
                let r = apply_binop(op, &old, &operand.unwrap_or(Zval::Null), &mut self.diags)?;
                let v = self.typed_ref_assign(&cell, r, strict)?;
                (v.clone(), v)
            }
            TrMode::IncDec { inc, pre } => {
                let mut v = old.clone();
                if inc { php_types::ops::increment(&mut v, &mut self.diags)? } else { php_types::ops::decrement(&mut v, &mut self.diags)? }
                let v = self.typed_ref_incdec(&cell, &old, v, inc, strict)?;
                (v.clone(), if pre { v } else { old.clone() })
            }
        };
        let displaced = std::mem::replace(&mut *cell.borrow_mut(), newv);
        self.gc_note(&displaced);
        self.frames[top].stack.push(result);
        Ok(true)
    }

    /// The value an inc/dec stores through typed-reference `cell`: an int at its
    /// bound that overflowed to float is an error unless every source type
    /// accepts the float (Zend's typed-ref inc/dec); otherwise the usual
    /// typed-ref coercion. Untyped cells pass `v` through.
    pub(super) fn typed_ref_incdec(&mut self, cell: &Rc<RefCell<Zval>>, old: &Zval, v: Zval, inc: bool, strict: bool) -> Result<Zval, PhpError> {
        if matches!((old, &v), (Zval::Long(_), Zval::Double(_))) {
            let ptr = Rc::as_ptr(cell);
            let sources: Vec<(TypeHint, Box<[u8]>, Box<[u8]>)> = self
                .typed_refs
                .iter()
                .filter(|t| t.cell.strong_count() > 0 && std::ptr::eq(t.cell.as_ptr(), ptr) && t.obj.strong_count() > 1)
                .map(|t| (t.hint.clone(), t.class_name.clone(), t.prop.clone()))
                .collect();
            for (hint, cls, prop) in &sources {
                if self.coerce_or_check_hint(v.clone(), hint, true).is_err() {
                    return Err(PhpError::TypeError(format!(
                        "Cannot {} a reference held by property {}::${} of type {} past its {} value",
                        if inc { "increment" } else { "decrement" },
                        String::from_utf8_lossy(cls),
                        String::from_utf8_lossy(prop),
                        hint.display_name(),
                        if inc { "maximal" } else { "minimal" },
                    )));
                }
            }
        }
        self.typed_ref_assign(cell, v, strict)
    }
}
