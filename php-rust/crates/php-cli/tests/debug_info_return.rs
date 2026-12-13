//! S-195, S-195 cure 100: what __debugInfo() may return (array, null deprecated, anything else a non-throwable Fatal)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn debug_info_0() {
    check(r##"class C { function __debugInfo() { return 1; } } var_dump(new C);"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): var_dump(Object(C))
#1 {main}"##, 255);
}

#[test]
fn debug_info_1() {
    check(r##"class C { function __debugInfo() { return "s"; } } print_r(new C);"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): print_r(Object(C))
#1 {main}"##, 255);
}

#[test]
fn debug_info_2() {
    check(r##"class C { function __debugInfo() { return null; } } var_dump(new C); echo "after";"##, r##"Deprecated: Returning null from C::__debugInfo() is deprecated, return an empty array instead in Command line code on line 1
object(C)#1 (0) {
}
after"##, 0);
}

#[test]
fn debug_info_3() {
    check(r##"class C { function __debugInfo() { return new stdClass; } } var_dump(new C);"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): var_dump(Object(C))
#1 {main}"##, 255);
}

#[test]
fn debug_info_4() {
    check(r##"class C { function __debugInfo() { return 1.5; } } var_export(new C); echo "after";"##, r##"\C::__set_state(array(
))after"##, 0);
}

#[test]
fn debug_info_5() {
    check(r##"class C { public $p = 1; function __debugInfo() { return []; } } var_dump(new C); print_r(new C); echo "
";"##, r##"object(C)#1 (0) {
}
C Object
(
)"##, 0);
}

#[test]
fn debug_info_6() {
    check(r##"class C { function __debugInfo() { return 1; } } try { var_dump(new C); } catch (Throwable $e) { echo get_class($e); } echo "after";"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): var_dump(Object(C))
#1 {main}"##, 255);
}

#[test]
fn debug_info_7() {
    check(r##"class C { function __debugInfo() { return 1; } } function f() { var_dump(new C); } f();"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): var_dump(Object(C))
#1 Command line code(1): f()
#2 {main}"##, 255);
}

#[test]
fn debug_info_8() {
    check(r##"class C { function __debugInfo() { return 1; } } $s = print_r(new C, true); echo "after";"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): print_r(Object(C), true)
#1 {main}"##, 255);
}

#[test]
fn debug_info_9() {
    check(r##"class C { public $q = 2; function __debugInfo() { return null; } } print_r(new C); echo "|"; var_dump(new C);"##, r##"Deprecated: Returning null from C::__debugInfo() is deprecated, return an empty array instead in Command line code on line 1
C Object
(
)
|
Deprecated: Returning null from C::__debugInfo() is deprecated, return an empty array instead in Command line code on line 1
object(C)#1 (0) {
}"##, 0);
}

#[test]
fn debug_info_10() {
    check(r##"namespace N; class C { function __debugInfo() { return 1; } } \var_dump(new C);"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): var_dump(Object(N\C))
#1 {main}"##, 255);
}

#[test]
fn debug_info_11() {
    check(r##"class C { function __debuginfo() { return 0; } } set_error_handler(function() { echo "H"; }); var_dump(new C);"##, r##"
Fatal error: __debuginfo() must return an array in Command line code on line 1
Stack trace:
#0 Command line code(1): var_dump(Object(C))
#1 {main}"##, 255);
}
