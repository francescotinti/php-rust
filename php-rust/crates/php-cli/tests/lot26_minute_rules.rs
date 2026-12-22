//! S-195, lot 26: parent in declared types, #[\Override] on hooks and static properties, interface method clashes, class-like and function redeclaration in one file
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn rc1() {
    check(r##"class A { }
trait A { }"##, r##"Fatal error: Cannot redeclare class A (previously declared in Command line code:1) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rc3() {
    check(r##"function f(){}
echo "x\n";
function F(){}"##, r##"Fatal error: Cannot redeclare function F() (previously declared in Command line code:1) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rc4() {
    check(r##"if (true) { class A {} } else { class A {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn rc5() {
    check(r##"namespace N;
class A { }
enum A { }"##, r##"Fatal error: Cannot redeclare class N\A (previously declared in Command line code:2) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rc8() {
    check(r##"class A { }
function g(){ class A {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn pp1() {
    check(r##"class Foo {}
class Bar extends Foo { function m(): parent|parent {} }"##, r##"Fatal error: Duplicate type Foo is redundant in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pp2() {
    check(r##"class Bar { function m(): parent|parent {} }
echo "ok";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pp3() {
    check(r##"namespace N; class Foo {}
class Bar extends Foo { function m(): parent|Foo {} }"##, r##"Fatal error: Duplicate type N\Foo is redundant in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pp4() {
    check(r##"class Bar extends \X\Foo { function m(): \x\foo|parent {} }"##, r##"Fatal error: Duplicate type X\Foo is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pp5() {
    check(r##"class Bar extends Foo { function m(): Foo|(parent&X) {} }"##, r##"Fatal error: Type Foo&X is redundant as it is more restrictive than type Foo in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pp6() {
    check(r##"class Foo {}
class Bar extends Foo { function m(): parent|int { return 1; } public ?parent $p; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn pp7() {
    check(r##"class Foo {}
class Bar extends Foo { function m() { return function(): parent|parent {}; } }
echo "ok";"##, r##"Fatal error: Duplicate type parent is redundant in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pp8() {
    check(r##"use X\Foo;
class Bar extends Foo { function m(parent|\X\Foo $a) {} }"##, r##"Fatal error: Duplicate type X\Foo is redundant in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pp9() {
    check(r##"class Foo {}
$o = new class extends Foo { function m(): parent|Foo {} };
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn pp10() {
    check(r##"trait T { function m(): parent|parent {} }
echo "ok";"##, r##"Fatal error: Duplicate type parent is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t2() {
    check(r##"trait A { }
class A { }"##, r##"Fatal error: Cannot redeclare trait A (previously declared in Command line code:1) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t3() {
    check(r##"trait A { }
trait a { }"##, r##"Fatal error: Cannot redeclare trait A (previously declared in Command line code:1) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t4() {
    check(r##"interface A { }
trait A { }"##, r##"Fatal error: Cannot redeclare interface A (previously declared in Command line code:1) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t5() {
    check(r##"trait A { }
enum A { }"##, r##"Fatal error: Cannot redeclare trait A (previously declared in Command line code:1) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t8() {
    check(r##"namespace N { trait A {} }
namespace M { class A {} echo "ok"; }"##, r##"ok"##, 0);
}

#[test]
fn t9() {
    check(r##"namespace N;
trait A {}
interface a {}"##, r##"Fatal error: Cannot redeclare trait N\A (previously declared in Command line code:2) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn f4() {
    check(r##"namespace N;
function f() {}
function F() {}"##, r##"Fatal error: Cannot redeclare function N\F() (previously declared in Command line code:2) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn f7() {
    check(r##"function f() {}
if (true) { function g() {} }
function h() {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn o1() {
    check(r##"class A { public $prop; }
class B extends A { public $prop {
 #[Override]
 get => 1; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn o2() {
    check(r##"class A { public $prop { get => 1; } }
class B extends A { public $prop {
 #[Override]
 get => 2; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn o3() {
    check(r##"interface I { public $prop { get; } }
class B implements I { public $prop {
 #[Override]
 get => 2;
 #[Override]
 set => 3; } }
echo "ok";"##, r##"Fatal error: B::$prop::set() has #[\Override] attribute, but no matching parent method exists in Command line code on line 6
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o4() {
    check(r##"abstract class A { abstract public $prop { set; } }
class B extends A { public $prop {
 #[Override]
 set { } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn o5() {
    check(r##"class A { private $prop { get => 1; } }
class B extends A { public $prop {
 #[Override]
 get => 2; } }
echo "ok";"##, r##"Fatal error: B::$prop::get() has #[\Override] attribute, but no matching parent method exists in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o6() {
    check(r##"class A { public static $c; }
class C extends A {
 #[\Override]
 public static mixed $c; }
echo "ok";"##, r##"Fatal error: Type of C::$c must be omitted to match the parent definition in class A in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o7() {
    check(r##"class A { private static $c; }
class C extends A {
 #[\Override]
 public static $c; }
echo "ok";"##, r##"Fatal error: C::$c has #[\Override] attribute, but no matching parent property exists in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o8() {
    check(r##"class A { public $c; }
class C extends A {
 #[\Override]
 public static $c; }
echo "ok";"##, r##"Fatal error: Cannot redeclare non static A::$c as static C::$c in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o9() {
    check(r##"trait T { public $p {
 #[Override]
 get => 1; } }
class A { public $p { get => 0; } }
class B extends A { use T; }
class C { use T; }
echo "ok";"##, r##"Fatal error: C::$p::get() has #[\Override] attribute, but no matching parent method exists in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o10() {
    check(r##"class A { public $prop { get => 1; } }
class M extends A {}
class B extends M { public $prop {
 #[Override]
 set { } } }
echo "ok";"##, r##"Fatal error: B::$prop::set() has #[\Override] attribute, but no matching parent method exists in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o11() {
    check(r##"class C { function __construct(
 #[Override]
 public $p) {} }
echo "ok";"##, r##"Fatal error: C::$p has #[\Override] attribute, but no matching parent property exists in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o12() {
    check(r##"trait T {
 #[Override]
 public static $s; }
class C { use T; }
echo "ok";"##, r##"Fatal error: C::$s has #[\Override] attribute, but no matching parent property exists in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o13() {
    check(r##"class A { public static $c; }
class C extends A {
 #[\Override]
 public static $c; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn o14() {
    check(r##"class C {
 #[\Override]
 public static mixed $c;
}
echo "Done";"##, r##"Fatal error: C::$c has #[\Override] attribute, but no matching parent property exists in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o15() {
    check(r##"class DemoClass {
 public string $hooked {
  #[DelayedTargetValidation]
  #[Override] // x
  get => $this->hooked;
  set => $value;
 }
}"##, r##"Fatal error: DemoClass::$hooked::get() has #[\Override] attribute, but no matching parent method exists in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn i1() {
    check(r##"interface d {
 static function B();
}
interface c {
 function b();
}
interface a extends d, c { }"##, r##"Fatal error: Cannot make non static method c::B() static in class d in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn i2() {
    check(r##"interface d {
 static function B();
}
interface c {
 function b();
}
class_alias("c", "w");
interface a extends d, w { }"##, r##"Fatal error: Cannot make non static method c::B() static in class d in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn i3() {
    check(r##"interface d {
 function B();
}
interface c {
 static function b();
}
interface a extends d, c { }"##, r##"Fatal error: Cannot make static method c::B() non static in class d in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn i4() {
    check(r##"interface d {
 static function B();
}
interface c {
 function b();
}
abstract class a implements d, c { }"##, r##"Fatal error: Cannot make non static method c::B() static in class d in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn i7() {
    check(r##"interface d {
 static function B();
}
interface c {
 function b();
}
abstract class a implements d, c { static function b() {} }"##, r##"Fatal error: Cannot make non static method c::b() static in class a in Command line code on line 7
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn i8() {
    check(r##"interface d {
 function B();
}
interface c {
 function b();
}
abstract class a implements d, c { }
interface e extends d, c {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn i9() {
    check(r##"interface base { function b(); }
interface d extends base {}
interface c extends base {}
class a implements d, c { function b() {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn o17() {
    check(r##"class A { public $prop { set { $this->prop = 42; } } }
class B extends A { public $prop {
 #[Override]
 get => parent::$prop::get(); } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn o18() {
    check(r##"class A { public $prop { set { } } }
class B extends A { public $prop {
 #[Override]
 get => 1; } }
echo "ok";"##, r##"Fatal error: B::$prop::get() has #[\Override] attribute, but no matching parent method exists in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}
