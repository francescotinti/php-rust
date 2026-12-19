//! S-195, lot 17: an octal escape above \\377 raises the scanner Warning
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn oeo_a() {
    check(r##"echo bin2hex("a\400b\377c\1234"), "\n"; echo bin2hex('q\777'), "\n";"##, r##"Warning: Octal escape sequence overflow \400 is greater than \377 in Command line code on line 1
610062ff635334
715c373737"##, 0);
}

#[test]
fn oeo_b() {
    check(r##"$x = 1; echo bin2hex("v$x \777 \\777"), "\n";"##, r##"Warning: Octal escape sequence overflow \777 is greater than \377 in Command line code on line 1
763120ff205c373737"##, 0);
}
