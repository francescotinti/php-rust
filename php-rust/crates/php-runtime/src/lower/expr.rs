//! HIR lowering of expressions: the `lower_expr` dispatch, interpolation/
//! heredoc, calls, instantiation, member access, args, places and array
//! elements. Split out of `lower.rs` (step 61).

use mago_span::HasSpan;
use mago_syntax::ast::{
    Access, Argument, ArrayElement, AssignmentOperator, BinaryOperator, Call,
    ClassLikeConstantSelector, ClassLikeMemberSelector,
    CompositeString, Construct, DocumentIndentation, DocumentKind, DocumentString,
    Expression, Instantiation, Literal,
    MatchArm as AstMatchArm, PartialApplication,
    StringPart, UnaryPostfixOperator, UnaryPrefixOperator, Variable, Yield,
};

use crate::hir::{
    ArrayElem, BinOp, CastKind, ClassRef, Expr, ExprKind, Line, MatchArm, Place, PlaceBase, PlaceStep, Slot, UnOp,
};


use super::*;
#[path = "nullsafe_place.rs"]
mod nullsafe_place;

/// The lowered form of a member selector (`->name`): a compile-time static name
/// or a runtime-evaluated dynamic name (`$obj->$n` / `$obj->{expr}`), step 51.
enum MemberSel {
    Static(Box<[u8]>),
    Dynamic(Expr),
}

impl<'f> Lowerer<'f> {
    // --- expressions ---

    pub(super) fn lower_expr_list<'a, I>(&mut self, it: I) -> Result<Vec<Expr>, LowerError>
    where
        I: Iterator<Item = &'a &'a Expression<'a>>,
    {
        let mut out = Vec::new();
        for e in it {
            out.push(self.lower_expr(e)?);
        }
        Ok(out)
    }

    pub(super) fn lower_expr_core(&mut self, e: &Expression) -> Result<Expr, LowerError> {
        // `( expr )` is transparent: keep the inner node (and its own line).
        if let Expression::Parenthesized(p) = e {
            return self.lower_expr(p.expression);
        }
        if let Some(b) = low_prec::tail_low(e) { // (`print 'x' and 0` is `(print 'x') and 0`: see lower/low_prec)
            let (line, l) = (self.line_of(e.span()), low_prec::with_cut(b, || self.lower_expr(e))?);
            let (l, r) = (Box::new(l), Box::new(self.lower_expr(b.rhs)?));
            return Ok(Expr { line, kind: match b.operator { BinaryOperator::LowAnd(_) => ExprKind::And(l, r), BinaryOperator::LowOr(_) => ExprKind::Or(l, r), _ => ExprKind::Xor(l, r) } });
        }
        let line = self.line_of(e.span());
        let kind = match e {
            Expression::Literal(lit) => self.lower_literal(lit, line)?,

            Expression::Variable(Variable::Direct(d)) => {
                let name = strip_dollar(d.name);
                // `$this` is not a slot: it reads from the evaluator's current
                // object context (step 19, D-19.5).
                if name == b"this" {
                    ExprKind::This
                } else if let Some(idx) = crate::bytecode::superglobal_index(name) {
                    // Superglobals (`$_SERVER`, …) are auto-global: in any scope
                    // they read the VM-level superglobal store by name, so they
                    // resolve identically across units/frames (incl. included
                    // files). `$GLOBALS[k]` keeps its dedicated slot handling.
                    ExprKind::Superglobal(idx)
                } else if name == b"GLOBALS" {
                    // A bare `$GLOBALS` (no dim): the global symbol table as an
                    // array snapshot (`TestUtil::mapConnectionParameters($GLOBALS,…)`).
                    // Keyed reads take the `GlobalVar` route in lower_index.
                    ExprKind::GlobalsArray
                } else {
                    ExprKind::Var(self.slot_for(name))
                }
            }
            Expression::Variable(v) => {
                // `$$x` / `${expr}`: the variable NAME is a runtime value.
                ExprKind::VarDyn(Box::new(self.lower_variable_name(v, line)?))
            }
            // (helper below: lower_variable_name)

            Expression::Binary(b) => {
                // `instanceof`'s RHS is a *class* reference, not a value, so it is
                // handled before the operands are lowered as expressions (19-5).
                if let BinaryOperator::Instanceof(_) = b.operator {
                    let expr = Box::new(self.lower_expr(b.lhs)?);
                    let class = self.class_ref_of(b.rhs, line)?;
                    return Ok(Expr {
                        line,
                        kind: ExprKind::InstanceOf { expr, class },
                    });
                }
                let l = Box::new(self.lower_expr(b.lhs)?);
                let r = Box::new(self.lower_expr(b.rhs)?);
                match b.operator {
                    BinaryOperator::And(_) | BinaryOperator::LowAnd(_) => ExprKind::And(l, r),
                    BinaryOperator::Or(_) | BinaryOperator::LowOr(_) => ExprKind::Or(l, r),
                    BinaryOperator::LowXor(_) => ExprKind::Xor(l, r),
                    BinaryOperator::NullCoalesce(_) => ExprKind::Coalesce(l, r),
                    BinaryOperator::Instanceof(_) => unreachable!("handled above"),
                    other => ExprKind::Binary(map_binop(other), l, r),
                }
            }

            Expression::UnaryPrefix(u) => match low_prec::over_instanceof(u) { Some(b) => { let inner = self.lower_unary_prefix(&u.operator, b.lhs, line)?; ExprKind::InstanceOf { expr: Box::new(Expr { line, kind: inner }), class: self.class_ref_of(b.rhs, line)? } } None => self.lower_unary_prefix(&u.operator, u.operand, line)? },
            Expression::UnaryPostfix(u) => match u.operator {
                UnaryPostfixOperator::PostIncrement(_) => self.lower_incdec(u.operand, true, false, line)?,
                UnaryPostfixOperator::PostDecrement(_) => self.lower_incdec(u.operand, false, false, line)?,
            },

            Expression::Assignment(a) => {
                // `$target = &$source`: reference binding (step 11a). Detect it
                // up front — `&$source` would otherwise reach the rejected
                // reference operator. Only bare-variable targets and sources are
                // in Tier 1 scope (`$x = &$a[0]` stays deferred).
                if let AssignmentOperator::Assign(_) = a.operator {
                    if let Expression::UnaryPrefix(u) = a.rhs {
                        if let UnaryPrefixOperator::Reference(_) = u.operator {
                            let target = self.lower_place(a.lhs, line)?;
                            // `$y = &f(...)`: alias the cell a by-reference
                            // function returns (step 13, D-13.5).
                            if let Expression::Call(_) = u.operand {
                                let call = Box::new(self.lower_expr(u.operand)?);
                                return Ok(Expr {
                                    line,
                                    kind: ExprKind::AssignRefCall { target, call },
                                });
                            }
                            // Otherwise both sides are places: a bare variable or
                            // an array element (step 11d-2). `lower_place` rejects
                            // anything that is not an lvalue. A bare `Class::$p`
                            // is a place ONLY here (ref-bind targets the live
                            // static cell); everywhere else the dedicated
                            // static-prop lowerings keep their routing.
                            let source = if let Expression::Access(Access::StaticProperty(sp)) = u.operand {
                                let class = self.class_ref_of(sp.class, line)?;
                                let name = static_prop_name(&sp.property, line)?.into();
                                Place { base: PlaceBase::StaticProp { class, name }, steps: Vec::new() }
                            } else {
                                self.lower_place(u.operand, line)?
                            };
                            let read = self.ref_bind_read(u.operand, &source); // (lot 56) the value is read after the bind
                            return Ok(Expr { line, kind: ExprKind::AssignRef { target, source, read } });
                        }
                    }
                }
                // `$GLOBALS[$name] = rhs` with a runtime key (PHPUnit's XML
                // config injection): resolved by name at run time (constant
                // keys keep the compile-time GlobalVar slot path below).
                if let AssignmentOperator::Assign(_) = a.operator {
                    if let Expression::ArrayAccess(aa) = a.lhs {
                        let base_is_globals = matches!(
                            aa.array,
                            Expression::Variable(Variable::Direct(d)) if strip_dollar(d.name) == b"GLOBALS"
                        );
                        if base_is_globals && globals_key(aa.array, aa.index).is_none() {
                            let key = Box::new(self.lower_expr(aa.index)?);
                            let rhs = Box::new(self.lower_expr(a.rhs)?);
                            return Ok(Expr { line, kind: ExprKind::GlobalsDynAssign { key, rhs } });
                        }
                    }
                }
                // `$$name = rhs` / `${expr} = rhs`: the target variable's NAME
                // is a runtime value — not a `Place` (no compile-time slot).
                // Compound forms (`$$n .= r`) desugar to read-op-write with the
                // name materialised ONCE into a temp, like Zend's single fetch;
                // `??=` needs a lazily-evaluated rhs and stays out of scope.
                if let Expression::Variable(v) = a.lhs {
                    if !matches!(v, Variable::Direct(_)) && !matches!(a.operator, AssignmentOperator::Coalesce(_)) {
                        let op = match a.operator {
                            AssignmentOperator::Assign(_) => None,
                            AssignmentOperator::Coalesce(_) => unreachable!("`??=` takes the place path"),
                            AssignmentOperator::Addition(_) => Some(BinOp::Add),
                            AssignmentOperator::Subtraction(_) => Some(BinOp::Sub),
                            AssignmentOperator::Multiplication(_) => Some(BinOp::Mul),
                            AssignmentOperator::Division(_) => Some(BinOp::Div),
                            AssignmentOperator::Modulo(_) => Some(BinOp::Mod),
                            AssignmentOperator::Exponentiation(_) => Some(BinOp::Pow),
                            AssignmentOperator::Concat(_) => Some(BinOp::Concat),
                            AssignmentOperator::BitwiseAnd(_) => Some(BinOp::BitAnd),
                            AssignmentOperator::BitwiseOr(_) => Some(BinOp::BitOr),
                            AssignmentOperator::BitwiseXor(_) => Some(BinOp::BitXor),
                            AssignmentOperator::LeftShift(_) => Some(BinOp::Shl),
                            AssignmentOperator::RightShift(_) => Some(BinOp::Shr),
                        };
                        let name_expr = self.lower_variable_name(v, line)?;
                        let rhs = Box::new(self.lower_expr(a.rhs)?);
                        let kind = match op {
                            None => {
                                ExprKind::VarDynAssign { name: Box::new(name_expr), rhs }
                            }
                            Some(bop) => {
                                let temp = self.fresh_list_temp();
                                let name = Expr {
                                    line,
                                    kind: ExprKind::Assign(temp, Box::new(name_expr)),
                                };
                                let read = Expr {
                                    line,
                                    kind: ExprKind::VarDyn(Box::new(Expr {
                                        line,
                                        kind: ExprKind::Var(temp),
                                    })),
                                };
                                let combined = Expr {
                                    line,
                                    kind: ExprKind::Binary(bop, Box::new(read), rhs),
                                };
                                ExprKind::VarDynAssign {
                                    name: Box::new(name),
                                    rhs: Box::new(combined),
                                }
                            }
                        };
                        return Ok(Expr { line, kind });
                    }
                }
                // `C::$$x = rhs` / `C::${expr} = rhs`: the static-property NAME
                // is a runtime value (plain assignment only).
                if let AssignmentOperator::Assign(_) = a.operator {
                    if let Expression::Access(Access::StaticProperty(sp)) = a.lhs {
                        if !matches!(&sp.property, Variable::Direct(_)) {
                            let class = self.class_ref_of(sp.class, line)?;
                            let name = Box::new(self.lower_variable_name(&sp.property, line)?);
                            let rhs = Box::new(self.lower_expr(a.rhs)?);
                            return Ok(Expr {
                                line,
                                kind: ExprKind::StaticPropDynAssign { class, name, rhs },
                            });
                        }
                    }
                }
                // `Class::$p = …` / `+= ` / `??=` — static-property assignment is
                // not a `Place` (it roots at a per-class cell, not a slot), so it
                // gets dedicated nodes (step 19-4, D-19.14).
                if let Expression::Access(Access::StaticProperty(sp)) = a.lhs {
                    let class = self.class_ref_of(sp.class, line)?;
                    let name: Box<[u8]> = static_prop_name(&sp.property, line)?.into();
                    let rhs = Box::new(self.lower_expr(a.rhs)?);
                    let op = static_assign_op(&a.operator);
                    return Ok(Expr {
                        line,
                        kind: ExprKind::StaticPropAssign {
                            class,
                            name,
                            op,
                            rhs,
                        },
                    });
                }
                // `[$a, $b] = rhs` / `list($a, $b) = rhs` array destructuring: the
                // LHS is an array/list *pattern*, only valid with plain `=` (step 51).
                if let AssignmentOperator::Assign(_) = a.operator {
                    match a.lhs {
                        Expression::Array(arr) => {
                            return Ok(Expr {
                                line,
                                kind: self.lower_destructure_assign(arr.elements.iter(), a.rhs, line)?,
                            })
                        }
                        Expression::List(l) => {
                            return Ok(Expr {
                                line,
                                kind: self.lower_destructure_assign(l.elements.iter(), a.rhs, line)?,
                            })
                        }
                        Expression::LegacyArray(la) => {
                            return Ok(Expr {
                                line,
                                kind: self.lower_destructure_assign(la.elements.iter(), a.rhs, line)?,
                            })
                        }
                        _ => {}
                    }
                }
                let place = self.lower_place(a.lhs, line)?;
                let rhs = Box::new(self.lower_expr(a.rhs)?);
                // A bare variable keeps the slot-based encoding (lighter, and
                // preserves the existing diagnostics path); an array element
                // target uses the [`Place`]-based variants.
                let op = match a.operator {
                    AssignmentOperator::Assign(_) => None,
                    AssignmentOperator::Coalesce(_) => Some(AssignFlavour::Coalesce),
                    AssignmentOperator::Addition(_) => Some(AssignFlavour::Op(BinOp::Add)),
                    AssignmentOperator::Subtraction(_) => Some(AssignFlavour::Op(BinOp::Sub)),
                    AssignmentOperator::Multiplication(_) => Some(AssignFlavour::Op(BinOp::Mul)),
                    AssignmentOperator::Division(_) => Some(AssignFlavour::Op(BinOp::Div)),
                    AssignmentOperator::Modulo(_) => Some(AssignFlavour::Op(BinOp::Mod)),
                    AssignmentOperator::Exponentiation(_) => Some(AssignFlavour::Op(BinOp::Pow)),
                    AssignmentOperator::Concat(_) => Some(AssignFlavour::Op(BinOp::Concat)),
                    AssignmentOperator::BitwiseAnd(_) => Some(AssignFlavour::Op(BinOp::BitAnd)),
                    AssignmentOperator::BitwiseOr(_) => Some(AssignFlavour::Op(BinOp::BitOr)),
                    AssignmentOperator::BitwiseXor(_) => Some(AssignFlavour::Op(BinOp::BitXor)),
                    AssignmentOperator::LeftShift(_) => Some(AssignFlavour::Op(BinOp::Shl)),
                    AssignmentOperator::RightShift(_) => Some(AssignFlavour::Op(BinOp::Shr)),
                };
                // A bare *local* variable keeps the lighter slot-based encoding
                // (and the existing diagnostics path). A `$GLOBALS['x']` target
                // has empty steps too but a global base, so it must take the
                // Place-based variant to reach the global frame (D-12.3).
                if let (PlaceBase::Local(slot), true) = (&place.base, place.steps.is_empty()) {
                    let slot = *slot;
                    match op {
                        None => ExprKind::Assign(slot, rhs),
                        Some(AssignFlavour::Coalesce) => ExprKind::AssignCoalesce(slot, rhs),
                        Some(AssignFlavour::Op(b)) => ExprKind::AssignOp(b, slot, rhs),
                    }
                } else {
                    match op {
                        None => ExprKind::AssignPlace(place, rhs),
                        Some(AssignFlavour::Coalesce) => ExprKind::AssignCoalescePlace(place, rhs),
                        Some(AssignFlavour::Op(b)) => ExprKind::AssignOpPlace(b, place, rhs),
                    }
                }
            }

            Expression::Conditional(c) => ExprKind::Ternary {
                cond: Box::new(self.lower_expr(c.condition)?),
                then: match c.then {
                    Some(t) => Some(Box::new(self.lower_expr(t)?)),
                    None => None,
                },
                otherwise: Box::new(self.lower_expr(c.r#else)?),
            },

            Expression::Call(call) => self.lower_call(call, line)?,

            // `input |> callable` (PHP 8.5): `callable(input)`, operands evaluated
            // left-to-right. The callable is any expression resolving to a callable
            // (string name, closure, first-class callable, `[obj, m]`).
            Expression::Pipe(p) => ExprKind::Pipe {
                input: Box::new(self.lower_expr(p.input)?),
                callable: Box::new({ php85::pipe_rhs(p.callable, line)?; self.lower_expr(p.callable)? }),
            },

            // `new ClassName(args)` (step 19, D-19.6). Tier-1 resolves the class
            // as a literal identifier; `new $var` / `new self` / `new static`
            // arrive in later sub-steps.
            Expression::Instantiation(inst) => self.lower_instantiation(inst, line)?,

            // `new class(args) extends P implements I { … }` (step 51).
            Expression::AnonymousClass(anon) => self.lower_anonymous_class(anon, self.line_of(anon.class.span))?,

            // `clone $obj` (step 51).
            Expression::Clone(c) => ExprKind::Clone(Box::new(self.lower_expr(c.object)?)),

            // `throw <expr>` (step 20). Valid as a statement or, in PHP 8, an
            // expression (`$x ?? throw new …`); both reach here.
            Expression::Throw(t) => ExprKind::Throw(Box::new(self.lower_expr(t.exception)?)),

            // `yield` / `yield $k => $v` / `yield from $it` (step 39). Marks the
            // current function a generator via `fn_saw_yield` (read when its
            // `FnDecl` is built). The nested `lower_expr` calls happen *before*
            // setting the flag, so a `yield` whose operand itself contains a
            // `yield` still flags exactly this function.
            Expression::Yield(y) => {
                let kind = match y {
                    Yield::Value(v) => ExprKind::Yield {
                        key: None,
                        value: match &v.value {
                            Some(e) => Some(Box::new(self.lower_expr(low_prec::eff(e))?)),
                            None => None,
                        },
                    },
                    Yield::Pair(p) => ExprKind::Yield {
                        key: Some(Box::new(self.lower_expr(p.key)?)),
                        value: Some(Box::new(self.lower_expr(low_prec::eff(p.value))?)),
                    },
                    Yield::From(fr) => ExprKind::YieldFrom(Box::new(self.lower_expr(low_prec::eff(fr.iterator))?)),
                };
                self.fn_saw_yield = true;
                kind
            }

            // `$obj->prop` (step 19, D-19.8). Static / class-constant accesses are
            // later sub-steps.
            Expression::Access(access) => self.lower_access(access, line)?,

            Expression::Closure(closure) => self.lower_closure(closure, self.line_of(closure.function.span))?,
            Expression::ArrowFunction(af) => self.lower_arrow_function(af, self.line_of(af.r#fn.span))?,

            // A first-class callable `name(...)` (step 18-6, D-18.10).
            Expression::PartialApplication(pa) => self.lower_partial_application(pa, line)?,

            // Magic constants (`__LINE__`, `__CLASS__`, …) are compile-time in
            // PHP: substitute each to a literal from the current file/line and
            // the lexical class/function/trait scope tracked above (step 49).
            Expression::MagicConstant(m) => self.lower_magic_constant(m, line),

            // A bare `NAME` constant: known engine constants fold to a literal
            // here (D-18.7); any other name becomes a runtime `Const` read,
            // resolved against `define()`'d constants at eval time (step 49c).
            Expression::ConstantAccess(ca) => {
                // Engine constants fold to literals here (D-18.7) — but only
                // where a user constant cannot shadow them: `true/false/null`
                // (reserved words) everywhere, other names in the global
                // namespace or as single-segment fully-qualified `\NAME`.
                // Inside a namespace `const INI_ALL = 0;` shadows the engine
                // INI_ALL (ns_043), so the unqualified form lowers to a
                // runtime ConstFetch whose global FALLBACK consults the
                // engine table (vm/run.rs).
                let bare = bare_last_segment(&ca.name);
                // (lot 70) only the plain word or `\true`: `namespace\true`, `A\null` are ordinary constants.
                let reserved = (bare.eq_ignore_ascii_case(b"true") || bare.eq_ignore_ascii_case(b"false") || bare.eq_ignore_ascii_case(b"null"))
                    && !strip_leading_backslash(ca.name.value()).contains(&b'\\');
                let foldable = reserved
                    || match &ca.name {
                        Identifier::FullyQualified(f) => {
                            !strip_leading_backslash(f.value).contains(&b'\\')
                        }
                        // `use const PHP_EOL;` pins the name to ONE global
                        // constant — foldable even inside a namespace
                        // (PHPUnit's TextUI\Application imports PHP_EOL).
                        Identifier::Local(l) => match self
                            .use_consts
                            .get(&l.value.to_ascii_lowercase())
                        {
                            Some(fqn) => !fqn.contains(&b'\\'),
                            None => self.cur_namespace.is_empty(),
                        },
                        Identifier::Qualified(_) => false,
                    };
                if let Some(kind) = php85::halt::fold(ca.name.value(), self.file.contents.as_ref()).or_else(|| foldable.then(|| resolve_constant(bare)).flatten().map(|kind| php85::e_strict(bare, kind))) {
                    kind
                } else {
                    // Otherwise a runtime read. An *unqualified* name inside a
                    // namespace resolves to `CURNS\NAME`, falling back to the global
                    // `NAME` (step 50); the namespaced name is what an "Undefined
                    // constant" error reports, like PHP.
                    let (name, fallback) = self.resolve_const_fetch(&ca.name);
                    ExprKind::Const { name, fallback }
                }
            }

            Expression::Array(arr) => ExprKind::Array(self.lower_array_elements(arr.elements.iter(), line)?),
            Expression::LegacyArray(arr) => {
                ExprKind::Array(self.lower_array_elements(arr.elements.iter(), line)?)
            }

            Expression::ArrayAccess(aa) => {
                // `$GLOBALS['x']` reads as the global slot directly; a nested
                // `$GLOBALS['x'][k]` becomes `Index { base: GlobalVar, .. }`
                // since the inner access lowers to `GlobalVar` (D-12.3).
                if let Some(key) = globals_key(aa.array, aa.index) {
                    // `$GLOBALS['_SERVER']` aliases the data superglobal store so
                    // it stays consistent with a bare `$_SERVER`.
                    if let Some(idx) = crate::bytecode::superglobal_index(&key) {
                        ExprKind::Superglobal(idx)
                    } else {
                        ExprKind::GlobalVar(self.globals.slot_for(&key))
                    }
                } else {
                    let index = match aa.index {
                        // A bare identifier as an array index only arises from
                        // string interpolation (`"$a[k]"`), where mago rewrites
                        // the unquoted key to an identifier; it is a string key,
                        // not a constant (step 25).
                        Expression::Identifier(id) => {
                            Expr { line, kind: ExprKind::Str(bare_last_segment(id).into()) }
                        }
                        other => super::php85::globals_name(aa.array, self.lower_expr(other)?),
                    };
                    ExprKind::Index {
                        base: Box::new(self.lower_expr(aa.array)?),
                        index: Box::new(index),
                    }
                }
            }
            // `$a[]` only has meaning as an assignment target; reading it is
            // PHP's own compile-time fatal, reproduced faithfully.
            Expression::ArrayAppend(_) => {
                return Err(LowerError::Fatal {
                    message: "Cannot use [] for reading".to_string(),
                    line,
                })
            }

            Expression::Construct(c) => match c {
                Construct::Isset(is) => {
                    // Fast path: every operand is a valid read-only test place —
                    // the multi-place `IssetPath` form (unchanged). If any operand
                    // is instead a value-access like `isset(f()['k'])` (valid PHP,
                    // but not an lvalue), fall back to ANDing per-operand boolean
                    // tests via the `(expr ?? null) !== null` equivalence.
                    let mut places = Vec::with_capacity(is.values.len());
                    let mut all_places = true;
                    for v in is.values.iter() {
                        match self.lower_test_place(v, line) {
                            Ok(p) => places.push(p),
                            Err(_) => {
                                all_places = false;
                                break;
                            }
                        }
                    }
                    if all_places {
                        ExprKind::Isset(places)
                    } else {
                        let mut it = is.values.iter();
                        let mut acc =
                            self.isset_operand_bool(it.next().expect("isset has >=1 operand"), line)?;
                        for v in it {
                            let next = self.isset_operand_bool(v, line)?;
                            acc = Expr {
                                line,
                                kind: ExprKind::And(Box::new(acc), Box::new(next)),
                            };
                        }
                        acc.kind
                    }
                }
                Construct::Empty(em) => match self.lower_test_place(em.value, line) {
                    Ok(place) => ExprKind::Empty(place),
                    Err(_) => {
                        // `empty(f()['k'])` on a value-access ⟺ `!(f()['k'] ?? null)`
                        // (missing / null / falsy → empty), evaluating the base once
                        // via the coalesce path. Any other expression (PHP 5.5+:
                        // `empty(trim($s))`) is simply `!expr` — it always "exists",
                        // so only falsiness is tested.
                        let is_value_access = matches!(
                            em.value,
                            Expression::ArrayAccess(_) | Expression::Access(Access::Property(_) | Access::NullSafeProperty(_))
                        );
                        let val = self.lower_expr(em.value)?;
                        let operand = if is_value_access {
                            Expr {
                                line,
                                kind: ExprKind::Coalesce(
                                    Box::new(val),
                                    Box::new(Expr { line, kind: ExprKind::Null }),
                                ),
                            }
                        } else {
                            val
                        };
                        ExprKind::Unary(UnOp::Not, Box::new(operand))
                    }
                },
                // `print expr` — an expression that emits then yields int(1).
                Construct::Print(p) => ExprKind::Print(Box::new(self.lower_expr(low_prec::eff(p.value))?)),
                // `exit`/`die [arg]` — `die` is an exact alias of `exit`. Both
                // take an optional single positional argument.
                Construct::Exit(e) => {
                    ExprKind::Exit(self.lower_exit_arg(e.arguments.as_ref(), line)?)
                }
                Construct::Die(d) => {
                    ExprKind::Exit(self.lower_exit_arg(d.arguments.as_ref(), line)?)
                }
                Construct::Eval(ev) => ExprKind::Eval(Box::new(self.lower_expr(ev.value)?)),
                Construct::Include(i) => ExprKind::Include {
                    mode: crate::hir::IncludeMode::Include,
                    path: Box::new(self.lower_expr(i.value)?),
                },
                Construct::IncludeOnce(i) => ExprKind::Include {
                    mode: crate::hir::IncludeMode::IncludeOnce,
                    path: Box::new(self.lower_expr(i.value)?),
                },
                Construct::Require(r) => ExprKind::Include {
                    mode: crate::hir::IncludeMode::Require,
                    path: Box::new(self.lower_expr(r.value)?),
                },
                Construct::RequireOnce(r) => ExprKind::Include {
                    mode: crate::hir::IncludeMode::RequireOnce,
                    path: Box::new(self.lower_expr(r.value)?),
                },
            },

            Expression::Match(m) => {
                let subject = Box::new(self.lower_expr(m.expression)?);
                let mut arms = Vec::new();
                for arm in m.arms.iter() {
                    let (conditions, body) = match arm {
                        AstMatchArm::Expression(ea) => {
                            let mut conds = Vec::new();
                            for c in ea.conditions.iter() {
                                conds.push(self.lower_expr(c)?);
                            }
                            (conds, self.lower_expr(ea.expression)?)
                        }
                        AstMatchArm::Default(da) => (Vec::new(), self.lower_expr(da.expression)?),
                    };
                    arms.push(MatchArm { conditions, body });
                }
                ExprKind::Match { subject, arms }
            }

            Expression::CompositeString(CompositeString::Document(doc)) => {
                self.lower_document(doc, line)?
            }
            Expression::CompositeString(cs) => self.lower_interpolation(cs, line)?,

            _ => {
                return Err(LowerError::Unsupported {
                    what: expr_variant_name(e),
                    line,
                })
            }
        };
        Ok(Expr { line: self.call_line(e, line), kind })
    }

    /// Lower a double-quoted / heredoc interpolated string (step 25) to a chain
    /// of string concatenations. Each part is a literal chunk, a simple
    /// interpolation (`$x`, `$a[k]`, `$o->p`), or a braced expression (`{$e}`).
    /// Seeding with an empty string forces the whole result to a string even
    /// when it is a single interpolated value (e.g. `"$n"` for an int `$n`):
    /// `"" . x` has the same string-coercion semantics as `(string) x`, and
    /// `Concat` already honours `__toString` on objects (step 19-6).
    fn lower_interpolation(
        &mut self,
        cs: &CompositeString,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        let (mut acc, mut prev) = (Expr { line, kind: ExprKind::Str(Default::default()) }, None);
        for part in cs.parts().iter() {
            let piece = match part {
                StringPart::Literal(l) => Expr {
                    line,
                    // Double-quoted strings process `\"` -> `"`.
                    kind: ExprKind::Str(unescape_double_quoted(l.value, true).into()),
                },
                _ => self.lower_part(part, prev)?,
            };
            if !matches!(part, StringPart::Literal(l) if l.value.is_empty() || matches!(prev, Some(StringPart::Literal(_)))) { prev = Some(part); } // (the START of a run of text; the parser leaves an empty literal before `${`)
            acc = Expr {
                line,
                kind: ExprKind::Binary(BinOp::Concat, Box::new(acc), Box::new(piece)),
            };
        }
        Ok(acc.kind)
    }

    /// Lower a heredoc/nowdoc (`<<<EOD` / `<<<'EOD'`). mago hands the raw body
    /// back (no dedent, no trailing-newline strip), exposing the closing
    /// marker's indentation separately, so we replicate the lexer here:
    ///   1. strip the marker's indentation from the start of every body line;
    ///   2. drop the final newline before the closing marker;
    ///   3. heredoc only: interpolate parts and process escapes (but `\"` stays
    ///      literal — double quotes are not special in a heredoc); nowdoc keeps
    ///      every byte verbatim (no interpolation, no escapes).
    fn lower_document(
        &mut self,
        doc: &DocumentString,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        let indent = match doc.indentation {
            DocumentIndentation::None => 0,
            DocumentIndentation::Whitespace(n) | DocumentIndentation::Tab(n) => n,
            DocumentIndentation::Mixed(a, b) => a + b,
        };
        let heredoc = matches!(doc.kind, DocumentKind::Heredoc);

        // Dedent literal segments (tracking line starts across the sequence),
        // remembering which produced segment is the last literal so we can drop
        // its trailing newline once the full body is known.
        enum Seg<'a> {
            Lit(Vec<u8>),
            Dyn(&'a StringPart<'a>, Option<&'a StringPart<'a>>), // (the part before it places its deprecation)
        }
        let mut segs: Vec<Seg> = Vec::new();
        let mut at_line_start = true;
        let (mut last_lit, mut prev): (Option<usize>, Option<&StringPart>) = (None, None);
        for part in doc.parts.iter() {
            match part {
                StringPart::Literal(l) => {
                    let (bytes, next_start) = dedent_literal(l.value, indent, at_line_start);
                    at_line_start = next_start;
                    last_lit = Some(segs.len());
                    segs.push(Seg::Lit(bytes));
                }
                _ => {
                    at_line_start = false;
                    segs.push(Seg::Dyn(part, prev));
                }
            }
            if !matches!(part, StringPart::Literal(l) if l.value.is_empty() || matches!(prev, Some(StringPart::Literal(_)))) { prev = Some(part); } // (the START of a run of text; the parser leaves an empty literal before `${`)
        }
        // Drop the single trailing newline (the separator before the marker).
        if let Some(idx) = last_lit {
            if let Seg::Lit(bytes) = &mut segs[idx] {
                if bytes.last() == Some(&b'\n') {
                    bytes.pop();
                    if bytes.last() == Some(&b'\r') {
                        bytes.pop();
                    }
                }
            }
        }

        // Concatenate, seeded with "" to force a string result.
        let mut acc = Expr { line, kind: ExprKind::Str(Default::default()) };
        for seg in segs {
            let piece = match seg {
                Seg::Lit(bytes) => {
                    let value = if heredoc {
                        unescape_double_quoted(&bytes, false)
                    } else {
                        bytes
                    };
                    Expr { line, kind: ExprKind::Str(value.into()) }
                }
                Seg::Dyn(p, prev) => self.lower_part(p, prev)?,
            };
            acc = Expr {
                line,
                kind: ExprKind::Binary(BinOp::Concat, Box::new(acc), Box::new(piece)),
            };
        }
        Ok(acc.kind)
    }

    /// The NAME expression of a variable variable: for `$$x` (nested) the name
    /// is `$x`'s value; for `${expr}` the braced expression itself; a direct
    /// inner variable reads like any `$x` (this / superglobal / slot).
    pub(super) fn lower_variable_name(&mut self, v: &Variable, line: u32) -> Result<Expr, LowerError> {
        Ok(match v {
            Variable::Direct(d) => {
                let name = strip_dollar(d.name);
                let kind = if name == b"this" {
                    ExprKind::This
                } else if let Some(idx) = crate::bytecode::superglobal_index(name) {
                    ExprKind::Superglobal(idx)
                } else {
                    ExprKind::Var(self.slot_for(name))
                };
                Expr { line, kind }
            }
            Variable::Indirect(i) => self.lower_expr(i.expression)?,
            Variable::Nested(n) => {
                // `$$x`: the name is the INNER variable's VALUE. A direct inner
                // reads plainly ($x); a deeper level wraps once more (`$$$x`).
                let iv = &n.variable;
                match iv {
                    Variable::Direct(_) => self.lower_variable_name(iv, line)?,
                    _ => {
                        let inner = self.lower_variable_name(iv, line)?;
                        Expr { line, kind: ExprKind::VarDyn(Box::new(inner)) }
                    }
                }
            }
        })
    }

    fn lower_literal(&self, lit: &Literal, line: Line) -> Result<ExprKind, LowerError> {
        Ok(match lit {
            Literal::Null(_) => ExprKind::Null,
            Literal::True(_) => ExprKind::Bool(true),
            Literal::False(_) => ExprKind::Bool(false),
            Literal::Float(f) => ExprKind::Float(*f.value),
            Literal::Integer(i) => lower_int(i, line)?,
            Literal::String(s) => match s.value {
                Some(bytes) => {
                    // mago's unescaper leaves `\u{...}` untouched; PHP decodes
                    // the codepoint (WP-10). Re-unescape from the RAW source —
                    // never from `value`, where `\\u{..}` (escaped backslash)
                    // has already collapsed and would decode wrongly. Narrow
                    // path: double-quoted literals that actually contain `\u`.
                    // (Interpolated strings and heredocs already go through
                    // `unescape_double_quoted`.) Invalid sequences stay
                    // literal — PHP raises "Parse error: Invalid UTF-8
                    // codepoint escape sequence", which rides on the general
                    // parse-error rendering (documented divergence).
                    // Same bypass for UPPERCASE `\X41`: Zend's scanner accepts
                    // both cases of the hex escape, mago only the lower one
                    // (WP-17, kses ctrl-removal provider's "\X1C").
                    if s.raw.first() == Some(&b'"')
                        && s.raw.len() >= 2
                        && s.raw.windows(2).any(|w| w == b"\\u" || w == b"\\X")
                    {
                        let inner = &s.raw[1..s.raw.len() - 1];
                        ExprKind::Str(unescape_double_quoted(inner, true).into())
                    } else {
                        ExprKind::Str(bytes.into())
                    }
                }
                // Interpolated content is `CompositeString`, not `Literal::String`,
                // so a `None` here is an unparsable literal we defer.
                None => {
                    return Err(LowerError::Unsupported {
                        what: "unparsable string literal",
                        line,
                    })
                }
            },
        })
    }

    fn lower_unary_prefix(
        &mut self,
        op: &UnaryPrefixOperator,
        operand: &Expression,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        use UnaryPrefixOperator as P;
        let cast = |k: CastKind, this: &mut Self| -> Result<ExprKind, LowerError> {
            Ok(ExprKind::Cast(k, Box::new(this.lower_expr(operand)?)))
        };
        Ok(match op {
            P::Negation(_) => ExprKind::Unary(UnOp::Neg, Box::new(self.lower_expr(operand)?)),
            P::Plus(_) => ExprKind::Unary(UnOp::Plus, Box::new(self.lower_expr(operand)?)),
            P::Not(_) => ExprKind::Unary(UnOp::Not, Box::new(self.lower_expr(operand)?)),
            P::BitwiseNot(_) => ExprKind::Unary(UnOp::BitNot, Box::new(self.lower_expr(operand)?)),
            P::PreIncrement(_) => self.lower_incdec(operand, true, true, line)?,
            P::PreDecrement(_) => self.lower_incdec(operand, false, true, line)?,
            P::IntCast(..) | P::IntegerCast(..) => cast(CastKind::Int, self)?,
            P::FloatCast(..) | P::DoubleCast(..) | P::RealCast(..) => cast(CastKind::Float, self)?,
            P::StringCast(..) | P::BinaryCast(..) => cast(CastKind::String, self)?,
            P::BoolCast(..) | P::BooleanCast(..) => cast(CastKind::Bool, self)?,
            P::ArrayCast(..) => cast(CastKind::Array, self)?,
            P::ObjectCast(..) => cast(CastKind::Object, self)?,
            // `(unset)$x` was removed in PHP 8.0: the exact compile-time fatal.
            // `(void)` (8.5) casts to nothing and is valid only as a statement;
            // as a read it keeps the honest Unsupported.
            P::UnsetCast(..) => {
                return Err(LowerError::Fatal {
                    message: "The (unset) cast is no longer supported".to_string(),
                    line,
                })
            }
            P::VoidCast(..) => {
                return Err(LowerError::Unsupported {
                    what: "void cast",
                    line,
                })
            }
            P::ErrorControl(_) => {
                ExprKind::Suppress(Box::new(self.lower_expr(operand)?))
            }
            P::Reference(_) => {
                return Err(LowerError::Unsupported {
                    what: "reference operator",
                    line,
                })
            }
        })
    }

    fn lower_incdec(
        &mut self,
        operand: &Expression,
        inc: bool,
        pre: bool,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        match operand {
            // A bare local keeps the lighter slot-based encoding (and its
            // string/null increment diagnostics). `$this` is not a slot, so it
            // falls through to the place form below.
            Expression::Variable(Variable::Direct(d)) if strip_dollar(d.name) != b"this" => {
                Ok(ExprKind::IncDec {
                    slot: self.slot_for(strip_dollar(d.name)),
                    inc,
                    pre,
                })
            }
            // `Class::$p++` — static-property inc/dec (step 19-4), its own node.
            Expression::Access(Access::StaticProperty(sp)) => Ok(ExprKind::StaticPropIncDec {
                class: self.class_ref_of(sp.class, line)?,
                name: static_prop_name(&sp.property, line)?.into(),
                inc,
                pre,
            }),
            // An array element / object property target (step 19-2): reuse the
            // place machinery. `lower_place` rejects non-lvalues.
            _ => Ok(ExprKind::IncDecPlace {
                place: self.lower_place(operand, line)?,
                inc,
                pre,
            }),
        }
    }

    /// Lower a member selector (`->name`) that may be dynamic. A static identifier
    /// yields [`MemberSel::Static`]; a `$obj->$n` / `$obj->{expr}` form is lowered
    /// to an expression evaluated to the member name at runtime (step 51).
    fn member_sel(
        &mut self,
        sel: &ClassLikeMemberSelector,
        line: Line,
    ) -> Result<MemberSel, LowerError> {
        match sel {
            ClassLikeMemberSelector::Identifier(id) => Ok(MemberSel::Static(id.value.into())),
            ClassLikeMemberSelector::Variable(v) => {
                // `$obj->$n`: the selector is a plain variable. A variable-variable
                // selector (`$obj->$$x`) stays unsupported.
                let kind = match v {
                    Variable::Direct(d) => {
                        let nm = strip_dollar(d.name);
                        if nm == b"this" { ExprKind::This } else if nm == b"GLOBALS" { ExprKind::GlobalsArray } else { ExprKind::Var(self.slot_for(nm)) } // (lot 62) `->$GLOBALS`
                    }
                    // `$obj->$$x` / `$obj->${expr}`: the member name comes from
                    // a variable variable — read it like any `$$x` value.
                    other => ExprKind::VarDyn(Box::new(self.lower_variable_name(other, line)?)),
                };
                Ok(MemberSel::Dynamic(Expr { line, kind }))
            }
            ClassLikeMemberSelector::Expression(e) => {
                Ok(MemberSel::Dynamic(self.lower_expr(e.expression)?))
            }
            ClassLikeMemberSelector::Missing(_) => Err(LowerError::Unsupported {
                what: "missing member selector",
                line,
            }),
        }
    }

    /// Build the right method-call HIR node from a (possibly dynamic) selector.
    fn method_call_kind(
        &mut self,
        object: Box<Expr>,
        method: MemberSel,
        args: Vec<Expr>,
        named: Vec<(Box<[u8]>, Expr)>,
        nullsafe: bool,
    ) -> ExprKind {
        match method {
            MemberSel::Static(method) => ExprKind::MethodCall { object, method, args, named, nullsafe },
            MemberSel::Dynamic(method) => ExprKind::MethodCallDyn {
                object,
                method: Box::new(method),
                args,
                named,
                nullsafe,
            },
        }
    }

    /// Lower a call. Tier 1 supports only direct calls to a named function with
    /// positional arguments (builtins); methods, static calls, dynamic callees,
    /// and named/variadic arguments are deferred.
    fn lower_call(&mut self, call: &Call, line: Line) -> Result<ExprKind, LowerError> {
        let fc = match call {
            Call::Function(fc) => { if let Some(k) = self.clone_with(fc, line)? { return Ok(k); } fc }
            // `$obj->method(args)` instance call (step 19, D-19.7).
            Call::Method(mc) => {
                let object = Box::new(self.lower_expr(mc.object)?);
                let method = self.member_sel(&mc.method, line)?;
                let (args, named) = self.lower_args(&mc.argument_list, line)?;
                return Ok(self.method_call_kind(object, method, args, named, false));
            }
            Call::NullSafeMethod(mc) => {
                let object = Box::new(self.lower_expr(mc.object)?);
                let method = self.member_sel(&mc.method, line)?;
                let (args, named) = self.lower_args(&mc.argument_list, line)?;
                return Ok(self.method_call_kind(object, method, args, named, true));
            }
            // `Class::m()` / `self::m()` / `parent::m()` / `static::m()`.
            Call::StaticMethod(sm) => {
                let sel = self.member_sel(&sm.method, line)?;
                // PHP 8.4 parent property-hook call: the class position is itself a
                // static-property access (`parent::$prop`) and the method is
                // `get`/`set` — `parent::$prop::get()` / `parent::$prop::set($v)`.
                if let (Expression::Access(Access::StaticProperty(sp)), MemberSel::Static(m)) =
                    (sm.class, &sel)
                {
                    let is_get = m.eq_ignore_ascii_case(b"get");
                    let is_set = m.eq_ignore_ascii_case(b"set");
                    if is_get || is_set {
                        let class = self.class_ref_of(sp.class, line)?;
                        let prop = static_prop_name(&sp.property, line)?;
                        let (args, named) = self.lower_args(&sm.argument_list, line)?;
                        let args = super::php85::hook_named_arg(prop, is_set, args, named, line); // (lot 97)
                        return Ok(ExprKind::ParentHookCall {
                            class,
                            prop: prop.into(),
                            set: is_set,
                            args,
                        });
                    }
                }
                let class = self.class_ref_of(sm.class, line)?;
                let (args, named) = self.lower_args(&sm.argument_list, line)?;
                return Ok(match sel {
                    MemberSel::Static(method) => ExprKind::StaticCall { class, method, args, named },
                    MemberSel::Dynamic(method) => ExprKind::StaticCallDyn {
                        class,
                        method: Box::new(method),
                        args,
                        named,
                    },
                });
            }
        };
        // A non-identifier callee (`$f(...)`, `$a['k'](...)`, an IIFE) is a
        // dynamic call dispatched on the runtime callee value (step 18, D-18.5).
        let (name, fallback) = match fc.function {
            Expression::Identifier(id) => crate::disabled_fns::mark(self.resolve_fn_call(id), &self.file.name),
            other => {
                let callee = Box::new(self.lower_expr(other)?);
                let args = self.lower_positional_args(&fc.argument_list, line)?;
                return Ok(ExprKind::CallDynamic { callee, args });
            }
        };
        let nm = dollar_brace::mark(); let (mut args, named) = self.lower_args(&fc.argument_list, line)?; if fallback.as_deref().unwrap_or(&name).eq_ignore_ascii_case(b"assert") { dollar_brace::back_to(nm); }
        // `assert($expr)`: PHP's compiler injects the assertion's source text as the
        // description, so an uncaught AssertionError reads "assert(<expr source>)".
        // Mirror that when the caller passed no explicit description. Inside a
        // namespace `assert(...)` resolves to the global builtin, so match against
        // the global-fallback name when present.
        if named.is_empty()
            && args.len() == 1
            && fallback.as_deref().unwrap_or(&name).eq_ignore_ascii_case(b"assert")
        {
            if let Some(Argument::Positional(p)) = fc.argument_list.arguments.first() {
                if p.ellipsis.is_none() {
                    // (Zend prints the AST back; a node the exporter does not cover keeps the source text)
                    let (sp, src) = (p.value.span(), &self.file.contents[..]);
                    let desc = ast_export::export_assert(p.value, src).unwrap_or_else(|| [&b"assert("[..], &src[sp.start.offset as usize..sp.end.offset as usize], b")"].concat());
                    args.push(Expr {
                        kind: ExprKind::Str(desc.into_boxed_slice()),
                        line,
                    });
                }
            }
        }
        Ok(ExprKind::Call {
            name,
            fallback,
            args,
            named,
        })
    }

    /// Lower a class-position expression to a [`ClassRef`] (step 19; dynamic
    /// forms added in step 48). `self`/`parent`/`static` and a bare identifier
    /// resolve statically; anything else (`$cls`, `$obj`, `Foo::CONST`, a call,
    /// …) becomes `ClassRef::Dynamic` and is resolved to a class at runtime.
    fn class_ref_of(&mut self, class: &Expression, _line: Line) -> Result<ClassRef, LowerError> {
        match class {
            Expression::Self_(_) => Ok(ClassRef::SelfClass),
            Expression::Parent(_) => Ok(ClassRef::Parent),
            Expression::Static(_) => Ok(ClassRef::Static),
            Expression::Identifier(id) => Ok(ClassRef::Named(self.resolve_class(id))),
            other => Ok(ClassRef::Dynamic(Box::new(self.lower_expr(other)?))),
        }
    }

    /// Lower `new ClassName(args)` (step 19, D-19.6). A dynamic class
    /// (`new $cls`) lowers to `ClassRef::Dynamic` (step 48).
    fn lower_instantiation(
        &mut self,
        inst: &Instantiation,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        let class = self.class_ref_of(inst.class, line)?;
        let (args, named) = match &inst.argument_list {
            Some(list) => self.lower_args(list, line)?,
            None => (Vec::new(), Vec::new()),
        };
        Ok(ExprKind::New { class, args, named })
    }

    /// Lower `$obj->prop` / `$obj?->prop` reads (step 19, D-19.8). Static-property
    /// and class-constant accesses (`::`) are later sub-steps.
    fn lower_access(&mut self, access: &Access, line: Line) -> Result<ExprKind, LowerError> {
        match access {
            Access::Property(p) => {
                let object = php85::ce_prop::guard(self.lower_expr(p.object)?, p.property.span().start.offset);
                match self.member_sel(&p.property, line)? {
                    MemberSel::Static(name) => {
                        if matches!(object.kind, ExprKind::This) {
                            self.note_this_prop(&name); // backing read inside a hook (step 50)
                        }
                        Ok(ExprKind::PropGet { object: Box::new(object), name, nullsafe: false })
                    }
                    MemberSel::Dynamic(name) => { let (object, name) = php85::ce_prop::guard_dyn(object, name); Ok(ExprKind::PropGetDyn {
                        object: Box::new(object),
                        name: Box::new(name),
                        nullsafe: false,
                    }) }
                }
            }
            Access::NullSafeProperty(p) => {
                let object = Box::new(php85::ce_prop::guard(self.lower_expr(p.object)?, p.property.span().start.offset));
                match self.member_sel(&p.property, line)? {
                    MemberSel::Static(name) => Ok(ExprKind::PropGet { object, name, nullsafe: true }),
                    MemberSel::Dynamic(name) => { let (o, name) = php85::ce_prop::guard_dyn_nullsafe(*object, name); Ok(ExprKind::PropGetDyn {
                        object: Box::new(o),
                        name: Box::new(name),
                        nullsafe: true,
                    }) }
                }
            }
            // `Class::CONST` / `self::CONST` / `Class::class` (step 19-4);
            // `Class::{$expr}` (PHP 8.3) resolves the NAME at run time.
            Access::ClassConstant(cc) => {
                let class = self.class_ref_of(cc.class, line)?;
                let name = match &cc.constant {
                    ClassLikeConstantSelector::Identifier(id) => id.value,
                    ClassLikeConstantSelector::Expression(sel) => {
                        let name = Box::new(self.lower_expr(sel.expression)?);
                        return Ok(ExprKind::ClassConstDyn { class, name });
                    }
                    ClassLikeConstantSelector::Missing(_) => {
                        return Err(LowerError::Unsupported {
                            what: "missing class constant selector",
                            line,
                        })
                    }
                };
                Ok(ExprKind::ClassConst {
                    class,
                    name: name.into(),
                })
            }
            // `Class::$prop` static-property read (step 19-4); `C::$$x` /
            // `C::${expr}` resolves the NAME at run time.
            Access::StaticProperty(sp) => {
                let class = self.class_ref_of(sp.class, line)?;
                if !matches!(&sp.property, Variable::Direct(_)) {
                    let name = Box::new(self.lower_variable_name(&sp.property, line)?);
                    return Ok(ExprKind::StaticPropDyn { class, name });
                }
                let name = static_prop_name(&sp.property, line)?;
                Ok(ExprKind::StaticProp {
                    class,
                    name: name.into(),
                })
            }
        }
    }

    /// Lower a first-class callable `f(...)` (step 18-6, D-18.10) or its method
    /// forms (PHP 8.1): `$obj->m(...)` desugars to
    /// `Closure::fromCallable([$obj, 'm'])` and `C::m(...)` to
    /// `Closure::fromCallable('C::m')` — the exact runtime path built for
    /// method/static callables (bind-at-creation, visibility bypassed at
    /// invoke). Dynamic selectors / dynamic classes and real partial
    /// applications stay unsupported.
    fn lower_partial_application(
        &mut self,
        pa: &PartialApplication,
        line: Line,
    ) -> Result<ExprKind, LowerError> {
        match pa {
            PartialApplication::Function(f) if f.argument_list.is_first_class_callable() => {
                let name = match f.function {
                    // S-195 p.97: an unqualified name in a namespace is decided at run time (NUL-marked): `NS\f`, else the global `f`.
                    Expression::Identifier(Identifier::Local(l)) if !self.cur_namespace.is_empty() && !self.use_functions.contains_key(&l.value.to_ascii_lowercase()) => [&super::join_ns(&self.cur_namespace, l.value)[..], b"\0"].concat().into(),
                    Expression::Identifier(id) => { let n = self.resolve_fn_name(id); if n.eq_ignore_ascii_case(b"die") { b"exit"[..].into() } else { n } } // (S-195 lot 37: `die(...)` is `exit`)
                    // `$prev(...)` / `($expr)(...)`: FCC on a dynamic callable
                    // *value* is exactly `Closure::fromCallable($value)` (a value
                    // that is already a Closure passes through unchanged).
                    other => {
                        let val = self.lower_expr(other)?;
                        let lit = matches!(val.kind, ExprKind::Str(_)); // a literal `'C::m'(...)` is compiled as `C::m(...)`
                        return Ok(ExprKind::StaticCall {
                            class: ClassRef::Named(Box::from(&b"Closure"[..])),
                            method: Box::from(if lit { &b"fromCallable\0"[..] } else { &b"fromCallable\0v"[..] }), // S-195: `v`: a callable VALUE takes no `$this` of the frame
                            args: vec![val],
                            named: vec![],
                        });
                    }
                };
                Ok(ExprKind::FirstClassCallable(name))
            }
            PartialApplication::Method(m) if m.argument_list.is_first_class_callable() => {
                let object = self.lower_expr(m.object)?;
                // `$obj->m(...)` and the dynamic `$obj->$name(...)`: both are
                // `Closure::fromCallable([$obj, <name>])`, the name a literal
                // or the runtime expression.
                let name_expr = match self.member_sel(&m.method, line)? {
                    MemberSel::Static(n) => Expr { line, kind: ExprKind::Str(n) },
                    MemberSel::Dynamic(e) => e,
                };
                let arr = Expr {
                    line,
                    kind: ExprKind::Array(vec![
                        ArrayElem { key: None, value: object, by_ref: false },
                        ArrayElem { key: None, value: name_expr, by_ref: false },
                    ]),
                };
                Ok(ExprKind::StaticCall {
                    class: ClassRef::Named(Box::from(&b"Closure"[..])),
                    method: Box::from(&b"fromCallable\0"[..]), // S-195: the NUL marks the `f(...)` syntax (no source name has one)
                    args: vec![arr],
                    named: vec![],
                })
            }
            PartialApplication::StaticMethod(s) if s.argument_list.is_first_class_callable() => {
                let class = self.class_ref_of(s.class, line)?;
                let mark: &[u8] = if matches!(class, ClassRef::Static | ClassRef::SelfClass) { b"fromCallable\0s" } else { b"fromCallable\0" };
                // `self::m(...)` / `static::m(...)`: the lexically enclosing
                // class is known here (`static::` differs only under LSB
                // inheritance of the *creation site*, which fromCallable's
                // forms do not model — accepted slice). A dynamic class
                // (`$obj::$name(...)`) rides as the array's first element
                // (fromCallable accepts an object or a class-name string).
                let class_elem: Expr = match class {
                    ClassRef::Named(cn) => {
                        Expr { line, kind: ExprKind::Str(cn.to_vec().into()) }
                    }
                    // S-195: the class is read at run time (the late-static class; the scope a closure was rebound to).
                    c @ (ClassRef::Static | ClassRef::SelfClass) if self.cur_class.is_some() || self.cur_function.as_deref().is_none_or(|f| f.starts_with(b"{closure")) => Expr { line, kind: ExprKind::ClassConst { class: c, name: Box::from(&b"class"[..]) } },
                    ClassRef::SelfClass | ClassRef::Static => match self.cur_class.clone() {
                        Some(c) => Expr { line, kind: ExprKind::Str(c.to_vec().into()) },
                        None => {
                            return Err(LowerError::Unsupported {
                                what: "dynamic first-class callable",
                                line,
                            })
                        }
                    },
                    ClassRef::Dynamic(e) => *e,
                    _ => {
                        return Err(LowerError::Unsupported {
                            what: "dynamic first-class callable",
                            line,
                        })
                    }
                };
                let name_expr = match self.member_sel(&s.method, line)? {
                    MemberSel::Static(n) => Expr { line, kind: ExprKind::Str(n) },
                    MemberSel::Dynamic(e) => e,
                };
                let elems = vec![ArrayElem { key: None, value: class_elem, by_ref: false }, ArrayElem { key: None, value: name_expr, by_ref: false }];
                let arr = Expr { line, kind: ExprKind::Array(elems) };
                Ok(ExprKind::StaticCall {
                    class: ClassRef::Named(Box::from(&b"Closure"[..])),
                    method: Box::from(mark),
                    args: vec![arr],
                    named: vec![],
                })
            }
            _ => Err(LowerError::Unsupported {
                what: "partial application",
                line,
            }),
        }
    }

    /// Lower a dynamic call's argument list: plain positional arguments plus
    /// variadic spread (`$cb(...$a)`, expanded at run time into an argument
    /// array). Named arguments on a dynamic call stay out of scope (the callee's
    /// parameters are unknown at compile time). A positional after a spread is a
    /// PHP compile-time Fatal, surfaced here.
    fn lower_positional_args(
        &mut self,
        list: &mago_syntax::ast::ArgumentList,
        line: Line,
    ) -> Result<Vec<Expr>, LowerError> {
        let mut args = Vec::new();
        let mut saw_spread = false;
        for arg in list.arguments.iter() {
            match arg {
                Argument::Positional(p) if p.ellipsis.is_some() => {
                    saw_spread = true;
                    let inner = self.lower_expr(p.value)?;
                    args.push(Expr {
                        kind: ExprKind::Spread(Box::new(inner)),
                        line,
                    });
                }
                Argument::Positional(p) => {
                    if saw_spread {
                        return Err(LowerError::Fatal {
                            message: "Cannot use positional argument after argument unpacking"
                                .to_string(),
                            line,
                        });
                    }
                    args.push(self.lower_arg(p.value)?);
                }
                Argument::Named(n) => {
                    // Bound at run time, like `...['name' => value]` (lower/named_spread).
                    saw_spread = true;
                    let v = self.lower_expr(n.value)?;
                    args.push(named_spread::named_as_spread(n.name.value, v, line));
                }
            }
        }
        Ok(args)
    }

    /// Lower the optional single argument of `exit`/`die` (step 46). PHP accepts
    /// zero or one positional argument; we take the first positional expression
    /// (if any) and ignore the rest. `exit`/`exit()`/`die()` → `None`.
    fn lower_exit_arg(
        &mut self,
        list: Option<&mago_syntax::ast::ArgumentList>,
        line: Line,
    ) -> Result<Option<Box<Expr>>, LowerError> {
        let Some(list) = list else { return Ok(None) };
        match list.arguments.iter().next() {
            Some(Argument::Positional(p)) => {
                Ok(Some(Box::new(self.lower_expr(p.value)?)))
            }
            Some(Argument::Named(n)) if n.name.value == &b"status"[..] => Ok(Some(Box::new(self.lower_expr(n.value)?))), // (lot 59) `exit(status: 1)`
            Some(Argument::Named(_)) => Err(LowerError::Unsupported { what: "named argument to exit/die", line }),
            None => Ok(None),
        }
    }

    /// Lower a call's arguments into leading positional + trailing named (step
    /// 38). Variadic spread (`...$a`) stays out of scope. A positional argument
    /// after a named one is a PHP compile-time `Fatal error`, surfaced here.
    #[allow(clippy::type_complexity)]
    pub(super) fn lower_args(
        &mut self,
        list: &mago_syntax::ast::ArgumentList,
        line: Line,
    ) -> Result<(Vec<Expr>, Vec<(Box<[u8]>, Expr)>), LowerError> {
        let mut args = Vec::new();
        let mut named: Vec<(Box<[u8]>, Expr)> = Vec::new();
        // Track whether a spread (`...$e`) has appeared: a plain positional after
        // one is a compile-time Fatal, matching PHP (step 40).
        let mut saw_spread = false;
        for arg in list.arguments.iter() {
            match arg {
                Argument::Positional(p) if p.ellipsis.is_some() => {
                    // A spread after a named argument is a compile-time Fatal.
                    if !named.is_empty() {
                        return Err(LowerError::Fatal {
                            message: "Cannot use argument unpacking after named arguments"
                                .to_string(),
                            line,
                        });
                    }
                    saw_spread = true;
                    let inner = self.lower_expr(p.value)?;
                    args.push(Expr {
                        kind: ExprKind::Spread(Box::new(inner)),
                        line,
                    });
                }
                Argument::Positional(p) => {
                    if !named.is_empty() {
                        return Err(LowerError::Fatal {
                            message: "Cannot use positional argument after named argument"
                                .to_string(),
                            line,
                        });
                    }
                    if saw_spread {
                        return Err(LowerError::Fatal {
                            message: "Cannot use positional argument after argument unpacking"
                                .to_string(),
                            line,
                        });
                    }
                    // `$a[]` as an argument survives lowering as a deferred
                    // append-place (PclZip's `$this->m($list[], …)`, WP-17):
                    // the dispatch binder appends+aliases for a by-ref param
                    // and raises PHP's runtime "Cannot use [] for reading" for
                    // a by-value one. Only a place-shaped base qualifies —
                    // any other `[]` read keeps the lower-time fatal.
                    if let Expression::ArrayAppend(ap) = p.value {
                        fn placeish(e: &ExprKind) -> bool {
                            match e {
                                ExprKind::Var(_)
                                | ExprKind::GlobalVar(_)
                                | ExprKind::Superglobal(_)
                                | ExprKind::This => true,
                                ExprKind::Index { base, .. } => placeish(&base.kind),
                                ExprKind::PropGet { object, nullsafe: false, .. } => {
                                    placeish(&object.kind)
                                }
                                ExprKind::PropGetDyn { object, nullsafe: false, .. } => {
                                    placeish(&object.kind)
                                }
                                _ => false,
                            }
                        }
                        let base = self.lower_expr(ap.array)?;
                        if placeish(&base.kind) {
                            args.push(Expr { line, kind: ExprKind::AppendArg(Box::new(base)) });
                            continue;
                        }
                        return Err(LowerError::Fatal {
                            message: "Cannot use [] for reading".to_string(),
                            line,
                        });
                    }
                    args.push(self.lower_arg(p.value)?);
                }
                Argument::Named(n) => {
                    named.push((n.name.value.into(), self.lower_arg(n.value)?));
                }
            }
        }
        Ok((args, named))
    }

    /// Resolve an lvalue: a base variable plus a chain of index steps. `$x`
    /// yields an empty step list; `$a[k]`, `$a[]`, and nested forms append
    /// [`PlaceStep`]s. Property and `list()` targets stay out of Tier 1 scope.
    /// Lower an `isset()` / `empty()` operand. A *bare* static property reached
    /// through `self::`/`parent::`/`static::` (`empty(self::$stack)`) is a valid
    /// read-only test place: the class is statically resolved and the property is
    /// always visible from the current scope, so the compiler can read it through
    /// `static_prop_read` (no `StaticPropSet`, so no visibility-checked write on a
    /// read) without risking a fatal that `isset`/`empty` must never raise.
    ///
    /// A *named* (`A::$priv`) or *dynamic* (`$cls::$p`) class is deliberately left
    /// to the general path: `isset` must stay silent about an inaccessible private
    /// or an undefined dynamic class name, which a plain static read would not be,
    /// and a bare static property is not a general lvalue anyway (a write goes
    /// through `StaticPropAssign`). Every other operand defers to `lower_place`.
    /// Lower one `isset()` operand that is *not* a plain test place into a
    /// boolean-valued expression. `isset(X)` where `X` is an array- or
    /// property-access is equivalent to `(X ?? null) !== null`; the coalesce
    /// path evaluates the base (a call, `new`, …) exactly once and tests the
    /// element/property isset-aware. Any other non-lvalue operand (`isset(f())`)
    /// is a fatal in PHP, so its original `lower_test_place` error propagates.
    fn isset_operand_bool(&mut self, v: &Expression, line: Line) -> Result<Expr, LowerError> {
        match self.lower_test_place(v, line) {
            Ok(place) => Ok(Expr { line, kind: ExprKind::Isset(vec![place]) }),
            Err(e) => {
                let is_value_access = matches!(
                    v,
                    Expression::ArrayAccess(_) | Expression::Access(Access::Property(_) | Access::NullSafeProperty(_))
                );
                if !is_value_access {
                    return Err(e);
                }
                let val = self.lower_expr(v)?;
                let null = || Box::new(Expr { line, kind: ExprKind::Null });
                let coalesce =
                    Expr { line, kind: ExprKind::Coalesce(Box::new(val), null()) };
                Ok(Expr {
                    line,
                    kind: ExprKind::Binary(BinOp::NotIdentical, Box::new(coalesce), null()),
                })
            }
        }
    }

    pub(super) fn lower_test_place(
        &mut self,
        e: &Expression,
        line: Line,
    ) -> Result<Place, LowerError> {
        if let Expression::Access(Access::StaticProperty(sp)) = e {
            // Any class: the read is silent (compile/static_silent), so an undeclared or
            // inaccessible property is "not set" and never a fatal.
            {
                let class = self.class_ref_of(sp.class, line)?;
                // `isset(self::${$p})` — dynamic property name reads through
                // the same materialise-into-temp path as the literal form.
                let base = if matches!(&sp.property, Variable::Direct(_)) {
                    let name = static_prop_name(&sp.property, line)?.into();
                    PlaceBase::StaticProp { class, name }
                } else {
                    let name = Box::new(self.lower_variable_name(&sp.property, line)?);
                    PlaceBase::StaticPropDyn { class, name }
                };
                return Ok(Place { base, steps: Vec::new() });
            }
        }
        // `isset(self::TABLE[$k])` / `empty(Foo::MAP[$k])` — an index into a class
        // constant array. A class constant is a read-only container, so it is a
        // valid test place: root the place at the constant and carry the index
        // steps; the compiler materialises the value and tests the offset.
        if let Some(place) = self.class_const_test_place(e, line)? {
            return Ok(place);
        }
        self.nullsafe_test_place(e, line)
    }

    /// Recognise a class-constant-rooted read path for [`Self::lower_test_place`]:
    /// `Class::CONST` optionally followed by `[k]` index steps. Returns `None` for
    /// anything else (including a dynamic `Class::{$e}` constant name), so the
    /// caller falls back to the general lvalue path.
    fn class_const_test_place(
        &mut self,
        e: &Expression,
        line: Line,
    ) -> Result<Option<Place>, LowerError> {
        match e {
            // `self`/`parent`/`static` always; a *named* class (`Foo::C[...]`) too
            // — class constants are public by default and `isset(Foo::C[$k])` is a
            // common pattern (Composer's `BasePackage::STABILITIES[$k]`). A
            // *dynamic* class (`$c::C`) stays on the general path. Constant
            // visibility is not enforced here, so an `isset` on an inaccessible
            // private constant returns silently instead of PHP's fatal — a rare
            // edge accepted for the common public-constant case.
            Expression::Access(Access::ClassConstant(cc))
                if matches!(
                    cc.class,
                    Expression::Self_(_)
                        | Expression::Parent(_)
                        | Expression::Static(_)
                        | Expression::Identifier(_)
                ) =>
            {
                let name = match &cc.constant {
                    ClassLikeConstantSelector::Identifier(id) => id.value,
                    _ => return Ok(None),
                };
                let class = self.class_ref_of(cc.class, line)?;
                Ok(Some(Place {
                    base: PlaceBase::ClassConst { class, name: name.into() },
                    steps: Vec::new(),
                }))
            }
            Expression::ArrayAccess(aa) => {
                let Some(mut place) = self.class_const_test_place(aa.array, line)? else {
                    return Ok(None);
                };
                place.steps.push(PlaceStep::Index(self.lower_expr(aa.index)?));
                Ok(Some(place))
            }
            _ => Ok(None),
        }
    }

    pub(super) fn lower_place(&mut self, lhs: &Expression, line: Line) -> Result<Place, LowerError> {
        match lhs {
            Expression::Parenthesized(p) => self.lower_place(p.expression, line),
            Expression::Variable(Variable::Direct(d)) => {
                let name = strip_dollar(d.name);
                let base = if name == b"this" {
                    PlaceBase::This
                } else if let Some(idx) = crate::bytecode::superglobal_index(name) {
                    // Auto-global: `$_SERVER[$k] = …` inside any scope writes the
                    // VM-level superglobal store by name (mirrors the read path).
                    PlaceBase::Superglobal(idx)
                } else {
                    PlaceBase::Local(self.slot_for(name))
                };
                Ok(Place {
                    base,
                    steps: Vec::new(),
                })
            }
            // `$$n` / `${expr}` as a place (S-195, cure 122): found by name at run time, bound to the hidden `tmp`.
            Expression::Variable(v) => {
                let name = Box::new(self.lower_variable_name(v, line)?);
                Ok(Place { base: PlaceBase::VarDyn { name, tmp: self.fresh_list_temp() }, steps: Vec::new() })
            }
            Expression::ArrayAccess(aa) => {
                // `$GLOBALS['x']` is a global base with no steps; `$GLOBALS['x'][k]`
                // recurses so the global base carries the `[k]` step (D-12.3).
                if let Some(key) = globals_key(aa.array, aa.index) {
                    let base = if let Some(idx) = crate::bytecode::superglobal_index(&key) {
                        PlaceBase::Superglobal(idx)
                    } else {
                        PlaceBase::Global(self.globals.slot_for(&key))
                    };
                    return Ok(Place { base, steps: Vec::new() });
                }
                // `Class::$arr[k]` — an *indexed* static-property target (a bare
                // `Class::$p` write still goes through `StaticPropAssign`; the
                // ref-assignment lowering builds its own bare-static place).
                if let Expression::Access(Access::StaticProperty(sp)) = aa.array {
                    let class = self.class_ref_of(sp.class, line)?;
                    let index = PlaceStep::Index(self.lower_expr(aa.index)?);
                    // `Class::${expr}[k]` — the property NAME is a runtime
                    // value (DebugClassLoader's `self::${$annotation}[$class]`).
                    let base = if matches!(&sp.property, Variable::Direct(_)) {
                        let name = static_prop_name(&sp.property, line)?.into();
                        PlaceBase::StaticProp { class, name }
                    } else {
                        let name = Box::new(self.lower_variable_name(&sp.property, line)?);
                        PlaceBase::StaticPropDyn { class, name }
                    };
                    return Ok(Place { base, steps: vec![index] });
                }
                let mut place = self.lower_place(aa.array, line)?;
                place.steps.push(PlaceStep::Index(super::php85::globals_name(aa.array, self.lower_expr(aa.index)?)));
                Ok(place)
            }
            Expression::ArrayAppend(ap) => {
                // `Class::$arr[]` — append to a static-property array (mirrors the
                // indexed `Class::$arr[k]` target above).
                if let Expression::Access(Access::StaticProperty(sp)) = ap.array {
                    let class = self.class_ref_of(sp.class, line)?;
                    let base = if matches!(&sp.property, Variable::Direct(_)) {
                        let name = static_prop_name(&sp.property, line)?.into();
                        PlaceBase::StaticProp { class, name }
                    } else {
                        // `Class::${expr}[]` — dynamic property name (mirrors
                        // the indexed target above).
                        let name = Box::new(self.lower_variable_name(&sp.property, line)?);
                        PlaceBase::StaticPropDyn { class, name }
                    };
                    return Ok(Place { base, steps: vec![PlaceStep::Append] });
                }
                let mut place = self.lower_place(ap.array, line)?;
                place.steps.push(PlaceStep::Append);
                Ok(place)
            }
            // `$obj->prop = ...`, `$this->prop = ...` — a property write target
            // (step 19, D-19.9). The base is the object-bearing expression; a
            // `Prop` step navigates into it. Property writes whose base is not a
            // place (e.g. `(new C)->x = 1`) are rare and stay unsupported via the
            // base's own `lower_place`.
            Expression::Access(Access::Property(p)) => {
                // `Class::$obj->prop = …` (WP core suite: `self::$wpdb->
                // last_error = null`): the static property is the OBJECT BASE
                // of a deeper write. Handled here — NOT as a general
                // lower_place arm — because a bare `Class::$p = v` must keep
                // falling through to `StaticPropAssign`, whose typed-property
                // validation the Place path does not run.
                if let Expression::Access(Access::StaticProperty(sp)) = p.object {
                    let class = self.class_ref_of(sp.class, line)?;
                    let base = if matches!(&sp.property, Variable::Direct(_)) {
                        let name = static_prop_name(&sp.property, line)?.into();
                        PlaceBase::StaticProp { class, name }
                    } else {
                        let name = Box::new(self.lower_variable_name(&sp.property, line)?);
                        PlaceBase::StaticPropDyn { class, name }
                    };
                    let mut place = Place { base, steps: Vec::new() };
                    match self.member_sel(&p.property, line)? {
                        MemberSel::Static(name) => place.steps.push(PlaceStep::Prop(name)),
                        MemberSel::Dynamic(name) => place.steps.push(PlaceStep::PropDyn(name)),
                    }
                    return Ok(place);
                }
                let mut place = self.lower_place(p.object, line)?;
                match self.member_sel(&p.property, line)? {
                    MemberSel::Static(name) => {
                        if matches!(place.base, PlaceBase::This) && place.steps.is_empty() {
                            self.note_this_prop(&name); // backing write inside a hook (step 50)
                        }
                        place.steps.push(PlaceStep::Prop(name));
                    }
                    MemberSel::Dynamic(name) => place.steps.push(PlaceStep::PropDyn(name)),
                }
                Ok(place)
            }
            // A call/`new`/`clone` result as the root of a write target
            // (`f()->prop = v`, `f()['k'] = v`): PHP treats the result as a
            // temporary and allows the write (property writes reach the real
            // object via its handle; pure index writes land in the discarded
            // temp). Only expressions PHP itself treats as temporaries may root
            // a `Value` place — real places that are merely unsupported here
            // (`$$x`, `?->`) keep the honest error, since a
            // temp copy would silently drop their writes.
            Expression::Call(_) | Expression::Instantiation(_) | Expression::Clone(_) => {
                Ok(Place {
                    base: PlaceBase::Value(Box::new(self.lower_expr(lhs)?)),
                    steps: Vec::new(),
                })
            }
            // S-195: a bare `C::$p` as the target of `=&`, of a destructuring or of `foreach`.
            Expression::Access(Access::StaticProperty(_)) => self.lower_test_place(lhs, line),
            _ => Err(LowerError::Unsupported {
                what: "assignment target",
                line,
            }),
        }
    }

    /// A `foreach` key/value target: Tier 1 supports only a direct variable
    /// (`list()` destructuring is deferred).
    pub(super) fn foreach_slot(&mut self, target: &Expression, line: Line) -> Result<Slot, LowerError> {
        match target {
            Expression::Variable(Variable::Direct(d)) => Ok(self.slot_for(strip_dollar(d.name))),
            _ => Err(LowerError::Unsupported {
                what: "foreach list target",
                line,
            }),
        }
    }

    /// A `foreach` KEY target: a plain variable binds its slot; a writable
    /// place (`$obj->k['x']`, `$ks[]`) binds a temp plus a `place = $temp;`
    /// body-prelude statement (PHP runs it AFTER the value's — the caller
    /// orders the preludes). `&$k` and `list(...)` keys are PHP compile fatals.
    pub(super) fn foreach_key_slot(
        &mut self,
        target: &Expression,
        line: Line,
    ) -> Result<(Slot, Option<crate::hir::Stmt>), LowerError> {
        if matches!(target, Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)))
        {
            return Err(LowerError::Fatal {
                message: "Key element cannot be a reference".to_string(),
                line,
            });
        }
        if matches!(
            target,
            Expression::Array(_) | Expression::List(_) | Expression::LegacyArray(_)
        ) {
            return Err(LowerError::Fatal {
                message: "Cannot use list as key element".to_string(),
                line,
            });
        }
        if let Expression::Variable(Variable::Direct(d)) = target {
            return Ok((self.slot_for(strip_dollar(d.name)), None));
        }
        let temp = self.fresh_list_temp();
        let src = Expr { line, kind: ExprKind::Var(temp) };
        let place = self.lower_place(target, line)?;
        let stmt = crate::hir::Stmt {
            line,
            kind: crate::hir::StmtKind::Expr(Expr {
                line,
                kind: ExprKind::AssignPlace(place, Box::new(src)),
            }),
        };
        Ok((temp, Some(stmt)))
    }

    /// A `foreach` *value* target, which may be by reference (`&$v`, step 11d-3).
    /// Returns the bound slot plus whether the binding is by reference.
    pub(super) fn foreach_value_slot(
        &mut self,
        target: &Expression,
        line: Line,
    ) -> Result<(Slot, bool), LowerError> {
        if let Expression::UnaryPrefix(u) = target {
            if let UnaryPrefixOperator::Reference(_) = u.operator {
                return Ok((self.foreach_slot(u.operand, line)?, true));
            }
        }
        Ok((self.foreach_slot(target, line)?, false))
    }

    fn lower_array_elements<'a, I>(&mut self, it: I, line: Line) -> Result<Vec<ArrayElem>, LowerError>
    where
        I: Iterator<Item = &'a ArrayElement<'a>>,
    {
        let mut out = Vec::new();
        for el in it {
            match el {
                ArrayElement::KeyValue(kv) => {
                    let key = Some(self.lower_expr(kv.key)?);
                    let (value, by_ref) = self.lower_array_value(kv.value, line)?;
                    out.push(ArrayElem { key, value, by_ref });
                }
                ArrayElement::Value(v) => {
                    let (value, by_ref) = self.lower_array_value(v.value, line)?;
                    out.push(ArrayElem { key: None, value, by_ref });
                }
                // `[...$src]` array spread (PHP 8.1): a keyless element whose value
                // is a `Spread`, expanded at run time (step 51).
                ArrayElement::Variadic(v) => out.push(ArrayElem {
                    key: None,
                    value: Expr {
                        line,
                        kind: ExprKind::Spread(Box::new(self.lower_expr(v.value)?)),
                    },
                    by_ref: false,
                }),
                // A missing element `[, ]` is only valid in a destructuring
                // pattern; in an array literal it is PHP's compile-time fatal.
                ArrayElement::Missing(_) => {
                    return Err(LowerError::Fatal {
                        message: "Cannot use empty array elements in arrays".to_string(),
                        line,
                    })
                }
            }
        }
        Ok(out)
    }

    /// Lower an array-element value, recognising a by-reference element
    /// (`['k' => &$v]`): the element aliases the source place's cell. A bare
    /// variable lowers to `Op::PushRef`; any other place (`&$a[0]`, `&$o->p`,
    /// nested paths) compiles to `Op::MakeRef` over its field path — the
    /// compiler rejects a non-place source there.
    fn lower_array_value(
        &mut self,
        value: &Expression,
        _line: Line,
    ) -> Result<(Expr, bool), LowerError> {
        if let Expression::UnaryPrefix(u) = value {
            if let UnaryPrefixOperator::Reference(_) = u.operator {
                let inner = self.lower_expr(u.operand)?;
                return Ok((inner, true));
            }
        }
        Ok((self.lower_expr(value)?, false))
    }

    /// Lower `[targets] = rhs` / `list(targets) = rhs` array destructuring (step
    /// 51): evaluate `rhs` once, then destructure it into the target list. When the
    /// pattern binds any target by reference (`[&$x] = …`) and `rhs` is itself a
    /// place, the source place is threaded through so the references write back into
    /// the source array (list-reference semantics).
    pub(super) fn lower_destructure_assign<'a, I>(
        &mut self,
        elements: I,
        rhs: &Expression,
        line: Line,
    ) -> Result<ExprKind, LowerError>
    where
        I: Iterator<Item = &'a ArrayElement<'a>> + Clone,
    {
        // A by-reference target needs the source as a navigable place; only attempt
        // it when `rhs` is an lvalue (a non-place rhs — e.g. `[&$v] = f()` — aliases
        // the value copy instead, with no writeback).
        let src_place = if elements.clone().any(elem_has_ref) {
            if !super::list_ref::referenceable(rhs) {
                return Err(LowerError::Fatal { message: "Cannot assign reference to non referenceable value".into(), line });
            }
            self.lower_place(rhs, line).ok()
        } else {
            None
        };
        let source = self.lower_expr(rhs)?;
        let kind = self.destructure_into(elements, source, src_place, line)?.kind;
        Ok(kind)
    }

    /// Build a [`ExprKind::ListAssign`] that destructures the already-lowered
    /// `source` value into `elements`. Each target reads `temp[key]`; a nested
    /// list target recurses (its source is that `temp[key]`). When `src_place` is
    /// given and the pattern (here or nested) binds a target by reference, `temp` is
    /// aliased to `src_place` so a `&temp[key]` promotes the real source element.
    fn destructure_into<'a, I>(
        &mut self,
        elements: I,
        source: Expr,
        src_place: Option<Place>,
        line: Line,
    ) -> Result<Expr, LowerError>
    where
        I: Iterator<Item = &'a ArrayElement<'a>> + Clone,
    {
        let temp = self.fresh_list_temp();
        let mut assigns = Vec::new();
        let mut pos: i64 = 0;
        for el in elements {
            let (target, key) = match el {
                // `[, $b]`: a hole still advances the positional index.
                ArrayElement::Missing(_) => {
                    pos += 1;
                    continue;
                }
                ArrayElement::Value(v) => {
                    let key = Expr { line, kind: ExprKind::Int(pos) };
                    pos += 1;
                    (v.value, key)
                }
                ArrayElement::KeyValue(kv) => (kv.value, self.lower_expr(kv.key)?),
                ArrayElement::Variadic(_) => {
                    return Err(LowerError::Unsupported { what: "spread in destructuring", line })
                }
            };
            // The real source element for this target: `rhs_place[key]` when `rhs`
            // is a place (so a `&$x` leaf promotes the actual element, navigating
            // only the leaf — not the intermediate levels). `None` when `rhs` was a
            // value (refs then alias `temp[key]` instead, with no writeback).
            let child_src = src_place.as_ref().map(|p| {
                let mut q = p.clone();
                q.steps.push(PlaceStep::Index(key.clone()));
                q
            });
            assigns.push(self.destructure_target(target, temp, key, child_src, line)?);
        }
        Ok(Expr {
            line,
            kind: ExprKind::ListAssign { temp, rhs: Box::new(source), assigns },
        })
    }

    /// Build the assignment for one destructuring target. A nested `[...]`/`list(...)`
    /// recurses; a by-reference leaf `&$x` binds `$x` to the real source element
    /// `src` (the original `$arr[key]` when known, else the value copy `temp[key]`);
    /// a plain leaf copies `temp[key]`.
    fn destructure_target(
        &mut self,
        target: &Expression,
        temp: Slot,
        key: Expr,
        src: Option<Place>,
        line: Line,
    ) -> Result<Expr, LowerError> {
        // `[&$x] = …`: bind `$x` as a reference to the source element. When `src`
        // names the real source array element, the reference is promoted there
        // (list-reference writeback); otherwise it aliases the value copy `temp[key]`.
        if let Expression::UnaryPrefix(u) = target {
            if let UnaryPrefixOperator::Reference(_) = u.operator {
                let tgt_place = self.lower_place(u.operand, line)?;
                let source = src.unwrap_or_else(|| Place {
                    base: PlaceBase::Local(temp),
                    steps: vec![PlaceStep::Index(key.clone())],
                });
                return Ok(Expr {
                    line,
                    kind: ExprKind::AssignRef { target: tgt_place, source, read: None },
                });
            }
        }
        // The value read `temp[key]`.
        let elem = Expr {
            line,
            kind: ExprKind::Index {
                base: Box::new(Expr { line, kind: ExprKind::Var(temp) }),
                index: Box::new(key),
            },
        };
        // A nested list/array target destructures `temp[key]` in turn; its real
        // source (for by-reference grandchildren) is `src` = `rhs_place[key]`.
        match target {
            Expression::Array(arr) => return self.destructure_into(arr.elements.iter(), elem, src, line),
            Expression::List(l) => return self.destructure_into(l.elements.iter(), elem, src, line),
            Expression::LegacyArray(la) => {
                return self.destructure_into(la.elements.iter(), elem, src, line)
            }
            _ => {}
        }
        // A leaf lvalue (`$x`, `$a[i]`, `$o->p`) gets a plain assignment.
        let place = self.lower_place(target, line)?;
        let kind = if let (PlaceBase::Local(slot), true) = (&place.base, place.steps.is_empty()) {
            ExprKind::Assign(*slot, Box::new(elem))
        } else {
            ExprKind::AssignPlace(place, Box::new(elem))
        };
        Ok(Expr { line, kind })
    }

    /// `foreach (… as [$a,$b])` / `as list(...)`: when the value target is a list
    /// pattern, bind the element to a fresh temp and return that temp plus the
    /// destructuring statement to prepend to the loop body (step 51). Returns
    /// `None` for an ordinary (single-variable) value target.
    pub(super) fn foreach_destructure(
        &mut self,
        target: &Expression,
        line: Line,
    ) -> Result<Option<(Slot, crate::hir::Stmt, bool)>, LowerError> {
        if !matches!(
            target,
            Expression::Array(_) | Expression::List(_) | Expression::LegacyArray(_)
        ) {
            // `foreach (... as &$obj->prop)`: iterate by reference into a temp
            // and alias the place to it at the top of the body (`place =& $t`)
            // — writes through either side then reach the element.
            if let Expression::UnaryPrefix(u) = target {
                if matches!(u.operator, UnaryPrefixOperator::Reference(_))
                    && !matches!(u.operand, Expression::Variable(Variable::Direct(_)))
                {
                    let temp = self.fresh_list_temp();
                    let place = self.lower_place(u.operand, line)?;
                    let stmt = crate::hir::Stmt {
                        line,
                        kind: crate::hir::StmtKind::Expr(Expr {
                            line,
                            kind: ExprKind::AssignRef {
                                target: place,
                                source: Place {
                                    base: PlaceBase::Local(temp),
                                    steps: Vec::new(),
                                },
                                read: None,
                            },
                        }),
                    };
                    return Ok(Some((temp, stmt, true)));
                }
            }
            // Any non-variable WRITABLE place as the value target
            // (`foreach (... as $this->reference)`, `as $a['k']`): bind the
            // element into a temp and prepend `place = $temp;` to the body —
            // the same shape as the list-destructure path below (ORM's
            // DDC117Test iterates into `$this->reference`).
            if !matches!(target, Expression::Variable(Variable::Direct(_)))
                && !matches!(target, Expression::UnaryPrefix(u) if matches!(u.operator, UnaryPrefixOperator::Reference(_)))
            {
                let temp = self.fresh_list_temp();
                let src = Expr { line, kind: ExprKind::Var(temp) };
                let place = self.lower_place(target, line)?;
                let stmt = crate::hir::Stmt {
                    line,
                    kind: crate::hir::StmtKind::Expr(Expr {
                        line,
                        kind: ExprKind::AssignPlace(place, Box::new(src)),
                    }),
                };
                return Ok(Some((temp, stmt, false)));
            }
            return Ok(None);
        }
        // A by-reference target inside a `foreach` value pattern (`foreach ($a as
        // [&$x])`) needs the loop to iterate by reference so the destructure can
        // write back; that combination is unsupported, so keep the whole test a skip
        // rather than silently iterating a value copy (no writeback).
        if target_has_ref(target) {
            return Err(LowerError::Unsupported { what: "by-reference destructuring", line });
        }
        let temp = self.fresh_list_temp();
        let src = Expr { line, kind: ExprKind::Var(temp) };
        // `foreach` binds the element into `temp` by value, so list-reference
        // targets inside the pattern have no source place to write back to (passed
        // as `None`); a `&$x` leaf there stays unsupported via `lower_place`.
        let kind = match target {
            Expression::Array(arr) => {
                self.destructure_into(arr.elements.iter(), src, None, line)?.kind
            }
            Expression::List(l) => self.destructure_into(l.elements.iter(), src, None, line)?.kind,
            Expression::LegacyArray(la) => {
                self.destructure_into(la.elements.iter(), src, None, line)?.kind
            }
            _ => unreachable!(),
        };
        let stmt = crate::hir::Stmt {
            line,
            kind: crate::hir::StmtKind::Expr(Expr { line, kind }),
        };
        Ok(Some((temp, stmt, false)))
    }
}

/// Whether a destructuring element binds (or nests) a by-reference target
/// (`&$x`) — decides whether `lower_destructure_assign` must thread the source as
/// a place so the references can write back into it.
fn elem_has_ref(el: &ArrayElement) -> bool {
    match el {
        ArrayElement::Value(v) => target_has_ref(v.value),
        ArrayElement::KeyValue(kv) => target_has_ref(kv.value),
        _ => false,
    }
}

/// Whether a destructuring *target* is, or recursively contains, a `&$x` leaf.
fn target_has_ref(target: &Expression) -> bool {
    match target {
        Expression::UnaryPrefix(u) => matches!(u.operator, UnaryPrefixOperator::Reference(_)),
        Expression::Array(arr) => arr.elements.iter().any(elem_has_ref),
        Expression::List(l) => l.elements.iter().any(elem_has_ref),
        Expression::LegacyArray(la) => la.elements.iter().any(elem_has_ref),
        _ => false,
    }
}
