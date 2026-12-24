//! S-195 lot 31 — a trait named where a class is wanted. Traits are not in the class table (they are flattened into
//! their users), so the lookup says «not found»: these are Zend's own refusals for the places that have one.

use super::*;

impl<'m> Vm<'m> {
    /// The declared name of the trait `name` names (a leading backslash allowed).
    pub(in crate::vm) fn trait_named(&self, name: &[u8]) -> Option<String> {
        let bare = name.strip_prefix(b"\\").unwrap_or(name);
        self.seed_traits.iter().find(|(_, t)| t.name.eq_ignore_ascii_case(bare)).map(|(_, t)| String::from_utf8_lossy(&t.name).into_owned())
    }

    /// `T::C` with `T` a trait (S-195 lot 40): the «not found» `e` of the lookup becomes Zend's refusal.
    pub(in crate::vm) fn trait_const_err(&self, class: &Zval, name: &Zval, e: PhpError) -> PhpError {
        if let (Zval::Str(c), Zval::Str(n)) = (class.deref_clone(), name) {
            if let Some(t) = self.trait_named(c.as_bytes()) {
                return PhpError::Error(format!("Cannot access trait constant {t}::{} directly", String::from_utf8_lossy(n.as_bytes())));
            }
        }
        e
    }

    /// `new T`: the «not found» `e` of the lookup, replaced where the name is a trait's (or an engine class's).
    pub(in crate::vm) fn new_refused_t(&self, class: &Zval, e: PhpError) -> PhpError {
        if let Zval::Str(s) = class.deref_clone() {
            if let Some(t) = self.trait_named(s.as_bytes()) {
                return PhpError::Error(format!("Cannot instantiate trait {t}"));
            }
        }
        php85::new_refused(class, e)
    }

    /// The supertype a late-bound declaration cannot bind: `extends` of a trait is a Fatal of its own.
    pub(in crate::vm) fn missing_sym_err(&mut self, file: &[u8], word: &str, decl: &[u8], missing: &[u8]) -> PhpError {
        match self.trait_named(missing) {
            Some(t) if word == "Class" => {
                let trace = String::from_utf8_lossy(&self.capture_trace().1).into_owned();
                PhpError::FatalAt { msg: format!("Class {} cannot extend trait {t}", String::from_utf8_lossy(decl)), file: file.into(), line: self.fatal_line, trace }
            }
            Some(t) if word == "Interface" => {
                let trace = String::from_utf8_lossy(&self.capture_trace().1).into_owned();
                PhpError::FatalAt { msg: format!("{} cannot implement {t} - it is not an interface", String::from_utf8_lossy(decl)), file: file.into(), line: self.fatal_line, trace }
            }
            // (`Closure`, `Generator`: final engine classes with no entry in the class table.)
            None if word == "Class" && [&b"closure"[..], b"generator"].iter().any(|w| missing.strip_prefix(b"\\").unwrap_or(missing).eq_ignore_ascii_case(w)) => {
                let trace = String::from_utf8_lossy(&self.capture_trace().1).into_owned();
                let name = if missing.strip_prefix(b"\\").unwrap_or(missing).eq_ignore_ascii_case(b"closure") { "Closure" } else { "Generator" };
                PhpError::FatalAt { msg: format!("Class {} cannot extend final class {name}", String::from_utf8_lossy(decl)), file: file.into(), line: self.fatal_line, trace }
            }
            _ => PhpError::Error(self.missing_sym_msg(word, decl, missing)),
        }
    }
}
