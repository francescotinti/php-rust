//! The run-time side of `$$n` as a place (S-195, cure 122; the compile side is `compile/var_dyn_place`).
//!
//! The variable is looked up by name where Zend's symbol table would have it: the superglobals, the frame (its
//! named slots, then the names created at run time), and, in an included unit, the includers up the chain.

use super::*;

#[derive(Clone, Copy)]
enum VarLoc {
    Super(usize),
    Slot(usize, usize),
    Dyn(usize),
}

fn cell_of(z: &mut Zval) -> std::rc::Rc<std::cell::RefCell<Zval>> {
    if let Zval::Ref(c) = z {
        return std::rc::Rc::clone(c);
    }
    let cell = php_types::zcell(std::mem::replace(z, Zval::Undef));
    *z = Zval::Ref(std::rc::Rc::clone(&cell));
    cell
}

thread_local! {
    /// (frame, hidden local, variable) of the arguments bound to an undefined variable (cure 128).
    static ARG_NAMES: std::cell::RefCell<Vec<(usize, Vec<u8>, Vec<u8>)>> = const { std::cell::RefCell::new(Vec::new()) };
}

impl<'m> Vm<'m> {
    fn var_name(&mut self, v: &Zval) -> Result<Vec<u8>, PhpError> {
        let v = v.deref_clone();
        Ok(match &v {
            Zval::Object(_) => self.vm_stringify(&v)?.as_bytes().to_vec(),
            other => convert::to_zstr_cast(other, &mut self.diags).as_bytes().to_vec(),
        })
    }

    fn var_loc(&self, top: usize, name: &[u8]) -> Option<VarLoc> {
        // A superglobal is in the global symbol table only: by name, a function does not reach it.
        if let Some(i) = crate::bytecode::superglobal_index(name).filter(|_| self.bridge_root(top) == 0) {
            return Some(VarLoc::Super(i as usize));
        }
        let mut f = top;
        loop {
            let fr = &self.frames[f];
            if let Some(p) = unit_slot_pos(&self.seed_globals, fr.func, name).filter(|&p| p < fr.slots.len()) {
                return Some(VarLoc::Slot(f, p));
            }
            if fr.dyn_vars.as_deref().is_some_and(|d| d.contains_key(name)) {
                return Some(VarLoc::Dyn(f));
            }
            f = fr.bridge_caller()?;
        }
    }

    fn var_at(&mut self, loc: VarLoc, name: &[u8]) -> &mut Zval {
        match loc {
            VarLoc::Super(i) => &mut self.superglobals[i],
            VarLoc::Slot(f, p) => &mut self.frames[f].slots[p],
            VarLoc::Dyn(f) => self.frames[f].dyn_vars_mut().get_mut(name).expect("located by var_loc"),
        }
    }

    /// The hidden __var_peek(name) (S-195, cure 127): the value of `$$name` under `??`, read as `Op::LoadVarDyn` reads
    /// it but without the warning of an undefined variable; `$this` by name is the object of the frame.
    pub(in crate::vm) fn ho_var_peek(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let name = self.var_name(args.first().unwrap_or(&Zval::Null))?;
        let top = self.frames.len() - 1;
        if name == b"this" {
            return Ok(self.frames[top].this.clone().unwrap_or(Zval::Null));
        }
        if crate::bytecode::superglobal_index(&name).is_some() && self.bridge_root(top) != 0 {
            return Ok(Zval::Null); // (by name, a function does not reach a superglobal: see `var_loc`)
        }
        let mark = self.diags.len();
        let v = self.var_dyn_read(top, &name);
        self.diags.truncate(mark);
        Ok(v)
    }

    /// What the hidden local of the place is bound to (the modes are those of `compile/var_dyn_place`).
    fn var_fetch(&mut self, top: usize, name: &[u8], mode: i64) -> Result<Zval, PhpError> {
        if name == b"this" {
            if mode == 0 || mode == 3 {
                return Ok(Zval::Undef);
            }
            return Err(PhpError::Error("Cannot re-assign $this".to_string()));
        }
        let loc = self.var_loc(top, name);
        if mode == 0 {
            return Ok(loc.map_or(Zval::Undef, |l| self.var_at(l, name).deref_clone()));
        }
        let cell = match loc {
            Some(l) => {
                let z = self.var_at(l, name);
                if mode == 3 && Self::slot_undef(z) {
                    return Ok(Zval::Undef);
                }
                cell_of(z)
            }
            None if mode == 3 => return Ok(Zval::Undef),
            None => {
                let cell = php_types::zcell(Zval::Undef);
                self.scope_define(top, name, Zval::Ref(std::rc::Rc::clone(&cell)));
                cell
            }
        };
        let undefined = matches!(*cell.borrow(), Zval::Undef);
        if undefined && mode != 4 && mode != 6 {
            if mode == 2 {
                self.diags.push(Diag::Warning(format!("Undefined variable ${}", String::from_utf8_lossy(name))));
            }
            *cell.borrow_mut() = Zval::Null;
        }
        Ok(Zval::Ref(cell))
    }

    /// The hidden __var_bind(name, slot, mode): the local `slot` of the calling frame is bound to the variable
    /// `name`, as the mode says; mode 5 empties it.
    pub(in crate::vm) fn ho_var_bind(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(nv), Some(Zval::Long(slot)), Some(Zval::Long(mode))) = (args.first(), args.get(1), args.get(2)) else { return Ok(Zval::Null) };
        let top = self.frames.len() - 1;
        let bound = if *mode == 5 {
            Zval::Undef
        } else {
            let name = self.var_name(nv)?;
            self.var_fetch(top, &name, *mode)?
        };
        if *mode == 5 || *mode == 6 {
            // (cure 128) The name behind the hidden local of an argument, for the warning of an undefined variable.
            let hidden = unit_slot_name(&self.seed_globals, self.frames[top].func, *slot as usize).unwrap_or(b"").to_vec();
            ARG_NAMES.with(|a| a.borrow_mut().retain(|(f, h, _)| !(*f == top && *h == hidden)));
            if *mode == 6 && Self::slot_undef(&bound) {
                let name = self.var_name(nv)?;
                ARG_NAMES.with(|a| a.borrow_mut().push((top, hidden, name)));
            }
        }
        let old = std::mem::replace(&mut self.frames[top].slots[*slot as usize], bound);
        self.gc_note(&old);
        Ok(Zval::Null)
    }

    /// The name a warning gives to the local `name` of frame `top`: that of the variable a hidden argument local
    /// (`lower/arg_var_dyn`) stands for, else `name` itself.
    pub(in crate::vm) fn arg_name(top: usize, name: &[u8]) -> std::borrow::Cow<'_, [u8]> {
        if name.first() == Some(&b'@') {
            if let Some(n) = ARG_NAMES.with(|a| a.borrow().iter().rev().find(|(f, h, _)| *f == top && h == name).map(|(_, _, n)| n.clone())) {
                return std::borrow::Cow::Owned(n);
            }
        }
        std::borrow::Cow::Borrowed(name)
    }

    /// The hidden __var_unset(name): `unset($$n)`.
    pub(in crate::vm) fn ho_var_unset(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let Some(nv) = args.first() else { return Ok(Zval::Null) };
        let name = self.var_name(nv)?;
        let top = self.frames.len() - 1;
        let old = match self.var_loc(top, &name) {
            Some(VarLoc::Slot(f, p)) => Some(self.unset_local(f, p)),
            Some(VarLoc::Dyn(f)) => self.frames[f].dyn_vars_mut().shift_remove(&name[..]),
            Some(VarLoc::Super(_)) | None => None,
        };
        if let Some(old) = old {
            self.gc_note(&old);
        }
        Ok(Zval::Null)
    }

    /// The hidden __var_setref(name, slot) (`$$n = &source`): the reference held by the local `slot` of the
    /// calling frame becomes the storage of the variable `name`.
    pub(in crate::vm) fn ho_var_setref(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(nv), Some(Zval::Long(slot))) = (args.first(), args.get(1)) else { return Ok(Zval::Null) };
        let top = self.frames.len() - 1;
        let Some(Zval::Ref(cell)) = self.frames[top].slots.get(*slot as usize).cloned() else { return Ok(Zval::Null) };
        let name = self.var_name(nv)?;
        if name == b"this" {
            return Err(PhpError::Error("Cannot re-assign $this".to_string()));
        }
        match self.var_loc(top, &name) {
            Some(l) => {
                let old = std::mem::replace(self.var_at(l, &name), Zval::Ref(cell));
                self.gc_note(&old);
            }
            None => self.scope_define(top, &name, Zval::Ref(cell)),
        }
        Ok(Zval::Null)
    }
}
