//! S-195 lot 92 — what `spl_autoload_register()` and `spl_autoload_unregister()` do with their callback before the
//! registry sees it: Zend stores the callable RESOLVED (`zend_fcall_info_cache`), so `"C::m"`, `["C", "m"]`,
//! `[$object, "staticMethod"]` and the scope words are one and the same autoloader, listed as `["C", "m"]`.

use super::*;

impl Vm<'_> {
    /// Runs before either builtin touches the registry; `Some` is the builtin's whole result.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn autoload_pre(&mut self, register: bool, args: &mut Vec<Zval>) -> Result<Option<Zval>, PhpError> {
        // (A5) the second argument is parsed and then ignored, under a notice when it says "do not throw".
        if register && args.get(1).is_some_and(|v| !convert::to_bool(&v.deref_clone(), &mut self.diags)) {
            self.diags.push(Diag::Notice("spl_autoload_register(): Argument #2 ($do_throw) has been ignored, spl_autoload_register() will always throw".to_string()));
        }
        // (A3) no callback: the default file-based autoloader.
        if register && args.first().is_none_or(|v| matches!(v.deref_clone(), Zval::Null)) {
            let dflt = Zval::Str(PhpStr::new(b"spl_autoload"));
            if args.is_empty() { args.push(dflt) } else { args[0] = dflt }
            return Ok(None);
        }
        let Some(cb) = args.first().map(|v| v.deref_clone()) else { return Ok(None) };
        // (A4) the dispatcher itself is not an autoloader.
        if matches!(&cb, Zval::Str(s) if s.as_bytes().eq_ignore_ascii_case(b"spl_autoload_call")) {
            if register {
                return Err(PhpError::ValueError("spl_autoload_register(): Argument #1 ($callback) must not be the spl_autoload_call() function".to_string()));
            }
            self.diags.push(Diag::Deprecated("spl_autoload_unregister(): Using spl_autoload_call() as a callback for spl_autoload_unregister() is deprecated, to remove all registered autoloaders, call spl_autoload_unregister() for all values returned from spl_autoload_functions()".to_string()));
            self.autoloaders.clear();
            for c in &mut self.autoload_cursors {
                c.ended = true;
            }
            return Ok(Some(Zval::Bool(true)));
        }
        args[0] = self.autoload_norm(cb);
        Ok(None)
    }

    /// The callable as Zend's registry keeps it: a static method by `[class, method]` in their declared spelling,
    /// whichever way it was written; anything else as given.
    fn autoload_norm(&mut self, cb: Zval) -> Zval {
        let (first, method): (Zval, Vec<u8>) = match &cb {
            Zval::Str(s) => match s.as_bytes().windows(2).rposition(|w| w == b"::") {
                Some(at) if at > 0 => (Zval::Str(PhpStr::new(&s.as_bytes()[..at])), s.as_bytes()[at + 2..].to_vec()),
                // A function goes by its declared name (an internal one by its lowercase name), without the leading `\`.
                _ => {
                    let bare = s.as_bytes().strip_prefix(b"\\").unwrap_or(s.as_bytes());
                    let name = self.user_function_with_mod(bare).map_or_else(|| bare.to_ascii_lowercase(), |(f, _)| f.name.to_vec());
                    return Zval::Str(PhpStr::new(&name));
                }
            },
            Zval::Array(a) if a.len() == 2 => match (a.get(&Key::Int(0)).map(|z| z.deref_clone()), a.get(&Key::Int(1)).map(|z| z.deref_clone())) {
                (Some(c @ (Zval::Str(_) | Zval::Object(_))), Some(Zval::Str(m))) => (c, m.as_bytes().to_vec()),
                _ => return cb,
            },
            _ => return cb,
        };
        let cid = match &first {
            Zval::Str(c) => {
                let c = c.as_bytes();
                match self.scope_word_class(c) {
                    Some(cid) => Some(cid),
                    None if crate::vm::zpp::is_scope_word(c) => None,
                    None => self.resolve_class_autoload(c.strip_prefix(b"\\").unwrap_or(c)).ok().flatten(),
                }
            }
            other => object_class_id(other),
        };
        let Some(cid) = cid else { return cb };
        let Some((decl, idx)) = resolve_method_runtime(&self.classes, cid, &method) else { return cb };
        let mm = &self.classes[decl].methods[idx];
        let head = if mm.is_static { Zval::Str(PhpStr::new(&self.classes[cid].name)) } else if matches!(first, Zval::Object(_)) { first } else { return cb };
        let mut arr = PhpArray::new();
        let _ = arr.append(head);
        let _ = arr.append(Zval::Str(PhpStr::new(&mm.name)));
        Zval::Array(Rc::new(arr))
    }
}
