//! S-195 cure 91 — the destructors the cycle collector calls.
//!
//! Zend (zend_gc.c, the `GC_HAS_DESTRUCTORS` pass → `zend_objects_destroy_object`) calls the destructor of EVERY
//! garbage object of the pass even when one throws: an exception already pending becomes the `previous` of the new
//! one (`zend_exception_set_previous`), and what is pending at the end leaves `gc_collect_cycles()`.

use super::*;

impl<'m> Vm<'m> {
    /// Run `__destruct` on the garbage objects `ids` (those still tracked), chaining what they throw.
    pub(super) fn gc_run_dtors(&mut self, ids: &[u32]) -> Result<(), PhpError> {
        let mut thrown: Option<Rc<RefCell<Object>>> = None;
        for &id in ids {
            let Some(rc) = self.created.get(&id) else { continue };
            let rc = Rc::clone(rc);
            let cid = rc.borrow().class_id as usize;
            log::debug!(target: "phpr::gc", "destruct (cycle): {}#{}", String::from_utf8_lossy(&self.classes[cid].name), id);
            self.destructed.insert(id);
            rc.borrow().gc.set_destructed(true);
            match self.call_method_sync(Zval::Object(rc), b"__destruct", Vec::new()) {
                Ok(_) => {}
                Err(PhpError::Thrown(Zval::Object(new))) => {
                    if let Some(old) = thrown.take() {
                        self.set_previous(&new, &old, Zval::Object(Rc::clone(&old)));
                    }
                    thrown = Some(new);
                }
                Err(e) => return Err(e),
            }
        }
        thrown.map_or(Ok(()), |t| Err(PhpError::Thrown(Zval::Object(t))))
    }
}
