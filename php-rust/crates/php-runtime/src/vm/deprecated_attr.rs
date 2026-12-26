//! S-195 — `#[\Deprecated]` on a user function or method (PHP 8.4).
//!
//! `compile::func::mark_deprecated` keeps such a function off the simple-call
//! paths, so every call enters through [`Vm::enter_callee`]; there, before the
//! callee frame exists, the notice is raised in the caller (E_USER_DEPRECATED,
//! worded like Zend's `zend_deprecated_function`).
//!
//! A class constant carrying the attribute (PHP 8.3) raises where it is READ
//! ([`Vm::const_deprecated`], S-195 p.76).
//!
//! An enum case carrying it raises where the case is fetched by name ([`Vm::enum_case_deprecated`], p.82).
//! BUG(port): a deprecated `__call`/`__callStatic` names the magic method.

use super::*;

impl<'m> Vm<'m> {
    /// What `Deprecated::__construct` / `NoDiscard::__construct` do to their `?string` arguments: the file of the
    /// attribute decides — weak mode coerces a scalar, anything else (and every non-string in strict mode) is a TypeError.
    pub(super) fn attr_strings(&mut self, attr: &str, args: Zval, strict: bool) -> Result<Zval, PhpError> {
        let Zval::Array(a) = args.deref_clone() else { return Ok(args) };
        let mut out = (*a).clone();
        for (k, v) in a.iter() {
            let (n, pname) = match &k {
                Key::Int(0) => (1, "message"),
                Key::Int(1) if attr == "Deprecated" => (2, "since"),
                Key::Str(s) if s.as_bytes() == b"message" => (1, "message"),
                Key::Str(s) if s.as_bytes() == b"since" && attr == "Deprecated" => (2, "since"),
                _ => continue,
            };
            let v = v.deref_clone();
            let given = match &v {
                Zval::Str(_) | Zval::Null => continue,
                Zval::Long(_) | Zval::Double(_) | Zval::Bool(_) if !strict => {
                    out.insert(k.clone(), Zval::Str(php_types::convert::to_zstr(&v, &mut self.diags)));
                    continue;
                }
                Zval::Long(_) => "int".to_string(),
                Zval::Double(_) => "float".to_string(),
                Zval::Bool(_) => "bool".to_string(),
                Zval::Array(_) => "array".to_string(),
                Zval::Object(o) => String::from_utf8_lossy(o.borrow().class_name.as_bytes()).into_owned(),
                Zval::Closure(_) => "Closure".to_string(),
                _ => "mixed".to_string(),
            };
            // (S-195 lot 40) the refusal is the constructor's own: it is a frame of the trace, called where the function is.
            let shown: Vec<Zval> = a.iter().map(|(_, v)| v.deref_clone()).collect();
            let at = self.native_method(if attr == "Deprecated" { b"Deprecated" } else { b"NoDiscard" }, b"__construct", &shown);
            return self.native_leave(at, Err(PhpError::TypeError(format!("{attr}::__construct(): Argument #{n} (${pname}) must be of type ?string, {given} given"))));
        }
        Ok(Zval::Array(Rc::new(out)))
    }

    #[cold]
    #[inline(never)]
    pub(super) fn deprecated_notice(&mut self, func: &'m Func, module: &'m Module, class: Option<ClassId>, line: Line) -> Result<(), PhpError> {
        self.deprecated_notice_as(func, module, class, line, None)
    }

    /// S-195 lot 41: a magic method entered by the engine (`__get`, `__call`, `__destruct`, …) carrying the attribute
    /// — the funnels build its frame themselves. `__call` / `__callStatic` are shown under the name that was called.
    #[inline]
    pub(super) fn magic_deprecated(&mut self, callee: &'m Func, defc: ClassId, called: Option<&[u8]>) -> Result<(), PhpError> {
        if callee.attributes.is_empty() {
            return Ok(());
        }
        let line = self.cur_line(self.frames.len() - 1);
        self.deprecated_notice_as(callee, self.class_mod(defc), Some(defc), line, called)?;
        if called.is_some() { self.nodiscard_notice_as(callee, self.class_mod(defc), Some(defc), line, called) } else { Ok(()) }
    }

    #[cold]
    #[inline(never)]
    fn deprecated_notice_as(&mut self, func: &'m Func, module: &'m Module, class: Option<ClassId>, line: Line, called: Option<&[u8]>) -> Result<(), PhpError> {
        let is = |a: &&crate::bytecode::CompiledAttribute| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated");
        let Some(attr) = func.attributes.iter().find(is) else { return Ok(()) };
        self.flush_diags(line)?; // S-195 p.56: what the caller left pending goes first, through the handler (and in ITS frame)
        let baseline = self.frames.len();
        self.frames.push(Frame::new(&attr.args_thunk, module));
        let args = self.drive_to_return(baseline)?;
        let args = self.attr_strings("Deprecated", args, module.strict)?;
        let name = String::from_utf8_lossy(called.unwrap_or(&func.name));
        let mut msg = match class {
            Some(cid) if !name.starts_with("{closure") => {
                format!("Method {}::{}() is deprecated", String::from_utf8_lossy(&self.classes[cid].name), name)
            }
            _ => format!("Function {name}() is deprecated"),
        };
        finish(&mut msg, &args);
        self.flush_diags(line)?;
        self.raise_diagnostic(16384, &msg, line)
    }

    /// The hidden `__hook_dep()`, first thing in the body of a property hook that carries `#[\Deprecated]` (S-195
    /// lot 53, emitted by `compile::func::compile_hook`): hooks are entered by a dozen funnels that build the frame
    /// themselves, so the hook announces itself — "Method C::$p::get() is deprecated", at the line that read the property.
    pub(super) fn ho_hook_dep(&mut self) -> Result<Zval, PhpError> {
        let top = self.frames.len() - 1;
        let (func, module, class) = (self.frames[top].func, self.frames[top].module, self.frames[top].class);
        // (the reader is the first frame below that is not the prelude's: `ReflectionProperty::getValue()` is PHP there)
        let reader = (0..top).rev().find(|&i| &self.frames[i].func.file[..] != b"prelude");
        let line = reader.map_or(func.line, |i| self.cur_line(i));
        self.deprecated_notice_as(func, module, class, line, None)?;
        Ok(Zval::Null)
    }

    /// `__trait_dep(trait, user, args)` (S-195 lot 37): the class-like `user` being declared uses a trait that carries
    /// `#[\Deprecated(args)]`; emitted by the lowering at the statement of the declaration (`lower/trait_dep.rs`).
    pub(super) fn ho_trait_dep(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let top = self.frames.len() - 1;
        let strict = self.frames[top].module.strict;
        // (the line is the declaration's keyword: the argument array carries the lines of the attribute)
        let line = match args.get(3) { Some(Zval::Long(n)) => *n as Line, _ => self.cur_line(top) };
        let mut it = args.into_iter();
        let shown = |z: Option<Zval>| match z.map(|z| z.deref_clone()) {
            Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
            _ => String::new(),
        };
        let mut msg = format!("Trait {} used by {} is deprecated", shown(it.next()), shown(it.next()));
        let attr_args = self.attr_strings("Deprecated", it.next().unwrap_or(Zval::Null), strict)?;
        finish(&mut msg, &attr_args);
        self.flush_diags(line)?;
        self.raise_diagnostic(16384, &msg, line)?;
        Ok(Zval::Null)
    }

    /// An implicit conversion is about to run the `__toString` `callee` of class `defc` (S-195 lot 23): these entries
    /// build the frame themselves, so the notice of [`Vm::enter_callee`] is raised here, in the converting frame.
    #[inline]
    pub(super) fn tostring_deprecated(&mut self, callee: &'m Func, defc: ClassId) -> Result<(), PhpError> {
        if callee.attributes.is_empty() {
            return Ok(());
        }
        let line = self.cur_line(self.frames.len() - 1);
        self.deprecated_notice(callee, self.class_mod(defc), Some(defc), line)
    }

    /// A class constant is being read in frame `top`: its `#[\Deprecated]`, if any, is raised there.
    #[inline]
    pub(super) fn const_deprecated(&mut self, decl: ClassId, idx: usize, top: usize) -> Result<(), PhpError> {
        match self.classes[decl].consts.get(idx) {
            Some(c) if !c.attributes.is_empty() => self.const_deprecated_slow(decl, idx, top),
            _ => Ok(()),
        }
    }

    /// Enum case `ci` of `class` is being fetched in frame `top`.
    #[inline]
    pub(super) fn enum_case_deprecated(&mut self, class: ClassId, ci: usize, top: usize) -> Result<(), PhpError> {
        match self.classes[class].enum_cases.get(ci) {
            Some(c) if !c.attributes.is_empty() => self.enum_case_deprecated_slow(class, ci, top),
            _ => Ok(()),
        }
    }

    #[cold]
    #[inline(never)]
    fn enum_case_deprecated_slow(&mut self, decl: ClassId, ci: usize, top: usize) -> Result<(), PhpError> {
        let class: &'m crate::bytecode::CompiledClass = self.classes[decl];
        let c = &class.enum_cases[ci];
        let Some(attr) = c.attributes.iter().find(is_deprecated) else { return Ok(()) };
        // (as for a constant: a constant expression — a thunk of no file — reports only the first time it runs;
        // the key is disjoint from the constants' by the high index)
        let (reader, ip) = (self.frames[top].func, self.frames[top].ip);
        if reader.file.as_ref() == b"prelude" || (reader.file.is_empty() && !self.const_dep_seen.insert((reader as *const Func as usize + ip, decl, usize::MAX - ci))) {
            return Ok(());
        }
        let line = self.cur_line(top);
        self.flush_diags(line)?;
        let baseline = self.frames.len();
        let mut frame = Frame::new(&attr.args_thunk, self.class_mod(decl));
        frame.class = Some(decl);
        frame.static_class = Some(decl);
        self.frames.push(frame);
        let args = self.drive_to_return(baseline)?;
        let mut msg = format!("Enum case {}::{} is deprecated", String::from_utf8_lossy(&class.name), String::from_utf8_lossy(&c.name));
        finish(&mut msg, &args);
        self.flush_diags(line)?;
        self.raise_diagnostic(16384, &msg, line)
    }

    /// `const NAME = …;` just ran in frame `top`: remember it when the declaration carries `#[\Deprecated]` (8.5).
    #[inline]
    pub(super) fn note_dep_const(&mut self, top: usize, name: &[u8]) {
        let module = self.frames[top].module;
        if module.const_attributes.get(name).is_some_and(|a| a.iter().any(|a| is_deprecated(&a))) {
            self.dep_consts.insert(name.to_vec(), module);
        }
    }

    /// A global constant was read in frame `top` (`name`, or its global `fallback`).
    #[cold]
    #[inline(never)]
    pub(super) fn global_const_deprecated(&mut self, top: usize, name: &[u8], fallback: Option<&[u8]>) -> Result<(), PhpError> {
        let hit = if self.constants.contains_key(name) { Some(name) } else { fallback };
        if let Some((level, msg)) = hit.and_then(super::php85::zend_test::const_note) {
            let line = self.cur_line(top);
            self.flush_diags(line)?;
            return self.raise_diagnostic(level, msg, line);
        }
        let Some((key, module)) = hit.and_then(|n| self.dep_consts.get_key_value(n)).map(|(k, m)| (k.clone(), *m)) else { return Ok(()) };
        let Some(attr) = module.const_attributes.get(&key[..]).and_then(|a| a.iter().find(is_deprecated)) else { return Ok(()) };
        if !reporting(key.to_vec()) { return Ok(()); }
        let line = self.cur_line(top);
        if let Err(e) = self.flush_diags(line) { reported(); return Err(e); }
        let baseline = self.frames.len();
        self.frames.push(Frame::new(&attr.args_thunk, module));
        let args = self.drive_to_return(baseline);
        reported();
        let args = args?;
        let mut msg = format!("Constant {} is deprecated", String::from_utf8_lossy(&key));
        finish(&mut msg, &args);
        self.flush_diags(line)?;
        self.raise_diagnostic(16384, &msg, line)
    }

    #[cold]
    #[inline(never)]
    fn const_deprecated_slow(&mut self, decl: ClassId, idx: usize, top: usize) -> Result<(), PhpError> {
        let class: &'m crate::bytecode::CompiledClass = self.classes[decl];
        let c = &class.consts[idx];
        let is = |a: &&crate::bytecode::CompiledAttribute| a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated");
        let Some(attr) = c.attributes.iter().find(is) else { return Ok(()) };
        if !reporting(format!("\0{decl}:{idx}").into_bytes()) { return Ok(()); }
        let r = self.const_deprecated_guarded(decl, idx, top, class, c, attr);
        reported();
        r
    }

    fn const_deprecated_guarded(&mut self, decl: ClassId, idx: usize, top: usize, class: &'m crate::bytecode::CompiledClass, c: &'m crate::bytecode::CompiledConst, attr: &'m crate::bytecode::CompiledAttribute) -> Result<(), PhpError> {
        // A constant expression (another constant's value, a default) is evaluated ONCE by Zend: its thunk — a
        // function of no file — reports each read of a deprecated constant only the first time it runs. Reflection
        // (the prelude) reads without a notice.
        let (reader, ip) = (self.frames[top].func, self.frames[top].ip);
        if reader.file.as_ref() == b"prelude" || (reader.file.is_empty() && !self.const_dep_seen.insert((reader as *const Func as usize + ip, decl, idx))) {
            return Ok(());
        }
        let line = self.cur_line(top);
        self.flush_diags(line)?;
        let baseline = self.frames.len();
        let mut frame = Frame::new(&attr.args_thunk, self.class_mod(decl));
        frame.class = Some(decl);
        frame.static_class = Some(decl);
        self.frames.push(frame);
        let args = self.drive_to_return(baseline)?;
        let mut msg = format!("Constant {}::{} is deprecated", String::from_utf8_lossy(&class.name), String::from_utf8_lossy(&c.name));
        finish(&mut msg, &args);
        self.flush_diags(line)?;
        self.raise_diagnostic(16384, &msg, line)
    }
}

thread_local! {
    /// The constants whose deprecation is being produced: Zend protects a constant against recursion while the
    /// arguments of its own `#[\Deprecated]` are evaluated (a read of it in there reports nothing).
    static REPORTING: RefCell<Vec<Vec<u8>>> = const { RefCell::new(Vec::new()) };
}

/// Enter the report of `key`; false when it is already being produced.
fn reporting(key: Vec<u8>) -> bool {
    REPORTING.with(|r| { let mut r = r.borrow_mut(); if r.contains(&key) { false } else { r.push(key); true } })
}

fn reported() { REPORTING.with(|r| { r.borrow_mut().pop(); }); }

fn is_deprecated(a: &&crate::bytecode::CompiledAttribute) -> bool {
    a.name.strip_prefix(b"\\").unwrap_or(&a.name).eq_ignore_ascii_case(b"Deprecated")
}

/// ` since X`, `, message` — and an anonymous class named as PHP prints it.
fn finish(msg: &mut String, args: &Zval) {
    let (mut text, mut since) = (None, None);
    if let Zval::Array(a) = args.deref_clone() {
        for (k, v) in a.iter() {
            let Zval::Str(s) = v.deref_clone() else { continue };
            let s = String::from_utf8_lossy(s.as_bytes()).into_owned();
            match k {
                Key::Int(0) => text = Some(s),
                Key::Int(1) => since = Some(s),
                Key::Str(n) if n.as_bytes() == b"message" => text = Some(s),
                Key::Str(n) if n.as_bytes() == b"since" => since = Some(s),
                _ => {}
            }
        }
    }
    if let Some(s) = since.filter(|s| !s.is_empty()) {
        msg.push_str(" since ");
        msg.push_str(&s);
    }
    if let Some(t) = text.filter(|t| !t.is_empty()) {
        msg.push_str(", ");
        msg.push_str(&t);
    }
    if let Some(s) = php_types::anon_scrub(msg) {
        *msg = s;
    }
}
