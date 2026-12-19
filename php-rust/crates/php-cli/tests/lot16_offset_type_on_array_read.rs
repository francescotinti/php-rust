//! S-195, lot 16: reading an array with an array or object offset is a TypeError
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ofa_a() {
    check(r##"$a = [1,2]; foreach ([[], new stdClass, function(){}] as $k) { try { var_dump($a[$k]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } try { var_dump($a[[]][1]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }"##, r##"TypeError: Cannot access offset of type array on array
TypeError: Cannot access offset of type stdClass on array
TypeError: Cannot access offset of type Closure on array
TypeError: Cannot access offset of type array on array"##, 0);
}
