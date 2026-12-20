//! S-195, lot 21: a concrete class implements every abstract method it inherits (zend_verify_abstract_class).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn abs_a_cnt_a() {
    check(r##"abstract class A { abstract function f(); abstract function g(); } class B extends A { function f() {} } echo "x";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::g) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_b() {
    check(r##"interface I { function f(); function g(); function h(); function i(); } class B implements I {} echo "x";"##, r##"Fatal error: Class B contains 4 abstract methods and must therefore be declared abstract or implement the remaining methods (I::f, I::g, I::h, ...) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_c() {
    check(r##"abstract class A { abstract function f(); } class B extends A {} echo "x";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_d() {
    check(r##"class B { abstract function f(); } echo "x";"##, r##"Fatal error: Class B declares abstract method f() and must therefore be declared abstract in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_e() {
    check(r##"interface I { function f(); } abstract class A implements I {} class B extends A {} echo "x";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (I::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_f() {
    check(r##"trait T { abstract function f(); } class B { use T; } echo "x";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (B::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_g() {
    check(r##"interface I { function f(); } enum E implements I { case A; } echo "x";"##, r##"Fatal error: Enum E must implement 1 abstract method (I::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_h() {
    check(r##"interface I { function f(); } $o = new class implements I {}; echo "x";"##, r##"Fatal error: Class I@anonymous must implement 1 abstract method (I::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_ok() {
    check(r##"interface I { function f(); } abstract class A implements I {} class B extends A { function f() {} } trait T { function g() {} } abstract class C { abstract function g(); } class D extends C { use T; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn abs_a_cnt_i() {
    check(r##"echo "pre\n"; interface I { function f(); } class B implements I {} echo "x";"##, r##"pre

Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (I::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_cnt_j() {
    check(r##"echo "pre\n"; if (true) { abstract class A { abstract function f(); } class B extends A {} } echo "x";"##, r##"pre

Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_mix() {
    check(r##"trait T { abstract function t(); } abstract class A { abstract function a(); } interface I { function i(); function j(); } class B extends A implements I { use T; } echo "x";"##, r##"Fatal error: Class B contains 4 abstract methods and must therefore be declared abstract or implement the remaining methods (A::a, B::t, I::i, ...) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_abs_tr() {
    check(r##"trait T { abstract function t(); } abstract class A { use T; } class B extends A {} echo "x";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::t) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_re() {
    check(r##"interface I { function f(); } abstract class A implements I { abstract function f(); } class B extends A {} echo "x";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_inh() {
    check(r##"interface I { function f(); } class P { function f() {} } class B extends P implements I {} echo "x";"##, r##"x"##, 0);
}

#[test]
fn abs_a_spl() {
    check(r##"class X extends ArrayIterator implements Countable {} class Y implements Countable {} echo "x";"##, r##"Fatal error: Class Y contains 1 abstract method and must therefore be declared abstract or implement the remaining method (Countable::count) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_enum_ok() {
    check(r##"interface I { function f(); } enum E: int implements I { case A = 1; function f() {} } echo count(E::cases());"##, r##"1"##, 0);
}

#[test]
fn abs_a_case() {
    check(r##"interface I { function Foo(); } class B implements I { function foo() {} } abstract class A { abstract function Bar(); } class C extends A {} echo "x";"##, r##"Fatal error: Class C contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::Bar) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_it() {
    check(r##"class B implements Iterator { function current(): mixed {} function key(): mixed {} function next(): void {} } echo "x";"##, r##"Fatal error: Class B contains 2 abstract methods and must therefore be declared abstract or implement the remaining methods (Iterator::valid, Iterator::rewind) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_ia() {
    check(r##"class B implements IteratorAggregate {} echo "x";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (IteratorAggregate::getIterator) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_anon_p() {
    check(r##"abstract class A { abstract function f(); } $o = new class extends A {}; echo "x";"##, r##"Fatal error: Class A@anonymous must implement 1 abstract method (A::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn abs_a_anon0() {
    check(r##"abstract class A { abstract function f(); } $o = new class(1) extends A { function __construct($a) {} function f() {} }; echo "x";"##, r##"x"##, 0);
}

#[test]
fn abs_enum_engine() {
    check(r##"interface HasV { public static function from(int|string $v): static; public static function cases(): array; } enum Z: int implements HasV { case A = 1; } echo Z::from(1)->name, count(Z::cases());"##, r##"A1"##, 0);
}
