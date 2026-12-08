//! S-195 — a builtin called with named arguments the compile-time table (`builtin_param_names`) cannot reorder.
use super::*;

impl<'a> super::FnCompiler<'a> {
    /// Any builtin of the stub table is laid out by the VM (`vm/zpp`: names to positions, gaps filled with the
    /// declared defaults): the arguments travel as one unpacked array, names as its string keys.
    pub(super) fn builtin_named_at_run_time(&mut self, bname: &[u8], args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        if !crate::vm::can_layout(bname, &named.iter().map(|(n, _)| &n[..]).collect::<Vec<_>>()) {
            return Err(CompileError::Unsupported("builtin call with named arguments".into()));
        }
        self.build_args_array_named(args, named)?;
        self.emit(Op::CallBuiltinSpread { name: bname.to_ascii_lowercase().into(), spreads: vec![true].into() });
        Ok(())
    }
}
