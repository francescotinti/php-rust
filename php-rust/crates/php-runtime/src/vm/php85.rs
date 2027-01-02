//! S-195 p.75 — PHP 8.5 at run time: `clone($o, [...])` and `#[\NoDiscard]`.

use super::*;

/// Set once any compiled class declares a static property with an asymmetric write visibility: until then the
/// static write ops skip the check altogether (S-195 p.78).
pub(crate) static ANY_STATIC_ASET: std::sync::atomic::AtomicBool = std::sync::atomic::AtomicBool::new(false);
/// The variables a frame creates by name at run time, in creation order as Zend's symbol table keeps them (cure 126).
pub(in crate::vm) type DynVars = indexmap::IndexMap<Vec<u8>, Zval, std::hash::BuildHasherDefault<rustc_hash::FxHasher>>;
/// Some class declares a typed static property (`static_typed`).
pub(crate) static ANY_STATIC_TYPED: std::sync::atomic::AtomicBool = std::sync::atomic::AtomicBool::new(false);

#[path = "static_typed.rs"]
mod static_typed;
#[path = "aa_path.rs"]
pub(in crate::vm) mod aa_path; #[path = "hook_view.rs"] pub(in crate::vm) mod hook_view; #[path = "magic_ref.rs"] mod magic_ref; #[path = "class_consts.rs"] mod class_consts;
#[path = "attr_text.rs"]
pub(crate) mod attr_text;
#[path = "ctor_pending.rs"]
mod ctor_pending;
#[path = "lot91_hosts.rs"]
mod lot91_hosts;
#[path = "autoload_reg.rs"]
mod autoload_reg;
#[path = "preg_delim.rs"]
pub(in crate::vm) mod preg_delim;
#[path = "magic_get_typed.rs"]
mod magic_get_typed; #[path = "array_props.rs"] pub(in crate::vm) mod array_props; #[path = "spl_iter.rs"] pub(in crate::vm) mod spl_iter; #[path = "typed_edges.rs"] mod typed_edges; #[path = "repeat_err.rs"] mod repeat_err;
#[path = "lot18_builtins.rs"]
mod lot18_builtins;
#[path = "const_cycle.rs"]
mod const_cycle;
#[path = "ini_parse.rs"]
mod ini_parse;
#[path = "dyn_ref_builtin.rs"]
mod dyn_ref_builtin;
#[path = "lot19_builtins.rs"]
mod lot19_builtins;
pub(in crate::vm) use lot19_builtins::{noted, resources_reset};
#[path = "declared_order.rs"]
mod declared_order;
#[path = "engine_classes.rs"]
pub(in crate::vm) mod engine_classes;
pub(in crate::vm) use declared_order::{alias_at, alias_reset};
#[path = "pcntl_wait.rs"]
mod pcntl_wait;
#[path = "signal_info.rs"]
mod signal_info;
pub(in crate::vm) use signal_info::{fiber_switch_blocked, pcntl_mark_info};
#[path = "static_isset.rs"]
mod static_isset;
#[path = "static_uninit.rs"]
mod static_uninit;
#[path = "static_call_check.rs"]
mod static_call_check;
#[path = "closure_uses_this.rs"]
mod closure_uses_this;
#[path = "unset_bridge.rs"]
mod unset_bridge;
#[path = "var_dyn_place.rs"]
mod var_dyn_place;
#[path = "spl_members.rs"]
mod spl_members;
#[path = "serialize_refusal.rs"]
mod serialize_refusal;
#[path = "zend_test.rs"]
pub(in crate::vm) mod zend_test;
#[path = "enum_serial.rs"]
mod enum_serial;
#[path = "declare_link.rs"]
mod declare_link;
#[path = "link_note.rs"]
mod link_note;
#[path = "object_pointer.rs"]
pub(in crate::vm) mod object_pointer;
#[path = "hook_reflect.rs"]
pub(in crate::vm) mod hook_reflect;
#[path = "dtor_nest.rs"]
mod dtor_nest;
#[path = "opcache.rs"]
pub(in crate::vm) mod opcache;
#[path = "closure_statics.rs"]
mod closure_statics;
#[path = "settype.rs"]
mod settype;
#[path = "trait_names.rs"]
mod trait_names;
#[path = "trait_shadow.rs"]
mod trait_shadow;
#[path = "rel_callable.rs"]
mod rel_callable;
#[path = "callable_note.rs"]
mod callable_note;
#[path = "const_ty.rs"]
mod const_ty;
#[path = "internal_sigs.rs"]
mod internal_sigs;

/// The object handle Zend's internal iterator occupies while the engine walks a Traversable (`foreach`, argument
/// and array unpacking, `iterator_to_array`, `yield from`): taken from the handle space, given back when dropped
/// (cure 129). Objects created meanwhile are numbered after it, as in PHP.
pub(in crate::vm) struct IterHandle(std::cell::Cell<u32>);

impl IterHandle {
    /// The loop was the last holder of the object `owner`: the handle goes back right after the object's own.
    pub(in crate::vm) fn after(&self, owner: u32) {
        php_types::free_object_id_after(owner, self.0.replace(0));
    }
}

impl Drop for IterHandle {
    fn drop(&mut self) {
        php_types::free_object_id(self.0.get());
    }
}

impl<'m> Vm<'m> {
    /// The hidden `__ret_none` (compile/func): a function with a declared return type ran off its end.
    pub(super) fn ho_ret_none(&mut self) -> PhpError {
        let func = self.frames[self.frames.len() - 1].func;
        match func.ret_hint.as_ref() {
            Some(h) => self.return_type_error(func, h, "none"),
            None if matches!(&func.ret_reflect_type, Some(crate::hir::ReflectType::Single(t, _)) if &t.name[..] == b"never") => { let name = self.qualified_callee_name(func); PhpError::TypeError(format!("{name}(): never-returning {} must not implicitly return", if name.contains("::") { "method" } else { "function" })) }
            None if matches!(&func.ret_reflect_type, Some(crate::hir::ReflectType::Single(t, _)) if &t.name[..] == b"mixed") => PhpError::TypeError(format!("{}(): Return value must be of type mixed, none returned", self.qualified_callee_name(func))),
            None => PhpError::TypeError("Return value must be of a declared type, none returned".to_string()),
        }
    }

    /// What a late-bound declaration says of a supertype it cannot bind: not found, or — for a `use` — found and
    /// not a trait (zend_do_bind_traits).
    pub(in crate::vm) fn missing_sym_msg(&self, word: &str, decl: &[u8], missing: &[u8]) -> String {
        match self.class_index.get(&missing.to_ascii_lowercase()) {
            Some(&cid) if word == "Trait" => format!("{} cannot use {} - it is not a trait", String::from_utf8_lossy(decl), String::from_utf8_lossy(&self.classes[cid].name)),
            _ => format!("{word} \"{}\" not found", String::from_utf8_lossy(missing)),
        }
    }

    /// (S-195 lot 88) The hidden `__yield_call`: the same judgement for the call a by-reference generator yields.
    pub(in crate::vm) fn ho_yield_call(&mut self, mut args: Vec<Zval>) -> Zval {
        let v = args.pop().unwrap_or(Zval::Null);
        if !matches!(v, Zval::Ref(_)) { self.diags.push(Diag::Notice("Only variable references should be yielded by reference".to_string())); }
        v
    }

    /// The hidden `__ret_call` (compile/assign `ret_is_call`): the call a by-reference function returns gave a
    /// reference, which goes on as it is, or a value, which is noticed.
    pub(in crate::vm) fn ho_ret_call(&mut self, mut args: Vec<Zval>) -> Zval {
        let v = args.pop().unwrap_or(Zval::Null);
        if !matches!(v, Zval::Ref(_)) { self.diags.push(Diag::Notice("Only variable references should be returned by reference".to_string())); }
        v
    }

    /// The hidden `__arg_call` (compile/call_ref_arg): the result of a call sent to a by-reference parameter is a
    /// reference, which is what the parameter binds, or a value, which is noticed and sent as a copy (SEND_VAR_NO_REF).
    pub(in crate::vm) fn ho_arg_call(&mut self, mut args: Vec<Zval>) -> Zval {
        let v = args.pop().unwrap_or(Zval::Null);
        if !matches!(v, Zval::Ref(_)) { self.diags.push(Diag::Notice("Only variables should be passed by reference".to_string())); }
        v
    }

    /// A discarded value dies. A generator never started that nobody else holds is the result of a call nobody
    /// reads: Zend does not create the Generator at all (ZEND_GENERATOR_CREATE without a return value), so its
    /// handle is not held past its frame (`gen_note_dying`).
    #[inline]
    pub(in crate::vm) fn pop_note(&mut self, v: &Zval) {
        let unborn = match v {
            Zval::Generator(g) if Rc::strong_count(g) == 1 && g.borrow().status == php_types::GenStatus::NotStarted => Some(g.borrow().id),
            _ => None,
        };
        self.gc_note(v);
        if let Some(id) = unborn { php_types::release_held_object_id(id, false); }
    }

    /// A prelude function stands in for an internal one: in weak mode `null` given to a scalar parameter that does
    /// not admit it is deprecated and converted, not refused (Zend's zpp).
    pub(in crate::vm) fn internal_null_arg(&mut self, func: &Func, i: usize, hint: &TypeHint, val: Zval) -> Zval {
        if !matches!(val, Zval::Null) || hint.nullable || func.file.as_ref() != b"prelude" { return val; }
        let st = match &hint.kind {
            HintKind::Scalar(st) => st.clone(),
            // (lot 77) a union converts to its first scalar member, in the order zpp prefers them
            HintKind::Union(ms) => match [ScalarType::Int, ScalarType::Float, ScalarType::String, ScalarType::Bool].into_iter().find(|w| ms.iter().any(|m| matches!(m, HintKind::Scalar(s) if s == w))) {
                Some(w) => w,
                None => return val,
            },
            _ => return val,
        };
        let name = func.param_names.get(i).map(|n| format!(" (${})", String::from_utf8_lossy(n))).unwrap_or_default();
        self.diags.push(Diag::Deprecated(format!("{}(): Passing null to parameter #{}{name} of type {} is deprecated", self.qualified_callee_name(func), i + 1, hint.display_name())));
        match st {
            ScalarType::Int => Zval::Long(0),
            ScalarType::Float => Zval::Double(0.0),
            ScalarType::String => Zval::Str(PhpStr::new(Vec::new())),
            ScalarType::Bool => Zval::Bool(false),
        }
    }

    /// A `foreach` step over a generator or an `Iterator` wrote the loop variables: what they held dies here,
    /// before the body runs (cure 131; `frames[top].ip` is already past the `IterNext`).
    pub(in crate::vm) fn iter_step_release(&mut self, top: usize, old: Zval, old_k: Option<Zval>) -> Result<(), PhpError> {
        let (a, b) = (super::hot::drop_scalar(old).err(), old_k.and_then(|k| super::hot::drop_scalar(k).err()));
        if a.is_none() && b.is_none() { return Ok(()); }
        for z in [a, b].into_iter().flatten() { self.gc_note(&z); }
        if !self.frames[top].flags.get(FrameFlags::IN_DESTRUCTOR) && !self.sweep_idle(top, false) {
            let ip = self.frames[top].ip;
            self.gc_sweep(top, ip, false)?;
        }
        Ok(())
    }

    /// The handle of the walk over `v`: a generator or an `Iterator` object takes one; an `IteratorAggregate` does
    /// not (the iterator it returns will), nor does an array or a plain object.
    pub(in crate::vm) fn iter_handle(&mut self, v: &Zval) -> Option<IterHandle> {
        let walked = match v {
            Zval::Ref(c) => return { let inner = c.borrow().clone(); self.iter_handle(&inner) },
            Zval::Generator(_) => true,
            Zval::Object(o) => {
                let cid = o.borrow().class_id as usize;
                self.is_traversable(cid) && !self.is_aggregate(cid)
            }
            _ => false,
        };
        walked.then(|| IterHandle(std::cell::Cell::new(self.next_id())))
    }

    /// `__clone_with($copy, $with)` (see `lower/php85`): each entry is assigned as `$copy->name = value` from the
    /// scope of the call; a readonly property may be written once more, as inside `__clone`.
    pub(super) fn ho_clone_with(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut it = args.into_iter();
        let obj = it.next().unwrap_or(Zval::Null).deref_clone();
        let with = it.next().unwrap_or(Zval::Null).deref_clone();
        let Zval::Array(with) = with else {
            return Err(PhpError::TypeError(format!("clone(): Argument #2 ($withProperties) must be of type array, {} given", with.type_name_for_error())));
        };
        let Zval::Object(o) = &obj else { return Ok(obj) };
        let top = self.frames.len() - 1;
        let cid = o.borrow().class_id as usize;
        let grant = self.readonly_grant(o);
        o.borrow_mut().set_readonly_clone_writable(grant);
        let mut res = Ok(());
        for (k, v) in with.iter() {
            let name: Rc<[u8]> = match k {
                Key::Int(i) => i.to_string().into_bytes().into(),
                Key::Str(s) => s.as_bytes().into(),
            };
            let refused = if name.first() == Some(&0) {
                Some("Cannot access property starting with \"\\0\"")
            } else if matches!(v, Zval::Ref(c) if Rc::strong_count(c) > 1) {
                Some("Cannot assign by reference when cloning with updated properties")
            } else {
                None
            };
            if let Some(m) = refused {
                res = Err(PhpError::Error(m.to_string()));
                break;
            }
            if let Some(decl) = prop_readonly_decl(&self.classes, cid, &name) {
                // (the grant below lifts "already initialised", not the scope a readonly property is written from)
                let (cur, pi) = (self.frames[top].class, prop_info(&self.classes, cid, &name));
                let set_vis = pi.and_then(|pi| pi.set_visibility);
                let seen = pi.is_none_or(|pi| visible_from(&self.classes, cur, pi.visibility, decl));
                if let Some(e) = readonly_write_error(&self.classes, cur, decl, &name, false, set_vis).filter(|_| seen) {
                    res = Err(e);
                    break;
                }
            }
            let ic = crate::bytecode::PropIc::default();
            let baseline = self.frames.len();
            res = self.prop_set_entry::<true>(top, obj.clone(), v.deref_clone(), &name, &ic);
            if res.is_ok() && self.frames.len() > baseline {
                // (a set hook / `__set` frame: without its return cell the bounded run ends at its `Ret`)
                self.frames.last_mut().expect("setter frame").ret_cell = None;
                res = self.drive_to_return(baseline).map(|_| ());
            }
            if res.is_err() {
                break;
            }
        }
        o.borrow_mut().clear_readonly_clone_writable();
        res.map(|_| obj)
    }

    /// The cell of a static property for WRITING: an asymmetric `private(set)` / `protected(set)` (8.5) is checked
    /// against the scope of frame `top` first.
    #[inline]
    pub(super) fn ensure_static_w(&mut self, target: ClassTarget, name: &[u8], top: usize, ip: usize, how: &str) -> Result<Option<Rc<RefCell<Zval>>>, PhpError> {
        if ANY_STATIC_ASET.load(std::sync::atomic::Ordering::Relaxed) {
            self.static_set_check(target, name, top, how)?;
        }
        self.ensure_static(target, name, top, ip)
    }

    #[cold]
    #[inline(never)]
    fn static_set_check(&mut self, target: ClassTarget, name: &[u8], top: usize, how: &str) -> Result<(), PhpError> {
        let start = self.target_class_id(target, top)?;
        let Some((decl, idx)) = find_static_prop(&self.classes, start, name) else { return Ok(()) };
        let entry = &self.classes[decl].static_props[idx];
        let (cur, Some(set_vis)) = (self.frames[top].class, entry.set_visibility) else { return Ok(()) };
        if !visible_from(&self.classes, cur, entry.visibility, decl) || visible_from(&self.classes, cur, set_vis, decl) {
            return Ok(()); // (not readable from here: `ensure_static` reports that; or writable)
        }
        let kind = if set_vis == crate::hir::Visibility::Private { "private" } else { "protected" };
        let scope = match cur {
            Some(c) => format!("scope {}", String::from_utf8_lossy(&self.classes[c].name)),
            None => "global scope".to_string(),
        };
        Err(PhpError::Error(format!("Cannot {how} {kind}(set) property {}::${} from {scope}", String::from_utf8_lossy(&self.classes[decl].name), String::from_utf8_lossy(name))))
    }

    /// `E_STRICT` read (see `lower/php85`): the level was removed in 8.4, the constant is deprecated.
    pub(super) fn ho_e_strict(&mut self) -> Result<Zval, PhpError> {
        let line = self.cur_line(self.frames.len().saturating_sub(1));
        self.flush_diags(line)?;
        self.raise_diagnostic(8192, "Constant E_STRICT is deprecated since 8.4, the error level was removed", line)?;
        Ok(Zval::Long(2048))
    }

    /// `MT_RAND_PHP` read (deprecated since 8.3), same route as `E_STRICT`.
    pub(super) fn ho_mt_rand_php(&mut self) -> Result<Zval, PhpError> {
        let line = self.cur_line(self.frames.len().saturating_sub(1));
        self.flush_diags(line)?;
        self.raise_diagnostic(8192, "Constant MT_RAND_PHP is deprecated since 8.3, as it uses a biased non-standard variant of Mt19937", line)?;
        Ok(Zval::Long(1))
    }

    /// The readonly properties of a fresh copy, by storage key: each may be written once more (`__clone`, clone with).
    /// A private property is stored under its mangled key; its declaration is looked up by the bare name.
    pub(super) fn readonly_grant(&self, o: &Rc<RefCell<Object>>) -> Vec<Box<[u8]>> {
        let b = o.borrow();
        let cid = b.class_id as usize;
        let bare = |n: &[u8]| n.iter().rposition(|&c| c == 0).map_or(n.to_vec(), |i| n[i + 1..].to_vec());
        b.props.iter().map(|(n, _)| n.to_vec().into_boxed_slice()).filter(|n| prop_readonly_decl(&self.classes, cid, &bare(n)).is_some()).collect()
    }

    /// Exceptions are uncloneable (`Exception::__clone` is private and final).
    pub(super) fn is_throwable_obj(&self, o: &Rc<RefCell<Object>>) -> bool {
        self.throwable_id.is_some_and(|t| self.instance_of(o.borrow().class_id as usize, t))
    }

    /// `#[\NoDiscard]`: the call is a statement of its own (the next op of the caller drops the value).
    #[cold]
    #[inline(never)]
    pub(super) fn nodiscard_notice(&mut self, func: &'m Func, module: &'m Module, class: Option<ClassId>, line: Line) -> Result<(), PhpError> {
        self.nodiscard_notice_as(func, module, class, line, None)
    }

    /// (lot 42) `called`: the name a `__call` / `__callStatic` trampoline was reached under.
    #[cold]
    #[inline(never)]
    pub(super) fn nodiscard_notice_as(&mut self, func: &'m Func, module: &'m Module, class: Option<ClassId>, line: Line, called: Option<&[u8]>) -> Result<(), PhpError> {
        let is = |a: &&crate::bytecode::CompiledAttribute| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"NoDiscard");
        let Some(attr) = func.attributes.iter().find(is) else { return Ok(()) };
        let dropped = !self.host_weak
            && self.frames.last().is_some_and(|f| {
                let op = f.ip.checked_sub(1).and_then(|i| f.func.ops.get(i));
                let call = op.map(|op| format!("{op:?}")).unwrap_or_default();
                // (`call_user_func` is a direct call for Zend's compiler; every other builtin USES what its callback returns)
                let direct = match op {
                    Some(Op::CallHostBuiltin { name, .. }) => name.eq_ignore_ascii_case(b"call_user_func") || name.eq_ignore_ascii_case(b"call_user_func_array"),
                    _ => {
                        let op_name = call.split(|c: char| !c.is_ascii_alphanumeric()).next().unwrap_or("");
                        (op_name.contains("Call") || op_name == "InvokeMethod") && !op_name.starts_with("CallBuiltin") && !op_name.starts_with("CallHost")
                    }
                };
                let next = f.func.ops[f.ip.min(f.func.ops.len())..].iter().find(|o| !matches!(o, Op::DerefTop | Op::SuppressEnd));
                direct && matches!(next, Some(Op::Pop))
            });
        if !dropped {
            return Ok(());
        }
        let baseline = self.frames.len();
        self.frames.push(Frame::new(&attr.args_thunk, module));
        let args = self.drive_to_return(baseline)?;
        let args = self.attr_strings("NoDiscard", args, module.strict)?;
        let name = String::from_utf8_lossy(called.unwrap_or(&func.name));
        let mut msg = match class {
            Some(cid) => format!("The return value of method {}::{}()", String::from_utf8_lossy(&self.classes[cid].name), name),
            None => format!("The return value of function {name}()"),
        };
        msg.push_str(" should either be used or intentionally ignored by casting it as (void)");
        if let Zval::Array(a) = args.deref_clone() {
            if let Some(Zval::Str(s)) = a.iter().next().map(|(_, v)| v.deref_clone()) {
                msg.push_str(", ");
                msg.push_str(&String::from_utf8_lossy(s.as_bytes()));
            }
        }
        if let Some(s) = php_types::anon_scrub(&msg) {
            msg = s;
        }
        self.flush_diags(line)?;
        self.raise_diagnostic(512, &msg, line)
    }
}

/// The hidden `__float_default` (see `lower/float_default`): the default of a float type, evaluated; an
/// integer becomes the float Zend stores, anything else passes.
pub(super) fn float_default(args: &[Zval]) -> Zval {
    match args.first() {
        Some(Zval::Long(n)) => Zval::Double(*n as f64),
        Some(v) => v.clone(),
        None => Zval::Null,
    }
}

/// The value `define()` stores: no reference survives inside an array, and a recursive array is refused.
pub(in crate::vm) fn define_value(v: &Zval, seen: &mut Vec<*const std::cell::RefCell<Zval>>) -> Result<Zval, PhpError> {
    match v {
        Zval::Ref(c) => {
            let p = std::rc::Rc::as_ptr(c);
            if seen.contains(&p) {
                return Err(PhpError::ValueError("define(): Argument #2 ($value) cannot be a recursive array".to_string()));
            }
            seen.push(p);
            let r = define_value(&c.borrow(), seen);
            seen.pop();
            r
        }
        Zval::Array(a) if a.iter().any(|(_, e)| matches!(e, Zval::Ref(_) | Zval::Array(_))) => {
            let mut out = PhpArray::new();
            for (k, e) in a.iter() {
                out.insert(k.clone(), define_value(e, seen)?);
            }
            Ok(Zval::Array(out.into()))
        }
        other => Ok(other.clone()),
    }
}

/// The Error of an append past `PHP_INT_MAX` (array literal, spread).
pub(in crate::vm) fn occupied() -> PhpError {
    PhpError::Error("Cannot add element to the array as the next element is already occupied".to_string())
}

/// `new Closure` / `new Generator`: the two engine classes have no class-table entry; `e` is the "not found" of
/// the lookup, replaced by Zend's refusal.
pub(in crate::vm) fn new_refused(class: &Zval, e: PhpError) -> PhpError {
    let Zval::Str(s) = class.deref_clone() else { return e };
    let name = s.as_bytes().strip_prefix(b"\\").unwrap_or(s.as_bytes());
    if name.eq_ignore_ascii_case(b"closure") {
        PhpError::Error("Instantiation of class Closure is not allowed".to_string())
    } else if name.eq_ignore_ascii_case(b"generator") {
        PhpError::Error("The \"Generator\" class is reserved for internal use and cannot be manually instantiated".to_string())
    } else {
        e
    }
}

impl<'m> Vm<'m> {
    /// What Zend says of a value that `$v(...)` cannot turn into a closure: the texts of a dynamic call, not those
    /// of `Closure::fromCallable()` (S-195 lot 17).
    pub(in crate::vm) fn fcc_value_refusal(&mut self, v: &Zval) -> Result<(), PhpError> {
        let refuse = |m: String| Err(PhpError::Error(m));
        let missing = |vm: &mut Self, name: &[u8]| -> Result<(), PhpError> {
            let name = name.strip_prefix(b"\\").unwrap_or(name);
            match vm.resolve_class_autoload(name)? {
                Some(_) => Ok(()),
                None => Err(PhpError::Error(format!("Class \"{}\" not found", String::from_utf8_lossy(name)))),
            }
        };
        match v {
            Zval::Long(_) | Zval::Double(_) | Zval::Bool(_) | Zval::Null | Zval::Resource(_) => refuse(format!("Value of type {} is not callable", v.type_name_for_error())),
            Zval::Array(a) => {
                if a.len() != 2 {
                    return refuse("Array callback must have exactly two elements".to_string());
                }
                let (Some(c), Some(m)) = (a.get(&Key::Int(0)), a.get(&Key::Int(1))) else { return refuse("Array callback has to contain indices 0 and 1".to_string()) };
                let (c, m) = (c.deref_clone(), m.deref_clone());
                if !matches!(c, Zval::Str(_) | Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_)) {
                    return refuse("First array member is not a valid class name or object".to_string());
                }
                if !matches!(m, Zval::Str(_)) {
                    return refuse("Second array member is not a valid method".to_string());
                }
                match &c { Zval::Str(s) => missing(self, s.as_bytes()), _ => Ok(()) }
            }
            Zval::Str(s) => match s.as_bytes().windows(2).position(|w| w == b"::") { Some(p) => missing(self, &s.as_bytes()[..p]), None => Ok(()) },
            Zval::Object(o) => {
                let cid = o.borrow().class_id as usize;
                if resolve_method_runtime(&self.classes, cid, b"__invoke").is_some() { return Ok(()); }
                refuse(format!("Object of type {} is not callable", String::from_utf8_lossy(&self.classes[cid].name)))
            }
            _ => Ok(()),
        }
    }
}

/// S-195 lot 34: `self::class` / `parent::class` resolved at run time (a trait method, a closure) word their refusal
/// as the compiler does — "Cannot use", and "in the global scope" where no class scope is active.
pub(super) fn class_name_err(e: PhpError) -> PhpError {
    match e {
        PhpError::Error(m) => PhpError::Error(m.replacen("Cannot access", "Cannot use", 1).replace("when no class scope is active", "in the global scope")),
        e => e,
    }
}

/// (lot 61) The type of a property as its TypeError shows it: `self` declared in an anonymous class keeps the word
/// (Zend resolves it to the class name everywhere else).
pub(super) fn prop_type_name(hint: &crate::hir::TypeHint) -> String {
    let s = hint.display_name();
    if !s.contains("class@anonymous") {
        return s;
    }
    let word = |p: &str| match p.strip_prefix('?') {
        Some(b) if b.starts_with("class@anonymous") => "?self".to_string(),
        None if p.starts_with("class@anonymous") => "self".to_string(),
        _ => p.to_string(),
    };
    s.split('|').map(word).collect::<Vec<_>>().join("|")
}

impl<'m> Vm<'m> {
    /// (lot 66) The class a closure's symbolic `self` / `parent` return type names right now: the scope of the running
    /// frame (the one `Closure::bind` gave it), or that scope's parent. `None` = any other name; `Some(None)` = no scope.
    pub(super) fn closure_scope_hint(&self, name: &[u8]) -> Option<Option<usize>> {
        if name != b"self" && name != b"parent" { return None; }
        let c = self.frames.last().and_then(|f| f.class);
        Some(if name == b"parent" { c.and_then(|c| self.classes[c].parent) } else { c })
    }

    /// (lot 70) `method_exists` on an `IteratorIterator` (and its descendants): SPL forwards unknown methods to the
    /// inner iterator, and the method table says so.
    #[cold]
    pub(in crate::vm) fn dual_it_method_exists(&mut self, cid: usize, obj: &Zval, m: &Zval) -> Result<Zval, PhpError> {
        let Some(it) = self.class_id_from_value_autoload(&Zval::Str(PhpStr::new(b"IteratorIterator".to_vec())))? else { return Ok(Zval::Bool(false)) };
        if !self.instance_of(cid, it) {
            return Ok(Zval::Bool(false));
        }
        let mut pair = PhpArray::new();
        let _ = pair.append(obj.deref_clone());
        let _ = pair.append(Zval::Str(PhpStr::new(b"getInnerIterator".to_vec())));
        let inner = self.call_callable(Zval::Array(Rc::new(pair)), Vec::new())?;
        if !matches!(inner, Zval::Object(_)) {
            return Ok(Zval::Bool(false));
        }
        self.ho_method_exists(&[inner, m.clone()])
    }

    /// (lot 68) `is_callable([C, 'm'])` where `m` is no method of `C`: inside an instance of `C` whose class has `__call`
    /// the call would reach it (zend_is_callable_check_func with an object in scope), so it is callable.
    #[cold]
    #[inline(never)]
    pub(super) fn callable_through_call(&self, v: &Zval) -> bool {
        let (cls, m): (Vec<u8>, Vec<u8>) = match v {
            Zval::Str(s) => match s.as_bytes().windows(2).position(|w| w == b"::") {
                Some(p) => (s.as_bytes()[..p].to_vec(), s.as_bytes()[p + 2..].to_vec()),
                None => return false,
            },
            Zval::Array(a) if a.len() == 2 => match (a.get(&Key::Int(0)).map(|z| z.deref_clone()), a.get(&Key::Int(1)).map(|z| z.deref_clone())) {
                (Some(Zval::Str(c)), Some(Zval::Str(m))) => (c.as_bytes().to_vec(), m.as_bytes().to_vec()),
                _ => return false,
            },
            _ => return false,
        };
        let Some(Zval::Object(o)) = self.frames.last().and_then(|f| f.this.as_ref()).map(|t| t.deref_clone()) else { return false };
        let key = cls.strip_prefix(b"\\").unwrap_or(&cls).to_ascii_lowercase();
        let Some(&cid) = self.class_index.get(&key[..]) else { return false };
        let oc = o.borrow().class_id as usize;
        self.instance_of(oc, cid) && self.find_method_reflect(cid, &m).is_none() && self.find_method_reflect(cid, b"__call").is_some() // the NAMED class: a parent without `__call` is not callable
    }

    /// (lot 67) The value a compound assignment or `++` reads at the end of a path (`$o->$name /= 2`,
    /// `$a->b->magic += 1`): a last property step the class serves by `__get` is read through it, as `ASSIGN_OBJ_OP`
    /// does — the plain walk read nothing there and the operation ran on null.
    #[inline(never)]
    pub(super) fn field_old(&mut self, base: FieldBase, top: usize, steps: &[FieldStep], keys: &[Zval]) -> Result<Zval, PhpError> {
        let root = self.field_base_val(base, top);
        self.field_old_in(&root, top, steps, keys)
    }

    pub(super) fn field_base_val(&self, base: FieldBase, top: usize) -> Zval {
        match base {
            FieldBase::Local(s) => self.frames[top].slots[s as usize].deref_clone(),
            FieldBase::Global(s) => self.frames[0].slots[s as usize].deref_clone(),
            FieldBase::Superglobal(i) => self.superglobals[i as usize].deref_clone(),
            FieldBase::This => self.frames[top].this.as_ref().map_or(Zval::Null, |t| t.deref_clone()),
        }
    }

    /// The same, from a root already at hand (lot 95: what `offsetGet`, `__get` or a hook returned on the way).
    pub(super) fn field_old_in(&mut self, root: &Zval, top: usize, steps: &[FieldStep], keys: &[Zval]) -> Result<Zval, PhpError> {
        let walk = |vm: &Self, steps: &[FieldStep], keys: &[Zval]| {
            let fs = FieldScope { classes: &vm.classes, scope: vm.frames[top].class };
            field_get(root, steps, &mut keys.to_vec().into_iter(), fs)
        };
        let (name, nk) = match steps.last() {
            Some(FieldStep::Prop(n)) => (Some(n.to_vec()), keys.len()),
            Some(FieldStep::PropDyn) => (keys.last().map(|k| php_types::convert::to_zstr(k, &mut Default::default()).as_bytes().to_vec()), keys.len().saturating_sub(1)),
            _ => (None, 0),
        };
        if let Some(name) = name {
            let recv = if steps.len() == 1 { Some(root.deref_clone()) } else { walk(self, &steps[..steps.len() - 1], &keys[..nk]).map(|v| v.deref_clone()) };
            if let Some(Zval::Object(o)) = &recv {
                if self.classes[o.borrow().class_id as usize].has_prop_hooks {
                    if let Some(v) = self.hook_old(&Zval::Object(Rc::clone(o)), &name)? { return Ok(v); } // (lot 95)
                }
                let cur = self.frames[top].class;
                if self.magic_applies(o, &name, cur, MagicKind::Get, b"__get").is_some() {
                    return self.prop_read_sync(top, Zval::Object(Rc::clone(o)), &name);
                }
                // (lot 95) an uninitialized typed property is read first here too, and that is the error
                let ocid = o.borrow().class_id as usize;
                if let PropAccess::Slot { key, .. } = resolve_prop_access(&self.classes, ocid, &name, cur) {
                    if matches!(o.borrow().props.get(key), Some(Zval::Undef) | None) {
                        if let Some((decl, _)) = prop_type_decl(&self.classes, ocid, &name) {
                            return Err(PhpError::Error(format!("Typed property {}::${} must not be accessed before initialization", String::from_utf8_lossy(&self.classes[decl].name), String::from_utf8_lossy(&name))));
                        }
                    }
                }
            }
        }
        let old = walk(self, steps, keys).unwrap_or(Zval::Null);
        obj_dim::clear(); // (the note of the quiet walk would outlive the op)
        Ok(old)
    }

    /// (lot 63) A default taken from a constant expression (`public string $p = FOO;`) is judged against the property's
    /// type when the `prop_init` thunk writes it — strictly, whatever the unit's mode (only int → float widens), as Zend
    /// does when it updates the default-properties table: `Cannot assign int to property B::$p of type string`.
    #[inline(never)]
    pub(super) fn default_typed(&mut self, ocid: ClassId, name: &[u8], value: Zval) -> Result<Zval, PhpError> {
        let Some((decl, hint)) = prop_type_decl(&self.classes, ocid, name) else { return Ok(value) };
        match self.coerce_or_check_hint(value.clone(), &hint, true) {
            Ok(v) => Ok(v),
            r => {
                let obj_name = deref_object(&value).map(|o| String::from_utf8_lossy(&self.classes[o.borrow().class_id as usize].name).into_owned());
                self.prop_write_miss(r, value, obj_name, true, ocid, name, decl, &hint)
            }
        }
    }
}

/// The name `mb_regex_encoding()` keeps for an encoding it knows (lot 96; mbstring's enc_name_map, any case).
pub(super) fn regex_encoding(name: &[u8]) -> Option<&'static [u8]> {
    const KNOWN: &[(&[u8], &[&[u8]])] = &[
        (b"UCS-4", &[b"UCS-4", b"UTF-32", b"UTF-32BE"]),
        (b"UCS-4LE", &[b"UCS-4LE", b"UTF-32LE"]),
        (b"UTF-16", &[b"UTF-16", b"UTF-16BE"]),
        (b"UTF-16LE", &[b"UTF-16LE"]),
        (b"UTF-8", &[b"UTF-8", b"UTF8"]),
        (b"ASCII", &[b"ASCII", b"US-ASCII"]),
        (b"EUC-JP", &[b"EUC-JP", b"EUCJP", b"X-EUC-JP", b"EUCJP-WIN"]),
        (b"SJIS", &[b"SJIS", b"CP932", b"MS932", b"WINDOWS-31J", b"SJIS-WIN", b"SHIFT_JIS"]),
        (b"ISO-8859-1", &[b"ISO-8859-1", b"ISO8859-1"]),
        (b"ISO-8859-2", &[b"ISO-8859-2", b"ISO8859-2"]),
        (b"ISO-8859-3", &[b"ISO-8859-3", b"ISO8859-3"]),
        (b"ISO-8859-4", &[b"ISO-8859-4", b"ISO8859-4"]),
        (b"ISO-8859-5", &[b"ISO-8859-5", b"ISO8859-5"]),
        (b"ISO-8859-6", &[b"ISO-8859-6", b"ISO8859-6"]),
        (b"ISO-8859-7", &[b"ISO-8859-7", b"ISO8859-7"]),
        (b"ISO-8859-8", &[b"ISO-8859-8", b"ISO8859-8"]),
        (b"ISO-8859-9", &[b"ISO-8859-9", b"ISO8859-9"]),
        (b"ISO-8859-10", &[b"ISO-8859-10", b"ISO8859-10"]),
        (b"ISO-8859-13", &[b"ISO-8859-13", b"ISO8859-13"]),
        (b"ISO-8859-14", &[b"ISO-8859-14", b"ISO8859-14"]),
        (b"ISO-8859-15", &[b"ISO-8859-15", b"ISO8859-15"]),
        (b"ISO-8859-16", &[b"ISO-8859-16", b"ISO8859-16"]),
        (b"EUC-CN", &[b"EUC-CN", b"EUC_CN", b"EUCCN", b"GB2312"]),
        (b"EUC-TW", &[b"EUC-TW", b"EUC_TW", b"EUCTW"]),
        (b"BIG5", &[b"BIG-5", b"CN-BIG5", b"BIG-FIVE", b"BIGFIVE", b"BIG5"]),
        (b"EUC-KR", &[b"EUC-KR", b"EUC_KR", b"EUCKR"]),
        (b"KOI8R", &[b"KOI8-R", b"KOI8R"]),
    ];
    KNOWN.iter().find(|(_, names)| names.iter().any(|n| n.eq_ignore_ascii_case(name))).map(|(known, _)| *known)
}
