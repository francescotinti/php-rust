//! S-195, S-195 cure 102: an integer default of a float type is a float (properties, static properties, class constants)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn float_default_0() {
    check(r##"class C { public float $p = 1; } var_dump((new C)->p);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_1() {
    check(r##"class C { public ?float $p = 1; } var_dump((new C)->p);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_2() {
    check(r##"class C { public int|float $p = 1; } var_dump((new C)->p);"##, r##"int(1)"##, 0);
}

#[test]
fn float_default_3() {
    check(r##"class C { public float $p = 1 + 1; } var_dump((new C)->p);"##, r##"float(2)"##, 0);
}

#[test]
fn float_default_4() {
    check(r##"const X = 1; class C { public float $p = X; } var_dump((new C)->p);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_5() {
    check(r##"class C { public static float $p = 1; } var_dump(C::$p);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_6() {
    check(r##"class C { const float X = 1; } var_dump(C::X);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_7() {
    check(r##"class C { const Y = 2; const float X = self::Y; } var_dump(C::X);"##, r##"float(2)"##, 0);
}

#[test]
fn float_default_8() {
    check(r##"class C { function __construct(public float $a = 1) {} } var_dump((new C)->a);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_9() {
    check(r##"class C { public float $p = PHP_INT_MAX; } var_dump((new C)->p);"##, r##"float(9.223372036854776E+18)"##, 0);
}

#[test]
fn float_default_10() {
    check(r##"class C { public float $p = -1; public float|string $q = 3; public float|null $r = 0; } var_dump(new C);"##, r##"object(C)#1 (3) {
  ["p"]=>
  float(-1)
  ["q"]=>
  float(3)
  ["r"]=>
  float(0)
}"##, 0);
}

#[test]
fn float_default_11() {
    check(r##"class C { public float $p = 1; } var_dump((new ReflectionProperty("C", "p"))->getDefaultValue(), get_class_vars("C"), (new ReflectionClass("C"))->getDefaultProperties());"##, r##"float(1)
array(1) {
  ["p"]=>
  float(1)
}
array(1) {
  ["p"]=>
  float(1)
}"##, 0);
}

#[test]
fn float_default_12() {
    check(r##"class C { public float $p = 0; } var_dump((new C)->p === 0.0); var_export(new C); echo json_encode(new C), serialize(new C);"##, r##"bool(true)
\C::__set_state(array(
   'p' => 0.0,
)){"p":0}O:1:"C":1:{s:1:"p";d:0;}"##, 0);
}

#[test]
fn float_default_13() {
    check(r##"class P { public float $p = 1; } class C extends P { public float $p = 2; } var_dump((new C)->p);"##, r##"float(2)"##, 0);
}

#[test]
fn float_default_14() {
    check(r##"trait T { public float $p = 1; } class C { use T; } var_dump((new C)->p);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_15() {
    check(r##"class C { const X = 1; public static float $p = self::X; public float $q = self::X * 2; } var_dump(C::$p, (new C)->q);"##, r##"float(1)
float(2)"##, 0);
}

#[test]
fn float_default_16() {
    check(r##"enum E { const float X = 1; case A; } var_dump(E::X);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_17() {
    check(r##"interface I { const float X = 5; } var_dump(I::X);"##, r##"float(5)"##, 0);
}

#[test]
fn float_default_18() {
    check(r##"class C { final public const float X = 1, Y = 2.5; } var_dump(C::X, C::Y);"##, r##"float(1)
float(2.5)"##, 0);
}

#[test]
fn float_default_19() {
    check(r##"class C { public float $p = 1; } $o = new C; $o->p = 2; var_dump($o->p); unset($o->p); $o->p = 3; var_dump($o);"##, r##"float(2)
object(C)#1 (1) {
  ["p"]=>
  float(3)
}"##, 0);
}

#[test]
fn float_default_20() {
    check(r##"class C { public mixed $p = 1; public int|float|null $q = 1; public float|bool $r = 1; } var_dump(new C);"##, r##"object(C)#1 (3) {
  ["p"]=>
  int(1)
  ["q"]=>
  int(1)
  ["r"]=>
  float(1)
}"##, 0);
}

#[test]
fn float_default_21() {
    check(r##"class C { public float $p = 1; } var_dump((array)new C, (new C) == (new C)); $c = clone new C; var_dump($c->p);"##, r##"array(1) {
  ["p"]=>
  float(1)
}
bool(true)
float(1)"##, 0);
}

#[test]
fn float_default_22() {
    check(r##"declare(strict_types=1); class C { public float $p = 1; const float K = 1; public static float $s = 2; } var_dump((new C)->p, C::K, C::$s);"##, r##"float(1)
float(1)
float(2)"##, 0);
}

#[test]
fn float_default_23() {
    check(r##"class C { public readonly float $p; function __construct() { $this->p = 1; } } var_dump((new C)->p);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_24() {
    check(r##"abstract class A { public float $p = 10; } class C extends A {} var_dump((new C)->p);"##, r##"float(10)"##, 0);
}

#[test]
fn float_default_25() {
    check(r##"class C { public float $p = 1; function __construct() { var_dump($this->p); } } new C;"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_26() {
    check(r##"function f(float $a = 1, ?float $b = 2, int|float $c = 3) { var_dump($a, $b, $c); } f();"##, r##"float(1)
float(2)
int(3)"##, 0);
}

#[test]
fn float_default_27() {
    check(r##"class C { public float $p = 1 { set => $value * 2; } } var_dump((new C)->p);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_28() {
    check(r##"class C { const J = 3; const float K = self::J * 2; const float L = self::K + 1; const M = self::K; } var_dump(C::K, C::L, C::M, (new ReflectionClass("C"))->getConstants());"##, r##"float(6)
float(7)
float(6)
array(4) {
  ["J"]=>
  int(3)
  ["K"]=>
  float(6)
  ["L"]=>
  float(7)
  ["M"]=>
  float(6)
}"##, 0);
}

#[test]
fn float_default_29() {
    check(r##"enum E: int { case A = 1; const float F = self::A->value; } var_dump(E::F);"##, r##"float(1)"##, 0);
}

#[test]
fn float_default_30() {
    check(r##"class C { public float $p = PHP_INT_SIZE; public ?float $q = null; public float $r = 1.5; public float $s = M_PI; } var_dump(new C);"##, r##"object(C)#1 (4) {
  ["p"]=>
  float(8)
  ["q"]=>
  NULL
  ["r"]=>
  float(1.5)
  ["s"]=>
  float(3.141592653589793)
}"##, 0);
}

#[test]
fn float_default_31() {
    check(r##"const X = 1; class C { public float $p = X; } var_export(new C); echo serialize(new C), json_encode(get_class_vars("C"));"##, r##"\C::__set_state(array(
   'p' => 1.0,
))O:1:"C":1:{s:1:"p";d:1;}{"p":1}"##, 0);
}

#[test]
fn float_default_32() {
    check(r##"const X = 1; trait T { public float $p = X; public static float $s = X; const float K = X; } class C { use T; } var_dump((new C)->p, C::$s, C::K);"##, r##"float(1)
float(1)
float(1)"##, 0);
}

#[test]
fn float_default_33() {
    check(r##"class C { public float $p = 1 { get => $this->p * 2; } public float $q = 4 { set(float $v) { $this->q = $v; } } } $o = new C; var_dump($o->p, $o->q);"##, r##"float(2)
float(4)"##, 0);
}

#[test]
fn float_default_34() {
    check(r##"function f() { static $n = 0; return ++$n; } const X = 7; class C { public float $p = X; } for ($i = 0; $i < 3; $i++) { $o = new C; } var_dump($o->p, f());"##, r##"float(7)
int(1)"##, 0);
}
