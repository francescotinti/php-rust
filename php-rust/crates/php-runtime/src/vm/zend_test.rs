//! S-195 lot 23 — ext/zend_test at run time: the global constants of the extension (`test.stub.php`), declared at
//! startup when [`crate::ZEND_TEST`] is set. Its classes and functions are a unit of the prelude (`lower/zend_test.rs`).

use super::super::*;
use std::sync::atomic::Ordering;

/// The notice a read of one of the deprecated constants raises: error level and text.
pub(in crate::vm) fn const_note(name: &[u8]) -> Option<(i64, &'static str)> {
    if !crate::ZEND_TEST.load(Ordering::Relaxed) {
        return None;
    }
    match name {
        b"ZEND_TEST_DEPRECATED" => Some((8192, "Constant ZEND_TEST_DEPRECATED is deprecated")),
        b"ZEND_TEST_ATTRIBUTED_CONSTANT" => {
            Some((16384, "Constant ZEND_TEST_ATTRIBUTED_CONSTANT is deprecated since version 1.5, use something else"))
        }
        _ => None,
    }
}

impl<'m> Vm<'m> {
    pub(in crate::vm) fn zend_test_startup(&mut self) {
        if !crate::ZEND_TEST.load(Ordering::Relaxed) {
            return;
        }
        let consts: [(&[u8], Zval); 3] = [
            (b"ZEND_TEST_DEPRECATED", Zval::Long(42)),
            (b"ZEND_CONSTANT_A", Zval::Str(PhpStr::new(b"global".to_vec()))),
            (b"ZEND_TEST_ATTRIBUTED_CONSTANT", Zval::Long(42)),
        ];
        for (k, v) in consts {
            self.constants.entry(k.to_vec()).or_insert(v);
        }
        // A key no constant can have: it arms the read hook ([`Vm::global_const_deprecated`]) for the two above.
        if let Some(m) = self.frames.first().map(|f| f.module) {
            self.dep_consts.insert(b"\0zend_test".to_vec(), m);
        }
    }
}
