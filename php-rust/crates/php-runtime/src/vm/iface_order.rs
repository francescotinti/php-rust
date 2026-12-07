//! Zend's interface-table order (zend_inheritance.c), which `class_implements()`
//! and `ReflectionClass::getInterfaceNames()` expose: the parent's interfaces
//! first, then the class's declared ones, then — per declared interface, in
//! order — that interface's own table walked backwards, skipping duplicates
//! (oracle-derived: `interface L extends K` with K = [C, B, A] gives K,A,B,C).
//! A class declaring `__toString` itself declares `Stringable` last; a class
//! declaring no interface takes its parent's table REVERSED (oracle: A = [I,
//! Stringable], `B extends A` = [Stringable, I], `C extends B` = [I, Stringable]).

use super::{ClassId, Vm};

impl Vm<'_> {
    pub(super) fn zend_iface_order(&self, c: ClassId) -> Vec<ClassId> {
        let mut out = match self.classes[c].parent {
            Some(p) => self.zend_iface_order(p),
            None => Vec::new(),
        };
        let mut declared = self.classes[c].interfaces.to_vec();
        if let Some(sid) = self.stringable_id {
            let own = super::resolve_method_runtime(&self.classes, c, b"__toString").is_some_and(|(d, _)| d == c);
            if own && !declared.contains(&sid) {
                declared.push(sid);
            }
        }
        if declared.is_empty() {
            out.reverse();
            return out;
        }
        for &d in declared.iter() {
            if !out.contains(&d) {
                out.push(d);
            }
        }
        for &d in declared.iter() {
            for x in self.zend_iface_order(d).into_iter().rev() {
                if !out.contains(&x) {
                    out.push(x);
                }
            }
        }
        out
    }
}
