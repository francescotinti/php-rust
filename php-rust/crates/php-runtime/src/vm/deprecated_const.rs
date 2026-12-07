//! `#[\Deprecated]` on a global or class constant (PHP 8.4): every fetch
//! raises "Constant X is deprecated[ since S][, M]" (E_USER_DEPRECATED) at the
//! fetching line before the value is read. The attribute's arguments run
//! through its retained args thunk, so a message naming the constant itself
//! (`#[\Deprecated(self::C)] const C`) is fetched once without re-raising.

use super::*;
use std::cell::RefCell;

thread_local! {
    /// Constants whose deprecation is being raised (re-entrancy guard).
    static RAISING: RefCell<Vec<Vec<u8>>> = const { RefCell::new(Vec::new()) };
}

fn is_deprecated(a: &crate::bytecode::CompiledAttribute) -> bool {
    a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated")
}

impl<'m> Vm<'m> {
    /// Before fetching class constant `consts[idx]` of `decl`.
    #[inline]
    pub(super) fn deprecated_class_const(&mut self, decl: ClassId, idx: usize) -> Result<(), PhpError> {
        let cc: &'m CompiledClass = self.classes[decl];
        let Some(k) = cc.consts.get(idx) else { return Ok(()) };
        if k.attributes.is_empty() {
            return Ok(());
        }
        let Some(attr) = k.attributes.iter().find(|a| is_deprecated(a)) else { return Ok(()) };
        let shown = format!("{}::{}", String::from_utf8_lossy(&cc.name), String::from_utf8_lossy(&k.name));
        let mut frame = Frame::new(&attr.args_thunk, self.class_mod(decl));
        frame.class = Some(decl);
        frame.static_class = Some(decl);
        self.raise_deprecated_const(shown, frame)
    }

    /// Before fetching global constant `name` (as resolved).
    #[inline]
    pub(super) fn deprecated_global_const(&mut self, name: &[u8]) -> Result<(), PhpError> {
        let module: &'m Module = self.module;
        if module.const_attributes.is_empty() {
            return Ok(());
        }
        let key = name.strip_prefix(b"\\").unwrap_or(name);
        let Some((decl, list)) = module.const_attributes.iter().find(|(k, _)| k.as_ref() == key) else { return Ok(()) };
        let Some(attr) = list.iter().find(|a| is_deprecated(a)) else { return Ok(()) };
        let shown = String::from_utf8_lossy(decl).into_owned();
        self.raise_deprecated_const(shown, Frame::new(&attr.args_thunk, module))
    }

    fn raise_deprecated_const(&mut self, shown: String, args_frame: Frame<'m>) -> Result<(), PhpError> {
        let key = shown.clone().into_bytes();
        if RAISING.with(|r| r.borrow().contains(&key)) {
            return Ok(());
        }
        RAISING.with(|r| r.borrow_mut().push(key.clone()));
        let top = self.frames.len() - 1;
        let baseline = self.frames.len();
        self.frames.push(args_frame);
        let args = self.drive_to_return(baseline);
        RAISING.with(|r| r.borrow_mut().retain(|k| k != &key));
        let args = args?;
        let msg = format!("Constant {shown} is deprecated{}", self.deprecation_suffix(Some(&args)));
        let line = self.cur_line(top);
        self.flush_diags(line)?;
        self.raise_diagnostic(16384, &msg, line)
    }

    /// `__deprecated_trait(msg, args)`: "Trait T used by C is deprecated…",
    /// raised where the class declaration is reached.
    pub(super) fn ho_deprecated_trait(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let head = args.first().map(|a| convert::to_zstr_cast(a, &mut self.diags).as_bytes().to_vec()).unwrap_or_default();
        let msg = format!("{}{}", String::from_utf8_lossy(&head), self.deprecation_suffix(args.get(1)));
        let line = match args.get(2) { Some(Zval::Long(l)) => *l as Line, _ => self.cur_line(self.frames.len() - 1) };
        self.flush_diags(line)?;
        self.raise_diagnostic(16384, &msg, line)?;
        Ok(Zval::Null)
    }
}
