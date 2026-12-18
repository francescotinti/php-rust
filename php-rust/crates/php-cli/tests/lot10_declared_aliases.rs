//! S-195, lot 10: get_declared_classes()/interfaces() list class_alias() names, lower-cased.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot10gdc_gdc_a() {
    check(r##"class a {} class_alias("a", "b"); class c {} enum e1 {} print_r(array_slice(get_declared_classes(), -4));"##, r##"Array
(
    [0] => a
    [1] => c
    [2] => e1
    [3] => b
)"##, 0);
}

#[test]
fn lot10gdc_gdc_b() {
    check(r##"interface I1 {} class_alias("I1", "I2"); class K {} class_alias("K", "K2"); print_r(array_slice(get_declared_interfaces(), -2)); print_r(array_slice(get_declared_classes(), -2)); var_dump(in_array("I2", get_declared_classes()), in_array("K2", get_declared_interfaces()));"##, r##"Array
(
    [0] => I1
    [1] => i2
)
Array
(
    [0] => K
    [1] => k2
)
bool(false)
bool(false)"##, 0);
}

#[test]
fn lot10gdc_gdc_c() {
    check(r##"class Foo {} class_alias("Foo", "Bar\\BazQux"); var_dump(in_array("bar\\bazqux", get_declared_classes()), in_array("Bar\\BazQux", get_declared_classes()), class_exists("Bar\\BazQux"), get_class(new Bar\BazQux));"##, r##"bool(true)
bool(false)
bool(true)
string(3) "Foo""##, 0);
}
