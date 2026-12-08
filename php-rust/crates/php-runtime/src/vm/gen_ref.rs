//! S-195 p.64 — `foreach` over what cannot be iterated, and by-reference generators (`function &g()`): a `yield`
//! of a variable hands out a reference to it, and `foreach (g() as &$v)` binds `$v` to that reference.

use super::*;

impl<'m> Vm<'m> {
    /// `foreach` over a scalar or `null`: PHP warns and runs the loop zero times.
    #[cold]
    #[inline(never)]
    pub(super) fn foreach_non_iterable(&mut self, top: usize, v: &Zval) -> Result<(), PhpError> {
        if matches!(v, Zval::Array(_) | Zval::Object(_) | Zval::Generator(_) | Zval::Closure(_)) {
            return Ok(());
        }
        self.diags.push(Diag::Warning(format!("foreach() argument must be of type array|object, {} given", v.value_name_for_error())));
        self.flush_now(top)
    }

    /// Whether `cell` is, right now, the storage of a typed property of a live object: a source dropped since (the
    /// property rebound or unset, its object gone) no longer counts.
    #[cold]
    #[inline(never)]
    pub(super) fn typed_ref_live(&self, cell: &Rc<RefCell<Zval>>) -> bool {
        let ptr = Rc::as_ptr(cell);
        self.typed_refs.iter().any(|t| {
            std::ptr::eq(t.cell.as_ptr(), ptr)
                && t.obj.strong_count() > 1
                && t.obj.upgrade().is_some_and(|o| o.try_borrow().is_ok_and(|o| o.props.iter().any(|(_, v)| matches!(v, Zval::Ref(c) if std::ptr::eq(Rc::as_ptr(c), ptr)))))
        })
    }

    /// The rewind a `foreach` starts with: the generator runs to its first `yield`; one already past it cannot be
    /// iterated again.
    pub(super) fn gen_rewind(&mut self, rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        if matches!(rc.borrow().status, GenStatus::Done) {
            return Err(self.gen_exception("Cannot traverse an already closed generator"));
        }
        self.ensure_started(rc)?;
        if rc.borrow().advanced {
            return Err(self.gen_exception("Cannot rewind a generator that was already run"));
        }
        Ok(())
    }

    /// `foreach ($gen as &$v)`: only a generator declared `function &g()` can be iterated by reference.
    #[cold]
    #[inline(never)]
    pub(super) fn iter_init_ref_gen(&mut self, top: usize, rc: &Rc<RefCell<GenState>>) -> Result<(), PhpError> {
        let id = rc.borrow().id;
        if self.generators.get(&id).is_some_and(|f| !f.func.by_ref) {
            return Err(self.gen_exception("You can only iterate a generator by-reference if it declared that it yields by-reference"));
        }
        self.frames[top].iters.push(IterState::Gen { rc: Rc::clone(rc), primed: false });
        Ok(())
    }

    /// One step of that loop: `$v` is bound to the reference the generator yielded (to a fresh one when it yielded
    /// a value). `true`: the generator is over.
    pub(super) fn gen_ref_next(&mut self, top: usize, value: Slot, key: Option<Slot>) -> Result<bool, PhpError> {
        let Some(IterState::Gen { rc, primed }) = self.frames[top].iters.last_mut() else { return Ok(true) };
        let (rc, was_primed) = (Rc::clone(rc), std::mem::replace(primed, true));
        if was_primed {
            self.resume_generator(&rc, Zval::Null)?;
        } else {
            self.gen_rewind(&rc)?;
        }
        let (k, v, done) = {
            let gs = rc.borrow();
            (gs.cur_key.clone(), gs.cur_val.clone(), matches!(gs.status, GenStatus::Done))
        };
        if done {
            return Ok(true);
        }
        let cell = match v {
            Zval::Ref(c) => c,
            other => php_types::zcell(other),
        };
        // Direct overwrite, like the array loop: the slot is a reference to the previous element.
        self.frames[top].slots[value as usize] = Zval::Ref(cell);
        if let Some(ks) = key {
            store_slot(&mut self.frames[top].slots[ks as usize], k);
        }
        Ok(false)
    }
}
