//! S-195, lot 17: __toString() without a return type is declared string
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn tis_a() {
    check(r##"class A { function __toString() { return 5; } } var_dump((string) new A); var_dump((new ReflectionMethod("A", "__toString"))->hasReturnType(), (string) (new ReflectionMethod("A", "__toString"))->getReturnType());"##, r##"string(1) "5"
bool(true)
string(6) "string""##, 0);
}

#[test]
fn tis_b() {
    check(r##"class N { function __toString() { } } class R { function __toString() { return []; } } foreach ([new N, new R] as $o) { try { echo $o; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"TypeError: N::__toString(): Return value must be of type string, none returned
TypeError: R::__toString(): Return value must be of type string, array returned"##, 0);
}
