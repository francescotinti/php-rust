//! `fsync()` / `fdatasync()` (PHP 8.1): flush the stream, then sync its
//! descriptor. Only plain-file streams (and the process's stdout/stderr) can be
//! synced; anything else warns "Can't fsync this stream!" and returns false.
//! A sync that the OS refuses (e.g. stdout on a pipe) returns false silently,
//! as php-src does.

use std::io::Write;
use std::os::fd::AsFd;

use php_runtime::Ctx;
use php_types::{Diag, PhpError, StreamBackend, Zval};

use crate::file::stream_arg;

fn sync_fd(fd: std::os::fd::BorrowedFd<'_>, data_only: bool) -> bool {
    let Ok(owned) = fd.try_clone_to_owned() else { return false };
    let f = std::fs::File::from(owned);
    if data_only { f.sync_data().is_ok() } else { f.sync_all().is_ok() }
}

fn sync(argv: &[Zval], ctx: &mut Ctx, fname: &str, data_only: bool) -> Result<Zval, PhpError> {
    let r = stream_arg(argv, fname)?;
    let mut res = r.borrow_mut();
    let stream = res.as_stream_mut().expect("open stream checked in stream_arg");
    let ok = match &mut stream.backend {
        StreamBackend::File(f) => f.flush().is_ok() && sync_fd(f.as_fd(), data_only),
        StreamBackend::Stdout => {
            let mut o = std::io::stdout();
            o.flush().is_ok() && sync_fd(o.as_fd(), data_only)
        }
        StreamBackend::Stderr => sync_fd(std::io::stderr().as_fd(), data_only),
        _ => {
            ctx.diags.push(Diag::Warning(format!("{fname}(): Can't fsync this stream!")));
            false
        }
    };
    Ok(Zval::Bool(ok))
}

pub fn fsync(argv: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    sync(argv, ctx, "fsync", false)
}

pub fn fdatasync(argv: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    sync(argv, ctx, "fdatasync", true)
}
