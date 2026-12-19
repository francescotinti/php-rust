//! S-195, lot 16: $obj->$m() needs a string name
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn mnm_a() {
    check(r##"class A { function m(){ echo "m\n"; } } $o = new A; foreach ([5, null, [], 1.5, true, new stdClass, "m", function(){}] as $m) { try { $o->$m(); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } try { $o->$m(...[]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } }"##, r##"Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
Error: Method name must be a string
m
m
Error: Method name must be a string
Error: Method name must be a string"##, 0);
}
