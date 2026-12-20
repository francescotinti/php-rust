//! S-195, lot 22: what an enum may not declare or implement (zend_enum.c).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn e_mag_clone() {
    check(r##"enum Foo { case A; function __clone() {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __clone in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_get() {
    check(r##"enum Foo { case A; function __get($n) {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __get in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_ctor() {
    check(r##"enum Foo { case A; function __construct() {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __construct in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_dtor() {
    check(r##"enum Foo { case A; function __destruct() {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __destruct in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_str() {
    check(r##"enum Foo { case A; function __toString(): string { return ""; } } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __toString in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_sleep() {
    check(r##"enum Foo { case A; function __sleep() {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __sleep in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_ser() {
    check(r##"enum Foo { case A; function __serialize(): array {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __serialize in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_ss() {
    check(r##"enum Foo { case A; static function __set_state($a) {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __set_state in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_dbg() {
    check(r##"enum Foo { case A; function __debugInfo() {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __debugInfo in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_ok() {
    check(r##"enum Foo { case A; function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } function __invoke() { return 3; } } echo Foo::A->x(), Foo::y(), (Foo::A)();"##, r##"123"##, 0);
}

#[test]
fn e_mag_tr() {
    check(r##"trait T { function __construct() {} } enum Foo { use T; case A; } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __construct in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_mag_case() {
    check(r##"enum Foo { case A; function __CLONE() {} } echo "x";"##, r##"Fatal error: Enum Foo cannot include magic method __clone in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_val_a() {
    check(r##"enum Foo { case Bar = 1; } echo "x";"##, r##"Fatal error: Case Bar of non-backed enum Foo must not have a value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_val_b() {
    check(r##"enum Foo: int { case Bar; } echo "x";"##, r##"Fatal error: Case Bar of backed enum Foo must have a value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_val_c() {
    check(r##"enum Foo: int { case A = 1; case Bar; } echo "x";"##, r##"Fatal error: Case Bar of backed enum Foo must have a value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_imp_thr() {
    check(r##"enum Foo implements Throwable { case A; } echo "x";"##, r##"Fatal error: Enum Foo cannot implement interface Throwable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_imp_unit() {
    check(r##"enum Foo implements UnitEnum { case A; } echo "x";"##, r##"Fatal error: Enum Foo cannot implement previously implemented interface UnitEnum in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_imp_back() {
    check(r##"enum Foo: int implements BackedEnum { case A = 1; } echo "x";"##, r##"Fatal error: Enum Foo cannot implement previously implemented interface BackedEnum in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_imp_nb() {
    check(r##"enum Foo implements BackedEnum { case A; } echo "x";"##, r##"Fatal error: Non-backed enum Foo cannot implement interface BackedEnum in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_imp_twice() {
    check(r##"interface A {} enum Foo implements A, A { case X; } echo "x";"##, r##"Fatal error: Enum Foo cannot implement previously implemented interface A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_cases() {
    check(r##"enum Foo { case A; static function cases(): array { return []; } } echo "x";"##, r##"Fatal error: Cannot redeclare Foo::cases() in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_from() {
    check(r##"enum Foo: int { case A = 1; static function from(int|string $v): static {} } echo "x";"##, r##"Fatal error: Cannot redeclare Foo::from() in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_tryfrom() {
    check(r##"enum Foo: int { case A = 1; static function tryFrom(int|string $v): ?static {} } echo "x";"##, r##"Fatal error: Cannot redeclare Foo::tryfrom() in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e_from_ok() {
    check(r##"enum Foo { case A; static function from($v) { return 5; } } echo Foo::from(1);"##, r##"5"##, 0);
}
