//! S-195 lot 60 — class constants read while they are being evaluated, and the text of an undefined one.

use super::*;

impl<'m> Vm<'m> {
    /// A frame that evaluates a constant expression (a constant's thunk, a default): no declaration line.
    pub(in crate::vm) fn const_frame(&self, i: usize) -> bool {
        let f = &self.frames[i];
        f.func.line == 0 && f.class.is_some() && f.func.n_params == 0
    }

    /// `class A { const X = self::Y; const Y = self::X; }`: the constant about to be evaluated is already being
    /// evaluated further down (`named`: the reference spells the class, `A::X`, where `self::X` is the other form). As in Zend the one read by CODE is not marked — only those reached from another
    /// constant expression — so `echo A::X` names `self::Y`.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn const_cycle(&self, class: ClassId, idx: usize, top: usize, named: bool) -> Result<(), PhpError> {
        if !self.const_frame(top) {
            return Ok(());
        }
        let thunk: *const Func = &self.classes[class].consts[idx].func;
        let mut i = top;
        // (the lowest frame of the run is the one code entered: not marked)
        while i > 0 && self.const_frame(i - 1) {
            if std::ptr::eq(self.frames[i].func as *const Func, thunk) {
                let c = &self.classes[class];
                let scope = if !named && self.frames[top].class == Some(class) { "self".to_string() } else { String::from_utf8_lossy(&c.name).into_owned() };
                return Err(PhpError::Error(format!("Cannot declare self-referencing constant {scope}::{}", String::from_utf8_lossy(&c.consts[idx].name))));
            }
            i -= 1;
        }
        Ok(())
    }

    /// The hidden `__ret_typed` (compile/ret_ref_typed): what a `function &f(): T` returns is judged by `T`; a
    /// reference is converted in place, as Zend converts the variable it points to.
    pub(in crate::vm) fn ho_ret_typed(&mut self, mut args: Vec<Zval>) -> Result<Zval, PhpError> {
        let v = args.pop().unwrap_or(Zval::Null);
        let top = self.frames.len() - 1;
        let func = self.frames[top].func;
        let Some(hint) = func.ret_hint.as_ref() else { return Ok(v) };
        let strict = self.frames[top].module.strict;
        match self.coerce_or_check_hint(v.deref_clone(), hint, strict) {
            Ok(c) => match &v {
                Zval::Ref(cell) => { *cell.borrow_mut() = c; Ok(v) }
                _ => Ok(c),
            },
            Err(given) => { let e = self.return_type_error(func, hint, &given); Err(self.thrown_for_return(e)) } // (lot 99)
        }
    }

    /// (lot 61) The hidden `__class_val`: the class operand of `$c::$m()` is judged before the method name is read
    /// (Zend fetches the class first: an undefined `$m` never speaks when `$c` is not a class).
    pub(in crate::vm) fn ho_class_val(&self, args: &[Zval]) -> Result<Zval, PhpError> {
        match args.first().map(|v| v.deref_clone()) {
            Some(Zval::Null | Zval::Undef | Zval::Bool(_) | Zval::Long(_) | Zval::Double(_) | Zval::Array(_)) | None => Err(PhpError::Error("Class name must be a valid object or a string".to_string())),
            _ => Ok(Zval::Null),
        }
    }

    /// The hidden `__tmp_args` (compile/ret_ref_typed): the callee on the stack takes by reference one of the
    /// positions of `mask`, where the call sends an offset or a property of a temporary.
    pub(in crate::vm) fn ho_tmp_args(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let top = self.frames.len() - 1;
        let mask = match args.first() { Some(Zval::Long(m)) => *m, _ => 0 };
        let callee = self.frames[top].stack.last().map(Zval::deref_clone);
        let f = match &callee {
            Some(Zval::Closure(c)) => self.closure_func_mod(c).map(|p| p.0),
            Some(Zval::Str(s)) => self.user_function_with_mod(s.as_bytes()).map(|p| p.0),
            _ => None,
        };
        let Some(f) = f else { return Ok(Zval::Null) };
        if f.param_by_ref.iter().take(62).enumerate().any(|(i, &r)| r && mask >> i & 1 == 1) {
            return Err(PhpError::Error("Cannot use temporary expression in write context".to_string()));
        }
        // (lot 67) The second mask: the positions that send a plain value. SEND_VAL_EX refuses one the callee takes by
        // reference. A first-class callable is left alone: it may stand for `__call` over a method it cannot reach.
        let vals = match args.get(1) { Some(Zval::Long(m)) => *m, _ => 0 };
        if vals == 0 || (vals >> 62 & 1 == 0 && matches!(&callee, Some(Zval::Closure(c)) if c.named.is_some())) { return Ok(Zval::Null); }
        if let Some(i) = f.param_by_ref.iter().take(62).enumerate().position(|(i, &r)| r && vals >> i & 1 == 1) {
            let pname = f.param_names.get(i).map(|n| String::from_utf8_lossy(n).into_owned()).unwrap_or_default();
            let shown = match &callee { Some(Zval::Closure(c)) if c.named.is_some() => c.named.as_ref().map(|n| n.as_bytes().to_vec()).unwrap_or_default(), _ => f.name.to_vec() };
            return Err(PhpError::Error(format!("{}(): Argument #{} (${pname}) could not be passed by reference", String::from_utf8_lossy(&shown), i + 1)));
        }
        Ok(Zval::Null)
    }

    /// The text of an `Op::Fatal`: an undefined class constant (compile/undef_const) is named as written inside a
    /// constant expression and by its class in code.
    #[cold]
    pub(in crate::vm) fn fatal_text(&self, top: usize, msg: String) -> String {
        let Some(rest) = msg.strip_prefix('\u{3}') else { return msg };
        let mut parts = rest.splitn(3, '\u{3}');
        let (spelled, cname, name) = (parts.next().unwrap_or(""), parts.next().unwrap_or(""), parts.next().unwrap_or(""));
        format!("Undefined constant {}::{name}", if self.const_frame(top) { spelled } else { cname })
    }
}
