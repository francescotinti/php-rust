//! HIR lowering of classes, interfaces, traits, enums, methods, properties, closures and arrow functions. Split out of `lower.rs` (step 61).
use rustc_hash::{FxHashMap as HashMap, FxHashSet as HashSet}; // S-192: FxHash for engine maps (RULEBOOK, internal hashing)

use mago_span::HasSpan;
use mago_syntax::ast::{
    AnonymousClass, ArrowFunction,
    Class, ClassLikeMember, Closure, Enum, EnumCaseItem, Extends, Function, Implements,
    FunctionLikeParameterList, Hint, Interface, MagicConstant, Method,
    MethodBody, Modifier, Property, PropertyHook, PropertyHookBody, PropertyHookConcreteBody,
    PropertyHookList, PropertyItem, Statement, Trait, TraitUse, TraitUseAdaptation,
    TraitUseMethodReference, TraitUseSpecification,
};

use crate::hir::{
    Capture, ClassDecl, ClassRef, Expr, ExprKind, FnDecl, Line, LoweredTrait, MethodDecl, Param,
    Place, PlaceBase, PlaceStep, PropDecl, Slot, Stmt, StmtKind, TypeHint,
    Visibility,
};


use super::*;

impl<'f> Lowerer<'f> {
    /// Lower every top-level `trait T { ... }` into [`Lowerer::traits`] (step 21).
    /// Each is resolved on demand (so a trait may `use` another declared later)
    /// with a cycle guard; nested `use` clauses are flattened in (D-21.8).
    pub(super) fn lower_traits(&mut self, stmts: &[Statement]) -> Result<(), LowerError> {
        let mut asts: HashMap<Vec<u8>, &Trait> = HashMap::default();
        self.name_clash(stmts)?;
        for s in stmts {
            if let Statement::Trait(t) = s {
                // S-72.6 (WP-72): the trait table is keyed by FQN — two
                // same-bare-name traits in different namespaces are distinct
                // (hk ArgumentTrait collision: the second silently never
                // registered and `use` bound the WRONG trait).
                let key = join_ns(&self.cur_namespace, t.name.value).to_ascii_lowercase();
                // H-70.4 (WP-70, oracle-pinned t4_redecl): a same-unit
                // duplicate trait is Zend's compile-time fatal at the SECOND
                // declaration, naming the first site — never "unsupported".
                if let Some(first) = asts.get(&key) {
                    return Err(LowerError::Fatal {
                        message: format!(
                            "Cannot redeclare trait {} (previously declared in {}:{})",
                            String::from_utf8_lossy(first.name.value),
                            String::from_utf8_lossy(&self.unit_file()),
                            self.line_of(first.span()),
                        ),
                        line: self.line_of(t.span()),
                    });
                }
                if let Some(&ci) = self.class_index.get(&key) {
                    // E-71.H1 (WP-72): rejecting on a CONDITIONAL seed entry is
                    // a runtime-state decision — flag the unit impure so the
                    // cache never serves this verdict cross-request.
                    self.note_seed_super(&key, ci);
                    return Err(LowerError::Unsupported {
                        what: "trait redeclaration",
                        line: self.line_of(t.span()),
                    });
                }
                asts.insert(key, t);
            }
        }
        let mut in_progress: HashSet<Vec<u8>> = HashSet::default();
        let names: Vec<Vec<u8>> = asts.keys().cloned().collect();
        for n in names {
            self.resolve_trait(&n, &asts, &mut in_progress)?;
        }
        Ok(())
    }

    /// Lower one trait into [`Lowerer::traits`], memoised. Resolves the trait's
    /// own `use` clauses first (so nested members are present), then flattens
    /// them in with the trait's own members taking precedence (step 21).
    pub(super) fn resolve_trait(
        &mut self,
        key: &[u8],
        asts: &HashMap<Vec<u8>, &Trait>,
        in_progress: &mut HashSet<Vec<u8>>,
    ) -> Result<(), LowerError> {
        if self.traits.contains_key(key) {
            return Ok(());
        }
        // Not in this unit's trait ASTs and not already seeded → surface it as an
        // undefined *class* so the include-time autoload retry (lower_unit) can
        // load the trait's file, then re-lower. The name is qualified with the
        // current namespace (best effort for a same-namespace trait).
        let t = match asts.get(key) {
            Some(t) => *t,
            None => {
                return Err(LowerError::UndefinedClass {
                    // `key` is already the FQN (S-72.6) — lowercase, which
                    // the composer classmap/case-insensitive FS tolerates.
                    name: Box::from(key),
                    kind: MissingSym::Trait,
                    line: 0,
                })
            }
        };
        let line = self.line_of(t.r#trait.span);
        if !in_progress.insert(key.to_vec()) {
            return Err(LowerError::Unsupported {
                what: "circular trait use",
                line,
            });
        }
        // No late binding inside trait bodies: a trait's members are copied
        // verbatim into consumers — possibly in *other* units, where a deferred
        // declaration's index into this unit's `deferred` table would dangle
        // (closures have a cross-unit shift mechanism; deferred decls do not).
        // An unresolvable supertype in a trait member therefore stays the
        // eager `UndefinedClass` (pre-late-binding behaviour). Restored below.
        let saved_defer = std::mem::replace(&mut self.defer, DeferConf::No);
        let mut methods = Vec::new();
        let mut props = Vec::new();
        let mut static_props = Vec::new();
        let mut consts = Vec::new();
        let mut abstract_methods: Vec<Box<[u8]>> = Vec::new(); let mut abstract_lsp = Vec::new();
        let mut uses: Vec<&TraitUse> = Vec::new();
        // Closures lowered while lowering this trait's own methods occupy a
        // contiguous range [clo_start, clo_end) in the unit closure table; captured
        // so a consumer in another unit can re-append and shift them.
        let clo_start = self.closures.len();
        // `__TRAIT__` in any method body resolves to this trait name (step 49).
        // `__CLASS__` inside a trait method is the *using* class in PHP, which is
        // unknown here (members are lowered once, then copied per consumer); it
        // lowers to the run-time `self::class` (`lower_magic_constant`).
        let saved_trait = self.cur_trait.replace(t.name.value.into());
        for member in t.members.iter() {
            match member {
                ClassLikeMember::Property(p) => {
                    self.lower_property(p, &mut props, &mut static_props, line)?
                }
                ClassLikeMember::Method(m) if matches!(m.body, MethodBody::Abstract(_)) => {
                    abstract_methods.push(m.name.value.into()); abstract_lsp.extend(self.lower_method(m, line, &mut Vec::new())?.lsp)
                }
                ClassLikeMember::Method(m) => {
                    let s0 = self.static_count as u32; let mut d = self.lower_method(m, line, &mut props)?; d.decl.statics = (s0, self.static_count as u32, 0); methods.push(d)
                }
                ClassLikeMember::Constant(c) => self.lower_class_const(c, &mut consts, line)?,
                ClassLikeMember::TraitUse(u) => uses.push(u),
                _ => {
                    return Err(LowerError::Unsupported {
                        what: "trait member",
                        line,
                    })
                }
            }
        }
        self.cur_trait = saved_trait;
        let trait_closures: Vec<FnDecl> = self.closures[clo_start..].to_vec();
        // Resolve any nested traits before flattening their members in.
        for u in &uses {
            for tn in u.trait_names.iter() {
                let nk = self.resolve_class(tn).to_ascii_lowercase();
                self.resolve_trait(&nk, asts, in_progress)?;
            }
        }
        let (own_m, own_p, own_s, own_c) = member_name_sets(&methods, &props, &static_props, &consts); self.trait_const_clash(&uses, &join_ns(&self.cur_namespace, t.name.value), &consts, line)?; self.trait_prop_clash(&uses, &join_ns(&self.cur_namespace, t.name.value), &props, &static_props, line)?;
        let mut t_methods = Vec::new();
        let mut t_props = Vec::new();
        let mut t_static = Vec::new();
        let mut t_consts = Vec::new();
        self.flatten_into(
            &uses,
            t.name.value,
            (&own_m, &own_p, &own_s, &own_c),
            (&mut t_methods, &mut t_props, &mut t_static, &mut t_consts),
            &mut abstract_methods,
            line,
        )?;
        // The trait's own members come first; members pulled in from nested
        // traits follow (PHP lists own properties before inherited-via-trait
        // ones). Precedence is already enforced inside flatten_into.
        methods.extend(t_methods);
        props.extend(t_props);
        static_props.extend(t_static);
        consts.extend(t_consts);
        in_progress.remove(key);
        self.defer = saved_defer; let dep = self.trait_dep_args(&t.attribute_lists, line)?; let was = self.cur_trait.replace(t.name.value.into()); let attributes = self.lower_attributes(&t.attribute_lists, line)?; self.cur_trait = was;
        self.traits.insert(
            key.to_vec(),
            LoweredTrait {
                name: join_ns(&self.cur_namespace, t.name.value),
                methods,
                props,
                static_props,
                consts,
                abstract_methods, abstract_lsp, dep, attributes,
                closures: trait_closures,
                closure_base: clo_start as u32,
                external: false, at: (self.unit_file().into(), line, self.line_of_end(t.span())),
            },
        );
        Ok(())
    }

    /// Copy the members of every trait named in `uses` into the four `out` vecs.
    /// Honours `insteadof`/`as` adaptations (D-21.6/7), gives the consumer's own
    /// declarations precedence (`own_*`, D-21.4), and raises the PHP collision
    /// fatal when two traits supply the same method unresolved (D-21.5). Reads
    /// `self.traits`, which the caller has ensured is fully resolved.
    #[allow(clippy::type_complexity)]
    fn flatten_into(
        &mut self,
        uses: &[&TraitUse],
        consumer_name: &[u8],
        own: (
            &HashSet<Vec<u8>>,
            &HashSet<Vec<u8>>,
            &HashSet<Vec<u8>>,
            &HashSet<Vec<u8>>,
        ),
        out: (
            &mut Vec<MethodDecl>,
            &mut Vec<PropDecl>,
            &mut Vec<crate::hir::StaticPropDecl>,
            &mut Vec<crate::hir::ClassConstDecl>,
        ),
        abstract_methods: &mut Vec<Box<[u8]>>,
        line: Line,
    ) -> Result<(), LowerError> {
        let (own_m, own_p, own_s, own_c) = own; self.adapt_rules(uses, consumer_name, line)?;
        let (methods, props, static_props, consts) = out;

        // --- collect adaptations across all `use` clauses ---
        // (trait_lc, method_lc) excluded by an `insteadof` (the losers).
        let mut excluded: HashSet<(Vec<u8>, Vec<u8>)> = HashSet::default();
        // `T::m as [vis] alias;` / `m as [vis] alias;` requests, applied last.
        struct Alias {
            trait_lc: Option<Vec<u8>>,
            method_lc: Vec<u8>,
            alias: Option<Box<[u8]>>,
            vis: Option<Visibility>, fin: bool,
            /// Source-case names, for PHP's fatal messages.
            trait_orig: Option<Vec<u8>>,
            method_orig: Vec<u8>,
        }
        let mut aliases: Vec<Alias> = Vec::new();
        for u in uses {
            if let TraitUseSpecification::Concrete(spec) = &u.specification {
                for ad in spec.adaptations.iter() {
                    match ad {
                        TraitUseAdaptation::Precedence(p) => {
                            let m_lc = p.method_reference.method_name.value.to_ascii_lowercase();
                            for loser in p.trait_names.iter() {
                                excluded
                                    .insert((self.resolve_class(loser).to_ascii_lowercase(), m_lc.clone()));
                            }
                        }
                        TraitUseAdaptation::Alias(a) => {
                            let (trait_lc, method_lc, trait_orig, method_orig) =
                                match &a.method_reference {
                                    TraitUseMethodReference::Absolute(abs) => (
                                        Some(self.resolve_class(&abs.trait_name).to_ascii_lowercase()),
                                        abs.method_name.value.to_ascii_lowercase(),
                                        Some(bare_last_segment(&abs.trait_name).to_vec()),
                                        abs.method_name.value.to_vec(),
                                    ),
                                    TraitUseMethodReference::Identifier(id) => {
                                        (None, id.value.to_ascii_lowercase(), None, id.value.to_vec())
                                    }
                                };
                            aliases.push(Alias {
                                trait_lc,
                                method_lc,
                                alias: a.alias.as_ref().filter(|id| a.visibility.is_some() || !id.value.eq_ignore_ascii_case(b"final")).map(|id| id.value.into()), // (the parser reads `as final` as an alias named "final")
                                vis: a.visibility.as_ref().filter(|m| !m.is_final()).map(visibility_of_modifier), fin: a.visibility.as_ref().is_some_and(|m| m.is_final()) || (a.visibility.is_none() && a.alias.as_ref().is_some_and(|id| id.value.eq_ignore_ascii_case(b"final"))),
                                trait_orig,
                                method_orig,
                            });
                        }
                    }
                }
            }
        }

        // --- flatten members, applying exclusions + collision detection ---
        let mut from_trait: HashMap<Vec<u8>, (Box<[u8]>, Box<[u8]>)> = HashMap::default();
        let mut order = php85::trait_order::Order::default(); // (lot 94)
        let mut seen_p = own_p.clone();
        let mut seen_s = own_s.clone();
        let mut seen_c = own_c.clone();
        for u in uses {
            for tn in u.trait_names.iter() {
                let tkey = self.resolve_class(tn).to_ascii_lowercase();
                let torig: Box<[u8]> = bare_last_segment(tn).into();
                // Unknown trait → surface as an undefined class (with its resolved
                // FQN) so lower_unit's autoload retry can load the trait's file.
                let lt = match self.traits.get(&tkey) {
                    Some(lt) => lt.clone(),
                    None => {
                        return Err(LowerError::UndefinedClass {
                            name: self.resolve_class(tn),
                            kind: MissingSym::Trait,
                            line,
                        })
                    }
                };
                // A trait seeded from another unit carries its own closures: append
                // them to this unit's table and shift the method bodies' closure
                // indices by the append offset (cross-unit trait-closure fix).
                let mshift: i32 = if lt.external && !lt.closures.is_empty() {
                    let delta = self.closures.len() as i32 - lt.closure_base as i32;
                    for mut c in lt.closures.iter().cloned() {
                        c.closure_shift = delta;
                        self.closures.push(c);
                    }
                    delta
                } else {
                    0
                };
                for m in &lt.methods {
                    let m_lc = m.decl.name.to_ascii_lowercase();
                    // `insteadof` loser, or the consumer overrides it → drop.
                    if excluded.contains(&(tkey.clone(), m_lc.clone())) || own_m.contains(&m_lc) {
                        continue;
                    }
                    if let Some((a_trait, a_method)) = from_trait.get(&m_lc) { if methods.iter().any(|x| php85::trait_checks::same_method(x, m)) { continue; }
                        return Err(LowerError::Fatal {
                            message: format!(
                                "Trait method {}::{} has not been applied as {}::{}, \
                                 because of collision with {}::{}",
                                String::from_utf8_lossy(&torig),
                                String::from_utf8_lossy(&m.decl.name),
                                String::from_utf8_lossy(consumer_name),
                                String::from_utf8_lossy(&m.decl.name),
                                String::from_utf8_lossy(a_trait),
                                String::from_utf8_lossy(a_method),
                            ),
                            line,
                        });
                    }
                    from_trait.insert(m_lc.clone(), (torig.clone(), m.decl.name.clone())); order.insert(m_lc, (tkey.clone(), m.decl.name.to_ascii_lowercase(), usize::MAX));
                    let mut m = m.clone();
                    m.decl.closure_shift = mshift; self.own_statics(&mut m.decl);
                    methods.push(m);
                }
                for p in &lt.props {
                    if seen_p.insert(p.name.to_ascii_lowercase()) {
                        props.push(p.clone());
                    }
                }
                for s in &lt.static_props {
                    if seen_s.insert(s.name.to_ascii_lowercase()) {
                        static_props.push(s.clone());
                    }
                }
                for c in &lt.consts {
                    if seen_c.insert(c.name.to_ascii_lowercase()) {
                        consts.push(c.clone());
                    }
                }
                abstract_methods.extend(lt.abstract_methods.iter().cloned());
            }
        }

        // --- apply `as` aliases (sourced straight from the trait table) ---
        for (an, a) in aliases.iter().enumerate() {
            let src = self.find_trait_method(uses, a.trait_lc.as_deref(), &a.method_lc);
            let mut src = match src {
                Some(s) => s,
                None => {
                    if let Some(tl) = &a.trait_lc {
                        if !self.traits.contains_key(tl.as_slice()) {
                            let t = a.trait_orig.as_deref().unwrap_or(tl);
                            let t = String::from_utf8_lossy(t);
                            // A known CLASS in `as`/`insteadof` has its own fatal.
                            // E-71.H1: the message choice reads the registry —
                            // on a conditional seed it is runtime state, flag it.
                            let message = if let Some(&ci) = self.class_index.get(tl.as_slice()) {
                                self.note_seed_super(tl.as_slice(), ci);
                                format!("Class {t} is not a trait, Only traits may be used in 'as' and 'insteadof' statements")
                            } else {
                                format!("Could not find trait {t}")
                            };
                            return Err(LowerError::Fatal { message, line });
                        }
                    }
                    // An ABSTRACT trait method is aliasable: the alias adds a
                    // new abstract requirement under the alias name (bug69084);
                    // the original requirement stays.
                    let is_abstract = if let Some(tl) = &a.trait_lc {
                        self.traits.get(tl.as_slice()).is_some_and(|lt| {
                            lt.abstract_methods
                                .iter()
                                .any(|n| n.to_ascii_lowercase() == a.method_lc)
                        })
                    } else {
                        uses.iter().any(|u| {
                            u.trait_names.iter().any(|tn| {
                                self.traits
                                    .get(&self.resolve_class(tn).to_ascii_lowercase())
                                    .is_some_and(|lt| {
                                        lt.abstract_methods
                                            .iter()
                                            .any(|n| n.to_ascii_lowercase() == a.method_lc)
                                    })
                            })
                        })
                    };
                    if is_abstract {
                        if let Some(new_name) = &a.alias {
                            abstract_methods.push(new_name.clone());
                        }
                        continue;
                    }
                    // PHP's link-time fatals, verbatim (zend_inheritance.c):
                    // the explicit `T::m` form has its own wording.
                    let morig = String::from_utf8_lossy(&a.method_orig).into_owned();
                    let message = if let Some(t) = &a.trait_orig {
                        format!(
                            "An alias was defined for {}::{} but this method does not exist",
                            String::from_utf8_lossy(t),
                            morig
                        )
                    } else {
                        match &a.alias {
                            Some(new_name) => format!(
                                "An alias ({}) was defined for method {}(), but this method does not exist",
                                String::from_utf8_lossy(new_name),
                                morig
                            ),
                            None => format!(
                                "The modifiers of the trait method {morig}() are changed, but this method does not exist. Error"
                            ),
                        }
                    };
                    return Err(LowerError::Fatal { message, line });
                }
            };
            match &a.alias {
                Some(new_name) => {
                    src.decl.name = new_name.clone(); src.is_final |= a.fin;
                    if let Some(v) = a.vis {
                        src.visibility = v;
                    } else if a.fin && src.visibility == Visibility::Private && !src.decl.name.eq_ignore_ascii_case(b"__construct") { super::dollar_brace::note_compile(line, line, true, "Private methods cannot be final as they are never overridden by other classes".to_string()); }
                    self.alias_clash(uses, &from_trait, (a.trait_lc.as_deref(), &a.method_orig), new_name, consumer_name, line)?; methods.retain(|m| !m.decl.name.eq_ignore_ascii_case(new_name));
                    order.insert(new_name.to_ascii_lowercase(), (a.trait_lc.clone().unwrap_or_default(), a.method_lc.clone(), an));
                    self.own_statics(&mut src.decl); methods.push(src);
                }
                None => {
                    if a.vis.is_some() || a.fin {
                        if let Some(m) = methods
                            .iter_mut()
                            .find(|m| m.decl.name.to_ascii_lowercase() == a.method_lc)
                        {
                            if let Some(v) = a.vis { m.visibility = v; } else if m.visibility == Visibility::Private && !m.decl.name.eq_ignore_ascii_case(b"__construct") { super::dollar_brace::note_compile(line, line, true, "Private methods cannot be final as they are never overridden by other classes".to_string()); } m.is_final |= a.fin;
                        }
                    }
                }
            }
        }
        self.sort_trait_methods(uses, &order, methods); Ok(())
    }

    /// Find a trait method to alias: from a named trait if `trait_lc` is given,
    /// else the first match among the `uses` traits (step 21-3, `as`).
    fn find_trait_method(
        &self,
        uses: &[&TraitUse],
        trait_lc: Option<&[u8]>,
        method_lc: &[u8],
    ) -> Option<MethodDecl> {
        let pick = |lt: &LoweredTrait| {
            lt.methods
                .iter()
                .find(|m| m.decl.name.to_ascii_lowercase() == method_lc)
                .cloned()
        };
        if let Some(tl) = trait_lc {
            return self.traits.get(tl).and_then(pick);
        }
        for u in uses {
            for tn in u.trait_names.iter() {
                let tkey = self.resolve_class(tn).to_ascii_lowercase();
                if let Some(found) = self.traits.get(&tkey).and_then(pick) {
                    return Some(found);
                }
            }
        }
        None
    }

    /// WP-70 S-70.2: an EAGER supertype bind against a seed class that is
    /// conditional in its source unit ties this lowering to the runtime
    /// declaration state — flag it so the unit-cache publish gate treats
    /// the program as impure ([`crate::hir::Program::used_conditional_seed`]).
    pub(super) fn note_seed_super(&self, key: &[u8], idx: usize) {
        if idx < self.seed_class_len && self.seed_conditional.contains(key) {
            self.used_conditional_seed.set(true);
        }
    }

    /// Resolve a list of interface names (`implements`/interface `extends`) to
    /// their class ids (step 19-5). Unknown interfaces are out of scope.
    fn resolve_interfaces(&self, names: &[Box<[u8]>], own: &[u8], line: Line) -> Result<Vec<usize>, LowerError> {
        let mut out = Vec::new();
        for n in names {
            let key = n.to_ascii_lowercase();
            match self.class_index.get(&key).filter(|_| !key.eq_ignore_ascii_case(own)) {
                Some(&i) => {
                    self.note_seed_super(&key, i);
                    out.push(i);
                }
                None => {
                    return Err(LowerError::UndefinedClass {
                        name: n.clone(),
                        kind: MissingSym::Interface,
                        line,
                    })
                }
            }
        }
        Ok(out)
    }

    /// Lower an `interface I extends A, B { const ...; function ...; }` (step
    /// 19-5). Interfaces carry constants and (abstract) method signatures; the
    /// method bodies are absent, so only constants are materialised.
    pub(super) fn lower_interface(&mut self, iface: &Interface) -> Result<ClassDecl, LowerError> {
        let line = self.line_of(iface.interface.span);
        let interfaces = match &iface.extends {
            Some(ext) => {
                let names: Vec<Box<[u8]>> = ext.types.iter().map(|id| self.resolve_class(id)).collect();
                self.resolve_interfaces(&names, &join_ns(&self.cur_namespace, iface.name.value), line)?
            }
            None => Vec::new(),
        };
        let mut consts = Vec::new();
        let mut abstract_methods = Vec::new();
        let mut abstract_sigs = Vec::new();
        let mut props = Vec::new();
        let mut static_props = Vec::new();
        for member in iface.members.iter() {
            match member {
                ClassLikeMember::Constant(c) => self.lower_class_const(c, &mut consts, line)?,
                // Interface methods are signatures only (abstract) — no body to run, but their names are reported
                // by `get_class_methods` and their full signatures back the Reflection surface.
                ClassLikeMember::Method(m) => {
                    abstract_methods.push(m.name.value.into());
                    abstract_sigs.push(self.lower_method(m, line, &mut props)?);
                }
                // PHP 8.4 interface properties (`public $p { get; set; }`): a hook
                // contract every implementer must satisfy. Lowered like an
                // abstract-class property — its `get;`/`set;` become abstract hooks
                // and the interface (always abstract) carries them as a contract.
                ClassLikeMember::Property(p) => {
                    self.lower_property(p, &mut props, &mut static_props, line)?
                }
                _ => {
                    return Err(LowerError::Unsupported {
                        what: "interface member",
                        line,
                    })
                }
            }
        }
        self.check_override(&join_ns(&self.cur_namespace, iface.name.value), None, &interfaces, [&[], &abstract_sigs], &[], &props, &static_props, line)?; self.check_signatures(&join_ns(&self.cur_namespace, iface.name.value), None, &interfaces, [&[], &abstract_sigs], &[], false, (&[], &[], &consts, &[], false, "Interface", line, false))?;
        Ok(ClassDecl {
            file: self.unit_file(),
            name: join_ns(&self.cur_namespace, iface.name.value),
            doc: self.doc_for(iface.span().start.offset),
            parent: None,
            interfaces,
            is_abstract: true,
            is_final: false,
            is_readonly: false,
            is_interface: true,
            props,
            static_props,
            consts,
            methods: Vec::new(),
            abstract_methods,
            abstract_sigs,
            is_enum: false,
            enum_backing: None,
            enum_cases: Vec::new(),
            // Interfaces carry class-target attributes like classes do —
            // Symfony's ErrorListener resolves #[WithHttpStatus]/#[WithLogLevel]
            // declared on an exception INTERFACE via ReflectionClass.
            attributes: self.attrs_in(Some(&join_ns(&self.cur_namespace, iface.name.value)), None, &iface.attribute_lists, line)?,
            uses_traits: Vec::new(),
            line,
            end_line: self.line_of_end(iface.span()),
        })
    }

    /// Lower one `class Name { ... }` into a [`ClassDecl`] (step 19-1). Only
    /// instance properties and methods are in 19-1 scope; `extends`/`implements`,
    /// static members, constants, and other member kinds arrive in later
    /// sub-steps and lower to [`LowerError::Unsupported`] for now.
    /// Whether any ancestor (walking `parent` up the already-lowered class image)
    /// declares a *concrete* method named `name_lc` (lowercased). Used so an
    /// abstract method required by a trait counts as satisfied when a base class
    /// implements it — PHP resolves abstract requirements against the full
    /// inheritance chain, not just the declaring class.
    fn ancestor_has_concrete_method(&self, mut parent: Option<crate::hir::ClassId>, name_lc: &[u8]) -> bool {
        while let Some(cid) = parent {
            let c = &self.classes[cid];
            if c.methods.iter().any(|m| m.decl.name.to_ascii_lowercase() == name_lc) {
                return true;
            }
            parent = c.parent;
        }
        false
    }

    /// The most-derived ancestor that declares method `name_lc`, returned only when
    /// that declaration is `final` (so overriding it is the PHP fatal). A closer
    /// non-final override means the method is legitimately overridable here. `None`
    /// if no ancestor declares it.
    fn final_ancestor_method(&self, mut parent: Option<crate::hir::ClassId>, name_lc: &[u8]) -> Option<crate::hir::ClassId> {
        while let Some(cid) = parent {
            // A forward-declared ancestor may not be lowered yet — stop the walk.
            let c = self.classes.get(cid)?;
            if let Some(m) = c.methods.iter().find(|m| m.decl.name.to_ascii_lowercase() == name_lc) {
                return m.is_final.then_some(cid);
            }
            parent = c.parent;
        }
        None
    }

    /// S-71.1 (WP-71, Stogov): PHP 8.2 readonly classes are hierarchy-
    /// homogeneous — `Non-readonly class %s cannot extend readonly class %s`
    /// and `Readonly class %s cannot extend non-readonly class %s`, both
    /// compile-time fatals at the declaration site. A forward-declared (not
    /// yet lowered) parent skips the check, like the final/enum guards above;
    /// the seeded/deferred re-lower sees the seed image's flag and fires there.
    fn check_readonly_extends(&self, decl: &ClassDecl, line: Line) -> Result<(), LowerError> {
        let Some(p) = decl.parent.and_then(|pid| self.classes.get(pid)) else {
            return Ok(());
        };
        if p.is_readonly && !decl.is_readonly {
            return Err(LowerError::Fatal {
                message: format!(
                    "Non-readonly class {} cannot extend readonly class {}",
                    String::from_utf8_lossy(&decl.name),
                    String::from_utf8_lossy(&p.name)
                ),
                line,
            });
        }
        if !p.is_readonly && decl.is_readonly {
            return Err(LowerError::Fatal {
                message: format!(
                    "Readonly class {} cannot extend non-readonly class {}",
                    String::from_utf8_lossy(&decl.name),
                    String::from_utf8_lossy(&p.name)
                ),
                line,
            });
        }
        Ok(())
    }

    pub(super) fn lower_class(&mut self, class: &Class) -> Result<ClassDecl, LowerError> {
        let line = self.line_of(class.class.span);
        let is_abstract = class.modifiers.iter().any(|m| m.is_abstract());
        let name: Box<[u8]> = join_ns(&self.cur_namespace, class.name.value);
        let mut decl = self.lower_class_body(
            name,
            &class.extends,
            &class.implements,
            (is_abstract, class.modifiers.iter().any(|m| m.is_final())),
            class.members.iter(),
            line,
        )?;
        decl.doc = self.doc_for(class.span().start.offset);
        decl.end_line = self.line_of_end(class.span());
        // A `readonly class` (PHP 8.2): every (non-static) instance property is
        // readonly, including promoted and trait-supplied ones.
        decl.is_readonly = class.modifiers.iter().any(|m| m.is_readonly());
        if decl.is_readonly { self.ro_traits(class.members.iter(), &decl.name, line)?;
            for p in &mut decl.props {
                p.readonly = true;
            }
        }
        // S-71.1 (WP-71): the hierarchy must be readonly-homogeneous — checked
        // here (eager) and on the seeded/deferred re-lower alike (the seed
        // image carries `is_readonly`).
        self.check_readonly_extends(&decl, line)?;
        decl.is_final = class.modifiers.iter().any(|m| m.is_final());
        decl.attributes = self.attrs_in(Some(&decl.name), None, &class.attribute_lists, line)?; if let Some(t) = decl.uses_traits.iter().find(|u| u.eq_ignore_ascii_case(&decl.name)).and_then(|u| self.traits.get(&u.to_ascii_lowercase()[..])) { decl.attributes = t.attributes.clone(); } // (lot 52) the entry built for a trait carries the trait's attributes
        Ok(decl)
    }

    /// Lower the `#[Foo(args), Bar]` attribute lists declared on a class/enum into
    /// retained [`HirAttribute`]s. Each attribute becomes a `new Foo(args)`
    /// expression (run by `ReflectionAttribute::newInstance()`) plus an array
    /// literal of its arguments (run by `getArguments()`). Argument expressions are
    /// lowered in the surrounding context so `self::`/constants resolve as written.
    pub(super) fn lower_attributes(
        &mut self,
        lists: &mago_syntax::ast::Sequence<mago_syntax::ast::AttributeList>,
        line: Line,
    ) -> Result<Vec<crate::hir::HirAttribute>, LowerError> {
        let mut out = Vec::new();
        for list in lists.iter() {
            for attr in list.attributes.iter() {
                let name = self.resolve_class(&attr.name);
                let args_text = attr.argument_list.as_ref().and_then(|l| self.attr_text(l));
                let (args, named) = match &attr.argument_list {
                    Some(l) => self.lower_args(l, line)?,
                    None => (Vec::new(), Vec::new()),
                };
                let new_expr = Expr {
                    kind: ExprKind::New {
                        class: ClassRef::Named(name.clone()),
                        args: args.clone(),
                        named: named.clone(),
                    },
                    line,
                };
                // Build the `getArguments()` array: positional args keyless (int
                // keys 0..), named args keyed by their string name.
                let mut elems: Vec<crate::hir::ArrayElem> = args
                    .into_iter()
                    .map(|value| crate::hir::ArrayElem { key: None, value, by_ref: false })
                    .collect();
                for (k, value) in named {
                    elems.push(crate::hir::ArrayElem {
                        key: Some(Expr { kind: ExprKind::Str(k), line }),
                        value,
                        by_ref: false,
                    });
                }
                let args_expr = Expr { kind: ExprKind::Array(elems), line };
                out.push(crate::hir::HirAttribute { name, new_expr, args_expr, args_text });
            }
        }
        Ok(out)
    }

    /// Shared class-body lowering for both named classes and anonymous classes
    /// (`new class {…}`, step 51): resolve `extends`/`implements`, lower members,
    /// flatten traits, enforce abstract implementation, and build the [`ClassDecl`].
    /// The caller supplies the already fully-qualified `name`.
    pub(super) fn lower_class_body<'a, I>(
        &mut self,
        name: Box<[u8]>,
        extends: &Option<Extends>,
        implements: &Option<Implements>,
        (is_abstract, is_final): (bool, bool),
        members: I,
        line: Line,
    ) -> Result<ClassDecl, LowerError>
    where
        I: Iterator<Item = &'a ClassLikeMember<'a>>,
    {
        // Resolve `extends ParentName` to the parent's class id (registered in
        // pass 1 of `hoist_classes`, so forward references work, D-19.10).
        let parent = match extends {
            Some(ext) => {
                let pname = parent_name(self, ext, line)?;
                let pkey = pname.to_ascii_lowercase();
                match self.class_index.get(&pkey).filter(|_| !pkey.eq_ignore_ascii_case(&name)) {
                    Some(&i) => {
                        self.note_seed_super(&pkey, i);
                        Some(i)
                    }
                    None => {
                        return Err(LowerError::UndefinedClass {
                            name: pname,
                            kind: MissingSym::Class,
                            line,
                        })
                    }
                }
            }
            None => None,
        };
        // A `final` class (or an enum, which is implicitly final) cannot be
        // extended — PHP fatal at the subclass's site, with a distinct message for
        // an enum parent. A forward-declared parent may not be lowered yet (its id
        // is registered but its `ClassDecl` not built); `.get` skips it (the rarer
        // forward-final-parent case is left to runtime, as before).
        if let Some(p) = parent.and_then(|pid| self.classes.get(pid)) {
            if !self.hoisting && self.deferrable(&name) && (p.is_enum || p.is_final) { return Err(LowerError::UndefinedClass { name: (&name[..]).into(), kind: MissingSym::Class, line }); }
            if p.is_enum {
                return Err(LowerError::Fatal {
                    message: format!(
                        "Class {} cannot extend enum {}",
                        String::from_utf8_lossy(&name),
                        String::from_utf8_lossy(&p.name)
                    ),
                    line,
                });
            } else if p.is_final {
                return Err(LowerError::Fatal {
                    message: format!(
                        "Class {} cannot extend final class {}",
                        String::from_utf8_lossy(&name),
                        String::from_utf8_lossy(&p.name)
                    ),
                    line,
                });
            }
        }
        // Resolve `implements I, J` to interface ids (step 19-5).
        let interfaces = match implements {
            Some(imp) => {
                let names: Vec<Box<[u8]>> = imp.types.iter().map(|id| self.resolve_class(id)).collect();
                self.resolve_interfaces(&names, &name, line)?
            }
            None => Vec::new(),
        };
        let mut props = Vec::new();
        let mut static_props = Vec::new();
        let mut consts = Vec::new();
        let mut methods = Vec::new();
        let mut uses: Vec<&TraitUse> = Vec::new();
        // Names of abstract methods this class must implement (its own, plus any
        // pulled in from traits during flattening), step 21-4 / D-21.11.
        let mut abstract_req: Vec<Box<[u8]>> = Vec::new();
        // Full signatures of the abstract methods declared *here* (Reflection).
        let mut abstract_sigs: Vec<crate::hir::MethodDecl> = Vec::new();
        // `__CLASS__`/`__METHOD__` in any method body resolve to this class name
        // (step 49). Restored after the member loop; an early error here aborts
        // the whole lowering, so the leak-on-error path is harmless.
        let par = extends.as_ref().and_then(|e| parent_name(self, e, line).ok()); let saved_par = std::mem::replace(&mut self.cur_parent, par); let saved_cls = self.cur_class.replace(name.clone()); let saved_fnc = self.cur_function.take(); // (lot 40: no function inside a class body)
        for member in members {
            match member {
                ClassLikeMember::Property(p) => {
                    self.lower_property(p, &mut props, &mut static_props, line)?
                }
                // An abstract method is a signature only — no body to run. A
                // concrete subclass / consumer must supply the implementation;
                // the signature itself backs the Reflection surface.
                ClassLikeMember::Method(m) if matches!(m.body, MethodBody::Abstract(_)) => {
                    abstract_req.push(m.name.value.into());
                    abstract_sigs.push(self.lower_method(m, line, &mut props)?);
                }
                ClassLikeMember::Method(m) => {
                    methods.push(self.lower_method(m, line, &mut props)?)
                }
                ClassLikeMember::Constant(c) => self.lower_class_const(c, &mut consts, line)?,
                ClassLikeMember::TraitUse(u) => uses.push(u),
                _ => {
                    return Err(LowerError::Unsupported {
                        what: "class member",
                        line,
                    })
                }
            }
        }
        self.cur_class = saved_cls; self.cur_function = saved_fnc; self.cur_parent = saved_par;
        // Flatten any `use TraitName;` members into this class (step 21). The class's own declarations take
        // precedence and come first; trait members follow, so the instance layout / dump order matches PHP's
        // (own props before trait props).
        if !uses.is_empty() { self.trait_const_clash(&uses, &name, &consts, line)?; self.trait_prop_clash(&uses, &name, &props, &static_props, line)?;
            let (own_m, own_p, own_s, own_c) =
                member_name_sets(&methods, &props, &static_props, &consts);
            let mut t_methods = Vec::new();
            let mut t_props = Vec::new();
            let mut t_static = Vec::new();
            let mut t_consts = Vec::new();
            self.flatten_into(
                &uses,
                &name,
                (&own_m, &own_p, &own_s, &own_c),
                (&mut t_methods, &mut t_props, &mut t_static, &mut t_consts),
                &mut abstract_req,
                line,
            )?;
            methods.extend(t_methods);
            props.extend(t_props);
            static_props.extend(t_static);
            consts.extend(t_consts);
        }
        self.check_final_props(&name, parent, &props, &static_props, line)?;
        self.check_override(&name, parent, &interfaces, [&methods, &abstract_sigs], &abstract_req, &props, &static_props, line)?; self.check_signatures(&name, parent, &interfaces, [&methods, &abstract_sigs], &uses, is_final, (&props, &static_props, &consts, &abstract_req, !is_abstract, "Class", line, false))?;
        // By-ref property-hook validations (PHP 8.4, `zend_inheritance.c` wording
        // verbatim). 1: a *backed* property (own backing, or backing inherited
        // from an ancestor's plain/backed declaration) whose get hook returns by
        // reference must not also declare a set hook — every write is expected
        // to flow through the reference the get hook hands out.
        for p in &props {
            if p.get_hook.as_ref().is_some_and(|g| g.by_ref)
                && p.set_hook.is_some()
                && (p.backed || self.ancestor_prop_backed(parent, &p.name))
            {
                return Err(LowerError::Fatal {
                    message: format!(
                        "Get hook of backed property {}::{} with set hook may not return by reference",
                        String::from_utf8_lossy(&name),
                        String::from_utf8_lossy(&p.name),
                    ),
                    line,
                });
            }
        }
        // 2: an interface's `&get` contract must be implemented by a by-ref get
        // hook. A plain property satisfies it too (its storage is addressable),
        // and the reverse (a by-value `get;` implemented by `&get`) is fine.
        let mut ifq: Vec<usize> = interfaces.clone();
        let mut if_seen: rustc_hash::FxHashSet<usize> = ifq.iter().copied().collect();
        while let Some(i) = ifq.pop() {
            let Some(icd) = self.classes.get(i) else { continue };
            for &ii in &icd.interfaces {
                if if_seen.insert(ii) {
                    ifq.push(ii);
                }
            }
            for ip in &icd.props {
                if !ip.abstract_hooks.iter().any(|h| h.as_ref() == b"&get") {
                    continue;
                }
                let val_get = props
                    .iter()
                    .find(|p| p.name == ip.name)
                    .and_then(|p| p.get_hook.as_ref())
                    .is_some_and(|g| !g.by_ref);
                if val_get {
                    return Err(LowerError::Fatal {
                        message: format!(
                            "Declaration of {c}::${p}::get() must be compatible with & {i}::${p}::get()",
                            c = String::from_utf8_lossy(&name),
                            p = String::from_utf8_lossy(&ip.name),
                            i = String::from_utf8_lossy(&icd.name),
                        ),
                        line,
                    });
                }
            }
        }
        // A `final` method in an ancestor cannot be overridden (PHP fatal). Check
        // each method this class defines against the most-derived ancestor that
        // declares the same name.
        for m in &methods {
            let name_lc = m.decl.name.to_ascii_lowercase();
            if let Some(decl) = self.final_ancestor_method(parent, &name_lc) {
                return Err(LowerError::Fatal {
                    message: format!(
                        "Cannot override final method {}::{}()",
                        String::from_utf8_lossy(&self.classes[decl].name),
                        String::from_utf8_lossy(&m.decl.name)
                    ),
                    line,
                });
            }
        }
        // Abstract property hooks this class declares directly (`public abstract $p
        // { get; }`, PHP 8.4): each is a contract `$p::get`/`$p::set` that, like an
        // abstract method, must not appear in a non-abstract class. (Inherited
        // abstract hooks from a parent are a later sub-step.)
        let abstract_hook_req: Vec<Box<[u8]>> = props
            .iter()
            .flat_map(|p| {
                p.abstract_hooks.iter().map(move |h| {
                    let mut v = b"$".to_vec();
                    v.extend_from_slice(&p.name);
                    v.extend_from_slice(b"::");
                    // A by-ref abstract get is stored as `&get`; the contract
                    // name stays `$prop::get`.
                    v.extend_from_slice(h.strip_prefix(b"&").unwrap_or(h));
                    v.into_boxed_slice()
                })
            })
            .collect();
        // A concrete class must implement every abstract method it carries (own or
        // trait-supplied); otherwise PHP fatals at link time (D-21.11). Abstract
        // classes and interfaces legitimately leave them open.
        if !is_abstract {
            let mut missing: Vec<&[u8]> = Vec::new();
            for req in &abstract_req {
                let req_lc = req.to_ascii_lowercase();
                if methods.iter().any(|m| m.decl.name.to_ascii_lowercase() == req_lc)
                    || self.ancestor_has_concrete_method(parent, &req_lc)
                {
                    continue;
                }
                if !missing.iter().any(|m| m.eq_ignore_ascii_case(req)) {
                    missing.push(req);
                }
            }
            // An abstract hook declared here is never implemented here (it has no
            // body), so every one is reported (PHP counts it as an abstract method).
            for req in &abstract_hook_req {
                if !missing.iter().any(|m| m.eq_ignore_ascii_case(req)) {
                    missing.push(req);
                }
            }
            if !missing.is_empty() {
                return Err(abstract_unimplemented_fatal(&name, &missing, line));
            }
        }
        // Abstract methods left unimplemented (an abstract class): keep their
        // names so `get_class_methods` reports them (step 47). A concrete class
        // implements them all, so this is empty there.
        let abstract_methods: Vec<Box<[u8]>> = abstract_req
            .iter()
            .filter(|req| {
                let lc = req.to_ascii_lowercase();
                !methods.iter().any(|m| m.decl.name.to_ascii_lowercase() == lc)
                    && !self.ancestor_has_concrete_method(parent, &lc)
            })
            .cloned()
            .collect();
        // The directly-used traits' resolved names, kept for `class_uses()` /
        // `ReflectionClass::getTraitNames()` (the members are already flattened in).
        let uses_traits: Vec<Box<[u8]>> = uses
            .iter()
            .flat_map(|u| u.trait_names.iter())
            .map(|tn| self.resolve_class(tn))
            .collect();
        Ok(ClassDecl {
            file: self.unit_file(),
            name,
            // Attached by the named-declaration lowerers (`lower_class`);
            // anonymous classes keep none.
            doc: None,
            parent,
            interfaces,
            is_abstract,
            is_final: false,
            is_readonly: false,
            is_interface: false,
            props,
            static_props,
            consts,
            methods,
            abstract_methods,
            abstract_sigs,
            is_enum: false,
            enum_backing: None,
            enum_cases: Vec::new(),
            attributes: Vec::new(),
            uses_traits,
            line,
            // Placeholder; lower_class overrides with the real closing-brace line.
            end_line: line,
        })
    }

    /// Lower `new class(args) extends P implements I { … }` (step 51): lower the
    /// body like a named class under a unique synthetic `class@anonymous…` name,
    /// stash it for registration after the main pass, and return a `new` of that
    /// name with the constructor arguments evaluated at the use site.
    pub(super) fn lower_anonymous_class(
        &mut self,
        anon: &AnonymousClass,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        let n = super::anon_name::serial(self);
        // Mirror PHP's mangled anonymous-class name `class@anonymous\0…`: the part
        // before the NUL is what `var_dump`/`print_r` show (`class@anonymous`),
        // while `get_class()`/`::class` return the whole string (EXPECTF `%s`
        // matches the `\0…` tail). `@`/NUL keep it unreachable from user names.
        // The tail embeds the *unit* (like PHP's `file:line$handle`): a bare
        // per-unit counter collides across `include`d units in the link table
        // (two units' `class@anonymous\x00` resolved to whichever linked first).
        let mut nm = super::anon_name::prefix(self, anon, line);
        nm.extend_from_slice(&self.prog_name);
        nm.extend_from_slice(format!(":{line}${n}").as_bytes());
        let name: Box<[u8]> = nm.into();
        let is_abstract = anon.modifiers.iter().any(|m| m.is_abstract());
        let ctx = self.save_body_ctx();
        let mut decl = match self.lower_class_body(
            name.clone(),
            &anon.extends,
            &anon.implements,
            (is_abstract, anon.modifiers.iter().any(|m| m.is_final())),
            anon.members.iter(),
            line,
        ) {
            Ok(d) => d,
            // An unresolvable (post-autoload) supertype: Zend binds an anonymous
            // class when its `new` executes — defer the whole expression (the
            // constructor arguments are part of the snippet and evaluate in the
            // caller's scope via the VM's scope bridge).
            Err(e) if match &e { LowerError::UndefinedClass { name: missing, .. } => self.deferrable(missing), LowerError::Fatal { message, .. } => message.contains(" and must therefore be declared abstract or implement the remaining method"), _ => false } =>
            // (S-195 lot 49: so is Zend's link-time Fatal for abstract members left — it belongs to the `new`)
            {
                self.restore_body_ctx(ctx);
                let idx = self.push_deferred(anon.span(), Box::default(), "class", true);
                return Ok(ExprKind::NewAnonDeferred(idx));
            }
            Err(e) => return Err(e),
        };
        decl.is_readonly = anon.modifiers.iter().any(|m| m.is_readonly());
        if decl.is_readonly {
            for p in &mut decl.props {
                p.readonly = true;
            }
        }
        // S-71.1: readonly-homogeneous hierarchy holds for anonymous classes too.
        self.check_readonly_extends(&decl, line)?;
        // `new #[AllowDynamicProperties] class { … }`: class-target attributes
        // apply to anonymous classes too (the deprecation gate reads them).
        decl.attributes = self.attrs_in(Some(&decl.name), None, &anon.attribute_lists, line)?;
        decl.is_final = anon.modifiers.iter().any(|m| m.is_final());
        self.anon_classes.push(decl);
        let (args, named) = match &anon.argument_list {
            Some(list) => self.lower_args(list, line)?,
            None => (Vec::new(), Vec::new()),
        };
        Ok(self.link_anon(name, args, named, line))
    }

    /// Lower one `enum E [: int|string] { case ...; methods; consts }` into a
    /// [`ClassDecl`] with `is_enum = true` (step 23, D-23.1). Cases go to
    /// `enum_cases`; methods/constants/trait-uses reuse the class machinery.
    /// Every enum implements `UnitEnum` (backed ones also `BackedEnum`, D-23.7).
    pub(super) fn lower_enum(&mut self, en: &Enum) -> Result<ClassDecl, LowerError> {
        let line = self.line_of(en.r#enum.span);
        let name: Box<[u8]> = join_ns(&self.cur_namespace, en.name.value);
        // Backing type (`: int` / `: string`), if any (D-23.10).
        let enum_backing = match &en.backing_type_hint {
            Some(bt) => Some(match &bt.hint {
                Hint::Integer(_) => crate::hir::EnumBacking::Int,
                Hint::String(_) => crate::hir::EnumBacking::Str,
                _ => {
                    return Err(LowerError::Unsupported {
                        what: "enum backing type (only int/string)",
                        line,
                    })
                }
            }),
            None => None,
        };
        // Marker interfaces (D-23.7: global `UnitEnum`/`BackedEnum`) + user `implements` (in-namespace).
        // (lot 52) Zend lists the declared ones first.
        let mut iface_names: Vec<Box<[u8]>> = en.implements.iter().flat_map(|imp| imp.types.iter()).map(|id| self.resolve_class(id)).collect();
        iface_names.push((b"UnitEnum" as &[u8]).into());
        if enum_backing.is_some() {
            iface_names.push((b"BackedEnum" as &[u8]).into());
        }
        let interfaces = self.resolve_interfaces(&iface_names, &name, line)?;

        let mut consts = Vec::new();
        let mut methods = Vec::new();
        let mut enum_cases = Vec::new();
        let mut uses: Vec<&TraitUse> = Vec::new();
        let mut abstract_req: Vec<Box<[u8]>> = Vec::new();
        let saved_cls = self.cur_class.replace(name.clone()); // as `lower_class`: scope = the enum
        for member in en.members.iter() {
            match member {
                ClassLikeMember::EnumCase(c) => {
                    let (case_name, value) = match &c.item {
                        EnumCaseItem::Unit(u) => (u.name.value, None),
                        EnumCaseItem::Backed(b) => {
                            (b.name.value, Some(self.lower_expr(b.value)?))
                        }
                    };
                    let attributes = self.lower_attributes(&c.attribute_lists, line)?; self.enum_case_rule(&name, case_name, value.is_some(), enum_backing.is_some(), self.line_of(c.span()))?;
                    enum_cases.push(crate::hir::EnumCaseDecl { name: case_name.into(), value, attributes, doc: self.doc_for(c.span().start.offset) });
                }
                ClassLikeMember::Method(m) if matches!(m.body, MethodBody::Abstract(_)) => {
                    abstract_req.push(m.name.value.into())
                }
                ClassLikeMember::Method(m) => {
                    // Enums have no instance properties, so promotion cannot occur.
                    methods.push(self.lower_method(m, line, &mut Vec::new())?)
                }
                ClassLikeMember::Constant(c) => self.lower_class_const(c, &mut consts, line)?,
                ClassLikeMember::TraitUse(u) => uses.push(u),
                // Enums may not declare properties (PHP fatal); we reject them.
                ClassLikeMember::Property(_) => {
                    return Err(LowerError::Unsupported {
                        what: "property in enum",
                        line,
                    })
                }
            }
        }
        self.cur_class = saved_cls;
        if !uses.is_empty() { self.trait_const_clash(&uses, &name, &consts, line)?;
            let props: Vec<crate::hir::PropDecl> = Vec::new();
            let static_props: Vec<crate::hir::StaticPropDecl> = Vec::new();
            let (own_m, own_p, own_s, own_c) =
                member_name_sets(&methods, &props, &static_props, &consts);
            let mut t_methods = Vec::new();
            let mut t_props = Vec::new();
            let mut t_static = Vec::new();
            let mut t_consts = Vec::new();
            self.flatten_into(
                &uses,
                &name,
                (&own_m, &own_p, &own_s, &own_c),
                (&mut t_methods, &mut t_props, &mut t_static, &mut t_consts),
                &mut abstract_req,
                line,
            )?;
            methods.extend(t_methods);
            consts.extend(t_consts);
            // Traits used by an enum cannot contribute (static) properties.
            if !t_props.is_empty() || !t_static.is_empty() {
                return Err(LowerError::Unsupported { what: "trait with properties used in enum", line });
            }
        }
        self.check_override(&name, None, &interfaces, [&methods, &[]], &abstract_req, &[], &[], line)?; self.check_signatures(&name, None, &interfaces, [&methods, &[]], &uses, true, (&[], &[], &consts, &abstract_req, true, "Enum", line, enum_backing.is_some()))?;
        let uses_traits: Vec<Box<[u8]>> = uses
            .iter()
            .flat_map(|u| u.trait_names.iter())
            .map(|tn| self.resolve_class(tn))
            .collect();
        Ok(ClassDecl {
            file: self.unit_file(),
            name,
            doc: self.doc_for(en.span().start.offset),
            parent: None,
            interfaces,
            is_abstract: false,
            // Enums are implicitly final (cannot be extended; ReflectionClass::isFinal).
            is_final: true,
            is_readonly: false,
            is_interface: false,
            props: Vec::new(),
            static_props: Vec::new(),
            consts,
            methods,
            // Enums implement interface methods concretely: none is left abstract (step 47).
            abstract_methods: Vec::new(),
            abstract_sigs: Vec::new(),
            is_enum: true,
            enum_backing,
            enum_cases,
            attributes: self.attrs_in(Some(&join_ns(&self.cur_namespace, en.name.value)), None, &en.attribute_lists, line)?,
            uses_traits,
            line,
            end_line: self.line_of_end(en.span()),
        })
    }

    /// Lower a `const A = 1, B = 2;` declaration into one [`ClassConstDecl`] per
    /// item (step 19-4). Visibility modifiers (7.1+) are accepted but not
    /// enforced.
    fn lower_class_const(
        &mut self,
        konst: &mago_syntax::ast::ClassLikeConstant,
        out: &mut Vec<crate::hir::ClassConstDecl>,
        line: Line,
    ) -> Result<(), LowerError> {
        let visibility = visibility_of(konst.modifiers.iter());
        let is_final = konst.modifiers.iter().any(|m| m.is_final());
        // The `#[Attr]` list precedes the whole `const A = 1, B = 2;`, so every
        // item shares it (mirrors `lower_property`).
        let attributes = self.lower_attributes(&konst.attribute_lists, line)?;
        for (i, item) in konst.items.iter().enumerate() {
            self.note_const(item.name.value, item.value);
            out.push(crate::hir::ClassConstDecl {
                name: item.name.value.into(),
                value: { let v = self.lower_expr(item.value)?; self.const_typed(konst.hint.as_ref(), item.name.value, Self::float_default(konst.hint.as_ref(), v)) },
                visibility,
                is_final,
                attributes: attributes.clone(), typed: konst.hint.is_some(), ty: self.prop_ty(konst.hint.as_ref()), doc: self.doc_for(konst.span().start.offset).filter(|_| i == 0).or_else(|| { let o = item.name.span.start.offset; self.doc_span_for(o).filter(|&(_, e)| self.file.contents.as_ref()[e as usize..o as usize].iter().all(u8::is_ascii_whitespace)).and_then(|_| self.doc_for(o)) }), rtype: (konst.hint.as_ref().and_then(|hh| lower_reflect_type(self, hh)), self.lower_prop_hint(konst.hint.as_ref(), &None)),
            });
        }
        Ok(())
    }

    /// Lower a property declaration into one entry per item (`public $a = 1, $b;`),
    /// routing `static` properties to `static_out` and instance properties to
    /// `out` (step 19-1/19-4). A hooked property (`public $p { get … }`, PHP 8.4,
    /// step 50) is a single item carrying `get`/`set` hook bodies.
    fn lower_property(
        &mut self,
        prop: &Property,
        out: &mut Vec<PropDecl>,
        static_out: &mut Vec<crate::hir::StaticPropDecl>,
        line: Line,
    ) -> Result<(), LowerError> {
        // The property's `/** … */` doc block (shared by every item of a grouped
        // `public $a, $b;`), for ReflectionProperty::getDocComment / the export.
        let doc = self.doc_for(prop.span().start.offset);
        let plain = match prop {
            Property::Plain(p) => p,
            Property::Hooked(h) => {
                let visibility = visibility_of(h.modifiers.iter());
                let readonly = h.modifiers.iter().any(|m| m.is_readonly());
                // PHP 8.4 hook-modifier validity, checked here (before the
                // class-level abstract enforcement) so the property-specific fatal
                // wins, matching PHP's compile order.
                let is_private = matches!(visibility, Visibility::Private);
                let is_abstract = h.modifiers.iter().any(|m| m.is_abstract());
                // `final` on the property itself vs on an individual hook
                // (`{ final get; }`) yields different diagnostics.
                let prop_final = h.modifiers.iter().any(|m| m.is_final());
                let hook_final =
                    h.hook_list.hooks.iter().any(|hk| hk.modifiers.iter().any(|m| m.is_final()));
                let fatal = |message: &str| LowerError::Fatal { message: message.into(), line };
                if h.modifiers.iter().any(|m| m.is_static()) {
                    return Err(fatal("Cannot declare hooks for static property"));
                }
                if is_abstract && prop_final {
                    return Err(fatal("Cannot use the final modifier on an abstract property"));
                }
                if is_abstract && is_private {
                    return Err(fatal("Property hook cannot be both abstract and private"));
                }
                if is_abstract && hook_final {
                    return Err(fatal("Property hook cannot be both abstract and final"));
                }
                if (prop_final || hook_final) && is_private {
                    return Err(fatal("Property hook cannot be both final and private"));
                }
                let saved_mp = self.hook_prop.replace(strip_dollar(match &h.item { PropertyItem::Abstract(a) => a.variable.name, PropertyItem::Concrete(c) => c.variable.name }).into()); let (var, default) = match &h.item {
                    PropertyItem::Abstract(a) => (&a.variable, None),
                    PropertyItem::Concrete(c) => (&c.variable, Some(Self::float_default(h.hint.as_ref(), self.lower_expr(c.value)?))),
                };
                let name: Box<[u8]> = strip_dollar(var.name).into();
                let (mut get_hook, set_hook, hooks_backing, abstract_hooks) =
                    self.lower_hooks(&h.hook_list, &name, line)?; ret_self::hook_ret(self, get_hook.as_mut(), h.hint.as_ref());
                // A property is backed iff it has a default, or a hook reads/writes
                // its own `$this->name`; otherwise it is virtual (no storage).
                let backed = default.is_some() || hooks_backing;
                let hint = self.lower_prop_hint(h.hint.as_ref(), &default);
                let reflect_type = h.hint.as_ref().and_then(|hh| lower_reflect_type(self, hh));
                let attributes = self.lower_attributes(&h.attribute_lists, line)?; self.hook_prop = saved_mp;
                out.push(PropDecl {
                    doc,
                    name, visibility, set_visibility: set_visibility_of(h.modifiers.iter()),
                    default, get_hook, set_hook, backed, readonly, is_final: prop_final, hint, abstract_hooks, attributes, reflect_type, ty: self.prop_ty(h.hint.as_ref()), hook_meta: self.hook_meta(&h.hook_list),
                });
                return Ok(());
            }
        };
        let is_static = plain.modifiers.iter().any(|m| m.is_static());
        let visibility = visibility_of(plain.modifiers.iter());
        let readonly = plain.modifiers.iter().any(|m| m.is_readonly());
        for (item_i, item) in plain.items.iter().enumerate() {
            let saved_mp = self.hook_prop.replace(strip_dollar(match item { PropertyItem::Abstract(a) => a.variable.name, PropertyItem::Concrete(c) => c.variable.name }).into()); let (var, default) = match item {
                PropertyItem::Abstract(a) => (&a.variable, None),
                PropertyItem::Concrete(c) => (&c.variable, Some(Self::float_default(plain.hint.as_ref(), self.lower_expr(c.value)?))),
            };
            let name: Box<[u8]> = strip_dollar(var.name).into(); self.hook_prop = saved_mp;
            if is_static {
                static_out.push(crate::hir::StaticPropDecl {
                    name, before: out.len() as u32, doc: if item_i == 0 { doc.clone() } else { self.doc_for(var.span().start.offset) },
                    visibility, set_visibility: set_visibility_of(plain.modifiers.iter()),
                    reflect_type: plain.hint.as_ref().and_then(|hh| lower_reflect_type(self, hh)), hint: self.lower_prop_hint(plain.hint.as_ref(), &default), default, is_final: plain.modifiers.iter().any(|m| m.is_final()), typed: plain.hint.is_some(), ty: self.prop_ty(plain.hint.as_ref()), attributes: self.lower_attributes(&plain.attribute_lists, line)?,
                });
            } else {
                let hint = self.lower_prop_hint(plain.hint.as_ref(), &default);
                let reflect_type = plain.hint.as_ref().and_then(|hh| lower_reflect_type(self, hh));
                // The `#[Attr]` list precedes the whole declaration, so every item
                // of a grouped `public $a, $b;` shares it.
                let attributes = { let s = self.hook_prop.replace(strip_dollar(match plain.items.iter().next() { Some(PropertyItem::Concrete(c)) => c.variable.name, Some(PropertyItem::Abstract(a)) => a.variable.name, None => b"" }).into()); let a = self.lower_attributes(&plain.attribute_lists, line)?; self.hook_prop = s; a }; // (lot 52) `__PROPERTY__` in the list is the first item
                out.push(PropDecl {
                    doc: if item_i == 0 { doc.clone() } else { self.doc_for(var.span().start.offset) }, // (lot 80) the first item consumes the docblock
                    name,
                    visibility,
                    set_visibility: set_visibility_of(plain.modifiers.iter()),
                    default,
                    get_hook: None, hook_meta: None,
                    set_hook: None,
                    backed: true,
                    readonly, is_final: plain.modifiers.iter().any(|m| m.is_final()), ty: self.prop_ty(plain.hint.as_ref()),
                    hint,
                    abstract_hooks: Vec::new(),
                    attributes,
                    reflect_type,
                });
            }
        }
        Ok(())
    }

    /// Lower a property's declared type to an enforceable [`TypeHint`], applying the
    /// implicit-nullable rule (`int $x = null` behaves as `?int`, PHP 8.0). `None`
    /// for an untyped property or a type phpr does not enforce (union/`self`/…).
    fn lower_prop_hint(
        &self,
        hint: Option<&Hint>,
        default: &Option<Expr>,
    ) -> Option<TypeHint> {
        let mut h = hint.and_then(|h| lower_hint(self, h))?;
        if matches!(default.as_ref().map(|e| &e.kind), Some(ExprKind::Null)) {
            h.nullable = true;
        }
        Some(h)
    }

    /// Whether an ancestor's declaration of property `name` supplies backing
    /// storage: a plain declaration, or a backed hooked one (its own hooks touch
    /// `$this->name`). A hooked redeclaration of such a property stays *backed*
    /// (PHP 8.4 inheritance) — the by-ref get-hook validation needs this before
    /// `compile_class` flattens the chain. The nearest ancestor declaration
    /// decides; a forward-declared (not yet lowered) parent reports `false`.
    fn ancestor_prop_backed(&self, parent: Option<usize>, name: &[u8]) -> bool {
        let mut c = parent;
        while let Some(ci) = c {
            let Some(cd) = self.classes.get(ci) else { return false };
            if let Some(p) = cd.props.iter().find(|p| p.name.as_ref() == name) {
                return p.backed;
            }
            c = cd.parent;
        }
        false
    }

    /// Lower a property's `{ get … set … }` hook list (PHP 8.4, step 50) into an
    /// optional `get` and `set` hook (each an [`FnDecl`]), plus whether any hook
    /// accesses the property's own backing (`$this-><name>`), which makes the
    /// property backed rather than virtual.
    fn lower_hooks(
        &mut self,
        list: &PropertyHookList,
        prop_name: &[u8],
        line: Line,
    ) -> Result<(Option<FnDecl>, Option<FnDecl>, bool, Vec<Box<[u8]>>), LowerError> {
        let mut get_hook = None;
        let mut set_hook = None;
        let mut backed = false;
        let mut abstract_hooks = Vec::new();
        for hook in list.hooks.iter() {
            // A visibility modifier on the hook itself (`public get;`) is invalid —
            // the hook inherits the property's visibility (PHP 8.4).
            if let Some(m) = hook.modifiers.iter().find(|m| m.is_visibility()) {
                let kw = match m {
                    Modifier::Protected(_) | Modifier::ProtectedSet(_) => "protected",
                    Modifier::Private(_) | Modifier::PrivateSet(_) => "private",
                    _ => "public",
                };
                return Err(LowerError::Fatal {
                    message: format!("Cannot use the {kw} modifier on a property hook"),
                    line,
                });
            }
            // `&get` returns by reference (PHP 8.4): the hook body compiles like
            // a `function &f()`. A by-ref marker on `set` is tolerated (Zend only
            // deprecates the useless by-ref return of a void hook).
            let by_ref = hook.ampersand.is_some();
            let is_set = hook.name.value.eq_ignore_ascii_case(b"set");
            // An abstract hook (`get;` / `set;`) is a contract with no body: record
            // its name for abstract-method enforcement and emit no `FnDecl`. A
            // by-ref abstract get is recorded as `&get` (the variance check reads
            // the marker; consumers building `$prop::get` names strip it).
            if matches!(hook.body, PropertyHookBody::Abstract(_)) {
                abstract_hooks.push(match (is_set, by_ref) {
                    (true, _) => (&b"set"[..]).into(),
                    (false, true) => (&b"&get"[..]).into(),
                    (false, false) => (&b"get"[..]).into(),
                });
                continue;
            }
            let (fd, hook_backed) = self.lower_one_hook(hook, prop_name, is_set, by_ref, line)?;
            backed |= hook_backed;
            if is_set {
                set_hook = Some(fd);
            } else {
                get_hook = Some(fd);
            }
        }
        Ok((get_hook, set_hook, backed, abstract_hooks))
    }

    /// Lower a single property hook body into an [`FnDecl`] in a fresh local scope
    /// (like a method). A `get` hook takes no parameter and returns a value; a
    /// `set` hook takes one parameter (the explicit `set($v)` one, else an
    /// implicit `$value`). The arrow forms desugar: `get => e` → `return e;`,
    /// `set => e` → `$this-><prop> = e;` (a backing write). Returns the hook plus
    /// whether it touched the property's own backing.
    fn lower_one_hook(
        &mut self,
        hook: &PropertyHook,
        prop_name: &[u8],
        is_set: bool,
        by_ref: bool,
        line: Line,
    ) -> Result<(FnDecl, bool), LowerError> {
        // Only a get hook meaningfully returns by reference (`&get`); the body
        // then compiles like a `function &f()` (a `return <lvalue>` yields the
        // place's shared cell). `&set` keeps by-value lowering.
        let by_ref = by_ref && !is_set;
        let body_ast = match &hook.body {
            // `abstract`/interface hooks (`{ get; }`) declare a contract only.
            PropertyHookBody::Abstract(_) => {
                return Err(LowerError::Unsupported { what: "abstract property hook", line })
            }
            PropertyHookBody::Concrete(c) => c,
        };
        // The hook's function name is `$prop::get` / `$prop::set` — the leading
        // `$` is what `__FUNCTION__` / `__METHOD__` and back traces render (PHP
        // 8.4). It is display-only; hook dispatch is keyed by the property name.
        let hook_name: Box<[u8]> = {
            let mut v = vec![b'$'];
            v.extend_from_slice(prop_name);
            v.extend_from_slice(if is_set { b"::set" } else { b"::get" });
            v.into()
        };

        // Fresh local overlay + backing-access tracking for this hook body.
        let saved_locals = self.locals.replace(Scope::default());
        let saved_tag = std::mem::replace(&mut self.after_closing_tag, false);
        let saved_by_ref = std::mem::replace(&mut self.fn_by_ref, by_ref);
        let saved_saw_yield = std::mem::replace(&mut self.fn_saw_yield, false);
        let saved_fn = self.cur_function.replace(hook_name.clone());
        let saved_hook_prop = self.hook_prop.replace(prop_name.into());
        let saved_hook_backed = std::mem::replace(&mut self.hook_backed, false);

        let inner = (|| {
            let params = if is_set {
                match &hook.parameter_list {
                    Some(pl) => {
                        // A set hook's value parameter must be by-value (PHP 8.4,
                        // `zend_compile.c`).
                        if let Some(p) = pl.parameters.iter().find(|p| p.ampersand.is_some()) {
                            return Err(LowerError::Fatal {
                                message: format!(
                                    "Parameter ${} of set hook {}::${} must not be pass-by-reference",
                                    String::from_utf8_lossy(strip_dollar(p.variable.name)),
                                    String::from_utf8_lossy(self.cur_class.as_deref().unwrap_or(b"")),
                                    String::from_utf8_lossy(prop_name),
                                ),
                                line,
                            });
                        }
                        self.lower_params(pl, line)?
                    }
                    None => {
                        // Implicit `$value` parameter.
                        let slot = self.slot_for(b"value");
                        vec![Param { slot, default: None, default_text: None, by_ref: false, variadic: false, hint: None, attributes: Vec::new(), reflect_type: None, promoted: false }]
                    }
                }
            } else {
                // A `get` hook takes no parameters — even an empty `get()` list is
                // a compile error (PHP 8.4, `zend_compile.c`).
                if hook.parameter_list.is_some() {
                    return Err(LowerError::Fatal {
                        message: format!(
                            "get hook of property {}::${} must not have a parameter list",
                            String::from_utf8_lossy(self.cur_class.as_deref().unwrap_or(b"")),
                            String::from_utf8_lossy(prop_name),
                        ),
                        line,
                    });
                }
                Vec::new()
            };
            let body = match body_ast {
                PropertyHookConcreteBody::Block(b) => self.lower_stmts(b.statements.as_slice())?,
                // `&get => <lvalue>` desugars like `return <lvalue>;` in a
                // `function &f()`: a reference to the place (mirrors the
                // `Statement::Return` arm in `lower_stmt`).
                PropertyHookConcreteBody::Expression(e)
                    if !is_set && self.fn_by_ref && is_returnable_lvalue(e.expression) =>
                {
                    vec![Stmt { line, kind: StmtKind::ReturnRef(self.lower_place(e.expression, line)?) }]
                }
                PropertyHookConcreteBody::Expression(e) => {
                    let expr = self.lower_expr(e.expression)?;
                    if is_set {
                        // `set => e` assigns the backing field: `$this-><prop> = e`.
                        self.note_this_prop(prop_name);
                        vec![Stmt {
                            line,
                            kind: StmtKind::Expr(Expr {
                                line,
                                kind: ExprKind::AssignPlace(
                                    Place {
                                        base: PlaceBase::This,
                                        steps: vec![PlaceStep::Prop(prop_name.into())],
                                    },
                                    Box::new(expr),
                                ),
                            }),
                        }]
                    } else {
                        vec![Stmt { line, kind: StmtKind::Return(Some(expr)) }]
                    }
                }
            };
            Ok::<_, LowerError>((params, body))
        })();

        let local_scope = std::mem::replace(&mut self.locals, saved_locals)
            .expect("local scope installed for hook body");
        self.after_closing_tag = saved_tag;
        self.fn_by_ref = saved_by_ref;
        self.cur_function = saved_fn;
        self.hook_prop = saved_hook_prop;
        let is_generator = std::mem::replace(&mut self.fn_saw_yield, saved_saw_yield);
        let hook_backed = std::mem::replace(&mut self.hook_backed, saved_hook_backed);

        let (params, body) = inner?;
        validate_goto(&body)?;
        let (file, attributes) = (self.unit_file(), self.attrs_in(None, Some(&hook_name), &hook.attribute_lists, line)?);
        Ok((
            FnDecl {
                name: hook_name,
                // Synthetic (a property hook body) — no docblock of its own.
                doc: None,
                file,
                params,
                body,
                is_generator,
                slots: local_scope.slots,
                by_ref,
                ret_hint: None,
                ret_reflect_type: None,
                defining_class: None,
                closure_shift: 0, statics: (0, 0, 0),
                attributes,
                line: self.line_of(hook.name.span),
                end_line: self.line_of_end(hook.span()),
            },
            hook_backed,
        ))
    }

    /// Lower one method into a [`MethodDecl`] wrapping an ordinary [`FnDecl`]
    /// (step 19-1, D-19.5). The body is lowered in a fresh local scope just like
    /// a free function; `$this` is read via [`ExprKind::This`], not a slot.
    /// Static and abstract methods are deferred to later sub-steps.
    fn lower_method(
        &mut self,
        method: &Method,
        class_line: Line,
        props: &mut Vec<PropDecl>,
    ) -> Result<MethodDecl, LowerError> {
        let line = self.line_of(method.function.span);
        let is_static = method.modifiers.iter().any(|m| m.is_static());
        let is_final = method.modifiers.iter().any(|m| m.is_final());
        // An abstract/interface method is a signature with no body: lowered
        // with an empty statement list so its `MethodDecl` (params, defaults,
        // visibility) can back the Reflection surface via `abstract_sigs`.
        let body: &[Statement] = match &method.body {
            MethodBody::Concrete(block) => block.statements.as_slice(),
            MethodBody::Abstract(_) => &[],
        };
        let visibility = visibility_of(method.modifiers.iter());
        let by_ref = method.ampersand.is_some();
        let name: Box<[u8]> = method.name.value.into();

        // Fresh local overlay, like `lower_function` (methods do not capture).
        let saved_locals = self.locals.replace(Scope::default());
        let saved_tag = std::mem::replace(&mut self.after_closing_tag, false);
        let saved_by_ref = std::mem::replace(&mut self.fn_by_ref, by_ref);
        let saved_saw_yield = std::mem::replace(&mut self.fn_saw_yield, false);
        // `cur_class` is already set by `lower_class`; set the method name so
        // `__FUNCTION__`/`__METHOD__` resolve in the body (step 49).
        let saved_fn = self.cur_function.replace(name.clone());

        let inner = (|| {
            let params = self.lower_params(&method.parameter_list, line)?;
            // Constructor property promotion: drain the promoted parameters now
            // (before the body, whose nested param lists would overwrite them),
            // declare each as an instance property, and prepend `$this->p = $p`.
            let promoted = std::mem::take(&mut self.promoted);
            let mut body = self.lower_stmts(body)?;
            if !promoted.is_empty() {
                let mut prologue: Vec<Stmt> = Vec::with_capacity(promoted.len());
                for p in &promoted {
                    prologue.push(Stmt {
                        line,
                        kind: StmtKind::Expr(Expr {
                            line,
                            kind: php85::promo_bind(p.name.clone(), p.slot, params.iter().any(|q| q.slot == p.slot && q.by_ref), line),
                        }),
                    });
                }
                prologue.append(&mut body);
                body = prologue;
            }
            Ok::<_, LowerError>((params, body, promoted))
        })();

        let local_scope = std::mem::replace(&mut self.locals, saved_locals)
            .expect("local scope installed for method body");
        self.after_closing_tag = saved_tag;
        self.fn_by_ref = saved_by_ref;
        self.cur_function = saved_fn;
        let is_generator = std::mem::replace(&mut self.fn_saw_yield, saved_saw_yield);

        let (params, body, promoted) = inner?;
        // Surface the promoted properties to the class (declared at the
        // constructor's position among members → correct dump order).
        for p in promoted {
            // A promoted property inherits its constructor parameter's declared
            // type (the param's hint already carries any implicit nullability).
            let pr = params.iter().find(|pr| pr.slot == p.slot);
            let hint = pr.and_then(|pr| pr.hint.clone());
            let reflect_type = pr.and_then(|pr| pr.reflect_type.clone()); let ty = method.parameter_list.parameters.iter().find(|q| strip_dollar(q.variable.name) == &p.name[..]).and_then(|q| self.prop_ty(q.hint.as_ref()));
            props.push(PropDecl {
                doc: p.doc,
                name: p.name,
                visibility: p.visibility,
                set_visibility: p.set_visibility,
                default: None,
                get_hook: p.get_hook,
                set_hook: p.set_hook,
                backed: p.backed,
                readonly: p.readonly, is_final: p.is_final, ty, hook_meta: None,
                hint,
                abstract_hooks: Vec::new(),
                attributes: p.attributes,
                reflect_type,
            });
        }
        validate_goto(&body)?; // step 45: function-scoped goto/label check
        let ret_hint = method
            .return_type_hint
            .as_ref()
            .and_then(|r| ret_self::lower_ret_hint(self, &r.hint)).or_else(|| (method.return_type_hint.is_none() && name.eq_ignore_ascii_case(b"__tostring")).then_some(TypeHint { kind: HintKind::Scalar(ScalarType::String), nullable: false })); // Zend's implicit `: string` (S-195 lot 17)
        let ret_reflect_type = method
            .return_type_hint
            .as_ref()
            .and_then(|r| lower_reflect_type(self, &r.hint));
        let _ = class_line;
        let attributes = self.attrs_in(None, Some(&name), &method.attribute_lists, line)?;
        let file = self.unit_file();
        Ok(MethodDecl {
            visibility,
            is_static,
            is_final, lsp: self.sig_model(method, &params, &local_scope.slots, visibility, is_static, is_final),
            decl: FnDecl {
                name,
                doc: self.doc_for(method.span().start.offset),
                file,
                params,
                body,
                is_generator,
                slots: local_scope.slots,
                by_ref,
                ret_hint,
                ret_reflect_type,
                defining_class: None,
                closure_shift: 0, statics: (0, 0, 0),
                attributes,
                line,
                end_line: self.line_of_end(method.span()),
            },
        })
    }

    /// Lower a function body in a *fresh* local slot scope (PHP functions do not
    /// capture the enclosing scope). The outer scope is saved and restored even
    /// on error so the caller's slot table is never corrupted.
    pub(super) fn lower_function(&mut self, func: &Function) -> Result<FnDecl, LowerError> {
        let line = self.line_of(func.function.span);
        let name: Box<[u8]> = join_ns(&self.cur_namespace, func.name.value);
        let by_ref = func.ampersand.is_some();

        // Install a fresh local overlay; the global scope stays reachable so a
        // global slot can be pre-registered from inside this body (D-12.1).
        // Save/restore the previous overlay so nested lowering nests correctly.
        // `fn_by_ref` steers `return <lvalue>` to ReturnRef while in this body.
        let saved_locals = self.locals.replace(Scope::default());
        let saved_tag = std::mem::replace(&mut self.after_closing_tag, false);
        let saved_by_ref = std::mem::replace(&mut self.fn_by_ref, by_ref);
        let saved_saw_yield = std::mem::replace(&mut self.fn_saw_yield, false);
        // A free function is not a method: `__CLASS__`/`__METHOD__` inside it must
        // not see an enclosing class, so clear `cur_class` too (step 49).
        let saved_fn = self.cur_function.replace(name.clone());
        let saved_cls = self.cur_class.take();

        let inner = self.lower_function_body(func, line);

        // Reclaim the function's local scope and restore the outer one.
        let local_scope = std::mem::replace(&mut self.locals, saved_locals)
            .expect("local scope installed for function body");
        self.after_closing_tag = saved_tag;
        self.fn_by_ref = saved_by_ref;
        self.cur_function = saved_fn;
        self.cur_class = saved_cls;
        let is_generator = std::mem::replace(&mut self.fn_saw_yield, saved_saw_yield);

        let (params, body) = inner?;
        validate_goto(&body)?; // step 45: function-scoped goto/label check
        let ret_hint = func
            .return_type_hint
            .as_ref()
            .and_then(|r| lower_hint(self, &r.hint));
        let ret_reflect_type = func
            .return_type_hint
            .as_ref()
            .and_then(|r| lower_reflect_type(self, &r.hint));
        let attributes = self.attrs_in(None, Some(&name), &func.attribute_lists, line)?;
        let file = self.unit_file();
        Ok(FnDecl {
            name,
            doc: self.doc_for(func.span().start.offset),
            file,
            params,
            body,
            is_generator,
            slots: local_scope.slots,
            by_ref,
            ret_hint,
            ret_reflect_type,
            defining_class: None,
                closure_shift: 0, statics: (0, 0, 0),
            attributes,
            line,
            end_line: self.line_of_end(func.span()),
        })
    }

    /// Substitute a magic constant to a literal from the current lexical scope
    /// (step 49). PHP resolves these at compile time, so no runtime support is
    /// needed. `__NAMESPACE__` is always `""` (Tier 1 has no namespaces) and
    /// `__PROPERTY__` is the property being declared (default, attributes, hook bodies — not their closures).
    pub(super) fn lower_magic_constant(&self, m: &MagicConstant, line: Line) -> ExprKind {
        let s = |b: &[u8]| ExprKind::Str(b.to_vec().into_boxed_slice());
        let cls = self.cur_class.as_deref().unwrap_or(b"");
        let func = self.cur_function.as_deref().unwrap_or(b"");
        match m {
            MagicConstant::Line(_) => ExprKind::Int(line as i64),
            MagicConstant::File(_) => s(&self.prog_name),
            MagicConstant::Directory(_) => s(&dirname(&self.prog_name)),
            MagicConstant::Class(_) => if self.cur_trait.is_some() && self.cur_class.is_none() { ExprKind::ClassConst { class: crate::hir::ClassRef::SelfClass, name: b"class"[..].into() } } else { s(cls) }, // S-195 lot 36: in a trait it is the using class, known at run time
            MagicConstant::Function(_) => s(func),
            // PHP: `Class::method` inside a method, the bare function name inside
            // a free function, and `""` at the top level.
            MagicConstant::Method(_) => match (&self.cur_function, &self.cur_class) {
                (None, _) => s(b""),
                // Inside a closure body `__METHOD__` is the synthetic
                // `{closure:…}` name itself, with no class prefix (PHP 8.4+).
                (Some(f), _) if f.starts_with(b"{") => s(func),
                (Some(_), Some(_)) => {
                    let mut v = cls.to_vec();
                    v.extend_from_slice(b"::");
                    v.extend_from_slice(func);
                    ExprKind::Str(v.into_boxed_slice())
                }
                (Some(_), None) => match &self.cur_trait { Some(t) if self.cur_namespace.is_empty() => s(&[&t[..], b"::", func].concat()), Some(t) => s(&[&self.cur_namespace[..], b"\\", &t[..], b"::", func].concat()), None => s(func) }, // `T::f` in a trait
            },
            MagicConstant::Trait(_) => match &self.cur_trait { Some(t) if !self.cur_namespace.is_empty() => s(&[&self.cur_namespace[..], b"\\", &t[..]].concat()), t => s(t.as_deref().unwrap_or(b"")) },
            // `__NAMESPACE__` is the current namespace name without separators
            // (`""` in the global namespace), resolved at compile time (step 50).
            MagicConstant::Namespace(_) => s(&self.cur_namespace),
            MagicConstant::Property(_) => s(self.hook_prop.as_deref().filter(|_| self.cur_function.as_deref().is_none_or(|f| f.starts_with(b"$"))).unwrap_or(b"")),
        }
    }

    /// Bind parameters into the leading slots of the (already fresh) scope, then
    /// lower the body. By-reference / variadic / promoted-property params are
    /// outside step 8 scope; type hints are accepted but not enforced.
    fn lower_function_body(
        &mut self,
        func: &Function,
        line: Line,
    ) -> Result<(Vec<Param>, Vec<Stmt>), LowerError> {
        let params = self.lower_params(&func.parameter_list, line)?;
        let body = self.lower_stmts(func.body.statements.as_slice())?;
        Ok((params, body))
    }

    /// Lower a parameter list into the leading slots of the active scope. Shared
    /// by named functions and closures (step 18). By-reference / variadic /
    /// promoted-property params follow the same rules as `lower_function_body`.
    fn lower_params(
        &mut self,
        plist: &FunctionLikeParameterList,
        _line: Line,
    ) -> Result<Vec<Param>, LowerError> {
        // The owning `__construct` drains the promoted parameters right after this call (property promotion)
        // (collected locally: a closure in a default value lowers its own parameter list — S-195 p.77)
        let mut promoted = Vec::new();
        let mut params = Vec::new();
        for p in plist.parameters.iter() {
            let by_ref = p.ampersand.is_some();
            let variadic = p.ellipsis.is_some();
            let slot = self.slot_for(strip_dollar(p.variable.name));
            // The `#[Attr]` list on the parameter is shared by the parameter itself
            // (ReflectionParameter) and, if promoted, the property it declares.
            let attributes = self.lower_attributes(&p.attribute_lists, _line)?;
            if p.is_promoted_property() {
                // `public int $x` in a constructor: still a real parameter, but it
                // also declares an instance property assigned from the param. The
                // promoted property may itself carry hooks (`public $x { get … }`).
                let pname: Box<[u8]> = strip_dollar(p.variable.name).into();
                // A promoted constructor property cannot be abstract (the class is
                // instantiable), so any abstract-hook list is ignored here.
                let (get_hook, set_hook, backed, _abstract) = match &p.hooks {
                    Some(list) => { let mut l = self.lower_hooks(list, &pname, _line)?; ret_self::hook_ret(self, l.0.as_mut(), p.hint.as_ref()); l }
                    None => (None, None, true, Vec::new()),
                };
                promoted.push(PromotedParam {
                    name: pname,
                    visibility: visibility_of(p.modifiers.iter()),
                    set_visibility: set_visibility_of(p.modifiers.iter()),
                    slot,
                    get_hook,
                    set_hook,
                    backed,
                    readonly: p.modifiers.iter().any(|m| m.is_readonly()), is_final: p.modifiers.iter().any(|m| m.is_final()),
                    attributes: attributes.clone(),
                    // The promoted property inherits the parameter's doc block.
                    doc: self.doc_for(p.span().start.offset),
                });
            }
            let default = match &p.default_value {
                Some(d) => Some(Self::float_default_lit(p.hint.as_ref(), self.lower_expr(d.value)?)),
                None => None,
            };
            let default_text = p.default_value.as_ref().and_then(|d| self.default_text(d.value));
            // A typed parameter with a literal `null` default is implicitly
            // nullable (`T $x = null` behaves as `?T $x = null`): it accepts null
            // both at the binder and via Reflection's `allowsNull()` (PHP 8.0+).
            let mut hint = p.hint.as_ref().and_then(|h| lower_hint(self, h));
            if let Some(h) = &mut hint {
                if matches!(default.as_ref().map(|e| &e.kind), Some(ExprKind::Null)) {
                    h.nullable = true;
                }
            }
            let reflect_type = php85::implicit_null(p.hint.as_ref().and_then(|h| lower_reflect_type(self, h)), default.as_ref());
            params.push(Param {
                slot,
                default,
                default_text,
                by_ref,
                variadic,
                hint,
                attributes,
                reflect_type,
                promoted: p.is_promoted_property(),
            });
        }
        self.promoted = promoted; Ok(params)
    }

    /// Lower an anonymous function `function (params) use (...) { body }` into a
    /// flat-table entry plus an [`ExprKind::Closure`] that captures the `use`
    /// variables (step 18, D-18.2/D-18.3). Captures are resolved in the enclosing
    /// scope *before* the fresh closure scope is installed; the closure body then
    /// runs in its own slot frame like a function (no implicit capture).
    pub(super) fn lower_closure(&mut self, closure: &Closure, line: Line) -> Result<ExprKind, LowerError> {
        // A `static function(){}` does not bind `$this` (step 19-6, D-19.19).
        let bind_this = closure.r#static.is_none();
        let by_ref = closure.ampersand.is_some();

        // 1. Resolve each `use` variable's slot in the *enclosing* scope (the one
        //    active now), recording whether it is captured by value or reference.
        let mut use_specs: Vec<(Box<[u8]>, Slot, bool, Line)> = Vec::new();
        if let Some(use_clause) = &closure.use_clause {
            for u in use_clause.variables.iter() {
                let name = strip_dollar(u.variable.name);
                let src = self.slot_for(name);
                use_specs.push((name.into(), src, u.ampersand.is_some(), if u.ampersand.is_some() { 0 } else { self.line_of(u.variable.span) }));
            }
        }

        // 2. Install a fresh local scope and lower params + use-vars + body in it.
        let saved_locals = self.locals.replace(Scope::default());
        let saved_tag = std::mem::replace(&mut self.after_closing_tag, false);
        let saved_by_ref = std::mem::replace(&mut self.fn_by_ref, by_ref);
        let saved_saw_yield = std::mem::replace(&mut self.fn_saw_yield, false);
        // `__FUNCTION__`/`__METHOD__` inside a closure are its own synthetic
        // `{closure:…}` name (PHP 8.4+); the lexical class (for `__CLASS__`) is
        // inherited from the enclosing scope (step 49).
        let cname = self.closure_name(line);
        let saved_fn = self.cur_function.replace(cname.clone());

        let inner = (|| -> Result<LoweredClosure, LowerError> {
            let params = self.lower_params(&closure.parameter_list, line)?;
            let mut captures = Vec::with_capacity(use_specs.len());
            for (name, src, cap_by_ref, wl) in &use_specs {
                let dst = self.slot_for(name);
                captures.push(Capture {
                    src: *src,
                    dst,
                    by_ref: *cap_by_ref, warn_line: *wl,
                });
            }
            let body = self.lower_stmts(closure.body.statements.as_slice())?;
            Ok((params, captures, body))
        })();

        let local_scope = std::mem::replace(&mut self.locals, saved_locals)
            .expect("local scope installed for closure body");
        self.after_closing_tag = saved_tag;
        self.fn_by_ref = saved_by_ref;
        self.cur_function = saved_fn;
        let is_generator = std::mem::replace(&mut self.fn_saw_yield, saved_saw_yield);

        let (params, captures, body) = inner?;
        validate_goto(&body)?; // step 45: function-scoped goto/label check
        let ret_hint = closure
            .return_type_hint
            .as_ref()
            .and_then(|r| ret_self::closure_ret_hint(self, &r.hint));
        let ret_reflect_type = closure
            .return_type_hint
            .as_ref()
            .and_then(|r| lower_reflect_type(self, &r.hint));
        let attributes = self.attrs_in(None, Some(&cname), &closure.attribute_lists, line)?;
        let fn_idx =
            self.push_closure(cname, params, body, local_scope.slots, by_ref, ret_hint, ret_reflect_type, is_generator, attributes, line); self.closures[fn_idx].doc = self.doc_for(closure.span().start.offset); // (lot 80)
        Ok(ExprKind::Closure {
            fn_idx,
            captures,
            bind_this,
        })
    }

    /// Zend's synthetic anonymous-function name (PHP 8.4 format): `{closure:` +
    /// the enclosing scope + `:line}` (the closure's own line). The scope is
    /// `Class::method()` / `func()` inside a named callable, an enclosing
    /// closure's own synthetic name verbatim (no `()`), or the program file at
    /// top level. Computed BEFORE the body is lowered — it doubles as the
    /// body's `__FUNCTION__`/`__METHOD__` (step 49; PHP 8.4 naming).
    pub(super) fn closure_name(&self, line: Line) -> Box<[u8]> {
        let scope: Vec<u8> = match &self.cur_function {
            Some(f) if f.starts_with(b"{") => f.to_vec(),
            Some(f) => {
                let mut v = match (&self.cur_class, &self.cur_trait) {
                    (Some(c), _) => [c, &b"::"[..]].concat(),
                    (None, Some(t)) => [&join_ns(&self.cur_namespace, t), &b"::"[..]].concat(), // (lot 95: the trait that wrote it)
                    (None, None) => Vec::new(),
                };
                v.extend_from_slice(f);
                v.extend_from_slice(b"()");
                v
            }
            None => self.prog_name.to_vec(),
        };
        format!("{{closure:{}:{}}}", String::from_utf8_lossy(&scope), line)
            .into_bytes()
            .into_boxed_slice()
    }

    /// Append a lowered closure body to the flat table and return its index. The
    /// `FnDecl.name` is the PHP `{closure:scope:line}` synthetic name built by
    /// [`Self::closure_name`] before the body was lowered (step 18).
    #[allow(clippy::too_many_arguments)]
    fn push_closure(
        &mut self,
        name: Box<[u8]>,
        params: Vec<Param>,
        body: Vec<Stmt>,
        slots: Vec<Box<[u8]>>,
        by_ref: bool,
        ret_hint: Option<TypeHint>,
        ret_reflect_type: Option<crate::hir::ReflectType>,
        is_generator: bool,
        attributes: Vec<crate::hir::HirAttribute>,
        line: Line,
    ) -> usize {
        let idx = self.closures.len();
        let file = self.unit_file();
        self.closures.push(FnDecl {
            name,
            // Closures keep no docblock (rarely reflected; "none" is honest).
            doc: None,
            file,
            params,
            body,
            is_generator,
            slots,
            by_ref,
            ret_hint,
            ret_reflect_type,
            // A closure/arrow inherits the lexically enclosing class so its body
            // can use `self::`/`parent::`/`new self` (resolved at compile time).
            defining_class: self.cur_class.clone(),
                closure_shift: 0, statics: (0, 0, 0),
            attributes,
            line,
            // A closure/arrow's end line is not tracked; fall back to the op-line
            // span in the descriptor.
            end_line: 0,
        });
        idx
    }

    /// Lower an arrow function `fn (params) => expr` (step 18, D-18.4). Unlike a
    /// `function`, an arrow *implicitly* captures by value every enclosing-scope
    /// variable used in its body. Free variables are discovered by walking the
    /// body AST and keeping those that already have a slot in the enclosing scope
    /// (excluding the arrow's own parameters); the body lowers to `return expr`.
    pub(super) fn lower_arrow_function(
        &mut self,
        af: &ArrowFunction,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        // `static fn`: the only semantic is "do not bind $this" — a well-formed
        // static closure never touches $this, so lowering it like a plain arrow
        // is observationally identical for them. Residue: PHP raises "Using
        // $this when not in object context" if a static closure DOES use $this,
        // and Closure::bind() on one fails; phpr does not enforce either yet.
        // `fn &() => expr` returns by reference. The arrow still captures by
        // value, so a ref into a captured variable points at the closure's own
        // copy (Zend does the same); a ref through `$this->prop` is a real one.
        let by_ref = af.ampersand.is_some();

        // Collect free variables of the body, then keep those that name an
        // enclosing-scope variable and are not the arrow's own parameters.
        let mut param_names: HashMap<&[u8], ()> = HashMap::default();
        for p in af.parameter_list.parameters.iter() {
            param_names.insert(strip_dollar(p.variable.name), ());
        }
        let mut used: Vec<&[u8]> = Vec::new();
        collect_direct_vars(af.expression, &mut used);
        let mut use_specs: Vec<(Box<[u8]>, Slot)> = Vec::new();
        for raw in used {
            let name = strip_dollar(raw);
            if param_names.contains_key(name) {
                continue;
            }
            if let Some(src) = self.enclosing_slot(name) {
                use_specs.push((name.into(), src));
            }
        }

        let saved_locals = self.locals.replace(Scope::default());
        let saved_tag = std::mem::replace(&mut self.after_closing_tag, false);
        let saved_by_ref = std::mem::replace(&mut self.fn_by_ref, by_ref);
        let saved_saw_yield = std::mem::replace(&mut self.fn_saw_yield, false);
        // Same as a closure: `__FUNCTION__` is the synthetic name, class is
        // inherited.
        let cname = self.closure_name(line);
        let saved_fn = self.cur_function.replace(cname.clone());

        let inner = (|| -> Result<LoweredClosure, LowerError> {
            let params = self.lower_params(&af.parameter_list, line)?;
            let mut captures = Vec::with_capacity(use_specs.len());
            for (name, src) in &use_specs {
                let dst = self.slot_for(name);
                captures.push(Capture {
                    src: *src,
                    dst,
                    by_ref: false, warn_line: 0,
                });
            }
            // Inside `fn &() => <lvalue>` the body returns a reference to the
            // place, mirroring the `Statement::Return` arm in `lower_stmt`.
            let body = if self.fn_by_ref && is_returnable_lvalue(af.expression) {
                vec![Stmt {
                    line,
                    kind: StmtKind::ReturnRef(self.lower_place(af.expression, line)?),
                }]
            } else {
                vec![Stmt {
                    line,
                    kind: StmtKind::Return(Some(self.lower_expr(af.expression)?)),
                }]
            };
            Ok((params, captures, body))
        })();

        let local_scope = std::mem::replace(&mut self.locals, saved_locals)
            .expect("local scope installed for arrow body");
        self.after_closing_tag = saved_tag;
        self.fn_by_ref = saved_by_ref;
        self.cur_function = saved_fn;
        let is_generator = std::mem::replace(&mut self.fn_saw_yield, saved_saw_yield);

        let (params, captures, body) = inner?;
        let ret_hint = af
            .return_type_hint
            .as_ref()
            .and_then(|r| ret_self::closure_ret_hint(self, &r.hint));
        let ret_reflect_type = af
            .return_type_hint
            .as_ref()
            .and_then(|r| lower_reflect_type(self, &r.hint));
        let attributes = self.attrs_in(None, Some(&cname), &af.attribute_lists, line)?;
        let fn_idx =
            self.push_closure(cname, params, body, local_scope.slots, by_ref, ret_hint, ret_reflect_type, is_generator, attributes, line); self.closures[fn_idx].doc = self.doc_for(af.span().start.offset); // (lot 80)
        // S-195: a `static fn` does not bind `$this`, like a `static function`
        // (a callable naming the class made inside it must not find an object).
        Ok(ExprKind::Closure {
            fn_idx,
            captures,
            bind_this: af.r#static.is_none(),
        })
    }
}
