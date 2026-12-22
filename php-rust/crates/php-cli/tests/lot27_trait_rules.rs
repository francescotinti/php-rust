//! S-195, lot 27: trait composition: conflicting properties, invalid adaptations (insteadof / as), alias collisions, readonly classes
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p1() {
    check(r##"trait T { static $same = true; }
class C { use T;
 public $same = true; }"##, r##"Fatal error: C and T define the same property ($same) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p2() {
    check(r##"trait T { public $same = true; }
class C { use T;
 public $same = 2; }"##, r##"Fatal error: C and T define the same property ($same) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p3() {
    check(r##"trait T { public $same = true; }
class C { use T;
 public $same = true; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p4() {
    check(r##"trait T1 { public int $prop; }
trait T2 { public string $prop; }
class C { use T1, T2; }"##, r##"Fatal error: T1 and T2 define the same property ($prop) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p5() {
    check(r##"trait T1 { public int $prop; }
trait T2 { public readonly int $prop; }
class C { use T1, T2; }"##, r##"Fatal error: T1 and T2 define the same property ($prop) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p6() {
    check(r##"trait T { public $prop { get { return 1; } } }
class C { use T;
 public $prop { get { return 1; } } }"##, r##"Fatal error: C and T define the same hooked property ($prop) in the composition of C. Conflict resolution between hooked properties is currently not supported. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p7() {
    check(r##"trait T { public $a; }
class C { use T;
 public $a = null; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p8() {
    check(r##"trait T { public $a = 1; }
class C { use T;
 public $a = 1.0; }"##, r##"Fatal error: C and T define the same property ($a) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p9() {
    check(r##"trait T { public $a = 1; }
class C { use T;
 protected $a = 1; }"##, r##"Fatal error: C and T define the same property ($a) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p10() {
    check(r##"trait T { public int $a; }
class C { use T;
 public int $a = 0; }"##, r##"Fatal error: C and T define the same property ($a) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p11() {
    check(r##"trait T { public $a = [1, 2]; }
class C { use T;
 public $a = [1, 2]; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p13() {
    check(r##"trait T { public $a = self::X; }
class C { const X = 1; use T;
 public $a = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p14() {
    check(r##"trait T { public $a = "x"; }
class P { public $a = "y"; }
class C extends P { use T; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p15() {
    check(r##"trait T { public $a = 1; }
class C { use T;
 function __construct(public $a) {} }"##, r##"Fatal error: C and T define the same property ($a) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p16() {
    check(r##"trait T { public $a; }
class C { use T;
 function __construct(public $a) {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p17() {
    check(r##"trait T { public static $a = 1; }
class C { use T;
 public static $a = 2; }"##, r##"Fatal error: C and T define the same property ($a) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p18() {
    check(r##"trait T { public static $a = 1; }
class C { use T;
 public static $a = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p19() {
    check(r##"trait T1 { public $a = 1; }
trait T2 { use T1; public $a = 2; }
echo "ok";"##, r##"Fatal error: T2 and T1 define the same property ($a) in the composition of T2. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p20() {
    check(r##"trait T { public ?int $a = null; }
class C { use T;
 public int|null $a = null; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p22() {
    check(r##"trait T { public $a = "a"; }
class C { use T;
 public $a = 'a'; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p23() {
    check(r##"echo "x\n";
trait T { public $same = true; }
class C { use T;
 public $same = 2; }"##, r##"x

Fatal error: C and T define the same property ($same) in the composition of C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p24() {
    check(r##"trait T { public $prop; }
readonly class C { use T; }"##, r##"Fatal error: Readonly class C cannot use trait with a non-readonly property T::$prop in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p25() {
    check(r##"trait T { public readonly int $prop; }
readonly class C { use T; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p26() {
    check(r##"trait T { public static $prop; }
readonly class C { use T; }"##, r##"Fatal error: Readonly class C cannot use trait with a non-readonly property T::$prop in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p27() {
    check(r##"trait T { public $a = -1; }
class C { use T;
 public $a = -1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p28() {
    check(r##"trait T { public $a = 1 + 1; }
class C { use T;
 public $a = 2; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p29() {
    check(r##"trait T { final public $a = 1; }
class C { use T;
 public $a = 1; }"##, r##""##, 0);
}

#[test]
fn p30() {
    check(r##"trait T { var $a = 1; }
class C { use T;
 public $a = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn d1() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1 {
 T2::foo insteadof T1; } }"##, r##"Fatal error: Required Trait T2 wasn't added to C in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d2() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1 {
 T1::foo insteadof T2; } }"##, r##"Fatal error: Required Trait T2 wasn't added to C in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d3() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1 {
 T2::foo as private; } }"##, r##"Fatal error: Required Trait T2 wasn't added to C in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d4() {
    check(r##"trait A {}
trait B { public function bar() {} }
class C { use A, B {
 A::bar insteadof B; } }"##, r##"Fatal error: A precedence rule was defined for A::bar but this method does not exist in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d5() {
    check(r##"trait T1 { function func() {} }
trait T2 { function func() {} }
class Bar { function func() {}
 use T1 { func as f1; }
 use T2 { func as f2; } }"##, r##"Fatal error: An alias was defined for method func(), which exists in both T1 and T2. Use T1::func or T2::func to resolve the ambiguity in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d6() {
    check(r##"trait T {}
class C { use T {
 WrongClass::method insteadof C; } }"##, r##"Fatal error: Could not find trait WrongClass in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d7() {
    check(r##"class P { function method() {} }
trait TT { function method() {} }
class C extends P { use TT {
 TT::method as methodAlias;
 P::method insteadof TT; } }"##, r##"Fatal error: Class P is not a trait, Only traits may be used in 'as' and 'insteadof' statements in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d8() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1, T2 {
 T1::foo insteadof T2; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn d9() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1, T2 {
 T1::foo insteadof T1; } }"##, r##"Fatal error: Inconsistent insteadof definition. The method foo is to be used from T1, but T1 is also on the exclude list in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d10() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1, T2 {
 T1::foo insteadof T2;
 T2::foo as bar; } }
(new C)->bar(); echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn d11() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1 {
 T1::foo insteadof Nope; } }"##, r##"Fatal error: Could not find trait Nope in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d12() {
    check(r##"trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1 {
 Nope::foo as x; } }"##, r##"Fatal error: Could not find trait Nope in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d14() {
    check(r##"trait T1 { function func() {} }
trait T2 { function func() {} }
class Bar { use T1, T2 { T1::func insteadof T2; func as f1; } }
echo "ok";"##, r##"Fatal error: An alias was defined for method func(), which exists in both T1 and T2. Use T1::func or T2::func to resolve the ambiguity in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d15() {
    check(r##"trait T1 { function func() {} }
trait T2 { abstract function func(); }
class Bar { use T1, T2 { func as f1; } }
echo "ok";"##, r##"Fatal error: An alias was defined for method func(), which exists in both T1 and T2. Use T1::func or T2::func to resolve the ambiguity in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d16() {
    check(r##"trait T1 { function a() {} }
class C { use T1 { T1::a insteadof T1; } }"##, r##"Fatal error: Inconsistent insteadof definition. The method a is to be used from T1, but T1 is also on the exclude list in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d17() {
    check(r##"trait T1 { function a() {} }
trait T2 { function a() {} }
class C { use T1 { T1::a as b; }
 use T2 { T2::a insteadof T1; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn c1() {
    check(r##"trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use Hello, World { hello as world; } }"##, r##"Fatal error: Trait method World::world has not been applied as M::world, because of collision with Hello::world in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c2() {
    check(r##"trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use Hello, World { world as hello; } }"##, r##"Fatal error: Trait method World::world has not been applied as M::hello, because of collision with Hello::hello in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c3() {
    check(r##"trait T { function a() { echo "a"; } function b() { echo "b"; } }
class M { use T { a as b; } }
(new M)->b();"##, r##"Fatal error: Trait method T::b has not been applied as M::b, because of collision with T::b in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c4() {
    check(r##"trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use Hello, World { hello as world; }
 function world() { echo "own"; } }
(new M)->world();"##, r##"own"##, 0);
}

#[test]
fn c5() {
    check(r##"trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use World, Hello { hello as world; } }"##, r##"Fatal error: Trait method Hello::hello has not been applied as M::world, because of collision with World::world in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c6() {
    check(r##"trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } function x() {} }
class M { use Hello, World { hello as world; Hello::hello insteadof World; } }
echo "ok";"##, r##"Fatal error: Trait method World::world has not been applied as M::world, because of collision with Hello::world in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c7() {
    check(r##"trait Hello { function hello() { echo "H"; } }
trait World { abstract function world(); }
class M { use Hello, World { hello as world; } }
(new M)->world();"##, r##"H"##, 0);
}

#[test]
fn c8() {
    check(r##"trait Hello { function hello() { echo "H"; } }
class M { use Hello { hello as a; hello as a; } }
(new M)->a();"##, r##"H"##, 0);
}

#[test]
fn c9() {
    check(r##"trait Hello { function hello() { echo "H"; } }
class M { use Hello { hello as HELLO; } }
(new M)->hello();"##, r##"H"##, 0);
}

#[test]
fn e2() {
    check(r##"trait X { public const Other = 1; }
enum D { use X;
 case Up; }
echo D::Other;"##, r##"1"##, 0);
}

#[test]
fn d18() {
    check(r##"namespace N;
trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1 {
 T2::foo insteadof T1; } }"##, r##"Fatal error: Required Trait N\T2 wasn't added to N\C in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d19() {
    check(r##"namespace N;
trait T {}
class C { use T {
 Wrong::method insteadof C; } }"##, r##"Fatal error: Could not find trait N\Wrong in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p31() {
    check(r##"namespace N;
trait T { public $same = true; }
class C { use T;
 public $same = 2; }"##, r##"Fatal error: N\C and N\T define the same property ($same) in the composition of N\C. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p32() {
    check(r##"trait T { public $a = 1; }
class C { use T; }
class D extends C { public $a = 2; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p33() {
    check(r##"trait T { public $a = 1; public static $s = "x"; protected ?int $n = null; }
class C { use T;
 public $a = 1; public static $s = "x"; protected ?int $n = null; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn p34() {
    check(r##"trait T { public $a = 1; }
$o = new class { use T;
 public $a = 2; };"##, r##"Fatal error: class@anonymous and T define the same property ($a) in the composition of class@anonymous. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p35() {
    check(r##"trait T { private int $x = 0; }
final class C { use T;
 private int $x = 0; function __construct() { echo $this->x; } }
new C;"##, r##"0"##, 0);
}

#[test]
fn c10() {
    check(r##"namespace N;
trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use Hello, World { hello as world; } }"##, r##"Fatal error: Trait method N\World::world has not been applied as N\M::world, because of collision with N\Hello::world in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}
