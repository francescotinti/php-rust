//! (lot 99) Where an ArrayIterator stands: a live position in the table it walks (`zend_hash_iterator_pos`), not a list
//! of keys. The table is the array or the property table at the end of the chain of `__o`. The positions are kept here,
//! by object: a clone starts afresh, and two iterators that differ only in where they stand compare equal.

use super::*;

type Obj = Rc<RefCell<Object>>;

const VALID: i64 = 0;
const CURRENT: i64 = 1;
const KEY: i64 = 2;
const NEXT: i64 = 3;
const REWIND: i64 = 4;
const SEEK: i64 = 5;
const COUNT: i64 = 6;
const ARRAY: i64 = 7;
const FORGET: i64 = 8;
/// The key again, of an entry about to be taken by reference.
const KEY_REF: i64 = 9;

/// What a `foreach` knows of its iterator ([`Vm::spl_native`]): bit `op` when the method of that op is the engine's.
pub(in crate::vm) const STEPS: u8 = 31;
/// …and that an aggregate the loop went through had no other holder.
const DYING: u8 = 32;

const AI: [&[u8]; 3] = [b"\0ArrayIterator\0__storage", b"\0ArrayIterator\0__o", b"\0ArrayIterator\0__w"];
const AO: [&[u8]; 3] = [b"\0ArrayObject\0__storage", b"\0ArrayObject\0__o", b"\0ArrayObject\0__w"];

#[derive(Default)]
pub(in crate::vm) struct SplPositions {
    at: rustc_hash::FxHashMap<u32, Pos>,
    /// By the object that owns the table, the iterators last seen on it: each entry of `at` is in one list, once.
    of: rustc_hash::FxHashMap<u32, Vec<u32>>,
    /// The entries of dead objects are dropped when the map reaches this size.
    sweep_at: usize,
}

struct Pos {
    /// A handle id is reused; the allocation this points to is not while the entry lives.
    it: std::rc::Weak<RefCell<Object>>,
    /// The raw position; kept when the table is replaced by another, as in Zend.
    at: usize,
    /// In a property table, the key there: a dynamic property that leaves shifts the ones after it.
    key: Option<Box<[u8]>>,
    /// The owner of the table it was last seen on (`HashTableIterator::ht`).
    root: std::rc::Weak<RefCell<Object>>,
    root_id: u32,
}

impl Pos {
    fn on(&self, root: &Obj) -> bool {
        std::ptr::eq(self.root.as_ptr(), Rc::as_ptr(root))
    }
}

impl SplPositions {
    /// `o` stands on the table of `root`: the first time, or after the table was another's.
    fn stand(&mut self, o: &Obj, id: u32, root: &Obj, at: usize, key: Option<Box<[u8]>>) {
        if self.at.len() >= self.sweep_at.max(64) {
            self.at.retain(|_, p| p.it.strong_count() > 0);
            self.sweep_at = 2 * self.at.len();
            self.of.clear();
            for (id, p) in &self.at { self.of.entry(p.root_id).or_default().push(*id); }
        }
        let root_id = root.borrow().id;
        let old = self.at.insert(id, Pos { it: Rc::downgrade(o), at, key, root: Rc::downgrade(root), root_id }).map(|p| p.root_id);
        if old != Some(root_id) {
            if let Some(old) = old { self.leave(old, id); }
            self.of.entry(root_id).or_default().push(id);
        }
    }

    fn leave(&mut self, root_id: u32, id: u32) {
        if let Some(list) = self.of.get_mut(&root_id) {
            list.retain(|i| *i != id);
            if list.is_empty() { self.of.remove(&root_id); }
        }
    }
}

enum Table {
    Array(Rc<PhpArray>),
    Props(Obj),
}

/// The table `o` walks, and the object that owns it.
fn table_of(o: &Obj) -> (Obj, Table) {
    let mut cur = Rc::clone(o);
    loop {
        let behind = {
            let b = cur.borrow();
            let at = |n: &[&[u8]; 3]| b.props.get(n[0]).map(|s| (s.deref_clone(), b.props.get(n[1]).map(|v| v.deref_clone())));
            at(&AI).or_else(|| at(&AO))
        };
        let table = match behind {
            Some((_, Some(Zval::Object(next)))) => {
                cur = next;
                continue;
            }
            None | Some((_, Some(Zval::Bool(true)))) => Table::Props(Rc::clone(&cur)), // (true: built on itself)
            Some((Zval::Array(a), None | Some(Zval::Null))) => Table::Array(a),
            // (a closure, a generator)
            Some((_, v)) => match apply_cast(CastKind::Array, &v.unwrap_or(Zval::Null), &mut Diags::new()) {
                Zval::Array(a) => Table::Array(a),
                _ => Table::Array(Rc::new(PhpArray::new())),
            },
        };
        return (cur, table);
    }
}

impl Table {
    fn end(&self) -> usize {
        match self {
            Table::Array(a) => a.raw_len(),
            Table::Props(o) => o.borrow().props.raw_len(),
        }
    }

    /// The first entry to show at or after `from`: in a property table the public ones that are set.
    fn next(&self, from: usize) -> usize {
        match self {
            Table::Array(a) => a.raw_next(from),
            Table::Props(o) => {
                let b = o.borrow();
                let n = b.props.raw_len();
                let shown = |&i: &usize| {
                    b.props.raw_at(i).is_some_and(|(k, v)| {
                        !matches!(v, None | Some(Zval::Undef))
                            && !spl_members::spl_private(k)
                            && matches!(php_types::unmangle_prop_key(k, &b.info).1, php_types::PropVis::Public)
                    })
                };
                if php_types::hides_props(b.class_name.as_bytes()) { n } else { (from..n).find(shown).unwrap_or(n) }
            }
        }
    }

    fn value(&self, i: usize) -> Zval {
        match self {
            Table::Array(a) => a.raw_at(i).map(|(_, v)| v.deref_clone()),
            Table::Props(o) => o.borrow().props.raw_at(i).and_then(|(_, v)| v).map(|v| v.deref_clone()),
        }
        .unwrap_or(Zval::Null)
    }

    fn key(&self, i: usize) -> Zval {
        match self {
            Table::Array(a) => a.raw_at(i).map(|(k, _)| match k {
                Key::Int(n) => Zval::Long(n),
                Key::Str(s) => Zval::Str(s),
            }),
            Table::Props(o) => o.borrow().props.raw_at(i).map(|(k, _)| Zval::Str(PhpStr::new(k.to_vec()))),
        }
        .unwrap_or(Zval::Null)
    }

    /// Where `p` stands now. A property that is gone: the one after it took its place.
    fn place(&self, p: &Pos) -> usize {
        let (Table::Props(o), Some(key)) = (self, &p.key) else { return p.at };
        let b = o.borrow();
        let is_it = |i: &usize| b.props.raw_at(*i).is_some_and(|(k, _)| k == &key[..]);
        Some(p.at).filter(is_it).or_else(|| (0..p.at.min(b.props.raw_len())).rev().find(is_it)).unwrap_or(p.at)
    }
}

impl<'m> Vm<'m> {
    /// `__spl_it($iterator, $op[, $offset])`: the Iterator methods of ArrayIterator (the ops above).
    pub(in crate::vm) fn ho_spl_it(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let (Some(o), Some(&Zval::Long(op))) = (args.first().and_then(deref_object), args.get(1)) else { return Ok(Zval::Null) };
        let id = o.borrow().id;
        if op == FORGET {
            if let Some(p) = self.spl_positions.at.remove(&id) { self.spl_positions.leave(p.root_id, id); }
            return Ok(Zval::Null);
        }
        let (root, mut table) = table_of(&o);
        if let Table::Props(p) = &table {
            if p.borrow().lazy.is_some() {
                let real = self.realize_full(&Zval::Object(Rc::clone(p)))?;
                if let Some(real) = deref_object(&real) { table = Table::Props(real); }
            }
        }
        match (op, &table) {
            (ARRAY, Table::Array(a)) => return Ok(Zval::Array(Rc::clone(a))),
            (ARRAY, _) => return Ok(Zval::Null),
            (COUNT, Table::Array(a)) => return Ok(Zval::Long(a.len() as i64)),
            (COUNT, _) => {
                let end = table.end();
                return Ok(Zval::Long(std::iter::successors(Some(table.next(0)), |&i| Some(table.next(i + 1))).take_while(|&i| i < end).count() as i64));
            }
            _ => {}
        }
        let known = self.spl_positions.at.get(&id).filter(|p| std::ptr::eq(p.it.as_ptr(), Rc::as_ptr(&o))).map(|p| (table.place(p), p.on(&root)));
        let (known, settled) = (known.map(|k| k.0), known.is_some_and(|k| k.1));
        let end = table.end();
        let from = known.unwrap_or(0);
        let here = table.next(from);
        if let (KEY_REF, Table::Props(p)) = (op, &table) {
            let b = p.borrow();
            let name = b.props.raw_at(here).map_or(&b""[..], |(k, _)| k);
            if let Some(d) = oop::prop_readonly_decl(&self.classes, b.class_id as usize, name) {
                return Err(PhpError::Error(format!("Cannot acquire reference to readonly property {}::${}", String::from_utf8_lossy(&self.classes[d].name), String::from_utf8_lossy(name))));
            }
        }
        let (at, out) = match op {
            VALID => (here, Zval::Bool(here < end)),
            CURRENT => (here, table.value(here)),
            KEY | KEY_REF => (here, if here < end { table.key(here) } else { Zval::Null }),
            NEXT => {
                // A declared property that was unset keeps its place: the step goes on from there.
                let from = if known.is_some() && matches!(table, Table::Props(_)) { from } else { here };
                (if from < end { table.next(from + 1) } else { end }, Zval::Null)
            }
            REWIND => (table.next(0), Zval::Null),
            SEEK => {
                let Some(&Zval::Long(n)) = args.get(2) else { return Ok(Zval::Bool(false)) };
                if n < 0 { return Ok(Zval::Bool(false)); }
                let at = match &table {
                    Table::Array(a) if a.len() == end => (n as usize).min(end),
                    _ => (0..n).try_fold(table.next(0), |i, _| if i < end { Ok(table.next(i + 1)) } else { Err(i) }).unwrap_or_else(|i| i),
                };
                (at, Zval::Bool(at < end))
            }
            _ => return Ok(Zval::Null),
        };
        if !settled || matches!(op, NEXT | REWIND | SEEK) {
            let key = match &table {
                Table::Props(p) => p.borrow().props.raw_at(at).map(|(k, _)| k.into()),
                _ => None,
            };
            match self.spl_positions.at.get_mut(&id) {
                Some(p) if settled => (p.at, p.key) = (at, key),
                _ => self.spl_positions.stand(&o, id, &root, at, key),
            }
            if op != NEXT || !settled { mark(&root, true); }
        }
        Ok(out)
    }

    /// Asked once per `foreach`: which steps over `it` the engine takes itself. `top`: the frame whose loop is leaving the
    /// aggregate that returned `it`.
    pub(in crate::vm) fn spl_native(&self, it: &Zval, top: Option<usize>) -> u8 {
        let mut bits = 0;
        if let Some(IterState::Object { it: Zval::Object(from), spl, .. }) = top.and_then(|t| self.frames[t].iters.last()) {
            // (held by the loop, the registry of live objects and, when it is there, the buffer of the collector)
            let dying = Rc::strong_count(from) <= 2 + from.borrow().gc.buffered() as usize;
            bits = spl & DYING | if dying { DYING } else { 0 };
        }
        let Zval::Object(o) = it else { return bits };
        let cid = o.borrow().class_id as usize;
        let class = self.classes[cid];
        // (the storage is the first slot of ArrayIterator and of every class built on it)
        if class.props_layout.key_at(0) != Some(AI[0]) { return bits; }
        if &class.name[..] == b"ArrayIterator" { return bits | STEPS; }
        for (op, name) in [&b"valid"[..], b"current", b"key", b"next", b"rewind"].into_iter().enumerate() {
            if resolve_method_runtime(&self.classes, cid, name).is_some_and(|(d, _)| &self.classes[d].name[..] == b"ArrayIterator") { bits |= 1 << op; }
        }
        bits
    }

    /// A step of `foreach` asked of the engine directly, without a frame, unless the class has a method of its own.
    #[inline(never)]
    pub(in crate::vm) fn spl_step(&mut self, it: Zval, spl: u8, method: &[u8], args: Vec<Zval>, out: Option<Rc<RefCell<Zval>>>) -> Result<(), PhpError> {
        let op = match method {
            b"valid" => VALID,
            b"current" => CURRENT,
            b"key" => KEY,
            b"next" => NEXT,
            _ => REWIND,
        };
        if spl & (1 << op) == 0 { return self.enter_object_method(it, method, args, out.map_or(RetMode::Discard, RetMode::Capture)); }
        // What died before the loop (the aggregate that gave this iterator) is destroyed before the body runs.
        if op == REWIND && (spl & DYING != 0 || self.gc_probe_mark < self.gc_buf.len()) { self.ho_sweep_now()?; }
        let v = self.ho_spl_it(&[it, Zval::Long(op)])?;
        if let Some(c) = out { *c.borrow_mut() = v; }
        Ok(())
    }

    /// `__spl_gone($owner, $key)`, before `$key` is unset in the array `$owner` holds: an iterator standing there stays
    /// on the hole (a read skips it and stores nothing), and keeps its entry when the holes are closed. When `$owner` is built on an
    /// object, true if `$key` is a declared property that is set: Zend then moves the very iterator it is unset through.
    pub(in crate::vm) fn ho_spl_gone(&mut self, args: &[Zval]) -> Zval {
        let Some(owner) = args.first().and_then(deref_object) else { return Zval::Null };
        let key = match args.get(1).map(|v| v.deref_clone()) {
            Some(Zval::Long(i)) => Key::Int(i),
            Some(Zval::Str(s)) => Key::from_bytes(s.as_bytes()),
            Some(Zval::Null) => Key::from_bytes(b""),
            Some(Zval::Bool(b)) => Key::Int(b as i64),
            Some(Zval::Double(d)) => Key::Int(d as i64),
            _ => return Zval::Null,
        };
        let (root, a) = match table_of(&owner) {
            (root, Table::Array(a)) => (root, a),
            (_, t @ Table::Props(_)) => {
                let (Table::Props(p), Key::Str(k)) = (&t, &key) else { return Zval::Null };
                let b = p.borrow();
                let declared = self.classes[b.class_id as usize].props_layout.slot_of_key(k.as_bytes()).is_some();
                return Zval::Bool(declared && b.props.get(k.as_bytes()).is_some_and(|v| !matches!(v, Zval::Undef)));
            }
        };
        if !Rc::ptr_eq(&root, &owner) { return Zval::Null; }
        let Some(gone) = a.raw_find(&key) else { return Zval::Null };
        let (s, id) = (&mut self.spl_positions, owner.borrow().id);
        let mut list = s.of.remove(&id).unwrap_or_default();
        list.retain(|i| {
            let live = s.at.get(i).is_some_and(|p| p.it.strong_count() > 0);
            if !live { s.at.remove(i); }
            live
        });
        if list.is_empty() {
            mark(&owner, false); // (until an iterator stands here again, an unset does not ask)
            return Zval::Null;
        }
        let (after, end) = (a.raw_next(gone + 1), a.raw_len());
        // The last entry leaves: the table ends after the one before it.
        let end = if after < end { end } else { (0..gone).rev().find(|&i| a.raw_at(i).is_some()).map_or(0, |i| i + 1) };
        for i in &list {
            let Some(p) = s.at.get_mut(i).filter(|p| p.on(&owner)) else { continue };
            p.at = p.at.min(end);
            if a.closes_holes_next() {
                p.at = (0..p.at).filter(|&i| i != gone && a.raw_at(i).is_some()).count();
            }
        }
        s.of.insert(id, list);
        Zval::Null
    }

    /// `__spl_iter($object, $class, $flags)`: the iterator of an ArrayObject, standing on the object itself. Zend does not
    /// run the constructor either.
    pub(in crate::vm) fn ho_spl_iter(&mut self, args: &[Zval]) -> Result<Zval, PhpError> {
        let [object, Zval::Str(class), Zval::Long(flags)] = args else { return Ok(Zval::Null) };
        let Some(&cid) = self.class_index.get(class.as_bytes().to_ascii_lowercase().as_slice()) else { return Ok(Zval::Null) };
        let it = self.alloc_object(cid)?;
        if let Zval::Object(rc) = &it {
            self.run_prop_init_thunk(cid, rc);
            let mut b = rc.borrow_mut();
            b.props.set(AI[1], object.deref_clone());
            b.props.set(AI[2], Zval::Bool(true));
            b.props.set(b"\0ArrayIterator\0__flags", Zval::Long(flags & 65535));
        }
        Ok(it)
    }
}

/// `__w` of the object that owns the array goes from false to 0: as false as before for a write, but an unset tells
/// [`Vm::ho_spl_gone`]. Back to false when no iterator is left on it.
fn mark(owner: &Obj, walked: bool) {
    let mut b = owner.borrow_mut();
    for n in [AI[2], AO[2]] {
        if let Some(w) = b.props.get_mut(n) {
            match w {
                Zval::Bool(false) if walked => *w = Zval::Long(0),
                Zval::Long(0) if !walked => *w = Zval::Bool(false),
                _ => {}
            }
        }
    }
}
