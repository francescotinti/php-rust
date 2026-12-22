//! S-195 lot 26 — what the traits of a file owe to the other class-likes it declares.

use super::*;
use mago_syntax::ast::Statement;

impl<'f> Lowerer<'f> {
    /// A trait and a class, interface or enum of one file under one name: Zend refuses the later declaration,
    /// naming the kind and the place of the earlier one (zend_class_redeclaration_error).
    pub(in crate::lower) fn name_clash(&self, stmts: &[Statement]) -> Result<(), LowerError> {
        let mut seen: Vec<(Vec<u8>, &str, Line)> = Vec::new();
        for s in stmts {
            let (kind, name, line) = match s {
                Statement::Class(c) => ("class", c.name.value, self.line_of(c.span())),
                Statement::Interface(i) => ("interface", i.name.value, self.line_of(i.span())),
                Statement::Enum(e) => ("enum", e.name.value, self.line_of(e.span())),
                Statement::Trait(t) => ("trait", t.name.value, self.line_of(t.span())),
                _ => continue,
            };
            let full = join_ns(&self.cur_namespace, name);
            if let Some((first, was, at)) = seen.iter().find(|o| o.0.eq_ignore_ascii_case(&full) && (o.1 == "trait") != (kind == "trait")) {
                return Err(LowerError::Fatal {
                    message: format!("Cannot redeclare {was} {} (previously declared in {}:{at})", String::from_utf8_lossy(first), String::from_utf8_lossy(&self.unit_file())),
                    line,
                });
            }
            seen.push((full.to_vec(), kind, line));
        }
        Ok(())
    }
}
