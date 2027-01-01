//! S-195 lot 25 — what Zend refuses while compiling a hooked property (zend_compile_prop_decl,
//! zend_compile_property_hooks, zend_compile_parent_property_hook_call), a nested ternary without parentheses
//! (zend_compile_conditional), a property without hooks in an interface.

use super::*;

/// True when the body of a hook touches the backing store, `$this->prop` (a closure is another function).
fn backed(node: Node<'_, '_>, prop: &[u8]) -> bool {
    let this = |e: &Expression<'_>| matches!(e, Expression::Variable(Variable::Direct(v)) if v.name == b"$this");
    let hit = |object: &Expression<'_>, sel: &ClassLikeMemberSelector<'_>| this(object) && match sel {
        ClassLikeMemberSelector::Identifier(id) => id.value == prop,
        _ => true,
    };
    match node {
        Node::Function(_) | Node::Closure(_) | Node::ArrowFunction(_) | Node::Method(_) => return false,
        Node::Class(_) | Node::AnonymousClass(_) | Node::Interface(_) | Node::Trait(_) | Node::Enum(_) => return false,
        Node::PropertyAccess(a) if hit(a.object, &a.property) => return true,
        Node::NullSafePropertyAccess(a) if hit(a.object, &a.property) => return true,
        _ => {}
    }
    let mut found = false;
    node.visit_children(|c| found = found || backed(c, prop));
    found
}

impl<'ast, 'arena> Checker<'ast, 'arena> {
    /// A property with a hook list: 'own' is false for a promoted constructor parameter.
    #[allow(clippy::too_many_arguments)]
    pub(super) fn hooked(&mut self, flags: u32, hint: Option<&Hint<'arena>>, default: bool, var: &DirectVariable<'arena>, list: &'ast PropertyHookList<'arena>, own: bool) {
        // Zend dates the errors of the property at its name, those found after the hooks at the end of the last one.
        let off = var.span.start.offset;
        let Some((kind, cname)) = self.s.class else { return };
        // The parser refuses every modifier of a hook but 'final'.
        for h in list.hooks.iter() {
            if let Some(m) = h.modifiers.iter().find(|m| !matches!(m, Modifier::Final(_))) {
                return self.fail_parse(format!("Cannot use the {} modifier on a property hook", bit(m).1), m.span().start.offset);
            }
        }
        let iface = kind == Kind::Interface;
        if own {
            if iface && self.interface_property(flags, off) { return }
            if flags & FINAL != 0 && flags & PRIV != 0 { return self.fail("Property cannot be both final and private".into(), off); }
            if self.s.ro || flags & READONLY != 0 { return self.fail("Hooked properties cannot be readonly".into(), off); }
            if flags & STATIC != 0 { return self.fail("Cannot declare hooks for static property".into(), off); }
        }
        if list.hooks.is_empty() { return self.fail("Property hook list must not be empty".into(), off); }
        let prop = var.name.strip_prefix(b"$").unwrap_or(var.name);
        let shown = format!("{}::${}", self.class_name(kind, cname), lossy(prop));
        let abstract_prop = iface || flags & ABSTRACT != 0;
        let (mut get, mut set, mut any_abstract, mut stored) = (false, false, false, false);
        for h in list.hooks.iter() {
            let at = h.name.span.start.offset;
            if !h.modifiers.is_empty() && flags & PRIV != 0 { return self.fail("Property hook cannot be both final and private".into(), at); }
            let is_set = h.name.value.eq_ignore_ascii_case(b"set");
            if !is_set && !h.name.value.eq_ignore_ascii_case(b"get") {
                return self.fail(format!("Unknown hook \"{}\" for property {shown}, expected \"get\" or \"set\"", lossy(h.name.value)), at);
            }
            match &h.body {
                PropertyHookBody::Abstract(_) if abstract_prop => {
                    any_abstract = true;
                    if !h.modifiers.is_empty() { return self.fail("Property hook cannot be both abstract and final".into(), at); }
                }
                PropertyHookBody::Abstract(_) => return self.fail("Non-abstract property hook must have a body".into(), at),
                PropertyHookBody::Concrete(_) if iface => return self.fail("Abstract property hook cannot have body".into(), at),
                PropertyHookBody::Concrete(b) => {
                    let body = match b {
                        PropertyHookConcreteBody::Expression(e) => Node::Expression(e.expression),
                        PropertyHookConcreteBody::Block(b) => Node::Block(b),
                    };
                    stored = stored || (is_set && matches!(b, PropertyHookConcreteBody::Expression(_))) || backed(body, prop);
                    if has_yield(body) { // (lot 97) a generator answers the type of the property, or the void of a 'set'
                        let given = match hint {
                            _ if is_set => Some("void".to_string()),
                            Some(t) if self.admits_generator(t) == Some(false) => self.type_text(t, false),
                            _ => None,
                        };
                        if let Some(t) = given { return self.fail(format!("Generator return type must be a supertype of Generator, {t} given"), at); }
                    }
                }
            }
            if let (true, Some(pl)) = (is_set, &h.parameter_list) {
                let mut params = pl.parameters.iter();
                let (Some(p), None) = (params.next(), params.next()) else {
                    return self.fail(format!("set hook of property {shown} must accept exactly one parameters"), at);
                };
                let pname = lossy(p.variable.name);
                // (by reference: the lowering says it)
                if p.ampersand.is_none() {
                    if p.ellipsis.is_some() { return self.fail(format!("Parameter {pname} of set hook {shown} must not be variadic"), at); }
                    if p.default_value.is_some() { return self.fail(format!("Parameter {pname} of set hook {shown} must not have a default value"), at); }
                    // The parameter must accept whatever the property does (judged here on scalar types only).
                    let narrower = match (hint, &p.hint) {
                        (Some(_), None) => true,
                        (None, Some(_)) => true,
                        (Some(h), Some(a)) => { let ((pm, pc), (am, ac)) = (type_checks::shape(h), type_checks::shape(a)); !pc && !ac && pm & !am != 0 }
                        (None, None) => false,
                    };
                    if narrower { return self.fail(format!("Type of parameter {pname} of hook {shown}::set must be compatible with property type"), at); }
                }
            }
            if (is_set && set) || (!is_set && get) {
                return self.fail(format!("Cannot redeclare property hook \"{}\"", lossy(h.name.value)), at);
            }
            if is_set { set = true } else { get = true }
        }
        if !own { return }
        let off = list.hooks.iter().last().map_or(off, |h| h.span().end.offset.saturating_sub(1));
        if flags & ABSTRACT != 0 && !iface && !any_abstract {
            return self.fail(format!("Abstract property {shown} must specify at least one abstract hook"), off);
        }
        // With a parent the property may redeclare a backed one: Zend judges that when it links the class.
        if stored || self.s.parent { return }
        // (asymmetric visibility without a type has an error of its own, which comes first)
        if flags & PPP_SET != 0 && get != set && hint.is_some() {
            let what = if get { "Read-only" } else { "Write-only" };
            return self.fail(format!("{what} virtual property {shown} must not specify asymmetric visibility"), off);
        }
        if default { self.fail(format!("Cannot specify default value for virtual hooked property {shown}"), off); }
    }

    /// The modifiers an interface refuses on a property; true when one was refused.
    fn interface_property(&mut self, flags: u32, off: u32) -> bool {
        let message = if flags & (PROT | PRIV) != 0 { "Property in interface cannot be protected or private" }
            else if flags & FINAL != 0 { "Property in interface cannot be final" }
            else if flags & ABSTRACT != 0 { "Property in interface cannot be explicitly abstract. All interface members are implicitly abstract" }
            else { return false };
        self.fail(message.into(), off);
        true
    }

    pub(super) fn hooks(&mut self, node: Node<'ast, 'arena>, off: u32) {
        match node {
            Node::Function(_) | Node::Closure(_) | Node::ArrowFunction(_) | Node::Method(_) => self.s.hook = None,
            Node::Class(_) | Node::AnonymousClass(_) | Node::Interface(_) | Node::Trait(_) | Node::Enum(_) => (self.s.prop, self.s.hook) = (None, None),
            Node::HookedProperty(p) => {
                let flags = p.modifiers.iter().fold(0u32, |f, m| f | bit(m).0);
                let (var, default) = match &p.item { PropertyItem::Abstract(a) => (&a.variable, false), PropertyItem::Concrete(c) => (&c.variable, true) };
                self.s.prop = Some(var.name);
                self.hooked(flags, p.hint.as_ref(), default, var, &p.hook_list, true);
            }
            Node::PlainProperty(p) if matches!(self.s.class, Some((Kind::Interface, _))) => {
                let at = p.items.iter().next().map_or(off, |i| i.span().start.offset);
                if !self.interface_property(p.modifiers.iter().fold(0u32, |f, m| f | bit(m).0), at) {
                    self.fail("Interfaces may only include hooked properties".into(), at);
                }
            }
            Node::FunctionLikeParameter(p) => if let Some(list) = &p.hooks {
                self.s.prop = Some(p.variable.name);
                self.hooked(0, p.hint.as_ref(), false, &p.variable, list, false);
            },
            Node::PropertyHook(h) => {
                self.s.hook = self.s.prop.map(|p| (p, h.name.value));
                (self.s.in_fn, self.s.loops, self.s.ret) = (true, 0, None); // (lot 97) a function like another: it may yield
            }
            // zend_compile_parent_property_hook_call.
            Node::Expression(Expression::Call(Call::StaticMethod(StaticMethodCall { class, method, .. })) | Expression::PartialApplication(PartialApplication::StaticMethod(StaticMethodPartialApplication { class, method, .. }))) => {
                let Expression::Access(Access::StaticProperty(p)) = *class else { return };
                let (Expression::Parent(_), Variable::Direct(v), ClassLikeMemberSelector::Identifier(m)) = (p.class, &p.property, method) else { return };
                let kind = m.value.to_ascii_lowercase();
                if kind != b"get" && kind != b"set" { return }
                if self.s.class.is_none() { return self.fail("Cannot use \"parent\" when no class scope is active".into(), off) }
                let call = format!("parent::{}::{}()", lossy(v.name), lossy(&kind));
                match self.s.hook {
                    _ if matches!(node, Node::Expression(Expression::PartialApplication(_))) => self.fail("Cannot create Closure for parent property hook call".into(), off),
                    None => self.fail(format!("Must not use {call} outside a property hook"), off),
                    Some((prop, _)) if prop != v.name => self.fail(format!("Must not use {call} in a different property ({})", lossy(prop)), off),
                    Some((_, hook)) if !hook.eq_ignore_ascii_case(&kind) => self.fail(format!("Must not use {call} in a different property hook ({})", lossy(hook).to_ascii_lowercase()), off),
                    _ => {}
                }
            }
            Node::Conditional(c) => if let Expression::Conditional(inner) = c.condition {
                let message = match (inner.then.is_some(), c.then.is_some()) {
                    (true, true) => "Unparenthesized `a ? b : c ? d : e` is not supported. Use either `(a ? b : c) ? d : e` or `a ? b : (c ? d : e)`",
                    (false, true) => "Unparenthesized `a ?: b ? c : d` is not supported. Use either `(a ?: b) ? c : d` or `a ?: (b ? c : d)`",
                    (true, false) => "Unparenthesized `a ? b : c ?: d` is not supported. Use either `(a ? b : c) ?: d` or `a ? b : (c ?: d)`",
                    (false, false) => return,
                };
                self.fail(message.into(), off);
            },
            _ => {}
        }
    }
}
