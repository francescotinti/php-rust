//! S-195, lot 16: a cast, unary minus, plus and ~ bind tighter than instanceof
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ins_a() {
    check(r##"$a = new ArrayObject; var_dump((array)1 instanceof stdClass, -1 instanceof stdClass, (object)[] instanceof stdClass, +1 instanceof stdClass, ~1 instanceof stdClass, !$a instanceof Countable, (bool)$a instanceof Countable, ((int)1) instanceof stdClass, (int)(1 instanceof stdClass), -(1 instanceof stdClass), @$x instanceof stdClass);"##, r##"bool(false)
bool(false)
bool(true)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
int(0)
int(0)
bool(false)"##, 0);
}
