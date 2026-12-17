//! S-195, lot 4: get_parent_class() without arguments is deprecated.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot4gpc_gpc() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class P {} class C extends P { function f() { var_dump(get_parent_class()); var_dump(get_parent_class($this)); var_dump(get_class()); } static function g() { var_dump(get_parent_class()); } } (new C)->f(); C::g(); var_dump(get_parent_class()); $f = function () { return get_parent_class(); }; var_dump($f());"##, r##"[8192] Calling get_parent_class() without arguments is deprecated
string(1) "P"
string(1) "P"
[8192] Calling get_class() without arguments is deprecated
string(1) "C"
[8192] Calling get_parent_class() without arguments is deprecated
string(1) "P"
[8192] Calling get_parent_class() without arguments is deprecated
bool(false)
[8192] Calling get_parent_class() without arguments is deprecated
bool(false)"##, 0);
}
