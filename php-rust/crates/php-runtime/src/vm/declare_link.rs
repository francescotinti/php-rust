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

    /// (lot 96) The first fetch of a case, `from()` or `tryFrom()` evaluates every case of a backed enum and builds the table of its
    /// values: a value that cannot be had, of the wrong type or used twice is an Error, each time. `cases()` only evaluates.
    pub(in crate::vm) fn enum_checked(&mut self, cid: ClassId, table: bool) -> Result<(), PhpError> {
        let cc: &'m CompiledClass = self.classes[cid];
        let Some(is_str) = cc.enum_str.filter(|_| cc.file.as_ref() != b"prelude") else { return Ok(()) }; // (an enum of the engine has its cases one by one)
        if !self.enum_ok.insert(cid) {
            return Ok(()); // (or being checked: a value that reads another case of its own enum)
        }
        let r = self.enum_check(cc, cid, table.then_some(is_str));
        if r.is_err() || !table {
            self.enum_ok.remove(&cid);
        }
        if table && r.is_err() && self.in_constant_expression() {
            return Ok(()); // (a constant expression takes the case alone)
        }
        r
    }

    /// Whether the running op belongs to a constant's thunk, a property's default, a parameter's default or is the value of a `const`.
    fn in_constant_expression(&self) -> bool {
        let Some(top) = self.frames.len().checked_sub(1) else { return false };
        let f = &self.frames[top];
        let before = f.func.ops.get(..f.ip).unwrap_or_default();
        self.const_frame(top)
            || matches!(f.func.ops.get(f.ip), Some(Op::DefineConst { .. }))
            || before.iter().rev().find_map(|o| if let Op::FillDefault { skip, .. } = o { Some(*skip as usize >= f.ip) } else { None }).unwrap_or(false)
    }

    fn enum_check(&mut self, cc: &'m CompiledClass, cid: ClassId, table: Option<bool>) -> Result<(), PhpError> {
        let mut seen: Vec<Zval> = Vec::new();
        for (i, c) in cc.enum_cases.iter().enumerate() {
            let case = self.enum_case(cid, i as u32);
            let value = case.borrow().props.get(b"value").cloned();
            seen.push(match (value, &c.thunk) {
                (Some(v), _) => v,
                (None, Some(thunk)) => self.run_value_thunk(thunk, Some(cid))?,
                (None, None) => return Ok(()),
            });
        }
        let Some(is_str) = table else { return Ok(()) };
        for (i, v) in seen.iter().enumerate() {
            if matches!(v, Zval::Str(_)) != is_str {
                let want = if is_str { "string" } else { "int" };
                return Err(PhpError::TypeError(format!("Enum case type {} does not match enum backing type {want}", v.type_name_for_error())));
            }
            if let Some(j) = seen[..i].iter().position(|o| ops::identical(o, v)) {
                let n = |k: usize| String::from_utf8_lossy(&cc.enum_cases[k].name).into_owned();
                return Err(PhpError::Error(format!("Duplicate value in enum {} for cases {} and {}", String::from_utf8_lossy(&cc.name), n(j), n(i))));
            }
        }
        Ok(())
    }

    /// A backed case whose value is a constant expression that does not fold (`1 << 2`, `Other::Case->value`): the
    /// singleton is already interned — a value that reads its own case finds it, without its value — and the thunk
    /// runs once. A thunk that throws leaves the case without a value: [`Self::enum_checked`] says so to who fetches it.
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
