//! S-195, lot 11: constant("Class::NAME"): unknown class first, then the unquoted undefined constant.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ko_a() {
    check(r##"class A { const B = 1; } enum E { case X; } foreach (["A::B1", "NOPE", "ns\\NOPE", "Nope::X", "E::Y", "A::", "::B", "A::B", "E::X", "\\A::B", "\\A::Z", "a::Q"] as $n) { try { var_dump(constant($n)); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Error: Undefined constant A::B1
Error: Undefined constant "NOPE"
Error: Undefined constant "ns\NOPE"
Error: Class "Nope" not found
Error: Undefined constant E::Y
Error: Undefined constant A::
Error: Class "" not found
int(1)
enum(E::X)
int(1)
Error: Undefined constant A::Z
Error: Undefined constant a::Q"##, 0);
}

#[test]
fn ko_b() {
    check(r##"spl_autoload_register(function ($c) { echo "load $c\n"; }); try { constant("Zed::K"); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(defined("Zed::K"), defined("A::B1"));"##, r##"load Zed
Class "Zed" not found
load Zed
load A
bool(false)
bool(false)"##, 0);
}
