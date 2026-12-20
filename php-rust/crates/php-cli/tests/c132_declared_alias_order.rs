//! S-195, lot 20 (cure 132): get_declared_classes()/interfaces() list a class_alias() name where it was created (PHPUnit slices the list by position).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn alias_a() {
    check(r##"class Orig {} class_alias("Orig", "Alias_One"); class Later {} interface I {} class_alias("I", "I_Alias"); interface J {} echo implode(",", array_slice(get_declared_classes(), -3)), "\n", implode(",", array_slice(get_declared_interfaces(), -3)), "\n";"##, r##"Orig,Later,alias_one
I,J,i_alias"##, 0);
}

#[test]
fn alias_b() {
    check(r##"class A {} $p = count(get_declared_classes()); class_alias("A", "B"); class_alias("A", "C"); eval("class D {} class E extends D {}"); echo implode(",", array_slice(get_declared_classes(), $p)), "\n";"##, r##"b,c,D,E"##, 0);
}

#[test]
fn alias_c() {
    check(r##"class_alias("ArrayObject", "AO"); class X {} class_alias("X", "Y"); if (true) { class Z {} } echo implode(",", array_slice(get_declared_classes(), -4)), "\n";"##, r##"X,Z,ao,y"##, 0);
}
