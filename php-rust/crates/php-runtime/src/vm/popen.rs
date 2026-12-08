//! `popen()` / `pclose()`: `/bin/sh -c CMD` with its stdout (mode r) or stdin
//! (mode w) as a stream resource; the child is kept per resource id until
//! `pclose` drops the pipe and reaps it (exit code, or the terminating signal
//! number, like `FG(pclose_ret)`).

use std::cell::RefCell;
use std::collections::HashMap as StdHashMap;
use std::os::unix::ffi::OsStrExt;
use std::os::unix::process::ExitStatusExt;
use std::process::{Child, Command, Stdio};

use super::*;

thread_local! {
    static CHILDREN: RefCell<StdHashMap<u32, Child>> = RefCell::new(StdHashMap::new());
}

impl Vm<'_> {
    pub(super) fn ho_popen(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let s = |vm: &mut Self, i: usize| {
            args.get(i).map(|a| convert::to_zstr_cast(&a.deref_clone(), &mut vm.diags).as_bytes().to_vec()).unwrap_or_default()
        };
        let (cmd, mode) = (s(self, 0), s(self, 1));
        if mode.is_empty() {
            self.diags.push(Diag::Warning(format!("popen({},): Invalid argument", String::from_utf8_lossy(&cmd))));
            return Ok(Zval::Bool(false));
        }
        let read = match mode.as_slice() {
            b"r" | b"rb" => true,
            b"w" | b"wb" => false,
            _ => {
                return Err(PhpError::ValueError(
                    "popen(): Argument #2 ($mode) must be one of \"r\", \"rb\", \"w\", or \"wb\"".into(),
                ))
            }
        };
        let mut c = Command::new("/bin/sh");
        c.arg("-c").arg(std::ffi::OsStr::from_bytes(&cmd));
        if read {
            c.stdout(Stdio::piped());
        } else {
            c.stdin(Stdio::piped());
        }
        let mut child = match c.spawn() {
            Ok(ch) => ch,
            Err(e) => {
                self.diags.push(Diag::Warning(format!("popen({},{}): {e}", String::from_utf8_lossy(&cmd), String::from_utf8_lossy(&mode))));
                return Ok(Zval::Bool(false));
            }
        };
        let backend = match (read, child.stdout.take(), child.stdin.take()) {
            (true, Some(out), _) => StreamBackend::ChildStdout(out),
            (false, _, Some(inp)) => StreamBackend::ChildStdin(inp),
            _ => return Ok(Zval::Bool(false)),
        };
        let stream = Stream {
            backend,
            readable: read,
            writable: !read,
            eof: false,
            uri: Vec::new(),
            mode,
            eof_on_exhaust: false,
            filters: None,
        };
        let res = self.alloc_resource(stream);
        if let Zval::Resource(r) = &res {
            let id = r.borrow().id;
            CHILDREN.with(|m| m.borrow_mut().insert(id, child));
        }
        Ok(res)
    }

    pub(super) fn ho_pclose(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let r = match args.first().map(|a| a.deref_clone()) {
            Some(Zval::Resource(r)) if matches!(r.borrow().kind, ResKind::Stream(_)) => r,
            Some(Zval::Resource(_)) => {
                return Err(PhpError::TypeError("pclose(): Argument #1 ($handle) must be an open stream resource".into()))
            }
            Some(v) => {
                return Err(PhpError::TypeError(format!(
                    "pclose(): Argument #1 ($handle) must be of type resource, {} given",
                    v.type_name_for_error()
                )))
            }
            None => return Err(PhpError::ArgumentCountError("pclose() expects exactly 1 argument, 0 given".into())),
        };
        let id = r.borrow().id;
        r.borrow_mut().kind = ResKind::Closed; // drops the pipe: the child sees EOF / EPIPE
        let Some(mut child) = CHILDREN.with(|m| m.borrow_mut().remove(&id)) else { return Ok(Zval::Long(0)) };
        Ok(Zval::Long(match child.wait() {
            Ok(st) => st.code().or_else(|| st.signal()).unwrap_or(-1) as i64,
            Err(_) => -1,
        }))
    }
}
