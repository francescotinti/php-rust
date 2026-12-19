//! S-195, lot 18: a statement that is only a variable reads nothing
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18bvs_a() {
    check(r##"$u; echo "a\n"; function f() { $x; $y = 1; $y; return 2; } var_dump(f()); echo "b\n";"##, r##"a
int(2)
b"##, 0);
}
