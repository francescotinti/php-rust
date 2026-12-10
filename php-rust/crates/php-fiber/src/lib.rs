//! php-fiber — a native stack per PHP Fiber.
//!
//! phpr's VM drives nested PHP code from native code (a generator resumed by `foreach`, the callback
//! of `array_map`/`usort`, a magic method, a destructor): a `Fiber::suspend()` reached from there has
//! native frames between itself and the fiber's entry, and only a real stack switch can park them —
//! which is what Zend does, with one C stack per fiber.
//!
//! This crate is the ONLY place of the workspace where that switch happens, and the only non-FFI
//! `unsafe` (RULEBOOK §0 "Unsafe policy", owner decision 2026-12-10). Its public API is safe:
//!
//! * [`Stack::new`] takes a plain `fn` entry and a `u64` argument (no captured borrows to outlive);
//! * [`Stack::resume`] lends the context (`&mut C`, the VM) to the fiber for as long as it runs;
//! * [`Suspender::suspend`] gives it back; called from anywhere but the innermost running fiber's
//!   own stack it panics instead of switching.
//!
//! What the type system cannot say, and the SAFETY comments below do: while a fiber is suspended,
//! its native frames still hold reborrows of the context lent by an earlier `resume`. They are never
//! used while the fiber is parked (nothing runs on that stack), every `resume` must lend the SAME
//! context again (checked), and both switches take `&mut C`, so each side reloads what it reads
//! from the context after a switch exactly as after any call that received the borrow.
//!
//! Generato con assistenza AI (Claude Fable 5.2).
#![deny(unsafe_op_in_unsafe_fn)]

use corosensei::stack::DefaultStack;
use corosensei::{Coroutine, CoroutineResult, Yielder};
use std::cell::{Cell, RefCell};
use std::marker::PhantomData;

/// Address space reserved for each fiber stack (committed lazily by the OS): the size of the main
/// thread's stack, so native nesting has inside a fiber the room it has outside.
pub const STACK_SIZE: usize = 8 << 20;

type Yield = Yielder<usize, ()>;
type Entry<C> = fn(&mut C, Suspender<C>, u64);

thread_local! {
    /// The fibers running on this thread, outermost first: the last one owns the current stack.
    static RUNNING: RefCell<Vec<u64>> = const { RefCell::new(Vec::new()) };
    static NEXT_ID: Cell<u64> = const { Cell::new(1) };
}

/// What a [`Stack::resume`] ended with.
#[derive(Debug, Clone, Copy, PartialEq, Eq)]
pub enum Status {
    /// The fiber called [`Suspender::suspend`]: its native frames are parked, resume it again.
    Suspended,
    /// The entry function returned: the stack is spent.
    Finished,
}

/// The handle a fiber suspends itself with. A copy may be kept anywhere (the VM keeps it beside
/// the fiber's state): using it off the fiber's own stack is refused, not undefined.
pub struct Suspender<C> {
    id: u64,
    yielder: *const Yield,
    _ctx: PhantomData<fn(&mut C)>,
}

impl<C> Clone for Suspender<C> {
    fn clone(&self) -> Self {
        *self
    }
}
impl<C> Copy for Suspender<C> {}

impl<C> Suspender<C> {
    /// Park this fiber's native stack and return to whoever resumed it; returns when it is resumed.
    ///
    /// # Panics
    /// When the innermost running fiber of this thread is not the one this handle belongs to
    /// (another stack, or the fiber already finished), or when the fiber is then resumed with a
    /// different context.
    pub fn suspend(self, ctx: &mut C) {
        let innermost = RUNNING.with(|r| r.borrow().last().copied());
        assert_eq!(innermost, Some(self.id), "php-fiber: suspend from a stack that is not this fiber's");
        let lent = ctx as *mut C as usize;
        // SAFETY: the check above proves the coroutine created with this id is the innermost one
        // running on this thread, so this code executes on its stack and the `Yielder` — which
        // lives in that coroutine's entry frame, below us — is alive. `RUNNING` is thread-local
        // and the handle is not `Send` (raw pointer), so no other thread can reach it.
        let back = unsafe { (*self.yielder).suspend(()) };
        assert_eq!(back, lent, "php-fiber: resumed with a different context");
    }
}

/// A fiber's native stack, with its entry function not yet started, parked, or finished.
pub struct Stack<C> {
    id: u64,
    co: Coroutine<usize, (), ()>,
    done: bool,
    _ctx: PhantomData<fn(&mut C)>,
}

/// Forgets what [`Stack::resume`] pushed on [`RUNNING`], whichever way the resume ends.
struct Leave(usize);
impl Drop for Leave {
    fn drop(&mut self) {
        RUNNING.with(|r| r.borrow_mut().truncate(self.0));
    }
}

impl<C> Stack<C> {
    /// A stack that will run `entry(ctx, suspender, arg)` at its first [`Self::resume`].
    pub fn new(entry: Entry<C>, arg: u64) -> std::io::Result<Self> {
        let id = NEXT_ID.with(|n| n.replace(n.get() + 1));
        // The coroutine's closure must be `'static` and `C` (the VM, with its module lifetime) is
        // not: the entry travels as an address and is called through a trampoline whose pointer
        // type does not name `C`.
        let entry_addr = entry as usize;
        let enter: unsafe fn(usize, usize, *const Yield, u64, u64) = enter::<C>;
        let stack = DefaultStack::new(STACK_SIZE)?;
        let co = Coroutine::with_stack(stack, move |yielder: &Yield, ctx: usize| {
            // SAFETY: `entry_addr` comes from an `Entry<C>` and `enter` is instantiated at the
            // same `C` two lines above; `ctx` is the context lent by `resume::<C>` (see there).
            unsafe { enter(entry_addr, ctx, yielder, id, arg) }
        });
        Ok(Stack { id, co, done: false, _ctx: PhantomData })
    }

    /// Whether the entry function has returned.
    pub fn finished(&self) -> bool {
        self.done
    }

    /// Run the fiber on its own stack — from its entry, or from where it last suspended — until
    /// it suspends or its entry returns. A panic raised on the fiber's stack continues here.
    ///
    /// # Panics
    /// When the stack is already finished.
    pub fn resume(&mut self, ctx: &mut C) -> Status {
        assert!(!self.done, "php-fiber: resume of a finished stack");
        let _leave = Leave(RUNNING.with(|r| {
            let mut r = r.borrow_mut();
            r.push(self.id);
            r.len() - 1
        }));
        // The context crosses as an address: `resume` keeps `ctx` borrowed, untouched, until the
        // fiber switches back, so the fiber is its only user meanwhile.
        match self.co.resume(ctx as *mut C as usize) {
            CoroutineResult::Yield(()) => Status::Suspended,
            CoroutineResult::Return(()) => {
                self.done = true;
                Status::Finished
            }
        }
    }
}

/// The first native frame of a fiber's stack.
///
/// # Safety
/// `entry` must be the address of an `Entry<C>` and `ctx` the address of a `C` exclusively lent
/// to this stack until it switches back (what [`Stack::new`] and [`Stack::resume`] pass).
unsafe fn enter<C>(entry: usize, ctx: usize, yielder: *const Yield, id: u64, arg: u64) {
    // SAFETY: by this function's contract the address is an `Entry<C>` (a plain `fn` pointer,
    // same size and validity as the `usize` it was cast to).
    let entry = unsafe { std::mem::transmute::<usize, Entry<C>>(entry) };
    // SAFETY: by this function's contract `ctx` points to a live `C` that the resumer does not
    // touch while this stack runs. After a suspend the reborrows derived from it sit unused in
    // parked frames; the next resume lends the same object again (`Suspender::suspend` checks the
    // address), so they name the object the resumer is, once more, not touching.
    let ctx = unsafe { &mut *(ctx as *mut C) };
    entry(ctx, Suspender { id, yielder, _ctx: PhantomData }, arg);
}

#[cfg(test)]
mod tests {
    use super::*;

    #[derive(Default)]
    struct Ctx {
        log: Vec<String>,
        handle: Option<Suspender<Ctx>>,
        inner: Option<Stack<Ctx>>,
    }

    fn deep(ctx: &mut Ctx, s: Suspender<Ctx>, n: u64) {
        // Native frames between the entry and the suspend: the case a frame-based fiber cannot park.
        if n == 0 {
            ctx.log.push("suspend".into());
            s.suspend(ctx);
            ctx.log.push("resumed".into());
        } else {
            deep(ctx, s, n - 1);
            ctx.log.push(format!("up{n}"));
        }
    }

    #[test]
    fn suspends_from_native_depth_and_resumes_there() {
        let mut ctx = Ctx::default();
        let mut st = Stack::new(deep, 2).unwrap();
        assert_eq!(st.resume(&mut ctx), Status::Suspended);
        ctx.log.push("main".into());
        assert_eq!(st.resume(&mut ctx), Status::Finished);
        assert!(st.finished());
        assert_eq!(ctx.log, ["suspend", "main", "resumed", "up1", "up2"]);
    }

    fn twice(ctx: &mut Ctx, s: Suspender<Ctx>, arg: u64) {
        for i in 0..arg {
            ctx.log.push(format!("leg{i}"));
            s.suspend(ctx);
        }
    }

    #[test]
    fn many_fibers_interleave() {
        let mut ctx = Ctx::default();
        let mut a = Stack::new(twice, 2).unwrap();
        let mut b = Stack::new(twice, 1).unwrap();
        assert_eq!(a.resume(&mut ctx), Status::Suspended);
        assert_eq!(b.resume(&mut ctx), Status::Suspended);
        assert_eq!(a.resume(&mut ctx), Status::Suspended);
        assert_eq!(b.resume(&mut ctx), Status::Finished);
        assert_eq!(a.resume(&mut ctx), Status::Finished);
        assert_eq!(ctx.log, ["leg0", "leg0", "leg1"]);
    }

    fn outer(ctx: &mut Ctx, s: Suspender<Ctx>, _: u64) {
        let mut inner = Stack::new(twice, 1).unwrap();
        assert_eq!(inner.resume(ctx), Status::Suspended); // the inner one returns HERE, on this stack
        ctx.log.push("outer".into());
        s.suspend(ctx);
        assert_eq!(inner.resume(ctx), Status::Finished);
        ctx.log.push("outer-end".into());
    }

    #[test]
    fn a_fiber_resumes_another_from_its_own_stack() {
        let mut ctx = Ctx::default();
        let mut st = Stack::new(outer, 0).unwrap();
        assert_eq!(st.resume(&mut ctx), Status::Suspended);
        ctx.log.push("main".into());
        assert_eq!(st.resume(&mut ctx), Status::Finished);
        assert_eq!(ctx.log, ["leg0", "outer", "main", "outer-end"]);
    }

    fn keeps_handle(ctx: &mut Ctx, s: Suspender<Ctx>, _: u64) {
        ctx.handle = Some(s);
        s.suspend(ctx);
    }

    #[test]
    #[should_panic(expected = "not this fiber's")]
    fn a_handle_used_off_its_stack_is_refused() {
        let mut ctx = Ctx::default();
        let mut st = Stack::new(keeps_handle, 0).unwrap();
        assert_eq!(st.resume(&mut ctx), Status::Suspended);
        let h = ctx.handle.take().unwrap();
        h.suspend(&mut ctx); // on the main stack: no switch, a panic
    }

    fn steals(ctx: &mut Ctx, _s: Suspender<Ctx>, _: u64) {
        let h = ctx.handle.unwrap();
        h.suspend(ctx); // the handle of ANOTHER (parked) fiber, used from this one's stack
    }

    #[test]
    #[should_panic(expected = "not this fiber's")]
    fn a_handle_used_from_another_fiber_is_refused() {
        let mut ctx = Ctx::default();
        let mut a = Stack::new(keeps_handle, 0).unwrap();
        assert_eq!(a.resume(&mut ctx), Status::Suspended);
        let mut b = Stack::new(steals, 0).unwrap();
        b.resume(&mut ctx);
    }

    fn panics(ctx: &mut Ctx, _s: Suspender<Ctx>, _: u64) {
        ctx.log.push("before".into());
        panic!("boom on the fiber stack");
    }

    #[test]
    fn a_panic_on_the_fiber_stack_reaches_the_resumer_and_the_bookkeeping_recovers() {
        let mut ctx = Ctx::default();
        let mut st = Stack::new(panics, 0).unwrap();
        let r = std::panic::catch_unwind(std::panic::AssertUnwindSafe(|| st.resume(&mut ctx)));
        assert!(r.is_err());
        assert_eq!(ctx.log, ["before"]);
        // RUNNING was unwound with the panic: a fresh fiber suspends normally.
        let mut ok = Stack::new(twice, 1).unwrap();
        assert_eq!(ok.resume(&mut ctx), Status::Suspended);
    }

    struct Noisy(std::rc::Rc<Cell<u32>>);
    impl Drop for Noisy {
        fn drop(&mut self) {
            self.0.set(self.0.get() + 1);
        }
    }
    thread_local! { static DROPS: std::rc::Rc<Cell<u32>> = std::rc::Rc::new(Cell::new(0)); }

    fn holds(ctx: &mut Ctx, s: Suspender<Ctx>, _: u64) {
        let _n = Noisy(DROPS.with(|d| d.clone()));
        s.suspend(ctx);
        unreachable!("never resumed");
    }

    #[test]
    fn dropping_a_parked_stack_unwinds_its_frames() {
        let mut ctx = Ctx::default();
        let mut st = Stack::new(holds, 0).unwrap();
        assert_eq!(st.resume(&mut ctx), Status::Suspended);
        assert_eq!(DROPS.with(|d| d.get()), 0);
        drop(st);
        assert_eq!(DROPS.with(|d| d.get()), 1);
    }

    fn nests(ctx: &mut Ctx, s: Suspender<Ctx>, depth: u64) {
        if depth > 0 {
            let mut inner = Stack::new(nests, depth - 1).unwrap();
            assert_eq!(inner.resume(ctx), Status::Suspended);
            ctx.inner = Some(inner);
        }
        ctx.log.push(format!("d{depth}"));
        s.suspend(ctx);
    }

    #[test]
    fn fibers_started_inside_fibers_park_independently() {
        let mut ctx = Ctx::default();
        let mut st = Stack::new(nests, 3).unwrap();
        assert_eq!(st.resume(&mut ctx), Status::Suspended);
        assert_eq!(ctx.log, ["d0", "d1", "d2", "d3"]);
        assert_eq!(st.resume(&mut ctx), Status::Finished);
    }
}
