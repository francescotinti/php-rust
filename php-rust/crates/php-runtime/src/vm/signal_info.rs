//! S-195, lot 20 — ext/pcntl: the `$siginfo` array of a signal handler, and Zend's fiber switch block.
//! Zend runs a PHP signal handler with fiber switches blocked (`zend_fiber_switch_block`): `Fiber::start()`,
//! `resume()`, `throw()` and `Fiber::suspend()` inside it throw «Cannot switch fibers in current execution context».
//! The handler receives `($signo, $siginfo)`: signo / errno / code, plus pid / uid (and status for SIGCHLD).

use super::*;
use std::cell::Cell;
use std::sync::atomic::{AtomicI64, Ordering};

/// Per signal, as the kernel reported it last: errno, code, pid, uid, status.
static INFO: [[AtomicI64; 5]; 64] = [const { [const { AtomicI64::new(0) }; 5] }; 64];

thread_local! {
    /// Depth of PHP signal handlers being run.
    static BLOCK: Cell<u32> = const { Cell::new(0) };
}

/// The C handler `pcntl_signal` installs (SA_SIGINFO): atomic stores only, the rest happens at dispatch time.
pub(in crate::vm) extern "C" fn pcntl_mark_info(signo: libc::c_int, info: *mut libc::siginfo_t, _ctx: *mut libc::c_void) {
    if (0..64).contains(&signo) {
        if !info.is_null() {
            // SAFETY: the kernel hands a valid siginfo_t to an SA_SIGINFO handler.
            let i = unsafe { &*info };
            let row = &INFO[signo as usize];
            row[0].store(i.si_errno as i64, Ordering::SeqCst);
            row[1].store(i.si_code as i64, Ordering::SeqCst);
            // SAFETY: plain field reads of the same valid struct.
            unsafe {
                row[2].store(i.si_pid() as i64, Ordering::SeqCst);
                row[3].store(i.si_uid() as i64, Ordering::SeqCst);
                row[4].store(i.si_status() as i64, Ordering::SeqCst);
            }
        }
        PENDING_SIGNALS.fetch_or(1u64 << signo, Ordering::SeqCst);
    }
}

pub(in crate::vm) fn fiber_switch_blocked() -> bool {
    BLOCK.with(|b| b.get() != 0)
}

impl<'m> Vm<'m> {
    /// Run one PHP signal handler: `($signo, $siginfo)`, fiber switches blocked for its whole run.
    pub(in crate::vm) fn signal_call(&mut self, handler: Zval, signo: i64) -> Result<(), PhpError> {
        let row = &INFO[signo as usize & 63];
        let get = |k: usize| Zval::Long(row[k].load(Ordering::SeqCst));
        let mut info = PhpArray::new();
        info.insert(php_types::Key::Str(PhpStr::new(b"signo".to_vec())), Zval::Long(signo));
        info.insert(php_types::Key::Str(PhpStr::new(b"errno".to_vec())), get(0));
        info.insert(php_types::Key::Str(PhpStr::new(b"code".to_vec())), get(1));
        let child = signo == libc::SIGCHLD as i64;
        if child {
            info.insert(php_types::Key::Str(PhpStr::new(b"status".to_vec())), get(4));
        }
        if child || signo == libc::SIGUSR1 as i64 || signo == libc::SIGUSR2 as i64 {
            info.insert(php_types::Key::Str(PhpStr::new(b"pid".to_vec())), get(2));
            info.insert(php_types::Key::Str(PhpStr::new(b"uid".to_vec())), get(3));
        }
        BLOCK.with(|b| b.set(b.get() + 1));
        let r = self.call_callable(handler, vec![Zval::Long(signo), Zval::Array(Rc::new(info))]);
        BLOCK.with(|b| b.set(b.get() - 1));
        r.map(|_| ())
    }
}
