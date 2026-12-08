//! `var_export` reads properties through their `get` hooks (PHP 8.4,
//! ZEND_PROP_PURPOSE_VAR_EXPORT), virtual ones included, at their declared
//! position — unlike var_dump/print_r, which show the raw backing store. The
//! pure exporter only sees stored props, so a value holding a hooked object is
//! handed over as a copy whose hooked objects are replaced by detached views
//! (same class; id 0, a carrier that never releases a handle; never
//! registered, so no destructor runs).

use super::*;

type Seen = HashMap<usize, Zval>;

impl Vm<'_> {
    fn class_chain_hooked(&self, cid: usize) -> bool {
        let mut c = Some(cid);
        while let Some(ci) = c {
            if self.classes[ci].has_prop_hooks {
                return true;
            }
            c = self.classes[ci].parent;
        }
        false
    }

    fn holds_hooked(&self, v: &Zval, seen: &mut HashSet<usize>) -> bool {
        match v {
            Zval::Ref(r) => self.holds_hooked(&r.borrow(), seen),
            Zval::Array(a) => seen.insert(Rc::as_ptr(a) as usize) && a.iter().any(|(_, e)| self.holds_hooked(e, seen)),
            Zval::Object(o) => {
                if !seen.insert(Rc::as_ptr(o) as usize) {
                    return false;
                }
                let b = o.borrow();
                self.class_chain_hooked(b.class_id as usize) || b.props.iter().any(|(_, e)| self.holds_hooked(e, seen))
            }
            _ => false,
        }
    }

    /// The `var_export` view of `v` (unchanged when it holds no hooked object).
    pub(super) fn export_hook_view(&mut self, v: &Zval) -> Result<Option<Zval>, PhpError> {
        if !self.holds_hooked(v, &mut HashSet::default()) {
            return Ok(None);
        }
        self.export_view(v, &mut Seen::default()).map(Some)
    }

    fn export_view(&mut self, v: &Zval, seen: &mut Seen) -> Result<Zval, PhpError> {
        match v {
            Zval::Ref(r) => {
                let inner = r.borrow().clone();
                self.export_view(&inner, seen)
            }
            Zval::Array(a) => {
                let mut out = PhpArray::new();
                for (k, e) in a.iter() {
                    let e = e.clone();
                    out.insert(k.clone(), self.export_view(&e, seen)?);
                }
                Ok(Zval::Array(Rc::new(out)))
            }
            Zval::Object(o) => {
                let key = Rc::as_ptr(o) as usize;
                if let Some(done) = seen.get(&key) {
                    return Ok(done.clone());
                }
                let (cid, oid, class_name, info) = {
                    let b = o.borrow();
                    (b.class_id as usize, b.id, b.class_name.clone(), Rc::clone(&b.info))
                };
                let view = Rc::new(RefCell::new(Object {
                    class_id: cid as u32,
                    class_name,
                    props: Props::new(),
                    id: 0,
                    info,
                    rare: None,
                    lazy: None,
                    proxy_instance: None,
                    gc: php_types::GcMark::new(),
                }));
                seen.insert(key, Zval::Object(Rc::clone(&view)));
                let entries = self.export_entries(o, cid, oid)?;
                for (k, e) in entries {
                    let e = self.export_view(&e, seen)?;
                    view.borrow_mut().props.set(&k, e);
                }
                Ok(Zval::Object(view))
            }
            other => Ok(other.clone()),
        }
    }

    /// `(storage key, value)` in export order: declared names root → derived
    /// (a hooked one through its `get` hook), then the rest of the store.
    fn export_entries(&mut self, o: &Rc<RefCell<Object>>, cid: usize, oid: u32) -> Result<Vec<(Box<[u8]>, Zval)>, PhpError> {
        let mut chain = Vec::new();
        let mut c = Some(cid);
        while let Some(ci) = c {
            chain.push(ci);
            c = self.classes[ci].parent;
        }
        let stored: Vec<(Box<[u8]>, Zval)> = o.borrow().props.iter().map(|(k, v)| (Box::from(k), v.clone())).collect();
        let info = Rc::clone(&o.borrow().info);
        let mut taken = vec![false; stored.len()];
        let mut out = Vec::new();
        let mut names: HashSet<Box<[u8]>> = HashSet::default();
        for ci in chain.into_iter().rev() {
            for (name, _) in &self.classes[ci].own_prop_vis {
                if !names.insert(name.clone()) {
                    continue;
                }
                if let Some(func) = self.prop_hook(cid, name, false) {
                    let baseline = self.frames.len();
                    self.push_hook(func, Zval::Object(o.clone()), oid, name, None);
                    let val = self.drive_to_return(baseline)?;
                    out.push((name.clone(), val));
                    if let Some(i) = stored.iter().position(|(k, _)| k[..] == name[..]) {
                        taken[i] = true;
                    }
                    continue;
                }
                for (i, (k, v)) in stored.iter().enumerate() {
                    if !taken[i] && php_types::unmangle_prop_key(k, &info).0 == &name[..] {
                        taken[i] = true;
                        out.push((k.clone(), v.clone()));
                        break;
                    }
                }
            }
        }
        for (i, (k, v)) in stored.into_iter().enumerate() {
            if !taken[i] {
                out.push((k, v));
            }
        }
        Ok(out)
    }
}
