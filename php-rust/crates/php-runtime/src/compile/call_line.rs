//! S-195 lot 35 — the line of a call.
//!
//! Zend reports a call (a frame of a backtrace, the line of what the callee raises on its behalf) at the line of
//! what names it: the function name, the method name of `->m()` / `::m()`, the class of `new C`, the opening
//! parenthesis of a dynamic callee. The lowering puts that line on the expression; here every op the call emits
//! AFTER its last operand (the call op itself and what follows it) takes it, instead of the line of the last
//! argument compiled. The operands keep their own lines. Only a call of plain positional arguments: see below.
//!
//! The functions Zend compiles to an opcode of their own (`strlen`, `count`, the `is_*` family, …) are not calls
//! there: what they raise stays at the line of their operand.

use super::*;

/// zend_try_compile_special_func: the names that become an opcode when the argument count fits.
const SPECIAL: &[&[u8]] = &[
    b"strlen", b"is_null", b"is_bool", b"is_long", b"is_int", b"is_integer", b"is_float", b"is_double", b"is_string", b"is_array",
    b"is_object", b"is_resource", b"is_scalar", b"boolval", b"intval", b"floatval", b"doubleval", b"strval", b"defined", b"chr", b"ord",
    b"call_user_func_array", b"call_user_func", b"in_array", b"count", b"sizeof", b"get_class", b"get_called_class", b"gettype",
    b"func_num_args", b"func_get_args", b"array_slice", b"array_key_exists", b"sprintf", b"printf",
];

fn on_call_line(k: &ExprKind) -> bool {
    // What Zend raises while SENDING the arguments (an unknown or repeated named parameter, "Argument #N not
    // passed", a value that cannot be unpacked) sits at the line of the operand, and here the call op binds as well:
    // a call with named arguments or a spread keeps the line of its last operand, as before.
    let plain = |args: &[Expr], named: &[(Box<[u8]>, Expr)]| named.is_empty() && !args.iter().any(|a| matches!(a.kind, ExprKind::Spread(_)));
    match k {
        ExprKind::Call { name, fallback, args, named } => {
            let n = fallback.as_deref().unwrap_or(name);
            plain(args, named) && !n.starts_with(b"__") && !SPECIAL.iter().any(|s| n.eq_ignore_ascii_case(s))
        }
        ExprKind::MethodCall { args, named, .. } | ExprKind::MethodCallDyn { args, named, .. } | ExprKind::StaticCall { args, named, .. } | ExprKind::StaticCallDyn { args, named, .. } | ExprKind::New { args, named, .. } => plain(args, named),
        ExprKind::CallDynamic { args, .. } => plain(args, &[]),
        _ => false,
    }
}

impl super::FnCompiler<'_> {
    pub(super) fn expr(&mut self, e: &Expr) -> R<()> {
        let start = self.ops.len();
        self.expr_body(e)?;
        if on_call_line(&e.kind) {
            let from = self.expr_end.max(start).min(self.ops.len());
            for l in &mut self.lines[from..] { *l = e.line; }
        }
        self.expr_end = self.ops.len();
        Ok(())
    }
}
