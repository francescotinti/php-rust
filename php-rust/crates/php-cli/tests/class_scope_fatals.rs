//! S-195 p.90 — self, parent and static where Zend knows the scope while compiling (a free function, a class
//! without a parent), the constant-expression forms of static::, and the valid look-alikes (rebound closures,
//! traits, enums, interfaces, anonymous classes). Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
}

#[test]
fn p90_class_scope_0() {
    check(r##"function f() { return static::class; } f(); echo "Done\n";"##, r##"Fatal error: Cannot use "static" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_1() {
    check(r##"function f() { return self::class; } echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_2() {
    check(r##"function f() { return parent::class; } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_3() {
    check(r##"function f() { return new self; } echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_4() {
    check(r##"function f() { return new static; } echo "Done\n";"##, r##"Fatal error: Cannot use "static" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_5() {
    check(r##"function f() { return new parent; } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_6() {
    check(r##"function f() { return self::X; } echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_7() {
    check(r##"function f() { return static::m(); } echo "Done\n";"##, r##"Fatal error: Cannot use "static" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_8() {
    check(r##"function f() { return parent::m(); } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_9() {
    check(r##"function f() { return self::$p; } echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_10() {
    check(r##"function f() { return $x instanceof self; } echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_11() {
    check(r##"function f(self $a) {} echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_12() {
    check(r##"function f(): static {} echo "Done\n";"##, r##"Fatal error: Cannot use "static" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_13() {
    check(r##"function f(parent $a) {} echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_14() {
    check(r##"function f(): self {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_15() {
    check(r##"$f = function () { return self::class; }; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_16() {
    check(r##"$f = fn() => static::class; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_17() {
    check(r##"$f = function () { return new parent; }; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_18() {
    check(r##"function g() { $f = function () { return self::class; }; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_19() {
    check(r##"function g() { try {} catch (self $e) {} } echo "Done\n";"##, r##"Fatal error: Bad class name in the catch statement in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_20() {
    check(r##"class P { const X = static::class; } echo "Done\n";"##, r##"Fatal error: static::class cannot be used for compile-time class name resolution in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_21() {
    check(r##"class P { const X = static::Y; } echo "Done\n";"##, r##"Fatal error: "static::" is not allowed in compile-time constants in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_22() {
    check(r##"class P { public $x = static::class; } echo "Done\n";"##, r##"Fatal error: static::class cannot be used for compile-time class name resolution in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_23() {
    check(r##"class P { function f($a = static::class) {} } echo "Done\n";"##, r##"Fatal error: static::class cannot be used for compile-time class name resolution in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_24() {
    check(r##"class P { const X = self::class; } echo P::X; echo "Done\n";"##, r##"PDone"##);
}

#[test]
fn p90_class_scope_25() {
    check(r##"class P2 { const X = parent::class; } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_26() {
    check(r##"class P3 { function f() { return parent::class; } } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_27() {
    check(r##"class P4 { function f() { return parent::m(); } } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_28() {
    check(r##"class P5 { function f() { return new parent; } } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_29() {
    check(r##"class P6 { function f(parent $p) {} } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_30() {
    check(r##"class P7 { function f(): parent {} } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_31() {
    check(r##"class P8 { public parent $p; } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_32() {
    check(r##"class P9 { function f() { return parent::X; } } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_33() {
    check(r##"class Pa { function f() { return parent::$x; } } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_34() {
    check(r##"class Pb { function f() { return $a instanceof parent; } } echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_35() {
    check(r##"trait T { function f() { return parent::class; } } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_36() {
    check(r##"interface I { const X = parent::class; } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_37() {
    check(r##"enum E { case A; function f() { return parent::class; } } echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_38() {
    check(r##"class Pc { function f() { return function () { return parent::class; }; } } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p90_class_scope_39() {
    check(r##"abstract class Pd { static function f() { return static::class; } const C = [self::class]; } echo count(Pd::C); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p90_class_scope_40() {
    check(r##"echo static::class; echo "Done\n";"##, r##"Fatal error: Uncaught Error: Cannot use "static" in the global scope in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p90_class_scope_41() {
    check(r##"const Z2 = static::class; echo "Done\n";"##, r##"Fatal error: static::class cannot be used for compile-time class name resolution in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_42() {
    check(r##"$a = 5; echo $a::class; echo "Done\n";"##, r##"Fatal error: Uncaught TypeError: Cannot use "::class" on int in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p90_class_scope_43() {
    check(r##"echo (new stdClass)::class; echo "Done\n";"##, r##"stdClassDone"##);
}

#[test]
fn p90_class_scope_44() {
    check(r##"$o = new stdClass; echo $o::class; echo "Done\n";"##, r##"stdClassDone"##);
}

#[test]
fn p90_class_scope_45() {
    check(r##"echo f()::class; function f() { return new stdClass; } echo "Done\n";"##, r##"stdClassDone"##);
}

#[test]
fn p90_class_scope_46() {
    check(r##"class R { const C = self::{"x"}; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p90_class_scope_47() {
    check(r##"class R2 { const C = ("R2")::X; const X = 1; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p90_class_scope_48() {
    check(r##"function f($a = new self) {} echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p90_class_scope_49() {
    check(r##"static $s = f2(); function f2() { return 1; } echo $s; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p90_class_scope_50() {
    check(r##"class Ra { const C = 1 ?: 2; const D = 1 ?? 2; const E = [1][0]; const F = "a" . 1; const G = !1; const H = (int) "5"; } echo Ra::H; echo "Done\n";"##, r##"5Done"##);
}

#[test]
fn p90_class_scope_51() {
    check(r##"class Rd { const C = static::class . "x"; } echo "Done\n";"##, r##"Fatal error: static::class cannot be used for compile-time class name resolution in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_52() {
    check(r##"class Ri { const C = __CLASS__ . __LINE__; } echo Ri::C; echo "Done\n";"##, r##"Ri1Done"##);
}

#[test]
fn p90_class_scope_53() {
    check(r##"$x = "a"; new $x::$y; echo "Done\n";"##, r##"Fatal error: Uncaught Error: Class "a" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p90_class_scope_54() {
    check(r##"echo A::{5}; echo "Done\n";"##, r##"Fatal error: Uncaught Error: Class "A" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p90_class_scope_55() {
    check(r##"A::{"x"}(); echo "Done\n";"##, r##"Fatal error: Uncaught Error: Class "A" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p90_class_scope_56() {
    check(r##"function f(\self $a) {} echo "Done\n";"##, r##"Fatal error: '\self' is an invalid class name in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_57() {
    check(r##"new \static; echo "Done\n";"##, r##"Fatal error: '\static' is an invalid class name in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_58() {
    check(r##"use self as X; echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p90_class_scope_59() {
    check(r##"use A\self; echo "Done\n";"##, r##"Fatal error: Cannot use A\self as self because 'self' is a special class name in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_60() {
    check(r##"use A as self; echo "Done\n";"##, r##"Fatal error: Cannot use A as self because 'self' is a special class name in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_61() {
    check(r##"use A as int; echo "Done\n";"##, r##"Fatal error: Cannot use A as int because 'int' is a special class name in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_62() {
    check(r##"namespace self; echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p90_class_scope_63() {
    check(r##"namespace A\static; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_64() {
    check(r##"namespace int\x; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_65() {
    check(r##"class A { use self\B; } echo "Done\n";"##, r##"Fatal error: Uncaught Error: Trait "self\B" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p90_class_scope_66() {
    check(r##"class A { function f() { return [self::class, static::class, new self, new static, self::X, static::g()]; } const X = 1; static function g() { return 2; } } echo count((new A)->f()); echo "Done\n";"##, r##"6Done"##);
}

#[test]
fn p90_class_scope_67() {
    check(r##"class B0 { const Y = 3; static function g() { return 4; } function __construct(public int $v = 1) {} } class B extends B0 { function __construct() { parent::__construct(2); } function f(): static { return $this; } function h(self $a, parent $b): self|parent|null { return null; } const Z = parent::Y + self::Y; public ?parent $p = null; } echo B::Z, get_class((new B)->f()); echo "Done\n";"##, r##"6BDone"##);
}

#[test]
fn p90_class_scope_68() {
    check(r##"trait T2 { function f() { return [parent::class, self::class, static::class]; } function g(self $s): static { return $this; } } class TB {} class TC extends TB { use T2; } echo implode(",", (new TC)->f()); echo "Done\n";"##, r##"TB,TC,TCDone"##);
}

#[test]
fn p90_class_scope_69() {
    check(r##"$f = function () { return [self::class, static::class, parent::class]; }; class U0 {} class U extends U0 {} echo implode(",", Closure::bind($f, null, U::class)()); echo "Done\n";"##, r##"U,U,U0Done"##);
}

#[test]
fn p90_class_scope_70() {
    check(r##"function free() { return function () { return self::class; }; } class W {} echo Closure::bind(free(), null, W::class)(); echo "Done\n";"##, r##"WDone"##);
}

#[test]
fn p90_class_scope_71() {
    check(r##"function free2() { return fn(self $x): static => new static; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_72() {
    check(r##"enum En { case A; case B; const D = self::A; function f(): self { return self::B; } static function g(): static { return static::A; } } echo En::g()->name, En::D->f()->name; echo "Done\n";"##, r##"ABDone"##);
}

#[test]
fn p90_class_scope_73() {
    check(r##"interface Ifc { const X = 1; const Y = self::X; function f(self $a): static; } echo Ifc::Y; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p90_class_scope_74() {
    check(r##"$o = new class extends ArrayObject { function f() { return parent::count(); } }; echo $o->f(); echo "Done\n";"##, r##"0Done"##);
}

#[test]
fn p90_class_scope_75() {
    check(r##"class Cx { function f() { return new class { function g() { return self::class; } }; } } echo strlen(get_class((new Cx)->f())) > 5; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p90_class_scope_76() {
    check(r##"class Dx { function f() { try { throw new Dx; } catch (Dx | Exception $e) { return static fn() => static::class; } } } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_77() {
    check(r##"namespace N1; use A\B as C, D\E; use function A\self; use const A\int; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_78() {
    check(r##"class Ex { const A = self::class; const B = [self::A, Ex::class]; public $p = self::A; function f($x = self::B, $y = Ex::A) { return static::class; } } echo (new Ex)->f(); echo "Done\n";"##, r##"ExDone"##);
}

#[test]
fn p90_class_scope_79() {
    check(r##"class Fx { public static function make(): static { return new static(); } public function with(): static { $c = clone $this; return $c; } } echo get_class(Fx::make()->with()); echo "Done\n";"##, r##"FxDone"##);
}

#[test]
fn p90_class_scope_80() {
    check(r##"abstract class Gx { abstract function f(): static; static function g() { return static function () { return new static; }; } } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_81() {
    check(r##"function outer() { class InnerK { function f() { return self::class; } } return (new InnerK)->f(); } echo outer(); echo "Done\n";"##, r##"InnerKDone"##);
}

#[test]
fn p90_class_scope_82() {
    check(r##"class Hx { function f() { function inner_h() { return 1; } return self::class; } } echo (new Hx)->f(); echo "Done\n";"##, r##"HxDone"##);
}

#[test]
fn p90_class_scope_83() {
    check(r##"class Ix { function f() { function inner_i() { return self::class; } } } echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_84() {
    check(r##"eval("class Jx { function f() { return parent::class; } }"); echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_85() {
    check(r##"function f($a = self::X) {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_86() {
    check(r##"function f($a = parent::X) {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_87() {
    check(r##"function f($a = self::class) {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_88() {
    check(r##"function f($a = new parent) {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_89() {
    check(r##"class Z1 { const C = parent::X; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_90() {
    check(r##"class Z2 { function f($a = parent::X, $b = new parent) {} } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_91() {
    check(r##"class Z3 { public $p = parent::X; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_92() {
    check(r##"function f() { static $s = self::X; } echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_93() {
    check(r##"function f() { static $s = new self; } echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_94() {
    check(r##"function f() { static $s = self::class; } echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_95() {
    check(r##"enum Z4: string { case A = parent::X; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_96() {
    check(r##"#[A(self::X)] function fa() {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p90_class_scope_97() {
    check(r##"#[A(self::class)] function fb() {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_98() {
    check(r##"class Z5 { #[A(parent::class)] function f() {} } echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_99() {
    check(r##"class Z6 { const C = static::X; } echo "Done\n";"##, r##"Fatal error: "static::" is not allowed in compile-time constants in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_100() {
    check(r##"function f($a = static::X) {} echo "Done\n";"##, r##"Fatal error: "static::" is not allowed in compile-time constants in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_101() {
    check(r##"function f($a = static::class) {} echo "Done\n";"##, r##"Fatal error: Cannot use "static" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p90_class_scope_102() {
    check(r##"class A0 { public $foo { get { return 1; } } } class A extends A0 { public $foo { get { return parent::$foo::get() + 1; } } } echo (new A)->foo; echo "Done\n";"##, r##"2Done"##);
}
