//! S-195, lot 26: abstract property hooks a class leaves unimplemented, counted when the class is linked
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn b1() {
    check(r##"interface I { public $prop { get; set; } }
class C implements I { public $prop; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b3() {
    check(r##"interface I { public int $prop { get; } }
class C implements I { public readonly int $prop; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b4() {
    check(r##"abstract class A { public abstract $prop { get; } }
class B extends A { public $prop { set { $this->prop = $value; } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b5() {
    check(r##"abstract class A { public abstract $prop { get; } }
class B extends A { public $prop { set {} } }
echo "ok";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::$prop::get) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b6() {
    check(r##"abstract class A { public abstract $prop { get; set; } }
class B extends A { public $prop { get => 1; } }
echo "ok";"##, r##"Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::$prop::set) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b7() {
    check(r##"abstract class A { public abstract $prop { get; set; } }
class B extends A { public $prop { get => $this->prop; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b8() {
    check(r##"abstract class A { public abstract $prop { get; set; } }
abstract class M extends A { public $prop { get => 1; } }
class B extends M { }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b9() {
    check(r##"abstract class A { public abstract $prop { get; set; } }
abstract class M extends A { public $prop { get => 1; } }
class B extends M { public $prop { set {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b10() {
    check(r##"interface I { public $a { get; } function m(); public $b { set; } }
class C implements I { }
echo "ok";"##, r##"Fatal error: Class C contains 3 abstract methods and must therefore be declared abstract or implement the remaining methods (I::m, I::$a::get, I::$b::set) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b11() {
    check(r##"abstract class A { abstract function z(); public abstract $a { get; } abstract function m(); }
interface I { function i(); public $q { set; } }
class C extends A implements I { }
echo "ok";"##, r##"Fatal error: Class C contains 5 abstract methods and must therefore be declared abstract or implement the remaining methods (A::z, A::m, I::i, ...) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b12() {
    check(r##"interface I { public $prop { get; set; } }
abstract class C implements I { }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b13() {
    check(r##"interface I { public $prop { get; set; } }
class P { public $prop; }
class C extends P implements I { }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b14() {
    check(r##"interface I { public $prop { get; set; } }
class P { public $prop { get => 1; } }
class C extends P implements I { }
echo "ok";"##, r##"Fatal error: Class C contains 1 abstract method and must therefore be declared abstract or implement the remaining method (I::$prop::set) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b15() {
    check(r##"interface I { public $prop { get; } }
interface J extends I { public $prop { set; } }
class C implements J { }
echo "ok";"##, r##"Fatal error: Class C contains 2 abstract methods and must therefore be declared abstract or implement the remaining methods (I::$prop::get, J::$prop::set) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b16() {
    check(r##"interface I { public $prop { get; } }
trait T { public $prop; }
class C implements I { use T; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b17() {
    check(r##"interface I { public $prop { get; } }
class C implements I { function __construct(public $prop) {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b18() {
    check(r##"interface I { public $prop { get; } }
enum E implements I { case A; }
echo "ok";"##, r##"Fatal error: Enum E must implement 1 abstract method (I::$prop::get) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b19() {
    check(r##"interface I { public $prop { &get; } }
class C implements I { }
echo "ok";"##, r##"Fatal error: Class C contains 1 abstract method and must therefore be declared abstract or implement the remaining method (I::$prop::get) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b20() {
    check(r##"interface I { public $prop { get; } }
$o = new class implements I { };
echo "ok";"##, r##"Fatal error: Class I@anonymous must implement 1 abstract method (I::$prop::get) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b21() {
    check(r##"interface I { public static $prop { get; } }
echo "ok";"##, r##"Fatal error: Cannot declare hooks for static property in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b23() {
    check(r##"abstract class A { public abstract $prop { get; } }
class B extends A { public $prop = 3; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn b24() {
    check(r##"abstract class A { protected abstract $prop { get; set; } }
class B extends A { public private(set) int $prop; }
echo "ok";"##, r##"Fatal error: Set access level of B::$prop must be omitted (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn b26() {
    check(r##"abstract class A { public abstract $p { get; } public abstract $q { get; } public abstract $r { get; } public abstract $s { get; } }
class B extends A { }
echo "ok";"##, r##"Fatal error: Class B contains 4 abstract methods and must therefore be declared abstract or implement the remaining methods (A::$p::get, A::$q::get, A::$r::get, ...) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}
