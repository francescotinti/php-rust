//! S-195, lot 18: chop() is rtrim()
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18chp_a() {
    check(r##"var_dump(chop("abc  \n"), chop("xxayy", "y"), function_exists("chop")); $f = "chop"; var_dump($f("a.", "."));"##, r##"string(3) "abc"
string(3) "xxa"
bool(true)
string(1) "a""##, 0);
}
