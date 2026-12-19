//! S-195, lot 17: serialize(SensitiveParameterValue) is refused by the serializer itself
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn svs_a() {
    check(r##"try { serialize(new SensitiveParameterValue(1)); } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }"##, r##"Exception: Serialization of 'SensitiveParameterValue' is not allowed
#0 Command line code(1): serialize(Object(SensitiveParameterValue))
#1 {main}"##, 0);
}

#[test]
fn svs_b() {
    check(r##"try { serialize([1, [new SensitiveParameterValue("x")]]); } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }"##, r##"Exception: Serialization of 'SensitiveParameterValue' is not allowed
#0 Command line code(1): serialize(Array)
#1 {main}"##, 0);
}
