//! S-195 p.80 — `#[\Override]` (methods: PHP 8.3; properties: 8.5). A member that carries the attribute must override
//! one of an ancestor class or implement one of an interface, else the declaration is a compile-time fatal
//! (`zend_inheritance.c`). Checked on the flattened member list, so a trait's method is judged in the class using it.

use super::*;
use crate::hir::{ClassId, FnDecl, HirAttribute, MethodDecl, PropDecl, StaticPropDecl, Visibility};

fn is_override(attrs: &[HirAttribute]) -> bool {
    attrs.iter().any(|a| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Override"))
}

impl<'f> Lowerer<'f> {
    /// S-195 p.81 — a `final` property (8.4; `private(set)` on a wider property implies it) may not be redeclared
    /// in a subclass, as instance or static; `final private` is refused outright. A parent not lowered yet leaves
    /// the question open.
    pub(super) fn check_final_props(
        &self,
        name: &[u8],
        parent: Option<ClassId>,
        props: &[PropDecl],
        statics: &[StaticPropDecl],
        line: Line,
    ) -> Result<(), LowerError> {
        let fatal = |message: String| Err(LowerError::Fatal { message, line });
        if props.iter().any(|p| p.is_final && p.visibility == Visibility::Private)
            || statics.iter().any(|p| p.is_final && p.visibility == Visibility::Private)
        {
            return fatal("Property cannot be both final and private".into());
        }
        // (8.4: asymmetric visibility needs a declared type.)
        if let Some(p) = props.iter().find(|p| p.set_visibility.is_some() && p.hint.is_none() && p.reflect_type.is_none()) {
            return fatal(format!(
                "Property with asymmetric visibility {}::${} must have type",
                String::from_utf8_lossy(name),
                String::from_utf8_lossy(&p.name)
            ));
        }
        let names = || props.iter().map(|p| &p.name).chain(statics.iter().map(|p| &p.name));
        let mut up = parent;
        while let Some(c) = up.and_then(|cid| self.classes.get(cid)) {
            for n in names() {
                let sealed = c.props.iter().any(|pp| {
                    &pp.name == n
                        && pp.visibility != Visibility::Private
                        && (pp.is_final || pp.set_visibility == Some(Visibility::Private))
                }) || c.static_props.iter().any(|pp| {
                    &pp.name == n
                        && pp.visibility != Visibility::Private
                        && (pp.is_final || pp.set_visibility == Some(Visibility::Private))
                });
                if sealed {
                    return fatal(format!(
                        "Cannot override final property {}::${}",
                        String::from_utf8_lossy(&c.name),
                        String::from_utf8_lossy(n)
                    ));
                }
            }
            up = c.parent;
        }
        Ok(())
    }

    pub(super) fn check_override(
        &self,
        name: &[u8],
        parent: Option<ClassId>,
        interfaces: &[ClassId],
        methods: [&[MethodDecl]; 2],
        trait_req: &[Box<[u8]>],
        props: &[PropDecl],
        statics: &[StaticPropDecl],
        line: Line,
    ) -> Result<(), LowerError> {
        let tagged = || methods.into_iter().flatten().filter(|m| is_override(&m.decl.attributes));
        fn hooks(p: &PropDecl) -> [(&'static str, Option<&FnDecl>); 2] { [("get", p.get_hook.as_ref()), ("set", p.set_hook.as_ref())] }
        let hooked = |p: &PropDecl| hooks(p).iter().any(|(_, h)| h.is_some_and(|h| is_override(&h.attributes)));
        if tagged().next().is_none()
            && !props.iter().any(|p| is_override(&p.attributes) || hooked(p))
            && !statics.iter().any(|p| is_override(&p.attributes))
        {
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
            // An abstract method required by a used trait is a prototype for the class's concrete one.
            let by_trait = methods[0].iter().any(|c| std::ptr::eq(c, m))
                && trait_req.iter().any(|r| r.eq_ignore_ascii_case(&m.decl.name));
            let found = by_trait || m.decl.name.eq_ignore_ascii_case(b"__toString") || ancestors.iter().any(|&cid| {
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
        // A hook overrides the same hook, concrete or abstract, of an ancestor's property.
        for p in props {
            for (kind, hook) in hooks(p) {
                let Some(hook) = hook.filter(|h| is_override(&h.attributes)) else { continue };
                let found = ancestors.iter().any(|&cid| {
                    self.classes[cid].props.iter().any(|pp| {
                        pp.name == p.name
                            && pp.visibility != Visibility::Private
                            // (a backed property reads and writes without a hook: it has both)
                            && (if kind == "get" { pp.get_hook.is_some() } else { pp.set_hook.is_some() }
                                || pp.abstract_hooks.iter().any(|a| a.strip_prefix(b"&").unwrap_or(a) == kind.as_bytes())
                                || pp.backed)
                    })
                });
                if !found {
                    return Err(LowerError::Fatal {
                        message: format!(
                            "{shown}::${}::{kind}() has #[\\Override] attribute, but no matching parent method exists",
                            String::from_utf8_lossy(&p.name)
                        ),
                        line: hook.line,
                    });
                }
            }
        }
        let named = props.iter().filter(|p| is_override(&p.attributes)).map(|p| &p.name);
        for name in named.chain(statics.iter().filter(|p| is_override(&p.attributes)).map(|p| &p.name)) {
            let found = ancestors.iter().any(|&cid| {
                let c = &self.classes[cid];
                c.props.iter().any(|pp| pp.name == *name && pp.visibility != Visibility::Private)
                    || c.static_props.iter().any(|pp| pp.name == *name && pp.visibility != Visibility::Private)
            });
            if !found {
                return Err(LowerError::Fatal {
                    message: format!(
                        "{shown}::${} has #[\\Override] attribute, but no matching parent property exists",
                        String::from_utf8_lossy(name)
                    ),
                    line,
                });
            }
        }
        Ok(())
    }
}
