//! `preg_replace_callback` array forms (php_pcre.c): an array of patterns runs
//! each in turn over the subject; an array subject maps each element (keys kept)
//! on its own; replacement counts are summed. Split out of vm/host.rs.
use super::*;

impl<'m> Vm<'m> {
    /// `Some((result, count))` when the pattern or subject is an array.
    pub(super) fn preg_cb_arrays(&mut self, args: &[Zval]) -> Result<Option<(Zval, Zval)>, PhpError> {
        let with = |a: &[Zval], i: usize, v: Zval| {
            let mut n = a.to_vec();
            n[i] = v;
            n
        };
        let long = |z: &Zval| if let Zval::Long(n) = z { *n } else { 0 };
        if let Zval::Array(pats) = args[0].deref_clone() {
            let (mut cur, mut total) = (args[2].deref_clone(), 0);
            for (_, p) in pats.iter() {
                let (r, c) = self.ho_preg_replace_callback_out(with(&with(args, 0, p.deref_clone()), 2, cur))?;
                total += long(&c);
                if matches!(r, Zval::Null) {
                    return Ok(Some((Zval::Null, Zval::Long(total))));
                }
                cur = r;
            }
            return Ok(Some((cur, Zval::Long(total))));
        }
        if let Zval::Array(subs) = args[2].deref_clone() {
            let (mut out, mut total) = (PhpArray::new(), 0);
            for (k, v) in subs.iter() {
                let (r, c) = self.ho_preg_replace_callback_out(with(args, 2, v.deref_clone()))?;
                total += long(&c);
                if !matches!(r, Zval::Null) {
                    out.insert(k.clone(), r);
                }
            }
            return Ok(Some((Zval::Array(Rc::new(out)), Zval::Long(total))));
        }
        Ok(None)
    }
}
