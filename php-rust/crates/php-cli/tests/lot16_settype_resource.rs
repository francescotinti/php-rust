//! S-195, lot 16: settype() to "resource" has its own ValueError
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn str_a() {
    check(r##"$a = 1; try { var_dump(settype($a, "resource")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } var_dump($a); try { var_dump(settype($a, "Resource")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } try { var_dump(settype($a, "foo")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; }"##, r##"ValueError: Cannot convert to resource type int(1)
ValueError: Cannot convert to resource type ValueError: settype(): Argument #2 ($type) must be a valid type"##, 0);
}
