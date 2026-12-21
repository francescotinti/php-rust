//! S-195, lot 23: `constant()` reports a deprecated global constant and accepts a leading backslash.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn cd_const() {
    check(r##"#[\Deprecated] const DC = 42; var_dump(constant("DC"));"##, r##"Deprecated: Constant DC is deprecated in Command line code on line 1
int(42)"##, 0);
}

#[test]
fn cd_var() {
    check(r##"#[\Deprecated("m", since: "2")] const DC = 42; $n = "DC"; var_dump(constant($n), constant("\\DC"));"##, r##"Deprecated: Constant DC is deprecated since 2, m in Command line code on line 1

Deprecated: Constant DC is deprecated since 2, m in Command line code on line 1
int(42)
int(42)"##, 0);
}

#[test]
fn cd_defined() {
    check(r##"#[\Deprecated] const DC = 42; var_dump(defined("DC"));"##, r##"bool(true)"##, 0);
}

#[test]
fn cd_plain() {
    check(r##"const PC = 1; define("QC", 2); var_dump(constant("PC"), constant("QC"), constant("PHP_EOL") === PHP_EOL);"##, r##"int(1)
int(2)
bool(true)"##, 0);
}

#[test]
fn cd_ns() {
    check(r##"namespace N; #[\Deprecated] const DC = 42; var_dump(\constant("N\\DC"));"##, r##"Deprecated: Constant N\DC is deprecated in Command line code on line 1
int(42)"##, 0);
}

#[test]
fn cd_missing() {
    check(r##"#[\Deprecated] const DC = 42; try { constant("NOPE"); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Undefined constant "NOPE""##, 0);
}

#[test]
fn cd_handler() {
    check(r##"set_error_handler(function($n, $m) { echo "H:$n:$m\n"; return true; }); #[\Deprecated] const DC = 42; var_dump(constant("DC"));"##, r##"H:16384:Constant DC is deprecated
int(42)"##, 0);
}
