//! S-195 cure 85 — the entries of a `WeakMap` are ephemerons for the cycle collector.
//!
//! The prelude `WeakMap` keeps `id => [weak handle of the key, value]`: the map owns the value. When the value
//! reaches the key (`$m[$k] = $k`, `$m[$k] = [$k]`, an object holding `$k`…) the key could never die — the map's
//! hold on the value was an unexplained strong count. In Zend (zend_gc.c, `zend_weakmap_get_object_key_entry_gc`)
//! that hold belongs to the map AND the key together: an entry stays alive only while both do.
//!
//! Here: every `WeakMap::offsetSet` registers (key id → map) in [`WeakKeys`]; in [`Vm::gc_classify`] a key object
//! has each of its entries (the `[handle, value]` array) as a child — the edge that explains the map's hold — and
//! such an entry is live only when every walked holder of it is (key and map). A key the collector destroys loses
//! its entries. A registration is trusted only when the entry's weak handle still points at this very object (ids
//! are reused), so stale rows are harmless.

use super::*;

/// Key object id → the maps it was set in; `eph` is the scratch of one [`Vm::gc_classify`] walk: the entry arrays
/// (`[handle, value]`) reached from their key.
#[derive(Default)]
pub(super) struct WeakKeys {
    rows: HashMap<u32, Vec<std::rc::Weak<RefCell<Object>>>>,
    eph: RefCell<HashSet<usize>>,
    /// (S-195 lot 86) The weak handles to referents that are not an `Object`: a slot is never reused (a handle
    /// whose referent died must keep answering NULL).
    others: Vec<WeakOther>,
}

/// A weak handle to a `Closure` or a `Generator`: the prelude holds the token [`Vm::weak_other`] returns.
enum WeakOther {
    Closure(std::rc::Weak<Closure>),
    Gen(std::rc::Weak<RefCell<GenState>>),
}

const TOKEN: &[u8] = b"\0wk:";

const ENTRIES: &[u8] = b"\0WeakMap\0__entries";

/// The `__entries` array of a map.
fn entries(map: &Object) -> Option<Rc<PhpArray>> {
    match map.props.get(ENTRIES)?.deref_clone() {
        Zval::Array(a) => Some(a),
        _ => None,
    }
}

/// The entry array `map` holds for the key object at `key` (id `id`), if that entry is this object's.
fn entry(map: &Rc<RefCell<Object>>, id: u32, key: *const RefCell<Object>) -> Option<Rc<PhpArray>> {
    let all = entries(&*map.try_borrow().ok()?)?;
    let Zval::Array(pair) = all.get(&Key::Int(i64::from(id)))? else { return None };
    match pair.get(&Key::Int(0))? {
        Zval::WeakHandle(w) if std::ptr::eq(w.as_ptr(), key) => Some(Rc::clone(pair)),
        _ => None,
    }
}

/// The ephemeron children of the object `o`: the entries it is the key of. The edge explains the map's hold on the
/// entry; [`WeakKeys::waits`] makes the entry live only when the key and the map both are.
pub(super) fn children(o: &Rc<RefCell<Object>>, weak: &WeakKeys, f: &mut dyn FnMut(&Zval)) {
    if weak.rows.is_empty() {
        return;
    }
    let id = o.borrow().id;
    for m in weak.rows.get(&id).into_iter().flatten().filter_map(std::rc::Weak::upgrade) {
        if let Some(pair) = entry(&m, id, Rc::as_ptr(o)) {
            weak.eph.borrow_mut().insert(Rc::as_ptr(&pair) as usize);
            f(&Zval::Array(pair));
        }
    }
}

impl WeakKeys {
    /// Live propagation reached the array `a` through one more edge (`left`: the walked edges into it not yet seen
    /// live). An entry reached from its key is live only once ALL its walked holders are — the key and, when the
    /// map is in the walk too, the map (Zend: "both the entry weakmap and key are BLACK").
    pub(super) fn waits(&self, a: &Rc<PhpArray>, left: &mut u32) -> bool {
        if self.rows.is_empty() || !self.eph.borrow().contains(&(Rc::as_ptr(a) as usize)) {
            return false;
        }
        *left = left.saturating_sub(1);
        *left > 0
    }
}

/// The end of a walk: the arrays that only exist in our `WeakMap` (its entry table, each entry) are not values of
/// the program — garbage ones are never counted.
pub(super) fn uncount(whites: &mut GcWhites, created: &php_types::idmap::IdMap<Rc<RefCell<Object>>>, weak: &WeakKeys) {
    if weak.rows.is_empty() {
        return;
    }
    weak.eph.borrow_mut().clear();
    for id in &whites.objs {
        let Some(o) = created.get(id) else { continue };
        for m in weak.rows.get(id).into_iter().flatten().filter_map(std::rc::Weak::upgrade) {
            if let Some(pair) = entry(&m, *id, Rc::as_ptr(o)) {
                whites.uncounted.insert(GcNode::Arr(Rc::as_ptr(&pair) as usize));
            }
        }
        if let Some(all) = entries(&o.borrow()) {
            whites.uncounted.insert(GcNode::Arr(Rc::as_ptr(&all) as usize));
            for (_, v) in all.iter() {
                if let Zval::Array(pair) = v {
                    whites.uncounted.insert(GcNode::Arr(Rc::as_ptr(pair) as usize));
                }
            }
        }
    }
}

impl<'m> Vm<'m> {
    /// (S-195 lot 86) `__weak_create` of a Closure or a Generator: a token naming a weak handle kept here (they were
    /// held strongly: `WeakReference::get()` never answered NULL). Anything else passes through.
    pub(super) fn weak_other(&mut self, v: Zval) -> Zval {
        let w = match &v {
            Zval::Closure(c) => WeakOther::Closure(Rc::downgrade(c)),
            Zval::Generator(g) => WeakOther::Gen(Rc::downgrade(g)),
            _ => return v,
        };
        self.weak_keys.others.push(w);
        let mut t = TOKEN.to_vec();
        t.extend_from_slice((self.weak_keys.others.len() - 1).to_string().as_bytes());
        Zval::Str(PhpStr::new(t))
    }

    /// `__weak_get` of such a token: the referent while something else holds it, NULL afterwards.
    pub(super) fn weak_other_get(&self, v: Zval) -> Zval {
        let Zval::Str(s) = &v else { return v };
        let Some(n) = s.as_bytes().strip_prefix(TOKEN).and_then(|d| std::str::from_utf8(d).ok()).and_then(|d| d.parse::<usize>().ok()) else { return v };
        match self.weak_keys.others.get(n) {
            Some(WeakOther::Closure(w)) => w.upgrade().map_or(Zval::Null, Zval::Closure),
            Some(WeakOther::Gen(w)) => w.upgrade().map_or(Zval::Null, Zval::Generator),
            None => Zval::Null,
        }
    }

    /// `__weak_create($key, $map)`: remember that `map` may hold an entry for `key`.
    pub(super) fn weak_note(&mut self, key: &Rc<RefCell<Object>>, map: Option<Zval>) {
        let Some(Zval::Object(m)) = map.map(|z| z.deref_clone()) else { return };
        let rows = self.weak_keys.rows.entry(key.borrow().id).or_default();
        rows.retain(|w| w.strong_count() > 0);
        if !rows.iter().any(|w| std::ptr::eq(w.as_ptr(), Rc::as_ptr(&m))) {
            rows.push(Rc::downgrade(&m));
        }
    }

    /// An object the sweep frees (S-195 cure 90): if it is the key of entries they go now, before what it held.
    #[inline] pub(super) fn weak_dead(&mut self, key: &Rc<RefCell<Object>>) {
        if self.weak_keys.rows.is_empty() {
            return;
        }
        let id = key.borrow().id;
        self.weak_forget(id, key);
    }

    /// The collector destroys the key object `key` (id `id`): its entries leave their maps, as Zend's
    /// `zend_weakrefs_notify` does when the object is freed. What an entry held is released like any displaced value.
    pub(super) fn weak_forget(&mut self, id: u32, key: &Rc<RefCell<Object>>) {
        let Some(rows) = self.weak_keys.rows.remove(&id) else { return };
        for m in rows.iter().filter_map(std::rc::Weak::upgrade) {
            if entry(&m, id, Rc::as_ptr(key)).is_none() {
                continue;
            }
            let gone = {
                let Ok(mut b) = m.try_borrow_mut() else { continue };
                match b.props.get_mut(ENTRIES) {
                    Some(Zval::Array(entries)) => Rc::make_mut(entries).remove(&Key::Int(i64::from(id))),
                    Some(Zval::Ref(r)) => match &mut *r.borrow_mut() {
                        Zval::Array(entries) => Rc::make_mut(entries).remove(&Key::Int(i64::from(id))),
                        _ => None,
                    },
                    _ => None,
                }
            };
            if let Some(pair) = gone {
                self.gc_note(&pair);
            }
        }
    }
}
