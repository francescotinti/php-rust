//! ext/posix (S-195, lot 20): thin wrappers over libc, transcribed from `ext/posix/posix.c` of PHP 8.5.7 —
//! same failure shape (`false` + `posix_get_last_error()`), same warnings, same array layouts.
//! `posix_getpid` / `posix_geteuid` live in env.rs, `posix_kill` in the VM (signal delivery).
//! Generato con assistenza AI (Claude Fable 5.2).

use php_runtime::builtin::POSIX_LAST_ERROR;
use php_runtime::Ctx;
use php_types::{convert, Diag, Key, PhpArray, PhpError, PhpStr, ResKind, StreamBackend, Zval};
use std::ffi::{CStr, CString};
use std::rc::Rc;

type R = Result<Zval, PhpError>;
const INT_MAX: i64 = i32::MAX as i64;

pub(crate) fn errno() -> i32 {
    std::io::Error::last_os_error().raw_os_error().unwrap_or(0)
}

pub(crate) fn clear_errno() {
    // SAFETY: the thread's errno location is always valid.
    #[cfg(any(target_os = "macos", target_os = "ios", target_os = "freebsd"))]
    unsafe {
        *libc::__error() = 0;
    }
    #[cfg(any(target_os = "linux", target_os = "android"))]
    unsafe {
        *libc::__errno_location() = 0;
    }
}

fn set_err(e: i32) {
    POSIX_LAST_ERROR.with(|c| c.set(e));
}

/// `POSIX_G(last_error) = errno; RETURN_FALSE;`
fn fail() -> R {
    set_err(errno());
    Ok(Zval::Bool(false))
}

fn long(args: &[Zval], i: usize, ctx: &mut Ctx) -> i64 {
    args.get(i).map(|v| convert::to_long_cast(v, ctx.diags)).unwrap_or(0)
}

/// A plain `string` parameter as C sees it: cut at the first NUL.
fn path(args: &[Zval], i: usize, ctx: &mut Ctx) -> Option<CString> {
    let s = args.get(i).map(|v| ctx.to_zstr(v))?;
    let b = s.as_bytes();
    CString::new(b[..b.iter().position(|c| *c == 0).unwrap_or(b.len())].to_vec()).ok()
}

/// `Z_PARAM_PATH`: a name with a NUL byte is refused.
fn zpath(f: &str, par: &str, args: &[Zval], ctx: &mut Ctx) -> Result<CString, PhpError> {
    let bytes = args.first().map(|v| ctx.to_zstr(v).as_bytes().to_vec()).unwrap_or_default();
    CString::new(bytes).map_err(|_| PhpError::ValueError(format!("{f}(): Argument #1 (${par}) must not contain any null bytes")))
}

fn put(a: &mut PhpArray, k: &str, v: Zval) {
    a.insert(Key::from_bytes(k.as_bytes()), v);
}

/// A NUL-terminated C string as a PHP string.
///
/// # Safety
/// `p` must be non-null and point to a NUL-terminated string.
unsafe fn cstr(p: *const libc::c_char) -> Zval {
    Zval::Str(PhpStr::new(CStr::from_ptr(p).to_bytes().to_vec()))
}

fn arr(a: PhpArray) -> R {
    Ok(Zval::Array(Rc::new(a)))
}

fn pid_check(f: &str, n: usize, par: &str, v: i64, lower: i64) -> Result<(), PhpError> {
    if v < lower || v > INT_MAX {
        return Err(PhpError::ValueError(format!("{f}(): Argument #{n} (${par}) must be between {lower} and {INT_MAX}")));
    }
    Ok(())
}

macro_rules! ret_long {
    ($name:ident, $call:ident) => {
        pub fn $name(_args: &[Zval], _ctx: &mut Ctx) -> R {
            // SAFETY: no arguments, no failure mode that touches memory.
            Ok(Zval::Long(unsafe { libc::$call() } as i64))
        }
    };
}
ret_long!(posix_getppid, getppid);
ret_long!(posix_getuid, getuid);
ret_long!(posix_getgid, getgid);
ret_long!(posix_getegid, getegid);
ret_long!(posix_getpgrp, getpgrp);
ret_long!(posix_setsid, setsid);

macro_rules! single_arg {
    ($name:ident, $call:ident, $t:ty) => {
        pub fn $name(args: &[Zval], ctx: &mut Ctx) -> R {
            let v = long(args, 0, ctx);
            // SAFETY: a plain integer argument.
            if unsafe { libc::$call(v as $t) } < 0 {
                return fail();
            }
            Ok(Zval::Bool(true))
        }
    };
}
single_arg!(posix_setuid, setuid, libc::uid_t);
single_arg!(posix_setgid, setgid, libc::gid_t);
single_arg!(posix_seteuid, seteuid, libc::uid_t);
single_arg!(posix_setegid, setegid, libc::gid_t);

pub fn posix_getgroups(_args: &[Zval], _ctx: &mut Ctx) -> R {
    // SAFETY: a zero-sized query, then a buffer of the size the kernel asked for.
    let n = unsafe { libc::getgroups(0, std::ptr::null_mut()) };
    if n < 0 {
        return fail();
    }
    let mut list = vec![0 as libc::gid_t; n as usize];
    let n = unsafe { libc::getgroups(n, list.as_mut_ptr()) };
    if n < 0 {
        return fail();
    }
    let mut a = PhpArray::new();
    for g in &list[..n as usize] {
        let _ = a.append(Zval::Long(*g as i64));
    }
    arr(a)
}

pub fn posix_getlogin(_args: &[Zval], _ctx: &mut Ctx) -> R {
    // SAFETY: getlogin returns NULL or a NUL-terminated static string.
    let p = unsafe { libc::getlogin() };
    if p.is_null() {
        return fail();
    }
    Ok(unsafe { cstr(p) })
}

pub fn posix_setpgid(args: &[Zval], ctx: &mut Ctx) -> R {
    let (pid, pgid) = (long(args, 0, ctx), long(args, 1, ctx));
    pid_check("posix_setpgid", 1, "process_id", pid, 0)?;
    pid_check("posix_setpgid", 2, "process_group_id", pgid, 0)?;
    // SAFETY: plain integers.
    if unsafe { libc::setpgid(pid as libc::pid_t, pgid as libc::pid_t) } < 0 {
        return fail();
    }
    Ok(Zval::Bool(true))
}

pub fn posix_getpgid(args: &[Zval], ctx: &mut Ctx) -> R {
    // SAFETY: a plain integer.
    let v = unsafe { libc::getpgid(long(args, 0, ctx) as libc::pid_t) };
    if v < 0 {
        return fail();
    }
    Ok(Zval::Long(v as i64))
}

pub fn posix_getsid(args: &[Zval], ctx: &mut Ctx) -> R {
    let pid = long(args, 0, ctx);
    pid_check("posix_getsid", 1, "process_id", pid, 0)?;
    // SAFETY: a plain integer.
    let v = unsafe { libc::getsid(pid as libc::pid_t) };
    if v < 0 {
        return fail();
    }
    Ok(Zval::Long(v as i64))
}

pub fn posix_uname(_args: &[Zval], _ctx: &mut Ctx) -> R {
    // SAFETY: uname fills the struct it is given; the fields are NUL-terminated.
    let mut u: libc::utsname = unsafe { std::mem::zeroed() };
    if unsafe { libc::uname(&mut u) } < 0 {
        return fail();
    }
    let mut a = PhpArray::new();
    unsafe {
        put(&mut a, "sysname", cstr(u.sysname.as_ptr()));
        put(&mut a, "nodename", cstr(u.nodename.as_ptr()));
        put(&mut a, "release", cstr(u.release.as_ptr()));
        put(&mut a, "version", cstr(u.version.as_ptr()));
        put(&mut a, "machine", cstr(u.machine.as_ptr()));
    }
    arr(a)
}

pub fn posix_times(_args: &[Zval], _ctx: &mut Ctx) -> R {
    // SAFETY: times fills the struct it is given.
    let mut t: libc::tms = unsafe { std::mem::zeroed() };
    let ticks = unsafe { libc::times(&mut t) };
    if ticks == (-1i64) as libc::clock_t {
        return fail();
    }
    let mut a = PhpArray::new();
    put(&mut a, "ticks", Zval::Long(ticks as i64));
    put(&mut a, "utime", Zval::Long(t.tms_utime as i64));
    put(&mut a, "stime", Zval::Long(t.tms_stime as i64));
    put(&mut a, "cutime", Zval::Long(t.tms_cutime as i64));
    put(&mut a, "cstime", Zval::Long(t.tms_cstime as i64));
    arr(a)
}

extern "C" {
    /// POSIX `ctermid(3)` (the libc crate does not bind it).
    fn ctermid(s: *mut libc::c_char) -> *mut libc::c_char;
}

pub fn posix_ctermid(_args: &[Zval], _ctx: &mut Ctx) -> R {
    let mut buf = [0 as libc::c_char; 1024];
    // SAFETY: the buffer is at least L_ctermid long on every supported platform.
    if unsafe { ctermid(buf.as_mut_ptr()) }.is_null() {
        return fail();
    }
    Ok(unsafe { cstr(buf.as_ptr()) })
}

/// `php_posix_stream_get_fd`: the descriptor behind a stream resource; `None` after its warning.
fn stream_fd(f: &str, z: &Zval, ctx: &mut Ctx) -> Option<i64> {
    use std::os::fd::AsRawFd;
    let Zval::Resource(r) = z else { return None };
    let res = r.borrow();
    let ResKind::Stream(s) = &res.kind else { return None };
    match &s.backend {
        StreamBackend::Stdin => Some(0),
        StreamBackend::Stdout => Some(1),
        StreamBackend::Stderr => Some(2),
        StreamBackend::File(file) => Some(file.as_raw_fd() as i64),
        StreamBackend::Memory(_) => {
            let label = if s.uri.starts_with(b"php://temp") { "TEMP" } else { "MEMORY" };
            ctx.diags.push(Diag::Warning(format!("{f}(): Could not use stream of type '{label}'")));
            None
        }
        _ => None,
    }
}

/// `zend_parse_arg_long` in weak mode, for the `int|resource` descriptor of ttyname / isatty / fpathconf.
fn weak_long(f: &str, z: &Zval, ctx: &mut Ctx) -> Option<i64> {
    match z {
        Zval::Null => {
            ctx.diags.push(Diag::Deprecated(format!("{f}(): Passing null to parameter #1 ($file_descriptor) of type int is deprecated")));
            Some(0)
        }
        Zval::Long(n) => Some(*n),
        Zval::Bool(b) => Some(*b as i64),
        Zval::Double(d) if d.fract() == 0.0 && d.is_finite() => Some(*d as i64),
        Zval::Str(s) => std::str::from_utf8(s.as_bytes()).ok().and_then(|t| t.trim_start().parse::<i64>().ok()),
        Zval::Ref(c) => weak_long(f, &c.borrow(), ctx),
        _ => None,
    }
}

fn fd_range(f: &str, fd: i64, ctx: &mut Ctx) -> bool {
    if fd < 0 || fd > INT_MAX {
        ctx.diags.push(Diag::Warning(format!("{f}(): Argument #1 ($file_descriptor) must be between 0 and {INT_MAX}")));
        set_err(libc::EBADF);
        return false;
    }
    true
}

pub fn posix_ttyname(args: &[Zval], ctx: &mut Ctx) -> R {
    let Some(z) = args.first() else { return Ok(Zval::Bool(false)) };
    let fd = if matches!(z, Zval::Resource(_)) {
        match stream_fd("posix_ttyname", z, ctx) {
            Some(fd) => fd,
            None => return Ok(Zval::Bool(false)),
        }
    } else {
        let fd = match weak_long("posix_ttyname", z, ctx) {
            Some(fd) => fd,
            None => {
                ctx.diags.push(Diag::Warning(format!("posix_ttyname(): Argument #1 ($file_descriptor) must be of type int|resource, {} given", z.value_name_for_error())));
                convert::to_long_cast(z, ctx.diags)
            }
        };
        if !fd_range("posix_ttyname", fd, ctx) {
            return Ok(Zval::Bool(false));
        }
        fd
    };
    // SAFETY: ttyname returns NULL or a NUL-terminated static string.
    let p = unsafe { libc::ttyname(fd as libc::c_int) };
    if p.is_null() {
        return fail();
    }
    Ok(unsafe { cstr(p) })
}

pub fn posix_isatty(args: &[Zval], ctx: &mut Ctx) -> R {
    let Some(z) = args.first() else { return Ok(Zval::Bool(false)) };
    let fd = if matches!(z, Zval::Resource(_)) {
        match stream_fd("posix_isatty", z, ctx) {
            Some(fd) => fd,
            None => return Ok(Zval::Bool(false)),
        }
    } else {
        match weak_long("posix_isatty", z, ctx) {
            Some(fd) => fd,
            None => {
                ctx.diags.push(Diag::Warning(format!("posix_isatty(): Argument #1 ($file_descriptor) must be of type int|resource, {} given", z.value_name_for_error())));
                return Ok(Zval::Bool(false));
            }
        }
    };
    if !fd_range("posix_isatty", fd, ctx) {
        return Ok(Zval::Bool(false));
    }
    // SAFETY: a plain integer.
    if unsafe { libc::isatty(fd as libc::c_int) } != 0 {
        Ok(Zval::Bool(true))
    } else {
        fail()
    }
}

pub fn posix_getcwd(_args: &[Zval], _ctx: &mut Ctx) -> R {
    let mut buf = vec![0 as libc::c_char; libc::PATH_MAX as usize];
    // SAFETY: the buffer and its length agree.
    if unsafe { libc::getcwd(buf.as_mut_ptr(), buf.len()) }.is_null() {
        return fail();
    }
    Ok(unsafe { cstr(buf.as_ptr()) })
}

pub fn posix_mkfifo(args: &[Zval], ctx: &mut Ctx) -> R {
    let p = zpath("posix_mkfifo", "filename", args, ctx)?;
    let mode = long(args, 1, ctx);
    // SAFETY: a valid C string.
    if unsafe { libc::mkfifo(p.as_ptr(), mode as libc::mode_t) } < 0 {
        return fail();
    }
    Ok(Zval::Bool(true))
}

pub fn posix_mknod(args: &[Zval], ctx: &mut Ctx) -> R {
    let p = zpath("posix_mknod", "filename", args, ctx)?;
    let mode = long(args, 1, ctx);
    let (major, minor) = (long(args, 2, ctx), long(args, 3, ctx));
    let mut dev: libc::dev_t = 0;
    if mode & libc::S_IFCHR as i64 != 0 || mode & libc::S_IFBLK as i64 != 0 {
        if major == 0 {
            return Err(PhpError::ValueError("posix_mknod(): Argument #3 ($major) cannot be 0 for the POSIX_S_IFCHR and POSIX_S_IFBLK modes".to_string()));
        }
        dev = libc::makedev(major as _, minor as _);
    }
    // SAFETY: a valid C string.
    if unsafe { libc::mknod(p.as_ptr(), mode as libc::mode_t, dev) } < 0 {
        return fail();
    }
    Ok(Zval::Bool(true))
}

pub fn posix_access(args: &[Zval], ctx: &mut Ctx) -> R {
    let p = zpath("posix_access", "filename", args, ctx)?;
    let mode = long(args, 1, ctx);
    // `expand_filepath` refuses an empty name.
    if p.as_bytes().is_empty() {
        set_err(libc::EIO);
        return Ok(Zval::Bool(false));
    }
    // SAFETY: a valid C string.
    if unsafe { libc::access(p.as_ptr(), mode as libc::c_int) } != 0 {
        return fail();
    }
    Ok(Zval::Bool(true))
}

/// `php_posix_group_to_array`
///
/// # Safety
/// `g` must point to a valid `struct group`.
unsafe fn group_array(g: *const libc::group) -> R {
    let g = &*g;
    let mut a = PhpArray::new();
    put(&mut a, "name", cstr(g.gr_name));
    put(&mut a, "passwd", if g.gr_passwd.is_null() { Zval::Null } else { cstr(g.gr_passwd) });
    let mut members = PhpArray::new();
    let mut m = g.gr_mem;
    while !m.is_null() && !(*m).is_null() {
        let _ = members.append(cstr(*m));
        m = m.add(1);
    }
    put(&mut a, "members", Zval::Array(Rc::new(members)));
    put(&mut a, "gid", Zval::Long(g.gr_gid as i64));
    arr(a)
}

pub fn posix_getgrnam(args: &[Zval], ctx: &mut Ctx) -> R {
    let Some(name) = path(args, 0, ctx) else { return Ok(Zval::Bool(false)) };
    clear_errno();
    // SAFETY: a valid C string; the result is NULL or a static struct.
    let g = unsafe { libc::getgrnam(name.as_ptr()) };
    if g.is_null() {
        return fail();
    }
    unsafe { group_array(g) }
}

pub fn posix_getgrgid(args: &[Zval], ctx: &mut Ctx) -> R {
    let gid = long(args, 0, ctx);
    clear_errno();
    // SAFETY: the result is NULL or a static struct.
    let g = unsafe { libc::getgrgid(gid as libc::gid_t) };
    if g.is_null() {
        return fail();
    }
    unsafe { group_array(g) }
}

/// `php_posix_passwd_to_array`
///
/// # Safety
/// `pw` must point to a valid `struct passwd`.
unsafe fn passwd_array(pw: *const libc::passwd) -> R {
    let pw = &*pw;
    let mut a = PhpArray::new();
    put(&mut a, "name", cstr(pw.pw_name));
    put(&mut a, "passwd", cstr(pw.pw_passwd));
    put(&mut a, "uid", Zval::Long(pw.pw_uid as i64));
    put(&mut a, "gid", Zval::Long(pw.pw_gid as i64));
    put(&mut a, "gecos", cstr(pw.pw_gecos));
    put(&mut a, "dir", cstr(pw.pw_dir));
    put(&mut a, "shell", cstr(pw.pw_shell));
    arr(a)
}

pub fn posix_getpwnam(args: &[Zval], ctx: &mut Ctx) -> R {
    let Some(name) = path(args, 0, ctx) else { return Ok(Zval::Bool(false)) };
    clear_errno();
    // SAFETY: a valid C string; the result is NULL or a static struct.
    let pw = unsafe { libc::getpwnam(name.as_ptr()) };
    if pw.is_null() {
        return fail();
    }
    unsafe { passwd_array(pw) }
}

pub fn posix_getpwuid(args: &[Zval], ctx: &mut Ctx) -> R {
    let uid = long(args, 0, ctx);
    clear_errno();
    // SAFETY: the result is NULL or a static struct.
    let pw = unsafe { libc::getpwuid(uid as libc::uid_t) };
    if pw.is_null() {
        return fail();
    }
    unsafe { passwd_array(pw) }
}

/// The resource limits `posix_getrlimit()` lists, in php-src's order (those this platform defines).
const LIMITS: &[(libc::c_int, &str)] = &[
    (libc::RLIMIT_CORE as libc::c_int, "core"),
    (libc::RLIMIT_DATA as libc::c_int, "data"),
    (libc::RLIMIT_STACK as libc::c_int, "stack"),
    (libc::RLIMIT_AS as libc::c_int, "totalmem"),
    (libc::RLIMIT_RSS as libc::c_int, "rss"),
    (libc::RLIMIT_NPROC as libc::c_int, "maxproc"),
    (libc::RLIMIT_MEMLOCK as libc::c_int, "memlock"),
    (libc::RLIMIT_CPU as libc::c_int, "cpu"),
    (libc::RLIMIT_FSIZE as libc::c_int, "filesize"),
    (libc::RLIMIT_NOFILE as libc::c_int, "openfiles"),
];

fn limit_value(v: libc::rlim_t) -> Zval {
    if v == libc::RLIM_INFINITY {
        Zval::Str(PhpStr::new(b"unlimited".to_vec()))
    } else {
        Zval::Long(v as i64)
    }
}

pub fn posix_getrlimit(args: &[Zval], ctx: &mut Ctx) -> R {
    let mut rl = libc::rlimit { rlim_cur: 0, rlim_max: 0 };
    let mut a = PhpArray::new();
    match args.first() {
        None | Some(Zval::Null) => {
            for (limit, name) in LIMITS {
                // SAFETY: getrlimit fills the struct it is given.
                if unsafe { libc::getrlimit(*limit as _, &mut rl) } < 0 {
                    return fail();
                }
                put(&mut a, &format!("soft {name}"), limit_value(rl.rlim_cur));
                put(&mut a, &format!("hard {name}"), limit_value(rl.rlim_max));
            }
        }
        Some(_) => {
            let res = long(args, 0, ctx);
            // SAFETY: as above.
            if unsafe { libc::getrlimit(res as _, &mut rl) } < 0 {
                return fail();
            }
            let _ = a.append(limit_value(rl.rlim_cur));
            let _ = a.append(limit_value(rl.rlim_max));
        }
    }
    arr(a)
}

pub fn posix_setrlimit(args: &[Zval], ctx: &mut Ctx) -> R {
    let (res, cur, max) = (long(args, 0, ctx), long(args, 1, ctx), long(args, 2, ctx));
    if cur < -1 {
        return Err(PhpError::ValueError("posix_setrlimit(): Argument #2 ($soft_limit) must be greater or equal to -1".to_string()));
    }
    if max < -1 {
        return Err(PhpError::ValueError("posix_setrlimit(): Argument #3 ($hard_limit) must be greater or equal to -1".to_string()));
    }
    if max > -1 && cur > max {
        return Err(PhpError::ValueError(format!("posix_setrlimit(): Argument #2 ($soft_limit) must be lower or equal to {max}")));
    }
    let rl = libc::rlimit { rlim_cur: cur as libc::rlim_t, rlim_max: max as libc::rlim_t };
    // SAFETY: a valid struct.
    if unsafe { libc::setrlimit(res as _, &rl) } == -1 {
        return fail();
    }
    Ok(Zval::Bool(true))
}

pub fn posix_get_last_error(_args: &[Zval], _ctx: &mut Ctx) -> R {
    Ok(Zval::Long(POSIX_LAST_ERROR.with(|c| c.get()) as i64))
}

pub fn posix_strerror(args: &[Zval], ctx: &mut Ctx) -> R {
    let e = long(args, 0, ctx);
    // SAFETY: strerror returns a NUL-terminated string for any value.
    Ok(unsafe { cstr(libc::strerror(e as libc::c_int)) })
}

pub fn posix_initgroups(args: &[Zval], ctx: &mut Ctx) -> R {
    let Some(name) = path(args, 0, ctx) else { return Ok(Zval::Bool(false)) };
    let gid = long(args, 1, ctx);
    if name.as_bytes().is_empty() {
        return Ok(Zval::Bool(false));
    }
    // SAFETY: a valid C string.
    Ok(Zval::Bool(unsafe { libc::initgroups(name.as_ptr(), gid as _) } == 0))
}

pub fn posix_sysconf(args: &[Zval], ctx: &mut Ctx) -> R {
    let id = long(args, 0, ctx);
    // SAFETY: a plain integer.
    Ok(Zval::Long(unsafe { libc::sysconf(id as libc::c_int) } as i64))
}

pub fn posix_pathconf(args: &[Zval], ctx: &mut Ctx) -> R {
    let p = zpath("posix_pathconf", "path", args, ctx)?;
    let name = long(args, 1, ctx);
    if p.as_bytes().is_empty() {
        return Err(PhpError::ValueError("posix_pathconf(): Argument #1 ($path) must not be empty".to_string()));
    }
    clear_errno();
    // SAFETY: a valid C string.
    let ret = unsafe { libc::pathconf(p.as_ptr(), name as libc::c_int) };
    if ret < 0 && errno() != 0 {
        return fail();
    }
    Ok(Zval::Long(ret as i64))
}

pub fn posix_fpathconf(args: &[Zval], ctx: &mut Ctx) -> R {
    let Some(z) = args.first() else { return Ok(Zval::Bool(false)) };
    let name = long(args, 1, ctx);
    let fd = if matches!(z, Zval::Resource(_)) {
        match stream_fd("posix_fpathconf", z, ctx) {
            Some(fd) => fd,
            None => return Ok(Zval::Bool(false)),
        }
    } else {
        match weak_long("posix_fpathconf", z, ctx) {
            Some(fd) => fd,
            None => return Err(PhpError::TypeError(format!("posix_fpathconf(): Argument #1 ($file_descriptor) must be of type int|resource, {} given", z.value_name_for_error()))),
        }
    };
    if !fd_range("posix_fpathconf", fd, ctx) {
        return Ok(Zval::Bool(false));
    }
    clear_errno();
    // SAFETY: a plain integer.
    let ret = unsafe { libc::fpathconf(fd as libc::c_int, name as libc::c_int) };
    if ret < 0 && errno() != 0 {
        return fail();
    }
    Ok(Zval::Long(ret as i64))
}
