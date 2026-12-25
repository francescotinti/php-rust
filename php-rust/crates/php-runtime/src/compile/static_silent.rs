//! A static property read in silence (S-195, cure 104): isset(), empty() and ?? on C::$p.
//!
//! Zend fetches the property in IS mode: one that is not declared, or not visible from the calling scope, is
//! simply not set (a class that does not exist still throws). The class operand is evaluated once; the hidden
//! __sp_ok answers whether the read may happen, and only then the ordinary read runs.

use super::*;

thread_local! {
    /// Raised by the class compiler just before the body of a static method, taken by `compile_body`: such a body
    /// opens by dropping the object it was reached through (`$o->s()`, `$this->s()`, `self::s()` in an instance).
    pub(in crate::compile) static STATIC_BODY: std::cell::Cell<bool> = const { std::cell::Cell::new(false) };
    /// Raised beside it for a method copied from a trait (S-195 lot 50): what is added to the ids of its `static`
    /// variables ([`crate::hir::FnDecl::statics`]), so each using class has its own cells.
    pub(in crate::compile) static STATIC_SHIFT: std::cell::Cell<i32> = const { std::cell::Cell::new(0) };
}

impl<'a> super::super::FnCompiler<'a> {
    /// Push the value of class::$name, or null where the property cannot be read. The class is evaluated first,
    /// then a dynamic name, each once (the order of Zend).
    pub(in crate::compile) fn sp_get_silent(&mut self, class: &ClassRef, name: &SpName) -> R<()> {
        let tc = self.alloc_temp();
        self.push_class_value(class)?;
        self.emit(Op::StoreSlot(tc));
        let name_slot = self.sp_name_slot(name)?;
        self.emit(Op::LoadSlot(tc));
        self.sp_push_name(name, name_slot);
        self.emit(Op::CallHostBuiltin { name: b"__sp_ok"[..].into(), argc: 2 });
        let to_null = self.emit(Op::JumpIfFalse(Addr::MAX));
        self.emit(Op::LoadSlot(tc));
        match name {
            SpName::Lit(nm) => {
                self.emit(Op::StaticPropGetDynamic { name: nm.clone().into() });
            }
            SpName::Dyn(_) => {
                self.sp_push_name(name, name_slot);
                self.emit(Op::StaticPropGetDynName);
            }
        }
        let to_end = self.emit(Op::Jump(Addr::MAX));
        let null_at = self.here();
        self.patch(to_null, Op::JumpIfFalse(null_at));
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k));
        let end = self.here();
        self.patch(to_end, Op::Jump(end));
        if name_slot.is_some() {
            self.free_temp(); // dynamic-name temp
        }
        self.free_temp(); // tc
        Ok(())
    }

    /// A read-modify-write of class::$name in the mode its steps imply: a bare property is read and written
    /// (mode 0), an element is written (mode 1). `static_prop_rmw_m` takes the mode from the caller.
    pub(in crate::compile) fn static_prop_rmw(&mut self, class: &ClassRef, name: &SpName, steps: &[PlaceStep], leaves_value: bool, core: impl FnOnce(&mut Self, &Place) -> R<()>) -> R<()> {
        self.static_prop_rmw_m(class, name, steps, leaves_value, !steps.is_empty() as u8, core)
    }

    /// The read that opens a read-modify-write of class::$name (`vm/static_uninit`). Mode 0 is a plain read: an
    /// uninitialized typed static throws. Mode 1 is Zend's fetch for writing: the hidden __sp_undef answers
    /// whether the property is uninitialized, and the write then starts from null without reading it. Mode 2
    /// is the fetch by reference: __sp_undef, given a third argument, throws for a type that does not admit
    /// null and otherwise makes null the value.
    pub(in crate::compile) fn sp_get_w(&mut self, class: &ClassRef, target: Option<ClassTarget>, name: &SpName, name_slot: Option<u32>, mode: u8) -> R<()> {
        if mode == 0 {
            return self.sp_get(class, target, name, name_slot);
        }
        self.push_class_value(class)?;
        self.sp_push_name(name, name_slot);
        if mode == 2 {
            let k = self.konst(Const::Bool(true));
            self.emit(Op::PushConst(k));
        }
        self.emit(Op::CallHostBuiltin { name: b"__sp_undef"[..].into(), argc: 1 + mode as u32 });
        let to_get = self.emit(Op::JumpIfFalse(Addr::MAX));
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k));
        let to_end = self.emit(Op::Jump(Addr::MAX));
        let get_at = self.here();
        self.patch(to_get, Op::JumpIfFalse(get_at));
        self.sp_get(class, target, name, name_slot)?;
        let end = self.here();
        self.patch(to_end, Op::Jump(end));
        Ok(())
    }

    /// The mode-1 read of class::$name with the class value already in the temp `tc` (`$cls::$p ??= v`).
    pub(in crate::compile) fn sp_get_w_slot(&mut self, tc: u32, name: &[u8]) {
        self.emit(Op::LoadSlot(tc));
        let k = self.konst(Const::Str(php_types::PhpStr::new(name.to_vec())));
        self.emit(Op::PushConst(k));
        self.emit(Op::CallHostBuiltin { name: b"__sp_undef"[..].into(), argc: 2 });
        let to_get = self.emit(Op::JumpIfFalse(Addr::MAX));
        let k = self.konst(Const::Null);
        self.emit(Op::PushConst(k));
        let to_end = self.emit(Op::Jump(Addr::MAX));
        let get_at = self.here();
        self.patch(to_get, Op::JumpIfFalse(get_at));
        self.emit(Op::LoadSlot(tc));
        self.emit(Op::StaticPropGetDynamic { name: name.into() });
        let end = self.here();
        self.patch(to_end, Op::Jump(end));
    }

    fn sp_push_name(&mut self, name: &SpName, name_slot: Option<u32>) {
        match name {
            SpName::Lit(nm) => {
                let k = self.konst(Const::Str(php_types::PhpStr::new(nm.clone())));
                self.emit(Op::PushConst(k));
            }
            SpName::Dyn(_) => {
                self.emit(Op::LoadSlot(name_slot.expect("dynamic name slot")));
            }
        }
    }

    /// isset($this) / empty($this), bare: never an error (ZEND_ISSET_ISEMPTY_THIS). The hidden __has_this answers
    /// whether the frame has an object; with one argument it answers the opposite (an object is never empty).
    pub(in crate::compile) fn this_test(&mut self, empty: bool) -> R<()> {
        if empty {
            let k = self.konst(Const::Bool(true));
            self.emit(Op::PushConst(k));
        }
        self.emit(Op::CallHostBuiltin { name: b"__has_this"[..].into(), argc: empty as u32 });
        Ok(())
    }
}
