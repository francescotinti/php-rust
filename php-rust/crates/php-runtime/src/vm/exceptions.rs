//! VM exceptions logic, extracted from vm/mod.rs (no semantic change).
use super::*;

/// The html_errors diagnostic escape (php_escape_html_entities, ENT_COMPAT
/// subset): `&`, `<`, `>`, `"` — single quotes stay raw. Zend escapes the
/// error *message* buffer only: an uncaught throwable's buffer includes its
/// trace (`K2-&gt;go()`), a non-throwable fatal's backtrace is appended
/// outside it and stays raw (both oracle-pinned, WP-69).
fn esc_html(s: &str) -> String {
    s.replace('&', "&amp;").replace('<', "&lt;").replace('>', "&gt;").replace('"', "&quot;")
}

/// What a frame holds parked while its `finally` blocks run (see `FrameExt::parked`): exceptions tagged with their
/// region's start, control transfers tagged with the address of the parking op. Stacks: finallys nest.
#[derive(Default)]
pub(super) struct Parked {
    pub(super) throws: Vec<(super::Addr, Zval)>,
    pub(super) transfers: Vec<(super::Addr, super::Transfer)>,
}

impl<'m> Vm<'m> {
    /// Render an uncaught fatal at the tail of `rendered` (E1; mirrors
    /// `eval::render_fatal`). A user-thrown object carries its own class, message,
    /// line and trace; an engine error uses its variant name and the captured
    /// `fault_line`.
    /// S-78.1.4 (A-TH8): `pub` SAPI surface — the worker pool renders fatals
    /// through THIS function so HTTP error bodies stay byte-identical to the
    /// CLI/oracle form (never a hand-rolled banner in the SAPI layer).
    pub fn render_fatal(&mut self, err: &PhpError, fault_line: Line) {
        // A hard (non-throwable) fatal renders Zend's plain E_ERROR banner:
        // no `Uncaught`, located at the site it carries. PHP 8.5 appends the
        // live stack trace (fatal_error_backtraces=On by default) — in the
        // html_errors form too, where the trace lines stay UN-bolded after
        // the `<br />` banner (oracle-pinned, s69 srv pins).
        // §3.19-ter (S-127): `display_errors=stderr` displays — to the real
        // stderr on the CLI SAPI (immediately, never through the ob stack);
        // the web SAPI treats the value as plain On, like Zend's
        // PHP_DISPLAY_ERRORS_STDERR outside CLI/CGI.
        let de_stderr = self.ini.display_errors_stderr();
        let to_stderr = de_stderr && !self.web;
        if let PhpError::FatalAt { msg, file, line, trace } = err {
            self.mark_all_destructed(); // (lot 87) after a fatal error nothing alive is destructed any more
            let file = String::from_utf8_lossy(file);
            if self.web && self.ini.get_bool(b"log_errors") {
                self.error_log
                    .push(format!("PHP Fatal error:  {msg} in {file} on line {line}").into_bytes());
            }
            if !de_stderr && !self.ini.get_bool(b"display_errors") {
                return;
            }
            let bt = self.ini.get_bool(b"fatal_error_backtraces") && !trace.is_empty();
            let block = if self.ini.get_bool(b"html_errors") {
                let head = format!(
                    "<br />\n<b>Fatal error</b>:  {} in <b>{file}</b> on line <b>{line}</b><br />\n",
                    esc_html(msg)
                );
                if bt { format!("{head}Stack trace:\n{trace}\n") } else { head }
            } else if bt {
                format!("\nFatal error: {msg} in {file} on line {line}\nStack trace:\n{trace}\n")
            } else {
                format!("\nFatal error: {msg} in {file} on line {line}\n")
            };
            if to_stderr {
                // Zend's stderr display drops the leading blank line of the
                // stdout form (oracle-probed, cure319-stderr).
                use std::io::Write;
                let b = block.as_bytes();
                let _ = std::io::stderr().write_all(b.strip_prefix(b"\n").unwrap_or(b));
            } else {
                self.rendered.extend_from_slice(block.as_bytes());
            }
            return;
        }
        // The throwing-site file: taken from the throwable (its `file` prop was
        // stamped at the construct/fault site, so it reports the defining file
        // across includes); the bare-error fallback uses the executing frame.
        let module_file = String::from_utf8_lossy(&self.module.file).into_owned();
        // Prefer the throwable `unwind` synthesized for this fatal (its `trace` was
        // captured while the faulting frames were live); fall back to a user-thrown
        // object, then to the raw error with a bare `#0 {main}` trace.
        let throwable = self.uncaught_throwable.take().or_else(|| match err {
            PhpError::Thrown(v @ Zval::Object(_)) => Some(v.clone()),
            _ => None,
        });
        let (chain, custom) = match &throwable {
            Some(Zval::Object(o)) => self.uncaught_chain(&Rc::clone(o)),
            _ => (String::new(), None),
        };
        // (lot 60) A `message` that is not a string is converted as `Exception::__toString()` does: an object by its `__toString`.
        let shown = match &throwable {
            Some(Zval::Object(o)) => match o.borrow().props.get(b"message").map(Zval::deref_clone) {
                Some(v @ Zval::Object(_)) => Some(self.vm_stringify(&v).map(|s| String::from_utf8_lossy(s.as_bytes()).into_owned()).map_err(|e| e.message().to_string())),
                Some(v @ (Zval::Long(_) | Zval::Double(_) | Zval::Bool(_))) => Some(Ok(String::from_utf8_lossy(php_types::convert::to_zstr(&v, &mut Default::default()).as_bytes()).into_owned())),
                _ => None,
            },
            _ => None,
        };
        let (class, message, line, trace, file) = match throwable {
            Some(Zval::Object(o)) => {
                let b = o.borrow();
                let class = String::from_utf8_lossy(b.class_name.as_bytes()).into_owned();
                let message = match b.props.get(b"message").map(Zval::deref_clone) {
                    Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
                    _ => shown.clone().and_then(Result::ok).unwrap_or_default(),
                };
                let line = match b.props.get(b"line") {
                    Some(Zval::Long(n)) => *n,
                    _ => fault_line as i64,
                };
                let trace = match b.props.get(self.host_prop_key(b.class_id as usize, b"traceString").as_slice()) {
                    Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
                    _ => "#0 {main}".to_string(),
                };
                let file = match b.props.get(b"file") {
                    Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
                    _ => module_file.clone(),
                };
                (class, message, line, trace, file)
            }
            _ => (
                err.class_name().to_string(),
                err.message().to_string(),
                fault_line as i64,
                "#0 {main}".to_string(),
                self
                    .frames
                    .last()
                    .map(|_| String::from_utf8_lossy(self.frame_file(self.frames.len() - 1)).into_owned())
                    .unwrap_or_else(|| module_file.clone()),
            ),
        };
        // (an object that has no string form: the Error of the conversion replaces the exception, thrown by the engine)
        let (class, message, line, trace, file) = match shown {
            Some(Err(m)) => { let is_error = matches!((self.class_index.get(class.to_ascii_lowercase().as_bytes()), self.class_index.get(&b"error"[..])), (Some(&c), Some(&e)) if self.instance_of(c, e)); let base = if is_error { "Error" } else { "Exception" }; ("Error".to_string(), m, 0, format!("#0 [internal function]: {base}->__toString()\n#1 {{main}}"), "[no active file]".to_string()) }
            _ => (class, message, line, trace, file),
        };
        // PHP omits the ": <message>" segment entirely when the throwable carries an
        // empty message, rendering "Uncaught Exception in F:L" rather than
        // "Uncaught Exception:  in F:L" (note the doubled space).
        let label = if message.is_empty() {
            format!("Uncaught {chain}{class}")
        } else {
            format!("Uncaught {chain}{class}: {message}")
        };
        // An *argument* TypeError names the call site in its message ("…called in F
        // on line N") and reports the *definition* site here as " and defined in
        // F:L"; every other throwable (including a return TypeError, whose message
        // ends "…returned") uses the standard " in F:L". `file`/`line` are the
        // throwable's, which for these errors are the definition site.
        let arg_type_err = class == "TypeError" && message.contains(", called in ");
        let joiner = if arg_type_err { " and defined in" } else { " in" };
        // (S-195 cure 92) everything between "Fatal error: " and "\n  thrown": Zend prints the exception's `__toString()`.
        let head = custom.map_or_else(|| format!("{label}{joiner} {file}:{line}\nStack trace:\n{trace}"), |s| format!("Uncaught {s}"));
        // S-195: the fatal replaces whatever error_get_last() held (the shutdown functions read it).
        self.last_error = Some((1, format!("{head}\n  thrown").into_bytes(), line as _));
        // Web SAPI: the log_errors line for the host's stderr (multiline —
        // continuation lines stay unstamped, like the oracle).
        if self.web && self.ini.get_bool(b"log_errors") {
            self.error_log.push(
                format!(
                    "PHP Fatal error:  {head}\n  thrown in {file} on line {line}"
                )
                .into_bytes(),
            );
        }
        if !de_stderr && !self.ini.get_bool(b"display_errors") {
            return;
        }
        if self.ini.get_bool(b"html_errors") {
            // html_errors form (oracle-pinned: the head's file:line stays
            // plain, the "thrown in" tail is bolded). Zend escapes the whole
            // message buffer — label, head file:line and trace included
            // (`Trait &quot;TA&quot;`, `K2-&gt;go()`) — while the template's
            // bolded tail stays raw.
            let head =
                esc_html(&format!("{head}\n  thrown"));
            let block = format!(
                "<br />\n<b>Fatal error</b>:  {head} in <b>{file}</b> on line <b>{line}</b><br />\n"
            );
            if to_stderr {
                // Zend's stderr display drops the leading blank line of the
                // stdout form (oracle-probed, cure319-stderr).
                use std::io::Write;
                let b = block.as_bytes();
                let _ = std::io::stderr().write_all(b.strip_prefix(b"\n").unwrap_or(b));
            } else {
                self.rendered.extend_from_slice(block.as_bytes());
            }
        } else {
            // An uncaught throwable of the exact class ParseError / CompileError is the plain diagnostic: no "Uncaught", no trace.
            let block = match class.as_str() {
                "ParseError" => format!("\nParse error: {message} in {file} on line {line}\n"),
                "CompileError" => format!("\nFatal error: {message} in {file} on line {line}\n"),
                _ => format!("\nFatal error: {head}\n  thrown in {} on line {line}\n", if file.is_empty() { "Unknown" } else { &file }), // (an exception whose file was emptied)
            };
            if to_stderr {
                // Zend's stderr display drops the leading blank line of the
                // stdout form (oracle-probed, cure319-stderr).
                use std::io::Write;
                let b = block.as_bytes();
                let _ = std::io::stderr().write_all(b.strip_prefix(b"\n").unwrap_or(b));
            } else {
                self.rendered.extend_from_slice(block.as_bytes());
            }
        }
    }

    /// The synchronous sweep of a landing that released iterators: what THEY held, and the operand stack of the faulting
    /// statement (released before it), is destroyed now when nothing else holds it. Every other candidate — buffered
    /// before the landing (`..from`), or still held — keeps its place in the buffer (taken out and put back in order): something up the Rust stack (a builtin running a callback,
    /// the arguments PHP's trace would keep) may still hold it and release it with no note; its turn stays the next sweep.
    #[cold]
    #[inline(never)]
    pub(super) fn sweep_at_landing(&mut self, partial: Vec<Zval>, from: usize) {
        drop(partial);
        if self.gc_buf_head != 0 || self.gc_collecting {
            // (lot 56) inside a destructor the launching sweep owns the buffer: only what died there is destroyed.
            if !self.gc_collecting { let r = self.dtor_sweep_landing(); self.landing_threw(r); }
            return;
        }
        // Collectable NOW: only `created` and the buffer hold it. Nothing such among what the landing noted: nothing to do.
        let dead = |o: &Rc<RefCell<Object>>| Rc::strong_count(o) == 2 && !o.borrow().gc.destructed();
        let n = from.min(self.gc_buf.len());
        if !self.gc_buf[n..].iter().flatten().any(dead) {
            return;
        }
        let mut held: Vec<_> = self.gc_buf.iter_mut().enumerate().filter_map(|(i, s)| s.take().map(|o| (i >= n, o))).collect();
        held.iter().for_each(|(_, o)| o.borrow().gc.clear());
        loop {
            let before = held.len();
            held.retain(|(mine, o)| !(*mine && dead(o) && self.gc_buf_push(o, false)));
            if held.len() == before {
                break;
            }
            let r = self.gc_sweep_impl(None, false);
            self.landing_threw(r);
        }
        for (_, o) in held {
            if !o.borrow().gc.destructed() {
                self.gc_buf_push(&o, false);
            }
        }
        self.gc_refresh_idle();
    }

    /// Zend's `zend_exception_set_previous`: an exception parked for a `finally` and superseded by `new` goes to the end
    /// of `new`'s `previous` chain (and lives as long as it does); never a cycle.
    #[cold]
    #[inline(never)]
    fn chain_parked(&mut self, top: usize, new: &Zval, from: super::Addr) {
        while let Some((tag, old)) = self.frames[top].ext_opt_mut().and_then(|e| e.parked.as_mut()).and_then(|p| p.throws.pop_if(|t| t.0 >= from)) {
            // A `return` parked after it that has already LEFT its finally discarded it (Zend's DISCARD_EXCEPTION): the
            // frame is no longer executing between that `try` and its `EndFinally`.
            let f = &self.frames[top];
            let at = f.ip.saturating_sub(1);
            let returned = f.ext().and_then(|e| e.parked.as_deref()).is_some_and(|p| p.transfers.iter().any(|t| t.0 > tag && matches!(t.1, super::Transfer::Return(_))));
            let inside = || f.func.ops.iter().position(|o| matches!(o, Op::EndFinally { start, .. } if *start == tag)).is_some_and(|end| (tag as usize..=end).contains(&at));
            let (Zval::Object(n), Zval::Object(o), false) = (new, &old, (returned && !inside()) || self.is_fiber_exit(&old)) else {
                self.gc_note_dying(&old);
                continue;
            };
            let (n, o) = (n.clone(), o.clone());
            self.set_previous(&n, &o, old);
        }
    }

    /// Zend's `zend_exception_set_previous`, step for step: `old` (the object `o`) goes to the end of `n`'s
    /// `previous` chain unless a link of that chain is already an ancestor of `o`, or `o` is in it (then `old` is
    /// only noted) — Zend/tests/exceptions/bug70944.phpt. (The bound is phpr's: a chain user code made cyclic.)
    pub(super) fn set_previous(&mut self, n: &Rc<RefCell<Object>>, o: &Rc<RefCell<Object>>, old: Zval) {
        let prev = |vm: &Self, x: &Rc<RefCell<Object>>| {
            let b = x.borrow();
            match b.props.get(vm.host_prop_key(b.class_id as usize, b"previous").as_slice()) {
                Some(Zval::Object(p)) => Some(p.clone()),
                _ => None,
            }
        };
        let (mut ex, mut left) = (n.clone(), 100_000u32);
        while !Rc::ptr_eq(&ex, o) || Rc::ptr_eq(&ex, n) {
            let mut anc = if Rc::ptr_eq(n, o) { None } else { prev(self, o) };
            while let Some(a) = anc {
                left = left.saturating_sub(1);
                if Rc::ptr_eq(&a, &ex) || left == 0 {
                    return self.gc_note(&old);
                }
                anc = prev(self, &a);
            }
            if Rc::ptr_eq(n, o) {
                break;
            }
            match prev(self, &ex) {
                None => {
                    let key = self.host_prop_key(ex.borrow().class_id as usize, b"previous");
                    ex.borrow_mut().props.set(key.as_slice(), old);
                    return;
                }
                Some(p) => ex = p,
            }
        }
        self.gc_note(&old)
    }

    /// The `try` region that protects op `at`, innermost first. The ops that finish a `break`/`continue`/`goto`
    /// AFTER a finally it crossed (`ParkJump; Jump(finally)`, then the loops left open are freed, then the jump) lie
    /// inside that `try`'s range but have left it: an exception raised there (a destructor an `IterPop` runs) is not
    /// that `try`'s to catch, nor its finally's to run again (Zend/tests/try/try_finally_016.phpt, _017).
    fn region_at(func: &crate::bytecode::Func, at: usize) -> Option<crate::bytecode::ExcRegion> {
        let (ops, mut j, mut left) = (&func.ops, at, None);
        while j >= 2 && left.is_none() {
            j -= 1;
            match (&ops[j], &ops[j - 1]) {
                (Op::Jump(e), Op::ParkJump(a)) if *a as usize == j + 1 => left = func.exc_table.iter().find(|r| r.is_finally && r.target == *e).map(|r| (r.start, r.end)),
                (Op::IterPop | Op::Sweep { .. }, _) => continue,
                _ => {}
            }
            break;
        }
        func.exc_table.iter().find(|r| at >= r.start as usize && at < r.end as usize && !left.is_some_and(|(s, e)| r.start >= s && r.end <= e)).copied()
    }

    /// (S-195 lot 57) A destructor that throws while a `return` frees a `foreach` it leaves (`IterPop; __sweep_now`,
    /// compile/assign `ret_frees_loops`) throws, for Zend, at the END of that loop: only a `try` that encloses the whole
    /// loop catches it — one opened inside the loop, around the `return`, does not (try_finally_022 against _023).
    /// A region encloses the loop when no more iterators were open at its `try` than are left now.
    #[cold]
    #[inline(never)]
    fn region_ret_free(&self, top: usize, at: usize, found: Option<crate::bytecode::ExcRegion>) -> Option<crate::bytecode::ExcRegion> {
        let func = self.frames[top].func;
        let freeing = at >= 1 && matches!(&func.ops[at - 1], Op::IterPop) && matches!(&func.ops[at], Op::CallHostBuiltin { name, .. } if &name[..] == b"__sweep_now");
        if !freeing {
            return found;
        }
        let open = self.frames[top].iters.len();
        func.exc_table.iter().find(|r| at >= r.start as usize && at < r.end as usize && r.iters as usize <= open).copied()
    }

    /// `Op::EndFinally` (EXC-2/2b) takes only what was parked FOR THIS finally — tagged at or after its `try`'s start;
    /// what an enclosing finally parked is older and stays for its own `EndFinally`. The exception first.
    #[inline(never)]
    pub(super) fn take_parked_throw(&mut self, top: usize, start: super::Addr) -> Option<Zval> {
        let p = self.frames[top].ext.as_deref_mut()?.parked.as_deref_mut()?;
        if p.transfers.last().is_none_or(|t| t.0 < start) {
            return p.throws.pop_if(|t| t.0 >= start).map(|t| t.1);
        }
        // A transfer parked for this finally completes now: it left the finallys nested in this try, and the exceptions
        // they were entered with die with it (a `return` inside a `finally` discards the exception — once it gets out).
        let mut dead = Vec::new();
        while let Some((_, x)) = p.throws.pop_if(|t| t.0 >= start) {
            dead.push(x);
        }
        for x in &dead {
            self.gc_note(x);
        }
        None
    }

    /// Then the parked `return` / jump (see `take_parked_throw`).
    #[inline(never)]
    pub(super) fn take_parked_transfer(&mut self, top: usize, start: super::Addr) -> Option<super::Transfer> {
        let p = self.frames[top].ext.as_deref_mut()?.parked.as_deref_mut()?;
        p.transfers.pop_if(|t| t.0 >= start).map(|t| t.1)
    }

    /// What a dying frame still held parked loses its holder (out of line: `gc_note_frame` runs at every return): the
    /// return values a later `return` superseded (Zend frees them at the leave, before the locals), then the exceptions.
    #[cold]
    #[inline(never)]
    pub(super) fn gc_note_parked(&mut self, p: &Parked) {
        for (_, t) in &p.transfers {
            if let super::Transfer::Return(v) = t {
                self.gc_note_dying(v);
            }
        }
        for (_, x) in &p.throws {
            self.gc_note_dying(x);
        }
    }

    /// `Op::ParkReturn`: a `return` executed inside the BODY of a finally discards the return value that finally was
    /// entered with (Zend's DISCARD_EXCEPTION, emitted for every finally body the `return` lies in): it dies here, at
    /// once, not when the frame does. Then the new value is parked.
    pub(super) fn park_return(&mut self, top: usize, v: Zval) -> Result<(), PhpError> {
        if self.frames[top].ext().is_some_and(|e| e.parked.as_deref().is_some_and(|p| !p.transfers.is_empty())) {
            self.discard_parked_returns(top);
        }
        self.park(top, super::Transfer::Return(v));
        if self.gc_probe_mark < self.gc_buf.len() {
            self.gc_ret_probe(top)?;
        }
        Ok(())
    }

    #[cold]
    #[inline(never)]
    fn discard_parked_returns(&mut self, top: usize) {
        let (func, at) = (self.frames[top].func, self.frames[top].ip.saturating_sub(1));
        // The finally a transfer was parked for: the innermost one whose `try` holds the parking op; its body runs
        // from the region's target to its `EndFinally`.
        let in_body = |tag: super::Addr| {
            func.exc_table.iter().find(|r| r.is_finally && tag >= r.start && tag < r.end).is_some_and(|r| {
                let end = func.ops.iter().position(|o| matches!(o, Op::EndFinally { start, .. } if *start == r.start));
                // …and not from inside a try-with-finally of that body: that finally runs first, and the tail it resumes
                // (a `ParkReturn` again, or the `Ret`) discards then.
                end.is_some_and(|end| (r.target as usize..=end).contains(&at)
                    && !func.exc_table.iter().any(|i| i.is_finally && i.start >= r.target && i.end as usize <= end && at >= i.start as usize && at < i.end as usize))
            })
        };
        let Some(p) = self.frames[top].ext_opt_mut().and_then(|e| e.parked.as_mut()) else { return };
        let mut dead = Vec::new();
        let mut i = 0;
        while i < p.transfers.len() {
            if matches!(p.transfers[i].1, super::Transfer::Return(_)) && in_body(p.transfers[i].0) {
                dead.push(p.transfers.remove(i).1);
            } else {
                i += 1;
            }
        }
        for t in dead {
            if let super::Transfer::Return(v) = t {
                self.gc_note_dying(&v);
            }
        }
    }

    /// `Op::ParkReturn` / `Op::ParkJump`: park a control transfer while a finally runs, tagged with the address of the
    /// parking op.
    #[inline(never)]
    pub(super) fn park(&mut self, top: usize, t: super::Transfer) {
        let at = self.frames[top].ip as super::Addr - 1;
        self.frames[top].ext_mut().parked.get_or_insert_default().transfers.push((at, t));
    }

    /// Find the innermost `try` whose protected range covers the in-flight
    /// exception and route control to its catch-dispatch block, popping frames
    /// with no handler. Returns `None` once control is parked at a `catch`, or
    /// `Some(e)` if the exception is uncatchable (a non-object throw, an engine
    /// error — EXC-3 — or `Exit`) or escapes uncaught down to `floor`.
    ///
    /// `floor` is the lowest frame index this unwind may inspect/route into: the
    /// search stops once the frame at `floor` has been checked, leaving that frame
    /// on the stack. Top-level passes `0` (so `main` is the floor, retained as
    /// today); a generator resume passes the parked frame's depth, so an
    /// exception uncaught inside the generator surfaces at the resume site (the
    /// resumer then pops the dead generator frame).
    pub(super) fn unwind(&mut self, e: PhpError, floor: usize) -> Option<PhpError> {
        log::debug!(
            target: "phpr::exc",
            "unwind: {} \"{}\" (floor {}, depth {})",
            e.class_name(),
            e.message(),
            floor,
            self.frames.len()
        );
        // A throwable propagating out of an `@` abandons that suppression region
        // (its `Op::SuppressEnd` is skipped): drop the diagnostics raised under it
        // and reset, so a later `catch` resumes with suppression cleared (step 48;
        // `@` silences warnings, not engine errors / thrown objects).
        if let Some(&outer) = self.suppress_marks.first() {
            self.diags.truncate(outer);
            self.diags_rendered = self.diags_rendered.min(outer);
            self.diag_line_marks.retain(|(i, _)| *i < outer); // S-195 p.58: no mark outlives its diagnostic
            self.suppress_marks.clear();
            self.suppress_depth = 0;
        }
        // Unwind the abandoned silence regions innermost-first, each with
        // END_SILENCE's conditional restore: a level changed inside the
        // region survives the exception (bug33771: 30711 set before the
        // throw is what error_reporting() reads after the catch).
        while let Some(saved) = self.silence_saved.pop() {
            if self.error_level & !4437 == 0 && saved & !4437 != 0 {
                self.error_level = saved;
            }
        }
        // The in-flight Throwable object. A user `throw` of an object is itself
        // (EXC-1). An engine error (EXC-3a) is resolved to its prelude class by
        // name and a Throwable is synthesized carrying its message; if the class
        // is absent or can't be instantiated, the original error propagates.
        // `Exit`, a hard fatal, and a thrown non-object stay uncatchable.
        let obj = match &e {
            PhpError::Thrown(v) if matches!(v, Zval::Object(_)) => self.premade_only(v),
            PhpError::Exit(_) | PhpError::FatalAt { .. } | PhpError::Thrown(_) => return Some(e),
            // S-195 p.96: the Throwable of an engine error is made ONCE, where it is raised — by the internal function that
            // failed, or by the unwind of a nested loop, whose stash is taken back here (made again, it lost those frames).
            engine => if let Some(pre) = self.premade(engine) { pre } else {
                let name = engine.class_name().to_ascii_lowercase();
                let msg = engine.message().to_owned();
                // An argument/return TypeError overrides its file/line with the
                // callee's definition site (step 14).
                let loc = engine.loc_override().map(|(f, l)| (f.to_vec(), l));
                match self.class_index.get(name.as_bytes()).copied() {
                    Some(cid) => match self.synthesize_throwable_at(cid, &msg, loc) {
                        Ok(v) => v,
                        Err(_) => return Some(e),
                    },
                    None => return Some(e),
                }
            }
        };
        loop {
            let top = self.frames.len() - 1;
            let faulting = self.frames[top].ip.saturating_sub(1);
            let region = Self::region_at(self.frames[top].func, faulting);
            let region = if region.is_some() { self.region_ret_free(top, faulting, region) } else { region };
            if let Some(r) = region {
                // Caught: any earlier "uncaught" trace stashed by a deeper unwind is
                // void (the exception is handled after all).
                if let Some(stale) = self.uncaught_throwable.take() {
                    self.gc_note(&stale);
                }
                // Statement boundaries leave the operand stack at its baseline, so
                // clearing any partial-expression values restores it for the
                // handler. Those values lose their references here — note them as
                // possible roots, like any other dropped holder. A catch region
                // parks the exception on the stack for `CatchMatch`; a finally
                // region parks it in `pending_throw`, to be re-raised at
                // `EndFinally` (EXC-2).
                let (mut partial, from) = (std::mem::take(&mut self.frames[top].stack), self.gc_buf.len());
                // A new in-flight exception supersedes the one parked by a finally it is leaving (e.g. a finally that threw): the
                // old one becomes its `previous`; one parked for a finally the handler lies in stays, for its own `EndFinally`.
                // (Before the parked transfers go: a `return` among them may have discarded it already.)
                if self.frames[top].ext().is_some_and(|e| e.parked.is_some()) {
                    self.chain_parked(top, &obj, r.start);
                }
                // A `return`/`break`/`continue` parked for a `finally` that this exception is leaving is void (PHP drops it):
                // it was parked inside the region landed on. One parked for a finally the handler lies in stays.
                while let Some((_, t)) = self.frames[top].ext_opt_mut().and_then(|e| e.parked.as_mut()).and_then(|p| p.transfers.pop_if(|t| t.0 >= r.start)) {
                    if let super::Transfer::Return(v) = t { self.gc_note(&v); }
                }
                // S-195 p.58: so are the iterators of the `foreach` loops the exception left inside the `try` — kept, the
                // enclosing loop would go on with the inner one's iterator (it never ended, on every pin up to s192).
                // Counted twice, and released only when the two counts AGREE — the stack is not always what the compiler
                // expects (a `goto` out of a loop leaves its iterator; a `break` through a `finally` has already freed its
                // own), and then it is left as it always was: the loops open around the faulting op inside the region (an
                // `IterNext` before it whose exhaustion lies after it), and what stands above the depth at the `try`.
                let f = &self.frames[top];
                let above = f.iters.len().saturating_sub(r.iters as usize);
                // A method of a user `Iterator` threw (S-195 p.63): its `IterNext` had wound `ip` back onto itself to
                // run again when the call returned, so the op at fault is the one AT `ip` — that loop is open too.
                let rerun = matches!(f.func.ops.get(f.ip), Some(Op::IterNext { .. } | Op::IterNextRef { .. }))
                    && matches!(f.iters.last(), Some(super::IterState::Object { stage, .. }) if !matches!(stage, super::ObjStage::NeedNext | super::ObjStage::Start));
                let faulting = if rerun { f.ip } else { faulting };
                let open = |o: &&Op| matches!(o, Op::IterNext { end, .. } | Op::IterNextRef { end, .. } if faulting < *end as usize);
                let around = if above == 0 { 0 } else { f.func.ops.get(r.start as usize..=faulting).map_or(0, |s| s.iter().filter(open).count()) };
                let freed = if above == around { above } else { 0 };
                // What they held is destroyed NOW, as Zend's live-range cleanup does — before the handler runs — and in
                // its order: the outer loop's first (noted in that order; measured on PHP 8.5, sonde/r44m_iter_order).
                // (A destructor that throws here is not carried.)
                let at = self.frames[top].iters.len() - freed;
                let left: Vec<_> = self.frames[top].iters.drain(at..).collect();
                let ops = &self.frames[top].func.ops;
                let operands = partial.iter().any(|v| v.is_gc_container()); // (lot 84) the operands of the statement at fault die before the handler runs too
                self.gc_note_unwound(std::mem::take(&mut partial), left, ops, faulting, None);
                // An exception routed to a handler in this frame crossed (and
                // aborted) any in-flight `yield from` delegation — PHP treats
                // the yield-from expression as having thrown. Stale state here
                // would make the frame's NEXT `YieldFrom` take its re-entry
                // branch and swallow the fresh delegate (WP-57,
                // generator_yield_from_survives_caught_delegate_throw). The
                // dropped delegation loses its references like any other
                // holder — note them as possible roots.
                let stale_yf = self.frames[top].ext_opt_mut().and_then(|e| e.yield_from.take());
                let aborted = stale_yf.is_some();
                match stale_yf {
                    Some(super::YieldFromState::Gen { rc, .. }) => {
                        self.gc_note(&Zval::Generator(rc));
                    }
                    Some(super::YieldFromState::Array { entries, .. }) => {
                        for (k, v) in &entries {
                            self.gc_note(k);
                            self.yf_note(v);
                        }
                    }
                    Some(super::YieldFromState::Iter { it, .. }) => self.yf_note(&it),
                    None => {}
                }
                // (S-195 lot 83) What an aborted `yield from` held dies before the handler runs, like the loops above.
                let mut obj = obj;
                if freed > 0 || aborted || operands {
                    // (lot 84) What a destructor throws here goes to the handler in place of the exception in flight, which
                    // becomes its `previous` (Zend frees the live temporaries before it looks for the catch).
                    let saved = self.landing_carry.replace(None);
                    self.sweep_at_landing(partial, from);
                    if let Some(n) = std::mem::replace(&mut self.landing_carry, saved).flatten() {
                        let old = std::mem::replace(&mut obj, Zval::Object(Rc::clone(&n)));
                        if let Zval::Object(o) = &old {
                            let o = Rc::clone(o);
                            self.set_previous(&n, &o, old);
                        }
                    }
                }
                if r.is_finally {
                    self.frames[top].ext_mut().parked.get_or_insert_default().throws.push((r.start, obj));
                } else {
                    self.frames[top].stack.push(obj);
                }
                self.frames[top].ip = r.target as usize;
                // The routed handler holds the throwable now; the incoming error's
                // own clone of it drops here — a refcount decrement like any other.
                if let PhpError::Thrown(v) = &e {
                    self.gc_note(v);
                }
                return None;
            }
            if self.frames[top].ext().is_some_and(|e| e.parked.is_some()) {
                self.chain_parked(top, &obj, 0); // leaving the frame: every exception still parked in it is superseded
            }
            if top == floor {
                // The floor frame had no matching handler: propagate. Stash the
                // *synthesized* throwable — its `trace` was captured above, while the
                // frames (incl. the callee whose argument check failed) were still
                // live — so `render_fatal` can show the real stack even though the
                // frames are gone by then. Keep the deepest capture (store once); a
                // later catch clears it. The floor frame is left for the caller.
                // (S-195 lot 83) Out of a generator from inside a `yield from`: what the delegation held dies with the
                // frame still standing, and what a destructor throws takes the exception in flight as `previous`.
                if let Some(n) = self.yield_from_dies(top) {
                    if let Zval::Object(o) = &obj {
                        let o = Rc::clone(o);
                        self.set_previous(&n, &o, obj);
                    }
                    if let PhpError::Thrown(v) = &e {
                        self.gc_note(v);
                    }
                    self.uncaught_throwable = None;
                    return self.unwind(PhpError::Thrown(Zval::Object(n)), floor);
                }
                let last = self.frames[top].stack.last().cloned();
                self.ctor_failed(&self.frames[top].func.ops, faulting, last.as_ref());
                drop(last);
                // (lot 57) Out of the script: the temporaries of the statement at fault die before the Fatal is shown.
                if top == 0 {
                    if let Some(n) = self.main_temps_die(faulting) {
                        if let Zval::Object(o) = &obj {
                            let o = Rc::clone(o);
                            self.set_previous(&n, &o, obj);
                        }
                        if let PhpError::Thrown(v) = &e {
                            self.gc_note(v);
                        }
                        self.uncaught_throwable = None;
                        return self.unwind(PhpError::Thrown(Zval::Object(n)), floor);
                    }
                }
                if self.uncaught_throwable.is_none() && !self.is_fiber_exit(&obj) {
                    self.uncaught_throwable = Some(obj); // (lot 86) never the signal that closes a fiber: it is not what the script dies of
                }
                return Some(e);
            }
            // An unwound frame drops its locals/stack/iterators without running
            // `Ret` — note everything it held, exactly like the `Ret` hook does.
            // Its magic/hook guards release too: a hook that THREW must not
            // leave its property guarded (later writes would silently bypass
            // the hook — XSLTProcessor::$maxTemplateDepth validation).
            let dead = self.frames.pop().expect("unwound frame above floor");
            let saved = self.landing_carry.replace(None);
            let dtor = dead.flags.get(super::FrameFlags::IN_DESTRUCTOR);
            self.kill_unwound(dead);
            if dtor { self.dtor_thrown_out(); } // (lot 57) the sweep its launch interrupted ends here
            // (S-195 cure 93) A destructor of what the frame held threw: its exception takes the one in flight as
            // `previous` and goes on unwinding in its place (Zend: zend_exception_set_previous in the frame cleanup).
            if let Some(n) = std::mem::replace(&mut self.landing_carry, saved).flatten() {
                if let Zval::Object(o) = &obj {
                    let o = Rc::clone(o);
                    self.set_previous(&n, &o, obj);
                }
                if let PhpError::Thrown(v) = &e {
                    self.gc_note(v);
                }
                self.uncaught_throwable = None;
                return self.unwind(PhpError::Thrown(Zval::Object(n)), floor);
            }
        }
    }

    /// (S-195 lot 57) An exception leaves the script uncaught. Zend frees the live temporaries of the statement at
    /// fault (operands, open loops) before it reports the error — their destructors run with that statement as the
    /// caller, and what one throws takes the uncaught exception as `previous`. The variables wait for shutdown.
    /// Returns the Throwable a destructor threw, if any.
    #[cold]
    #[inline(never)]
    fn main_temps_die(&mut self, faulting: usize) -> Option<Rc<RefCell<php_types::Object>>> {
        if self.final_flush || (self.frames[0].stack.is_empty() && self.frames[0].iters.is_empty()) {
            return None;
        }
        let (stack, iters) = (std::mem::take(&mut self.frames[0].stack), std::mem::take(&mut self.frames[0].iters));
        let from = self.gc_buf.len();
        let saved = self.landing_carry.replace(None);
        let func = self.frames[0].func;
        self.gc_note_unwound(stack, iters, &func.ops, faulting, Some(from));
        // (lot 85) A generator an open loop was the last holder of is destroyed here too: its `finally` blocks run
        // ahead of the «Uncaught» message, and what one throws is carried like a destructor's.
        let r = self.gen_reap();
        self.landing_threw(r);
        self.sweep_at_landing(Vec::new(), from);
        std::mem::replace(&mut self.landing_carry, saved).flatten()
    }

    /// (S-195 lot 83) The note of a value an aborted `yield from` held: put at the end of the buffer even when it
    /// stood there already (noted at its birth), so that the sweep of this landing takes it as its own.
    fn yf_note(&mut self, v: &Zval) {
        if let Zval::Object(o) = v {
            let o = Rc::clone(o);
            self.gc_unbuffer(&o);
        }
        self.gc_note(v);
    }

    /// (S-195 lot 83) The `yield from` of the frame `top`, aborted by an exception that leaves it: its delegate loses
    /// the frame's reference now. Returns the Throwable a destructor threw, if any.
    #[cold]
    #[inline(never)]
    fn yield_from_dies(&mut self, top: usize) -> Option<Rc<RefCell<php_types::Object>>> {
        let yf = self.frames[top].ext_opt_mut().and_then(|e| e.yield_from.take())?;
        let from = self.gc_buf.len();
        let saved = self.landing_carry.replace(None);
        match yf {
            super::YieldFromState::Gen { rc, .. } => self.gc_note(&Zval::Generator(rc)),
            super::YieldFromState::Array { entries, .. } => entries.iter().for_each(|(k, v)| { self.gc_note(k); self.yf_note(v); }),
            super::YieldFromState::Iter { it, .. } => self.yf_note(&it),
        }
        self.sweep_at_landing(Vec::new(), from);
        std::mem::replace(&mut self.landing_carry, saved).flatten()
    }

    /// The synchronous sweep of a landing ended with an error. While `unwind` kills a frame the Throwable is kept
    /// (a later one carries the earlier as `previous`); anywhere else it is dropped, as before.
    #[cold]
    #[inline(never)]
    pub(super) fn landing_threw(&mut self, r: Result<(), PhpError>) {
        let Err(e) = r else { return };
        if self.landing_carry.is_none() {
            return;
        }
        // (lot 57) An engine error keeps the Throwable made where it was raised (its line, its trace): the nested run stashed it.
        let made = if matches!(e, PhpError::Thrown(_) | PhpError::Exit(_) | PhpError::FatalAt { .. }) { None } else { self.premade(&e) };
        let Some(Zval::Object(n)) = made.or_else(|| self.error_to_throwable(&e)) else { return };
        if let Some(old) = self.landing_carry.replace(Some(Rc::clone(&n))).flatten() {
            self.set_previous(&n, &old, Zval::Object(Rc::clone(&old)));
        }
    }

    /// The death of a frame an exception leaves — in `unwind`'s loop, or the floor frame of a nested run that its driver
    /// drops: its guards are released and what it held is noted in the order of Zend's cleanup (`gc_note_unwound`).
    pub(super) fn kill_unwound(&mut self, mut dead: super::Frame<'m>) {
        if dead.bridge_caller().is_some() { self.frames.push(dead); self.unit_rebind(self.frames.len() - 1); dead = self.frames.pop().expect("the unit frame"); } // (cure 125)
        if let Some(e) = dead.ext() {
            for key in &e.guard_release {
                self.magic_guard.remove(key);
            }
        }
        let (stack, iters) = (std::mem::take(&mut dead.stack), std::mem::take(&mut dead.iters));
        // The operands and loops of the faulting statement first, then the locals in slot order (the variadic pack last),
        // each destroyed before the next is released.
        let from = self.gc_buf.len();
        self.gc_note_unwound(stack, iters, &dead.func.ops, dead.ip.saturating_sub(1), Some(from));
        if let Some(p) = dead.ext_opt_mut().and_then(|e| e.parked.take()) {
            self.gc_note_parked(&p);
            drop(p);
            self.sweep_at_kill(from);
        }
        let vs = dead.func.variadic_slot.map_or(usize::MAX, |s| s as usize);
        for i in (0..dead.slots.len()).filter(|&i| i != vs).chain((vs < dead.slots.len()).then_some(vs)) {
            if matches!(dead.slots[i], Zval::Null) { continue; }
            let v = std::mem::replace(&mut dead.slots[i], Zval::Null);
            self.gc_note_dying(&v);
            drop(v);
            if !self.gen_dying.is_empty() { let _ = self.gen_reap(); }
            self.sweep_at_kill(from);
        }
        // The frame of an eval/include BORROWS the `$this` of the frame that runs it, which stands below and notes it at its
        // own death: noted here, it was a candidate of an earlier landing and that one's sweep passed it by (S-195 p.96).
        if dead.bridge_caller().is_some() { dead.this = None; }
        self.gc_note_frame(&mut dead);
        self.recycle_frame(dead);
        // What only the dead frame held is destroyed NOW, frame by frame, as Zend does while it unwinds — before the
        // handler runs, and while a builtin up the Rust stack still holds its own arguments (PHP's trace would keep those).
        self.sweep_at_kill(from);
    }

    /// Convert an uncaught [`PhpError`] to the Throwable object a
    /// `set_exception_handler` receives: a thrown object is itself; an engine error
    /// is synthesized into its prelude class; `exit` / a non-object throw have no
    /// object (`None`). Mirrors the resolution in [`Self::unwind`].
    pub(super) fn error_to_throwable(&mut self, e: &PhpError) -> Option<Zval> {
        match e {
            PhpError::Thrown(v) if matches!(v, Zval::Object(_)) => Some(v.clone()),
            PhpError::Exit(_) | PhpError::FatalAt { .. } | PhpError::Thrown(_) => None,
            engine => {
                let name = engine.class_name().to_ascii_lowercase();
                let msg = engine.message().to_owned();
                let cid = self.class_index.get(name.as_bytes()).copied()?;
                self.synthesize_throwable(cid, &msg).ok()
            }
        }
    }

    /// Route an uncaught throwable to the active `set_exception_handler` (Session 1b):
    /// flush pending diagnostics, then invoke the handler with the throwable. Returns
    /// `true` when a handler ran to completion (the script then ends with no fatal
    /// banner); `false` if there is no handler, the error is not a throwable, or the
    /// handler itself errored (the original fatal is reported instead).
    /// S-78.1.4 (A-TH8): `pub` SAPI surface — the worker pool routes uncaught
    /// throwables through the same path as the CLI main (a script with a
    /// set_exception_handler must not grow a banner over HTTP).
    pub fn handle_uncaught_exception(&mut self, e: &PhpError) -> bool {
        self.uncaught_to_handler(e).is_none()
    }

    /// [`Self::handle_uncaught_exception`], `None`, or the error nobody handled. No handler is active while the handler runs: one
    /// it installs receives what it throws, and after a throw nobody handled none is left (lot 96; Zend's zend_user_exception_handler).
    pub(super) fn uncaught_to_handler(&mut self, e: &PhpError) -> Option<PhpError> {
        let mut e = e.clone();
        for _ in 0..MAX_CALL_DEPTH {
        let handler = match self.exception_handlers.last() {
            None | Some(Zval::Null) => return Some(e),
            Some(h) => h.clone(),
        };
        let Some(obj) = self.error_to_throwable(&e) else {
            return Some(e);
        };
        self.exception_handlers.push(Zval::Null);
        let line = self.fatal_line;
        // Reached only after `final_flush` is set, so routing is skipped and this
        // never errs; the now-fallible signature is discharged with `let _`.
        let _ = self.flush_diags(line);
        match self.call_callable(handler, vec![obj]) {
            Ok(_) => {
                if matches!(self.exception_handlers.last(), Some(Zval::Null)) { self.exception_handlers.pop(); }
                return None;
            }
            // (S-195 cure 94) `exit` inside the handler ends the script there, with its code: handled.
            Err(PhpError::Exit(code)) => {
                self.late_exit = Some(code);
                return None;
            }
            Err(thrown) => e = thrown,
        }
        }
        Some(PhpError::Error(format!("Maximum call stack depth of {MAX_CALL_DEPTH} exceeded"))) // (each handler puts back the one before)
    }

    /// Build a Throwable object of `cid` carrying `message`, used to materialise
    /// an engine error (`TypeError`, `DivisionByZeroError`, …) so it can be
    /// offered to a `catch` (EXC-3a). Mirrors `eval::synthesize_throwable`:
    /// allocates the instance (prop defaults + `info` + id, via `alloc_object`)
    /// **without** running a constructor, then overwrites `message` directly.
    /// `line`/`file`/`trace` stay at their prelude defaults here — they are
    /// filled by the line-tracking (EXC-3b) and stack-trace (EXC-3c) steps.
    pub(super) fn synthesize_throwable(&mut self, cid: ClassId, message: &str) -> Result<Zval, PhpError> {
        self.synthesize_throwable_at(cid, message, None)
    }

    /// Like [`Self::synthesize_throwable`] but with an explicit `(file, line)`
    /// override for `getFile()`/`getLine()` — used by an argument/return TypeError,
    /// whose throwable reports the callee's *definition* site, not the faulting op.
    /// Where a Throwable made now is located: the running frame — or, when that is a function of the prelude (it stands
    /// for an internal one, which has no file), the nearest frame that is not, as Zend does (S-195 p.96).
    pub(super) fn throwable_site(&self) -> (Vec<u8>, u32) {
        let mut k = self.frames.len() - 1;
        while k > 0 && self.frames[k].func.file.as_ref() == b"prelude" { k -= 1; }
        (self.frame_file(k).to_vec(), self.cur_line(k))
    }

    pub(super) fn synthesize_throwable_at(
        &mut self,
        cid: ClassId,
        message: &str,
        loc: Option<(Vec<u8>, u32)>,
    ) -> Result<Zval, PhpError> {
        let scrubbed = php_types::anon_scrub(message);
        let message = scrubbed.as_deref().unwrap_or(message);
        let value = self.alloc_object(cid)?;
        // The line of the op that faulted (`ip-1` in the faulting frame), the
        // module's file, and the current stack trace — mirroring
        // `eval::synthesize_throwable` (EXC-3b/3c). An explicit `loc` overrides the
        // first two (the definition site of a type error).
        let (file, line) = match loc {
            Some((f, l)) => (f, l),
            None => self.throwable_site(),
        };
        let (trace, trace_string) = self.capture_trace(); let trace = self.seal_sensitive(trace);
        if let Zval::Object(o) = &value {
            let mut b = o.borrow_mut();
            b.props
                .set(b"message", Zval::Str(PhpStr::new(message.as_bytes().to_vec())));
            b.props.set(b"line", Zval::Long(line as i64));
            b.props
                .set(b"file", Zval::Str(PhpStr::new(file)));
            b.props.set(self.host_prop_key(cid, b"trace").as_slice(), trace);
            b.props
                .set(self.host_prop_key(cid, b"traceString").as_slice(), Zval::Str(PhpStr::new(trace_string)));
        }
        Ok(value)
    }
}
