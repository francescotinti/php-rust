//! S-195 lot 98 — `reset` / `end` / `next` / `prev` / `current` / `key` / `pos` on an OBJECT: deprecated, then they
//! walk its property table with an internal position, as on an array. An object carries no such position here: it is
//! kept aside, in `Vm::object_pointers`, for the objects these functions are called on.

use super::*;

/// Where the internal position of an object stands.
pub(in crate::vm) struct ObjPos {
    /// The object itself: a handle id is reused, but the allocation this points to is not while the entry lives, so an
    /// entry found under the id of a NEW object is told apart by its address.
    obj: std::rc::Weak<RefCell<Object>>,
    /// Raw position of the entry it was left on ([`Props::raw_at`]); past the end: of the last entry.
    at: usize,
    /// The key of that entry (a dynamic property removed meanwhile shifts the ones after it); `None`: an empty table.
    key: Option<Box<[u8]>>,
    past_end: bool,
}

impl ObjPos {
    /// The raw position in the table as it is now. The entry being gone, the one that followed it took its place.
    fn resolve(&self, props: &Props) -> usize {
        let n = props.raw_len();
        let Some(key) = &self.key else { return 0 };
        let is_it = |i: &usize| props.raw_at(*i).is_some_and(|(k, _)| k == &key[..]);
        match Some(self.at).filter(is_it).or_else(|| (0..self.at.min(n)).rev().find(is_it)) {
            Some(i) => i + self.past_end as usize,
            None => self.at.min(n),
        }
    }
}

impl<'m> Vm<'m> {
    /// A pointer builtin whose argument is no array: `refused` is the TypeError it gives for anything but an object.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn object_pointer(&mut self, v: &Zval, op: PtrOp, refused: Result<Zval, PhpError>) -> Result<Zval, PhpError> {
        if !matches!(v, Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_) | Zval::WeakHandle(_)) {
            return refused;
        }
        if deref_object(v).is_some_and(|o| self.other_table(&o)) {
            return refused;
        }
        let name = op.name();
        let line = self.cur_line(self.frames.len() - 1);
        // (A handler that throws does not stop the builtin: the position moves all the same.)
        let said = self.raise_diagnostic(8192, &format!("{name}(): Calling {name}() on an object is deprecated"), line);
        let v = if self.is_lazy_value(v) { self.realize_full(v)? } else { v.clone() };
        let out = match &v {
            Zval::Object(o) => self.object_pointer_move(o, op),
            _ => None, // (a closure, a generator, a weak reference: no properties)
        };
        said?;
        Ok(out.unwrap_or(if matches!(op, PtrOp::Key) { Zval::Null } else { Zval::Bool(false) }))
    }

    /// Move the position of `o` as `op` asks and read there; `None` past either end.
    fn object_pointer_move(&mut self, o: &Rc<RefCell<Object>>, op: PtrOp) -> Option<Zval> {
        // Only a call whose result is used goes on past an unset entry (`USED_RET()`).
        let f = &self.frames[self.frames.len() - 1];
        let unused = matches!(f.func.ops.iter().skip(f.ip).find(|op| !matches!(op, Op::SuppressEnd)), Some(Op::Pop)) && f.ip.checked_sub(1).is_some_and(|i| matches!(f.func.ops.get(i), Some(Op::CallHostBuiltinRef { .. })));
        let b = o.borrow();
        let n = b.props.raw_len();
        let known = self.object_pointers.get(&b.id).filter(|p| std::ptr::eq(p.obj.as_ptr(), Rc::as_ptr(o)));
        let shown = |i: &usize| b.props.raw_at(*i).is_some_and(|(k, _)| !self.engine_prop(&b, k));
        let live = |i: &usize| shown(i) && (unused || b.props.raw_at(*i).is_some_and(|(_, v)| !matches!(v, None | Some(Zval::Undef))));
        // One step over the entries, set or not; then on, the same way, to one that is set (`php_array_iter_seek_current`).
        let from = (known.map_or(0, |p| p.resolve(&b.props))..n).find(shown);
        let at = match op {
            PtrOp::Current | PtrOp::Pos | PtrOp::Key => from.and_then(|i| (i..n).find(live)),
            PtrOp::Reset => (0..n).find(live),
            PtrOp::End => (0..n).rev().find(live),
            PtrOp::Next => from.and_then(|i| (i + 1..n).find(live)),
            PtrOp::Prev => from.and_then(|i| (0..i).rev().find(live)),
        };
        let entry = at.or(n.checked_sub(1));
        let pos = ObjPos {
            obj: Rc::downgrade(o),
            at: entry.unwrap_or(0),
            key: entry.and_then(|i| b.props.raw_at(i)).map(|(k, _)| k.into()),
            past_end: at.is_none(),
        };
        let out = at.and_then(|i| b.props.raw_at(i)).and_then(|(k, v)| match op {
            PtrOp::Key => {
                let (bare, vis) = php_types::unmangle_prop_key(k, &b.info);
                let protected = matches!(vis, php_types::PropVis::Protected);
                Some(Zval::Str(PhpStr::new(if protected { php_types::mangle_prop_key(b"*", bare) } else { k.to_vec() })))
            }
            _ => v.map(|v| v.deref_clone()),
        });
        self.object_pointers.insert(b.id, pos);
        out
    }

    /// Whether the property stored under `key` is the prelude's own state of an internal class, which Zend keeps in the
    /// C struct of the object.
    fn engine_prop(&self, o: &Object, key: &[u8]) -> bool {
        let (bare, vis) = php_types::unmangle_prop_key(key, &o.info);
        let owner = match vis {
            php_types::PropVis::Private(c) => self.class_index.get(&c.as_bytes().to_ascii_lowercase()).copied(),
            _ => self.classes[o.class_id as usize].prop_info.get(bare).map(|p| p.declaring_class),
        };
        owner.map(|c| self.classes[c]).is_some_and(|c| {
            // (the classes of ext/dom and the heaps keep theirs under plain names)
            c.file.as_ref() == b"prelude" && (bare.starts_with(b"__") || php_types::hides_props(&c.name) || c.name.starts_with(b"DOM") || c.name.starts_with(b"Dom\\") || c.name.as_ref() == b"SplHeap")
        })
    }

    /// The internal classes whose property table here is not the one of Zend (the order or the names of an exception's,
    /// the children of a SimpleXMLElement, what a date class computes): refused as before rather than walked wrong.
    fn other_table(&self, o: &Rc<RefCell<Object>>) -> bool {
        let cid = o.borrow().class_id as usize;
        let is_a = |n: &&[u8]| self.class_index.get(*n).is_some_and(|&c| oop::class_is_a(&self.classes, cid, c));
        self.is_throwable_obj(o) || [&b"simplexmlelement"[..], b"dateinterval", b"dateperiod"].iter().any(is_a)
    }
}
