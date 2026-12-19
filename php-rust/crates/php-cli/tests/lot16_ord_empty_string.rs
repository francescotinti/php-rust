//! S-195, lot 16: ord("") is deprecated
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ord_a() {
    check(r##"set_error_handler(function($n, $s){ echo "[$n] $s\n"; return true; }); var_dump(ord("")); var_dump(ord("a"));"##, r##"[8192] ord(): Providing an empty string is deprecated
int(0)
int(97)"##, 0);
}
