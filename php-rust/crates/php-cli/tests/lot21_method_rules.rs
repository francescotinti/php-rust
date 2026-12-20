//! S-195, lot 21: an overriding method keeps static, stays concrete and does not narrow the visibility.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn method_m_acc_a() {
    check(r##"class A { public function f() {} } class B extends A { protected function f() {} } echo "x";"##, r##"Fatal error: Access level to B::f() must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_acc_b() {
    check(r##"class A { protected function f() {} } class B extends A { private function f() {} } echo "x";"##, r##"Fatal error: Access level to B::f() must be protected (as in class A) or weaker in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_acc_c() {
    check(r##"class A { public function __construct() {} } class B extends A { protected function __construct() {} } echo "x";"##, r##"x"##, 0);
}

#[test]
fn method_m_acc_d() {
    check(r##"abstract class A { abstract public function __construct(); } class B extends A { protected function __construct() {} } echo "x";"##, r##"Fatal error: Access level to B::__construct() must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_acc_e() {
    check(r##"class A { public static function f() {} } class M extends A {} class B extends M { private static function f() {} } echo "x";"##, r##"Fatal error: Access level to B::f() must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_acc_f() {
    check(r##"interface I { function f(); } class B implements I { protected function f() {} } echo "x";"##, r##"Fatal error: Access level to B::f() must be public (as in class I) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_acc_ok() {
    check(r##"class A { private function f() {} protected function g() {} } class B extends A { private function f() {} public function g() {} } echo "x";"##, r##"x"##, 0);
}

#[test]
fn method_m_st_a() {
    check(r##"class A { public function f() {} } class B extends A { public static function f() {} } echo "x";"##, r##"Fatal error: Cannot make non static method A::f() static in class B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_st_b() {
    check(r##"class A { public static function f() {} } class B extends A { public function f() {} } echo "x";"##, r##"Fatal error: Cannot make static method A::f() non static in class B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_st_ok() {
    check(r##"class A { private function f() {} } class B extends A { public static function f() {} } echo "x";"##, r##"x"##, 0);
}

#[test]
fn method_m_abs_a() {
    check(r##"class A { public function f() {} } abstract class B extends A { abstract public function f(); } echo "x";"##, r##"Fatal error: Cannot make non abstract method A::f() abstract in class B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_fin_a() {
    check(r##"class A { final public function f() {} } class B extends A { public function f() {} } echo "x";"##, r##"Fatal error: Cannot override final method A::f() in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_fin_b() {
    check(r##"class A { final private function f() {} } echo "x";"##, r##"Warning: Private methods cannot be final as they are never overridden by other classes in Command line code on line 1
x"##, 0);
}

#[test]
fn method_m_ctor_priv() {
    check(r##"class A { private function __construct() {} } class B extends A { public static function __construct() {} } echo "x";"##, r##"Fatal error: Method B::__construct() cannot be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_ctor_if() {
    check(r##"interface I { function __construct(); } class A implements I { function __construct() {} } class B extends A { protected function __construct() {} } echo "x";"##, r##"Fatal error: Access level to B::__construct() must be public (as in class I) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_if_st() {
    check(r##"interface I { static function f(); } class B implements I { function f() {} } echo "x";"##, r##"Fatal error: Cannot make static method I::f() non static in class B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_tr_acc() {
    check(r##"class A { public function f() {} } trait T { protected function f() {} } class B extends A { use T; } echo "x";"##, r##"Fatal error: Access level to B::f() must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_inh_if() {
    check(r##"class A { protected function f() {} } interface I { function f(); } class B extends A implements I {} echo "x";"##, r##"Fatal error: Access level to A::f() must be public (as in class I) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_two() {
    check(r##"class A { function f(int $a) {} function g() {} } class B extends A { function f(string $a) {} protected function g() {} } echo "x";"##, r##"Fatal error: Declaration of B::f(string $a) must be compatible with A::f(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn method_m_two_b() {
    check(r##"class A { function g() {} function f(int $a) {} } class B extends A { function f(string $a) {} protected function g() {} } echo "x";"##, r##"Fatal error: Access level to B::g() must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
