//! A static property passed to a by-reference parameter of a callee known at compile time (S-195, cure 109).
//!
//! Zend fetches it for writing and sends the reference: the parameter aliases the property, or its element.
//! The reference is bound to a temporary, which is what is sent. A bare property of a compile-time class gives
//! its storage cell. An element goes through the read-modify-write wrapper: the reference is minted inside the
//! temporary copy, and the copy is written back, reference included. A bare property of a class
//! only known at run time, or with a dynamic name, has no cell to hand out here and is left to the caller.

use super::*;

impl<'a> super::super::FnCompiler<'a> {
    /// Push a reference to the static-property-rooted argument `a`; `false` when this is not the shape for it.
    pub(in crate::compile) fn static_ref_arg(&mut self, a: &Expr) -> R<bool> {
        let Some((class, name, steps)) = static_prop_root_place(a) else { return Ok(false) };
        // The reference is bound to a temporary and sent with PushRef, the carrier of every by-reference argument.
        let bound = self.alloc_temp();
        if steps.is_empty() {
            if self.is_runtime_class(class) {
                self.free_temp();
                return Ok(false);
            }
            let target = self.resolve_target(class)?.0;
            self.emit(Op::StaticPropRef { target, name: name.into() });
            self.emit(Op::BindRefTo { base: FieldBase::Local(bound), steps: [].into() });
        } else {
            let (class, name) = (class.clone(), SpName::Lit(name.into()));
            let tgt = Place { base: PlaceBase::Local(bound), steps: Vec::new() };
            self.static_prop_rmw_m(&class, &name, &steps, false, 1, move |s, local| s.assign_ref(&tgt, local))?;
        }
        self.emit(Op::Pop); // the bind leaves the reference: PushRef sends it
        self.emit(Op::PushRef(bound));
        self.clear_temp_binding(bound);
        self.free_temp();
        Ok(true)
    }

    /// `C::$p = &source` (S-195, cure 110): the property takes the reference of the source as its storage. The
    /// source is bound to a temp, and the hidden __sp_bind, given the slot of that temp, installs its cell.
    pub(in crate::compile) fn static_bind_ref(&mut self, class: &ClassRef, name: &SpName, source: &Place) -> R<()> {
        let SpName::Lit(lit) = name else { return Err(CompileError::Unsupported("reference bind to a dynamic static property".into())) };
        let target = if self.is_runtime_class(class) { None } else { Some(self.resolve_target(class)?.0) };
        self.sp_get_w(class, target, name, None, 1)?; // the errors of the fetch for writing
        self.emit(Op::Pop);
        let bound = self.alloc_temp();
        let tgt = Place { base: PlaceBase::Local(bound), steps: Vec::new() };
        self.assign_ref(&tgt, source)?; // [value]
        self.push_class_value(class)?;
        let k = self.konst(Const::Str(php_types::PhpStr::new(lit.clone())));
        self.emit(Op::PushConst(k));
        let k = self.konst(Const::Int(bound as i64));
        self.emit(Op::PushConst(k));
        self.emit(Op::CallHostBuiltin { name: b"__sp_bind"[..].into(), argc: 3 });
        self.emit(Op::Pop);
        self.clear_temp_binding(bound);
        self.free_temp();
        Ok(())
    }
}
