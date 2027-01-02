//! (lot 99) The ini directive `disable_functions`: the internal functions it names do not exist for the script.
//!
//! The list is read once, before the main unit is lowered ([`set`]). A call written in the script to a disabled name is
//! marked while it is lowered ([`mark`]), so that no compiled form of a builtin takes it: it is a call to an unknown
//! function, which a user function of that name may still answer at run time. The engine's own PHP code (the prelude)
//! keeps its builtins. With an empty list nothing is marked and every name resolves as before.

use std::cell::{Cell, RefCell};

thread_local! {
    static ANY: Cell<bool> = const { Cell::new(false) };
    static NAMES: RefCell<Vec<Vec<u8>>> = const { RefCell::new(Vec::new()) };
}

/// The list of this run: the last `disable_functions` given, split at commas and spaces like Zend. Zend looks the names
/// up as written in its table of lower-case names, so `STRLEN` disables nothing. `exit` and `die` cannot be disabled
/// (the warning is the VM's, when it applies the INI).
pub(crate) fn set(ini: &[(Vec<u8>, Vec<u8>)]) {
    let list = ini.iter().rev().find(|(k, _)| k == b"disable_functions").map_or(&b""[..], |(_, v)| &v[..]);
    let names: Vec<Vec<u8>> = list
        .split(|&c| c == b',' || c == b' ')
        .filter(|n| !n.is_empty() && *n != b"exit" && *n != b"die" && !n.iter().any(u8::is_ascii_uppercase))
        .map(<[u8]>::to_vec)
        .collect();
    ANY.with(|a| a.set(!names.is_empty()));
    NAMES.with(|n| *n.borrow_mut() = names);
}

/// Is the internal function `name` (any case, a leading `\` ignored) disabled?
#[inline]
pub(crate) fn is(name: &[u8]) -> bool {
    ANY.with(|a| a.get()) && listed(name)
}

#[cold]
#[inline(never)]
fn listed(name: &[u8]) -> bool {
    let name = name.strip_prefix(b"\\").unwrap_or(name);
    NAMES.with(|n| n.borrow().iter().any(|d| d.eq_ignore_ascii_case(name)))
}

/// Is this function of a unit an internal one (written in the prelude) that is disabled?
#[inline]
pub(crate) fn gone(file: &[u8], name: &[u8]) -> bool {
    is(name) && file == b"prelude"
}

/// May the engine's own code bind `file`'s function `name`? Not a user function that took a disabled name.
pub(crate) fn hijacks(file: &[u8], name: &[u8]) -> bool {
    is(name) && file != b"prelude"
}

/// The name and the global fallback of a call written in `file`. A disabled name gets a leading `\`, which no builtin
/// has and every run-time lookup strips; in the prelude it names the builtin directly, without the namespaced lookup.
#[allow(clippy::type_complexity)]
pub(crate) fn mark(call: (Box<[u8]>, Option<Box<[u8]>>), file: &[u8]) -> (Box<[u8]>, Option<Box<[u8]>>) {
    if !is(call.1.as_deref().unwrap_or(&call.0)) {
        return call;
    }
    let marked = |n: &[u8]| -> Box<[u8]> { [b"\\", n].concat().into() };
    match call {
        (_, Some(global)) if file == b"prelude" => (global, None),
        (name, None) if file == b"prelude" => (name, None),
        (name, Some(global)) => (name, Some(marked(&global))),
        (name, None) => (marked(&name), None),
    }
}
