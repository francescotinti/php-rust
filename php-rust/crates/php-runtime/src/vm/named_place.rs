//! S-195 p.84 — deferred place arguments (`Zval::ArgPlace`) on a call bound by NAME at run time.
//!
//! The callee of `$f(x: $v)`, `$obj->m($v, b: 1)`, `f(x: $v)` towards another unit is only known at the call: a
//! variable or a place written as an argument travels as a deferred place (as on any dynamic call) and is settled
//! here, once the callee is known — a by-reference parameter aliases it, a by-value one reads it (and warns on an
//! undefined variable), exactly Zend's SEND_VAR_EX.

use super::*;

type NamedArgs = Vec<(Box<[u8]>, Zval)>;

fn is_place(z: &Zval) -> bool {
    matches!(z, Zval::ArgPlace(_))
}

impl<'m> Vm<'m> {
    /// Settles the places against `callee`: positional ones by position, named ones by the parameter they name
    /// (an unknown name falls on the variadic, if any).
    fn settle_named(&mut self, callee: &Func, args: &mut [Zval], named: &mut NamedArgs) -> Result<(), PhpError> {
        if !args.iter().any(is_place) && !named.iter().any(|(_, v)| is_place(v)) {
            return Ok(());
        }
        let top = self.frames.len() - 1;
        self.materialize_arg_places(top, args, Some(callee))?;
        let fixed = callee.variadic_slot.map_or(callee.n_params as usize, |s| s as usize);
        let mut hw = args.len();
        for (name, v) in named.iter_mut() {
            // (a positional of a later unpacking takes the next position)
            let at = if name.first() == Some(&0) {
                hw += 1;
                hw - 1
            } else {
                callee.param_names[..fixed].iter().position(|p| p[..] == name[..]).unwrap_or(fixed)
            };
            if !is_place(v) {
                continue;
            }
            let mut one = vec![Zval::Null; at + 1];
            one[at] = std::mem::replace(v, Zval::Null);
            self.materialize_arg_places(top, &mut one, Some(callee))?;
            *v = one.pop().expect("the settled argument");
        }
        // (a warning of the read reports the line of the CALL, and is delivered before the callee is entered)
        let line = self.cur_line(top);
        self.flush_diags(line)
    }

    /// `build_named_frame` once the places are settled against the callee.
    pub(super) fn named_frame(
        &mut self,
        callee: &'m Func,
        module: &'m Module,
        display_name: &str,
        mut args: Vec<Zval>,
        mut named: NamedArgs,
    ) -> Result<Frame<'m>, PhpError> {
        self.settle_named(callee, &mut args, &mut named)?;
        build_named_frame(callee, module, display_name, args, named)
    }

    /// The arguments of a callee that takes everything by value (a builtin laid out by name, `__call`): every
    /// place is read.
    pub(super) fn settled(&mut self, mut args: Vec<Zval>, mut named: NamedArgs) -> Result<(Vec<Zval>, NamedArgs), PhpError> {
        if !args.iter().any(is_place) && !named.iter().any(|(_, v)| is_place(v)) {
            return Ok((args, named));
        }
        let top = self.frames.len() - 1;
        for a in args.iter_mut().chain(named.iter_mut().map(|(_, v)| v)) {
            let Zval::ArgPlace(p) = a else { continue };
            let p = Rc::clone(p);
            let base = match p.base {
                ArgPlaceBase::Local(s) | ArgPlaceBase::LocalSnap(s) => FieldBase::Local(s),
                ArgPlaceBase::Global(s) => FieldBase::Global(s),
                ArgPlaceBase::Superglobal(x) => FieldBase::Superglobal(x),
                ArgPlaceBase::This => FieldBase::This,
            };
            *a = self.arg_place_read(top, base, &p)?;
        }
        let line = self.cur_line(top);
        self.flush_diags(line)?;
        Ok((args, named))
    }
}
