//! The `static` (captured `use` variables, then the body's `static` variables)
//! and `this` pseudo-properties var_dump/print_r show for a closure
//! (zend_closure_get_debug_info), handed to the pure dumpers through the
//! debug-info map keyed by the closure's handle.

use super::*;

impl Vm<'_> {
    pub(super) fn closure_debug_extra(&self, c: &php_types::Closure) -> Option<Zval> {
        let mut out = PhpArray::new();
        if c.named.is_none() {
            if let Some((func, _)) = self.closure_func_mod(c) {
                let mut st = PhpArray::new();
                for (slot, v) in &c.captures {
                    if let Some(n) = func.slot_names.get(*slot as usize) {
                        st.insert(Key::from_bytes(n), v.clone());
                    }
                }
                for sv in func.static_vars.iter() {
                    let v = match self.closure_statics.get(&(c.id, sv.id)) {
                        Some(cell) => cell.borrow().deref_clone(),
                        None => static_var_init(&sv.init),
                    };
                    st.insert(Key::from_bytes(&sv.name), v);
                }
                if st.len() > 0 {
                    out.insert(Key::from_bytes(b"static"), Zval::Array(Rc::new(st)));
                }
            }
        }
        if let Some(t) = &c.bound_this {
            out.insert(Key::from_bytes(b"this"), t.clone());
        }
        (out.len() > 0).then(|| Zval::Array(Rc::new(out)))
    }
}

pub(super) fn closure_params(func: &Func) -> Vec<ClosureParam> {
    func.param_names
        .iter()
        .zip(func.param_required.iter())
        .enumerate()
        .map(|(i, (name, &req))| ClosureParam { name: name.clone(), optional: !req, by_ref: func.param_by_ref.get(i).copied().unwrap_or(false) })
        .collect()
}
