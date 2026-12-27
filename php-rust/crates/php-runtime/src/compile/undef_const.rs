//! S-195 lot 60 — a class constant the class does not have. Zend compiles the fetch and throws when it runs
//! ("Undefined constant A::NOPE"); phpr refused to compile the whole unit.

use super::*;

impl super::FnCompiler<'_> {
    /// `C::NAME` where `cid` has neither a constant nor a case `NAME`: the Error, raised where the fetch runs. The
    /// message carries both spellings — a constant expression names the class as written (`self::NAME`), code by
    /// its name — and the VM picks (`Vm::fatal_text`).
    pub(in crate::compile) fn undefined_class_const(&mut self, class: &ClassRef, cid: ClassId, name: &[u8]) {
        let cname = String::from_utf8_lossy(&self.ctx.classes[cid].name).into_owned();
        let spelled = match class {
            ClassRef::SelfClass => "self".to_string(),
            ClassRef::Parent => "parent".to_string(),
            ClassRef::Static => "static".to_string(),
            ClassRef::Named(n) => String::from_utf8_lossy(n).into_owned(),
            ClassRef::Dynamic(_) => cname.clone(),
        };
        let msg = format!("\u{3}{spelled}\u{3}{cname}\u{3}{}", String::from_utf8_lossy(name));
        let k = self.konst(Const::Str(php_types::PhpStr::new(msg.into_bytes())));
        self.emit(Op::Fatal(k));
    }
}
