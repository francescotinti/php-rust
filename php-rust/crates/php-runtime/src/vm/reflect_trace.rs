//! (lot 99) The hosts of ReflectionGenerator and ReflectionFiber: what a generator or a fiber is running, read on demand
//! from its frames, parked or live. A trace is the one `debug_backtrace()` builds: the parked frames stand in for the
//! call stack while it is collected.

use crate::bytecode::Op;
use crate::vm::{BtFrame, FiberStatus, Frame, GenState, GenStatus, PhpError, Vm, YieldFromState};
use php_types::{PhpArray, PhpStr, Zval};
use std::cell::RefCell;
use std::rc::Rc;

impl<'m> Vm<'m> {
    /// `__reflect_gen_info(gen) -> [line, file|false, this, function, closed, closure|null, class|null]`; with a second
    /// argument, `__reflect_gen_info(gen, options)`, the trace of `ReflectionGenerator::getTrace`.
    pub(in crate::vm) fn ho_reflect_gen_info(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(Zval::Generator(g)) = args.first().map(|v| v.deref_clone()) else { return Ok(Zval::Bool(false)) };
        if let Some(o) = args.get(1) {
            return self.gen_trace(&g, trace_options(o));
        }
        let b = g.borrow();
        let at = match self.generators.get(&b.id) {
            // (lot 80) before the first resume: the declaration line
            Some(f) if matches!(b.status, GenStatus::NotStarted) && f.func.line > 0 => Some((f.func.line, f)),
            Some(f) => Some((f.func.lines.get(f.ip).copied().unwrap_or(0), f)),
            None => self.frames.iter().rposition(|f| f.gen_id() == Some(b.id)).map(|i| (self.cur_line(i), &self.frames[i])),
        };
        // (The dump name carries the class: reflection wants the bare function name.)
        let name = &b.func_name;
        // A call of a closure object, `$o->m(...)()` too, is reflected as that closure.
        let held = matches!(b.held, Zval::Closure(_));
        let closure = name.iter().position(|&c| c == b'{').filter(|&i| name[i..].starts_with(b"{closure"));
        let method = if closure.is_none() { name.windows(2).rposition(|w| w == b"::") } else { None };
        let bare = closure.or(method.map(|i| i + 2)).unwrap_or(0);
        let mut out = PhpArray::new();
        let _ = out.append(Zval::Long(at.as_ref().map_or(0, |(line, _)| i64::from(*line))));
        let _ = out.append(at.as_ref().map_or(Zval::Bool(false), |(_, f)| Zval::Str(PhpStr::new(f.func.file.to_vec()))));
        let _ = out.append(at.and_then(|(_, f)| f.this.clone()).unwrap_or(Zval::Null));
        let _ = out.append(Zval::Str(PhpStr::new(name[bare..].to_vec())));
        let _ = out.append(Zval::Bool(matches!(b.status, GenStatus::Done)));
        let _ = out.append(if held { b.held.clone() } else { Zval::Null });
        let _ = out.append(method.filter(|_| !held).map_or(Zval::Null, |i| Zval::Str(PhpStr::new(name[..i].to_vec()))));
        Ok(Zval::Array(Rc::new(out)))
    }

    /// `__reflect_fiber_info(fiber) -> [line, file|false, callable]`; with a second argument,
    /// `__reflect_fiber_info(fiber, options)`, the trace of `ReflectionFiber::getTrace`.
    pub(in crate::vm) fn ho_reflect_fiber_info(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let Some(Zval::Object(obj)) = args.first().map(|v| v.deref_clone()) else { return Ok(Zval::Bool(false)) };
        let (id, cid) = { let b = obj.borrow(); (b.id, b.class_id as usize) };
        if let Some(o) = args.get(1) {
            return self.fiber_trace(id, trace_options(o));
        }
        let key = self.host_prop_key(cid, b"callable");
        let callable = obj.borrow().props.get(key.as_slice()).cloned().unwrap_or(Zval::Null);
        // The innermost user frame: the line of the call it is in.
        let user = |f: &&Frame<'m>| &f.func.file[..] != b"prelude";
        let frame = match self.fiber_span(id) {
            Some((lo, top)) => (lo..=top).rev().filter(|&i| self.trace_caller(i).is_some()).map(|i| &self.frames[i]).find(user),
            None => self.fibers.get(&id).and_then(|s| s.parked.iter().rev().find(user)),
        };
        let line = frame.and_then(|f| f.func.lines.get(f.ip.checked_sub(1)?).copied()).unwrap_or(0);
        let mut out = PhpArray::new();
        let _ = out.append(Zval::Long(i64::from(line)));
        let _ = out.append(frame.map_or(Zval::Bool(false), |f| Zval::Str(PhpStr::new(f.func.file.to_vec()))));
        let _ = out.append(callable);
        Ok(Zval::Array(Rc::new(out)))
    }

    /// The live frames of a running fiber, first and last; `None` when it is not running. One that waits on another
    /// fiber ends where that one begins.
    fn fiber_span(&self, id: u32) -> Option<(usize, usize)> {
        let i = self.fiber_stack.iter().position(|c| c.id == id)?;
        let end = self.fiber_stack.get(i + 1).map_or(self.frames.len(), |c| c.baseline);
        let lo = self.fiber_stack[i].baseline;
        (end > lo).then(|| (lo, end - 1)) // (a pinned fiber resumed from deeper sets its resumer's frames aside: nothing to show)
    }

    fn fiber_trace(&mut self, id: u32, options: i64) -> Result<Zval, PhpError> {
        let ignore_args = options & 2 != 0;
        if let Some((lo, top)) = self.fiber_span(id) {
            let frames = self.collect_backtrace_in(lo, top, usize::MAX, 0, ignore_args);
            return self.backtrace_array(frames, options, 0);
        }
        let Some(st) = self.fibers.get_mut(&id).filter(|st| st.status == FiberStatus::Suspended && !st.parked.is_empty()) else {
            return Ok(Zval::Array(Rc::new(PhpArray::new())));
        };
        let (parked, mut marks, pin) = (std::mem::take(&mut st.parked), std::mem::take(&mut st.marks), st.pinned.unwrap_or(1));
        let given = suspend_args(parked.last().expect("a parked frame"));
        let own = marks.len();
        marks.iter_mut().for_each(|m| m.depth = m.depth + 1 - pin); // (the segment stands at depth 1 for the collection)
        let mut segment = Vec::with_capacity(parked.len() + 1);
        segment.push(Frame::new(&self.module.main, self.module));
        segment.extend(parked);
        let (mut frames, mut segment, mut marks) = self.parked_backtrace(segment, marks, given.as_deref().or(Some(&[])), ignore_args);
        frames[0].is_eval |= given.is_none(); // what it was given went to the resumer: no `args` entry rather than a wrong one
        marks.truncate(own);
        marks.iter_mut().for_each(|m| m.depth = m.depth + pin - 1);
        segment.remove(0);
        let st = self.fibers.get_mut(&id).expect("fiber state");
        (st.parked, st.marks) = (segment, marks);
        self.backtrace_array(frames, options, 0)
    }

    /// The generator, then through each `yield from` the one it waits on: the innermost is the top of the stack.
    fn gen_trace(&mut self, g: &Rc<RefCell<GenState>>, options: i64) -> Result<Zval, PhpError> {
        let mut ids = Vec::new();
        let mut next = Some(Rc::clone(g));
        while let Some(g) = next.take() {
            let (id, done) = { let b = g.borrow(); (b.id, matches!(b.status, GenStatus::Done)) };
            let Some(f) = self.generators.get(&id).or_else(|| self.frames.iter().find(|f| f.gen_id() == Some(id))).filter(|_| !done) else { break };
            ids.push(id);
            if let Some(YieldFromState::Gen { rc, opaque: false }) = f.ext().and_then(|x| x.yield_from.as_ref()) {
                next = Some(Rc::clone(rc));
            }
        }
        if ids.is_empty() {
            return Ok(Zval::Array(Rc::new(PhpArray::new())));
        }
        let (main, module) = (&self.module.main, self.module);
        let mut segment = vec![Frame::new(main, module)];
        let mut home = Vec::with_capacity(ids.len());
        for &id in &ids {
            let (frame, at) = match self.generators.remove(&id) {
                Some(mut f) => {
                    f.ip += 1; // (parked ON its `yield from`, which it re-enters: the line read is the one before `ip`)
                    (f, None)
                }
                None => {
                    let i = self.frames.iter().position(|f| f.gen_id() == Some(id)).expect("running generator frame");
                    (std::mem::replace(&mut self.frames[i], Frame::new(main, module)), Some(i))
                }
            };
            segment.push(frame);
            home.push(at);
        }
        let (frames, segment, _) = self.parked_backtrace(segment, Vec::new(), None, options & 2 != 0);
        for ((mut frame, at), id) in segment.into_iter().skip(1).zip(home).zip(ids) {
            match at {
                Some(i) => self.frames[i] = frame,
                None => {
                    frame.ip -= 1;
                    self.generators.insert(id, frame);
                }
            }
        }
        self.backtrace_array(frames, options, 0)
    }

    /// The backtrace of `segment` (an inert frame, then the parked ones) with `marks` as its native calls, and a
    /// `Fiber::suspend()` on top when `suspended` gives its arguments. Hands both back.
    fn parked_backtrace(&mut self, segment: Vec<Frame<'m>>, marks: Vec<super::NativeCall>, suspended: Option<&[Zval]>, ignore_args: bool) -> (Vec<BtFrame>, Vec<Frame<'m>>, Vec<super::NativeCall>) {
        let live = (std::mem::replace(&mut self.frames, segment), std::mem::replace(&mut self.native_calls, marks), std::mem::take(&mut self.fiber_stack));
        if let Some(args) = suspended {
            self.native_method(b"Fiber", b"suspend", args);
        }
        let out = self.collect_backtrace_in(1, self.frames.len() - 1, usize::MAX, 0, ignore_args);
        self.fiber_stack = live.2;
        (out, std::mem::replace(&mut self.frames, live.0), std::mem::replace(&mut self.native_calls, live.1))
    }
}

fn trace_options(v: &Zval) -> i64 {
    match v.deref_clone() {
        Zval::Long(n) => n,
        _ => 1,
    }
}

/// What the `Fiber::suspend(...)` frame `f` is parked on was given, when its code still tells: nothing, a constant, or a
/// plain variable (the value itself went to the resumer, and nothing is recorded at the suspend).
fn suspend_args(f: &Frame<'_>) -> Option<Vec<Zval>> {
    let call = f.ip.checked_sub(1)?;
    let Op::StaticCall { argc, .. } = f.func.ops.get(call)? else { return None };
    if *argc == 0 {
        return Some(Vec::new());
    }
    // (`suspend($c ? 1 : 2)`: the op before the call is only one of the ways to it)
    let joined = f.func.ops.iter().any(|o| {
        let mut hit = false;
        crate::compile::reg_lower::visit_addrs(&mut o.clone(), &mut |a| hit |= *a as usize == call);
        hit
    });
    if *argc != 1 || joined {
        return None;
    }
    match f.func.ops.get(call.checked_sub(1)?)? {
        Op::PushConst(k) => Some(vec![f.func.consts.get(*k as usize)?.to_zval()]),
        Op::LoadSlot(s) | Op::LoadVar { slot: s, .. } | Op::PushRefArg(s) => match f.slots.get(*s as usize)? {
            Zval::Undef => None, // (moved out)
            Zval::Ref(c) if Rc::strong_count(c) > 1 => None, // (someone else may have written it since)
            v => Some(vec![v.deref_clone()]),
        },
        _ => None,
    }
}
