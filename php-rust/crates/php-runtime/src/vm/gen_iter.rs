//! One `foreach` step over a generator (GEN), shared by the by-value
//! `IterNext` and the by-reference `IterNextRef` (`foreach (gen() as &$v)` over
//! a `function &gen()`, which binds `$v` to the cell the body yielded).

use super::*;

impl<'m> Vm<'m> {
    /// Advance the generator iterator on top of frame `top`'s iterator stack:
    /// prime on the first visit, otherwise resume to the next yield. `None` when
    /// the top iterator is not a generator; `Some(None)` once it is done;
    /// `Some(Some((key, value, cell)))` otherwise, `cell` being the yielded
    /// reference of a by-ref yield.
    #[allow(clippy::type_complexity)]
    pub(super) fn gen_iter_step(&mut self, top: usize) -> Result<Option<Option<(Zval, Zval, Option<Zval>)>>, PhpError> {
        let (rc, was_primed) = match self.frames[top].iters.last_mut() {
            Some(IterState::Gen { rc, primed }) => {
                let was = *primed;
                *primed = true;
                (Rc::clone(rc), was)
            }
            _ => return Ok(None),
        };
        if was_primed {
            self.resume_generator(&rc, Zval::Null)?;
        } else {
            // foreach = get_iterator + rewind (zend_generators.c): a finished
            // generator can't be traversed, one moved past its first yield can't
            // be rewound.
            if matches!(rc.borrow().status, GenStatus::Done) {
                return Err(self.gen_exception("Cannot traverse an already closed generator"));
            }
            self.ensure_started(&rc)?;
            if rc.borrow().advanced {
                return Err(self.gen_exception("Cannot rewind a generator that was already run"));
            }
        }
        let gs = rc.borrow();
        if matches!(gs.status, GenStatus::Done) {
            return Ok(Some(None));
        }
        Ok(Some(Some((gs.cur_key.clone(), gs.cur_val.clone(), gs.cur_ref.clone()))))
    }

    /// Resolve the object source of a `foreach (… as &$v)` (zend_user_it_get_new_iterator
    /// with by_ref): an `IteratorAggregate` is unwrapped through `getIterator()`, a
    /// Generator is iterated by reference, a user `Iterator` cannot be. `None`
    /// keeps the generic path (plain objects, the SPL array containers).
    pub(super) fn byref_iter_source(&mut self, mut cur: Zval) -> Result<Option<Zval>, PhpError> {
        loop {
            let cid = match &cur {
                Zval::Generator(_) => return Ok(Some(cur)),
                Zval::Object(o) => o.borrow().class_id as ClassId,
                _ => return Ok(None),
            };
            let spl = [&b"arrayobject"[..], b"arrayiterator"].iter().filter_map(|n| self.class_index.get(*n).copied()).any(|t| self.instance_of(cid, t));
            if spl || !self.is_traversable(cid as usize) {
                return Ok(None);
            }
            if !self.is_aggregate(cid) {
                return Err(PhpError::Error("An iterator cannot be used with foreach by reference".into()));
            }
            cur = self.call_method_sync(cur, b"getIterator", Vec::new())?.deref_clone();
        }
    }
}
