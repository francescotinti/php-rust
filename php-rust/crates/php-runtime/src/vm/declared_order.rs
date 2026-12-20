//! S-195 — `get_declared_classes()` / `get_declared_interfaces()`: the list is CHRONOLOGICAL, aliases included.
//! Zend keeps one ordered class table: a `class_alias()` name sits where it was created, lower-cased, and a class
//! declared later comes after it. PHPUnit 9.6 finds the classes of a test file with
//! `array_slice(get_declared_classes(), $pointer)`: an alias listed after the later declarations hides them all
//! (S-195 lot 10 listed the aliases at the end: WordPress's phpunit found no test).

use super::*;
use std::cell::RefCell;

thread_local! {
    /// For each `class_alias()` of this run, in order: how many classes the table held when it was created.
    static ALIAS_AT: RefCell<Vec<usize>> = const { RefCell::new(Vec::new()) };
}

pub(in crate::vm) fn alias_at(classes: usize) {
    ALIAS_AT.with(|a| a.borrow_mut().push(classes));
}

pub(in crate::vm) fn alias_reset() {
    ALIAS_AT.with(|a| a.borrow_mut().clear());
}

impl<'m> Vm<'m> {
    /// `which` 0 / 1 = classes / interfaces: every REGISTERED entry of that kind — prelude first, then user and
    /// included units in declaration order, each alias at its place. A compiled-but-not-executed conditional class
    /// is NOT listed (its `Op::DeclareClass` never ran): listing it made doctrine/persistence's
    /// ColocatedMappingDriver reflect Composer\BinProxyWrapper — declared only on PHP < 8 — and die.
    pub(in crate::vm) fn ho_get_declared(&mut self, which: i64) -> Result<Zval, PhpError> {
        let (mut arr, mut lb, mut lh) = (PhpArray::new(), [0u8; 128], Vec::new()); // S-194 N1/N3: one lowercase buffer for the whole pass
        let at: Vec<usize> = ALIAS_AT.with(|a| a.borrow().clone());
        let mut next = 0; // the next alias to list
        let total = self.classes.len();
        for i in 0..=total {
            while next < self.seed_aliases.len() && (i == total || at.get(next).is_some_and(|&p| p <= i)) {
                let (alias, orig) = &self.seed_aliases[next];
                let kind = self.class_index.get(&orig.to_ascii_lowercase()[..]).map(|&c| matches!(self.classes[c].instantiable, crate::bytecode::Instantiable::Interface));
                if kind == Some(which == 1) {
                    let _ = arr.append(Zval::Str(PhpStr::new(alias.to_ascii_lowercase())));
                }
                next += 1;
            }
            let Some(c) = self.classes.get(i) else { break };
            let is_iface = matches!(c.instantiable, crate::bytecode::Instantiable::Interface);
            if (which == 1) == is_iface && self.class_index.contains_key(super::oop::lc_name(&c.name, &mut lb, &mut lh)) {
                let _ = arr.append(Zval::Str(PhpStr::new(c.name.to_vec())));
            }
        }
        Ok(Zval::Array(Rc::new(arr)))
    }
}
