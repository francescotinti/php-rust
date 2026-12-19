//! S-195, lot 16: func_get_arg(-1) names the lower bound
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn fga_a() {
    check(r##"function f(){ try { func_get_arg(-1); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } try { func_get_arg(5); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } f(1);"##, r##"ValueError: func_get_arg(): Argument #1 ($position) must be greater than or equal to 0
ValueError: func_get_arg(): Argument #1 ($position) must be less than the number of the arguments passed to the currently executed function"##, 0);
}
