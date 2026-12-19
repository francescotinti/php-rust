//! S-195, lot 16: an enum case cannot be cloned
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn cln_a() {
    check(r##"enum Foo { case Bar; } try { $x = clone Foo::Bar; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }"##, r##"Error: Trying to clone an uncloneable object of class Foo"##, 0);
}
