//! S-195, lot 16: property_exists() refuses a non object|string first argument
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn pex_a() {
    check(r##"foreach ([5, null, [], 1.5, true, "NoSuch", new stdClass] as $v) { try { var_dump(property_exists($v, "a")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } }"##, r##"TypeError: property_exists(): Argument #1 ($object_or_class) must be of type object|string, int given TypeError: property_exists(): Argument #1 ($object_or_class) must be of type object|string, null given TypeError: property_exists(): Argument #1 ($object_or_class) must be of type object|string, array given TypeError: property_exists(): Argument #1 ($object_or_class) must be of type object|string, float given TypeError: property_exists(): Argument #1 ($object_or_class) must be of type object|string, true given bool(false)
bool(false)"##, 0);
}
