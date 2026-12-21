//! S-195 lot 23 — ext/zend_test: the test-only extension of php-src (`ext/zend_test/test.stub.php`), as one more
//! unit of the prelude. It is hoisted only when [`crate::ZEND_TEST`] is set, so an ordinary program never sees its
//! classes (`_ZendTestClass`, the `ZendTest*Enum` family, ...) nor its functions.

use super::super::*;
use std::sync::atomic::Ordering;

const SRC: &[u8] = include_bytes!("prelude_zend_test.php");

thread_local! {
    /// The traits of the unit (`_ZendTestTrait`): a trait never enters the class table, so the main unit declares them.
    static TRAITS: std::cell::RefCell<Vec<(Vec<u8>, LoweredTrait)>> = const { std::cell::RefCell::new(Vec::new()) };
}

/// The main unit (nothing seeded) takes the traits of the extension as its own: they reach the run-time trait table
/// with it, and every later unit is seeded from there.
pub(in crate::lower) fn seed_traits(low: &mut Lowerer<'_>) {
    if enabled() && low.seed_class_len == 0 {
        TRAITS.with(|t| low.traits.extend(t.borrow().iter().cloned()));
    }
}

pub(in crate::lower) fn enabled() -> bool {
    crate::ZEND_TEST.load(Ordering::Relaxed)
}

/// Hoist the unit into the prelude being lowered (classes, then functions), when the extension is asked for.
pub(in crate::lower) fn hoist(low: &mut Lowerer<'_>, arena: &Bump) {
    if !enabled() {
        return;
    }
    let file = File::ephemeral(Cow::Borrowed(b"prelude".as_slice()), Cow::Borrowed(SRC));
    let program = parse_file(arena, &file);
    assert!(!program.has_errors(), "zend_test prelude failed to parse: {:?}", program.errors);
    low.for_blocks(program.statements.as_slice(), |lo, body| lo.lower_traits(body)).expect("zend_test prelude traits must lower");
    let traits = low.traits.drain().map(|(k, mut t)| (k, { t.external = true; t })).collect();
    TRAITS.with(|t| *t.borrow_mut() = traits);
    low.hoist_classes(program.statements.as_slice()).expect("zend_test prelude classes must lower");
    for s in program.statements.as_slice() {
        if let Statement::Function(func) = s {
            low.hoist_function(func).expect("zend_test prelude function must lower");
        }
    }
}
