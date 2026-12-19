//! S-195, lot 16: parent:: in a constant expression of a class without a parent throws when evaluated
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn pce_a() {
    check(r##"class A { const B = parent::C; } try { A::B; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } echo "after\n";"##, r##"Error: Cannot access "parent" when current class scope has no parent
after"##, 0);
}
