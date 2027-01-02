//! PHP object instances (step 19, OOP).
//!
//! A PHP object has **handle (reference) semantics**: the value is
//! `Zval::Object(Rc<RefCell<Object>>)`, so assigning an object (`$q = $p`) shares
//! the `Rc` and a mutation through any handle is visible through all the others.
//! This deliberately contrasts with arrays, which are copy-on-write value types
//! (`Rc<PhpArray>` + `Rc::make_mut`). The interior `RefCell` is what lets the
//! evaluator mutate a shared instance in place without cloning it (D-19.1).

use std::rc::Rc;

use crate::{PhpStr, ZStr, Zval};

/// One object instance. `class_id` indexes the program's class table for method
/// resolution / `instanceof` (evaluator side); `class_name` is carried in the
/// value itself so `var_dump` and error messages can render it without the class
/// table (mirrors how `Closure` carries its `ClosureInfo`, D-19.2).
#[derive(Debug)]
pub struct Object {
    pub class_id: u32,
    pub class_name: ZStr,
    /// Declared and dynamic properties, in insertion order.
    pub props: Props,
    /// Object handle (`#N` in `var_dump`), assigned monotonically at creation.
    pub id: u32,
    /// Per-class render metadata (declared-property visibility) so `var_dump` /
    /// `print_r` can annotate `:protected` / `:"C":private` without the class
    /// table (step 19-7, D-19.20). Shared (`Rc`) by all instances of a class.
    pub info: Rc<ObjectInfo>,
    /// Rare per-instance bookkeeping (readonly-init set, clone-write grants,
    /// typed-unset set) cold-boxed behind one pointer (WP-52 Fase 1.3,
    /// pattern WP-32 `FrameExt`): the three `Vec` headers cost 72B on every
    /// object while virtually none uses them; `None` for the common object.
    /// (`Props::dyn_entries` is deliberately NOT boxed: it is stdClass's
    /// property storage — a hot path, not a rare feature.)
    pub rare: Option<Box<ObjRare>>,
    /// Lazy-object marker (PHP 8.4): `Some` while the object is a lazy
    /// ghost/proxy. A **ghost** clears this to `None` on initialization (it
    /// becomes an ordinary object). A **proxy** keeps `Some(Proxy)` for life —
    /// once initialized it forwards property access to the real instance held in
    /// [`Self::proxy_instance`]. The pending initializer/factory closure lives in
    /// a VM-side table keyed by object id. Drives `var_dump`'s "lazy ghost"/"lazy
    /// proxy" rendering and the access-time init trigger.
    pub lazy: Option<LazyKind>,
    /// The real instance a **lazy proxy** forwards to, set when the proxy is
    /// initialized (its factory returns this object). `None` for every non-proxy
    /// object and for an uninitialized proxy. A proxy with this `Some` is the
    /// "initialized" state: property reads/writes redirect here and `var_dump`
    /// renders a single synthetic `["instance"]` slot.
    pub proxy_instance: Option<Box<Zval>>,
    /// Possible-roots-buffer bookkeeping carried in the object itself (WP-40):
    /// the VM's GC candidate buffer holds one strong clone per noted object,
    /// and the object records its own slot index here. Dedup (`buffered()`) is
    /// a `Cell` read and mid-buffer removal is O(1), replacing the id-keyed
    /// side HashMap the buffer used to probe on every note/demote.
    pub gc: GcMark,
}

/// The rarely-populated per-instance sets of [`Object`], allocated on first
/// use (WP-52 cold-box, see [`Object::rare`]).
#[derive(Debug, Default, Clone)]
pub struct ObjRare {
    /// Names of `readonly` properties that have been **initialised** on this
    /// instance (readonly enforcement). A readonly property is write-once: the
    /// first in-scope write records its name here; any later write fatals with
    /// "Cannot modify readonly property", and a read before initialisation
    /// fatals with "must not be accessed before initialization".
    pub readonly_init: Vec<Box<[u8]>>,
    /// Readonly properties that may be **re-initialised once** right now (PHP
    /// 8.3 readonly-clone amendment): populated by the `clone` operator before
    /// it runs `__clone`, one entry per readonly property, and revoked when
    /// that `__clone` frame returns. A write consumes the matching entry; a
    /// manual `__clone()` call leaves this empty, so a readonly write there
    /// still fatals.
    pub readonly_clone_writable: Vec<Box<[u8]>>,
    /// Declared TYPED properties explicitly `unset()` on this instance. Zend
    /// keeps the slot UNDEF but clears its IS_PROP_UNINIT flag: the property
    /// still renders `uninitialized` (var_dump/reflection), but a read now
    /// dispatches `__get` (never-initialized reads keep the before-init
    /// fatal instead — symfony Constraint's lazy-groups idiom). Meaningful
    /// only while the slot holds `Undef`; a re-assignment makes it moot.
    pub typed_unset: Vec<Box<[u8]>>,
}

/// GC candidate-buffer marks (WP-40, see [`Object::gc`]): `pos` is the
/// object's slot in the VM's possible-roots buffer (`u32::MAX` = not
/// buffered); `flags` carries per-object GC bits — BIRTH marks the buffer
/// entry as the VM's own creation-time seed (consumable by a parent's free
/// cascade, WP-28) rather than a holder's release note; DESTRUCTED mirrors
/// the VM's `destructed` id-set (which stays authoritative — the flag only
/// serves the per-note hot check); CYCLE_ROOT / LIGHT_DEMOTED mirror the
/// object's membership in the VM's `gc_cycle_roots` / `gc_light_demoted`
/// id-sets so the demote path can skip the redundant hash insert (95% of
/// 47.5M demotions per media run re-demote an id already buffered). `Cell`s:
/// the marks are flipped through shared borrows while the object graph is
/// being walked.
#[derive(Debug)]
pub struct GcMark {
    pos: std::cell::Cell<u32>,
    flags: std::cell::Cell<u8>,
    /// Cycle-classify in-node bookkeeping (WP-52) — see [`WalkMark`].
    pub walk: WalkMark,
}

/// Classify-walk in-node mark (WP-52): the node's slot in the walk-local
/// record table, valid only while `epoch` matches the walk's current epoch.
/// A stale mark — any other epoch, including the 0 every node is born
/// with — reads as "not discovered yet", so walks never reset marks
/// between calls. Replaces the per-arc hash lookups of the WP-51 fused
/// map with two `Cell` reads on the node itself. A COW/`Clone` copy is a
/// NEW node, never the walked one, so clones start with a fresh mark.
#[derive(Debug)]
pub struct WalkMark {
    epoch: std::cell::Cell<u32>,
    slot: std::cell::Cell<u32>,
}

impl WalkMark {
    pub fn new() -> WalkMark {
        WalkMark { epoch: std::cell::Cell::new(0), slot: std::cell::Cell::new(0) }
    }

    /// The walk-table slot recorded under `epoch`, if this node was already
    /// discovered by the walk currently using that epoch.
    #[inline]
    pub fn get(&self, epoch: u32) -> Option<u32> {
        (self.epoch.get() == epoch).then(|| self.slot.get())
    }

    #[inline]
    pub fn set(&self, epoch: u32, slot: u32) {
        self.epoch.set(epoch);
        self.slot.set(slot);
    }
}

impl Default for WalkMark {
    fn default() -> Self {
        Self::new()
    }
}

impl Clone for WalkMark {
    /// A copy is a new, undiscovered node: fresh mark, never the original's.
    fn clone(&self) -> Self {
        WalkMark::new()
    }
}

const GC_BIRTH: u8 = 1;
const GC_DESTRUCTED: u8 = 2;
const GC_CYCLE_ROOT: u8 = 4;
const GC_LIGHT_DEMOTED: u8 = 8;
const GC_CTOR_PENDING: u8 = 16;

impl GcMark {
    pub fn new() -> GcMark {
        GcMark {
            pos: std::cell::Cell::new(u32::MAX),
            flags: std::cell::Cell::new(0),
            walk: WalkMark::new(),
        }
    }

    #[inline]
    fn flag(&self, bit: u8) -> bool {
        self.flags.get() & bit != 0
    }

    #[inline]
    fn set_flag(&self, bit: u8, on: bool) {
        let f = self.flags.get();
        self.flags.set(if on { f | bit } else { f & !bit });
    }

    /// Whether the object currently has a buffer entry (live slot).
    pub fn buffered(&self) -> bool {
        self.pos.get() != u32::MAX
    }

    /// The buffer slot index, if buffered.
    pub fn pos(&self) -> Option<usize> {
        let p = self.pos.get();
        (p != u32::MAX).then_some(p as usize)
    }

    pub fn set_pos(&self, pos: usize) {
        debug_assert!(pos < u32::MAX as usize);
        self.pos.set(pos as u32);
    }

    /// Whether the buffer entry is a BIRTH seed (only meaningful while
    /// `buffered()`; cleared with the entry).
    pub fn birth(&self) -> bool {
        self.flag(GC_BIRTH)
    }

    pub fn set_birth(&self, birth: bool) {
        self.set_flag(GC_BIRTH, birth);
    }

    /// Mirror of the VM's `destructed` set (exact for live objects: every
    /// insert/remove site with the object in hand flips this too).
    pub fn destructed(&self) -> bool {
        self.flag(GC_DESTRUCTED)
    }

    pub fn set_destructed(&self, on: bool) {
        self.set_flag(GC_DESTRUCTED, on);
    }

    /// A `new` is still gathering this object's constructor arguments (set by `Op::DupNew`, cleared by `Op::PopNew`).
    #[inline]
    pub fn ctor_pending(&self) -> bool {
        self.flag(GC_CTOR_PENDING)
    }

    #[inline]
    pub fn set_ctor_pending(&self, on: bool) {
        self.set_flag(GC_CTOR_PENDING, on);
    }

    /// Mirror of membership in the VM's `gc_cycle_roots` set (for live
    /// objects), guarding the demote path's redundant insert.
    pub fn cycle_root(&self) -> bool {
        self.flag(GC_CYCLE_ROOT)
    }

    pub fn set_cycle_root(&self, on: bool) {
        self.set_flag(GC_CYCLE_ROOT, on);
    }

    /// Mirror of membership in the VM's `gc_light_demoted` set (for live
    /// objects), guarding the demote path's redundant insert.
    pub fn light_demoted(&self) -> bool {
        self.flag(GC_LIGHT_DEMOTED)
    }

    pub fn set_light_demoted(&self, on: bool) {
        self.set_flag(GC_LIGHT_DEMOTED, on);
    }

    /// Drop the buffer-entry marks (slot + BIRTH) — the object no longer has
    /// a buffer entry. The set-mirror bits are NOT touched: they track the
    /// id-sets, not the buffer.
    pub fn clear(&self) {
        self.pos.set(u32::MAX);
        self.set_flag(GC_BIRTH, false);
    }
}

impl Default for GcMark {
    fn default() -> Self {
        Self::new()
    }
}

/// Which kind of uninitialized lazy object this is (PHP 8.4): a *ghost*
/// (initializer populates it in place) or a *proxy* (factory returns the real
/// instance the proxy forwards to).
#[derive(Clone, Copy, Debug, PartialEq, Eq)]
pub enum LazyKind {
    Ghost,
    Proxy,
}

thread_local! {
    /// Freed object-handle ids, LIFO — Zend's `EG(objects_store).free_list_head`.
    /// [`Drop`] pushes here when an `Object`/`Closure`/`GenState` is released;
    /// the VM pops on allocation so `#N` handles are REUSED newest-first,
    /// exactly like `zend_objects_store_put`. Reset per program run.
    static FREED_OBJECT_IDS: std::cell::RefCell<(Vec<u32>, Vec<(u32, u32)>, Vec<u32>)> =
        const { std::cell::RefCell::new((Vec::new(), Vec::new(), Vec::new())) };
}

/// Push a released handle id (0 = synthetic carrier, never pushed). A handle chained to it
/// ([`free_object_id_after`]) is released right after.
pub fn free_object_id(id: u32) {
    if id != 0 {
        let chained = FREED_OBJECT_IDS.with(|f| {
            let mut f = f.borrow_mut();
            if !f.2.is_empty() && f.2.contains(&id) {
                return None; // held: its owner gives it back with `release_held_object_id`
            }
            f.0.push(id);
            if f.1.is_empty() {
                return None;
            }
            let at = f.1.iter().position(|(owner, _)| *owner == id)?;
            Some(f.1.swap_remove(at).1)
        });
        if let Some(next) = chained {
            free_object_id(next);
        }
    }
}

/// Release the handle `id` right after the object `owner` gives back its own: Zend's internal iterator holds the
/// object it walks, so its handle goes back to the free list after the object's.
pub fn free_object_id_after(owner: u32, id: u32) {
    if id != 0 {
        FREED_OBJECT_IDS.with(|f| f.borrow_mut().1.push((owner, id)));
    }
}

/// Hold the handle `id` past the drop of its object: a generator's handle goes back to the free list after what its
/// suspended frame held (Zend frees the frame inside the generator's `free_obj`, the handle after it).
pub fn hold_object_id(id: u32) {
    FREED_OBJECT_IDS.with(|f| {
        let mut f = f.borrow_mut();
        if id != 0 && !f.2.contains(&id) {
            f.2.push(id);
        }
    });
}

/// End the hold of `id`; `dead`: its object is gone, the handle is released now.
pub fn release_held_object_id(id: u32, dead: bool) {
    let held = FREED_OBJECT_IDS.with(|f| {
        let mut f = f.borrow_mut();
        let n = f.2.len();
        f.2.retain(|h| *h != id);
        f.2.len() != n
    });
    if held && dead {
        free_object_id(id);
    }
}

/// Pop the most recently freed handle id (Zend reuses newest-first).
pub fn take_freed_object_id() -> Option<u32> {
    FREED_OBJECT_IDS.with(|f| f.borrow_mut().0.pop())
}

/// [`take_freed_object_id`], after releasing the chained handles whose owner outlived its walk: those the walk
/// was not the last holder of. `dying(owner)` keeps the handle of an object whose destructor is running.
pub fn take_freed_object_id_with(dying: impl Fn(u32) -> bool) -> Option<u32> {
    FREED_OBJECT_IDS.with(|f| {
        let mut f = f.borrow_mut();
        if !f.1.is_empty() {
            let (freed, chained, _) = &mut *f;
            chained.retain(|&(owner, id)| {
                let keep = dying(owner);
                if !keep {
                    freed.push(id);
                }
                keep
            });
        }
        f.0.pop()
    })
}

/// Clear the freed-id list (a new program run starts a fresh handle space).
pub fn reset_freed_object_ids() {
    FREED_OBJECT_IDS.with(|f| {
        let mut f = f.borrow_mut();
        f.0.clear();
        f.1.clear();
        f.2.clear();
    });
}

/// Payloads whose teardown may recurse through further objects — an object's
/// property table, a closure's captured environment, a bound `$this`. Routed
/// through [`drop_bounded`] so an arbitrarily deep ownership chain (a 500k
/// `->next` list, WP-25) unwinds with a bounded native stack: the oracle frees
/// such chains fine (mid-script and at shutdown), recursive field drop
/// overflowed at ~45k and killed the whole process with SIGSEGV.
#[allow(dead_code)] // the payloads exist solely to be *dropped*, never read
pub(crate) enum DeepDrop {
    Props(Props),
    Captures(Vec<(u32, Zval)>),
    Val(Zval),
}

/// Strict postorder (children's handles freed before the parent's — Zend's
/// LIFO id reuse, WP-24) is preserved up to this many nested levels; deeper
/// tails are deferred to [`DROP_QUEUE`] and unwound iteratively, trading exact
/// id-reuse order — unobservable at that depth — for a bounded stack. Kept
/// small enough that debug builds (larger frames, 2 MiB test-thread stacks)
/// stay safe too.
const DROP_DEPTH_LIMIT: u32 = 512;

thread_local! {
    /// Nesting depth of [`drop_bounded`] teardowns currently on the stack.
    static DROP_DEPTH: std::cell::Cell<u32> = const { std::cell::Cell::new(0) };
    /// Payloads deferred past [`DROP_DEPTH_LIMIT`], drained by the outermost
    /// [`drop_bounded`] call (the trampoline).
    static DROP_QUEUE: std::cell::RefCell<Vec<DeepDrop>> =
        const { std::cell::RefCell::new(Vec::new()) };
}

/// Drop `payload` with recursion depth bounded to [`DROP_DEPTH_LIMIT`]:
/// deeper tails are queued and unwound iteratively by the outermost call.
/// While draining, depth is held at 1 so nested calls never re-enter the
/// drain loop themselves.
pub(crate) fn drop_bounded(payload: DeepDrop) {
    let depth = DROP_DEPTH.with(|d| d.get());
    if depth >= DROP_DEPTH_LIMIT {
        DROP_QUEUE.with(|q| q.borrow_mut().push(payload));
        return;
    }
    DROP_DEPTH.with(|d| d.set(depth + 1));
    drop(payload);
    DROP_DEPTH.with(|d| d.set(depth));
    if depth == 0 {
        loop {
            let Some(next) = DROP_QUEUE.with(|q| q.borrow_mut().pop()) else { break };
            DROP_DEPTH.with(|d| d.set(1));
            drop(next);
            DROP_DEPTH.with(|d| d.set(0));
        }
    }
}

/// Fase 0 byte-census (census builds only): OBJ channel is death-accounted;
/// bytes are computed BEFORE the props are taken for bounded drop.
#[cfg(feature = "mem-census")]
impl Object {
    pub(crate) fn census_bytes(&self) -> usize {
        std::mem::size_of::<Object>()
            + crate::memcensus::OBJ_OVERHEAD
            + self.props.slots.capacity() * std::mem::size_of::<Option<Zval>>()
            + self.props.dyn_entries.capacity()
                * std::mem::size_of::<(Box<[u8]>, Zval)>()
            + self.rare.as_deref().map_or(0, |r| {
                std::mem::size_of::<ObjRare>()
                    + (r.readonly_init.capacity()
                        + r.readonly_clone_writable.capacity()
                        + r.typed_unset.capacity())
                        * std::mem::size_of::<Box<[u8]>>()
            })
    }

    /// Root-walk support: clones of every child value (declared slots,
    /// dynamic entries, proxy) so the walker can recurse without holding
    /// this object's RefCell borrow.
    pub(crate) fn census_children_cloned(&self) -> Vec<Zval> {
        let mut out: Vec<Zval> = self.props.slots.iter().flatten().cloned().collect();
        out.extend(self.props.dyn_entries.iter().map(|(_, v)| v.clone()));
        if let Some(p) = &self.proxy_instance {
            out.push((**p).clone());
        }
        out
    }
}

impl Drop for Object {
    fn drop(&mut self) {
        // WP-58 Ob.2: the fixed header part allocated at the id choke
        // (`Vm::next_id`) comes back here; the props part is freed by
        // `Props::drop` itself (wherever the taken table ends up dropping).
        #[cfg(feature = "mem-census")]
        if self.id != 0 {
            crate::memcensus::free(crate::memcensus::CH_OBJ, crate::memcensus::obj_fixed());
        }
        // Zend's teardown (zend_objects_store_del) runs free_obj — releasing
        // the properties, so any exclusively-held descendant returns its
        // handle FIRST — and only then links the object's own handle into the
        // free list. LIFO reuse therefore hands back the PARENT's id before a
        // child's (tidy 010's var_dump ids). Rust's default field-drop order
        // would push self.id first; dropping the value-bearing fields
        // explicitly restores the postorder (exact up to DROP_DEPTH_LIMIT).
        drop_bounded(DeepDrop::Props(std::mem::take(&mut self.props)));
        if let Some(p) = self.proxy_instance.take() {
            drop_bounded(DeepDrop::Val(*p));
        }
        free_object_id(self.id);
    }
}

impl Object {
    /// A field-by-field copy carrying the given handle id. `Object` is
    /// deliberately NOT `Clone`: an implicit copy would carry the source's id,
    /// and its eventual drop would push a LIVE id onto the freed-id list
    /// (handle reuse, see [`crate::free_object_id`]). Pass `0` for a synthetic
    /// carrier that must never release a handle.
    pub fn copy_with_id(&self, id: u32) -> Object {
        Object {
            class_id: self.class_id,
            class_name: self.class_name.clone(),
            props: self.props.clone(),
            id,
            info: Rc::clone(&self.info),
            rare: self.rare.clone(),
            lazy: self.lazy,
            proxy_instance: self.proxy_instance.clone(),
            // A fresh copy has no buffer entry of its own.
            gc: GcMark::new(),
        }
    }

    /// The lazily-created rare-feature box (allocates on first use — only
    /// callers about to RECORD something should use this; predicates read
    /// through `rare` without allocating).
    #[inline]
    pub fn rare_mut(&mut self) -> &mut ObjRare {
        self.rare.get_or_insert_with(Default::default)
    }

    /// Whether typed property `name` was explicitly `unset()` (see field doc).
    pub fn is_typed_unset(&self, name: &[u8]) -> bool {
        self.rare
            .as_deref()
            .is_some_and(|r| r.typed_unset.iter().any(|n| n.as_ref() == name))
    }

    /// Record that typed property `name` was explicitly `unset()` (idempotent).
    pub fn mark_typed_unset(&mut self, name: &[u8]) {
        if !self.is_typed_unset(name) {
            self.rare_mut().typed_unset.push(name.into());
        }
    }

    /// Whether readonly property `name` has been initialised on this instance.
    pub fn is_readonly_init(&self, name: &[u8]) -> bool {
        self.rare
            .as_deref()
            .is_some_and(|r| r.readonly_init.iter().any(|n| n.as_ref() == name))
    }

    /// Record that readonly property `name` has now been initialised (idempotent).
    pub fn mark_readonly_init(&mut self, name: &[u8]) {
        if !self.is_readonly_init(name) {
            self.rare_mut().readonly_init.push(name.into());
        }
    }

    /// Drop `name` from the initialised set (an `unset` during `__clone`, which
    /// returns a readonly property to the uninitialised state).
    pub fn clear_readonly_init(&mut self, name: &[u8]) {
        if let Some(r) = self.rare.as_deref_mut() {
            r.readonly_init.retain(|n| n.as_ref() != name);
        }
    }

    /// The readonly-initialised name set (empty slice when never used).
    pub fn readonly_init_slice(&self) -> &[Box<[u8]>] {
        self.rare.as_deref().map_or(&[], |r| &r.readonly_init)
    }

    /// Replace the readonly-initialised set (lazy-object rollback path).
    /// An empty list on a rare-less object stays allocation-free.
    pub fn set_readonly_init(&mut self, list: Vec<Box<[u8]>>) {
        match self.rare.as_deref_mut() {
            Some(r) => r.readonly_init = list,
            None if list.is_empty() => {}
            None => self.rare_mut().readonly_init = list,
        }
    }

    /// Whether readonly property `name` may be (re-)initialised once right now —
    /// i.e. `clone` granted a write permission still pending consumption.
    pub fn readonly_clone_writable(&self, name: &[u8]) -> bool {
        self.rare
            .as_deref()
            .is_some_and(|r| r.readonly_clone_writable.iter().any(|n| n.as_ref() == name))
    }

    /// Consume the clone-write permission for `name` (a no-op if absent).
    pub fn consume_clone_writable(&mut self, name: &[u8]) {
        if let Some(r) = self.rare.as_deref_mut() {
            r.readonly_clone_writable.retain(|n| n.as_ref() != name);
        }
    }

    /// Grant/replace the clone-write set (the `clone` operator's entry grant).
    /// An empty grant on a rare-less object stays allocation-free.
    pub fn set_readonly_clone_writable(&mut self, list: Vec<Box<[u8]>>) {
        match self.rare.as_deref_mut() {
            Some(r) => r.readonly_clone_writable = list,
            None if list.is_empty() => {}
            None => self.rare_mut().readonly_clone_writable = list,
        }
    }

    /// Revoke every clone-write grant (a `clone`-driven `__clone` returning).
    pub fn clear_readonly_clone_writable(&mut self) {
        if let Some(r) = self.rare.as_deref_mut() {
            r.readonly_clone_writable.clear();
        }
    }
}

/// Split a stored property key into its display name and visibility. A `private`
/// property is stored under a *mangled* key `\0Class\0prop` (the declaring class
/// embedded), so this returns (`prop`, `Private(Class)`); a `\0*\0prop` key is
/// `Protected`. Any other key is a plain name whose visibility comes from the
/// class's [`ObjectInfo`] (`Public` for a dynamic / undeclared property). Used by
/// every consumer that iterates an object's stored slots for display
/// (`var_dump`/`print_r`/`var_export`/`json_encode`/`serialize`) or scope views.
/// Opaque internal handle classes (PHP 8 resource-object wrappers, e.g.
/// `GdImage`): no visible properties or methods, not instantiable, cloneable
/// or serializable. Shared by the VM (clone/serialize/var_dump/Reflection)
/// and the pure builtins (var_export/print_r/json) so the prelude's hidden
/// handle prop stays invisible everywhere.
pub fn is_opaque_handle_class(name: &[u8]) -> bool {
    name.eq_ignore_ascii_case(b"gdimage") || name.eq_ignore_ascii_case(b"finfo")}

/// (S-195 lot 56) A class whose stored slots are the engine's own and show nowhere: the opaque handles, and `Fiber`
/// (the prelude keeps its callable in a property; Zend's fiber has none, cannot be cloned nor serialized). Unlike an
/// opaque handle it keeps its methods and can be instantiated.
pub fn hides_props(name: &[u8]) -> bool {
    is_opaque_handle_class(name) || name.eq_ignore_ascii_case(b"fiber")
}

pub fn unmangle_prop_key<'a>(key: &'a [u8], info: &ObjectInfo) -> (&'a [u8], PropVis) {
    if let Some(rest) = key.strip_prefix(b"\0") {
        if let Some(sep) = rest.iter().position(|&b| b == 0) {
            let class = &rest[..sep];
            let prop = &rest[sep + 1..];
            // (an anonymous class carries a NUL inside its own name: the property follows the second one, as Zend unmangles)
            let prop = prop.iter().position(|&b| b == 0).map_or(prop, |s| &prop[s + 1..]);
            if class == b"*" {
                return (prop, PropVis::Protected);
            }
            return (prop, PropVis::Private(PhpStr::new(class.to_vec())));
        }
    }
    (key, info.vis_of(key))
}

/// Build the *mangled* storage key of a private property: `\0Class\0prop`
/// (Zend's zend_mangle_property_name), the key its slot lives under in
/// [`Props`] so a parent's private and a subclass's same-name redeclaration
/// coexist. The inverse of [`unmangle_prop_key`].
pub fn mangle_prop_key(class: &[u8], prop: &[u8]) -> Vec<u8> {
    let mut k = Vec::with_capacity(class.len() + prop.len() + 2);
    k.push(0);
    k.extend_from_slice(class);
    k.push(0);
    k.extend_from_slice(prop);
    k
}

/// The display name of a stored property key: the `prop` part of a mangled
/// `\0Class\0prop` / `\0*\0prop`, the key itself when plain. For diagnostics
/// that must never leak NUL-mangled storage keys.
pub fn prop_display_name(key: &[u8]) -> &[u8] {
    if let Some(rest) = key.strip_prefix(b"\0") {
        if let Some(sep) = rest.iter().position(|&b| b == 0) {
            return &rest[sep + 1..];
        }
    }
    key
}

/// Visibility of a declared property as rendered by `var_dump` / `print_r`
/// (step 19-7). A dynamic (undeclared) property is treated as `Public`.
#[derive(Debug, Clone, PartialEq)]
pub enum PropVis {
    Public,
    Protected,
    /// `private`, carrying the *declaring* class name (var_dump prints it).
    Private(ZStr),
}

/// Per-class property-visibility table for object dumping (step 19-7, D-19.20).
#[derive(Debug, Default, PartialEq)]
pub struct ObjectInfo {
    /// Declared property name → visibility, in declaration order. Dynamic
    /// properties are absent and default to `Public`.
    entries: Vec<(Box<[u8]>, PropVis)>,
    /// Declared property name → its type as displayed (`int`, `?Foo`, …), for the
    /// typed properties that have one. Used by `var_dump`/`print_r` to render an
    /// uninitialized typed property as `uninitialized(type)`. Empty when the class
    /// has no typed properties.
    types: Vec<(Box<[u8]>, Box<[u8]>)>,
    /// `true` when this instance is an enum case singleton, so `var_dump` /
    /// `print_r` render it as `enum(Name::Case)` rather than `object(...)`
    /// (step 23, D-23.5).
    pub is_enum_case: bool,
    /// `true` on the synthetic carrier built for an object's `__serialize()`
    /// payload: its "property" keys are actually array keys, so a canonical
    /// integer key serializes as `i:N` (array semantics) rather than `s:…`.
    pub opaque_array_keys: bool,
}

impl ObjectInfo {
    pub fn from_entries(entries: Vec<(Box<[u8]>, PropVis)>) -> Self {
        ObjectInfo { entries, types: Vec::new(), is_enum_case: false, opaque_array_keys: false }
    }

    /// Like [`Self::from_entries`] but carrying the declared property type displays
    /// (for uninitialized-property rendering).
    pub fn from_entries_typed(
        entries: Vec<(Box<[u8]>, PropVis)>,
        types: Vec<(Box<[u8]>, Box<[u8]>)>,
    ) -> Self {
        ObjectInfo { entries, types, is_enum_case: false, opaque_array_keys: false }
    }

    /// `ObjectInfo` for an enum case singleton (step 23, D-23.5). The synthetic
    /// `name`/`value` properties are public.
    pub fn enum_case(entries: Vec<(Box<[u8]>, PropVis)>) -> Self {
        ObjectInfo { entries, types: Vec::new(), is_enum_case: true, opaque_array_keys: false }
    }

    /// `ObjectInfo` for the synthetic carrier of an object's `__serialize()`
    /// payload, whose keys serialize with array (not property) semantics.
    pub fn opaque() -> Self {
        ObjectInfo {
            entries: Vec::new(),
            types: Vec::new(),
            is_enum_case: false,
            opaque_array_keys: true,
        }
    }

    /// The visibility of property `name`, defaulting to `Public` for a dynamic
    /// (undeclared) property.
    pub fn vis_of(&self, name: &[u8]) -> PropVis {
        self.entries
            .iter()
            .find(|(k, _)| k.as_ref() == name)
            .map(|(_, v)| v.clone())
            .unwrap_or(PropVis::Public)
    }

    /// The displayed type of declared property `name` (`int`, `?Foo`), if it is a
    /// typed property — used to render `uninitialized(type)`.
    pub fn type_of(&self, name: &[u8]) -> Option<&[u8]> {
        self.types.iter().find(|(k, _)| k.as_ref() == name).map(|(_, t)| t.as_ref())
    }
}

/// The per-class declared-property layout: the storage keys of every declared
/// property in DECLARATION order (parent first, then own — exactly
/// `CompiledClass::prop_defaults`' key sequence), with their FxHashes
/// precomputed once per class. Shared `Rc` by every instance: a [`Props`]
/// table stores only the VALUES (one 16-byte slot per declared property),
/// like Zend's `zend_object.properties_table` against the class's
/// `properties_info` — WP-26 measured ~800B/instance of duplicated key bytes
/// plus 400B of fat pointers on a 25-property object under the old
/// per-instance `Vec<(Box<[u8]>, Zval)>`.
#[derive(Debug, Default, PartialEq, Clone)]
pub struct PropsLayout {
    keys: Vec<Box<[u8]>>,
    /// FxHash of each key, parallel to `keys`. Built once per class, so
    /// lookups on large layouts compare hashes first without any
    /// per-instance state.
    hashes: Vec<u64>,
    /// (lot 99) The layout of ONE object whose table was sorted through an ArrayObject ([`Props::reorder`]): every
    /// declared slot with its raw position, by position; the other positions are the dynamic entries, in their order.
    /// `None` in the layout of a class. The slots themselves never move.
    order: Option<Box<[(u32, u32)]>>,
}

impl PropsLayout {
    pub fn new(keys: Vec<Box<[u8]>>) -> Self {
        let hashes = keys.iter().map(|k| prop_key_hash(k)).collect();
        PropsLayout { keys, hashes, order: None }
    }

    /// The slot index of storage key `name`, if it is a declared property.
    #[inline]
    fn slot_of(&self, name: &[u8]) -> Option<usize> {
        if self.keys.len() < HASH_SCAN_MIN {
            return self.keys.iter().position(|k| k.as_ref() == name);
        }
        let h = prop_key_hash(name);
        self.hashes
            .iter()
            .enumerate()
            .find_map(|(i, &eh)| (eh == h && self.keys[i].as_ref() == name).then_some(i))
    }

    /// The slot index of storage key `key`, for COMPILE-TIME use: the class
    /// compiler stamps it into `PropInfo.slot` once, so the runtime can reach
    /// the slot without re-hashing the name (WP-29 slot-index fast path).
    pub fn slot_of_key(&self, key: &[u8]) -> Option<u32> {
        self.slot_of(key).map(|i| i as u32)
    }

    pub fn keys(&self) -> impl Iterator<Item = &[u8]> {
        self.keys.iter().map(|k| k.as_ref())
    }

    /// The storage key of declared slot `i` (S-194 P4: a slot-indexed cache hit that needs the key).
    #[inline]
    pub fn key_at(&self, i: u32) -> Option<&[u8]> {
        self.keys.get(i as usize).map(|k| k.as_ref())
    }

    pub fn len(&self) -> usize {
        self.keys.len()
    }

    pub fn is_empty(&self) -> bool {
        self.keys.is_empty()
    }
}

thread_local! {
    /// The shared empty layout for objects with no declared properties
    /// (stdClass, enum-case carriers, `(object)` casts): `Props::new()` must
    /// stay allocation-free like the old empty-Vec representation.
    static EMPTY_LAYOUT: Rc<PropsLayout> = Rc::new(PropsLayout::default());
}

/// A slot-based property table (Zend `properties_table` semantics):
/// declared properties live in `slots`, aligned index-for-index with the
/// class's shared [`PropsLayout`]; dynamic properties follow in assignment
/// order. Iteration yields declared (declaration order, skipping absent
/// slots) then dynamic — so an `unset()` declared property that is
/// re-assigned reappears at its DECLARATION position, matching Zend's fixed
/// property offsets (the old insertion-ordered table re-appended it, which
/// diverged in serialize/json_encode/var_dump order).
///
/// Slot states: `None` = absent (never seeded, or `unset()`); `Some(Undef)`
/// = present-but-uninitialized (a typed property without default — rendered
/// `uninitialized(T)`, still iterated like the old explicit `Undef` entry).
#[derive(Debug)]
pub struct Props {
    layout: Rc<PropsLayout>,
    slots: Vec<Option<Zval>>,
    /// Live (`Some`) slot count, so `len()` stays O(1).
    live: u32,
    /// Dynamic (undeclared) properties, in assignment order.
    dyn_entries: Vec<(Box<[u8]>, Zval)>,
    /// WP-58 Ob.2 (census builds only): bytes currently credited to the
    /// LIVE obj counter for THIS property table — the same
    /// accounted+sync+Drop discipline as `PhpArray::accounted` (WP-57).
    /// The obj channel's live figure = Σ(props tables) + the fixed header
    /// part allocated per real object at the id choke (`Vm::next_id`);
    /// `ObjRare` and `proxy_instance` stay WALK-only (documented exclusion:
    /// their mutation sites are pub-field writes without a funnel).
    #[cfg(feature = "mem-census")]
    accounted: std::cell::Cell<usize>,
}

impl Default for Props {
    fn default() -> Self {
        let new = Props {
            layout: EMPTY_LAYOUT.with(Rc::clone),
            slots: Vec::new(),
            live: 0,
            dyn_entries: Vec::new(),
            #[cfg(feature = "mem-census")]
            accounted: std::cell::Cell::new(0),
        };
        #[cfg(feature = "mem-census")]
        new.census_sync_props();
        new
    }
}

impl Clone for Props {
    fn clone(&self) -> Self {
        let new = Props {
            layout: Rc::clone(&self.layout),
            slots: self.slots.clone(),
            live: self.live,
            dyn_entries: self.dyn_entries.clone(),
            // A copy starts with its own zero balance (never the source's).
            #[cfg(feature = "mem-census")]
            accounted: std::cell::Cell::new(0),
        };
        #[cfg(feature = "mem-census")]
        new.census_sync_props();
        new
    }
}

/// WP-58 Ob.2: the props part of the obj channel is live-accounted exactly
/// (the WP-56 verdict killed the death-avg estimator). Every construction
/// funnels through `Default`/`with_layout`/`Clone` (private fields), the
/// only capacity-changing mutators are the dyn-entry pushes in
/// [`Props::set`]/[`Props::replace`] (declared slots are sized once at
/// construction), and `Drop` returns exactly the accounted figure.
#[cfg(feature = "mem-census")]
impl Props {
    pub(crate) fn census_bytes_props(&self) -> usize {
        self.slots.capacity() * std::mem::size_of::<Option<Zval>>()
            + self.dyn_entries.capacity() * std::mem::size_of::<(Box<[u8]>, Zval)>()
    }

    #[inline]
    pub(crate) fn census_sync_props(&self) {
        let cb = self.census_bytes_props();
        // S-143: prima transizione 0→>0 = creazione del buffer props (evento
        // raw dell'allocatore attribuibile a obj; slots+dyn contati UNA volta,
        // banda dichiarata).
        if self.accounted.get() == 0 && cb > 0 {
            crate::memcensus::s143_propsbuf_note();
        }
        let delta = cb as i64 - self.accounted.get() as i64;
        if delta != 0 {
            crate::memcensus::adjust(crate::memcensus::CH_OBJ, delta);
            self.accounted.set(cb);
        }
    }
}

#[cfg(feature = "mem-census")]
impl Drop for Props {
    fn drop(&mut self) {
        crate::memcensus::adjust(
            crate::memcensus::CH_OBJ,
            -(self.accounted.get() as i64),
        );
    }
}

/// Below this many entries a plain byte scan beats hash-then-scan.
const HASH_SCAN_MIN: usize = 8;

#[inline]
fn prop_key_hash(name: &[u8]) -> u64 {
    use std::hash::Hasher;
    let mut h = rustc_hash::FxHasher::default();
    h.write(name);
    h.finish()
}

impl Props {
    pub fn new() -> Self {
        Props::default()
    }

    /// A table for an instance of the class whose declared-property layout is
    /// `layout`: every declared slot starts absent, ready to be seeded from
    /// `prop_defaults` (the layout's own key order).
    pub fn with_layout(layout: Rc<PropsLayout>) -> Self {
        let n = layout.keys.len();
        let new = Props {
            layout,
            slots: vec![None; n],
            live: 0,
            dyn_entries: Vec::new(),
            #[cfg(feature = "mem-census")]
            accounted: std::cell::Cell::new(0),
        };
        #[cfg(feature = "mem-census")]
        new.census_sync_props();
        new
    }

    /// Direct slot read (WP-29): the value of declared slot `i`, if live.
    /// `i` comes from `PropInfo.slot` (compile-time aligned with this
    /// table's layout) — no name hash, no dyn-entry scan. Bounds-checked so
    /// a layout-less table (stdClass `Props::new()`) safely answers `None`.
    #[inline]
    pub fn get_slot(&self, i: u32) -> Option<&Zval> {
        self.slots.get(i as usize)?.as_ref()
    }

    /// Mutable twin of [`Self::get_slot`].
    ///
    /// SLOT-INDEX INVARIANT (az. rev. S-132 #3): `None` here means BOTH
    /// "declared slot currently absent" and "index outside this table's
    /// layout" — unlike [`Self::replace_slot`], which hands the stale-index
    /// case back as `Err`. Callers that read `None` as "absent" (the L-LO1
    /// non-leaf lookup in `field_write_prop_step`) are correct only while a
    /// stamped `PropInfo.slot` index is used against a table built by
    /// [`Self::with_layout`] for the matching class. The one table that
    /// breaks the layout premise on purpose — the GC destroy-phase
    /// `Props::new()` swap — is confined to objects with no surviving
    /// PHP-visible handle (S-133 teardown gate: 7 vectors byte-identical
    /// with the oracle). A future Props constructor that breaks this
    /// alignment must keep the premise or move those callers to the name
    /// path; the debug assert at the L-LO1 site cross-checks slot presence
    /// against `contains(key0)` in debug builds.
    #[inline]
    pub fn get_slot_mut(&mut self, i: u32) -> Option<&mut Zval> {
        self.slots.get_mut(i as usize)?.as_mut()
    }

    /// Direct slot write (WP-29): store `value` in declared slot `i`,
    /// returning the displaced value ([`Self::replace`] semantics — the
    /// caller GC-notes it). An absent slot revives in place, exactly like
    /// the by-name path (declaration-position reuse). `Err(value)` hands the
    /// value back when `i` is outside this table's layout (a stale index
    /// against the wrong class) so the caller can fall back to the name path
    /// — the write must never be silently lost.
    #[inline]
    pub fn replace_slot(&mut self, i: u32, value: Zval) -> Result<Option<Zval>, Zval> {
        let Some(cell) = self.slots.get_mut(i as usize) else {
            return Err(value);
        };
        let old = cell.replace(value);
        if old.is_none() {
            self.live += 1;
        }
        Ok(old)
    }

    /// The current value of property `name`, if present.
    #[inline]
    pub fn get(&self, name: &[u8]) -> Option<&Zval> {
        if let Some(i) = self.layout.slot_of(name) {
            return self.slots[i].as_ref();
        }
        self.dyn_entries.iter().find(|(k, _)| k.as_ref() == name).map(|(_, v)| v)
    }

    /// A mutable handle to property `name`, if present.
    #[inline]
    pub fn get_mut(&mut self, name: &[u8]) -> Option<&mut Zval> {
        if let Some(i) = self.layout.slot_of(name) {
            return self.slots[i].as_mut();
        }
        self.dyn_entries
            .iter_mut()
            .find(|(k, _)| k.as_ref() == name)
            .map(|(_, v)| v)
    }

    #[inline]
    pub fn contains(&self, name: &[u8]) -> bool {
        if let Some(i) = self.layout.slot_of(name) {
            return self.slots[i].is_some();
        }
        self.dyn_entries.iter().any(|(k, _)| k.as_ref() == name)
    }

    /// Set property `name`: a declared property writes its slot (an absent
    /// one revives AT ITS DECLARATION POSITION, like Zend's fixed offsets);
    /// a dynamic one updates in place or appends at the end.
    #[inline]
    pub fn set(&mut self, name: &[u8], value: Zval) {
        #[cfg(feature = "mem-census")]
        self.census_sync_props();
        if let Some(i) = self.layout.slot_of(name) {
            if self.slots[i].is_none() {
                self.live += 1;
            }
            self.slots[i] = Some(value);
            return;
        }
        match self.dyn_entries.iter_mut().find(|(k, _)| k.as_ref() == name) {
            Some((_, slot)) => *slot = value,
            None => self.dyn_entries.push((name.into(), value)),
        }
    }

    /// Set property `name` (like [`Props::set`]), returning the value it
    /// displaced — or `None` when newly inserted. Used by the property write
    /// path to hand the dropped value to the GC's possible-roots tracking.
    #[inline]
    pub fn replace(&mut self, name: &[u8], value: Zval) -> Option<Zval> {
        #[cfg(feature = "mem-census")]
        self.census_sync_props();
        if let Some(i) = self.layout.slot_of(name) {
            let old = self.slots[i].replace(value);
            if old.is_none() {
                self.live += 1;
            }
            return old;
        }
        match self.dyn_entries.iter_mut().find(|(k, _)| k.as_ref() == name) {
            Some((_, slot)) => Some(std::mem::replace(slot, value)),
            None => {
                self.dyn_entries.push((name.into(), value));
                None
            }
        }
    }

    /// Remove property `name`; returns the displaced value if it was present
    /// (WP-46: an unset is a reference-drop site — the VM must `gc_note` what
    /// came out, exactly like an assignment's displaced value; silently
    /// dropping it starves the cycle collector of a possible root). A declared
    /// property's slot goes absent (its declaration position is kept for a
    /// possible re-assignment); a dynamic one is spliced out.
    pub fn remove(&mut self, name: &[u8]) -> Option<Zval> {
        if let Some(i) = self.layout.slot_of(name) {
            let v = self.slots[i].take();
            if v.is_some() {
                self.live -= 1;
            }
            return v;
        }
        if let Some(pos) = self.dyn_entries.iter().position(|(k, _)| k.as_ref() == name) {
            if self.layout.order.is_some() {
                self.close_gap(pos);
            }
            Some(self.dyn_entries.remove(pos).1)
        } else {
            None
        }
    }

    /// After this table has been `clone`d for an object `clone`, break the
    /// sharing of any property reference that no *live external* variable
    /// aliases (Zend `zend_objects_clone_members`: bug27268, bug68262).
    ///
    /// A property that became `IS_REFERENCE` only because of the object itself
    /// (e.g. a by-reference return of `$this->p`, then a rebind that leaves the
    /// object as the sole holder) must NOT be shared with the clone — otherwise
    /// a write through the clone's slot would leak back into the source. A
    /// reference genuinely shared with an outside variable stays shared.
    ///
    /// Detection: right after the shallow `clone`, the source and this clone
    /// both hold each shared cell, so a cell whose only two owners are those
    /// two tables has `strong_count == 2`. Give the clone its own independent
    /// reference containing a copy of the value; higher counts (a live `=&`
    /// alias, or an intra-object alias shared by several properties) are left
    /// untouched.
    pub fn separate_cloned_internal_refs(&mut self) {
        let values = self
            .slots
            .iter_mut()
            .filter_map(Option::as_mut)
            .chain(self.dyn_entries.iter_mut().map(|(_, v)| v));
        for v in values {
            if let Zval::Ref(cell) = v {
                if Rc::strong_count(cell) == 2 {
                    let inner = cell.borrow().clone();
                    *v = Zval::Ref(Rc::new(std::cell::RefCell::new(inner)));
                }
            }
        }
    }

    /// Iterate properties: declared first (declaration order, skipping absent
    /// slots), then dynamic in assignment order.
    /// (lot 99) After [`Self::reorder`]: in the order it gave.
    pub fn iter(&self) -> impl Iterator<Item = (&[u8], &Zval)> {
        if self.layout.order.is_some() {
            return PropsIter::Sorted((0..self.raw_len()).filter_map(|i| self.raw_at(i).and_then(|(k, v)| Some((k, v?)))));
        }
        PropsIter::Declared(
            self.slots
                .iter()
                .enumerate()
                .filter_map(|(i, s)| s.as_ref().map(|v| (self.layout.keys[i].as_ref(), v)))
                .chain(self.dyn_entries.iter().map(|(k, v)| (k.as_ref(), v))),
        )
    }

    /// (lot 99) Put the table in the order of `keys` (storage keys); an entry they do not name goes last. The declared
    /// slots stay where the compiled accesses find them: what changes is the order every walk of the table follows.
    pub fn reorder(&mut self, keys: &[Vec<u8>]) {
        let ranks: std::collections::HashMap<&[u8], usize> = keys.iter().enumerate().map(|(i, k)| (&k[..], i)).collect();
        let rank = |k: &[u8]| ranks.get(k).copied().unwrap_or(usize::MAX);
        self.dyn_entries.sort_by_key(|(k, _)| rank(k));
        let mut slots: Vec<(usize, u32)> = self.layout.keys.iter().enumerate().map(|(i, k)| (rank(k), i as u32)).collect();
        slots.sort();
        let order: Box<[(u32, u32)]> = slots
            .iter()
            .enumerate()
            .map(|(n, &(r, slot))| (slot, (n + self.dyn_entries.partition_point(|(k, _)| rank(k) < r)) as u32))
            .collect();
        if self.layout.order.is_some() || order.iter().enumerate().any(|(n, &(slot, pos))| slot as usize != n || pos as usize != n) {
            Rc::make_mut(&mut self.layout).order = Some(order);
        }
    }

    /// (lot 99) Whether the declared properties left their declaration order.
    pub fn reordered(&self) -> bool {
        self.layout.order.is_some()
    }

    /// (lot 99) The dynamic entry `gone` leaves a reordered table: the declared slots after it move up.
    #[cold]
    #[inline(never)]
    fn close_gap(&mut self, gone: usize) {
        if let Some(order) = &mut Rc::make_mut(&mut self.layout).order {
            for (n, (_, pos)) in order.iter_mut().enumerate() {
                if *pos as usize - n > gone {
                    *pos -= 1;
                }
            }
        }
    }

    pub fn len(&self) -> usize {
        self.live as usize + self.dyn_entries.len()
    }

    /// (lot 98) How many positions the table has, absent declared slots included: the range of [`Self::raw_at`].
    pub fn raw_len(&self) -> usize {
        self.slots.len() + self.dyn_entries.len()
    }

    /// (lot 98) The entry at raw position `i`: a declared slot keeps its position while absent (`None`), like the
    /// `INDIRECT` entry of Zend's property table.
    pub fn raw_at(&self, i: usize) -> Option<(&[u8], Option<&Zval>)> {
        if let Some(order) = &self.layout.order {
            return match order.binary_search_by_key(&(i as u32), |&(_, pos)| pos) {
                Ok(n) => Some((self.layout.keys[order[n].0 as usize].as_ref(), self.slots[order[n].0 as usize].as_ref())),
                Err(n) => self.dyn_entries.get(i - n).map(|(k, v)| (k.as_ref(), Some(v))),
            };
        }
        match self.slots.get(i) {
            Some(s) => Some((self.layout.keys[i].as_ref(), s.as_ref())),
            None => self.dyn_entries.get(i - self.slots.len()).map(|(k, v)| (k.as_ref(), Some(v))),
        }
    }

    pub fn is_empty(&self) -> bool {
        self.live == 0 && self.dyn_entries.is_empty()
    }
}

/// (lot 99) The two walks of [`Props::iter`].
enum PropsIter<A, B> {
    Declared(A),
    Sorted(B),
}

impl<T, A: Iterator<Item = T>, B: Iterator<Item = T>> Iterator for PropsIter<A, B> {
    type Item = T;
    #[inline]
    fn next(&mut self) -> Option<T> {
        match self {
            PropsIter::Declared(a) => a.next(),
            PropsIter::Sorted(b) => b.next(),
        }
    }
    #[inline]
    fn size_hint(&self) -> (usize, Option<usize>) {
        match self {
            PropsIter::Declared(a) => a.size_hint(),
            PropsIter::Sorted(b) => b.size_hint(),
        }
    }
    #[inline]
    fn fold<C, F: FnMut(C, T) -> C>(self, init: C, f: F) -> C {
        match self {
            PropsIter::Declared(a) => a.fold(init, f),
            PropsIter::Sorted(b) => b.fold(init, f),
        }
    }
}

#[cfg(test)]
mod tests {
    use super::*;
    use std::cell::RefCell;

    fn obj(id: u32, props: Props) -> Zval {
        Zval::Object(Rc::new(RefCell::new(Object {
            class_id: 0,
            class_name: PhpStr::from_str("N"),
            props,
            id,
            info: Rc::new(ObjectInfo::default()),
            rare: None,
            lazy: None,
            proxy_instance: None,
            gc: GcMark::new(),
        })))
    }

    fn chain(len: u32) -> Zval {
        let mut head = Zval::Null;
        for i in 0..len {
            let mut p = Props::new();
            p.set(b"next", std::mem::replace(&mut head, Zval::Null));
            head = obj(i + 1, p);
        }
        head
    }

    /// A 200k-deep `->next` chain must drop without blowing the native stack
    /// (WP-25: the oracle frees 1M-deep chains fine; the recursive field drop
    /// overflowed at ~45k and took the media suite down at shutdown).
    #[test]
    fn deep_object_chain_drop_is_stack_bounded() {
        reset_freed_object_ids();
        drop(chain(200_000));
        reset_freed_object_ids();
    }

    /// Below `DROP_DEPTH_LIMIT` the postorder is exact: children's handles are
    /// freed before the parent's, so LIFO reuse hands back the head's id first
    /// (Zend's zend_objects_store_del order, WP-24).
    #[test]
    fn shallow_chain_keeps_exact_postorder_id_reuse() {
        reset_freed_object_ids();
        drop(chain(3)); // ids 3 (head) -> 2 -> 1
        assert_eq!(take_freed_object_id(), Some(3));
        assert_eq!(take_freed_object_id(), Some(2));
        assert_eq!(take_freed_object_id(), Some(1));
        assert_eq!(take_freed_object_id(), None);
    }
}
