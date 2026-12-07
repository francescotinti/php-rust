//! The `clone` operator ([`Op::Clone`]) and PHP 8.5's `clone()` function form
//! `clone(object $object, array $withProperties = [])` ("clone with"): Zend's
//! `zend_objects_clone_obj_with` clones (running `__clone`), re-opens every
//! readonly property for one more initialisation, then writes each
//! `$withProperties` entry through the ordinary property-write path in the
//! CALLER's scope (visibility, hooks, `__set`, typed coercion, dynamic-property
//! deprecation), an integer key naming the property by its decimal string.

use super::*;

impl Vm<'_> {
    /// Body of [`Op::Clone`] on the popped operand: pushes the copy on frame
    /// `top`'s stack and, when the class defines `__clone`, pushes its frame.
    /// `driven` = the caller runs that frame with `drive_to_return`.
    pub(super) fn clone_op(&mut self, top: usize, src: Zval, driven: bool) -> Result<(), PhpError> {
        let src = src.deref_clone();
        if let Zval::Closure(cl) = &src {
            let c = self.clone_closure(cl);
            self.frames[top].stack.push(c);
            return Ok(());
        }
        if matches!(src, Zval::Generator(_)) {
            return Err(PhpError::Error("Trying to clone an uncloneable object of class Generator".into()));
        }
        let Zval::Object(o) = &src else {
            return Err(PhpError::TypeError(format!(
                "clone(): Argument #1 ($object) must be of type object, {} given",
                src.type_name_for_error()
            )));
        };
        // Opaque handle classes (GdImage) are uncloneable, like
        // their internal PHP counterparts; so is an enum case.
        if crate::vm::is_opaque_handle_class(o.borrow().class_name.as_bytes()) || o.borrow().info.is_enum_case {
            let msg = format!(
                "Trying to clone an uncloneable object of class {}",
                String::from_utf8_lossy(o.borrow().class_name.as_bytes())
            );
            if let Some(cid) = self.class_index.get(&b"error"[..]).copied() {
                let obj = self.synthesize_throwable(cid, &msg)?;
                return Err(PhpError::Thrown(obj));
            }
            return Err(PhpError::Error(msg));
        }
        // Cloning a lazy object initializes it first (PHP 8.4,
        // clone_initializes). An initialized proxy then clones as a
        // NEW initialized proxy wrapping a clone of its real
        // instance: the copy below runs on the instance and the
        // wrapper is rebuilt around it afterwards.
        if o.borrow().lazy.is_some() && o.borrow().proxy_instance.is_none() {
            self.realize_lazy(&src)?;
        }
        let proxy_wrapper: Option<(u32, php_types::ZStr, Rc<ObjectInfo>)> = {
            let b = o.borrow();
            if matches!(b.lazy, Some(LazyKind::Proxy)) && b.proxy_instance.is_some() {
                Some((b.class_id, b.class_name.clone(), Rc::clone(&b.info)))
            } else {
                None
            }
        };
        let src = if proxy_wrapper.is_some() {
            let inst = o.borrow().proxy_instance.clone().expect("initialized proxy");
            (*inst).clone()
        } else {
            src
        };
        let Zval::Object(o) = &src else { unreachable!("proxy instance is an object") };
        // Shallow copy: a fresh handle, properties cloned by value
        // (nested objects share their handle, arrays copy on write).
        let clone_rc = {
            let b = o.borrow();
            let mut props = b.props.clone();
            // Detach object-internal (unshared) property references so
            // the copy does not write back through them (bug27268/68262).
            props.separate_cloned_internal_refs();
            let obj = Object {
                class_id: b.class_id,
                class_name: b.class_name.clone(),
                props,
                id: self.next_obj_id(),
                info: Rc::clone(&b.info),
                // A clone keeps the source's readonly props
                // initialised; the clone-write grants come below
                // (if `__clone` runs) and typed-unset starts clean.
                rare: match b.readonly_init_slice() {
                    [] => None,
                    ro => Some(Box::new(php_types::ObjRare {
                        readonly_init: ro.to_vec(),
                        ..Default::default()
                    })),
                },
                // A clone is a concrete copy; lazy state is not carried.
                lazy: None,
                proxy_instance: None,
                gc: php_types::GcMark::new(),
            };
            Rc::new(RefCell::new(obj))
        };
        self.created
            .insert(clone_rc.borrow().id, Rc::clone(&clone_rc));
        self.gc_track(&clone_rc);
        // A clone inherits typed references (typed_properties_081):
        // its property slots share the source's reference cells, so
        // the copy becomes an additional owner of each registered
        // typed source (the type outlives the original object).
        if !self.typed_refs.is_empty() {
            let src_ptr = Rc::as_ptr(o);
            let inherited: Vec<TypedRefSource> = self
                .typed_refs
                .iter()
                .filter(|t| {
                    t.cell.strong_count() > 0 && std::ptr::eq(t.obj.as_ptr(), src_ptr)
                })
                .map(|t| TypedRefSource {
                    cell: t.cell.clone(),
                    obj: Rc::downgrade(&clone_rc),
                    class_name: t.class_name.clone(),
                    prop: t.prop.clone(),
                    hint: t.hint.clone(),
                })
                .collect();
            self.typed_refs.extend(inherited);
        }
        let cid = clone_rc.borrow().class_id as usize;
        let clone_val = Zval::Object(clone_rc.clone());
        // A proxy clones to a fresh initialized-proxy wrapper around
        // the instance copy; `__clone` below still runs on the copy.
        let pushed = if let Some((wcid, wname, winfo)) = proxy_wrapper {
            let wrapper = Object {
                class_id: wcid,
                class_name: wname,
                props: Props::new(),
                id: self.next_obj_id(),
                info: winfo,
                rare: None,
                lazy: Some(LazyKind::Proxy),
                proxy_instance: Some(Box::new(clone_val.clone())),
                gc: php_types::GcMark::new(),
            };
            let wrc = Rc::new(RefCell::new(wrapper));
            self.created.insert(wrc.borrow().id, Rc::clone(&wrc));
            self.gc_track(&wrc);
            Zval::Object(wrc)
        } else {
            clone_val.clone()
        };
        self.frames[top].stack.push(pushed);
        // Run `__clone` on the copy if defined (return discarded), so it
        // can deep-copy what it needs (PHP OOP).
        if let Some((defc, midx)) = resolve_method_runtime(&self.classes, cid, b"__clone") {
            // PHP 8.3 amendment: while `__clone` runs, each readonly
            // property of the copy may be re-initialised once. Grant the
            // permission now; the `__clone` frame revokes it on return so
            // a manual `$o->__clone()` (no grant) still fatals on a write.
            let writable: Vec<Box<[u8]>> = clone_rc
                .borrow()
                .props
                .iter()
                .map(|(n, _)| n.to_vec().into_boxed_slice())
                .filter(|n| prop_readonly_decl(&self.classes, cid, n).is_some())
                .collect();
            clone_rc.borrow_mut().set_readonly_clone_writable(writable);
            let callee = &self.classes[defc].methods[midx].func;
            let m = self.class_mod(defc);
            let mut frame = self.pooled_frame(callee, m);
            frame.this = Some(clone_val);
            frame.class = Some(defc);
            frame.static_class = Some(cid);
            // Driven re-entrantly (`clone()` with properties), the frame must
        // hand its value back to `drive_to_return` instead of a cell.
        frame.ret_cell = if driven { None } else { Some(php_types::zcell(Zval::Null)) };
            frame.flags.set(FrameFlags::CLONE_INIT, true);
            self.frames.push(frame);
            return Ok(());
        }
        Ok(())
    }

    /// `clone(object $object, array $withProperties = [])` called as a
    /// function (the one-argument form `clone($o)` parses as the operator).
    pub(super) fn ho_clone(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let mut it = args.into_iter();
        let obj = it.next().map(|v| v.deref_clone());
        let with = it.next().map(|v| v.deref_clone());
        let Some(obj) = obj else {
            return Err(PhpError::ArgumentCountError("clone() expects at least 1 argument, 0 given".into()));
        };
        if matches!(obj, Zval::Generator(_)) {
            return Err(PhpError::Error("Trying to clone an uncloneable object of class Generator".into()));
        }
        if !matches!(obj, Zval::Object(_) | Zval::Closure(_)) {
            return Err(PhpError::TypeError(format!(
                "clone(): Argument #1 ($object) must be of type object, {} given",
                obj.type_name_for_error()
            )));
        }
        let with = match with {
            None => None,
            Some(Zval::Array(a)) => Some(a),
            Some(v) => {
                return Err(PhpError::TypeError(format!(
                    "clone(): Argument #2 ($withProperties) must be of type array, {} given",
                    v.type_name_for_error()
                )))
            }
        };
        let top = self.frames.len() - 1;
        let baseline = self.frames.len();
        let depth = self.frames[top].stack.len();
        self.clone_op(top, obj, true)?;
        if self.frames.len() > baseline {
            self.drive_to_return(baseline)?;
        }
        let copy = self.frames[top].stack.pop().expect("clone result");
        debug_assert_eq!(self.frames[top].stack.len(), depth);
        let Some(with) = with.filter(|w| w.len() > 0) else { return Ok(copy) };
        let Zval::Object(o) = &copy else { return Ok(copy) };
        let cid = o.borrow().class_id as usize;
        let writable: Vec<Box<[u8]>> = o
            .borrow()
            .props
            .iter()
            .map(|(n, _)| n.to_vec().into_boxed_slice())
            .filter(|n| prop_readonly_decl(&self.classes, cid, n).is_some())
            .collect();
        o.borrow_mut().set_readonly_clone_writable(writable);
        let mut res = Ok(());
        for (k, v) in with.iter() {
            let name: Rc<[u8]> = match k {
                php_types::Key::Int(i) => i.to_string().into_bytes().into(),
                php_types::Key::Str(s) => s.as_bytes().into(),
            };
            let v = v.deref_clone();
            let r = self.prop_set_entry::<true>(top, copy.clone(), v, &name, &crate::bytecode::PropIc::default());
            res = r.and_then(|()| {
                if self.frames.len() > baseline {
                    self.frames.last_mut().expect("hook frame").ret_cell = None;
                    self.drive_to_return(baseline).map(|_| ())
                } else {
                    Ok(())
                }
            });
            if res.is_err() {
                break;
            }
        }
        o.borrow_mut().clear_readonly_clone_writable();
        res.map(|()| copy)
    }
}
