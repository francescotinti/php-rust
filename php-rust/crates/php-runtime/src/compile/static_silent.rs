//! A static property read in silence (S-195, cure 104): isset(), empty() and ?? on C::$p.
//!
//! Zend fetches the property in IS mode: one that is not declared, or not visible from the calling scope, is
//! simply not set (a class that does not exist still throws). The class operand is evaluated once; the hidden
//! __sp_ok answers whether the read may happen, and only then the ordinary read runs.

use super::*;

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
