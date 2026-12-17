//! S-195, lot 1: unrelated small fixes gated together — `match` float text, func_get_args() at global scope,
//! "on true/false" in property errors, "none returned", settype() of NAN, illegal offset type text, closure handle order.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot1_0() {
    check(r##"try { echo match(5.0) { 1 => "a" }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(), "\n"; } try { echo match(1.5) { 1 => "a" }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(), "\n"; } try { echo match(-0.0) { 1 => "a" }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(), "\n"; } try { echo match(1e100) { 1 => "a" }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(), "\n"; } try { echo match(NAN) { 1 => "a" }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(), "\n"; }"##, r##"Unhandled match case 5.0
Unhandled match case 1.5
Unhandled match case -0.0
Unhandled match case 1.0E+100
Unhandled match case NAN"##, 0);
}

#[test]
fn lot1_1() {
    check(r##"try { var_dump(func_get_args()); } catch (\Error $e) { echo $e->getMessage(), "\n"; } try { var_dump(func_num_args()); } catch (\Error $e) { echo $e->getMessage(), "\n"; } try { var_dump(func_get_arg(0)); } catch (\Error $e) { echo $e->getMessage(), "\n"; }"##, r##"func_get_args() cannot be called from the global scope
func_num_args() must be called from a function context
func_get_arg() cannot be called from the global scope"##, 0);
}

#[test]
fn lot1_2() {
    check(r##"set_error_handler(function ($n, $s) { echo "H: $s\n"; }); foreach (["null","int","bool","string","array","float"] as $t) { $nan = fdiv(0, 0); settype($nan, $t); var_dump($nan); }"##, r##"H: unexpected NAN value was coerced to null
NULL
H: The float NAN is not representable as an int, cast occurred
int(0)
H: unexpected NAN value was coerced to bool
bool(true)
H: unexpected NAN value was coerced to string
string(3) "NAN"
H: unexpected NAN value was coerced to array
array(1) {
  [0]=>
  float(NAN)
}
float(NAN)"##, 0);
}

#[test]
fn lot1_3() {
    check(r##"function v(): void {} function g(): iterable { yield 1; } function &r(): array { static $a = []; return $a; } function n() {} function m(): mixed { return null; } function t(): ?int { try { return null; } finally { } } function w(int $x): int { while (true) { return $x; } } function sw(int $x): string { switch ($x) { case 1: return "a"; default: return "b"; } } var_dump(v(), iterator_to_array(g()), r(), n(), m(), t(), w(3), sw(1));"##, r##"NULL
array(1) {
  [0]=>
  int(1)
}
array(0) {
}
NULL
NULL
NULL
int(3)
string(1) "a""##, 0);
}

#[test]
fn lot1_4() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (new A)->m(...)->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_5() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (new A)->m(...)->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_6() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = @(new A)->m(...)->bindTo(null) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_7() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (new A)->m(...)(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_8() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (new A)->m(...)(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_9() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (new A)->m(...)->__invoke(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_10() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (new A)->m(...)->__invoke(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_11() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $c = (new A)->m(...); $x = $c(); unset($c); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_12() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $c = (new A)->m(...); $x = $c(); unset($c); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_13() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $c = (new A)->m(...); $d = $c->bindTo(new A); unset($c, $d); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_14() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $c = (new A)->m(...); $d = $c->bindTo(new A); unset($c, $d); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_15() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (new A)->mk()->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_16() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (new A)->mk()->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_17() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (new A)->mk()(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_18() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (new A)->mk()(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_19() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (new A)->mk()->__invoke(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_20() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (new A)->mk()->__invoke(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_21() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (function () { return 1; })->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"3,2,1"##, 0);
}

#[test]
fn lot1_22() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (function () { return 1; })->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"3,2,1"##, 0);
}

#[test]
fn lot1_23() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = A::sm(...)->bindTo(null) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_24() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = A::sm(...)->bindTo(null) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_25() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = Closure::fromCallable([new A, "m"])->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_26() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = Closure::fromCallable([new A, "m"])->bindTo(new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_27() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = Closure::bind((new A)->m(...), new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_28() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = Closure::bind((new A)->m(...), new A) === null; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"4,3,2"##, 0);
}

#[test]
fn lot1_29() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = is_callable((new A)->m(...)); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_30() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = is_callable((new A)->m(...)); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_31() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function tk($c) { return 1; } $x = tk((new A)->m(...)); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_32() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { function tk($c) { return 1; } $x = tk((new A)->m(...)); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_33() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = call_user_func((new A)->m(...)); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_34() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = call_user_func((new A)->m(...)); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_35() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = array_map((new A)->m(...), [1]); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_36() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = array_map((new A)->m(...), [1]); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,3"##, 0);
}

#[test]
fn lot1_37() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $x = (new A)->m(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"1,2,3"##, 0);
}

#[test]
fn lot1_38() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $x = (new A)->m(); $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"1,2,3"##, 0);
}

#[test]
fn lot1_39() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } $k = (new A)->m(...)->bindTo(new A); $x = 1; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n";"##, r##"2,1,5"##, 0);
}

#[test]
fn lot1_40() {
    check(r##"class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $k = (new A)->m(...)->bindTo(new A); $x = 1; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();"##, r##"2,1,5"##, 0);
}
