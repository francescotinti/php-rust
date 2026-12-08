//! The `$object_or_class` argument of class_parents/class_implements/class_uses
//! (ext/spl): an object, or a class name autoloaded on demand.

use super::*;

impl Vm<'_> {
    /// "object or class-name string" -> [`ClassId`] for `class_parents` /
    /// `class_implements`: an object yields its class; a string is resolved against
    /// the class table, and an unresolved one warns ("Class X does not exist and
    /// could not be loaded") and yields `None` (the caller returns `false`).
    /// Anything else is the zpp TypeError.
    pub(super) fn class_arg_or_warn(&mut self, v: Option<Zval>, fname: &str) -> Result<Option<ClassId>, PhpError> {
        let Some(v) = v else {
            return Err(PhpError::ArgumentCountError(format!("{fname}() expects at least 1 argument, 0 given")));
        };
        Ok(match v.deref_clone() {
            Zval::Object(o) => Some(o.borrow().class_id as usize),
            Zval::Str(s) => {
                let raw = s.as_bytes();
                let name = raw.strip_prefix(b"\\").unwrap_or(raw);
                // These builtins autoload (their `$autoload` param defaults to
                // true) — a swallowed autoloader throw degrades to not-found.
                match self.resolve_class_autoload(name).ok().flatten() {
                    Some(c) => Some(c),
                    None => {
                        self.diags.push(Diag::Warning(format!(
                            "{fname}(): Class {} does not exist and could not be loaded",
                            String::from_utf8_lossy(name)
                        )));
                        None
                    }
                }
            }
            other => {
                return Err(PhpError::TypeError(format!(
                    "{fname}(): Argument #1 ($object_or_class) must be of type object|string, {} given",
                    other.type_name_for_error()
                )))
            }
        })
    }
}
