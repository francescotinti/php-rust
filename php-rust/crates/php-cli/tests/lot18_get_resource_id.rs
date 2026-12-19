//! S-195, lot 18: get_resource_id() is the integer of a resource
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18gri_a() {
    check(r##"$f = fopen("php://memory", "r"); var_dump(get_resource_id($f) === (int) $f, is_int(get_resource_id($f))); try { get_resource_id(1); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"bool(true)
bool(true)
get_resource_id(): Argument #1 ($resource) must be of type resource, int given"##, 0);
}
