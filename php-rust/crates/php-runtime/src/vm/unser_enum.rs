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

    /// `__unserialize_prefix($s, $offset)`: the value serialized at `$offset`
    /// and the offset after it, `[value, end]`, or false (the SPL
    /// `Serializable::unserialize` formats concatenate several values).
    pub(super) fn ho_unserialize_prefix(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let s = convert::to_zstr_cast(&args.first().map(Zval::deref_clone).unwrap_or(Zval::Null), &mut self.diags);
        let off = convert::to_long_cast(&args.get(1).map(Zval::deref_clone).unwrap_or(Zval::Long(0)), &mut self.diags).max(0) as usize;
        let Some((ser, n)) = s.as_bytes().get(off..).and_then(crate::unserialize::parse_prefix) else { return Ok(Zval::Bool(false)) };
        let v = self.vm_ser_to_zval(ser)?;
        let mut a = PhpArray::new();
        let _ = a.append(v);
        let _ = a.append(Zval::Long((off + n) as i64));
        Ok(Zval::Array(Rc::new(a)))
    }
}
