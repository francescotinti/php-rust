//! S-195 lot 19 — get_resources() and get_extension_funcs().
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
    super::alias_reset(); // (the same moment: a run starts)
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

    /// The functions of an extension, from the list of PHP 8.5.7 (`extension_funcs.tsv`), kept where we define them;
    /// `false` for an extension that has none here. "zend" is the core, as in Zend.
    pub(in crate::vm) fn ho_get_extension_funcs(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(a0) = args.first() else {
            return Err(PhpError::ArgumentCountError("get_extension_funcs() expects exactly 1 argument, 0 given".to_string()));
        };
        let mut ext = convert::to_zstr_cast(&a0.deref_clone(), &mut self.diags).as_bytes().to_ascii_lowercase();
        if ext == b"zend" {
            ext = b"core".to_vec();
        }
        let mut out = PhpArray::new();
        for line in include_str!("extension_funcs.tsv").lines() {
            let Some((e, f)) = line.split_once('\t') else { continue };
            if e.as_bytes() == &ext[..] && self.is_name_callable(f.as_bytes()) {
                let _ = out.append(Zval::Str(PhpStr::new(f.as_bytes().to_vec())));
            }
        }
        Ok(if out.is_empty() { Zval::Bool(false) } else { Zval::Array(Rc::new(out)) })
    }

    /// (S-195 lot 77) `__reflect_ext(kind, key)`: what PHP 8.5.7 says of its extensions (`extension_meta.tsv`, taken from
    /// the oracle). `"c"` / `"i"`: the class / ini names of extension `key`; `"d"`: its dependencies (name => kind);
    /// `"C"` / `"f"`: the extension that owns class / function `key`, or `false`.
    pub(in crate::vm) fn ho_reflect_ext(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let kind = args.first().map(|a| convert::to_zstr_cast(&a.deref_clone(), &mut self.diags).as_bytes().to_vec()).unwrap_or_default();
        let key = args.get(1).map(|a| convert::to_zstr_cast(&a.deref_clone(), &mut self.diags).as_bytes().to_vec()).unwrap_or_default();
        let text = |s: &str| Zval::Str(PhpStr::new(s.as_bytes().to_vec()));
        if kind == b"f" {
            for line in include_str!("extension_funcs.tsv").lines() {
                if let Some((e, f)) = line.split_once('\t') {
                    if f.as_bytes().eq_ignore_ascii_case(&key) {
                        return Ok(text(e));
                    }
                }
            }
            return Ok(Zval::Bool(false));
        }
        let mut out = PhpArray::new();
        for line in include_str!("extension_meta.tsv").lines() {
            let mut p = line.split('\t');
            let (Some(t), Some(e), Some(n)) = (p.next(), p.next(), p.next()) else { continue };
            if kind == b"C" {
                if t == "c" && n.as_bytes().eq_ignore_ascii_case(&key) {
                    return Ok(text(e));
                }
            } else if t.as_bytes() == &kind[..] && e.as_bytes().eq_ignore_ascii_case(&key) {
                match p.next() {
                    Some(v) => {
                        out.insert(Key::Str(PhpStr::new(n.as_bytes().to_vec())), text(v));
                    }
                    None => {
                        let _ = out.append(text(n));
                    }
                }
            }
        }
        Ok(if kind == b"C" { Zval::Bool(false) } else { Zval::Array(Rc::new(out)) })
    }

    /// (S-195 lot 77) Too few arguments to a method of an internal class (ours live in the prelude): the text of
    /// zend_wrong_parameters_count_error, not the one of a user function.
    pub(in crate::vm) fn internal_arity(name: &str, exactly: bool, required: usize, argc: usize) -> String {
        format!("{name}() expects {} {required} argument{}, {argc} given", if exactly { "exactly" } else { "at least" }, if required == 1 { "" } else { "s" })
    }
}
