//! S-195, lot 20 — ext/pcntl: `pcntl_wait`, `pcntl_waitpid`, `pcntl_waitid` (results by reference), from
//! `ext/pcntl/pcntl.c` of PHP 8.5.7. Generato con assistenza AI (Claude Fable 5.2).

use super::*;

fn put(a: &mut PhpArray, k: &str, v: i64) {
    a.insert(php_types::Key::Str(PhpStr::new(k.as_bytes().to_vec())), Zval::Long(v));
}

fn last_error() {
    crate::builtin::PCNTL_LAST_ERROR.with(|c| c.set(std::io::Error::last_os_error().raw_os_error().unwrap_or(0)));
}

impl<'m> Vm<'m> {
    fn wait_long(&mut self, args: &[Zval], i: usize) -> i64 {
        args.get(i).map(|v| convert::to_long_cast(&v.deref_clone(), &mut self.diags)).unwrap_or(0)
    }

    /// `pcntl_waitpid($pid, &$status, $flags = 0, &$rusage = [])` and `pcntl_wait(&$status, $flags = 0, &$rusage = [])`:
    /// (child id, status, resource usage — empty unless a child was reaped).
    pub(in crate::vm) fn ho_pcntl_wait(&mut self, name: &[u8], args: Vec<Zval>) -> Result<(Zval, Zval, Option<Zval>), PhpError> {
        let by_pid = name == b"pcntl_waitpid";
        let (pid, at) = if by_pid { (self.wait_long(&args, 0), 1) } else { (-1, 0) };
        let mut status = self.wait_long(&args, at) as libc::c_int;
        let options = self.wait_long(&args, at + 1);
        // SAFETY: wait4 fills the two structs it is given.
        let mut ru: libc::rusage = unsafe { std::mem::zeroed() };
        let child = unsafe { libc::wait4(pid as libc::pid_t, &mut status, options as libc::c_int, &mut ru) };
        if child < 0 {
            last_error();
        }
        let mut usage = PhpArray::new();
        if child > 0 {
            put(&mut usage, "ru_oublock", ru.ru_oublock as i64);
            put(&mut usage, "ru_inblock", ru.ru_inblock as i64);
            put(&mut usage, "ru_msgsnd", ru.ru_msgsnd as i64);
            put(&mut usage, "ru_msgrcv", ru.ru_msgrcv as i64);
            put(&mut usage, "ru_maxrss", ru.ru_maxrss as i64);
            put(&mut usage, "ru_ixrss", ru.ru_ixrss as i64);
            put(&mut usage, "ru_idrss", ru.ru_idrss as i64);
            put(&mut usage, "ru_minflt", ru.ru_minflt as i64);
            put(&mut usage, "ru_majflt", ru.ru_majflt as i64);
            put(&mut usage, "ru_nsignals", ru.ru_nsignals as i64);
            put(&mut usage, "ru_nvcsw", ru.ru_nvcsw as i64);
            put(&mut usage, "ru_nivcsw", ru.ru_nivcsw as i64);
            put(&mut usage, "ru_nswap", ru.ru_nswap as i64);
            put(&mut usage, "ru_utime.tv_usec", ru.ru_utime.tv_usec as i64);
            put(&mut usage, "ru_utime.tv_sec", ru.ru_utime.tv_sec as i64);
            put(&mut usage, "ru_stime.tv_usec", ru.ru_stime.tv_usec as i64);
            put(&mut usage, "ru_stime.tv_sec", ru.ru_stime.tv_sec as i64);
        }
        Ok((Zval::Long(child as i64), Zval::Long(status as i64), Some(Zval::Array(Rc::new(usage)))))
    }

    /// `sleep` / `usleep` / `time_nanosleep`: VM-side so that a signal cuts the pause short (the libc calls return
    /// on EINTR) and its handler runs at this builtin's return when `pcntl_async_signals(true)`.
    pub(in crate::vm) fn ho_sleep(&mut self, name: &[u8], args: Vec<Zval>) -> Result<Zval, PhpError> {
        let a = self.wait_long(&args, 0);
        let fname = String::from_utf8_lossy(name).into_owned();
        if a < 0 {
            let par = match name { b"usleep" => "microseconds", _ => "seconds" };
            return Err(PhpError::ValueError(format!("{fname}(): Argument #1 (${par}) must be greater than or equal to 0")));
        }
        match name {
            // SAFETY: plain integers; both return early when a signal arrives.
            b"sleep" => Ok(Zval::Long(unsafe { libc::sleep(a as libc::c_uint) } as i64)),
            b"usleep" => {
                unsafe { libc::usleep(a as libc::useconds_t) };
                Ok(Zval::Null)
            }
            _ => {
                let ns = self.wait_long(&args, 1);
                if ns < 0 {
                    return Err(PhpError::ValueError("time_nanosleep(): Argument #2 ($nanoseconds) must be greater than or equal to 0".to_string()));
                }
                let req = libc::timespec { tv_sec: a as libc::time_t, tv_nsec: ns as libc::c_long };
                let mut rem = libc::timespec { tv_sec: 0, tv_nsec: 0 };
                // SAFETY: both pointers are valid for the call.
                if unsafe { libc::nanosleep(&req, &mut rem) } == 0 {
                    return Ok(Zval::Bool(true));
                }
                match std::io::Error::last_os_error().raw_os_error() {
                    Some(libc::EINTR) => {
                        let mut arr = PhpArray::new();
                        put(&mut arr, "seconds", rem.tv_sec as i64);
                        put(&mut arr, "nanoseconds", rem.tv_nsec as i64);
                        Ok(Zval::Array(Rc::new(arr)))
                    }
                    Some(libc::EINVAL) => Err(PhpError::ValueError("Nanoseconds was not in the range 0 to 999 999 999 or seconds was negative".to_string())),
                    _ => Ok(Zval::Bool(false)),
                }
            }
        }
    }

    /// `pcntl_waitid($idtype = P_ALL, $id = null, &$info = [], $flags = WEXITED)`: (bool, the child's siginfo).
    pub(in crate::vm) fn ho_pcntl_waitid(&mut self, args: Vec<Zval>) -> Result<(Zval, Zval), PhpError> {
        let idtype = self.wait_long(&args, 0);
        let id = self.wait_long(&args, 1);
        let options = if args.len() > 3 { self.wait_long(&args, 3) } else { libc::WEXITED as i64 };
        // SAFETY: waitid fills the struct it is given.
        let mut si: libc::siginfo_t = unsafe { std::mem::zeroed() };
        if unsafe { libc::waitid(idtype as libc::idtype_t, id as libc::id_t, &mut si, options as libc::c_int) } == -1 {
            last_error();
            return Ok((Zval::Bool(false), args.get(2).map(|v| v.deref_clone()).unwrap_or(Zval::Null)));
        }
        let mut info = PhpArray::new();
        put(&mut info, "signo", si.si_signo as i64);
        put(&mut info, "errno", si.si_errno as i64);
        put(&mut info, "code", si.si_code as i64);
        // SAFETY: plain field reads of a struct the kernel filled (or left zeroed).
        unsafe {
            put(&mut info, "status", si.si_status() as i64);
            put(&mut info, "pid", si.si_pid() as i64);
            put(&mut info, "uid", si.si_uid() as i64);
        }
        Ok((Zval::Bool(true), Zval::Array(Rc::new(info))))
    }
}
