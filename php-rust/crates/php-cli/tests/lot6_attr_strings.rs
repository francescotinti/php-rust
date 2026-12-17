//! S-195, lot 6: the ?string arguments of #[\Deprecated] and #[\NoDiscard] — a scalar is coerced in weak mode,
//! anything else (and every non-string under strict_types) is a TypeError.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot6at_at_a() {
    check(r##"#[\Deprecated(1.5)] function a() {} a(); #[\Deprecated(true)] function b() {} b(); #[\Deprecated(false)] function c() {} c(); #[\Deprecated(null)] function d() {} d(); #[\Deprecated(message: 7, since: 8)] function e() {} e(); #[\Deprecated("m", 9)] function f() {} f(); #[\Deprecated(1234)] function g() {} g();"##, r##"Deprecated: Function a() is deprecated, 1.5 in Command line code on line 1

Deprecated: Function b() is deprecated, 1 in Command line code on line 1

Deprecated: Function c() is deprecated in Command line code on line 1

Deprecated: Function d() is deprecated in Command line code on line 1

Deprecated: Function e() is deprecated since 8, 7 in Command line code on line 1

Deprecated: Function f() is deprecated since 9, m in Command line code on line 1

Deprecated: Function g() is deprecated, 1234 in Command line code on line 1"##, 0);
}

#[test]
fn lot6at_at_b() {
    check(r##"#[\Deprecated("m", [])] function f() {} try { f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\Deprecated(new stdClass)] function g() {} try { g(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\NoDiscard(12)] function h() { return 1; } h(); #[\NoDiscard([])] function k() { return 1; } try { k(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"Deprecated::__construct(): Argument #2 ($since) must be of type ?string, array given
Deprecated::__construct(): Argument #1 ($message) must be of type ?string, stdClass given

Warning: The return value of function h() should either be used or intentionally ignored by casting it as (void), 12 in Command line code on line 1
NoDiscard::__construct(): Argument #1 ($message) must be of type ?string, array given"##, 0);
}

#[test]
fn lot6at_at_c() {
    check(r##"declare(strict_types=1); #[\Deprecated(1234)] function t() {} try { t(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\NoDiscard(1.5)] function u() { return 1; } try { u(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\Deprecated("ok", "8.1")] function v() {} v(); #[\NoDiscard("why")] function w() { return 1; } w();"##, r##"Deprecated::__construct(): Argument #1 ($message) must be of type ?string, int given
NoDiscard::__construct(): Argument #1 ($message) must be of type ?string, float given

Deprecated: Function v() is deprecated since 8.1, ok in Command line code on line 1

Warning: The return value of function w() should either be used or intentionally ignored by casting it as (void), why in Command line code on line 1"##, 0);
}

#[test]
fn lot6at_at_d() {
    check(r##"class C { #[\Deprecated(42)] function m() {} #[\Deprecated([1])] static function s() {} #[\NoDiscard(3)] function n() { return 1; } } $o = new C; $o->m(); try { C::s(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $o->n();"##, r##"Deprecated: Method C::m() is deprecated, 42 in Command line code on line 1
Deprecated::__construct(): Argument #1 ($message) must be of type ?string, array given

Warning: The return value of method C::n() should either be used or intentionally ignored by casting it as (void), 3 in Command line code on line 1"##, 0);
}

#[test]
fn lot6at_at_e() {
    check(r##"enum E { case A; } #[\Deprecated(E::A)] function f() {} try { f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\Deprecated(since: "1", message: "x")] function g() {} g(); #[\Deprecated] function h() {} h(); #[\NoDiscard] function k() { return 1; } k();"##, r##"Deprecated::__construct(): Argument #1 ($message) must be of type ?string, E given

Deprecated: Function g() is deprecated since 1, x in Command line code on line 1

Deprecated: Function h() is deprecated in Command line code on line 1

Warning: The return value of function k() should either be used or intentionally ignored by casting it as (void) in Command line code on line 1"##, 0);
}
