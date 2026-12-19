//! S-195 lot 18 — builtins the Zend corpus calls and that need the VM's own state.

use super::*;

impl<'m> Vm<'m> {
    /// `get_included_files()` / `get_required_files()`: the main script, then every file loaded, in load order.
    pub(in crate::vm) fn ho_get_included_files(&mut self) -> Result<Zval, PhpError> {
        let main = self.frame_file(0).to_vec();
        let mut out = PhpArray::new();
        let mut n = 0i64;
        for f in std::iter::once(&main).chain(self.included_files.iter().filter(|f| **f != main)) {
            out.insert(Key::Int(n), Zval::Str(PhpStr::new(f.clone())));
            n += 1;
        }
        Ok(Zval::Array(Rc::new(out)))
    }

    /// `array_multisort` reached by NAME (`call_user_func_array`, `$f(...)`): the arrays that arrive as
    /// references are sorted in place (ZEND_SEND_PREFER_REF), the others are sorted copies.
    pub(in crate::vm) fn named_multisort(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let vals: Vec<Zval> = args.iter().map(|a| a.deref_clone()).collect();
        let (result, sorted) = self.ho_array_multisort(vals)?;
        for (a, s) in args.iter().zip(sorted) {
            if let (Zval::Ref(rc), Some(s)) = (a, s) {
                *rc.borrow_mut() = s;
            }
        }
        Ok(result)
    }

    /// `get_defined_constants(bool $categorize = false)`: the engine and extension constants in Zend's own
    /// order (name table taken from the oracle, kept only where this runtime resolves the name), then the
    /// constants defined at run time, in definition order.
    pub(in crate::vm) fn ho_get_defined_constants(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let categorize = args.first().is_some_and(|a| convert::to_bool(&a.deref_clone(), &mut self.diags));
        let mut cats: Vec<(&str, PhpArray)> = Vec::new();
        let mut known: std::collections::HashSet<&[u8]> = std::collections::HashSet::new();
        for line in include_str!("defined_constants.tsv").lines() {
            let Some((cat, name)) = line.split_once('\t') else { continue };
            let nb = name.as_bytes();
            let v = match self.constants.get(nb) {
                Some(v) => v.clone(),
                None => match crate::lower::resolve_constant(nb).and_then(const_literal_to_zval) {
                    Some(v) => v,
                    None => continue,
                },
            };
            known.insert(nb);
            if cats.last().map(|c| c.0) != Some(cat) {
                cats.push((cat, PhpArray::new()));
            }
            cats.last_mut().unwrap().1.insert(Key::from_bytes(nb), v);
        }
        let mut user = PhpArray::new();
        for (k, v) in self.constants.iter() {
            if !known.contains(k.as_slice()) {
                user.insert(Key::from_bytes(k), v.clone());
            }
        }
        let mut out = PhpArray::new();
        for (cat, arr) in cats.into_iter().chain(std::iter::once(("user", user))) {
            if categorize {
                if arr.len() > 0 {
                    out.insert(Key::from_bytes(cat.as_bytes()), Zval::Array(Rc::new(arr)));
                }
            } else {
                for (k, v) in arr.iter() {
                    out.insert(k.clone(), v.clone());
                }
            }
        }
        Ok(Zval::Array(Rc::new(out)))
    }

    /// `register_tick_function($callback, ...$args)` / `unregister_tick_function($callback)`: the list lives in
    /// the prelude's `__tick` (which the lowering calls after every statement under `declare(ticks)`).
    pub(in crate::vm) fn ho_tick_function(&mut self, register: bool, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut it = args.into_iter().map(|a| a.deref_clone());
        let Some(cb) = it.next() else {
            let f = if register { "register_tick_function() expects at least 1 argument" } else { "unregister_tick_function() expects exactly 1 argument" };
            return Err(PhpError::ArgumentCountError(format!("{f}, 0 given")));
        };
        let tick = Zval::Str(PhpStr::new(b"__tick".to_vec()));
        if register {
            let mut extra = PhpArray::new();
            for (i, a) in it.enumerate() {
                extra.insert(Key::Int(i as i64), a);
            }
            self.call_callable(tick, vec![Zval::Long(0), cb, Zval::Array(Rc::new(extra))])?;
            Ok(Zval::Bool(true))
        } else {
            self.call_callable(tick, vec![Zval::Long(0), Zval::Null, Zval::Null, cb])?;
            Ok(Zval::Null)
        }
    }
}
