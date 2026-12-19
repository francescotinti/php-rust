//! S-195, lot 17: assert() reached without a compiled description throws an empty message
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn asd_a() {
    check(r##"try { $f = "assert"; $f(false); } catch (AssertionError $e) { var_dump($e->getMessage()); }"##, r##"string(0) """##, 0);
}

#[test]
fn asd_b() {
    check(r##"try { call_user_func("assert", 0); } catch (AssertionError $e) { var_dump($e->getMessage()); } try { assert(1 > 2); } catch (AssertionError $e) { var_dump($e->getMessage()); }"##, r##"string(0) ""
string(13) "assert(1 > 2)""##, 0);
}
