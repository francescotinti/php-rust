//! S-195, lot 16: what compiling a unit deprecated is printed before its compile Fatal
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn cdf_a() {
    check(r##"
class _ {}
class bool {}"##, r##"Deprecated: Using "_" as a class name is deprecated since 8.4 in Command line code on line 2

Fatal error: Cannot use "bool" as a class name as it is reserved in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cdf_b() {
    check(r##"function f(?int $a = null, $b) {}
class _ {}

class bool {}
class __ { function __get($n) {} }"##, r##"Deprecated: f(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: Using "_" as a class name is deprecated since 8.4 in Command line code on line 2

Fatal error: Cannot use "bool" as a class name as it is reserved in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}
