//! S-195 lot 50 — a trait named where Zend reads its class entry (`T::sm()`, `T::$sp`, Reflection on its members).
//!
//! Traits are not in the class table here: they are flattened into the classes that use them. Zend keeps one entry per
//! trait, and a static member reached through the trait's own name is that entry's (deprecated since 8.1, still served).
//! The entry is built on demand: an abstract class of the same name that uses the trait, linked like an eval()'d unit but
//! registered under a key no source can spell instead of its name (it is not a class: `class_exists`, `new`,
//! `instanceof`, the declared lists and the lowering of later units never see it).
//! BUG(port): `self::`/`static::` inside a method reached this way do not repeat the notice, as Zend's do.

use super::*;

const HIDDEN: &[u8] = b"\0trait\0";

impl<'m> Vm<'m> {
    /// The class entry of the trait `name` names, built at the first request; `None` when no trait has that name
    /// (or the entry could not be built).
    pub(in crate::vm) fn trait_shadow(&mut self, name: &[u8]) -> Option<ClassId> {
        let bare = name.strip_prefix(b"\\").unwrap_or(name);
        let t = self.seed_traits.iter().find(|(_, t)| t.name.eq_ignore_ascii_case(bare)).map(|(_, t)| t.name.to_vec())?;
        let lc = t.to_ascii_lowercase();
        if let Some((_, c)) = self.trait_shadows.iter().find(|(k, _)| *k == lc) {
            return *c;
        }
        let built = self.trait_shadow_build(&t, &lc);
        self.trait_shadows.push((lc, built));
        built
    }

    fn trait_shadow_build(&mut self, t: &[u8], lc: &[u8]) -> Option<ClassId> {
        if self.main_hir.is_none() || self.frames.is_empty() || self.class_index.contains_key(lc) {
            return None;
        }
        let (ns, short) = match t.iter().rposition(|&b| b == b'\\') {
            Some(p) => (&t[..p], &t[p + 1..]),
            None => (&t[..0], t),
        };
        let mut src = b"<?php ".to_vec();
        if !ns.is_empty() {
            src.extend_from_slice(b"namespace ");
            src.extend_from_slice(ns);
            src.extend_from_slice(b"; ");
        }
        src.extend_from_slice(b"abstract class ");
        src.extend_from_slice(short);
        src.extend_from_slice(b" { use \\");
        src.extend_from_slice(t);
        src.extend_from_slice(b"; }");
        let before = self.classes.len();
        self.trait_pending = Some(lc.to_vec());
        let ok = self.run_eval(&src).is_ok();
        self.trait_pending = None;
        self.class_index.get(&[HIDDEN, lc].concat()[..]).copied().filter(|&c| ok && c >= before)
    }

    /// The key a class being declared is registered under: its lower-cased name — except the entry of a trait being
    /// built, which goes under the hidden key from the start (its name never enters the index).
    #[inline]
    pub(in crate::vm) fn class_key(&mut self, name: &[u8]) -> Vec<u8> {
        let lc = name.to_ascii_lowercase();
        match &self.trait_pending {
            Some(p) if *p == lc => {
                self.trait_pending = None;
                [HIDDEN, &lc[..]].concat()
            }
            _ => lc,
        }
    }

    /// `class_alias()` of a trait: the alias is one more name of it in the trait image (listed lower-cased, as Zend
    /// lists an alias), usable by a later `use`. `None` when `orig` is no trait; `false`, with Zend's warning, when the alias is taken.
    /// BUG(port): members reached through the alias show the alias where Zend shows the trait.
    pub(in crate::vm) fn trait_alias(&mut self, orig: &[u8], alias: &[u8]) -> Option<bool> {
        let key = alias.to_ascii_lowercase();
        let mut t = self.seed_traits.iter().find(|(_, t)| t.name.eq_ignore_ascii_case(orig)).map(|(_, t)| t.clone())?;
        if self.class_index.contains_key(&key) || self.seed_traits.iter().any(|(k, t)| *k == key || t.name.eq_ignore_ascii_case(&key)) {
            // (Zend 8.5: the kind and the site are those of what is being aliased.)
            let at = if t.at.0.is_empty() { String::new() } else { format!(" (previously declared in {}:{})", String::from_utf8_lossy(&t.at.0), t.at.1) };
            self.diags.push(Diag::Warning(format!("Cannot redeclare trait {}{at}", String::from_utf8_lossy(alias))));
            return Some(false);
        }
        t.name = key.clone().into();
        t.external = true;
        self.seed_traits.push((key, t));
        Some(true)
    }

    /// The entry already built for the trait `name` names (the callable checks read the tables without writing:
    /// the entry is built where they autoload the class).
    pub(in crate::vm) fn trait_built_name(&self, name: &[u8]) -> Option<ClassId> {
        if self.trait_shadows.is_empty() {
            return None;
        }
        let lc = name.strip_prefix(b"\\").unwrap_or(name).to_ascii_lowercase();
        self.trait_shadows.iter().find(|(k, _)| *k == lc).and_then(|(_, c)| *c)
    }

    pub(in crate::vm) fn trait_built(&self, v: &Zval) -> Option<ClassId> {
        match v {
            Zval::Str(s) if !self.trait_shadows.is_empty() => self.trait_built_name(s.as_bytes()),
            _ => None,
        }
    }

    /// Whether `cid` is the entry of a trait.
    #[inline]
    pub(in crate::vm) fn is_trait_shadow(&self, cid: ClassId) -> bool {
        !self.trait_shadows.is_empty() && self.trait_shadows.iter().any(|(_, c)| *c == Some(cid))
    }

    /// A class reference that did not resolve (`e`): the entry of the trait it names, silently.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn trait_class(&mut self, v: &Zval, e: PhpError) -> Result<ClassId, PhpError> {
        match v.deref_clone() {
            Zval::Str(s) => self.trait_shadow(s.as_bytes()).ok_or(e),
            _ => Err(e),
        }
    }

    /// (lot 61) `Closure::$x`, `Generator::X`: the engine's own classes have no entry here (their values are not
    /// objects of a compiled class). A static member read through their NAME gets an empty final class under the
    /// hidden key, so the member is refused as on any class ("Access to undeclared static property Closure::$x").
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn member_class(&mut self, v: &Zval, e: PhpError) -> Result<ClassId, PhpError> {
        let Zval::Str(s) = v.deref_clone() else { return Err(e) };
        if let Some(c) = self.trait_shadow(s.as_bytes()) {
            return Ok(c);
        }
        let bare = s.as_bytes().strip_prefix(b"\\").unwrap_or(s.as_bytes()).to_ascii_lowercase();
        let src: &[u8] = match &bare[..] {
            b"closure" => b"<?php final class Closure {}",
            b"generator" => b"<?php final class Generator {}",
            _ => return Err(e),
        };
        let key = [HIDDEN, &bare[..]].concat();
        if let Some(c) = self.class_index.get(&key[..]) {
            return Ok(*c);
        }
        if self.main_hir.is_none() || self.frames.is_empty() {
            return Err(e);
        }
        self.trait_pending = Some(bare);
        let ok = self.run_eval(src).is_ok();
        self.trait_pending = None;
        self.class_index.get(&key[..]).copied().filter(|_| ok).ok_or(e)
    }

    /// `T::m()` with `T` a trait: its entry, after Zend's notice — raised only for a method the call can reach
    /// (an unknown or invisible one fails as on a class, without the notice).
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn trait_call(&mut self, v: &Zval, method: &[u8], e: PhpError) -> Result<ClassId, PhpError> {
        let cid = self.trait_class(v, e)?;
        self.trait_call_notice(cid, method)?;
        Ok(cid)
    }

    /// `T::m(...)` / a callable naming the trait: its entry; the syntax raises the notice of the call.
    pub(in crate::vm) fn trait_fcc(&mut self, name: &[u8], method: &[u8], explicit: bool) -> Result<Option<ClassId>, PhpError> {
        let Some(cid) = self.trait_shadow(name) else { return Ok(None) };
        if !explicit {
            self.trait_call_notice(cid, method)?;
        }
        Ok(Some(cid))
    }

    pub(in crate::vm) fn trait_call_notice(&mut self, cid: ClassId, method: &[u8]) -> Result<(), PhpError> {
        let scope = self.frames.last().and_then(|f| f.class);
        let shown = match resolve_method_runtime(&self.classes, cid, method) {
            Some((d, i)) if super::oop::method_visible_from(&self.classes, scope, self.classes[d].methods[i].visibility, d, method) => self.classes[d].methods[i].func.name.to_vec(),
            None if resolve_method_runtime(&self.classes, cid, b"__callStatic").is_some() => method.to_vec(),
            _ => return Ok(()),
        };
        let msg = format!(
            "Calling static trait method {}::{} is deprecated, it should only be called on a class using the trait",
            String::from_utf8_lossy(&self.classes[cid].name),
            String::from_utf8_lossy(&shown)
        );
        let line = self.cur_line(self.frames.len() - 1);
        self.flush_diags(line)?;
        self.raise_diagnostic(8192, &msg, line)
    }

    /// `T::$p` reached: Zend's notice when `cid` is the entry of a trait (the property exists and is visible:
    /// the caller has its cell).
    #[inline]
    pub(in crate::vm) fn trait_prop_notice(&mut self, cid: ClassId, name: &[u8]) -> Result<(), PhpError> {
        if self.trait_shadows.is_empty() {
            return Ok(());
        }
        self.trait_prop_notice_slow(cid, name)
    }

    #[cold]
    #[inline(never)]
    fn trait_prop_notice_slow(&mut self, cid: ClassId, name: &[u8]) -> Result<(), PhpError> {
        if !self.is_trait_shadow(cid) {
            return Ok(());
        }
        let msg = format!(
            "Accessing static trait property {}::${} is deprecated, it should only be accessed on a class using the trait",
            String::from_utf8_lossy(&self.classes[cid].name),
            String::from_utf8_lossy(name)
        );
        let line = self.cur_line(self.frames.len() - 1);
        self.flush_diags(line)?;
        self.raise_diagnostic(8192, &msg, line)
    }

    /// A Reflection host about a class member, asked about a trait: the name becomes the key of its entry.
    #[inline]
    pub(in crate::vm) fn trait_reflect_args(&mut self, host: &[u8], args: &mut [Zval]) {
        if host.starts_with(b"__reflect_") && !self.seed_traits.is_empty() {
            self.trait_reflect_args_slow(host, args);
        }
    }

    fn trait_reflect_args_slow(&mut self, host: &[u8], args: &mut [Zval]) {
        const MEMBERS: [&str; 31] = [
            "class_constants", "class_const_names", "class_const_info", "classconst_attributes", "classconst_attr_new", "classconst_attr_args",
            "method_info", "method_names", "method_closure", "method_attributes", "invoke", "prop_names", "prop_list", "prop_defaults",
            "prop_details", "prop_declaring_class", "static_prop_get", "static_prop_set", "static_props", "static_vars", "prop_attributes",
            "prop_attr_new", "prop_attr_args", "param_attributes", "param_attr_new", "param_attr_args", "method_attr_new", "method_attr_args",
            "prop_is_static", "prop_type", "receiver",
        ];
        let at = usize::from(matches!(&host[10..], b"invoke" | b"method_closure" | b"receiver")); // (these two take the object first)
        let Some(Zval::Str(s)) = args.get(at) else { return };
        let b = s.as_bytes();
        let b = b.strip_prefix(b"\\").unwrap_or(b);
        if b.is_empty() || b[0] == 0 || self.class_index.contains_key(LcKey::new(b).as_slice()) || !MEMBERS.iter().any(|m| m.as_bytes() == &host[10..]) {
            return;
        }
        let b = b.to_vec();
        if self.trait_shadow(&b).is_some() {
            args[at] = Zval::Str(PhpStr::new([HIDDEN, &b.to_ascii_lowercase()[..]].concat()));
        }
    }
}
