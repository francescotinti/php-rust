//! Small stream/timing builtins: `stream_supports_lock`,
//! `stream_set_write_buffer` (+ `set_file_buffer`), `stream_set_read_buffer`,
//! `time_nanosleep`, `time_sleep_until`.

use php_runtime::Ctx;
use php_types::{convert, Diag, PhpError, ResKind, StreamBackend, Zval};

/// The open stream behind argument #1, with PHP's two error shapes.
fn with_stream<T>(args: &[Zval], f: &str, g: impl FnOnce(&php_types::Stream) -> T) -> Result<T, PhpError> {
    match args.first() {
        Some(Zval::Resource(r)) => match &r.borrow().kind {
            ResKind::Stream(s) => Ok(g(s)),
            _ => Err(PhpError::TypeError(format!("{f}(): Argument #1 ($stream) must be an open stream resource"))),
        },
        Some(v) => Err(PhpError::TypeError(format!(
            "{f}(): Argument #1 ($stream) must be of type resource, {} given",
            v.type_name_for_error()
        ))),
        None => Err(PhpError::ArgumentCountError(format!("{f}() expects at least 1 argument, 0 given"))),
    }
}

/// Plain files, stdio and process pipes support flock; memory, sockets and
/// php://output do not.
pub fn stream_supports_lock(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    with_stream(args, "stream_supports_lock", |s| {
        Zval::Bool(matches!(
            s.backend,
            StreamBackend::File(_)
                | StreamBackend::Stdin
                | StreamBackend::Stdout
                | StreamBackend::Stderr
                | StreamBackend::ChildStdin(_)
                | StreamBackend::ChildStdout(_)
                | StreamBackend::ChildStderr(_)
        ))
    })
}

/// Only a `FILE*`-backed stream (popen) honours PHP_STREAM_OPTION_WRITE_BUFFER
/// (0); fd-based files, proc_open pipes, memory and sockets report EOF (-1).
fn write_buffer(args: &[Zval], f: &str) -> Result<Zval, PhpError> {
    let ok = with_stream(args, f, |s| {
        matches!(s.backend, StreamBackend::ChildStdin(_) | StreamBackend::ChildStdout(_)) && s.uri != b"pipe"
    })?;
    Ok(Zval::Long(if ok { 0 } else { -1 }))
}

pub fn stream_set_write_buffer(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    write_buffer(args, "stream_set_write_buffer")
}

pub fn set_file_buffer(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    write_buffer(args, "set_file_buffer")
}

/// The read buffer is a stream-layer setting: always accepted.
pub fn stream_set_read_buffer(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    with_stream(args, "stream_set_read_buffer", |_| Zval::Long(0))
}

pub fn time_nanosleep(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let secs = convert::to_long_cast(args.first().unwrap_or(&Zval::Long(0)), ctx.diags);
    let nanos = convert::to_long_cast(args.get(1).unwrap_or(&Zval::Long(0)), ctx.diags);
    if secs < 0 {
        return Err(PhpError::ValueError("time_nanosleep(): Argument #1 ($seconds) must be greater than or equal to 0".into()));
    }
    if nanos < 0 {
        return Err(PhpError::ValueError("time_nanosleep(): Argument #2 ($nanoseconds) must be greater than or equal to 0".into()));
    }
    if nanos > 999_999_999 {
        return Err(PhpError::ValueError("Nanoseconds was not in the range 0 to 999 999 999 or seconds was negative".into()));
    }
    std::thread::sleep(std::time::Duration::new(secs as u64, nanos as u32));
    Ok(Zval::Bool(true))
}

pub fn time_sleep_until(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let target = convert::to_double(args.first().unwrap_or(&Zval::Long(0)));
    let now = std::time::SystemTime::now().duration_since(std::time::UNIX_EPOCH).map_or(0.0, |d| d.as_secs_f64());
    if target < now {
        ctx.diags.push(Diag::Warning(
            "time_sleep_until(): Argument #1 ($timestamp) must be greater than or equal to the current time".into(),
        ));
        return Ok(Zval::Bool(false));
    }
    std::thread::sleep(std::time::Duration::from_secs_f64(target - now));
    Ok(Zval::Bool(true))
}
