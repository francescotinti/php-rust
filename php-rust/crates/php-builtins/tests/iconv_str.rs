//! ext/iconv string functions (`iconv_strlen`/`substr`/`strpos`/`strrpos`,
//! `iconv_get_encoding`/`iconv_set_encoding`): exact stdout through the VM.

use php_builtins::registry;
use php_runtime::vm::run_source_with;

fn out(src: &str) -> String {
    let reg = registry();
    let o = run_source_with(b"t.php", src.as_bytes(), &reg).expect("lowers");
    assert!(o.fatal.is_none(), "unexpected fatal: {:?}", o.fatal);
    String::from_utf8(o.stdout).expect("utf8")
}

/// ext/iconv string functions (oracle-probed with the iconv extension loaded:
/// the differential corpus runs `php -n`, where iconv is absent).
#[test]
fn iconv_string_functions() {
    let prog = r#"<?php set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); $s = "h\u{e9}llo w\u{f6}rld"; echo json_encode([iconv_strlen($s), iconv_strlen("a\xffb"), iconv_strlen("h\xe9", "ISO-8859-1"), iconv_substr($s, 0, 3), iconv_substr($s, -3), iconv_substr($s, 2, -2), iconv_substr($s, 20), iconv_substr($s, -20, 2), iconv_substr($s, 5, -10), iconv_strpos($s, "\u{f6}"), iconv_strpos($s, "l", -3), iconv_strpos($s, ""), iconv_strrpos($s, "l"), iconv_strlen("abc", "BOGUS"), iconv_get_encoding("internal_encoding"), iconv_set_encoding("internal_encoding", "ISO-8859-1"), iconv_strlen("h\xe9")]), "\n"; try { iconv_strpos($s, "l", 50); } catch (ValueError $e) { echo $e->getMessage(), "\n"; }"#;
    assert_eq!(
        out(prog),
        "[8] iconv_strlen(): Detected an illegal character in input string\n\
         [2] iconv_strlen(): Wrong encoding, conversion from \"BOGUS\" to \"UCS-4LE\" is not allowed\n\
         [8192] iconv_set_encoding(): Use of iconv.internal_encoding is deprecated\n\
         [11,false,2,\"h\\u00e9l\",\"rld\",\"llo w\\u00f6r\",\"\",\"h\\u00e9\",\"\",7,9,false,9,false,\"UTF-8\",true,2]\n\
         iconv_strpos(): Argument #3 ($offset) must be contained in argument #1 ($haystack)\n"
    );
}
