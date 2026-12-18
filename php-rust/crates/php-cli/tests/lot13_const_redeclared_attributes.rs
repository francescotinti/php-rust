//! S-195, lot 13: a failed redeclaration of a global constant leaves the first attributes.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ca_a() {
    check(r##"#[\MyAttribute] const MY_CONST = "one"; #[\MyOtherAttribute] const MY_CONST = "two"; echo MY_CONST, "\n", (new ReflectionConstant("MY_CONST"))->getAttributes()[0]->getName(), "\n"; #[\Solo] const OTHER = 1; echo (new ReflectionConstant("OTHER"))->getAttributes()[0]->getName(), "\n";"##, r##"Warning: Constant MY_CONST already defined, this will be an error in PHP 9 in Command line code on line 1
one
MyAttribute
Solo"##, 0);
}
