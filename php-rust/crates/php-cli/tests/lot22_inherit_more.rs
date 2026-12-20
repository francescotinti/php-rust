//! S-195, lot 22: invariant DNF/intersection property types; static against a prototype of an inherited interface or a trait.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn t_dnf() {
    check(r##"interface X {} interface Y {} class L {} class A { public (X&Y)|L $v; } class B extends A { public (X&Y)|int $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be (X&Y)|L (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t_int() {
    check(r##"interface X {} interface Y {} class A { public X&Y $v; } class B extends A { public X $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be X&Y (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t_uni() {
    check(r##"class X {} class A { public X|B $v; } class B extends A { public X|A $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be X|B (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s_if_st() {
    check(r##"interface a { function b(); } interface c extends a {} class d implements c { static function b() {} } echo "x";"##, r##"Fatal error: Cannot make non static method a::b() static in class d in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s_tr_abs() {
    check(r##"trait T { abstract public function f(); } class C { use T; public static function f() {} } echo "x";"##, r##"Fatal error: Cannot make non static method T::f() static in class C in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s_tr_abs2() {
    check(r##"trait T { abstract private function f(); } class C { use T; } echo "x";"##, r##"Fatal error: Class C contains 1 abstract method and must therefore be declared abstract or implement the remaining method (C::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
