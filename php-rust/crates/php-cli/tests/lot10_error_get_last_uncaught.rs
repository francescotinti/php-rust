//! S-195, lot 10: error_get_last() reports the uncaught-exception fatal to the shutdown functions.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot10egl_egl_a() {
    check(r##"register_shutdown_function(function () { print_r(error_get_last()); }); throw new Exception("boom");"##, r##"Fatal error: Uncaught Exception: boom in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1
Array
(
    [type] => 1
    [message] => Uncaught Exception: boom in Command line code:1
Stack trace:
#0 {main}
  thrown
    [file] => Command line code
    [line] => 1
)"##, 255);
}

#[test]
fn lot10egl_egl_b() {
    check(r##"register_shutdown_function(function () { $e = error_get_last(); echo $e["type"], "|", strlen($e["message"]) > 0 ? "m" : "-", "|", $e["line"], "\n"; }); echo $undefined; nope_fn();"##, r##"Warning: Undefined variable $undefined in Command line code on line 1

Fatal error: Uncaught Error: Call to undefined function nope_fn() in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1
1|m|1"##, 255);
}

#[test]
fn lot10egl_egl_c() {
    check(r##"register_shutdown_function(function () { var_dump(error_get_last()); }); try { throw new Exception("caught"); } catch (Exception $e) {} echo "ok\n";"##, r##"ok
NULL"##, 0);
}
