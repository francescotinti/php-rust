//! S-195, lot 17: class_alias() to a reserved name is a Fatal
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn car_a() {
    check(r##"echo "before\n"; class_alias("stdClass", "bool"); echo "after\n";"##, r##"before

Fatal error: Cannot use "bool" as a class alias as it is reserved in Command line code on line 1
Stack trace:
#0 Command line code(1): class_alias('stdClass', 'bool')
#1 {main}"##, 255);
}

#[test]
fn car_b() {
    check(r##"var_dump(class_alias("stdClass", "Mine")); class_alias("stdClass", "\\Mixed"); echo "after\n";"##, r##"bool(true)

Fatal error: Cannot use "mixed" as a class alias as it is reserved in Command line code on line 1
Stack trace:
#0 Command line code(1): class_alias('stdClass', '\\Mixed')
#1 {main}"##, 255);
}
