//! S-195 lot 19 — get_resources().
//!
//! The live resources are known through weak handles noted where a resource is minted ([`noted`]); the three
//! standard streams are the values of STDIN / STDOUT / STDERR. Known divergence: Zend's default stream context (the
//! resource #4 that appears at the first stream opened without a context) is not listed.

use super::*;

thread_local! {
    static LIVE: RefCell<Vec<std::rc::Weak<RefCell<Resource>>>> = const { RefCell::new(Vec::new()) };
}

/// A resource just minted is noted for get_resources(); the value goes on unchanged.
pub(in crate::vm) fn noted(z: Zval) -> Zval {
    if let Zval::Resource(rc) = &z {
        LIVE.with(|l| {
            let mut l = l.borrow_mut();
            if l.len() >= 64 && l.len().is_power_of_two() {
                l.retain(|w| w.strong_count() > 0);
            }
            l.push(Rc::downgrade(rc));
        });
    }
    z
}

/// A new run starts with no resource of the one before.
pub(in crate::vm) fn resources_reset() {
    LIVE.with(|l| l.borrow_mut().clear());
}

impl<'m> Vm<'m> {
    pub(in crate::vm) fn ho_get_resources(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let filter = match args.first().map(|a| a.deref_clone()) {
            None | Some(Zval::Null) => None,
            Some(v) => {
                let t = convert::to_zstr_cast(&v, &mut self.diags).as_bytes().to_vec();
                if ![&b"stream"[..], b"stream-context", b"stream filter", b"process", b"persistent stream", b"Unknown"].contains(&&t[..]) {
                    return Err(PhpError::ValueError("get_resources(): Argument #1 ($type) must be a valid resource type".to_string()));
                }
                Some(t)
            }
        };
        let mut all: Vec<Rc<RefCell<Resource>>> = Vec::new();
        for name in [&b"STDIN"[..], b"STDOUT", b"STDERR"] {
            if let Some(Zval::Resource(rc)) = self.constants.get(name) {
                all.push(Rc::clone(rc));
            }
        }
        LIVE.with(|l| {
            let mut l = l.borrow_mut();
            l.retain(|w| w.strong_count() > 0);
            all.extend(l.iter().filter_map(|w| w.upgrade()));
        });
        all.sort_by_key(|rc| rc.borrow().id);
        all.dedup_by_key(|rc| rc.borrow().id);
        let mut out = PhpArray::new();
        for rc in all {
            let (id, ty) = {
                let r = rc.borrow();
                (r.id, r.dump_type())
            };
            if filter.as_deref().is_none_or(|f| f == ty.as_bytes()) {
                out.insert(Key::Int(id as i64), Zval::Resource(rc));
            }
        }
        Ok(Zval::Array(Rc::new(out)))
    }
}
