//! (lot 97) The first `new` of a class (or the first access to one of its static properties) evaluates, as Zend's
//! `zend_update_class_constants` does, every constant expression the class holds: the parents first, then its constants,
//! its static properties, its property defaults — before the object exists, so a handle taken on the way comes first.
//! An error leaves the class as it was: the next `new` tries again.

use super::*;

impl<'m> Vm<'m> {
    /// Whether `func` only pushes a literal: nothing to see in its evaluation.
    fn literal_thunk(func: &Func) -> bool {
        matches!(func.ops[..], [Op::PushConst(_), Op::Ret])
    }

    /// Zend shows a `[constant expression]()` frame only where the expression is not written on the line that asked.
    pub(in crate::vm) fn const_at_call_site(&self, k: usize, ck: usize) -> bool {
        let Some(c) = self.frames[k].class.filter(|_| self.frames[k].eval_origin().is_none()) else { return false };
        let site = &self.frames[ck].func.file;
        let site: &[u8] = if site.is_empty() { &self.module.file } else { site };
        self.cur_line(k) == self.cur_line(ck) && self.classes[c].file[..] == *site
    }

    /// Whether the class holds an expression Zend has to evaluate: a constant it shows, or (overridden or not) a
    /// default of its chain.
    fn has_const_exprs(&self, cid: ClassId, consts: &[(Vec<u8>, ClassId, usize)]) -> bool {
        let mut c = Some(cid);
        while let Some(x) = c {
            let cc = self.classes[x];
            if cc.prop_init.is_some() || cc.static_props.iter().any(|sp| matches!(sp.init, StaticInit::Thunk(_))) { return true; }
            c = cc.parent;
        }
        consts.iter().any(|&(_, d, i)| !Self::literal_thunk(&self.classes[d].consts[i].func))
    }

    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn update_class_consts(&mut self, cid: ClassId) -> Result<(), PhpError> {
        let cc = self.classes[cid];
        if cc.file[..] == *b"prelude" { // an internal class: nothing Zend evaluates
            cc.props_template.1.set(true);
            return Ok(());
        }
        let mut consts = self.collect_class_consts(cid);
        consts.retain(|&(_, d, i)| d == cid || self.classes[d].consts[i].visibility != crate::hir::Visibility::Private);
        if !self.has_const_exprs(cid, &consts) {
            cc.props_template.1.set(true);
            return Ok(());
        }
        if let Some(p) = cc.parent {
            if !self.classes[p].props_template.1.get() { self.update_class_consts(p)?; }
        }
        for (_, decl, idx) in consts {
            let dc = self.classes[decl];
            let func = &dc.consts[idx].func;
            if (decl != cid && dc.props_template.1.get()) || Self::literal_thunk(func) { continue; }
            self.class_thunk(func, decl, None)?;
        }
        if let (Some(func), None, true) = (&cc.prop_init, cc.props_template.0.get(), cc.ok) {
            let scratch = self.object_shell(cid, 0);
            self.class_thunk(func, cid, Some(Zval::Object(scratch)))?;
        }
        for sp in &cc.static_props {
            let StaticInit::Thunk(func) = &sp.init else { continue };
            let key = (cid, sp.name.to_vec());
            if self.static_props.contains_key(&key) { continue; }
            let mut v = self.class_thunk(func, cid, None)?;
            if let Some(hint) = &sp.hint {
                let obj = deref_object(&v).map(|o| String::from_utf8_lossy(&self.classes[o.borrow().class_id as usize].name).into_owned());
                let strict = self.class_mod(cid).strict;
                v = match self.coerce_or_check_hint(v.clone(), hint, strict) {
                    Ok(v) => v,
                    r => self.prop_write_miss(r, v, obj, strict, cid, &sp.name, cid, hint)?,
                };
            }
            self.static_props.entry(key).or_insert_with(|| php_types::zcell(v));
        }
        cc.props_template.1.set(true);
        Ok(())
    }

    fn class_thunk(&mut self, func: &'m Func, cid: ClassId, this: Option<Zval>) -> Result<Zval, PhpError> {
        let baseline = self.frames.len();
        let mut frame = Frame::new(func, self.class_mod(cid));
        frame.flags.set(FrameFlags::INIT_PROPS, this.is_some()); // (its return keeps the table as the class's template)
        frame.this = this;
        frame.class = Some(cid);
        frame.static_class = Some(cid);
        self.frames.push(frame);
        self.drive_to_return(baseline)
    }
}
