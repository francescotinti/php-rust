//! S-195 p.85 — the statements of `zend_ast_export` (Zend/zend_ast.c): what an `assert()` message shows of a
//! closure body. Statement lists are flattened (a nested block has no braces of its own), every body is braced,
//! `global` / `static` / `unset` / `echo` lists become one statement per element, members get their implicit
//! `public`. A node not covered (inline HTML) makes the export `None`. Lot 49: anonymous classes, interfaces, traits,
//! enums and property hooks, with Zend's own quirks (`interface I implements J`, a by-reference hook shown as
//! `private(set) get`: the two flags share a bit).

use mago_syntax::ast::{
    AnonymousClass, AttributeList, Class, ClassLikeMember, Closure, DeclareBody, EnumCaseItem, ForBody, ForeachBody,
    ForeachTarget, Function, Hint, If, IfBody, Method, MethodBody, Modifier, Property, PropertyHookBody,
    PropertyHookConcreteBody, PropertyHookList, PropertyItem, Statement, StaticItem, Switch, SwitchBody,
    SwitchCase, TraitUse, TraitUseAdaptation, TraitUseMethodReference, TraitUseSpecification, Try, WhileBody,
};

use super::{Exporter, R};

/// `zend_ast_export_name` on a class name: the text without its `\` or `namespace\` marker (kept only where Zend
/// prints through `zend_ast_export_ns_name`: `extends`, `new`, static access, type hints).
fn plain(name: &[u8]) -> &[u8] {
    name.strip_prefix(b"\\").or_else(|| name.strip_prefix(b"namespace\\")).unwrap_or(name)
}

impl Exporter<'_> {
    pub(super) fn closure(&mut self, c: &Closure, indent: usize) -> R {
        self.attributes(c.attribute_lists.iter(), indent)?;
        if c.r#static.is_some() {
            self.s("static ");
        }
        self.s("function ");
        if c.ampersand.is_some() {
            self.s("&");
        }
        self.params(&c.parameter_list, indent)?;
        if let Some(u) = &c.use_clause {
            self.s(" use(");
            for (i, v) in u.variables.iter().enumerate() {
                if i != 0 {
                    self.s(", ");
                }
                if v.ampersand.is_some() {
                    self.s("&");
                }
                self.b(v.variable.name);
            }
            self.s(")");
        }
        if let Some(r) = &c.return_type_hint {
            self.s(": ");
            self.hint(&r.hint)?;
        }
        self.s(" {\n");
        self.stmts(c.body.statements.iter(), indent + 1)?;
        self.indent(indent);
        self.s("}");
        Some(())
    }

    fn stmts<'a>(&mut self, it: impl Iterator<Item = &'a Statement<'a>>, indent: usize) -> R {
        for s in it {
            self.stmt(s, indent)?;
        }
        Some(())
    }

    /// `zend_ast_export_stmt`.
    fn stmt(&mut self, s: &Statement, indent: usize) -> R {
        match s {
            Statement::Noop(_) => return Some(()),
            Statement::Block(b) => return self.stmts(b.statements.iter(), indent),
            Statement::Global(g) => {
                for v in g.variables.iter() {
                    self.indent(indent);
                    self.s("global ");
                    self.variable(v, indent)?;
                    self.s(";\n");
                }
                return Some(());
            }
            Statement::Static(st) => {
                for item in st.items.iter() {
                    self.indent(indent);
                    self.s("static ");
                    match item {
                        StaticItem::Abstract(a) => self.b(a.variable.name),
                        StaticItem::Concrete(c) => {
                            self.b(c.variable.name);
                            self.s(" = ");
                            self.expr(c.value, 0, indent)?;
                        }
                    }
                    self.s(";\n");
                }
                return Some(());
            }
            Statement::Unset(u) => {
                for v in u.values.iter() {
                    self.indent(indent);
                    self.s("unset(");
                    self.expr(v, 0, indent)?;
                    self.s(");\n");
                }
                return Some(());
            }
            Statement::Echo(e) => {
                for v in e.values.iter() {
                    self.indent(indent);
                    self.s("echo ");
                    self.expr(v, 0, indent)?;
                    self.s(";\n");
                }
                return Some(());
            }
            _ => {}
        }
        self.indent(indent);
        let semi = match s {
            Statement::Expression(e) => {
                self.expr(e.expression, 0, indent)?;
                true
            }
            Statement::Return(r) => self.keyword("return", r.value, indent)?,
            Statement::Break(b) => self.keyword("break", b.level, indent)?,
            Statement::Continue(c) => self.keyword("continue", c.level, indent)?,
            Statement::Goto(g) => {
                self.s("goto ");
                self.b(g.label.value);
                true
            }
            Statement::Label(l) => {
                self.b(l.name.value);
                self.s(":");
                false
            }
            Statement::If(i) => {
                self.if_stmt(i, indent)?;
                false
            }
            Statement::While(w) => {
                self.s("while (");
                self.expr(w.condition, 0, indent)?;
                self.s(") {\n");
                match &w.body {
                    WhileBody::Statement(b) => self.stmt(b, indent + 1)?,
                    WhileBody::ColonDelimited(b) => self.stmts(b.statements.iter(), indent + 1)?,
                }
                self.close(indent);
                false
            }
            Statement::DoWhile(d) => {
                self.s("do {\n");
                self.stmt(d.statement, indent + 1)?;
                self.indent(indent);
                self.s("} while (");
                self.expr(d.condition, 0, indent)?;
                self.s(")");
                true
            }
            Statement::For(f) => {
                self.s("for (");
                for (n, list) in [&f.initializations, &f.conditions, &f.increments].into_iter().enumerate() {
                    if n != 0 {
                        self.s(";");
                    }
                    for (i, e) in list.iter().enumerate() {
                        self.s(if i != 0 { ", " } else if n != 0 { " " } else { "" });
                        self.expr(e, 20, indent)?;
                    }
                }
                self.s(") {\n");
                match &f.body {
                    ForBody::Statement(b) => self.stmt(b, indent + 1)?,
                    ForBody::ColonDelimited(b) => self.stmts(b.statements.iter(), indent + 1)?,
                }
                self.close(indent);
                false
            }
            Statement::Foreach(f) => {
                self.s("foreach (");
                self.expr(f.expression, 0, indent)?;
                self.s(" as ");
                match &f.target {
                    ForeachTarget::Value(v) => self.expr(v.value, 0, indent)?,
                    ForeachTarget::KeyValue(kv) => {
                        self.expr(kv.key, 0, indent)?;
                        self.s(" => ");
                        self.expr(kv.value, 0, indent)?;
                    }
                }
                self.s(") {\n");
                match &f.body {
                    ForeachBody::Statement(b) => self.stmt(b, indent + 1)?,
                    ForeachBody::ColonDelimited(b) => self.stmts(b.statements.iter(), indent + 1)?,
                }
                self.close(indent);
                false
            }
            Statement::Switch(sw) => {
                self.switch(sw, indent)?;
                false
            }
            Statement::Try(t) => {
                self.try_stmt(t, indent)?;
                false
            }
            Statement::Declare(d) => {
                self.s("declare(");
                for (i, item) in d.items.iter().enumerate() {
                    if i != 0 {
                        self.s(", ");
                    }
                    self.b(item.name.value);
                    self.s(" = ");
                    self.expr(item.value, 0, indent)?;
                }
                self.s(")");
                match &d.body {
                    DeclareBody::Statement(Statement::Noop(_)) => self.s(";"),
                    DeclareBody::Statement(b) => {
                        self.s(" {\n");
                        self.stmt(b, indent + 1)?;
                        self.close(indent);
                    }
                    DeclareBody::ColonDelimited(b) => {
                        self.s(" {\n");
                        self.stmts(b.statements.iter(), indent + 1)?;
                        self.close(indent);
                    }
                }
                false
            }
            Statement::Function(f) => {
                self.function(f, indent)?;
                false
            }
            Statement::Class(c) => {
                self.class(c, indent)?;
                false
            }
            Statement::Interface(i) => {
                self.attribute_lines(i.attribute_lists.iter(), indent)?;
                self.s("interface ");
                self.b(i.name.value);
                if let Some(e) = &i.extends {
                    // (Zend prints the parents of an interface with the class keyword)
                    self.name_list(" implements ", e.types.iter().map(|t| t.value()));
                }
                self.body(i.members.iter(), indent)?;
                self.s("\n");
                false
            }
            Statement::Trait(t) => {
                self.attribute_lines(t.attribute_lists.iter(), indent)?;
                self.s("trait ");
                self.b(t.name.value);
                self.body(t.members.iter(), indent)?;
                self.s("\n");
                false
            }
            Statement::Enum(en) => {
                self.attribute_lines(en.attribute_lists.iter(), indent)?;
                self.s("enum ");
                self.b(en.name.value);
                if let Some(bt) = &en.backing_type_hint {
                    self.s(": ");
                    self.hint(&bt.hint)?;
                }
                if let Some(im) = &en.implements {
                    self.name_list(" implements ", im.types.iter().map(|t| t.value()));
                }
                self.body(en.members.iter(), indent)?;
                self.s("\n");
                false
            }
            _ => return None,
        };
        if semi {
            self.s(";");
        }
        self.s("\n");
        Some(())
    }

    fn close(&mut self, indent: usize) {
        self.indent(indent);
        self.s("}");
    }

    fn keyword(&mut self, word: &str, value: Option<&mago_syntax::ast::Expression>, indent: usize) -> Option<bool> {
        self.s(word);
        if let Some(v) = value {
            self.s(" ");
            self.expr(v, 0, indent)?;
        }
        Some(true)
    }

    /// `zend_ast_export_if_stmt`: `else if` stays on the line of the `else`.
    fn if_stmt<'a>(&mut self, mut i: &'a If<'a>, indent: usize) -> R {
        loop {
            self.s("if (");
            self.expr(i.condition, 0, indent)?;
            self.s(") {\n");
            match &i.body {
                IfBody::Statement(b) => {
                    self.stmt(b.statement, indent + 1)?;
                    for c in b.else_if_clauses.iter() {
                        self.indent(indent);
                        self.s("} elseif (");
                        self.expr(c.condition, 0, indent)?;
                        self.s(") {\n");
                        self.stmt(c.statement, indent + 1)?;
                    }
                    if let Some(e) = &b.else_clause {
                        self.indent(indent);
                        self.s("} else ");
                        if let Statement::If(next) = e.statement {
                            i = next;
                            continue;
                        }
                        self.s("{\n");
                        self.stmt(e.statement, indent + 1)?;
                    }
                }
                IfBody::ColonDelimited(b) => {
                    self.stmts(b.statements.iter(), indent + 1)?;
                    for c in b.else_if_clauses.iter() {
                        self.indent(indent);
                        self.s("} elseif (");
                        self.expr(c.condition, 0, indent)?;
                        self.s(") {\n");
                        self.stmts(c.statements.iter(), indent + 1)?;
                    }
                    if let Some(e) = &b.else_clause {
                        self.indent(indent);
                        self.s("} else {\n");
                        self.stmts(e.statements.iter(), indent + 1)?;
                    }
                }
            }
            break;
        }
        self.close(indent);
        Some(())
    }

    fn switch(&mut self, sw: &Switch, indent: usize) -> R {
        self.s("switch (");
        self.expr(sw.expression, 0, indent)?;
        self.s(") {\n");
        let cases = match &sw.body {
            SwitchBody::BraceDelimited(b) => &b.cases,
            SwitchBody::ColonDelimited(b) => &b.cases,
        };
        for case in cases.iter() {
            self.indent(indent + 1);
            match case {
                SwitchCase::Expression(c) => {
                    self.s("case ");
                    self.expr(c.expression, 0, indent + 1)?;
                    self.s(":\n");
                    self.stmts(c.statements.iter(), indent + 2)?;
                }
                SwitchCase::Default(d) => {
                    self.s("default:\n");
                    self.stmts(d.statements.iter(), indent + 2)?;
                }
            }
        }
        self.close(indent);
        Some(())
    }

    fn try_stmt(&mut self, t: &Try, indent: usize) -> R {
        self.s("try {\n");
        self.stmts(t.block.statements.iter(), indent + 1)?;
        self.indent(indent);
        for c in t.catch_clauses.iter() {
            self.s("} catch (");
            self.catch_names(&c.hint)?;
            if let Some(v) = &c.variable {
                self.s(" ");
                self.b(v.name);
            }
            self.s(") {\n");
            self.stmts(c.block.statements.iter(), indent + 1)?;
            self.indent(indent);
        }
        if let Some(f) = &t.finally_clause {
            self.s("} finally {\n");
            self.stmts(f.block.statements.iter(), indent + 1)?;
            self.indent(indent);
        }
        self.s("}");
        Some(())
    }

    /// The types of a `catch`, `|`-separated (`zend_ast_export_catch_name_list`).
    fn catch_names(&mut self, h: &Hint) -> R {
        match h {
            Hint::Union(u) => {
                self.catch_names(u.left)?;
                self.s("|");
                self.catch_names(u.right)?;
            }
            Hint::Identifier(id) => self.b(plain(id.value())),
            other => self.hint(other)?,
        }
        Some(())
    }

    /// `zend_ast_export_attributes` with newlines: one group per line, in front of a declaration.
    fn attribute_lines<'a>(&mut self, lists: impl Iterator<Item = &'a AttributeList<'a>>, indent: usize) -> R {
        for list in lists {
            self.attributes(std::iter::once(list), indent)?;
            self.out.pop();
            self.s("\n");
            self.indent(indent);
        }
        Some(())
    }

    /// `zend_ast_export_visibility`; `implicit` is the `public` the parser gives a member without one.
    fn visibility<'a>(&mut self, mods: impl Iterator<Item = &'a Modifier<'a>>, implicit: bool, set: bool) {
        let mods: Vec<&Modifier> = mods.collect();
        let has = |f: fn(&Modifier) -> bool| mods.iter().any(|m| f(m));
        if has(|m| matches!(m, Modifier::Protected(_))) {
            self.s("protected ");
        } else if has(|m| matches!(m, Modifier::Private(_))) {
            self.s("private ");
        } else if implicit || has(|m| matches!(m, Modifier::Public(_))) {
            self.s("public ");
        }
        if !set {
            return;
        }
        if has(|m| matches!(m, Modifier::PrivateSet(_))) {
            self.s("private(set) ");
        } else if has(|m| matches!(m, Modifier::ProtectedSet(_))) {
            self.s("protected(set) ");
        } else if has(|m| matches!(m, Modifier::PublicSet(_))) {
            self.s("public(set) ");
        }
    }

    fn function(&mut self, f: &Function, indent: usize) -> R {
        self.attribute_lines(f.attribute_lists.iter(), indent)?;
        self.s("function ");
        if f.ampersand.is_some() {
            self.s("&");
        }
        self.b(f.name.value);
        self.params(&f.parameter_list, indent)?;
        if let Some(r) = &f.return_type_hint {
            self.s(": ");
            self.hint(&r.hint)?;
        }
        self.s(" {\n");
        self.stmts(f.body.statements.iter(), indent + 1)?;
        self.close(indent);
        self.s("\n");
        Some(())
    }

    fn method(&mut self, m: &Method, indent: usize) -> R {
        self.attribute_lines(m.attribute_lists.iter(), indent)?;
        self.visibility(m.modifiers.iter(), true, false);
        for (word, f) in [
            ("static ", (|m| matches!(m, Modifier::Static(_))) as fn(&Modifier) -> bool),
            ("abstract ", |m| matches!(m, Modifier::Abstract(_))),
            ("final ", |m| matches!(m, Modifier::Final(_))),
        ] {
            if m.modifiers.iter().any(f) {
                self.s(word);
            }
        }
        self.s("function ");
        if m.ampersand.is_some() {
            self.s("&");
        }
        self.b(m.name.value);
        self.params(&m.parameter_list, indent)?;
        if let Some(r) = &m.return_type_hint {
            self.s(": ");
            self.hint(&r.hint)?;
        }
        match &m.body {
            MethodBody::Abstract(_) => self.s(";\n"),
            MethodBody::Concrete(b) => {
                self.s(" {\n");
                self.stmts(b.statements.iter(), indent + 1)?;
                self.close(indent);
                self.s("\n");
            }
        }
        Some(())
    }

    fn class(&mut self, c: &Class, indent: usize) -> R {
        self.attribute_lines(c.attribute_lists.iter(), indent)?;
        for (word, f) in [
            ("abstract ", (|m| matches!(m, Modifier::Abstract(_))) as fn(&Modifier) -> bool),
            ("final ", |m| matches!(m, Modifier::Final(_))),
            ("readonly ", |m| matches!(m, Modifier::Readonly(_))),
        ] {
            if c.modifiers.iter().any(f) {
                self.s(word);
            }
        }
        self.s("class ");
        self.b(c.name.value);
        if let Some(e) = &c.extends {
            self.s(" extends ");
            self.b(e.types.iter().next()?.value());
        }
        if let Some(im) = &c.implements {
            self.s(" implements ");
            for (i, t) in im.types.iter().enumerate() {
                if i != 0 {
                    self.s(", ");
                }
                self.b(plain(t.value()));
            }
        }
        self.s(" {\n");
        for m in c.members.iter() {
            self.indent(indent + 1);
            self.member_decl(m, indent + 1)?;
            self.s("\n");
        }
        self.close(indent);
        self.s("\n");
        Some(())
    }

    fn name_list<'a>(&mut self, word: &str, it: impl Iterator<Item = &'a [u8]>) {
        self.s(word);
        for (i, t) in it.enumerate() {
            if i != 0 {
                self.s(", ");
            }
            self.b(plain(t));
        }
    }

    /// The braces of a class-like declaration and its members, one per line.
    fn body<'a>(&mut self, members: impl Iterator<Item = &'a ClassLikeMember<'a>>, indent: usize) -> R {
        self.s(" {\n");
        for m in members {
            self.indent(indent + 1);
            self.member_decl(m, indent + 1)?;
            self.s("\n");
        }
        self.close(indent);
        Some(())
    }

    /// `new class(args) extends P implements I { … }`: the modifiers of an anonymous class are not printed.
    pub(super) fn anon_class(&mut self, a: &AnonymousClass, indent: usize) -> R {
        self.s("new ");
        self.attributes(a.attribute_lists.iter(), indent)?;
        self.s("class");
        if let Some(args) = a.argument_list.as_ref().filter(|l| l.arguments.iter().next().is_some()) {
            self.args(args, indent)?;
        }
        if let Some(e) = &a.extends {
            self.s(" extends ");
            self.b(e.types.iter().next()?.value());
        }
        if let Some(im) = &a.implements {
            self.name_list(" implements ", im.types.iter().map(|t| t.value()));
        }
        self.body(a.members.iter(), indent)
    }

    /// `{ get; final set { … } get => e; }` after a property or a promoted parameter. Parameters and attributes of
    /// a hook are not printed; `&get` shows as `private(set) get` (Zend's two flags share a bit).
    pub(super) fn hooks(&mut self, list: &PropertyHookList, indent: usize) -> R {
        self.s(" {\n");
        for hk in list.hooks.iter() {
            self.indent(indent + 1);
            if hk.ampersand.is_some() {
                self.s("private(set) ");
            }
            if hk.modifiers.iter().any(|m| matches!(m, Modifier::Final(_))) {
                self.s("final ");
            }
            self.b(hk.name.value);
            match &hk.body {
                PropertyHookBody::Abstract(_) => self.s(";\n"),
                PropertyHookBody::Concrete(PropertyHookConcreteBody::Block(b)) => {
                    self.s(" {\n");
                    self.stmts(b.statements.iter(), indent + 2)?;
                    self.indent(indent + 1);
                    self.s("}\n");
                }
                PropertyHookBody::Concrete(PropertyHookConcreteBody::Expression(e)) => {
                    self.s(" => ");
                    self.expr(e.expression, 0, indent + 1)?;
                    self.s(";\n");
                }
            }
        }
        self.indent(indent);
        self.s("}");
        Some(())
    }

    fn member_decl(&mut self, m: &ClassLikeMember, indent: usize) -> R {
        match m {
            ClassLikeMember::EnumCase(c) => {
                self.attribute_lines(c.attribute_lists.iter(), indent)?;
                self.s("case ");
                match &c.item {
                    EnumCaseItem::Unit(u) => self.b(u.name.value),
                    EnumCaseItem::Backed(b) => {
                        self.b(b.name.value);
                        self.s(" = ");
                        self.expr(b.value, 0, indent)?;
                    }
                }
                self.s(";");
            }
            ClassLikeMember::Property(Property::Hooked(h)) => {
                self.attribute_lines(h.attribute_lists.iter(), indent)?;
                self.visibility(h.modifiers.iter(), h.var.is_some(), true);
                if h.modifiers.iter().any(|m| matches!(m, Modifier::Readonly(_))) {
                    self.s("readonly ");
                }
                if let Some(t) = &h.hint {
                    self.hint(t)?;
                    self.s(" ");
                }
                match &h.item {
                    PropertyItem::Abstract(a) => self.b(a.variable.name),
                    PropertyItem::Concrete(c) => {
                        self.b(c.variable.name);
                        self.s(" = ");
                        self.expr(c.value, 0, indent + 1)?;
                    }
                }
                self.hooks(&h.hook_list, indent)?;
            }
            ClassLikeMember::TraitUse(u) => self.trait_use(u, indent)?,
            ClassLikeMember::Constant(k) => {
                self.attribute_lines(k.attribute_lists.iter(), indent)?;
                self.visibility(k.modifiers.iter(), true, false);
                self.s("const ");
                if let Some(h) = &k.hint {
                    self.hint(h)?;
                    self.s(" ");
                }
                for (i, item) in k.items.iter().enumerate() {
                    if i != 0 {
                        self.s(", ");
                    }
                    self.b(item.name.value);
                    self.s(" = ");
                    self.expr(item.value, 20, indent)?;
                }
                self.s(";");
            }
            ClassLikeMember::Property(Property::Plain(p)) => {
                self.attribute_lines(p.attribute_lists.iter(), indent)?;
                self.visibility(p.modifiers.iter(), p.var.is_some(), true);
                if p.modifiers.iter().any(|m| matches!(m, Modifier::Static(_))) {
                    self.s("static ");
                }
                if p.modifiers.iter().any(|m| matches!(m, Modifier::Readonly(_))) {
                    self.s("readonly ");
                }
                if let Some(h) = &p.hint {
                    self.hint(h)?;
                    self.s(" ");
                }
                for (i, item) in p.items.iter().enumerate() {
                    if i != 0 {
                        self.s(", ");
                    }
                    match item {
                        PropertyItem::Abstract(a) => self.b(a.variable.name),
                        PropertyItem::Concrete(c) => {
                            self.b(c.variable.name);
                            self.s(" = ");
                            self.expr(c.value, 0, indent + 1)?;
                        }
                    }
                }
                self.s(";");
            }
            ClassLikeMember::Method(f) => self.method(f, indent)?,
        }
        Some(())
    }

    fn trait_use(&mut self, u: &TraitUse, indent: usize) -> R {
        self.s("use ");
        for (i, t) in u.trait_names.iter().enumerate() {
            if i != 0 {
                self.s(", ");
            }
            self.b(plain(t.value()));
        }
        let TraitUseSpecification::Concrete(spec) = &u.specification else {
            self.s(";");
            return Some(());
        };
        self.s(" {\n");
        for a in spec.adaptations.iter() {
            self.indent(indent + 1);
            match a {
                TraitUseAdaptation::Precedence(p) => {
                    self.b(plain(p.method_reference.trait_name.value()));
                    self.s("::");
                    self.b(p.method_reference.method_name.value);
                    self.s(" insteadof ");
                    for (i, t) in p.trait_names.iter().enumerate() {
                        if i != 0 {
                            self.s(", ");
                        }
                        self.b(plain(t.value()));
                    }
                }
                TraitUseAdaptation::Alias(al) => {
                    match &al.method_reference {
                        TraitUseMethodReference::Identifier(l) => self.b(l.value),
                        TraitUseMethodReference::Absolute(r) => {
                            self.b(plain(r.trait_name.value()));
                            self.s("::");
                            self.b(r.method_name.value);
                        }
                    }
                    // (the parser hands `as final` over as an alias named final; to Zend it is a modifier with no text)
                    if al.visibility.is_none() && al.alias.as_ref().is_some_and(|n| n.value.eq_ignore_ascii_case(b"final")) {
                        self.s(";\n");
                        continue;
                    }
                    match &al.visibility {
                        Some(Modifier::Public(_)) => self.s(" as public"),
                        Some(Modifier::Protected(_)) => self.s(" as protected"),
                        Some(Modifier::Private(_)) => self.s(" as private"),
                        _ if al.alias.is_some() => self.s(" as"),
                        _ => {}
                    }
                    if let Some(name) = &al.alias {
                        self.s(" ");
                        self.b(name.value);
                    }
                }
            }
            self.s(";\n");
        }
        self.close(indent);
        Some(())
    }
}
