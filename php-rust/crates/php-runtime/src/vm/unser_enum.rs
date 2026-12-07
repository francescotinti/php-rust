//! `unserialize()` of an enum case record `E:<len>:"Class:Case";` (split out of
//! vm/mod.rs's `vm_ser_to_zval_slot`): the case singleton, autoloading the enum;
//! a bad record warns like var_unserializer.re and fails the whole call.
use super::*;

impl<'m> Vm<'m> {
    pub(super) fn unser_enum(&mut self, spec: &[u8], slot: i64, ctx: &mut UnserCtx) -> Result<Zval, PhpError> {
        // `E:"Class:Case"`: the case singleton (autoloading the enum).
        let Some(p) = spec.iter().position(|&b| b == b':') else {
            let m = format!("unserialize(): Invalid enum name '{}' (missing colon)", String::from_utf8_lossy(spec));
            self.diags.push(Diag::Warning(m));
            ctx.failed = true;
            return Ok(Zval::Bool(false));
        };
        let (cls, case) = (&spec[..p], &spec[p + 1..]);
        let lower = cls.to_ascii_lowercase();
        if !self.class_index.contains_key(lower.as_slice()) {
            self.try_autoload(cls, &lower, None)?;
        }
        let name = String::from_utf8_lossy(cls).into_owned();
        let found = self.class_index.get(lower.as_slice()).copied();
        let msg = match found {
            None => format!("unserialize(): Class '{name}' not found"),
            Some(cid) => match self.enum_case_idx(cid, case) {
                Some(ci) => {
                    let o = Zval::Object(self.enum_case(cid, ci as u32));
                    ctx.objs.insert(slot, o.clone());
                    return Ok(o);
                }
                None if self.classes[cid].enum_cases.is_empty() => format!("unserialize(): Class '{name}' is not an enum"),
                None => format!("unserialize(): Undefined constant {name}::{}", String::from_utf8_lossy(case)),
            },
        };
        self.diags.push(Diag::Warning(msg));
        ctx.failed = true;
        Ok(Zval::Bool(false))
    }
}
