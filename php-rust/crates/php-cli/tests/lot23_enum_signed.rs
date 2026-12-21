//! S-195, lot 23: a signed literal as the backing value of an enum case (`case B = -1;`).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn en_neg() {
    check(r##"enum E: int { case A = 1; case B = -1; } var_dump(E::B->value, E::from(-1), E::tryFrom("-1"), E::tryFrom(1));"##, r##"int(-1)
enum(E::B)
enum(E::B)
enum(E::A)"##, 0);
}

#[test]
fn en_pos() {
    check(r##"enum E: int { case P = +3; case Z = -0; } var_dump(E::P->value, E::Z->value, E::from(3), E::from(0));"##, r##"int(3)
int(0)
enum(E::P)
enum(E::Z)"##, 0);
}

#[test]
fn en_cases() {
    check(r##"enum E: int { case A = -5; case B = -6; } var_dump(E::cases(), E::A === E::from(-5));"##, r##"array(2) {
  [0]=>
  enum(E::A)
  [1]=>
  enum(E::B)
}
bool(true)"##, 0);
}

#[test]
fn en_const() {
    check(r##"enum E: int { const N = -2; case A = self::N; case B = -3; } var_dump(E::A->value, E::B->value, E::tryFrom(-2));"##, r##"int(-2)
int(-3)
enum(E::A)"##, 0);
}

#[test]
fn en_match() {
    check(r##"enum E: int { case A = -1; } $x = E::A; echo match($x) { E::A => "a" }, "\n"; var_dump($x instanceof BackedEnum, E::A->name);"##, r##"a
bool(true)
string(1) "A""##, 0);
}

#[test]
fn en_dup() {
    check(r##"enum E: int { case A = -1; case B = -1; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn en_min() {
    check(r##"enum E: int { case A = -9223372036854775807; } var_dump(E::A->value);"##, r##"int(-9223372036854775807)"##, 0);
}

#[test]
fn en_from_bad() {
    check(r##"enum E: int { case A = -1; } try { E::from(-2); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } var_dump(E::tryFrom(-2));"##, r##"-2 is not a valid backing value for enum E
NULL"##, 0);
}
