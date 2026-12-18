//! S-195, lot 10: the ini entries arg_separator.output / arg_separator.input exist; an empty separator is refused.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot10ini_ini_a() {
    check(r##"var_dump(ini_get("arg_separator.output")); var_dump(ini_set("arg_separator.output", "")); var_dump(ini_get("arg_separator.output")); var_dump(ini_set("arg_separator.output", ";")); var_dump(ini_get("arg_separator.output")); var_dump(ini_get("arg_separator.input")); var_dump(ini_set("arg_separator.input", "")); var_dump(ini_get("arg_separator.input")); ini_restore("arg_separator.output"); var_dump(ini_get("arg_separator.output"));"##, r##"string(1) "&"
bool(false)
string(1) "&"
string(1) "&"
string(1) ";"
string(1) "&"
bool(false)
string(1) "&"
string(1) "&""##, 0);
}

#[test]
fn lot10ini_ini_b() {
    check(r##"var_dump(ini_set("nope.nope", "1"), ini_set("arg_separator.input", "&amp;"), ini_get("arg_separator.input"), ini_set("arg_separator.output", "+"), ini_get("arg_separator.output"));"##, r##"bool(false)
bool(false)
string(1) "&"
string(1) "&"
string(1) "+""##, 0);
}
