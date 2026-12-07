//! Engine constants PHP 8.5 marks deprecated (generated from ReflectionConstant::isDeprecated()
//! and the message each read raises): reading one raises "Constant NAME is deprecated REASON".

use crate::hir::{Expr, ExprKind, Line};

fn reason(name: &[u8]) -> Option<&'static str> {
    Some(match name {
        b"E_STRICT"
            => "since 8.4, the error level was removed",
        b"DATE_RFC7231"
            => "since 8.5, as this format ignores the associated timezone and always uses GMT",
        b"SUNFUNCS_RET_TIMESTAMP" | b"SUNFUNCS_RET_STRING" | b"SUNFUNCS_RET_DOUBLE"
            => "since 8.4, as date_sunrise() and date_sunset() were deprecated in 8.1",
        b"FILTER_SANITIZE_STRING" | b"FILTER_SANITIZE_STRIPPED"
            => "since 8.1, use htmlspecialchars() instead",
        b"MHASH_CRC32" | b"MHASH_MD5" | b"MHASH_SHA1" | b"MHASH_HAVAL256" | b"MHASH_RIPEMD160" | b"MHASH_TIGER" | b"MHASH_GOST" | b"MHASH_CRC32B" | b"MHASH_HAVAL224" | b"MHASH_HAVAL192" | b"MHASH_HAVAL160" | b"MHASH_HAVAL128" | b"MHASH_TIGER128" | b"MHASH_TIGER160" | b"MHASH_MD4" | b"MHASH_SHA256" | b"MHASH_ADLER32" | b"MHASH_SHA224" | b"MHASH_SHA512" | b"MHASH_SHA384" | b"MHASH_WHIRLPOOL" | b"MHASH_RIPEMD128" | b"MHASH_RIPEMD256" | b"MHASH_RIPEMD320" | b"MHASH_SNEFRU256" | b"MHASH_MD2" | b"MHASH_FNV132" | b"MHASH_FNV1A32" | b"MHASH_FNV164" | b"MHASH_FNV1A64" | b"MHASH_JOAAT" | b"MHASH_CRC32C" | b"MHASH_MURMUR3A" | b"MHASH_MURMUR3C" | b"MHASH_MURMUR3F" | b"MHASH_XXH32" | b"MHASH_XXH64" | b"MHASH_XXH3" | b"MHASH_XXH128"
            => "since 8.5, as the mhash*() functions were deprecated",
        b"MT_RAND_PHP"
            => "since 8.3, as it uses a biased non-standard variant of Mt19937",
        b"ASSERT_ACTIVE" | b"ASSERT_CALLBACK" | b"ASSERT_BAIL" | b"ASSERT_WARNING" | b"ASSERT_EXCEPTION"
            => "since 8.3, as assert_options() is deprecated",
        b"FILE_TEXT" | b"FILE_BINARY"
            => "since 8.1, as the constant has no effect",
        b"CURLOPT_BINARYTRANSFER"
            => "since 8.4, as it had no effect since 5.1.2",
        b"DOM_PHP_ERR"
            => "since 8.4, as it is no longer used",
        b"U_MULTIPLE_DECIMAL_SEPERATORS"
            => "since 8.3, use U_MULTIPLE_DECIMAL_SEPARATORS instead",
        b"MYSQLI_STORE_RESULT_COPY_DATA"
            => "since 8.4, as the mysqli_store_result() parameter is unused since 8.1",
        b"MYSQLI_NO_DATA" | b"MYSQLI_DATA_TRUNCATED" | b"MYSQLI_SERVER_QUERY_NO_GOOD_INDEX_USED" | b"MYSQLI_SERVER_QUERY_NO_INDEX_USED" | b"MYSQLI_SERVER_QUERY_WAS_SLOW" | b"MYSQLI_SERVER_PS_OUT_PARAMS"
            => "since 8.1, as it was unused",
        b"MYSQLI_REFRESH_GRANT" | b"MYSQLI_REFRESH_LOG" | b"MYSQLI_REFRESH_TABLES" | b"MYSQLI_REFRESH_HOSTS" | b"MYSQLI_REFRESH_STATUS" | b"MYSQLI_REFRESH_THREADS" | b"MYSQLI_REFRESH_REPLICA" | b"MYSQLI_REFRESH_SLAVE" | b"MYSQLI_REFRESH_MASTER" | b"MYSQLI_REFRESH_BACKUP_LOG"
            => "since 8.4, as mysqli_refresh() is deprecated",
        b"MYSQLI_IS_MARIADB"
            => "since 8.2, as it is always false",
        _ => return None,
    })
}

/// The deprecation message for reading engine constant `name`, if any.
pub(crate) fn deprecated_const_msg(name: &[u8]) -> Option<String> {
    reason(name).map(|r| format!("Constant {} is deprecated {r}", String::from_utf8_lossy(name)))
}

/// A folded engine constant: deprecated ones read through the hidden
/// `__deprecated_const(msg, value)` so the Deprecated is raised at run time.
pub(super) fn wrap(name: &[u8], kind: ExprKind, line: Line) -> ExprKind {
    match deprecated_const_msg(name) {
        Some(msg) => ExprKind::Call {
            name: b"__deprecated_const".to_vec().into(),
            fallback: None,
            args: vec![Expr { line, kind: ExprKind::Str(msg.into_bytes().into()) }, Expr { line, kind }],
            named: Vec::new(),
        },
        None => kind,
    }
}
