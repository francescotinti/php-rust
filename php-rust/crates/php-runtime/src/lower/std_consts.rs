//! ext/standard and Core constants phpr's functions honour but the main
//! `resolve_constant` table lacked (values from PHP 8.5 on Linux): connection
//! status, stream client flags, notification codes, the userland stream
//! wrapper option bits, extra math constants and output-handler flags.

use crate::hir::ExprKind;

pub(super) fn std_constant(name: &[u8]) -> Option<ExprKind> {
    let i = match name {
        b"CONNECTION_ABORTED" => 1, b"CONNECTION_NORMAL" => 0, b"CONNECTION_TIMEOUT" => 2, b"STREAM_CLIENT_PERSISTENT" => 1,
        b"STREAM_CLIENT_ASYNC_CONNECT" => 2, b"STREAM_CLIENT_CONNECT" => 4, b"STREAM_NOTIFY_CONNECT" => 2, b"STREAM_NOTIFY_AUTH_REQUIRED" => 3,
        b"STREAM_NOTIFY_AUTH_RESULT" => 10, b"STREAM_NOTIFY_MIME_TYPE_IS" => 4, b"STREAM_NOTIFY_FILE_SIZE_IS" => 5, b"STREAM_NOTIFY_REDIRECTED" => 6,
        b"STREAM_NOTIFY_PROGRESS" => 7, b"STREAM_NOTIFY_FAILURE" => 9, b"STREAM_NOTIFY_COMPLETED" => 8, b"STREAM_NOTIFY_RESOLVE" => 1,
        b"STREAM_NOTIFY_SEVERITY_INFO" => 0, b"STREAM_NOTIFY_SEVERITY_WARN" => 1, b"STREAM_NOTIFY_SEVERITY_ERR" => 2, b"FILE_NO_DEFAULT_CONTEXT" => 16,
        b"FILE_TEXT" => 0, b"FILE_BINARY" => 0, b"STREAM_USE_PATH" => 1, b"STREAM_IGNORE_URL" => 2,
        b"STREAM_REPORT_ERRORS" => 8, b"STREAM_MUST_SEEK" => 16, b"STREAM_URL_STAT_LINK" => 1, b"STREAM_URL_STAT_QUIET" => 2,
        b"STREAM_MKDIR_RECURSIVE" => 1, b"STREAM_IS_URL" => 1, b"STREAM_OPTION_BLOCKING" => 1, b"STREAM_OPTION_READ_TIMEOUT" => 4,
        b"STREAM_OPTION_READ_BUFFER" => 2, b"STREAM_OPTION_WRITE_BUFFER" => 3, b"STREAM_BUFFER_NONE" => 0, b"STREAM_BUFFER_LINE" => 1,
        b"STREAM_BUFFER_FULL" => 2, b"STREAM_CAST_AS_STREAM" => 0, b"STREAM_CAST_FOR_SELECT" => 3, b"STREAM_META_TOUCH" => 1,
        b"STREAM_META_OWNER" => 3, b"STREAM_META_OWNER_NAME" => 2, b"STREAM_META_GROUP" => 5, b"STREAM_META_GROUP_NAME" => 4,
        b"STREAM_META_ACCESS" => 6, b"PATHINFO_ALL" => 15, b"PHP_FD_SETSIZE" => 1024, b"MT_RAND_MT19937" => 0, b"MT_RAND_PHP" => 1,
        b"PHP_OUTPUT_HANDLER_STARTED" => 4096, b"PHP_OUTPUT_HANDLER_DISABLED" => 8192, b"PHP_OUTPUT_HANDLER_PROCESSED" => 16384, b"SUNFUNCS_RET_TIMESTAMP" => 0, b"SUNFUNCS_RET_STRING" => 1, b"SUNFUNCS_RET_DOUBLE" => 2,
        b"M_1_PI" => return Some(ExprKind::Float(std::f64::consts::FRAC_1_PI)),
        b"M_SQRTPI" => return Some(ExprKind::Float(1.772453850905516)),
        b"M_2_SQRTPI" => return Some(ExprKind::Float(std::f64::consts::FRAC_2_SQRT_PI)),
        b"M_LNPI" => return Some(ExprKind::Float(1.1447298858494002)),
        _ => return None,
    };
    Some(ExprKind::Int(i))
}
