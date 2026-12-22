//! S-195, lot 26: the declared type of class constants: inheritance (covariant) and trait composition (same type)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a1() {
    check(r##"class A { const int C = 1; }
class B extends A { const string C = "a"; }"##, r##"Fatal error: Type of B::C must be compatible with A::C of type int in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a2() {
    check(r##"class A { const int C = 1; }
class B extends A { const C = 0; }"##, r##"Fatal error: Type of B::C must be compatible with A::C of type int in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a3() {
    check(r##"class A { const int|string C = 1; }
class B extends A { const int C = 0; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a4() {
    check(r##"class A { const C = 1; }
class B extends A { const int C = 0; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a5() {
    check(r##"interface A { const string C = "A"; }
class B implements A { const C = "B"; }"##, r##"Fatal error: Type of B::C must be compatible with A::C of type string in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a7() {
    check(r##"class A1 { const ?B1 C = null; }
class A2 extends A1 { const ?B1 C = null; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a8() {
    check(r##"class A { private const int C = 1; }
class B extends A { const string C = "a"; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a9() {
    check(r##"class A { const mixed C = 1; }
class B extends A { const C = 0; }"##, r##"Fatal error: Type of B::C must be compatible with A::C of type mixed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a10() {
    check(r##"class A { const mixed C = 1; }
class B extends A { const int C = 0; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a11() {
    check(r##"class P {} class Q extends P {}
class A { const P C = E::X; }
class B extends A { const Q C = E::X; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a12() {
    check(r##"class A { const self C = E::X; }
class B extends A { const self C = E::X; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a13() {
    check(r##"class A { const static C = E::X; }
class B extends A { const static C = E::X; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a14() {
    check(r##"class A { final const int C = 1; }
class B extends A { const string C = "a"; }"##, r##"Fatal error: B::C cannot override final constant A::C in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a15() {
    check(r##"class A { public const int C = 1; }
class B extends A { protected const string C = "a"; }"##, r##"Fatal error: Access level to B::C must be public (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a16() {
    check(r##"interface I { const int C = 1; }
interface J extends I { const string C = "a"; }"##, r##"Fatal error: Type of J::C must be compatible with I::C of type int in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a17() {
    check(r##"class A { const int C = 1; }
class M extends A {}
class B extends M { const float C = 1.0; }"##, r##"Fatal error: Type of B::C must be compatible with A::C of type int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a18() {
    check(r##"enum E: int { const int C = 1; case X = 1; }
interface I { const int|string D = 1; }
enum F implements I { const array D = []; }"##, r##"Fatal error: Type of F::D must be compatible with I::D of type string|int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn a19() {
    check(r##"class A { const iterable C = []; }
class B extends A { const array C = []; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn a20() {
    check(r##"class A { const int C = 1; }
class B extends A { const ?int C = 1; }"##, r##"Fatal error: Type of B::C must be compatible with A::C of type int in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t1() {
    check(r##"trait T { public const ?array C = []; }
class C { use T;
 public const C = []; }"##, r##"Fatal error: C and T define the same constant (C) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t2() {
    check(r##"trait T { public const ?array C = []; }
class C { use T;
 public const array C = []; }"##, r##"Fatal error: C and T define the same constant (C) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t3() {
    check(r##"trait T { public const array C = []; }
class C { use T;
 public const array C = []; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn t4() {
    check(r##"trait T { public const C = 1; }
class C { use T;
 public const int C = 1; }"##, r##"Fatal error: C and T define the same constant (C) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t5() {
    check(r##"trait T { public const int|string C = 1; }
class C { use T;
 public const string|int C = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn t6() {
    check(r##"trait T1 { public const Constant = 42; }
trait T2 { use T1;
 private const Constant = 42; }"##, r##"Fatal error: T2 and T1 define the same constant (Constant) in the composition of T2. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t7() {
    check(r##"trait T1 { public const Constant = 123; }
trait T2 { use T1;
 public const Constant = 456; }"##, r##"Fatal error: T2 and T1 define the same constant (Constant) in the composition of T2. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t8() {
    check(r##"trait T1 { public const Constant = 123; }
trait T2 { use T1;
 public const Constant = 123; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn t9() {
    check(r##"trait T1 { public const int C = 1; }
trait T2 { public const string C = 1; }
class X { use T1, T2; }"##, r##"Fatal error: Cannot use int as value for class constant T2::C of type string in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t10() {
    check(r##"trait T1 { public const Constant = 123; }
trait T2 { use T1;
 public const Constant = 456; }
class X { use T2; }
echo X::Constant;"##, r##"Fatal error: T2 and T1 define the same constant (Constant) in the composition of T2. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}
