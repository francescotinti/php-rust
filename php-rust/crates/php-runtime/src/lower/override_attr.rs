//! S-195 p.80 — `#[\Override]` (methods: PHP 8.3; properties: 8.5). A member that carries the attribute must override
//! one of an ancestor class or implement one of an interface, else the declaration is a compile-time fatal
//! (`zend_inheritance.c`). Checked on the flattened member list, so a trait's method is judged in the class using it.

use super::*;
use crate::hir::{ClassId, HirAttribute, MethodDecl, PropDecl, Visibility};

fn is_override(attrs: &[HirAttribute]) -> bool {
    attrs.iter().any(|a| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Override"))
}

impl<'f> Lowerer<'f> {
    pub(super) fn check_override(
        &self,
        name: &[u8],
        parent: Option<ClassId>,
        interfaces: &[ClassId],
        methods: [&[MethodDecl]; 2],
        props: &[PropDecl],
        line: Line,
    ) -> Result<(), LowerError> {
        let tagged = || methods.into_iter().flatten().filter(|m| is_override(&m.decl.attributes));
        if tagged().next().is_none() && !props.iter().any(|p| is_override(&p.attributes)) {
            return Ok(());
        }
        // The ancestors: the parent chain, then every interface of the class and of those ancestors. One that is
        // not lowered yet (a forward reference) leaves the question open: no fatal.
        let mut ancestors: Vec<ClassId> = Vec::new();
        let mut queue: Vec<ClassId> = interfaces.to_vec();
        let mut up = parent;
        while let Some(cid) = up {
            let Some(c) = self.classes.get(cid) else { return Ok(()) };
            ancestors.push(cid);
            queue.extend(c.interfaces.iter().copied());
            up = c.parent;
        }
        while let Some(cid) = queue.pop() {
            if ancestors.contains(&cid) {
                continue;
            }
            let Some(c) = self.classes.get(cid) else { return Ok(()) };
            ancestors.push(cid);
            queue.extend(c.interfaces.iter().copied());
        }
        // (An anonymous class is named `class@anonymous\0…`: Zend prints up to the NUL.)
        let shown = String::from_utf8_lossy(name.split(|b| *b == 0).next().unwrap_or(name)).into_owned();
        for m in tagged() {
            let same = |pm: &&MethodDecl| pm.visibility != Visibility::Private && pm.decl.name.eq_ignore_ascii_case(&m.decl.name);
            // A parent's concrete constructor is not a prototype: only an abstract / interface one counts.
            let ctor = m.decl.name.eq_ignore_ascii_case(b"__construct");
            // (`__toString` implements the implicit `Stringable`.)
            let found = m.decl.name.eq_ignore_ascii_case(b"__toString") || ancestors.iter().any(|&cid| {
                let c = &self.classes[cid];
                c.abstract_sigs.iter().any(|pm| same(&pm)) || (!ctor && c.methods.iter().any(|pm| same(&pm)))
            });
            if !found {
                return Err(LowerError::Fatal {
                    message: format!(
                        "{shown}::{}() has #[\\Override] attribute, but no matching parent method exists",
                        String::from_utf8_lossy(&m.decl.name)
                    ),
                    line: m.decl.line,
                });
            }
        }
        for p in props.iter().filter(|p| is_override(&p.attributes)) {
            let found = ancestors.iter().any(|&cid| {
                let c = &self.classes[cid];
                c.props.iter().any(|pp| pp.name == p.name && pp.visibility != Visibility::Private)
                    || c.static_props.iter().any(|pp| pp.name == p.name && pp.visibility != Visibility::Private)
            });
            if !found {
                return Err(LowerError::Fatal {
                    message: format!(
                        "{shown}::${} has #[\\Override] attribute, but no matching parent property exists",
                        String::from_utf8_lossy(&p.name)
                    ),
                    line,
                });
            }
        }
        Ok(())
    }
}
