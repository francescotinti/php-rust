//! S-195, S-195 cure 105: a non-static method is not called statically
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn static_call_check_0() {
    check(r##"class CG { function inst() { return 5; } } try { var_dump(CG::inst()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method CG::inst() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_1() {
    check(r##"class CG { function inst() { return 5; } static function s() { return self::inst(); } } try { var_dump(CG::s()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method CG::inst() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_2() {
    check(r##"class P { function m() { return get_class($this); } } class C extends P { function n() { return P::m() . parent::m() . self::m() . static::m(); } } var_dump((new C)->n());"##, r##"string(4) "CCCC""##, 0);
}

#[test]
fn static_call_check_3() {
    check(r##"class A { function m() { return "A::m"; } } class B { function n() { return A::m(); } } try { var_dump((new B)->n()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_4() {
    check(r##"class A { function m() { return 1; } } try { var_dump(call_user_func("A::m")); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(); }"##, r##"TypeError:call_user_func(): Argument #1 ($callback) must be a valid callback, non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_5() {
    check(r##"class A { function m() { return 1; } } try { var_dump(call_user_func(["A", "m"])); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(); }"##, r##"TypeError:call_user_func(): Argument #1 ($callback) must be a valid callback, non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_6() {
    check(r##"class A { function m() { return 1; } } var_dump(is_callable("A::m"), is_callable(["A", "m"]), is_callable([new A, "m"]));"##, r##"bool(false)
bool(false)
bool(true)"##, 0);
}

#[test]
fn static_call_check_7() {
    check(r##"class A { function m() { return 1; } } $c = "A"; $m = "m"; try { var_dump($c::$m()); } catch (Error $e) { echo $e->getMessage(); } try { var_dump($c::m()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method A::m() cannot be called staticallyNon-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_8() {
    check(r##"class A { function m() { return 1; } } try { $f = A::m(...); var_dump($f()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_9() {
    check(r##"class A { function m() { return 1; } function __call($n, $a) { return "call:$n"; } static function __callStatic($n, $a) { return "cs:$n"; } function t() { return A::zz() . "|" . A::m(); } } var_dump(A::zz(), (new A)->t()); try { A::m(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"string(5) "cs:zz"
string(9) "call:zz|1"
Non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_10() {
    check(r##"class A { private function p() { return 1; } } try { A::p(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Call to private method A::p() from global scope"##, 0);
}

#[test]
fn static_call_check_11() {
    check(r##"class A { function m() { return 1; } } $f = function() { return A::m(); }; try { var_dump($f()); } catch (Error $e) { echo $e->getMessage(); } $g = Closure::bind($f, new A, A::class); var_dump($g());"##, r##"Non-static method A::m() cannot be called staticallyint(1)"##, 0);
}

#[test]
fn static_call_check_12() {
    check(r##"class A { function m() { return 1; } } try { var_dump(array_map("A::m", [1])); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(); }"##, r##"TypeError:array_map(): Argument #1 ($callback) must be a valid callback or null, non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_13() {
    check(r##"class A { function __construct() { echo "ctor"; } } class B extends A { function __construct() { A::__construct(); parent::__construct(); } } new B; try { A::__construct(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"ctorctorNon-static method A::__construct() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_14() {
    check(r##"class P { function m() { return static::class; } } class C extends P {} class D extends P { function t() { return C::m(); } } try { var_dump((new D)->t()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method P::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_15() {
    check(r##"class P { function m() { return static::class; } function t() { return C::m(); } } class C extends P {} try { var_dump((new P)->t()); } catch (Error $e) { echo $e->getMessage(); } var_dump((new C)->t());"##, r##"Non-static method P::m() cannot be called staticallystring(1) "C""##, 0);
}

#[test]
fn static_call_check_16() {
    check(r##"trait T { function m() { return 1; } static function s() { return self::m(); } } class C { use T; } try { var_dump(C::s()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method C::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_17() {
    check(r##"enum E { case A; function label() { return "x"; } static function f() { return self::label(); } } try { var_dump(E::f()); } catch (Error $e) { echo $e->getMessage(); } try { E::label(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method E::label() cannot be called staticallyNon-static method E::label() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_18() {
    check(r##"class A { function m() { return 1; } function t() { return (static function() { return A::m(); })(); } } try { var_dump((new A)->t()); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_19() {
    check(r##"class A { function m() { return 1; } function t() { return (function() { return A::m() + self::m() + static::m(); })(); } } var_dump((new A)->t());"##, r##"int(3)"##, 0);
}

#[test]
fn static_call_check_20() {
    check(r##"class A { function m() {} } A::m();"##, r##"
Fatal error: Uncaught Error: Non-static method A::m() cannot be called statically in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn static_call_check_21() {
    check(r##"class A { static function s() { return "s"; } function m() { return self::s() . static::s() . A::s(); } } var_dump((new A)->m(), A::s());"##, r##"string(3) "sss"
string(1) "s""##, 0);
}

#[test]
fn static_call_check_22() {
    check(r##"class A { function m() { return 1; } } class B extends A { static function s() { return parent::m(); } function i() { return parent::m() + A::m(); } } var_dump((new B)->i()); try { B::s(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"int(2)
Non-static method A::m() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_23() {
    check(r##"class A { function __invoke() { return 1; } function __toString() { return "s"; } } try { A::__invoke(); } catch (Error $e) { echo $e->getMessage(); } try { A::__toString(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method A::__invoke() cannot be called staticallyNon-static method A::__toString() cannot be called statically"##, 0);
}

#[test]
fn static_call_check_24() {
    check(r##"class A { function m() { return 1; } } $o = new A; var_dump($o::m ?? null);"##, r##"
Fatal error: Uncaught Error: Undefined constant A::m in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn static_call_check_25() {
    check(r##"class A { function m(int ...$a) { return array_sum($a); } } try { A::m(...[1, 2]); } catch (Error $e) { echo $e->getMessage(); } try { A::m(x: 1); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Non-static method A::m() cannot be called staticallyNon-static method A::m() cannot be called statically"##, 0);
}
