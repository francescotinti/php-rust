//! S-195, lot 65: the `self` / `parent` return type is checked.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn self_return_type_is_checked() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class A { function ok(): self { return new static; } function bad(): self { return new stdClass; } function nul(): ?self { return null; } function nbad(): ?self { return false; } function u(): self|int { return "7"; } function ubad(): self|int { return "x"; } static function mk(): self { return new self; } static function sbad(): self { return 1; } function none(): self { } } class B extends A {} t(fn() => (new A)->ok()); t(fn() => (new B)->ok()); t(fn() => (new A)->bad()); t(fn() => (new A)->nul()); t(fn() => (new A)->nbad()); t(fn() => (new A)->u()); t(fn() => (new A)->ubad()); t(fn() => A::mk()); t(fn() => B::sbad()); t(fn() => (new A)->none());"##, r##"A
B
TypeError: A::bad(): Return value must be of type A, stdClass returned
NULL
TypeError: A::nbad(): Return value must be of type ?A, false returned
7
TypeError: A::ubad(): Return value must be of type A|int, string returned
A
TypeError: A::sbad(): Return value must be of type A, int returned
TypeError: A::none(): Return value must be of type A, none returned"##, 0);
}

#[test]
fn parent_return_type_is_checked() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class P {} class C extends P { function ok(): parent { return new P; } function me(): parent { return $this; } function bad(): parent { return new stdClass; } function n(): ?parent { return null; } } t(fn() => (new C)->ok()); t(fn() => (new C)->me()); t(fn() => (new C)->bad()); t(fn() => (new C)->n());"##, r##"P
C
TypeError: C::bad(): Return value must be of type P, stdClass returned
NULL"##, 0);
}

#[test]
fn self_return_type_in_enums_interfaces_and_anonymous_classes() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } enum E { case X; function f(): self { return self::X; } function g(): self { return new stdClass; } } interface I { function f(): self; } class A implements I { function f(): self { return new stdClass; } } class K implements I { function f(): I { return new A; } } abstract class Ab { abstract function f(): self; } class D extends Ab { function f(): self { return new D2; } } class D2 extends Ab { function f(): self { return new D; } } t(fn() => E::X->f()); t(fn() => E::X->g()); t(fn() => (new A)->f()); t(fn() => (new K)->f()); t(fn() => (new D)->f()); $o = new class { function f(): self { return $this; } function g(): self { return new stdClass; } }; t(fn() => $o->f() === $o); try { $o->g(); } catch (TypeError $e) { echo "TypeError\n"; }"##, r##"E
TypeError: E::g(): Return value must be of type E, stdClass returned
TypeError: A::f(): Return value must be of type A, stdClass returned
A
TypeError: D::f(): Return value must be of type D, D2 returned
true
TypeError"##, 0);
}
