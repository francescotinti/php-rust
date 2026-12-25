//! S-195, lot 51: classes bound when their declaration executes (Zend without OPcache), link errors of a supertype declared further down, computed enum backing values, OPcache as an inert shell.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn late_interface() {
    check(r##"interface I {} var_dump(class_exists('C', false)); class C implements I {} var_dump(class_exists('C', false));"##, r##"bool(false)
bool(true)"##, 0);
}

#[test]
fn late_trait_enum_stringable() {
    check(r##"trait T {} var_dump(class_exists('C', false), enum_exists('E', false), class_exists('S', false)); class C { use T; } enum E { case A; } class S { function __toString(): string { return ''; } } var_dump(class_exists('C', false), enum_exists('E', false), class_exists('S', false));"##, r##"bool(false)
bool(false)
bool(false)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn early_plain_and_parent() {
    check(r##"var_dump(class_exists('P', false), class_exists('B', false), class_exists('X', false)); class P {} class B extends P {} class X extends Exception {}"##, r##"bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn parent_below() {
    check(r##"echo "start\n"; try { new B; } catch (Error $e) { echo $e->getMessage(), "\n"; } class B extends A {} class A {} new B; echo "ok\n";"##, r##"start
Class "B" not found
ok"##, 0);
}

#[test]
fn chain_mixed() {
    check(r##"var_dump(class_exists('C', false), class_exists('B', false), class_exists('A', false)); class A {} class C extends B {} class B extends A {}"##, r##"bool(false)
bool(true)
bool(true)"##, 0);
}

#[test]
fn parent_with_interface() {
    check(r##"interface I {} class A implements I {} var_dump(class_exists('A', false), class_exists('B', false)); class B extends A {} echo get_parent_class(new B), "\n";"##, r##"bool(true)
bool(false)
A"##, 0);
}

#[test]
fn link_fatal_parent_below() {
    check(r##"echo "start\n"; class B extends A { function f(int $x) {} } class A { function f(string $x) {} } echo "end\n";"##, r##"start

Fatal error: Declaration of B::f(int $x) must be compatible with A::f(string $x) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn link_fatal_final_below() {
    check(r##"echo "start\n"; class B extends A {} final class A {} echo "end\n";"##, r##"start

Fatal error: Class B cannot extend final class A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn link_fatal_abstract_below() {
    check(r##"echo "start\n"; class B extends A {} abstract class A { abstract function f(); } echo "end\n";"##, r##"start

Fatal error: Class B contains 1 abstract method and must therefore be declared abstract or implement the remaining method (A::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn link_fatal_interface_below() {
    check(r##"echo "start\n"; class C implements I {} interface I { function f(); } echo "end\n";"##, r##"start

Fatal error: Class C contains 1 abstract method and must therefore be declared abstract or implement the remaining method (I::f) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn link_fatal_parent_above() {
    check(r##"echo "start\n"; class A { function f(string $x) {} } class B extends A { function f(int $x) {} } echo "end\n";"##, r##"Fatal error: Declaration of B::f(int $x) must be compatible with A::f(string $x) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn used_before_declared() {
    check(r##"interface I {} try { echo C::K, "\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } class C implements I { const K = 5; } echo C::K, "\n";"##, r##"Class "C" not found
5"##, 0);
}

#[test]
fn self_reference() {
    check(r##"interface I {} class C implements I { static function mk() { return new self; } static function mk2() { return new C; } const K = 3; } var_dump(C::mk(), C::mk2(), C::K);"##, r##"object(C)#1 (0) {
}
object(C)#2 (0) {
}
int(3)"##, 0);
}

#[test]
fn enum_computed_value() {
    check(r##"enum Foo: int { case A = 1 << 0; case B = 1 << 1; case C = 1 << 2; } var_dump(Foo::A->value, Foo::B->value, Foo::from(4), Foo::tryFrom(8), Foo::cases());"##, r##"int(1)
int(2)
enum(Foo::C)
NULL
array(3) {
  [0]=>
  enum(Foo::A)
  [1]=>
  enum(Foo::B)
  [2]=>
  enum(Foo::C)
}"##, 0);
}

#[test]
fn enum_value_from_case() {
    check(r##"enum A: string { case B = 'C'; } enum D: string { case E = A::B->name; case F = A::B->value; } var_dump(D::E->value, D::F, D::from('C'), D::tryFrom('B'));"##, r##"string(1) "B"
enum(D::F)
enum(D::F)
enum(D::E)"##, 0);
}

#[test]
fn enum_value_from_constant() {
    check(r##"enum E: int { const X = 2; case A = self::X * 3; case B = self::X + 1; } var_dump(E::A->value, E::from(3), E::B); enum S2: string { const P = 'pre'; case A = self::P . '_a'; case B = 'x' . 'y'; } var_dump(S2::A->value, S2::from('xy'), S2::tryFrom('pre_a') === S2::A);"##, r##"int(6)
enum(E::B)
enum(E::B)
string(5) "pre_a"
enum(S2::B)
bool(true)"##, 0);
}

#[test]
fn serializable_at_declaration() {
    check(r##"interface I extends Serializable {} abstract class A implements Serializable {} class C extends A implements I { public function serialize(): string { return ''; } public function unserialize(string $d) {} } echo "ok\n";"##, r##"Deprecated: C implements the Serializable interface, which is deprecated. Implement __serialize() and __unserialize() instead (or in addition, if support for old PHP versions is necessary) in Command line code on line 1
ok"##, 0);
}

#[test]
fn opcache_shell() {
    check(r##"var_dump(extension_loaded('Zend OPcache'), opcache_get_status(), opcache_reset(), opcache_invalidate('x'), opcache_is_script_cached('x'), ini_get('opcache.enable'), ini_get('opcache.enable_cli'), ini_get('opcache.jit'), opcache_get_configuration()['directives']['opcache.memory_consumption'], opcache_get_configuration()['version']['opcache_product_name'], in_array('Zend OPcache', get_loaded_extensions()));"##, r##"bool(true)
bool(false)
bool(false)
bool(false)
bool(false)
string(1) "1"
string(1) "0"
string(7) "disable"
int(134217728)
string(12) "Zend OPcache"
bool(true)"##, 0);
}

#[test]
fn late_supertype_chain() {
    check(r##"interface I {} interface J extends I {} class X implements J {} class Y extends X {} $y = new Y; var_dump($y instanceof I, class_exists('Y', false));"##, r##"bool(true)
bool(true)"##, 0);
}

#[test]
fn kid_before_late_parent() {
    check(r##"echo "s\n"; class Kid extends Base {} trait T {} class Base { use T; } echo "e\n";"##, r##"s

Fatal error: Uncaught Error: Class "Base" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn interface_chain_below() {
    check(r##"echo "s\n"; class C implements J {} interface J extends I {} interface I {} echo "e\n";"##, r##"s

Fatal error: Uncaught Error: Interface "J" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}
