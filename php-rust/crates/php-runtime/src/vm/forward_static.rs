//! `forward_static_call()` / `forward_static_call_array()` (php-src
//! ext/standard/basic_functions.c): call like `call_user_func`, but when the
//! target is a static method of a class the caller's called scope descends
//! from, keep the caller's late-static-binding class. Split out of vm/mod.rs.
use super::*;

impl<'m> Vm<'m> {
    pub(super) fn ho_forward_static_call(&mut self, args: Vec<Zval>, array: bool) -> Result<Zval, PhpError> {
        let fname = if array { "forward_static_call_array" } else { "forward_static_call" };
        let need = if array { 2 } else { 1 };
        if args.len() < need || (array && args.len() > 2) {
            let q = if args.len() < need { if array { "exactly" } else { "at least" } } else { "exactly" };
            return Err(PhpError::ArgumentCountError(format!("{fname}() expects {q} {need} argument{}, {} given", if need == 1 { "" } else { "s" }, args.len())));
        }
        let top = self.frames.len() - 1;
        // zpp validates the callback before the scope check.
        if self.frames[top].class.is_none() {
            if let Some(r) = self.callback_reason(&args[0].deref_clone()) {
                return Err(PhpError::TypeError(format!("{fname}(): Argument #1 ($callback) must be a valid callback, {r}")));
            }
            return Err(PhpError::Error(format!("Cannot call {fname}() when no class scope is active")));
        }
        let callee = args[0].deref_clone();
        let (pos, named) = if array {
            match args[1].deref_clone() {
                a @ Zval::Array(_) => split_args_from_array_value(a),
                other => {
                    return Err(PhpError::TypeError(format!(
                        "{fname}(): Argument #2 ($args) must be of type array, {} given",
                        other.type_name_for_error()
                    )))
                }
            }
        } else {
            (args[1..].iter().map(Zval::deref_clone).collect(), Vec::new())
        };
        if let Some((cid, method)) = self.fsc_static_target(top, &callee) {
            let baseline = self.frames.len();
            self.dispatch_static_call(top, cid, &method, true, pos, named, None)?;
            if self.frames.len() == baseline {
                return Ok(self.frames[baseline - 1].stack.pop().expect("static call result on the caller stack"));
            }
            return self.drive_to_return(baseline);
        }
        if !named.is_empty() {
            let mut a = vec![callee, Zval::Null];
            let mut arr = PhpArray::new();
            for v in pos {
                let _ = arr.append(v);
            }
            for (k, v) in named {
                arr.insert(Key::Str(PhpStr::new(k.to_vec())), v);
            }
            a[1] = Zval::Array(Rc::new(arr));
            return self.ho_call_user_func_array(a);
        }
        let mut a = Vec::with_capacity(pos.len() + 1);
        a.push(callee);
        a.extend(pos);
        self.ho_call_user_func(a)
    }

    /// `(class, method)` when `callee` names a static method whose class the
    /// caller's called scope is (or descends from): the forwarding case.
    fn fsc_static_target(&mut self, top: usize, callee: &Zval) -> Option<(ClassId, Vec<u8>)> {
        let (cls, method) = match callee {
            Zval::Str(s) => {
                let b = s.as_bytes();
                let pos = b.windows(2).position(|w| w == b"::")?;
                (Zval::Str(PhpStr::new(b[..pos].to_vec())), b[pos + 2..].to_vec())
            }
            Zval::Array(a) if a.len() == 2 => {
                let el: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
                let Zval::Str(m) = &el[1] else { return None };
                (el[0].clone(), m.as_bytes().to_vec())
            }
            _ => return None,
        };
        let kw = match &cls {
            Zval::Str(s) => s.as_bytes().to_ascii_lowercase(),
            _ => Vec::new(),
        };
        if matches!(kw.as_slice(), b"self" | b"parent" | b"static") {
            self.diags.push(Diag::Deprecated(format!("Use of \"{}\" in callables is deprecated", String::from_utf8_lossy(&kw))));
            let line = self.cur_line(top);
            self.flush_diags(line).ok()?;
        }
        let cid = match &cls {
            Zval::Object(_) => object_class_id(&cls)?,
            _ if kw == b"self" => self.frames[top].class?,
            _ if kw == b"parent" => self.classes[self.frames[top].class?].parent?,
            _ if kw == b"static" => self.frames[top].static_class?,
            Zval::Str(_) => self.resolve_dynamic_class(&cls).ok()?,
            _ => return None,
        };
        let (defc, midx) = resolve_method_runtime(&self.classes, cid, &method)?;
        let called = self.frames[top].static_class?;
        (self.classes[defc].methods[midx].is_static && class_is_a(&self.classes, called, cid)).then_some((cid, method))
    }
}
