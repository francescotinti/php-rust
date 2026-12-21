//! S-195 lot 23 — `unserialize()` of an enum case (`E:<len>:"<Class>:<Case>";`, ext/standard/var_unserializer.re).
//! The case singleton is fetched by name; a record that names no case fails the whole call, with Zend's warning and
//! the offset it reports (the start of the record when the class is at fault, its end when the case is).

use super::super::*;

impl<'m> Vm<'m> {
    pub(in crate::vm) fn unser_enum(&mut self, name: &[u8], start: usize, end: usize) -> Result<Zval, PhpError> {
        if self.unser_fail.is_some() {
            return Ok(Zval::Null);
        }
        let shown = |b: &[u8]| String::from_utf8_lossy(b).into_owned();
        let fail = |vm: &mut Self, at: usize, msg: String| {
            vm.diags.push(Diag::Warning(format!("unserialize(): {msg}")));
            vm.unser_fail = Some(at);
            Ok(Zval::Null)
        };
        let Some(p) = name.iter().position(|b| *b == b':') else {
            return fail(self, start, format!("Invalid enum name '{}' (missing colon)", shown(name)));
        };
        let (cls, case) = (&name[..p], &name[p + 1..]);
        let _ = self.resolve_class_autoload(&cls.to_vec());
        let Some(cid) = self.class_index.get(LcKey::new(cls).as_slice()).copied() else {
            return fail(self, start, format!("Class '{}' not found", shown(cls)));
        };
        if self.classes[cid].instantiable != crate::bytecode::Instantiable::Enum {
            return fail(self, start, format!("Class '{}' is not an enum", shown(cls)));
        }
        match self.enum_case_idx(cid, case) {
            Some(ci) => Ok(Zval::Object(self.enum_case(cid, ci as u32))),
            None if find_const_runtime(&self.classes, cid, case).is_some() => {
                fail(self, end, format!("{}::{} is not an enum case", shown(cls), shown(case)))
            }
            None => fail(self, end, format!("Undefined constant {}::{}", shown(cls), shown(case))),
        }
    }
}
