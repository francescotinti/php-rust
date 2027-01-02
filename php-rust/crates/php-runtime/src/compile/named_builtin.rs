//! S-195 — a builtin called with named arguments the compile-time table (`builtin_param_names`) cannot reorder.
use super::*;

/// An argument that neither speaks nor acts when evaluated: a literal, a variable, a place.
fn quiet(e: &Expr) -> bool {
    matches!(e.kind, ExprKind::Var(_) | ExprKind::Null | ExprKind::Bool(_) | ExprKind::Int(_) | ExprKind::Float(_) | ExprKind::Str(_))
        || super::expr_field_place(e).is_some_and(|p| matches!(p.base, PlaceBase::Local(_) | PlaceBase::This))
}

impl<'a> super::FnCompiler<'a> {
    /// The arguments of a call bound by name at run time (the callee, hence its by-reference parameters, is not
    /// known here): a variable or a place is sent as on a dynamic call and settled by the binder (vm/named_place).
    pub(super) fn push_named_site_args(&mut self, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        let all: Vec<&Expr> = args.iter().chain(named.iter().map(|(_, e)| e)).collect();
        let mut sent = Vec::new();
        for (i, e) in all.iter().enumerate() {
            if matches!(e.kind, ExprKind::Spread(_)) {
                return Err(CompileError::Unsupported("argument unpacking (spread)".into()));
            }
            self.send_by_name(e, all[i + 1..].iter().all(|l| quiet(l)), &mut sent)?;
        }
        self.snapshot_hazard_sends(&sent);
        Ok(())
    }

    /// One value of a site bound by name. A plain variable is always sent as a place (only an undefined one can
    /// speak, at the bind); a place with steps is deferred only when nothing after it in the list can speak or
    /// act — else its read, and its warnings, would come after theirs — and is read here otherwise.
    fn send_by_name(&mut self, e: &Expr, later_quiet: bool, sent: &mut Vec<(crate::bytecode::Addr, crate::hir::Slot)>) -> R<()> {
        match &e.kind {
            ExprKind::Var(slot) => {
                let at = self.emit(Op::PushRefArg(*slot));
                sent.push((at, *slot));
                Ok(())
            }
            _ if later_quiet => self.push_dyn_args(std::slice::from_ref(e)),
            _ => self.expr(e),
        }
    }

    /// A named argument of a dynamic call, lowered as the unpacking of a one-entry array whose entry is marked
    /// by-reference (lower/named_spread): the value is sent as a dynamic argument. `false` for any other unpacking.
    pub(super) fn named_arg_spread(&mut self, src: &Expr) -> R<bool> {
        let ExprKind::Array(elems) = &src.kind else { return Ok(false) };
        let [crate::hir::ArrayElem { key: Some(Expr { kind: ExprKind::Str(name), .. }), value, by_ref: true }] = &elems[..] else { return Ok(false) };
        self.emit(Op::ArrayInit);
        let k = self.konst(Const::Str(php_types::PhpStr::new(name.clone())));
        self.emit(Op::PushConst(k));
        self.push_dyn_args(std::slice::from_ref(value))?;
        self.emit(Op::ArrayInsert);
        Ok(true)
    }

    /// Any builtin of the stub table is laid out by the VM (`vm/zpp`: names to positions, gaps filled with the
    /// declared defaults): the arguments travel as one unpacked array, names as its string keys.
    pub(super) fn builtin_named_at_run_time(&mut self, name: &[u8], fallback: Option<&[u8]>, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        let bname = fallback.unwrap_or(name);
        // (p.84) Not a builtin at all: a user function of another unit (an include, an eval, a conditional
        // declaration) or an undefined one. Resolved at the call, the names bound by the callee found there.
        if self.ctx.registry.get(bname).is_none() && (bname.starts_with(b"\\") || crate::vm::host_builtin_canonical(bname).is_none()) && !crate::vm::has_spec(bname) { // (lot 99: `\` marks a disabled name)
            match fallback {
                Some(fb) => {
                    self.build_args_array_named(args, named)?;
                    self.emit(Op::CallNsFallbackArgs { name: name.into(), fallback: fb.into() });
                }
                None => {
                    let k = self.konst(Const::Str(php_types::PhpStr::new(name.strip_prefix(b"\\").unwrap_or(name))));
                    self.emit(Op::PushConst(k));
                    self.build_args_array_named(args, named)?;
                    self.emit(Op::CallValueArgs);
                }
            }
            return Ok(());
        }
        // (lot 82) Unqualified in a namespace: a function declared there by now is the callee, and binds the names
        // itself; else the builtin, by its own names (lot 69, `ns_ref_call`: the question is asked at run time).
        if let Some(fb) = fallback {
            let k = self.konst(Const::Str(php_types::PhpStr::new(name)));
            self.emit(Op::PushConst(k));
            self.emit(Op::CallHostBuiltin { name: b"__ns_fn"[..].into(), argc: 1 });
            let to_host = self.emit(Op::JumpIfFalse(0));
            self.build_args_array_named(args, named)?;
            self.emit(Op::CallNsFallbackArgs { name: name.into(), fallback: fb.into() });
            let to_end = self.emit(Op::Jump(0));
            let at = self.here();
            self.patch_target(to_host, at);
            self.builtin_named_at_run_time(fb, None, args, named)?;
            let at = self.here();
            self.patch_target(to_end, at);
            return Ok(());
        }
        // S-195 lot 82: names that fill the positions without a gap are the positional call one could have written
        // (the only form a by-reference parameter, a variadic builtin or one compiled in a form of its own takes),
        // as long as the arguments are still evaluated in the order they are written.
        let hand = super::builtin_param_names(bname).map(<[_]>::to_vec); // the older table, for a builtin without a stub
        if let Some(pn) = crate::vm::param_names(bname).map(|pn| pn.iter().map(|n| n.as_bytes()).collect::<Vec<&[u8]>>()).or(hand) {
            let at = |n: &[u8]| pn.iter().position(|p| *p == n);
            if let Some(combined) = super::reorder_named_args(args, named, &pn) {
                if named.windows(2).all(|w| at(&w[0].0) < at(&w[1].0)) || named.iter().all(|(_, e)| quiet(e)) {
                    return self.call(name, fallback, &combined, &[]);
                }
            }
        }
        if !crate::vm::can_layout(bname, &named.iter().map(|(n, _)| &n[..]).collect::<Vec<_>>()) {
            return Err(CompileError::Unsupported("builtin call with named arguments".into()));
        }
        self.build_args_array_named(args, named)?;
        self.emit(Op::CallBuiltinSpread { name: bname.to_ascii_lowercase().into(), spreads: vec![true].into() });
        Ok(())
    }

    /// [`Self::build_args_array`] plus trailing **named** arguments, inserted with
    /// their parameter name as string key (the encoding `Op::InvokeCtorArgs`
    /// decodes back into a named binding — see `split_args_from_array_value`).
    pub(super) fn build_args_array_named(&mut self, args: &[Expr], named: &[(Box<[u8]>, Expr)]) -> R<()> {
        self.build_args_array(args)?;
        let mut sent = Vec::new(); // (p.84) the plain-variable sends among the named values (`arg_hazard`)
        for (i, (name, e)) in named.iter().enumerate() {
            // S-195: a name given twice keeps its own entry (the array would silently keep one value): the key carries the
            // sentinel `calls::DUP_NAME` and its index, `split_args_from_array_value` reads the name back and the binder
            // raises "overwrites".
            let key = if named[..i].iter().any(|(n, _)| n == name) { [&name[..], super::DUP_NAME, i.to_string().as_bytes()].concat().into_boxed_slice() } else { name.clone() };
            let k = self.konst(Const::Str(php_types::PhpStr::new(key)));
            // S-195: after an unpacking the array may already hold the name: it enters as a one-name unpacking, which
            // marks the repeat the same way (`calls::spread_name`).
            let after_spread = args.iter().any(|a| matches!(a.kind, ExprKind::Spread(_)));
            if after_spread { self.emit(Op::ArrayInit); }
            self.emit(Op::PushConst(k));
            // (p.84) a variable or a place is settled by the binder once the callee is known (vm/named_place)
            self.send_by_name(e, named[i + 1..].iter().all(|(_, l)| quiet(l)), &mut sent)?;
            self.emit(Op::ArrayInsert);
            if after_spread { self.emit(Op::ArgsSpread); }
        }
        self.snapshot_hazard_sends(&sent);
        Ok(())
    }
}
