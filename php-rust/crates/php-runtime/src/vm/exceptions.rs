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
        let mut chain = String::new();
        let (class, message, line, trace, file) = match throwable {
            Some(Zval::Object(o)) => {
                // Zend renders `__toString()`: the previous exceptions first,
                // innermost first, each followed by "Next".
                let mut prevs = Vec::new();
                let mut cur = o.clone();
                while prevs.len() < 10_000 {
                    let key = self.host_prop_key(cur.borrow().class_id as usize, b"previous");
                    let next = cur.borrow().props.get(key.as_slice()).cloned();
                    match next {
                        Some(Zval::Object(p)) if !Rc::ptr_eq(&p, &o) => { prevs.push(p.clone()); cur = p; }
                        _ => break,
                    }
                }
                for p in prevs.iter().rev() {
                    let (c, m, l, t, f) = self.throwable_parts(p, fault_line, &module_file);
                    let j = if c == "TypeError" && m.contains(", called in ") { " and defined in" } else { " in" };
                    let lbl = if m.is_empty() { c } else { format!("{c}: {m}") };
                    chain.push_str(&format!("{lbl}{j} {f}:{l}\nStack trace:\n{t}\n\nNext "));
                }
                self.throwable_parts(&o, fault_line, &module_file)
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
        // php_error_cb's error_filename: an empty file reads "Unknown" (bug50005).
        let tfile = if file.is_empty() { "Unknown".to_string() } else { file.to_string() };
        // Web SAPI: the log_errors line for the host's stderr (multiline —
        // continuation lines stay unstamped, like the oracle).
        if self.web && self.ini.get_bool(b"log_errors") {
            self.error_log.push(
                format!(
                    "PHP Fatal error:  {label}{joiner} {file}:{line}\nStack trace:\n\
                     {trace}\n  thrown in {tfile} on line {line}"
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
                esc_html(&format!("{label}{joiner} {file}:{line}\nStack trace:\n{trace}\n  thrown"));
            let block = format!(
                "<br />\n<b>Fatal error</b>:  {head} in <b>{tfile}</b> on line <b>{line}</b><br />\n"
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
            let block = format!(
                "\nFatal error: {label}{joiner} {file}:{line}\nStack trace:\n{trace}\n  \
                 thrown in {tfile} on line {line}\n"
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
        }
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
    /// A throwable leaving `@` regions abandons them (their `Op::SuppressEnd`
    /// is skipped): those opened at frame `from` or deeper — the frames the
    /// exception unwinds out of (in the catching frame itself, an open region
    /// must lie inside the `try`). Outer regions stay active, like Zend's
    /// live-range cleanup. Drops the diagnostics raised under the abandoned
    /// regions and restores the level END_SILENCE style, innermost first: a
    /// level changed inside the region survives (bug33771). `@` silences
    /// warnings, not engine errors / thrown objects (step 48).
    fn abandon_silence(&mut self, from: usize) {
        let keep = self.silence_saved.iter().position(|&(_, f)| f >= from).unwrap_or(self.silence_saved.len());
        if let Some(&outer) = self.suppress_marks.get(keep) {
            self.diags.truncate(outer);
            self.diags_rendered = self.diags_rendered.min(outer);
        }
        self.suppress_marks.truncate(keep);
        self.suppress_depth = self.suppress_depth.min(keep as u32);
        while self.silence_saved.len() > keep {
            let (saved, _) = self.silence_saved.pop().expect("len > keep");
            if self.error_level & !4437 == 0 && saved & !4437 != 0 {
                self.error_level = saved;
            }
        }
    }

    /// (class, message, line, trace, file) of a throwable object.
    fn throwable_parts(&self, o: &Rc<RefCell<php_types::Object>>, fault_line: Line, module_file: &str) -> (String, String, i64, String, String) {
        let module_file = module_file.to_string();
        let b = o.borrow();
        let class = String::from_utf8_lossy(b.class_name.as_bytes()).into_owned();
        let message = match b.props.get(b"message") {
            Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
            _ => String::new(),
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

    /// Zend's `zend_exception_set_previous`: `old` becomes the `previous` of
    /// the last exception in `new`'s chain — unless `old` is already in it, or
    /// some link of that chain is already one of `old`'s ancestors (a cycle).
    fn chain_previous(&mut self, new: &Zval, old: Zval) {
        let (Zval::Object(n), Zval::Object(o)) = (new, &old) else { return };
        // The fiber-destroy sentinel (the Fiber object itself) is Zend's
        // graceful-exit marker: never chained.
        if o.borrow().class_name.as_bytes().eq_ignore_ascii_case(b"Fiber") { return; }
        let prev_of = |vm: &mut Self, x: &Rc<RefCell<Object>>| {
            let key = vm.host_prop_key(x.borrow().class_id as usize, b"previous");
            let p = x.borrow().props.get(key.as_slice()).cloned();
            (key, p)
        };
        let mut ancestors = Vec::new();
        let mut anc = o.clone();
        for _ in 0..10_000 {
            match prev_of(self, &anc).1 {
                Some(Zval::Object(x)) => { ancestors.push(x.clone()); anc = x; }
                _ => break,
            }
        }
        let mut cur = n.clone();
        for _ in 0..10_000 {
            if Rc::ptr_eq(&cur, o) || ancestors.iter().any(|a| Rc::ptr_eq(a, &cur)) {
                return;
            }
            let (key, next) = prev_of(self, &cur);
            match next {
                Some(Zval::Object(x)) => cur = x,
                _ => {
                    cur.borrow_mut().props.set(&key, old);
                    return;
                }
            }
        }
    }

    pub(super) fn unwind(&mut self, e: PhpError, floor: usize) -> Option<PhpError> {
        log::debug!(
            target: "phpr::exc",
            "unwind: {} \"{}\" (floor {}, depth {})",
            e.class_name(),
            e.message(),
            floor,
            self.frames.len()
        );
        // Diagnostics still queued were raised BEFORE the fault (Zend emits them
        // at the faulting op's operand fetch): deliver them now, inside the try
        // region — a user error handler that throws supersedes `e` (bug64135).
        let mut e = e;
        if self.diags_rendered < self.diags.len() && !matches!(e, PhpError::Exit(_) | PhpError::FatalAt { .. }) {
            let line = self.cur_line(self.frames.len() - 1);
            if let Err(e2) = self.flush_diags(line) {
                e = e2;
            }
        }
        // The in-flight Throwable object. A user `throw` of an object is itself
        // (EXC-1). An engine error (EXC-3a) is resolved to its prelude class by
        // name and a Throwable is synthesized carrying its message; if the class
        // is absent or can't be instantiated, the original error propagates.
        // `Exit`, a hard fatal, and a thrown non-object stay uncatchable.
        let obj = match &e {
            PhpError::Thrown(v) if matches!(v, Zval::Object(_)) => v.clone(),
            PhpError::Exit(_) | PhpError::FatalAt { .. } | PhpError::Thrown(_) => return Some(e),
            engine => {
                let name = engine.class_name().to_ascii_lowercase();
                let msg = engine.message().to_owned();
                // An argument/return TypeError overrides its file/line with the
                // callee's definition site (step 14).
                let loc = engine.loc_override().map(|(f, l)| (f.to_vec(), l));
                match self.class_index.get(name.as_bytes()).copied() {
                    Some(cid) => match self.synthesize_throwable_at(cid, &msg, loc) {
                        Ok(v) => v,
                        Err(_) => {
                            self.abandon_silence(0);
                            return Some(e);
                        }
                    },
                    None => {
                        self.abandon_silence(0);
                        return Some(e);
                    }
                }
            }
        };
        loop {
            let top = self.frames.len() - 1;
            let faulting = self.frames[top].ip.saturating_sub(1);
            let region = self.frames[top]
                .func
                .exc_table
                .iter()
                .find(|r| faulting >= r.start as usize && faulting < r.end as usize)
                .copied();
            // Thrown inside a finally body with a parked exception: unless a try
            // nested in that body handles it, the parked one becomes `previous`.
            let in_finally = self.frames[top].ext_opt_mut().is_some_and(|x| x.pending_throw.is_some())
                .then(|| super::finally_chain::finally_body_at(self.frames[top].func, faulting)).flatten();
            if let Some((fs, fe)) = in_finally {
                if !region.is_some_and(|r| (r.start as usize) >= fs && (r.start as usize) < fe) {
                    if let Some(old) = self.frames[top].ext_opt_mut().and_then(|x| x.pending_throw.take()) {
                        self.chain_previous(&obj, old);
                    }
                }
            }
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
                let partial = std::mem::take(&mut self.frames[top].stack);
                for v in &partial {
                    self.gc_note(v);
                }
                drop(partial); // before the destructor probe below
                while self.frames[top].iters.len() > r.iters as usize {
                    let it = self.frames[top].iters.pop().expect("iter");
                    self.gc_note_iter(&it);
                }
                // An exception routed to a handler in this frame crossed (and
                // aborted) any in-flight `yield from` delegation — PHP treats
                // the yield-from expression as having thrown. Stale state here
                // would make the frame's NEXT `YieldFrom` take its re-entry
                // branch and swallow the fresh delegate (WP-57,
                // generator_yield_from_survives_caught_delegate_throw). The
                // dropped delegation loses its references like any other
                // holder — note them as possible roots.
                let stale_yf = self.frames[top].ext_opt_mut().and_then(|e| e.yield_from.take());
                match stale_yf {
                    Some(super::YieldFromState::Gen { rc, .. }) => {
                        self.gc_note(&Zval::Generator(rc));
                    }
                    Some(super::YieldFromState::Array { entries, .. }) => {
                        for (k, v) in &entries {
                            self.gc_note(k);
                            self.gc_note(v);
                        }
                    }
                    None => {}
                }
                if r.is_finally {
                    if let Some(old) = self.frames[top].ext_mut().pending_throw.replace(obj) {
                        self.gc_note(&old);
                    }
                } else {
                    // A new in-flight exception supersedes any exception parked by
                    // an earlier finally in this frame (e.g. a finally that threw).
                    if let Some(old) = self.frames[top].ext_opt_mut().filter(|_| in_finally.is_none()).and_then(|e| e.pending_throw.take()) {
                        self.gc_note(&old);
                    }
                    self.frames[top].stack.push(obj);
                }
                let orig_ip = std::mem::replace(&mut self.frames[top].ip, r.target as usize);
                // The routed handler holds the throwable now; the incoming error's
                // own clone of it drops here — a refcount decrement like any other.
                if let PhpError::Thrown(v) = &e {
                    self.gc_note(v);
                }
                self.abandon_silence(top);
                // Zend destroys the unwound frames' locals (and the dropped
                // temporaries) before the handler runs: probe like `Ret` does.
                if let Err(e2) = self.gc_ret_probe(top) {
                    // A destructor threw: undo the handler entry and unwind
                    // the new exception from the original fault.
                    self.frames[top].ip = orig_ip;
                    let parked = if r.is_finally {
                        self.frames[top].ext_opt_mut().and_then(|x| x.pending_throw.take())
                    } else {
                        self.frames[top].stack.pop()
                    };
                    match (parked, &e2) {
                        (Some(v), PhpError::Thrown(n)) => self.chain_previous(n, v),
                        (Some(v), _) => self.gc_note(&v),
                        _ => {}
                    }
                    return self.unwind(e2, floor);
                }
                return None;
            }
            if top == floor {
                // The floor frame had no matching handler: propagate. Stash the
                // *synthesized* throwable — its `trace` was captured above, while the
                // frames (incl. the callee whose argument check failed) were still
                // live — so `render_fatal` can show the real stack even though the
                // frames are gone by then. Keep the deepest capture (store once); a
                // later catch clears it. The floor frame is left for the caller.
                if self.uncaught_throwable.is_none() {
                    self.uncaught_throwable = Some(obj);
                }
                self.abandon_silence(floor);
                return Some(e);
            }
            // An unwound frame drops its locals/stack/iterators without running
            // `Ret` — note everything it held, exactly like the `Ret` hook does.
            // Its magic/hook guards release too: a hook that THREW must not
            // leave its property guarded (later writes would silently bypass
            // the hook — XSLTProcessor::$maxTemplateDepth validation).
            let dead = self.frames.pop().expect("unwound frame above floor");
            // zend_object_store_ctor_failed: a constructor left by an exception
            // never gets its object's destructor run.
            if dead.flags.get(super::FrameFlags::NEW_CTOR) {
                if let Some(Zval::Object(o)) = dead.this.as_ref().filter(|t| object_class_id(t).is_some_and(|c| self.magic_method(c, 0).is_some())) {
                    let id = o.borrow().id;
                    self.destructed.insert(id);
                    o.borrow().gc.set_destructed(true);
                }
            }
            if let Some(e) = dead.ext() {
                for key in &e.guard_release {
                    self.magic_guard.remove(key);
                }
            }
            self.gc_note_frame(&dead);
            self.recycle_frame(dead);
        }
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
        self.route_uncaught(e.clone()).is_none()
    }

    /// Zend's `zend_user_exception_handler`: hand uncaught `e` to the active
    /// exception handler; `None` when handled, else the error left to render
    /// as the fatal (`e` itself without a handler, or what the handler threw).
    /// The handler is unset while it runs: one it sets meanwhile receives the
    /// handler's own exception; otherwise the old one is restored (GH-10695).
    pub fn route_uncaught(&mut self, e: PhpError) -> Option<PhpError> {
        let mut e = e;
        for _ in 0..64 {
            if self.exception_handlers.last().is_none_or(|h| matches!(h, Zval::Null | Zval::Undef)) {
                return Some(e);
            }
            // The throwable `unwind` stashed for `e` (its trace was captured
            // while the frames lived) is consumed here.
            let stash = self.uncaught_throwable.take();
            let obj = match (&e, stash) {
                (PhpError::Thrown(v @ Zval::Object(_)), _) => Some(v.clone()),
                (_, Some(s)) => Some(s),
                _ => self.error_to_throwable(&e),
            };
            let Some(obj) = obj else { return Some(e) };
            // Zend: the running handler is UNDEF, the old one sits on the stack
            // (a `restore_exception_handler()` inside drops it for good).
            let handler = self.exception_handlers.last().cloned().expect("handler");
            self.exception_handlers.push(Zval::Undef);
            let depth = self.exception_handlers.len();
            let line = self.fatal_line;
            // Reached only after `final_flush` is set, so routing is skipped and this
            // never errs; the now-fallible signature is discharged with `let _`.
            let _ = self.flush_diags(line);
            let r = self.call_engine_callback(handler, vec![obj]);
            let new_set = self.exception_handlers.len() > depth;
            if matches!(self.exception_handlers.last(), Some(Zval::Undef)) {
                self.exception_handlers.pop();
            }
            match r {
                Ok(_) => return None,
                Err(e2 @ (PhpError::Exit(_) | PhpError::FatalAt { .. })) => return Some(e2),
                Err(e2) if new_set => e = e2,
                Err(e2) => return Some(e2),
            }
        }
        Some(e)
    }

    /// Call `cb` the way the engine does (exception handler, shutdown
    /// function): its frame shows as called from `[internal function]`.
    pub(super) fn call_engine_callback(&mut self, cb: Zval, args: Vec<Zval>) -> Result<Zval, PhpError> {
        self.host_calls.push((self.frames.len(), b"", Vec::new()));
        let r = self.call_callable(cb, args);
        self.host_calls.pop();
        r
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
    pub(super) fn synthesize_throwable_at(
        &mut self,
        cid: ClassId,
        message: &str,
        loc: Option<(Vec<u8>, u32)>,
    ) -> Result<Zval, PhpError> {
        let message = &cut_anon_names(message);
        let value = self.alloc_object(cid)?;
        // The line of the op that faulted (`ip-1` in the faulting frame), the
        // module's file, and the current stack trace — mirroring
        // `eval::synthesize_throwable` (EXC-3b/3c). An explicit `loc` overrides the
        // first two (the definition site of a type error).
        let (file, line) = match loc {
            Some((f, l)) => (f, l),
            None => {
                let top = self.frames.len() - 1;
                (self.frame_file(top).to_vec(), self.cur_line(top))
            }
        };
        let (trace, trace_string) = self.capture_trace();
        // Consumed: a kept record would hold the call's args (object lifetimes, ids).
        self.native_frame = None;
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

/// Zend formats engine messages with C `%s`, which stops an anonymous class's
/// name at its NUL: `class@anonymous\0/file.php:3$0` reads `class@anonymous`.
pub(super) fn cut_anon_names(msg: &str) -> std::borrow::Cow<'_, str> {
    if !msg.contains("@anonymous\0") {
        return std::borrow::Cow::Borrowed(msg);
    }
    let mut out = String::with_capacity(msg.len());
    let mut rest = msg;
    while let Some(p) = rest.find("@anonymous\0") {
        out.push_str(&rest[..p + "@anonymous".len()]);
        let tail = &rest[p + "@anonymous\0".len()..];
        // The generated suffix is `<file>:<line>$<hex>`.
        rest = match tail.find('$') {
            Some(d) => tail[d + 1..].trim_start_matches(|c: char| c.is_ascii_hexdigit()),
            None => "",
        };
    }
    out.push_str(rest);
    std::borrow::Cow::Owned(out)
}
