//! S-195, lot 28: hooks of a redeclared property: final hooks, get covariant / set contravariant, property type against a virtual or interface property, set visibility against an interface
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn g1() {
    check(r##"class A { public int $a { get => 1; } }
class B extends A {
 public int|float $a { get => 2; } }"##, r##"Fatal error: Declaration of B::$a::get(): int|float must be compatible with A::$a::get(): int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn g2() {
    check(r##"class A { public int|float $a { get => 1; } }
class B extends A {
 public int $a {
 get => 2; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn g3() {
    check(r##"class A { public $a { get => 1; } }
class B extends A {
 public $a { get => 2; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn g4() {
    check(r##"abstract class A { abstract public int $a { get; } }
class B extends A {
 public string $a { get => "x"; } }"##, r##"Fatal error: Declaration of B::$a::get(): string must be compatible with A::$a::get(): int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn g5() {
    check(r##"abstract class A { abstract public int|string $a { get; } }
class B extends A {
 public int $a { get => 2; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn g6() {
    check(r##"interface I { public int $a { get; } }
class B implements I {
 public string $a { get => "x"; } }"##, r##"Fatal error: Declaration of B::$a::get(): string must be compatible with I::$a::get(): int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn g7() {
    check(r##"interface I { public int|string $a { get; } }
class B implements I {
 public int $a = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn g8() {
    check(r##"interface I { public int $a { get; } }
class B implements I {
 public int|string $a = 1; }"##, r##"Fatal error: Type of B::$a must be subtype of int (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn g9() {
    check(r##"interface I { public int $a { get; } }
class B implements I {
 public $a = 1; }"##, r##"Fatal error: Type of B::$a must be subtype of int (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn g10() {
    check(r##"class A { public int $a { get => 1; } }
class B extends A {
 public float $a { get => 2.0; } }"##, r##"Fatal error: Declaration of B::$a::get(): float must be compatible with A::$a::get(): int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s1() {
    check(r##"interface I { public string|int $prop { set; } }
class C implements I {
 public string $prop { set => $value; } }"##, r##"Fatal error: Declaration of C::$prop::set(string $value): void must be compatible with I::$prop::set(string|int $value): void in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s2() {
    check(r##"interface I { public string $prop { set; } }
class C implements I {
 public string|int $prop { set => (string)$value; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn s3() {
    check(r##"interface I { public string|int $prop { set; } }
class C implements I {
 public string $prop = ""; }"##, r##"Fatal error: Type of C::$prop must be supertype of string|int (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s4() {
    check(r##"interface I { public string $prop { get; set; } }
class C implements I {
 public string|int $prop = ""; }"##, r##"Fatal error: Type of C::$prop must be string (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s5() {
    check(r##"abstract class A { abstract public string|int $prop { set; } }
class C extends A {
 public string $prop { set => $value; } }"##, r##"Fatal error: Declaration of C::$prop::set(string $value): void must be compatible with A::$prop::set(string|int $value): void in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s6() {
    check(r##"class A { public int $a { set(int $value) { $this->a = $value; } } }
class B extends A {
 public int $a { set(int|string $value) { $this->a = (int)$value; } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn s7() {
    check(r##"class A { public int $a { set(int|string $value) { $this->a = (int)$value; } } }
class B extends A {
 public int $a {
 set(int $value) { $this->a = $value; } } }"##, r##"Fatal error: Declaration of B::$a::set(int $value): void must be compatible with A::$a::set(string|int $value): void in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s8() {
    check(r##"class X {} class Y extends X {}
class A { public X $a { set(X $value) { $this->a = $value; } } }
class B extends A {
 public X $a {
 set(Y $value) { $this->a = $value; } } }"##, r##"Fatal error: Type of parameter $value of hook B::$a::set must be compatible with property type in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s9() {
    check(r##"class X {} class Y extends X {}
class A { public Y $a { set(Y $value) { $this->a = $value; } } }
class B extends A {
 public Y $a { set(X $value) { $this->a = $value; } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn s10() {
    check(r##"class A { public int $a { set(int|string $value) { $this->a = (int)$value; } } }
class B extends A {
 public int $a {
 set { $this->a = $value; } } }"##, r##"Fatal error: Declaration of B::$a::set(int $value): void must be compatible with A::$a::set(string|int $value): void in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s11() {
    check(r##"class A { public $a { set(int|string $value) { $this->a = $value; } } }
class B extends A {
 public $a {
 set { $this->a = $value; } } }
echo "ok";"##, r##"Fatal error: Type of parameter $value of hook A::$a::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s12() {
    check(r##"class A { public $a { set(int $value) { $this->a = $value; } } }
class B extends A {
 public $a {
 set(string $value) { $this->a = $value; } } }"##, r##"Fatal error: Type of parameter $value of hook A::$a::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s13() {
    check(r##"class A { public int $a { set(int $value) { $this->a = $value; } } }
class B extends A {
 public int $a = 3; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn s14() {
    check(r##"class A { public int $a { set(int|string $value) { $this->a = (int)$value; } } }
class B extends A {
 public int $a = 3; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn f1() {
    check(r##"class A { public $prop { final get => 1; } }
class B extends A {
 public $prop {
 get => 2; } }"##, r##"Fatal error: Cannot override final property hook A::$prop::get() in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn f2() {
    check(r##"class A { public $prop { final get => 1; } }
class B extends A {
 public $prop { set { } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn f3() {
    check(r##"class A { public $prop { final set { } } }
class B extends A {
 public $prop {
 set { } } }"##, r##"Fatal error: Cannot override final property hook A::$prop::set() in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn f4() {
    check(r##"class A { public $prop { final get => 1; } }
class B extends A {
 public $prop = 3; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn f5() {
    check(r##"class A { final public $prop { get => 1; } }
class B extends A {
 public $prop { get => 2; } }"##, r##"Fatal error: Cannot override final property A::$prop in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn f6() {
    check(r##"class A { public final $prop { get => 1; } }
class B extends A {
 public $prop; }"##, r##"Fatal error: Cannot override final property A::$prop in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn f7() {
    check(r##"class A { public $prop { final get => 1; final set {} } }
class B extends A {
 public $prop {
 set {}
 get => 1; } }"##, r##"Fatal error: Cannot override final property hook A::$prop::get() in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r1() {
    check(r##"interface I { public int $prop { get; set; } }
class C implements I {
 public function __construct(public readonly int $prop) {} }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r2() {
    check(r##"interface I { public int $prop { get; } }
class C implements I {
 public function __construct(public readonly int $prop) {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn r3() {
    check(r##"interface I { public int $prop { set; } }
class C implements I {
 public private(set) int $prop = 1; }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r4() {
    check(r##"interface I { public int $prop { get; } }
class C implements I {
 public private(set) int $prop = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn r5() {
    check(r##"abstract class A { abstract public int $prop { get; set; } }
class C extends A {
 public private(set) int $prop = 1; }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r6() {
    check(r##"abstract class A { abstract public int $prop { set; } }
class C extends A {
 public protected(set) int $prop = 1; }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r7() {
    check(r##"interface I { public int $prop { get; set; } }
class C implements I {
 public readonly int $prop; }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r8() {
    check(r##"class A { public int $prop = 1; }
class C extends A {
 public private(set) int $prop = 1; }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r9() {
    check(r##"interface I { public int $prop { get; set; } }
abstract class C implements I {
 public private(set) int $prop = 1; }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn r10() {
    check(r##"interface I { public int $prop { set; } }
interface J extends I {}
class C implements J {
 public protected(set) int $prop = 1; }"##, r##"Fatal error: Set access level of C::$prop must be omitted (as in class I) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v1() {
    check(r##"class A { public int $a { get => 1; set {} } }
class B extends A {
 public int|string $a { get => 2; set {} } }"##, r##"Fatal error: Declaration of B::$a::get(): string|int must be compatible with A::$a::get(): int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v2() {
    check(r##"interface I { public $a { get; } }
class B implements I {
 public int $a = 1; }"##, r##"Fatal error: Type of B::$a must be omitted to match the parent definition in class I in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v3() {
    check(r##"class A { public int $a { get => 1; set {} } }
class B extends A {
 public int|string $a = 1; }"##, r##"Fatal error: Type of B::$a must be int (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v4() {
    check(r##"interface I { public int $a { get; set; } }
class B implements I {
 public int $a = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v5() {
    check(r##"interface I { public int $a { get; } }
interface J { public int|string $a { get; } }
class B implements I, J {
 public int $a = 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v6() {
    check(r##"interface I { public int $a { get; } }
class P { public int $a = 1; }
class B extends P implements I {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v7() {
    check(r##"interface I { public int $a { get; } }
class B implements I {
 protected int $a = 1; }"##, r##"Fatal error: Access level to B::$a must be public (as in class I) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v8() {
    check(r##"interface I { public int $a { get; } }
class B implements I {
 public static int $a = 1; }"##, r##"Fatal error: Cannot redeclare non static I::$a as static B::$a in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v9() {
    check(r##"interface I { public string $prop { set(int|string $value); } }
class C implements I {
 public string|int $prop; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v10() {
    check(r##"abstract class A { abstract public string $prop { set(int|string $value); } }
class C extends A {
 public string $prop; }"##, r##"Fatal error: Set type of C::$prop must be supertype of string|int (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v11() {
    check(r##"interface I { public string $prop { set(int|string $value); } }
class C implements I {
 public string $prop { set(string|int $value) { $this->prop = (string)$value; } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v12() {
    check(r##"interface I { public iterable $a { get; } }
class B implements I {
 public array $a = []; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v13() {
    check(r##"interface I { public self $a { get; } }
class B implements I {
 public B $a; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v14() {
    check(r##"class A { public mixed $a { get => 1; } }
class B extends A {
 public $a { get => 2; } }"##, r##"Fatal error: Declaration of B::$a::get() must be compatible with A::$a::get(): mixed in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v15() {
    check(r##"trait T { public int $a = 1; }
interface I { public int $a { get; } }
class B implements I { use T; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v16() {
    check(r##"class A { public ?A $a { get => null; } }
class B extends A {
 public B $a { get => new B; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v17() {
    check(r##"class A { public int $a { set { } } }
class B extends A {
 public $a {
 set { } } }"##, r##"Fatal error: Type of B::$a must be supertype of int (as in class A) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v18() {
    check(r##"class A { public $a { get => 1; } }
class B extends A {
 public int $a {
 get => 2; } }"##, r##"Fatal error: Type of B::$a must be omitted to match the parent definition in class A in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn v20() {
    check(r##"interface X {}
interface Y extends X {}
class Test {
 public Y $prop {
 set(X $prop) {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v21() {
    check(r##"class Test {
 public int $prop {
 set(int|string $v) { $this->prop = (int)$v; } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v22() {
    check(r##"class Test {
 public Unknown1 $prop {
 set(Unknown1|int $v) {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v23() {
    check(r##"class Test {
 public self $prop {
 set(Test $v) {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v24() {
    check(r##"namespace N;
class Test {
 public \Countable $prop {
 set(\Countable|\Traversable $v) {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v25() {
    check(r##"class Test {
 public ArrayObject $prop {
 set(Countable $v) {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v26() {
    check(r##"class Test {
 public ?Test $prop {
 set(Test|null|int $v) {} } }
echo "ok";"##, r##"ok"##, 0);
}
