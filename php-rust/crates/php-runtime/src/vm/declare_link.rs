//! S-195 lot 51 — what Zend's linker says when a class declaration EXECUTES (a class bound at its statement, not when
//! the unit is compiled): the `Serializable` deprecation at the class's line, and its enum rule as a Fatal — not an
//! exception a `catch` could take.

use super::*;

impl<'m> Vm<'m> {
    /// A class lowered against a supertype of its own unit that is itself bound at its statement: when this one
    /// executes first, Zend finds no such class (BUG(port): it would autoload it; here the file's own one is known).
    pub(in crate::vm) fn declare_supers(&self, cid: ClassId) -> Result<(), PhpError> {
        let cc = self.classes[cid];
        for &s in cc.parent.iter().chain(&cc.interfaces) {
            let sc = self.classes[s];
            if self.class_index.get(&sc.name.to_ascii_lowercase()[..]) != Some(&s) {
                let word = if matches!(sc.instantiable, Instantiable::Interface) { "Interface" } else { "Class" };
                return Err(PhpError::Error(format!("{word} \"{}\" not found", String::from_utf8_lossy(&sc.name))));
            }
        }
        Ok(())
    }

    pub(in crate::vm) fn declare_link(&mut self, cid: ClassId) -> Result<(), PhpError> {
        let verdict = self.serializable_link_check(cid);
        let (line, file) = (self.classes[cid].line, self.classes[cid].file.clone());
        self.flush_diags(line)?;
        match verdict {
            Err(PhpError::Error(msg)) => Err(PhpError::FatalAt { msg, file, line, trace: String::from_utf8_lossy(&self.capture_trace().1).into_owned() }),
            other => other,
        }
    }

    /// A backed case whose value is a constant expression that does not fold (`1 << 2`, `Other::Case->value`): the
    /// singleton is already interned — a value that reads its own case finds it, without its value — and the thunk
    /// runs once. BUG(port): a thunk that throws leaves the case without a value; Zend's type and duplicate-value
    /// Fatals for computed values are not modelled.
    pub(in crate::vm) fn enum_case_computed(&mut self, class: ClassId, case: u32, obj: &Rc<RefCell<Object>>) {
        let cc: &'m CompiledClass = self.classes[class];
        let Some(thunk) = cc.enum_cases[case as usize].thunk.as_ref() else { return };
        if let Ok(v) = self.run_value_thunk(thunk, Some(class)) {
            let mut o = obj.borrow_mut();
            o.props.set(b"value", v);
            o.info = Rc::new(ObjectInfo::enum_case(vec![(Box::from(&b"name"[..]), PropVis::Public), (Box::from(&b"value"[..]), PropVis::Public)]));
        }
    }
}
