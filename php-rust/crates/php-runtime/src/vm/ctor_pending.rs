//! (S-195 lot 89) An object whose `new` never finished gathering its constructor arguments is never destructed
//! (Zend: ZEND_LIVE_NEW in cleanup_live_vars, ZEND_CALL_CTOR in cleanup_unfinished_calls).

use super::Vm;
use php_types::Zval;
use std::rc::Rc;

impl Vm<'_> {
    /// `Op::DupNew`: `Dup`, and the object is under construction from here.
    #[inline]
    pub(in crate::vm) fn dup_new(&mut self, top: usize) {
        let st = &mut self.frames[top].stack;
        let v = st.last().expect("DupNew on empty stack").clone();
        if let Zval::Object(o) = &v {
            if let Ok(b) = o.try_borrow() { b.gc.set_ctor_pending(true); }
        }
        st.push(v);
    }

    /// `Op::PopNew`: the constructor returned (or, without one, the arguments were evaluated).
    #[inline]
    pub(in crate::vm) fn pop_new(&mut self, top: usize) {
        if let Some(v) = self.frames[top].stack.pop() {
            if let Err(v) = super::hot::drop_scalar(v) { self.pop_note(&v); }
        }
        if let Some(Zval::Object(o)) = self.frames[top].stack.last() {
            if let Ok(b) = o.try_borrow() { b.gc.set_ctor_pending(false); }
        }
    }

    /// An operand stack that is being thrown away (an exception leaves the frame, or its generator dies): the objects
    /// still under construction that live nowhere else never had their constructor called, and are not destructed.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn ctor_pending(&mut self, stack: &[Zval]) {
        for v in stack {
            let Zval::Object(o) = v else { continue };
            let Ok(b) = o.try_borrow() else { continue };
            if !b.gc.ctor_pending() { continue; }
            let here = stack.iter().filter(|w| matches!(w, Zval::Object(p) if Rc::ptr_eq(o, p))).count();
            let kept = usize::from(self.created.get(&b.id).is_some_and(|c| Rc::ptr_eq(c, o)));
            if Rc::strong_count(o) == here + kept {
                b.gc.set_ctor_pending(false);
                b.gc.set_destructed(true);
                let id = b.id;
                drop(b);
                self.destructed.insert(id);
            }
        }
    }
}
