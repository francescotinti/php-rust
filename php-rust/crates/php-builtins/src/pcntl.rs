//! ext/pcntl, the process side (S-195, lot 20): fork / exec / alarm / priority and the wait-status macros,
//! transcribed from `ext/pcntl/pcntl.c` of PHP 8.5.7. Signals and the `pcntl_wait*` family (by-reference
//! results) live in the VM. `pcntl_fork` and `pcntl_exec` act only in the one-shot `phpr` process: a server
//! worker or a test runner holds the script's output in memory, and a second copy of it (or its loss on exec)
//! would be wrong, so there they fail the way an unsupported platform does (ENOSYS).
//! Generato con assistenza AI (Claude Fable 5.2).

use crate::posix::{clear_errno, errno};
use php_runtime::builtin::PCNTL_LAST_ERROR;
use php_runtime::Ctx;
use php_types::{convert, Diag, Key, PhpError, PhpStr, Zval};
use std::ffi::{CStr, CString};

type R = Result<Zval, PhpError>;

fn set_err(e: i32) {
    PCNTL_LAST_ERROR.with(|c| c.set(e));
}

fn long(args: &[Zval], i: usize, ctx: &mut Ctx) -> i64 {
    args.get(i).map(|v| convert::to_long_cast(v, ctx.diags)).unwrap_or(0)
}

fn warn(ctx: &mut Ctx, f: &str, msg: String) {
    ctx.diags.push(Diag::Warning(format!("{f}(): {msg}")));
}

fn one_shot() -> bool {
    php_runtime::vm::cli_stream::enabled()
}

pub fn pcntl_fork(_args: &[Zval], ctx: &mut Ctx) -> R {
    if !one_shot() {
        set_err(libc::ENOSYS);
        warn(ctx, "pcntl_fork", format!("Error {}: Unimplemented", libc::ENOSYS));
        return Ok(Zval::Long(-1));
    }
    // SAFETY: the one-shot process writes its output through, so the child starts with nothing buffered twice.
    let id = unsafe { libc::fork() };
    if id == -1 {
        let e = errno();
        set_err(e);
        let msg = match e {
            libc::EAGAIN => format!("Error {e}: Reached the maximum limit of number of processes"),
            libc::ENOMEM => format!("Error {e}: Insufficient memory"),
            libc::ENOSYS => format!("Error {e}: Unimplemented"),
            libc::EBADF => format!("Error {e}: File descriptor concurrency issue"),
            _ => format!("Error {e}"),
        };
        warn(ctx, "pcntl_fork", msg);
    }
    Ok(Zval::Long(id as i64))
}

pub fn pcntl_alarm(args: &[Zval], ctx: &mut Ctx) -> R {
    let seconds = long(args, 0, ctx);
    // SAFETY: a plain integer.
    Ok(Zval::Long(unsafe { libc::alarm(seconds as libc::c_uint) } as i64))
}

macro_rules! status_bool {
    ($name:ident, $mac:ident) => {
        pub fn $name(args: &[Zval], ctx: &mut Ctx) -> R {
            Ok(Zval::Bool(libc::$mac(long(args, 0, ctx) as libc::c_int)))
        }
    };
}
status_bool!(pcntl_wifexited, WIFEXITED);
status_bool!(pcntl_wifstopped, WIFSTOPPED);
status_bool!(pcntl_wifsignaled, WIFSIGNALED);
status_bool!(pcntl_wifcontinued, WIFCONTINUED);

macro_rules! status_long {
    ($name:ident, $mac:ident) => {
        pub fn $name(args: &[Zval], ctx: &mut Ctx) -> R {
            Ok(Zval::Long(libc::$mac(long(args, 0, ctx) as libc::c_int) as i64))
        }
    };
}
status_long!(pcntl_wexitstatus, WEXITSTATUS);
status_long!(pcntl_wtermsig, WTERMSIG);
status_long!(pcntl_wstopsig, WSTOPSIG);

fn exec_failed(ctx: &mut Ctx, e: i32) -> R {
    set_err(e);
    // SAFETY: strerror returns a NUL-terminated string for any value.
    let text = unsafe { CStr::from_ptr(libc::strerror(e)) }.to_string_lossy().into_owned();
    warn(ctx, "pcntl_exec", format!("Error has occurred: (errno {e}) {text}"));
    Ok(Zval::Bool(false))
}

pub fn pcntl_exec(args: &[Zval], ctx: &mut Ctx) -> R {
    let path = args.first().map(|v| ctx.to_zstr(v).as_bytes().to_vec()).unwrap_or_default();
    let Ok(path) = CString::new(path) else {
        return Err(PhpError::ValueError("pcntl_exec(): Argument #1 ($path) must not contain any null bytes".to_string()));
    };
    let mut argv = vec![path.clone()];
    if let Some(Zval::Array(a)) = args.get(1) {
        for (_, v) in a.iter() {
            let Ok(s) = CString::new(ctx.to_zstr(v).as_bytes().to_vec()) else {
                return Err(PhpError::ValueError("pcntl_exec(): Argument #2 ($args) individual argument must not contain null bytes".to_string()));
            };
            argv.push(s);
        }
    }
    let mut envp: Option<Vec<CString>> = None;
    if let Some(Zval::Array(a)) = args.get(2) {
        let mut list = Vec::new();
        for (k, v) in a.iter() {
            let Ok(val) = CString::new(ctx.to_zstr(v).as_bytes().to_vec()) else {
                return Err(PhpError::ValueError("pcntl_exec(): Argument #3 ($env_vars) value for environment variable must not contain null bytes".to_string()));
            };
            let mut pair = match k {
                Key::Int(n) => n.to_string().into_bytes(),
                Key::Str(s) => s.as_bytes().to_vec(),
            };
            if pair.contains(&0) {
                return Err(PhpError::ValueError("pcntl_exec(): Argument #3 ($env_vars) name for environment variable must not contain null bytes".to_string()));
            }
            pair.push(b'=');
            pair.extend_from_slice(val.as_bytes());
            list.push(CString::new(pair).expect("checked for NUL"));
        }
        envp = Some(list);
    }
    if !one_shot() {
        return exec_failed(ctx, libc::ENOSYS);
    }
    let mut argv_p: Vec<*const libc::c_char> = argv.iter().map(|s| s.as_ptr()).collect();
    argv_p.push(std::ptr::null());
    // SAFETY: NULL-terminated arrays of valid C strings that outlive the call; exec returns only on failure.
    unsafe {
        match &envp {
            Some(list) => {
                let mut envp_p: Vec<*const libc::c_char> = list.iter().map(|s| s.as_ptr()).collect();
                envp_p.push(std::ptr::null());
                libc::execve(path.as_ptr(), argv_p.as_ptr(), envp_p.as_ptr());
            }
            None => {
                libc::execv(path.as_ptr(), argv_p.as_ptr());
            }
        }
    }
    exec_failed(ctx, errno())
}

pub fn pcntl_get_last_error(_args: &[Zval], _ctx: &mut Ctx) -> R {
    Ok(Zval::Long(PCNTL_LAST_ERROR.with(|c| c.get()) as i64))
}

pub fn pcntl_strerror(args: &[Zval], ctx: &mut Ctx) -> R {
    let e = long(args, 0, ctx);
    // SAFETY: strerror returns a NUL-terminated string for any value.
    Ok(Zval::Str(PhpStr::new(unsafe { CStr::from_ptr(libc::strerror(e as libc::c_int)) }.to_bytes().to_vec())))
}

const PRIO_DARWIN_THREAD: i64 = 3;
const PRIO_DARWIN_BG: i64 = 0x1000;

/// The `EINVAL` verdict of get/setpriority: `base` is the position of `$process_id` (`$mode` follows it).
fn prio_einval(f: &str, base: usize, who: i64, pid: i64, pri: Option<i64>) -> PhpError {
    let known = [libc::PRIO_PGRP as i64, libc::PRIO_USER as i64, libc::PRIO_PROCESS as i64];
    let msg = if !cfg!(target_os = "macos") {
        format!("{f}(): Argument #{} ($mode) must be one of PRIO_PGRP, PRIO_USER, or PRIO_PROCESS", base + 1)
    } else if !known.contains(&who) && who != PRIO_DARWIN_THREAD {
        format!("{f}(): Argument #{} ($mode) must be one of PRIO_PGRP, PRIO_USER, PRIO_PROCESS or PRIO_DARWIN_THREAD", base + 1)
    } else if who == PRIO_DARWIN_THREAD && pid != 0 {
        format!("{f}(): Argument #{base} ($process_id) must be 0 (zero) if PRIO_DARWIN_THREAD is provided as second parameter")
    } else if who == PRIO_DARWIN_THREAD && pri.is_some_and(|p| p != 0 && p != PRIO_DARWIN_BG) {
        format!("{f}(): Argument #1 ($priority) must be either 0 (zero) or PRIO_DARWIN_BG, for mode PRIO_DARWIN_THREAD")
    } else {
        format!("{f}(): Argument #{base} ($process_id) is not a valid process, process group, or user ID")
    };
    PhpError::ValueError(msg)
}

pub fn pcntl_getpriority(args: &[Zval], ctx: &mut Ctx) -> R {
    let pid = long(args, 0, ctx);
    let who = if args.len() > 1 { long(args, 1, ctx) } else { libc::PRIO_PROCESS as i64 };
    clear_errno();
    // SAFETY: plain integers.
    let pri = unsafe { libc::getpriority(who as _, pid as _) };
    let e = errno();
    if e != 0 {
        set_err(e);
        match e {
            libc::ESRCH => warn(ctx, "pcntl_getpriority", format!("Error {e}: No process was located using the given parameters")),
            libc::EINVAL => return Err(prio_einval("pcntl_getpriority", 1, who, pid, None)),
            _ => warn(ctx, "pcntl_getpriority", format!("Unknown error {e} has occurred")),
        }
        return Ok(Zval::Bool(false));
    }
    Ok(Zval::Long(pri as i64))
}

pub fn pcntl_setpriority(args: &[Zval], ctx: &mut Ctx) -> R {
    let pri = long(args, 0, ctx);
    let pid = long(args, 1, ctx);
    let who = if args.len() > 2 { long(args, 2, ctx) } else { libc::PRIO_PROCESS as i64 };
    // SAFETY: plain integers.
    if unsafe { libc::setpriority(who as _, pid as _, pri as libc::c_int) } != 0 {
        let e = errno();
        set_err(e);
        let f = "pcntl_setpriority";
        match e {
            libc::ESRCH => warn(ctx, f, format!("Error {e}: No process was located using the given parameters")),
            libc::EINVAL => return Err(prio_einval(f, 2, who, pid, Some(pri))),
            libc::EPERM => warn(ctx, f, format!("Error {e}: A process was located, but neither its effective nor real user ID matched the effective user ID of the caller")),
            libc::EACCES => warn(ctx, f, format!("Error {e}: Only a super user may attempt to increase the process priority")),
            _ => warn(ctx, f, format!("Unknown error {e} has occurred")),
        }
        return Ok(Zval::Bool(false));
    }
    Ok(Zval::Bool(true))
}
