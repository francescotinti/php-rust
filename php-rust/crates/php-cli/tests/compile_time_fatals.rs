//! S-195 p.88 — the compile-time Fatals Zend raises before running a unit (reserved class names, writes to
//! $this, modifiers, zend_begin_method_decl, break/continue, yield, return against the return type), and the
//! valid look-alikes that must not bite. Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected, "script: {script}");
}

#[test]
fn p88_compile_fatal_0() {
    check(r##"class test extends self {} echo "Done\n";"##, r##"
Fatal error: Cannot use "self" as class name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_1() {
    check(r##"class test extends parent {} echo "Done\n";"##, r##"
Fatal error: Cannot use "parent" as class name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_2() {
    check(r##"class Foo extends static {} echo "Done\n";"##, r##"
Fatal error: Cannot use "static" as class name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_3() {
    check(r##"class test implements self {} echo "Done\n";"##, r##"
Fatal error: Cannot use "self" as interface name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_4() {
    check(r##"class t implements parent {} echo "Done\n";"##, r##"
Fatal error: Cannot use "parent" as interface name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_5() {
    check(r##"class t implements static {} echo "Done\n";"##, r##"
Fatal error: Cannot use "static" as interface name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_6() {
    check(r##"interface Foo extends static {} echo "Done\n";"##, r##"
Fatal error: Cannot use "static" as interface name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_7() {
    check(r##"interface Foo extends self {} echo "Done\n";"##, r##"
Fatal error: Cannot use "self" as interface name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_8() {
    check(r##"class T { use static; } echo "Done\n";"##, r##"
Fatal error: Cannot use "static" as trait name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_9() {
    check(r##"class T { use self; } echo "Done\n";"##, r##"
Fatal error: Cannot use "self" as trait name, as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_10() {
    check(r##"class self {} echo "Done\n";"##, r##"
Fatal error: Cannot use "self" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_11() {
    check(r##"class parent {} echo "Done\n";"##, r##"
Fatal error: Cannot use "parent" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_12() {
    check(r##"interface self {} echo "Done\n";"##, r##"
Fatal error: Cannot use "self" as an interface name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_13() {
    check(r##"enum parent {} echo "Done\n";"##, r##"
Fatal error: Cannot use "parent" as an enum name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_14() {
    check(r##"class int {} echo "Done\n";"##, r##"
Fatal error: Cannot use "int" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_15() {
    check(r##"class Iterable {} echo "Done\n";"##, r##"
Fatal error: Cannot use "Iterable" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_16() {
    check(r##"class mixed {} echo "Done\n";"##, r##"
Fatal error: Cannot use "mixed" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_17() {
    check(r##"class never {} echo "Done\n";"##, r##"
Fatal error: Cannot use "never" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_18() {
    check(r##"class null {} echo "Done\n";"##, r##"
Fatal error: Cannot use "null" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_19() {
    check(r##"class t { function f() { $this = 1; } } echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_20() {
    check(r##"function f() { $a = 1; $this = &$a; } echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_21() {
    check(r##"[$this] = [1]; echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_22() {
    check(r##"list("a" => $this) = []; echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_23() {
    check(r##"foreach ([1] as $this) {} echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_24() {
    check(r##"foreach ([1] as $this => $v) {} echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_25() {
    check(r##"foreach ([1] as &$this) {} echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_26() {
    check(r##"foreach ([[1]] as [$this]) {} echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_27() {
    check(r##"function f($this) {} echo "Done\n";"##, r##"
Fatal error: Cannot use $this as parameter in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_28() {
    check(r##"$f = function ($this) {}; echo "Done\n";"##, r##"
Fatal error: Cannot use $this as parameter in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_29() {
    check(r##"$f = fn($this) => 1; echo "Done\n";"##, r##"
Fatal error: Cannot use $this as parameter in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_30() {
    check(r##"class c { function m($this) {} } echo "Done\n";"##, r##"
Fatal error: Cannot use $this as parameter in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_31() {
    check(r##"function f() { global $this; } echo "Done\n";"##, r##"
Fatal error: Cannot use $this as global variable in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_32() {
    check(r##"function f() { static $this; } echo "Done\n";"##, r##"
Fatal error: Cannot use $this as static variable in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_33() {
    check(r##"function f() { unset($this); } echo "Done\n";"##, r##"
Fatal error: Cannot unset $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_34() {
    check(r##"try {} catch (Exception $this) {} echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_35() {
    check(r##"$f = function () use ($this) {}; echo "Done\n";"##, r##"
Fatal error: Cannot use $this as lexical variable in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_36() {
    check(r##"$x = &$this; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Using $this when not in object context in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_37() {
    check(r##"function f() { $y = &$this; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_38() {
    check(r##"$a = [&$this]; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Using $this when not in object context in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_39() {
    check(r##"f($this = 5); echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_40() {
    check(r##"class NotAbstract { abstract public function bar(); } echo "Done\n";"##, r##"
Fatal error: Class NotAbstract declares abstract method bar() and must therefore be declared abstract in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_41() {
    check(r##"class t { final abstract function foo(); } echo "Done\n";"##, r##"
Fatal error: Cannot use the final modifier on an abstract method in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_42() {
    check(r##"class t { abstract final function foo(); } echo "Done\n";"##, r##"
Fatal error: Cannot use the final modifier on an abstract method in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_43() {
    check(r##"$c = new class {
 abstract public function f();
}; echo "Done\n";"##, r##"
Fatal error: Anonymous class method f() must not be abstract in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_44() {
    check(r##"abstract class a {} class Impl extends a {
 function Foo();
} echo "Done\n";"##, r##"
Fatal error: Non-abstract method Impl::Foo() must contain body in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_45() {
    check(r##"class t { static abstract function foo(); } echo "Done\n";"##, r##"
Fatal error: Class t declares abstract method foo() and must therefore be declared abstract in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_46() {
    check(r##"$x = new abstract class {}; echo "Done\n";"##, r##"
Fatal error: Cannot use the abstract modifier on an anonymous class in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_47() {
    check(r##"$x = new final class {}; echo "Done\n";"##, r##"
Fatal error: Cannot use the final modifier on an anonymous class in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_48() {
    check(r##"class T { use X { foo as readonly; } } echo "Done\n";"##, r##"
Fatal error: Cannot use the readonly modifier on a method in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_49() {
    check(r##"class T { use X { foo as static; } } echo "Done\n";"##, r##"
Fatal error: Cannot use "static" as method modifier in trait alias in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_50() {
    check(r##"class T { use X { foo as abstract; } } echo "Done\n";"##, r##"
Fatal error: Cannot use "abstract" as method modifier in trait alias in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_51() {
    check(r##"enum E { abstract function f(); } echo "Done\n";"##, r##"
Fatal error: Enum method E::f() must not be abstract in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_52() {
    check(r##"interface I { abstract function f(); } echo "Done\n";"##, r##"
Fatal error: Interface method I::f() must not be abstract in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_53() {
    check(r##"interface I { private function f(); } echo "Done\n";"##, r##"
Fatal error: Access type for interface method I::f() must be public in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_54() {
    check(r##"interface I { final function f(); } echo "Done\n";"##, r##"
Fatal error: Interface method I::f() must not be final in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_55() {
    check(r##"interface I { function f() {} } echo "Done\n";"##, r##"
Fatal error: Interface function I::f() cannot contain body in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_56() {
    check(r##"abstract class A { abstract function f() {} } echo "Done\n";"##, r##"
Fatal error: Abstract function A::f() cannot contain body in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_57() {
    check(r##"abstract class A { abstract private function f(); } echo "Done\n";"##, r##"
Fatal error: Abstract function A::f() cannot be declared private in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_58() {
    check(r##"class A { readonly function f() {} } echo "Done\n";"##, r##"
Fatal error: Cannot use the readonly modifier on a method in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_59() {
    check(r##"class A { public public function f() {} } echo "Done\n";"##, r##"
Fatal error: Multiple access type modifiers are not allowed in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_60() {
    check(r##"class A { public private $x; } echo "Done\n";"##, r##"
Fatal error: Multiple access type modifiers are not allowed in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_61() {
    check(r##"class A { abstract $x; } echo "Done\n";"##, r##"
Fatal error: Only hooked properties may be declared abstract in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_62() {
    check(r##"class A { final final function f() {} } echo "Done\n";"##, r##"
Fatal error: Multiple final modifiers are not allowed in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_63() {
    check(r##"abstract final class A {} echo "Done\n";"##, r##"
Fatal error: Cannot use the final modifier on an abstract class in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_64() {
    check(r##"final abstract class A {} echo "Done\n";"##, r##"
Fatal error: Cannot use the final modifier on an abstract class in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_65() {
    check(r##"class A { static static $x; } echo "Done\n";"##, r##"
Fatal error: Multiple static modifiers are not allowed in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_66() {
    check(r##"function foo() {
 try {
 break;
 } finally {}
} echo "Done\n";"##, r##"
Fatal error: 'break' not in the 'loop' or 'switch' context in Command line code on line 3
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_67() {
    check(r##"break; echo "Done\n";"##, r##"
Fatal error: 'break' not in the 'loop' or 'switch' context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_68() {
    check(r##"continue; echo "Done\n";"##, r##"
Fatal error: 'continue' not in the 'loop' or 'switch' context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_69() {
    check(r##"while (1) { break 2; } echo "Done\n";"##, r##"
Fatal error: Cannot 'break' 2 levels in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_70() {
    check(r##"while (1) { function g() { break; } } echo "Done\n";"##, r##"
Fatal error: 'break' not in the 'loop' or 'switch' context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_71() {
    check(r##"while (1) { $f = function () { continue; }; } echo "Done\n";"##, r##"
Fatal error: 'continue' not in the 'loop' or 'switch' context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_72() {
    check(r##"switch (1) { case 1: break 2; } echo "Done\n";"##, r##"
Fatal error: Cannot 'break' 2 levels in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_73() {
    check(r##"while (1) { break 0; } echo "Done\n";"##, r##"
Fatal error: 'break' operator accepts only positive integers in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_74() {
    check(r##"while (1) { break $x; } echo "Done\n";"##, r##"
Fatal error: 'break' operator with non-integer operand is no longer supported in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_75() {
    check(r##"while (1) { continue 1.5; } echo "Done\n";"##, r##"
Fatal error: 'continue' operator accepts only positive integers in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_76() {
    check(r##"yield "Test"; echo "Done\n";"##, r##"
Fatal error: The "yield" expression can only be used inside a function in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_77() {
    check(r##"yield; echo "Done\n";"##, r##"
Fatal error: The "yield" expression can only be used inside a function in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_78() {
    check(r##"$x = yield from []; echo "Done\n";"##, r##"
Fatal error: The "yield" expression can only be used inside a function in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_79() {
    check(r##"class C { const X = 1; function f() { $f = fn() => yield 1; } } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_80() {
    check(r##"function test() : int {
 return;
} echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_81() {
    check(r##"function t(): ?int { return; } echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value (did you mean "return null;" instead of "return;"?) in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_82() {
    check(r##"function t(): void { return 1; } echo "Done\n";"##, r##"
Fatal error: A void function must not return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_83() {
    check(r##"function t(): void { return null; } echo "Done\n";"##, r##"
Fatal error: A void function must not return a value (did you mean "return;" instead of "return null;"?) in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_84() {
    check(r##"function t(): never { return; } echo "Done\n";"##, r##"
Fatal error: A never-returning function must not return in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_85() {
    check(r##"function t(): never { return 1; } echo "Done\n";"##, r##"
Fatal error: A never-returning function must not return in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_86() {
    check(r##"$f = function (): string { return; }; echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_87() {
    check(r##"$f = fn(): void => 1; echo "Done\n";"##, r##"
Fatal error: A void function must not return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_88() {
    check(r##"class c { function m(): static { return; } } echo "Done\n";"##, r##"
Fatal error: A method with return type must return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_89() {
    check(r##"function t(): mixed { return; } echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value (did you mean "return null;" instead of "return;"?) in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_90() {
    check(r##"function t(): int|null { return; } echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value (did you mean "return null;" instead of "return;"?) in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_91() {
    check(r##"class A { function f() { $f = function () { return $this; }; return $f(); } } var_dump((new A)->f() instanceof A); echo "Done\n";"##, r##"bool(true)
Done"##);
}

#[test]
fn p88_compile_fatal_92() {
    check(r##"while (1) { switch (1) { case 1: break 2; } } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_93() {
    check(r##"foreach ([1,2] as $v) { if ($v) continue; break; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_94() {
    check(r##"function g(): void { return; } g(); echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_95() {
    check(r##"function g(): ?int { return null; } g(); echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_96() {
    check(r##"function g(): iterable { yield 1; return 2; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_97() {
    check(r##"class C { function __construct() { return; } function m(): static { return $this; } } new C; echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_98() {
    check(r##"function n(): never { throw new Exception("x"); } try { n(); } catch (Exception $e) { echo "ok"; } echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p88_compile_fatal_99() {
    check(r##"abstract class A { abstract protected function f(); public static function g() {} final public function h() {} } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p88_compile_fatal_100() {
    check(r##"interface I { public function f(); static function g(); const X = 1; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_101() {
    check(r##"trait T { abstract private function f(); private function g() {} abstract static function h(); } class U { use T { g as public gg; g as protected; } private function f() {} static function h() {} } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_102() {
    check(r##"enum E: int implements JsonSerializable { case A = 1; const X = self::A; public function jsonSerialize(): mixed { return 1; } } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_103() {
    check(r##"class P { public function __construct(public readonly int $x, protected ?P $p = null, private(set) int $z = 0) {} public private(set) int $y = 1; final public const A = 1; public static ?P $s = null; final protected function q() {} } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_104() {
    check(r##"namespace N; abstract class A { abstract function f(); } class B extends A { function f() { return static::class; } } echo (new B)->f(); echo "Done\n";"##, r##"N\BDone"##);
}

#[test]
fn p88_compile_fatal_105() {
    check(r##"namespace N { class X { function f(); } } echo "Done\n";"##, r##"
Fatal error: Non-abstract method N\X::f() must contain body in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_106() {
    check(r##"namespace A\B; interface I { private function f(); } echo "Done\n";"##, r##"
Fatal error: Access type for interface method A\B\I::f() must be public in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_107() {
    check(r##"$a = [1]; [$x] = $a; list("k" => $y) = ["k" => 2]; echo $x, $y; echo "Done\n";"##, r##"12Done"##);
}

#[test]
fn p88_compile_fatal_108() {
    check(r##"class S { function f() { $x = $this; $y = [$this]; return $this->g($this); } function g($o) { return $o === $this; } } var_dump((new S)->f()); echo "Done\n";"##, r##"bool(true)
Done"##);
}

#[test]
fn p88_compile_fatal_109() {
    check(r##"$f = fn(): int => 1; $g = fn(): ?int => null; $h = static fn(): void => print("x"); echo $f(); echo "Done\n";"##, r##"
Fatal error: A void function must not return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_110() {
    check(r##"function gen() { $x = yield; yield from [1]; return 3; } foreach (gen() as $v) echo $v; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p88_compile_fatal_111() {
    check(r##"class Q { function f(): int { $c = function () { return; }; $c(); return 1; } } echo (new Q)->f(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p88_compile_fatal_112() {
    check(r##"function o(): int { $f = function () { yield 1; }; return 1; } echo o(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p88_compile_fatal_113() {
    check(r##"function o2(): int { $f = function () { yield 1; }; return; } echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_114() {
    check(r##"class R { function m() { function inner(): int { return; } } } echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_115() {
    check(r##"$o = new class extends ArrayObject implements Countable { function count(): int { return 1; } }; echo count($o); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p88_compile_fatal_116() {
    check(r##"$o = new readonly class { public function __construct(public int $x = 1) {} }; echo $o->x; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p88_compile_fatal_117() {
    check(r##"final class F {} abstract class G {} final readonly class H {} readonly final class H2 {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p88_compile_fatal_118() {
    check(r##"readonly readonly class RR {} echo "Done\n";"##, r##"
Fatal error: Multiple readonly modifiers are not allowed in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_119() {
    check(r##"abstract abstract class AA {} echo "Done\n";"##, r##"
Fatal error: Multiple abstract modifiers are not allowed in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_120() {
    check(r##"class K { const X = 1; public function f() { static $n = 0; global $g; unset($this->x); return ++$n; } } echo (new K)->f(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p88_compile_fatal_121() {
    check(r##"declare(ticks=1) { echo 1; } if (1): echo 2; endif; while (0): break; endwhile; foreach ([] as $q): continue; endforeach; echo "Done\n";"##, r##"12Done"##);
}

#[test]
fn p88_compile_fatal_122() {
    check(r##"class V { private(set) public int $a = 1; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_123() {
    check(r##"class V2 { public(set) private(set) int $a = 1; } echo "Done\n";"##, r##"
Fatal error: Multiple access type modifiers are not allowed in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_124() {
    check(r##"class V4 { static const X = 1; } echo "Done\n";"##, r##"
Fatal error: Cannot use the static modifier on a class constant in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_125() {
    check(r##"class V5 { function __construct(static $x) {} } echo "Done\n";"##, r##"
Fatal error: Cannot use the static modifier on a parameter in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_126() {
    check(r##"class V6 { function __construct(abstract $x) {} } echo "Done\n";"##, r##"
Fatal error: Cannot use the abstract modifier on a parameter in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_127() {
    check(r##"class V7 { abstract final public $x { get; } } echo "Done\n";"##, r##"
Fatal error: Cannot use the final modifier on an abstract property in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_128() {
    check(r##"abstract class V8 { abstract public $x { get; } } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p88_compile_fatal_129() {
    check(r##"interface V9 { public $x { get; } } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p88_compile_fatal_130() {
    check(r##"eval("break;"); echo "Done\n";"##, r##"
Fatal error: 'break' not in the 'loop' or 'switch' context in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_131() {
    check(r##"function ev() { eval("yield 1;"); } ev(); echo "Done\n";"##, r##"
Fatal error: The "yield" expression can only be used inside a function in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 Command line code(1): ev()
#1 {main}"##);
}

#[test]
fn p88_compile_fatal_132() {
    check(r##"eval("class EvA { abstract function f(); }"); echo "Done\n";"##, r##"
Fatal error: Class EvA declares abstract method f() and must therefore be declared abstract in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_133() {
    check(r##"try { eval("function z(): void { return 1; }"); } catch (Throwable $e) { echo get_class($e); } echo "Done\n";"##, r##"
Fatal error: A void function must not return a value in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_134() {
    check(r##"eval("class EvB { final final function f() {} }"); echo "Done\n";"##, r##"
Fatal error: Multiple final modifiers are not allowed in Command line code(1) : eval()'d code on line 1"##);
}

#[test]
fn p88_compile_fatal_135() {
    check(r##"function deep() { eval("\n\n\$this = 1;"); } deep(); echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code(1) : eval()'d code on line 3
Stack trace:
#0 Command line code(1): deep()
#1 {main}"##);
}

#[test]
fn p88_compile_fatal_136() {
    check(r##"echo "before\n"; register_shutdown_function(function () { echo "shut\n"; }); eval("continue;"); echo "Done\n";"##, r##"before

Fatal error: 'continue' not in the 'loop' or 'switch' context in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}
shut"##);
}

#[test]
fn p88_compile_fatal_137() {
    check(r##"namespace A\B; class C { function f(); } echo "Done\n";"##, r##"
Fatal error: Non-abstract method A\B\C::f() must contain body in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_138() {
    check(r##"namespace A\B; enum E { abstract function f(); } echo "Done\n";"##, r##"
Fatal error: Enum method A\B\E::f() must not be abstract in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_139() {
    check(r##"$o = new class { function f(); }; echo "Done\n";"##, r##"
Fatal error: Non-abstract method class@anonymous::f() must contain body in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_140() {
    check(r##"$o = new class { private abstract function f(); }; echo "Done\n";"##, r##"
Fatal error: Anonymous class method f() must not be abstract in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_141() {
    check(r##"trait TT { function f(); } echo "Done\n";"##, r##"
Fatal error: Non-abstract method TT::f() must contain body in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_142() {
    check(r##"trait TT { abstract function f() {} } echo "Done\n";"##, r##"
Fatal error: Abstract function TT::f() cannot contain body in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_143() {
    check(r##"class T { use X { foo as final; foo as public; foo as protected bar; } } echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Trait "X" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p88_compile_fatal_144() {
    check(r##"function f() { foreach ([1] as $k => [$a, [$this]]) {} } echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_145() {
    check(r##"function f() { [[$a, $this]] = [[1, 2]]; } echo "Done\n";"##, r##"
Fatal error: Cannot re-assign $this in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_146() {
    check(r##"function f() { [$a, $b] = [$this, 1]; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_147() {
    check(r##"if (false) { class self {} } echo "Done\n";"##, r##"
Fatal error: Cannot use "self" as a class name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_148() {
    check(r##"function &r(): int { return; } echo "Done\n";"##, r##"
Fatal error: A function with return type must return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_149() {
    check(r##"abstract class AB { abstract function f(): void; function g(): void { if (1) { return; } } function h(): ?static { return null; } } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p88_compile_fatal_150() {
    check(r##"function w() { while (1) { try { break; } finally { continue; } } } echo "Done\n";"##, r##"
Fatal error: jump out of a finally block is disallowed in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_151() {
    check(r##"function w2() { switch (1) { default: while (1) { continue 3; } } } echo "Done\n";"##, r##"
Fatal error: Cannot 'continue' 3 levels in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_152() {
    check(r##"function w3() { while (1) { break 1.0; } } echo "Done\n";"##, r##"
Fatal error: 'break' operator accepts only positive integers in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_153() {
    check(r##"function w4() { while (1) { break "1"; } } echo "Done\n";"##, r##"
Fatal error: 'break' operator accepts only positive integers in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_154() {
    check(r##"class Y { const A = 1; function f() { return fn() => yield 1; } } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p88_compile_fatal_155() {
    check(r##"$g = (function () { yield 1; })(); echo get_class($g); echo "Done\n";"##, r##"GeneratorDone"##);
}

#[test]
fn p88_compile_fatal_156() {
    check(r##"class Z { public $p = 1; function f(): void { return $this->g(); } function g() {} } echo "Done\n";"##, r##"
Fatal error: A void method must not return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_157() {
    check(r##"1 && function () { break; }; echo "Done\n";"##, r##"
Fatal error: 'break' not in the 'loop' or 'switch' context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_158() {
    check(r##"null || function (): void { return 1; }; echo "Done\n";"##, r##"
Fatal error: A void function must not return a value in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p88_compile_fatal_159() {
    check(r##""0" && function ($this) {}; echo "Done\n";"##, r##"Done"##);
}
