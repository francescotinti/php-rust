//! S-195, lot 16: "yield from" over a non-iterable names no type
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn yfm_a() {
    check(r##"function g(){ yield from 5; } function h(){ yield from new stdClass; } function k(){ yield from "abc"; } function n(){ yield from null; } foreach (['g','h','k','n'] as $f) { try { foreach ($f() as $v); } catch (Error $e) { echo $e->getMessage()," "; } }"##, r##"Can use "yield from" only with arrays and Traversables Can use "yield from" only with arrays and Traversables Can use "yield from" only with arrays and Traversables Can use "yield from" only with arrays and Traversables"##, 0);
}
