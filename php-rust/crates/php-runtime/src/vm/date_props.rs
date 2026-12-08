//! The property views of the prelude date classes. Zend keeps a DateTime's
//! state outside the property table; phpr's prelude keeps it in private `__*`
//! slots (`__ts`, `__us`, `__tz`, `__name`), which must never show. These
//! hidden host calls hand the prelude the object's REAL properties (raw keys,
//! as `(array)` sees them) for `__serialize`/`__debugInfo`, and write them
//! back for `__unserialize`; `date_view` serves json_encode and `(array)`.

use super::*;

/// Whether `key` is one of the prelude date classes' internal slots.
fn internal_slot(key: &[u8]) -> bool {
    [&b"\0DateTime\0__"[..], b"\0DateTimeImmutable\0__", b"\0DateTimeZone\0__"].iter().any(|p| key.starts_with(p))
}

impl Vm<'_> {
    /// `__date_props($obj)`: the object's own properties minus the internal slots.
    pub(super) fn ho_date_props(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut out = PhpArray::new();
        if let Some(Zval::Object(o)) = args.first().map(|a| a.deref_clone()) {
            let ob = o.borrow();
            for (key, val) in ob.props.iter() {
                if matches!(val, Zval::Undef) || internal_slot(key) {
                    continue;
                }
                // Same raw keys as `(array)`: protected gets its `\0*\0` marker.
                let (disp, vis) = php_types::unmangle_prop_key(key, &ob.info);
                let k = if matches!(vis, php_types::PropVis::Protected) { [&b"\0*\0"[..], disp].concat() } else { key.to_vec() };
                out.insert(Key::from_bytes(&k), val.deref_clone());
            }
        }
        Ok(Zval::Array(Rc::new(out)))
    }

    /// `__date_props_set($obj, $props)`: restore unserialized properties by raw key.
    pub(super) fn ho_date_props_set(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut it = args.into_iter().map(|a| a.deref_clone());
        if let (Some(Zval::Object(o)), Some(Zval::Array(a))) = (it.next(), it.next()) {
            let mut ob = o.borrow_mut();
            for (k, v) in a.iter() {
                let key = match k {
                    Key::Int(i) => i.to_string().into_bytes(),
                    Key::Str(s) => s.as_bytes().strip_prefix(b"\0*\0").unwrap_or(s.as_bytes()).to_vec(),
                };
                ob.props.set(&key, v.deref_clone());
            }
        }
        Ok(Zval::Null)
    }

    /// The `get_properties_for` view of a prelude date object (its `__debugInfo`:
    /// real properties, then `date`/`timezone_type`/`timezone`), or `None` for
    /// any other value. Used by json_encode and the `(array)` cast.
    pub(super) fn date_view(&mut self, v: &Zval) -> Result<Option<Rc<PhpArray>>, PhpError> {
        let Zval::Object(o) = v else { return Ok(None) };
        let is_date = o.borrow().props.iter().any(|(k, _)| internal_slot(k));
        if !is_date {
            return Ok(None);
        }
        match self.call_method_sync(v.clone(), b"__debugInfo", Vec::new())? {
            Zval::Array(a) => Ok(Some(a)),
            _ => Ok(None),
        }
    }
}
