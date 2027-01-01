//! S-195 p.74 — a WRITE fetch through an ArrayAccess object: `$x = &$aa['k']`, `f($aa['k'])` with a by-reference
//! parameter, `$aa['k']['j'] = 1`. Zend asks `offsetGet` (read_dimension, BP_VAR_W): what a `function &offsetGet`
//! returns IS the element; a by-value result is a temporary, under the notice "Indirect modification of overloaded
//! element"; ArrayObject and ArrayIterator hand out their storage slot directly (prelude `__offsetRef`).

use super::*;

impl<'m> Vm<'m> {
    /// The element for writing: a `Zval::Ref` when the object can hand out the element itself, else its value.
    /// (lot 94) `key` Undef is `$aa[]`: `offsetGet(null)`, but an engine class with its own `offsetGet` may refuse the append.
    pub(super) fn aa_fetch_w(&mut self, recv: Zval, mut key: Zval) -> Result<Zval, PhpError> {
        let cid = deref_object(&recv).map(|o| o.borrow().class_id as usize).unwrap_or(0);
        let get = resolve_method_runtime(&self.classes, cid, b"offsetGet").map(|(c, m)| &self.classes[c].methods[m].func);
        if matches!(key, Zval::Undef) {
            key = null_offset::append_key(&recv)?;
            if get.is_some_and(|f| f.file.as_ref() == b"prelude") {
                let is_a = |n: &[u8]| self.class_index.get(n).is_some_and(|&c| self.instance_of(cid, c));
                if is_a(b"splfixedarray") { return Err(PhpError::Error("[] operator not supported for SplFixedArray".to_string())); }
                if is_a(b"arrayobject") || is_a(b"arrayiterator") { return Ok(Zval::Null); } // (nothing is appended)
            }
        }
        let direct = get.is_some_and(|f| f.file.as_ref() == b"prelude") && resolve_method_runtime(&self.classes, cid, b"__offsetRef").is_some();
        let by_ref = direct || get.is_some_and(|f| f.by_ref);
        let baseline = self.frames.len();
        self.enter_object_method(recv, if direct { b"__offsetRef" } else { b"offsetGet" }, vec![key], RetMode::Stack)?;
        if self.frames.len() == baseline {
            return Ok(self.frames[baseline - 1].stack.pop().expect("offsetGet result").deref_clone());
        }
        if by_ref {
            self.frames.last_mut().expect("offsetGet frame").flags.set(FrameFlags::RET_DEREF, false);
        }
        let got = self.drive_to_return(baseline)?;
        Ok(if by_ref { got } else { got.deref_clone() })
    }

    /// `$aa[k]++` & co.: the element `offsetGet` hands out is stepped in place; a by-value result is a temporary
    /// (the notice, and nothing changes). Returns (old, new).
    pub(super) fn aa_incdec(&mut self, obj: Zval, key: Zval, inc: bool) -> Result<(Zval, Zval), PhpError> {
        let class = deref_object(&obj).map(|o| String::from_utf8_lossy(o.borrow().class_name.as_bytes()).into_owned()).unwrap_or_default();
        let step = |v: &mut Zval, d: &mut Diags| if inc { ops::increment(v, d) } else { ops::decrement(v, d) };
        match self.aa_fetch_w(obj, key)? {
            Zval::Ref(cell) => {
                let old = cell.borrow().clone();
                let mut new = old.clone();
                step(&mut new, &mut self.diags)?;
                if matches!((&old, &new), (Zval::Long(_), Zval::Double(_))) { self.incdec_ref_range(Zval::Ref(Rc::clone(&cell)), inc)?; } // (lot 59)
                *cell.borrow_mut() = new.clone();
                Ok((old, new))
            }
            old => {
                if !matches!(old, Zval::Object(_)) {
                    self.diags.push(Diag::Notice(format!("Indirect modification of overloaded element of {class} has no effect")));
                }
                let mut new = old.clone();
                step(&mut new, &mut self.diags)?;
                Ok((old, new))
            }
        }
    }

    /// The by-reference path walk stopped at an object where an offset is asked (`obj_dim::note_ref`): fetch the
    /// element from it and walk on. An object that is not ArrayAccess throws.
    pub(super) fn aa_ref_resume(&mut self, top: usize, steps: &[FieldStep], mut keys: std::vec::IntoIter<Zval>, mut cell: Rc<RefCell<Zval>>) -> Result<Rc<RefCell<Zval>>, PhpError> {
        while let Some((obj, key, i)) = obj_dim::take_ref() {
            self.not_array(&obj)?;
            let Some(recv) = self.as_arrayaccess(&obj) else { return Ok(cell) };
            let class = deref_object(&recv).map(|o| String::from_utf8_lossy(o.borrow().class_name.as_bytes()).into_owned()).unwrap_or_default();
            let mut got = self.aa_fetch_w(recv, key)?;
            if !matches!(got, Zval::Ref(_) | Zval::Object(_)) {
                self.diags.push(Diag::Notice(format!("Indirect modification of overloaded element of {class} has no effect")));
                self.flush_now(top)?;
            }
            let fs = FieldScope { classes: &self.classes, scope: self.frames[top].class };
            cell = if steps.len() == i + 1 { make_cell(&mut got) } else { field_cell(&mut got, &steps[i + 1..], &mut keys, fs)? };
        }
        Ok(cell)
    }
}
