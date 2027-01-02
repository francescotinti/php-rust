//! HIR lowering of statements and the function/class hoist passes. Split out of `lower.rs` (step 61); behaviour is unchanged.

use mago_span::HasSpan;
use mago_syntax::ast::{
    DeclareBody,
    Expression, ForeachTarget, Function, Literal, Statement, StaticItem, Trait, Variable,
};

use crate::hir::{
    Case,
    GlobalBinding, GlobalItem, Line, StaticBinding, Stmt, StmtKind,
};

use super::*;

impl<'f> Lowerer<'f> {
    pub(super) fn lower_stmts(&mut self, stmts: &[Statement]) -> Result<Vec<Stmt>, LowerError> {
        let mut out = Vec::with_capacity(stmts.len());
        for s in stmts {
            if matches!(s, Statement::HaltCompiler(_)) { break; } // (S-195 lot 31: the rest of the unit is data)
            self.trait_dep_notes(s, &mut out); // (S-195 lot 37: a used trait that is `#[\Deprecated]`)
            if let Some(st) = self.lower_stmt(s)? {
                // (under ticks a bare `$x;` leaves no opcode: its tick folds into the one before, if any)
                let bare = matches!(s, Statement::Expression(es) if matches!(es.expression, Expression::Variable(Variable::Direct(_))));
                if super::php85::ticks::get() == 0 { out.push(st) } else if !bare { super::php85::ticks::split_echo(st, &mut out) }
            }
            self.link_notes(s, &mut out); // (lot 98: the deprecations of linking the class just declared)
            // declare(ticks): a tick after every statement but blocks and labels (S-195 lot 18).
            if super::php85::ticks::get() > 0
                && self.unit_file().as_ref() != &b"prelude"[..] // the prelude is seeded while a unit is being lowered
                && !matches!(s, Statement::OpeningTag(_) | Statement::ClosingTag(_) | Statement::Block(_) | Statement::Noop(_) | Statement::Label(_))
                // declarations and imports leave no opcode: their tick always folds into the one before
                && !matches!(s, Statement::Function(_) | Statement::Class(_) | Statement::Interface(_) | Statement::Trait(_) | Statement::Enum(_) | Statement::Use(_) | Statement::Namespace(_))
                // a deferred declaration is re-lowered from a snippet that repeats the directive: not a statement of the file
                && !(matches!(s, Statement::Declare(_)) && matches!(self.defer, DeferConf::No))
                && !out.last().is_some_and(super::php85::ticks::ends_in_tick)
            {
                out.push(super::php85::ticks::stmt(self.line_of(s.span())));
            }
        }
        Ok(out)
    }

    /// `Ok(None)` for nodes that carry no runtime statement (tags).
    fn lower_stmt(&mut self, stmt: &Statement) -> Result<Option<Stmt>, LowerError> {
        let line = self.line_of(stmt.span());
        let kind = match stmt {
            // `?>` consumes one trailing newline of the inline chunk that follows.
            Statement::ClosingTag(_) => {
                self.after_closing_tag = true;
                return Ok(None);
            }
            // `<?php` carries no runtime behaviour.
            Statement::OpeningTag(_) => return Ok(None),

            Statement::Inline(inline) => {
                let mut bytes: &[u8] = inline.value;
                // `?>` consumes one trailing newline (Zend lexer rule). The
                // flag covers a standalone `Statement::ClosingTag`; when `?>`
                // instead TERMINATES the previous statement (`echo $k ?>` with
                // no `;`, wp-includes/media-template.php), the parser absorbs
                // it as the terminator and no ClosingTag node exists — so also
                // check the two source bytes right before this inline chunk.
                let after_close = std::mem::take(&mut self.after_closing_tag) || {
                    let start = inline.span().start.offset as usize;
                    start >= 2 && self.file.contents.as_ref().get(start - 2..start) == Some(b"?>")
                };
                if after_close {
                    bytes = strip_one_newline(bytes);
                }
                StmtKind::InlineHtml(bytes.into())
            }
            Statement::Noop(_) => StmtKind::Nop,

            Statement::Echo(echo) => StmtKind::Echo(self.lower_expr_list(echo.values.iter())?),
            Statement::EchoTag(echo) => StmtKind::Echo(self.lower_expr_list(echo.values.iter())?),

            // `const A = 1, B = 2;` top-level / namespaced constant declaration
            // (step 51): register each under its fully-qualified name (so an
            // unqualified read inside the namespace finds it, like other decls).
            Statement::Constant(node) => {
                // `#[Attr]` on the declaration is shared by every `const A=1, B=2`
                // item; retain it per constant for ReflectionConstant.
                let attrs = self.lower_attributes(&node.attribute_lists, line)?;
                if !attrs.is_empty() && node.items.iter().count() > 1 {
                    return Err(LowerError::Fatal { message: "Cannot apply attributes to multiple constants at once".to_string(), line });
                }
                let mut items = Vec::new();
                for it in node.items.iter() {
                    let name = join_ns(&self.cur_namespace, it.name.value);
                    // (lot 96: also when it has none, for a redeclaration that fails not to give it its own)
                    self.const_attributes.push((name.clone(), attrs.clone()));
                    let value = self.lower_expr(it.value)?;
                    items.push((name, value));
                }
                StmtKind::ConstDecl(items)
            }

            Statement::Expression(es) => StmtKind::Expr(self.expr_stmt(es.expression)?),
            Statement::Block(block) => StmtKind::Block(self.lower_stmts(block.statements.as_slice())?),

            Statement::If(node) => {
                let cond = self.lower_expr(node.condition)?;
                let then = self.lower_stmts(node.body.statements())?;
                let mut elseifs = Vec::new();
                for (econd, ebody) in node.body.else_if_clauses() {
                    elseifs.push((self.lower_expr(econd)?, self.lower_stmts(ebody)?));
                }
                let otherwise = match node.body.else_statements() {
                    Some(s) => self.lower_stmts(s)?,
                    None => Vec::new(),
                };
                StmtKind::If {
                    cond,
                    then,
                    elseifs,
                    otherwise,
                }
            }

            Statement::While(node) => StmtKind::While {
                cond: self.lower_expr(node.condition)?,
                body: self.lower_stmts(node.body.statements())?,
            },

            Statement::DoWhile(node) => StmtKind::DoWhile {
                body: self.lower_stmts(std::slice::from_ref(node.statement))?,
                cond: self.lower_expr(node.condition)?,
            },

            Statement::For(node) => StmtKind::For {
                init: self.lower_expr_list(node.initializations.iter())?,
                cond: self.lower_expr_list(node.conditions.iter())?,
                step: self.lower_expr_list(node.increments.iter())?,
                body: self.lower_stmts(node.body.statements())?,
            },

            Statement::Foreach(node) => {
                let iter = self.lower_expr(node.expression)?;
                let (key_target, value_target) = match &node.target {
                    ForeachTarget::Value(v) => (None, v.value),
                    ForeachTarget::KeyValue(kv) => (Some(kv.key), kv.value),
                };
                // `as [$a,$b]` / `as list(...)` / a writable place: bind the
                // element to a temp and assign at the top of the body (step 51).
                let (value, by_ref, value_prelude) =
                    match self.foreach_destructure(value_target, line)? {
                        Some((temp, stmt, r)) => (temp, r, Some(stmt)),
                        None => {
                            let (v, r) = self.foreach_value_slot(value_target, line)?;
                            (v, r, None)
                        }
                    };
                let (key, key_prelude) = match key_target {
                    None => (None, None),
                    Some(k) => {
                        let (slot, pre) = self.foreach_key_slot(k, line)?;
                        (Some(slot), pre)
                    }
                };
                let mut body = self.lower_stmts(node.body.statements())?;
                // PHP assigns the VALUE before the KEY (observable when both
                // land in the same container), so the value prelude runs first.
                if let Some(stmt) = key_prelude {
                    body.insert(0, stmt);
                }
                if let Some(stmt) = value_prelude {
                    body.insert(0, stmt);
                }
                StmtKind::Foreach {
                    iter,
                    key,
                    value,
                    by_ref,
                    body,
                }
            }

            Statement::Switch(node) => {
                let subject = self.lower_expr(node.expression)?;
                let mut cases = Vec::new();
                for c in node.body.cases() {
                    let test = match c.expression() {
                        Some(e) => Some(self.lower_expr(e)?),
                        None => None,
                    };
                    let body = self.lower_stmts(c.statements())?;
                    cases.push(Case { test, body });
                }
                StmtKind::Switch { subject, cases }
            }

            Statement::Unset(node) => {
                let mut places = Vec::new();
                for v in node.values.iter() {
                    if matches!(v, Expression::Access(mago_syntax::ast::Access::StaticProperty(_))) {
                        // "Attempt to unset static property" is not modelled: refused, as before the bare place existed.
                        return Err(LowerError::Unsupported { what: "assignment target", line });
                    }
                    places.push(self.lower_place(v, line)?);
                }
                StmtKind::Unset(places)
            }

            Statement::Global(node) => {
                let mut items = Vec::new();
                for v in node.variables.iter() {
                    let name = match v {
                        Variable::Direct(d) => strip_dollar(d.name),
                        // `global $$x` / `global ${expr}`: the NAME is a
                        // runtime value — carry its expression and bind at
                        // execution (wp-cli's wp-config import).
                        _ => {
                            let name = self.lower_variable_name(v, line)?;
                            items.push(GlobalItem::Dyn(name));
                            continue;
                        }
                    };
                    // Local-frame slot for the alias, plus a (pre-registered)
                    // global-frame slot for the cell it aliases (D-12.2/D-12.4).
                    let local = self.slot_for(name);
                    let global = self.globals.slot_for(name);
                    items.push(GlobalItem::Static(GlobalBinding {
                        local,
                        global,
                        name: name.to_vec().into_boxed_slice(),
                    }));
                }
                StmtKind::Global(items)
            }

            Statement::Declare(node) => {
                // Pick up `strict_types=N`; other directives (ticks/encoding) have
                // no observable effect in this runtime (D-16.1).
                let ticks_before = super::php85::ticks::get();
                for item in node.items.iter() {
                    if item.name.value.eq_ignore_ascii_case(b"strict_types") {
                        if let Expression::Literal(Literal::Integer(i)) = item.value {
                            self.strict = i.value == Some(1);
                        }
                    } else if item.name.value.eq_ignore_ascii_case(b"ticks") {
                        if let Expression::Literal(Literal::Integer(i)) = item.value {
                            super::php85::ticks::set(i.value.unwrap_or(0) as u32);
                        }
                    }
                }
                // `declare(...);` carries the following statement as its body (for
                // `strict_types` that is the `;` → a no-op); lower it through.
                match &node.body {
                    DeclareBody::Statement(s) => {
                        let r = self.lower_stmt(s);
                        if matches!(s, Statement::Block(_)) {
                            super::php85::ticks::set(ticks_before); // the block form scopes the directive
                        }
                        return r;
                    }
                    DeclareBody::ColonDelimited(_) => {
                        return Err(LowerError::Unsupported {
                            what: "declare block body",
                            line,
                        })
                    }
                }
            }

            Statement::Static(node) => {
                let mut bindings = Vec::new();
                for item in node.items.iter() {
                    let (var, init) = match item {
                        StaticItem::Abstract(a) => (&a.variable, None),
                        StaticItem::Concrete(c) => {
                            (&c.variable, Some(self.lower_expr(c.value)?))
                        }
                    };
                    let name = strip_dollar(var.name);
                    let slot = self.slot_for(name);
                    let id = self.static_count;
                    self.static_count += 1;
                    bindings.push(StaticBinding { slot, id, init, name: name.into() });
                }
                StmtKind::StaticVar(bindings)
            }

            Statement::Break(node) => StmtKind::Break(self.lower_level(node.level, line)?),
            Statement::Continue(node) => StmtKind::Continue(self.lower_level(node.level, line)?),

            Statement::Return(node) => match node.value {
                // Inside a `function &f()`, `return <lvalue>` returns a reference
                // to the place (D-13.2/D-13.3). A non-lvalue (or bare `return;`)
                // stays a value return; the runtime emits the by-ref Notice.
                Some(e) if self.fn_by_ref && is_returnable_lvalue(e) => {
                    StmtKind::ReturnRef(self.lower_place(e, line)?)
                }
                Some(e) => StmtKind::Return(Some(self.lower_expr(e)?)),
                None => StmtKind::Return(None),
            },

            // A function declaration carries no runtime behaviour: the top-level
            // ones were already hoisted into `functions`. A declaration that was
            // *not* hoisted is nested inside a branch/block — PHP defines it
            // conditionally, which is outside step 8 scope.
            Statement::Function(func) => {
                let key = join_ns(&self.cur_namespace, func.name.value).to_ascii_lowercase();
                if self.fn_index.get(&key).is_some_and(|&i| !crate::disabled_fns::gone(&self.functions[i].file, &key)) {
                    // Already hoisted (a top-level declaration): the hoist pass
                    // compiled it, so the statement itself is a no-op here.
                    return Ok(None);
                }
                // A *conditional* declaration (inside a branch/block): compile its
                // body now (appended past the hoisted watermark) and emit a runtime
                // `DeclareFn` that registers it when this statement is reached.
                let decl = self.lower_function(func)?;
                let idx = self.functions.len();
                self.functions.push(std::rc::Rc::new(decl));
                self.conditional_fns.insert(idx);
                StmtKind::DeclareFn(idx)
            }

            // A class declaration: the top-level ones were already hoisted into
            // `classes` (step 19, D-19.3), so the statement is a no-op. A class
            // nested inside a branch/block was *not* hoisted (its name is absent
            // from `class_index`); compile its body now (appended past the hoisted
            // watermark) and emit a runtime `DeclareClass` that registers its name
            // when this statement is reached — PHP's conditional class declaration.
            Statement::Class(class) => {
                let key = join_ns(&self.cur_namespace, class.name.value).to_ascii_lowercase();
                if self.class_index.contains_key(&key)
                    && self.hoisted_class_spans.contains(&class.span().start.offset)
                {
                    // The hoisted declaration's OWN statement: already lowered
                    // and registered by the hoist — a no-op here. Identified
                    // by span, never by name: any OTHER statement of an
                    // in-use name (same-unit duplicate, a duplicate inside a
                    // branch/function body, or a seed class re-declared by a
                    // re-included file — bug63741) falls through and is
                    // lowered fresh, so its conditional `Op::DeclareClass`
                    // either registers it (seed copy never declared) or
                    // raises Zend's redeclaration fatal when reached.
                    return Ok(None);
                }
                if let Some(&(_, idx)) = self.late_decls.iter().find(|l| l.0 == class.span().start.offset) { return Ok(Some(Stmt { line, kind: StmtKind::DeclareClass(idx) })); }
                let ctx = self.save_body_ctx();
                match self.lower_class(class) {
                    Ok(decl) => StmtKind::DeclareClass(self.push_conditional_class(decl)),
                    // An unresolvable (post-autoload) supertype: bind at this
                    // statement's execution instead, exactly as Zend skips early
                    // binding then (a hoisted declaration lands here too — its
                    // reserved name was dropped by `lower_class_bodies`).
                    Err(LowerError::UndefinedClass { name, .. }) if self.deferrable(&name) => {
                        self.restore_body_ctx(ctx);
                        let fqn = join_ns(&self.cur_namespace, class.name.value);
                        StmtKind::DeclareDeferred(self.push_deferred(
                            class.span(),
                            fqn,
                            "class",
                            false,
                        ))
                    }
                    Err(e) => return Err(e),
                }
            }
            Statement::Interface(iface) => {
                let key = join_ns(&self.cur_namespace, iface.name.value).to_ascii_lowercase();
                if self.class_index.contains_key(&key)
                    && self.hoisted_class_spans.contains(&iface.span().start.offset)
                {
                    // No-op only for the hoisted statement itself (by span) —
                    // a duplicate falls through to the runtime declare, like
                    // the Class arm above.
                    return Ok(None);
                }
                if let Some(&(_, idx)) = self.late_decls.iter().find(|l| l.0 == iface.span().start.offset) { return Ok(Some(Stmt { line, kind: StmtKind::DeclareClass(idx) })); }
                let ctx = self.save_body_ctx();
                match self.lower_interface(iface) {
                    Ok(decl) => StmtKind::DeclareClass(self.push_conditional_class(decl)),
                    Err(LowerError::UndefinedClass { name, .. }) if self.deferrable(&name) => {
                        self.restore_body_ctx(ctx);
                        let fqn = join_ns(&self.cur_namespace, iface.name.value);
                        StmtKind::DeclareDeferred(self.push_deferred(
                            iface.span(),
                            fqn,
                            "interface",
                            false,
                        ))
                    }
                    Err(e) => return Err(e),
                }
            }
            Statement::Enum(en) => {
                let key = join_ns(&self.cur_namespace, en.name.value).to_ascii_lowercase();
                if self.class_index.contains_key(&key)
                    && self.hoisted_class_spans.contains(&en.span().start.offset)
                {
                    // No-op only for the hoisted statement itself (by span) —
                    // a duplicate falls through to the runtime declare, like
                    // the Class arm above.
                    return Ok(None);
                }
                if let Some(&(_, idx)) = self.late_decls.iter().find(|l| l.0 == en.span().start.offset) { return Ok(Some(Stmt { line, kind: StmtKind::DeclareClass(idx) })); }
                let ctx = self.save_body_ctx();
                match self.lower_enum(en) {
                    Ok(decl) => StmtKind::DeclareClass(self.push_conditional_class(decl)),
                    Err(LowerError::UndefinedClass { name, .. }) if self.deferrable(&name) => {
                        self.restore_body_ctx(ctx);
                        let fqn = join_ns(&self.cur_namespace, en.name.value);
                        StmtKind::DeclareDeferred(self.push_deferred(en.span(), fqn, "enum", false))
                    }
                    Err(e) => return Err(e),
                }
            }
            // A trait declaration: the top-level ones were lowered into
            // `self.traits` and flattened into their consumers at lowering time
            // (step 21) — a no-op here. A trait inside a branch (the
            // if/else-per-dependency-version pattern) is lowered NOW and
            // registered at run time via `DeclareTrait`, so later units can
            // `use` whichever variant the executed branch declared.
            Statement::Trait(t) => {
                // S-72.6: chiave FQN come in lower_traits.
                let key = join_ns(&self.cur_namespace, t.name.value).to_ascii_lowercase();
                if self.traits.contains_key(&key) {
                    return Ok(None); // top-level, already hoisted
                }
                let mut asts: rustc_hash::FxHashMap<Vec<u8>, &Trait> = Default::default();
                asts.insert(key.clone(), t);
                let mut in_progress: rustc_hash::FxHashSet<Vec<u8>> = Default::default();
                self.resolve_trait(&key, &asts, &mut in_progress)?;
                // Detach from the compile-time table (only the executed branch
                // may register it; a sibling same-name branch re-lowers).
                let lowered = self.traits.remove(&key).expect("resolve_trait registered it");
                let idx = self.conditional_traits.len();
                self.conditional_traits.push((key, lowered));
                StmtKind::DeclareTrait(idx)
            }

            // `try { } catch (T $e) { } finally { }` (step 20). Each catch's type
            // hint is a single class or a `A | B` union (collected to names); its
            // variable is optional (`catch (T)`); finally is optional.
            Statement::Try(node) => {
                let body = self.lower_stmts(node.block.statements.as_slice())?;
                let mut catches = Vec::with_capacity(node.catch_clauses.len());
                for c in node.catch_clauses.iter() {
                    let mut types = Vec::new();
                    collect_catch_types(self, &c.hint, line, &mut types)?;
                    let var = c
                        .variable
                        .as_ref()
                        .map(|d| self.slot_for(strip_dollar(d.name)));
                    let cbody = self.lower_stmts(c.block.statements.as_slice())?;
                    catches.push(crate::hir::CatchClause {
                        types,
                        var,
                        body: cbody,
                    });
                }
                let finally = match &node.finally_clause {
                    Some(f) => self.lower_stmts(f.block.statements.as_slice())?,
                    None => Vec::new(),
                };
                StmtKind::Try {
                    body,
                    catches,
                    finally,
                }
            }

            // `goto label;` / `label:` (step 45). Both carry a `LocalIdentifier`
            // whose `value` is the raw label bytes. Validity (label defined, no
            // jump into a loop/switch) is checked in a later compile-time pass
            // over the lowered body; here we just record the marker / jump.
            Statement::Goto(node) => {
                StmtKind::Goto(node.label.value.to_vec().into_boxed_slice())
            }
            Statement::Label(node) => {
                StmtKind::Label(node.name.value.to_vec().into_boxed_slice())
            }

            // `namespace Foo;` / `namespace Foo { ... }` (step 50). Names were
            // already hoisted fully-qualified; here we lower the block's executable
            // body with the namespace + its `use` imports active, then restore the
            // surrounding scope. Declarations inside lower to no-ops, as ever.
            Statement::Namespace(ns) => {
                let body = ns.statements().as_slice();
                let saved_ns =
                    std::mem::replace(&mut self.cur_namespace, ns_name_of(ns.name.as_ref()));
                let saved_c = std::mem::take(&mut self.use_classes);
                let saved_f = std::mem::take(&mut self.use_functions);
                let saved_k = std::mem::take(&mut self.use_consts);
                self.collect_uses(body);
                let lowered = self.lower_stmts(body);
                self.cur_namespace = saved_ns;
                self.use_classes = saved_c;
                self.use_functions = saved_f;
                self.use_consts = saved_k;
                StmtKind::Block(lowered?)
            }

            // `use A\B;` / `use A\B as C;` / grouped / `use function|const` (step 50):
            // a compile-time import, already recorded into the `use_*` tables when
            // the enclosing scope was entered (`collect_uses`). No runtime effect.
            Statement::Use(_) => StmtKind::Nop,

            _ => {
                return Err(LowerError::Unsupported {
                    what: stmt_variant_name(stmt),
                    line,
                })
            }
        };
        Ok(Some(Stmt { line, kind }))
    }

    /// `break`/`continue` level: optional, must be a constant integer >= 1.
    fn lower_level(
        &self,
        level: Option<&Expression>,
        line: Line,
    ) -> Result<u32, LowerError> {
        match level {
            None => Ok(1),
            Some(Expression::Literal(Literal::Integer(i))) => match i.value {
                Some(v) if v >= 1 && v <= u32::MAX as u64 => Ok(v as u32),
                _ => Err(LowerError::Unsupported {
                    what: "break/continue level",
                    line,
                }),
            },
            Some(_) => Err(LowerError::Unsupported {
                what: "non-constant break/continue level",
                line,
            }),
        }
    }

    // --- functions ---

    /// Lower a top-level function declaration and register it in the function
    /// table. A duplicate name is a redeclaration (PHP fatal), reported as an
    /// unsupported construct so the phpt-runner skips it rather than crashing.
    pub(super) fn hoist_function(&mut self, func: &Function) -> Result<(), LowerError> {
        let mut decl = self.lower_function(func)?;
        if decl.name.as_ref() == b"__clone_fn" {
            decl.name = b"clone"[..].into(); // (the prelude's `clone` function, PHP 8.5)
        }
        let key = decl.name.to_ascii_lowercase();
        if let Some(old) = self.fn_index.get(&key).map(|&i| &self.functions[i]).filter(|f| !crate::disabled_fns::gone(&f.file, &key)) { // (lot 99)
            if old.file != decl.file || &*old.file == b"prelude" {
                return Err(LowerError::Unsupported { what: "function redeclaration", line: decl.line });
            }
            // zend_begin_func_decl: the second declaration of one file is refused while compiling.
            let message = format!("Cannot redeclare function {}() (previously declared in {}:{})", String::from_utf8_lossy(&decl.name), String::from_utf8_lossy(&old.file), old.line);
            return Err(LowerError::Fatal { message, line: decl.line });
        }
        let idx = self.functions.len();
        self.fn_index.insert(key, idx);
        self.functions.push(std::rc::Rc::new(decl));
        Ok(())
    }

    /// Append a conditionally-declared class/interface/enum body to the global
    /// class table (past the hoisted watermark) and record its index as conditional,
    /// returning that index for the emitted [`StmtKind::DeclareClass`]. Its name is
    /// deliberately *not* inserted into `class_index`, so it stays unresolvable by
    /// name until its `DeclareClass` runs (mirrors `conditional_fns`).
    fn push_conditional_class(&mut self, decl: ClassDecl) -> usize {
        let idx = self.classes.len();
        self.classes.push(std::rc::Rc::new(decl));
        self.conditional_classes.insert(idx);
        idx
    }

    // --- classes (step 19) ---

    /// Hoist class/interface/enum declarations across all namespace blocks in two
    /// global passes (step 19/50): first reserve every name (as a fully-qualified
    /// name → index) so a method body / `new` / `extends` may reference a class
    /// declared later in *any* namespace, then lower each body now that all names
    /// resolve (D-19.3). Names are reserved in the same order the bodies are
    /// pushed, so each reserved index equals its eventual position in `classes`.
    pub(super) fn hoist_classes(&mut self, stmts: &[Statement]) -> Result<(), LowerError> {
        let base = self.classes.len();
        let mut counter = 0usize;
        self.for_blocks(stmts, |lo, body| lo.reserve_class_names(body, &mut counter))?;
        self.for_blocks(stmts, |lo, body| lo.lower_class_bodies(body))?;
        self.demote_unbindable_chains(base);
        Ok(())
    }

    /// WP-69 S-69.1: demotion CASCADES. Zend early-binds a declaration only
    /// when its whole supertype chain is compile-time bindable, so a body
    /// lowered against a reserved supertype that was *later* demoted (its own
    /// supertype being unresolvable) must be dropped from hoisting too — its
    /// declaration statement then re-attempts and defers to run time, where
    /// the autoload fires in Zend's order and may SHADOW the intra-file
    /// declaration (fixture s69-deep). Runs to a fixpoint after all namespace
    /// blocks: a demotion in a later block can unbind a class lowered in an
    /// earlier one. Only this unit's entries (`>= base`) participate — a
    /// supertype resolved into the seed is already declared at run time.
    fn demote_unbindable_chains(&mut self, base: usize) {
        loop {
            let mut demote: Vec<usize> = Vec::new();
            for i in base..self.classes.len() {
                if self.conditional_classes.contains(&i) {
                    continue;
                }
                let d = &self.classes[i];
                let unbindable = d
                    .parent
                    .is_some_and(|p| p >= base && self.conditional_classes.contains(&p))
                    || d.interfaces
                        .iter()
                        .any(|&p| p >= base && self.conditional_classes.contains(&p));
                if unbindable {
                    demote.push(i);
                }
            }
            if demote.is_empty() {
                return;
            }
            for i in demote {
                let (key, line) = {
                    let d = &self.classes[i];
                    (d.name.to_ascii_lowercase(), d.line)
                };
                self.class_index.remove(&key);
                self.conditional_classes.insert(i);
                // M-70.3 (WP-70, documented load-bearing): the demoted
                // statement's span STAYS in `hoisted_class_spans` — the main
                // pass's no-op is CONJUNCTIVE (span ∈ set AND name ∈
                // class_index), and the `remove` above breaks the second leg,
                // so the statement falls through and re-lowers (deferring).
                // Removing the span here would need a span-by-index reverse
                // map for no behavioral change.
                self.classes[i] = std::rc::Rc::new(self.placeholder_class(i, line));
            }
        }
    }

    /// Reserve `class_index` entries for every class/interface/enum in one
    /// namespace block. `counter` is the running global declaration count so the
    /// reserved index matches the order bodies are later pushed.
    fn reserve_class_names(
        &mut self,
        stmts: &[Statement],
        counter: &mut usize,
    ) -> Result<(), LowerError> {
        for s in stmts {
            let (name, span) = match s {
                Statement::Class(c) => (c.name.value, c.span()),
                Statement::Interface(i) => (i.name.value, i.span()),
                Statement::Enum(e) => (e.name.value, e.span()),
                _ => continue,
            };
            let key = join_ns(&self.cur_namespace, name).to_ascii_lowercase();
            // An in-use name (a same-unit duplicate, or a seed/prelude class
            // being re-declared by this unit) is NOT hoisted: Zend compiles
            // the duplicate and fatals only when its DECLARE executes — the
            // statement is left to the main pass (WP-69, dup-top/bug63741
            // family). First declaration wins the reservation.
            if let Some(&ci) = self.class_index.get(&key) {
                // E-71.H1 (WP-72): skipping the hoist because a CONDITIONAL
                // seed occupies the name is a runtime-state (hoist-timing)
                // decision — flag the unit impure for the cache gate.
                self.note_seed_super(&key, ci);
                continue;
            }
            self.hoisted_class_spans.insert(span.start.offset);
            // Offset by the current table length so user classes follow the
            // injected built-in exception prelude (step 20).
            self.class_index.insert(key, self.classes.len() + *counter);
            *counter += 1;
        }
        Ok(())
    }

    /// The stand-in occupying a demoted-from-hoisting declaration's reserved
    /// class-table slot (see [`Self::lower_class_bodies`]): its `\0`-prefixed
    /// name is unreachable from PHP source and, being conditional, it is never
    /// registered by name — it exists only to keep later reserved ids aligned.
    fn placeholder_class(&self, idx: usize, line: Line) -> ClassDecl {
        ClassDecl {
            name: format!("\0deferred\0{idx}").into_bytes().into(),
            doc: None,
            file: self.unit_file(),
            parent: None,
            interfaces: Vec::new(),
            is_abstract: true,
            is_final: false,
            is_readonly: false,
            is_interface: false,
            props: Vec::new(),
            static_props: Vec::new(),
            consts: Vec::new(),
            methods: Vec::new(),
            abstract_methods: Vec::new(),
            abstract_sigs: Vec::new(),
            is_enum: false,
            enum_backing: None,
            enum_cases: Vec::new(),
            attributes: Vec::new(),
            uses_traits: Vec::new(),
            line,
            end_line: line,
        }
    }

    /// Lower the bodies of every class/interface/enum in one namespace block and
    /// append them to `classes`, in declaration order (matching reservation).
    /// A body whose supertype is unresolvable *and deferrable* (see
    /// [`super::DeferPolicy`]) is demoted from hoisting — exactly Zend, which
    /// skips early binding then: its reserved name is dropped (so the main
    /// pass's declaration statement re-attempts and defers to run time) and an
    /// unreachable placeholder keeps the reserved indices of the classes after
    /// it aligned.
    fn lower_class_bodies(&mut self, stmts: &[Statement]) -> Result<(), LowerError> {
        for s in stmts {
            let (name, span) = match s {
                Statement::Class(c) => (c.name.value, c.span()),
                Statement::Interface(i) => (i.name.value, i.span()),
                Statement::Enum(e) => (e.name.value, e.span()),
                _ => continue,
            };
            // A statement the reservation skipped (in-use name): not hoisted,
            // its runtime (re)declaration is lowered by the main pass. The
            // skip keeps reserved indices == positions in `classes`.
            if !self.hoisted_class_spans.contains(&span.start.offset) {
                continue;
            }
            let ctx = self.save_body_ctx();
            self.hoisting = true;
            let lowered = match s {
                Statement::Class(c) => self.lower_class(c),
                Statement::Interface(i) => self.lower_interface(i),
                Statement::Enum(e) => self.lower_enum(e),
                _ => unreachable!(),
            };
            self.hoisting = false;
            let decl = match lowered {
                Ok(d) if !self.late_bound(&d) => d,
                // (lot 51) Zend binds this one when its declaration executes. Lowered against supertypes that are all
                // there, it keeps its slot and only its NAME waits for the statement; with a supertype declared
                // further down it was lowered blind, and the statement lowers it again.
                Ok(d) => {
                    let idx = self.classes.len();
                    self.conditional_classes.insert(idx);
                    if d.parent.iter().chain(&d.interfaces).all(|&p| p < idx) {
                        // (the name stays known to this lowering, so that a class declared further down lowers
                        // against it; whether it is DECLARED when that one executes is the VM's check)
                        self.hoisted_class_spans.remove(&span.start.offset);
                        self.late_decls.push((span.start.offset, idx));
                        self.classes.push(std::rc::Rc::new(d));
                    } else {
                        self.restore_body_ctx(ctx);
                        let key = join_ns(&self.cur_namespace, name).to_ascii_lowercase();
                        self.class_index.remove(&key);
                        self.classes.push(std::rc::Rc::new(self.placeholder_class(idx, self.line_of(span))));
                    }
                    continue;
                }
                Err(LowerError::UndefinedClass { name: missing, .. })
                    if self.deferrable(&missing) =>
                {
                    self.restore_body_ctx(ctx);
                    let key = join_ns(&self.cur_namespace, name).to_ascii_lowercase();
                    self.class_index.remove(&key);
                    let idx = self.classes.len();
                    self.conditional_classes.insert(idx);
                    self.classes.push(std::rc::Rc::new(self.placeholder_class(idx, self.line_of(span))));
                    continue;
                }
                Err(e) => return Err(e),
            };
            self.classes.push(std::rc::Rc::new(decl));
        }
        Ok(())
    }

}
