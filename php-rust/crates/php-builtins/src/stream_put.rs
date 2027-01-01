//! S-195 lot 95 — the write path shared by `fwrite`, `fputcsv`, `fprintf` and `vfprintf`, and the reading of `data:` URIs.

use php_types::{Diag, PhpError, Resource, StreamBackend, Zval};
use std::cell::RefCell;
use std::rc::Rc;

use php_runtime::Ctx;

/// The write shared by `fwrite`, `fputcsv` and `fprintf`: the byte count, or `false` when the stream refuses it.
pub(crate) fn put(r: &Rc<RefCell<Resource>>, bytes: &[u8], ctx: &mut Ctx, fname: &str) -> Result<Zval, PhpError> {
    let mut res = r.borrow_mut();
    let stream = res.as_stream_mut().expect("open stream checked in stream_arg");
    if !stream.writable {
        // (a memory stream refuses in silence: no descriptor is involved)
        if !matches!(stream.backend, StreamBackend::Memory(_)) {
            ctx.diags.push(Diag::Notice(format!(
                "{fname}(): Write of {} bytes failed with errno=9 Bad file descriptor",
                bytes.len()
            )));
        }
        return Ok(Zval::Bool(false));
    }
    // Attached write filters transform the data first; fwrite still reports the
    // SOURCE byte count (the transformed size lands in the backend/ftell).
    let source_len = bytes.len();
    let filtered;
    let mut bytes: &[u8] = bytes;
    if stream.has_write_filters() {
        match stream.apply_write_filters(bytes) {
            Ok(t) => {
                filtered = t;
                bytes = &filtered;
            }
            Err(()) => return Ok(Zval::Bool(false)),
        }
    }
    // `php://stdout` lands in the evaluator's stdout stream but BYPASSES the
    // ob_* stack, like PHP's stream layer (PHPUnit's printer relies on this
    // while tests hold an output buffer): route it through the direct sink.
    if matches!(stream.backend, StreamBackend::Stdout) {
        ctx.direct_out.extend_from_slice(bytes);
        return Ok(Zval::Long(source_len as i64));
    }
    // `php://output` instead IS the ob-visible program output, exactly like
    // `echo` (symfony BinaryFileResponse::sendContent streams into it while
    // its tests hold an ob_start() buffer).
    if matches!(stream.backend, StreamBackend::Output) {
        ctx.out.extend_from_slice(bytes);
        return Ok(Zval::Long(source_len as i64));
    }
    match stream.write(bytes) {
        Ok(n) => Ok(Zval::Long(if stream.filters.is_some() { source_len } else { n } as i64)),
        Err(_) => Ok(Zval::Bool(false)),
    }
}

/// Write `bytes` to a stream resource and return the byte count as a PHP int.
/// (`fprintf`/`vfprintf` report the number of bytes written, like `printf`.)
pub(crate) fn write_to_stream(r: &Rc<RefCell<Resource>>, bytes: &[u8], ctx: &mut Ctx, fname: &str) -> Result<Zval, PhpError> {
    put(r, bytes, ctx, fname)?;
    Ok(Zval::Long(bytes.len() as i64))
}

/// The payload of a `data:` URI, or `None` after the "Failed to open stream" warning.
pub(crate) fn data_uri(uri: &[u8], fname: &str, ctx: &mut Ctx) -> Option<Vec<u8>> {
    match php_types::data_uri_payload(uri) {
        Ok(d) => Some(d),
        Err(why) => {
            ctx.diags.push(Diag::Warning(format!("{fname}({}): Failed to open stream: rfc2397: {why}", String::from_utf8_lossy(uri))));
            None
        }
    }
}
