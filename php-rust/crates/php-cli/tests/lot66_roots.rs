//! S-195, lot 66: a closure's `self` / `parent` return type follows the scope it is bound to.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn rebound_closure_self_return_follows_the_bound_scope() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class A { function s() { return function(): self { return $this; }; } function bad() { return fn(): ?self => new stdClass; } function nest() { return function() { return function(): self { return $this; }; }; } static function sm() { return function(): self { return new A; }; } } class B {} class A2 extends A {} $a = new A; $b = new B; t($a->s()); t(Closure::bind($a->s(), $b, B::class)); t($a->s()->bindTo($b, $b)); t($a->s()->bindTo(new A2)); echo get_class($a->s()->call($b)), "\n"; t($a->bad()); t(Closure::bind($a->bad(), $b, B::class)); t(Closure::bind($a->nest()(), $b, B::class)); t(A::sm()); t(Closure::bind(A::sm(), null, B::class)); t(Closure::bind(A::sm(), null, A2::class));"##, r##"A
B
B
A2
B
TypeError: A::{closure:A::bad():1}(): Return value must be of type ?A, stdClass returned
TypeError: B::{closure:A::bad():1}(): Return value must be of type ?B, stdClass returned
B
A
TypeError: B::{closure:A::sm():1}(): Return value must be of type B, A returned
TypeError: A2::{closure:A::sm():1}(): Return value must be of type A2, A returned"##, 0);
}

#[test]
fn rebound_closure_parent_return_follows_the_bound_scope() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class P0 {} class Q0 {} class A extends P0 { function p() { return function(): parent { return new Q0; }; } function pok() { return fn(): ?parent => new P0; } } class B extends Q0 {} class A2 extends A {} $a = new A; t($a->p()); t(Closure::bind($a->p(), new B, B::class)); t(Closure::bind($a->p(), new A2, A2::class)); t($a->pok()); t(Closure::bind($a->pok(), new B, B::class));"##, r##"TypeError: A::{closure:A::p():1}(): Return value must be of type P0, Q0 returned
Q0
TypeError: A2::{closure:A::p():1}(): Return value must be of type A, Q0 returned
P0
TypeError: B::{closure:A::pok():1}(): Return value must be of type ?Q0, P0 returned"##, 0);
}

#[test]
fn closure_union_with_self_follows_the_bound_scope() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class A { function a() { return function(): self|int { return "x"; }; } function b() { return fn(): self|int => "7"; } function c() { return fn(): int|self|string => $this; } function d() { return fn(): self|null => null; } function e() { return fn(): self|false => true; } } class B {} $a = new A; foreach (['a','b','c','d','e'] as $m) { t($a->$m()); t(Closure::bind($a->$m(), new B, B::class)); }"##, r##"TypeError: A::{closure:A::a():1}(): Return value must be of type A|int, string returned
TypeError: B::{closure:A::a():1}(): Return value must be of type B|int, string returned
7
7
A
B
NULL
NULL
TypeError: A::{closure:A::e():1}(): Return value must be of type A|false, true returned
TypeError: B::{closure:A::e():1}(): Return value must be of type B|false, true returned"##, 0);
}
