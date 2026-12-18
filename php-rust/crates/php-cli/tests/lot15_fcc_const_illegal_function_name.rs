//! S-195, lot 15: `(0)(...)` in a constant expression is "Illegal function name".
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn fl_a() {
    check(r##"const A = (0)(...);"##, r##"Fatal error: Illegal function name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fl_b() {
    check(r##"const A = (1.5)(...);"##, r##"Fatal error: Illegal function name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fl_c() {
    check(r##"const A = $x(...);"##, r##"Fatal error: Cannot use dynamic function name in constant expression in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fl_d() {
    check(r##"const A = strlen(...); var_dump(A("abc")); class K { const C = self::s(...); static function s() { return 5; } } var_dump((K::C)());"##, r##"Fatal error: Uncaught Error: Call to undefined function A() in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}
