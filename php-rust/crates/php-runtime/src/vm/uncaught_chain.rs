//! S-195 cure 92 — what an uncaught exception prints after "Uncaught ".
//!
//! Zend (`zend_exception_error`) prints the exception's `__toString()`: the whole `previous` chain, innermost
//! first, joined by "\n\nNext " — or whatever a user class made `__toString` return.

use super::*;

impl<'m> Vm<'m> {
    /// For the uncaught throwable `o`: the blocks of its `previous` chain (to put before its own), and the
    /// text of a user-defined `__toString` when the class has one (it replaces everything).
    pub(super) fn uncaught_chain(&mut self, o: &Rc<RefCell<Object>>) -> (String, Option<String>) {
        let cid = o.borrow().class_id as usize;
        let user = matches!(self.find_method_reflect(cid, b"__tostring"), Some((m, _, false)) if m.func.file.as_ref() != b"prelude");
        if user {
            if let Ok(Zval::Str(s)) = self.call_method_sync(Zval::Object(Rc::clone(o)), b"__toString", Vec::new()) {
                return (String::new(), Some(String::from_utf8_lossy(s.as_bytes()).into_owned()));
            }
        }
        let prev = |vm: &Self, x: &Rc<RefCell<Object>>| {
            let b = x.borrow();
            match b.props.get(vm.host_prop_key(b.class_id as usize, b"previous").as_slice()) {
                Some(Zval::Object(p)) => Some(Rc::clone(p)),
                _ => None,
            }
        };
        let (mut blocks, mut cur, mut left) = (Vec::new(), prev(self, o), 10_000u32);
        while let Some(p) = cur.filter(|_| left > 0) {
            left -= 1;
            blocks.push(self.uncaught_block(&p));
            cur = prev(self, &p);
        }
        blocks.reverse();
        (blocks.concat(), None)
    }

    /// One earlier exception of the chain, as `Exception::__toString` writes it, with its "Next " joint.
    fn uncaught_block(&self, p: &Rc<RefCell<Object>>) -> String {
        let b = p.borrow();
        let text = |k: &[u8]| match b.props.get(k) {
            Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
            _ => String::new(),
        };
        let class = String::from_utf8_lossy(b.class_name.as_bytes()).into_owned();
        let (message, file) = (text(b"message"), text(b"file"));
        let line = match b.props.get(b"line") {
            Some(Zval::Long(n)) => *n,
            _ => 0,
        };
        let trace = match b.props.get(self.host_prop_key(b.class_id as usize, b"traceString").as_slice()) {
            Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
            _ => "#0 {main}".to_string(),
        };
        let head = if message.is_empty() { class.clone() } else { format!("{class}: {message}") };
        let joiner = if class == "TypeError" && message.contains(", called in ") { " and defined in" } else { " in" };
        format!("{head}{joiner} {file}:{line}\nStack trace:\n{trace}\n\nNext ")
    }
}
