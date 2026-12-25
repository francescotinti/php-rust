//! S-195 lot 49 — `Closure` and `Generator` as the introspection builtins see them. Their values are not objects of
//! a compiled class here, so `is_a`, `is_subclass_of`, `method_exists` and `get_class_methods` answered as for an
//! unknown class (`is_a($f, 'Closure')` was false). The answers are Zend's; calling `[$closure, 'bindTo']` as a
//! callback is not covered here.

use super::*;

const CLOSURE_METHODS: [&str; 5] = ["bind", "bindTo", "call", "fromCallable", "getCurrent"];
const GENERATOR_METHODS: [&str; 9] = ["rewind", "valid", "current", "key", "next", "send", "throw", "getReturn", "__debugInfo"];

/// `Some(true)`: a closure (or the name `Closure`); `Some(false)`: a generator (or the name `Generator`).
fn engine_class(v: &Zval, names: bool) -> Option<bool> {
    match v {
        Zval::Closure(_) => Some(true),
        Zval::Generator(_) => Some(false),
        Zval::Str(s) if names => {
            let n = s.as_bytes();
            let n = n.strip_prefix(b"\\").unwrap_or(n);
            if n.eq_ignore_ascii_case(b"closure") {
                Some(true)
            } else if n.eq_ignore_ascii_case(b"generator") {
                Some(false)
            } else {
                None
            }
        }
        _ => None,
    }
}

/// `is_a` / `is_subclass_of` on a closure or a generator (or on their class names, where a string is allowed);
/// `None`: another subject.
pub(in crate::vm) fn is_a(subject: &Zval, target: &Zval, allow_string: bool, allow_self: bool) -> Option<bool> {
    let closure = engine_class(subject, allow_string)?;
    let Zval::Str(t) = target else { return Some(false) };
    let t = t.as_bytes();
    let t = t.strip_prefix(b"\\").unwrap_or(t);
    let own: &[u8] = if closure { b"closure" } else { b"generator" };
    Some(if t.eq_ignore_ascii_case(own) { allow_self } else { !closure && (t.eq_ignore_ascii_case(b"iterator") || t.eq_ignore_ascii_case(b"traversable")) })
}

/// `method_exists` on a closure or a generator, or on their class names; `None`: another subject.
pub(in crate::vm) fn method_exists(subject: &Zval, m: &[u8]) -> Option<bool> {
    let closure = engine_class(subject, true)?;
    Some(if closure {
        CLOSURE_METHODS.iter().chain(&["__invoke", "__construct"]).any(|k| m.eq_ignore_ascii_case(k.as_bytes()))
    } else {
        GENERATOR_METHODS.iter().any(|k| m.eq_ignore_ascii_case(k.as_bytes()))
    })
}

/// `get_class_methods` on a closure or a generator, or on their class names; `None`: another subject.
pub(in crate::vm) fn class_methods(subject: &Zval) -> Option<Zval> {
    let closure = engine_class(subject, true)?;
    let mut arr = php_types::PhpArray::new();
    let names: &[&str] = if closure { &CLOSURE_METHODS } else { &GENERATOR_METHODS };
    for n in names {
        let _ = arr.append(Zval::Str(PhpStr::new(n.as_bytes().to_vec())));
    }
    Some(Zval::Array(Rc::new(arr)))
}
