//! `#[\NoDiscard]` (PHP 8.5): the lowerer prepends a hidden `__nodiscard(args)`
//! call to an attributed body. Zend checks the flag in DO_FCALL when the call's
//! result is unused (`RES_UNUSED`), before the callee runs; here the callee asks
//! whether its caller discards the value — the op after the caller's call op is
//! a bare `Pop` (a `(void)` statement emits `Nop; Pop`, so it stays silent).

use super::*;

impl Vm<'_> {
    pub(super) fn ho_nodiscard(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let top = self.frames.len() - 1;
        let Some(caller) = top.checked_sub(1) else { return Ok(Zval::Null) };
        let (ops, ip) = (&self.frames[caller].func.ops, self.frames[caller].ip);
        // `@f();` closes its silence region between the call and the Pop.
        let after = ops[ip.min(ops.len())..].iter().find(|o| !matches!(o, Op::SuppressEnd));
        if !matches!(after, Some(Op::Pop)) {
            return Ok(Zval::Null);
        }
        // Invoked from inside a builtin (array_map, usort, …): the internal
        // caller uses the result. `call_user_func(_array)` is compiled to a
        // direct call by Zend, so its unused result still warns.
        let builtin = match ops.get(ip.wrapping_sub(1)) {
            Some(Op::CallBuiltin { name, .. } | Op::CallBuiltinSpread { name, .. } | Op::CallHostBuiltin { name, .. }
                | Op::CallHostBuiltinRef { name, .. } | Op::CallHostBuiltinOut { name, .. } | Op::CallHostBuiltinScanf { name, .. }
                | Op::CallBuiltinRef { name, .. } | Op::CallBuiltinRefSpread { name, .. } | Op::CallBuiltinRefCell { name, .. }
                | Op::CallNsBuiltin { name, .. }) => Some(name.clone()),
            _ => None,
        };
        if let Some(name) = builtin {
            let bare = name.rsplit(|&b| b == b'\\').next().unwrap_or(&name).to_ascii_lowercase();
            if bare != b"call_user_func" && bare != b"call_user_func_array" {
                return Ok(Zval::Null);
            }
        }
        let func_name = String::from_utf8_lossy(&self.frames[top].func.name).into_owned();
        let (kind, name) = match self.frames[top].class {
            Some(cid) if !func_name.starts_with('{') => {
                ("method", format!("{}::{}", String::from_utf8_lossy(&self.classes[cid].name), func_name))
            }
            _ => ("function", func_name),
        };
        let mut msg = format!(
            "The return value of {kind} {name}() should either be used or intentionally ignored by casting it as (void)"
        );
        if let Some(Zval::Array(a)) = args.first().map(|a| a.deref_clone()) {
            let m = a.get(&php_types::Key::Int(0)).or_else(|| a.get(&php_types::Key::from_bytes(b"message")));
            if let Some(m) = m.map(|m| m.deref_clone()).filter(|m| !matches!(m, Zval::Null) && !matches!(m, Zval::Str(ref s) if s.is_empty())) {
                msg.push_str(", ");
                msg.push_str(&String::from_utf8_lossy(convert::to_zstr_cast(&m, &mut self.diags).as_bytes()));
            }
        }
        let line = self.cur_line(caller);
        self.flush_diags(line)?;
        // E_USER_WARNING for user code, E_WARNING for prelude (internal) functions.
        let level = if self.frames[top].func.file.as_ref() == b"prelude" { 2 } else { 512 };
        self.raise_diagnostic(level, &msg, line)?;
        Ok(Zval::Null)
    }
}
