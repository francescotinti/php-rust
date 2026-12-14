//! S-195, S-195 cure 109: a static property passed to a by-reference parameter of a known callee; a reference to a typed static is held to its type
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn static_ref_arg_0() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { r(A::$u); var_dump(A::$u); });"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_1() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { ra(A::$a); var_dump(A::$a); });"##, r##"array(3) {
  [0]=>
  int(3)
  [1]=>
  int(1)
  [2]=>
  int(1)
}"##, 0);
}

#[test]
fn static_ref_arg_2() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::m(A::$u); var_dump(A::$u); });"##, r##"int(7)"##, 0);
}

#[test]
fn static_ref_arg_3() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { r(A::$a[5]); var_dump(A::$a); });"##, r##"array(3) {
  [0]=>
  int(3)
  [1]=>
  int(1)
  [5]=>
  int(9)
}"##, 0);
}

#[test]
fn static_ref_arg_4() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class B { static $x = 1; static function go() { r(self::$x); r(static::$x); return self::$x; } } var_dump(B::go());"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_5() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { r(A::$n); var_dump(A::$n); });"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_6() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class K { function __construct(&$v) { $v = 3; } } t(function() { new K(A::$u); var_dump(A::$u); });"##, r##"int(3)"##, 0);
}

#[test]
fn static_ref_arg_7() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { sort(A::$a); var_dump(A::$a); });"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(3)
}"##, 0);
}

#[test]
fn static_ref_arg_8() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function sw(&$a, &$b) { [$a, $b] = [$b, $a]; } class S { static $p = 1; static $q = 2; } sw(S::$p, S::$q); var_dump(S::$p, S::$q);"##, r##"int(2)
int(1)"##, 0);
}

#[test]
fn static_ref_arg_9() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function mx($a, &$b, $c) { $b = $a + $c; } mx(A::$u, A::$u, 10); var_dump(A::$u);"##, r##"int(11)"##, 0);
}

#[test]
fn static_ref_arg_10() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } r(A::$a["x"]["y"]); var_dump(A::$a);"##, r##"array(3) {
  [0]=>
  int(3)
  [1]=>
  int(1)
  ["x"]=>
  array(1) {
    ["y"]=>
    int(9)
  }
}"##, 0);
}

#[test]
fn static_ref_arg_11() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function n(&$v) {} n(A::$a[9]); var_dump(A::$a);"##, r##"array(3) {
  [0]=>
  int(3)
  [1]=>
  int(1)
  [9]=>
  NULL
}"##, 0);
}

#[test]
fn static_ref_arg_12() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class P { public $v = 1; } class Q { static $o; } Q::$o = new P; r(Q::$o->v); var_dump(Q::$o->v);"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_13() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function vr(&...$xs) { foreach ($xs as &$x) { $x = 0; } } vr(A::$u, A::$a[0]); var_dump(A::$u, A::$a[0]);"##, r##"int(0)
int(0)"##, 0);
}

#[test]
fn static_ref_arg_14() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function dp(&$v = null) { $v = 2; } dp(A::$u); var_dump(A::$u);"##, r##"int(2)"##, 0);
}

#[test]
fn static_ref_arg_15() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function rec(&$v, $n) { if ($n) { $v++; rec($v, $n - 1); } } rec(A::$u, 3); var_dump(A::$u);"##, r##"int(4)"##, 0);
}

#[test]
fn static_ref_arg_16() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class PA { static $z = 1; } class PB extends PA { static function go() { r(parent::$z); return parent::$z; } } var_dump(PB::go());"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_17() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class SA { static $z = 1; static function go() { r(static::$z); return static::$z; } } class SB extends SA {} var_dump(SB::go(), SA::$z);"##, r##"int(9)
int(9)"##, 0);
}

#[test]
fn static_ref_arg_18() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class U { public static int $x; } t(function() { r(U::$x); });"##, r##"Error: Cannot access uninitialized non-nullable property U::$x by reference"##, 0);
}

#[test]
fn static_ref_arg_19() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class U2 { public static ?int $x; } t(function() { r(U2::$x); var_dump(U2::$x); });"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_20() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class U3 { public static array $x; } t(function() { r(U3::$x["k"]); var_dump(U3::$x); });"##, r##"array(1) {
  ["k"]=>
  int(9)
}"##, 0);
}

#[test]
fn static_ref_arg_21() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class T1 { public static int $x = 1; } t(function() { r(T1::$x); var_dump(T1::$x); });"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_22() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class PV { private static $x = 1; } t(function() { r(PV::$x); });"##, r##"Error: Cannot access private property PV::$x"##, 0);
}

#[test]
fn static_ref_arg_23() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { r(A::$nope); });"##, r##"Error: Access to undeclared static property A::$nope"##, 0);
}

#[test]
fn static_ref_arg_24() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function ka(&$v) { $GLOBALS["g"] = &$v; } ka(A::$u); $g = 42; var_dump(A::$u);"##, r##"int(42)"##, 0);
}

#[test]
fn static_ref_arg_25() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function rv(&$v) { return ++$v; } var_dump(rv(A::$u) + rv(A::$u), A::$u);"##, r##"int(5)
int(3)"##, 0);
}

#[test]
fn static_ref_arg_26() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function ie(&$v) { $v .= "x"; return $v; } class E { static $s = "a"; } echo ie(E::$s) . ie(E::$s), "\n";"##, r##"axaxx"##, 0);
}

#[test]
fn static_ref_arg_27() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } r(A::$a[1]); A::$a[1] = 5; A::$a[2] = 6; var_dump(A::$a);"##, r##"array(3) {
  [0]=>
  int(3)
  [1]=>
  int(5)
  [2]=>
  int(6)
}"##, 0);
}

#[test]
fn static_ref_arg_28() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } for ($i = 0; $i < 3; $i++) { r(A::$a[$i]); } var_dump(A::$a);"##, r##"array(3) {
  [0]=>
  int(9)
  [1]=>
  int(9)
  [2]=>
  int(9)
}"##, 0);
}

#[test]
fn static_ref_arg_29() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } r(A::$a[0]); $x = [1,2]; $y = $x[0] + $x[1]; r(A::$a[1]); var_dump(A::$a, $y);"##, r##"array(2) {
  [0]=>
  int(9)
  [1]=>
  int(9)
}
int(3)"##, 0);
}

#[test]
fn static_ref_arg_30() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class K2 { public $r; function __construct(&$v) { $this->r = &$v; } } $k = new K2(A::$a[0]); $k->r = 99; var_dump(A::$a[0]);"##, r##"int(99)"##, 0);
}

#[test]
fn static_ref_arg_31() {
    check(r##"class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } A::m(A::$a[1]); var_dump(A::$a);"##, r##"array(2) {
  [0]=>
  int(3)
  [1]=>
  int(7)
}"##, 0);
}

#[test]
fn static_ref_arg_32() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$i; $r = "abc"; var_dump(T::$i); });"##, r##"TypeError: Cannot assign string to reference held by property T::$i of type int"##, 0);
}

#[test]
fn static_ref_arg_33() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$i; $r = "5"; var_dump(T::$i); });"##, r##"int(5)"##, 0);
}

#[test]
fn static_ref_arg_34() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$i; $r = 7; var_dump(T::$i); });"##, r##"int(7)"##, 0);
}

#[test]
fn static_ref_arg_35() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$s; $r = 5; var_dump(T::$s); });"##, r##"string(1) "5""##, 0);
}

#[test]
fn static_ref_arg_36() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$i; $r++; $r .= "1"; var_dump(T::$i); });"##, r##"int(21)"##, 0);
}

#[test]
fn static_ref_arg_37() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function w(&$v) { $v = "x"; } t(function() { w(T::$i); var_dump(T::$i); });"##, r##"TypeError: Cannot assign string to reference held by property T::$i of type int"##, 0);
}

#[test]
fn static_ref_arg_38() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function w2(&$v) { $v = "9"; } t(function() { w2(T::$i); var_dump(T::$i); });"##, r##"int(9)"##, 0);
}

#[test]
fn static_ref_arg_39() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class F { public static array $a = [1,2]; } t(function() { foreach (F::$a as &$v) { $v = "s"; } var_dump(F::$a); });"##, r##"array(2) {
  [0]=>
  string(1) "s"
  [1]=>
  &string(1) "s"
}"##, 0);
}

#[test]
fn static_ref_arg_40() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class F2 { public static array $a = [1]; } t(function() { $r = &F2::$a; $r = 5; var_dump(F2::$a); });"##, r##"TypeError: Cannot assign int to reference held by property F2::$a of type array"##, 0);
}

#[test]
fn static_ref_arg_41() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function fl(float &$x) { return $x; } t(function() { var_dump(fl(T::$i)); });"##, r##"TypeError: fl(): Argument #1 ($x) must be of type float, int given, called in Command line code on line 1"##, 0);
}

#[test]
fn static_ref_arg_42() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function fl2(float &$x) { return $x; } t(function() { var_dump(fl2(T::$u), T::$u); });"##, r##"TypeError: fl2(): Argument #1 ($x) must be of type float, int given, called in Command line code on line 1"##, 0);
}

#[test]
fn static_ref_arg_43() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$i; unset($r); T::$i = 3; var_dump(T::$i); });"##, r##"int(3)"##, 0);
}

#[test]
fn static_ref_arg_44() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$i; $r = 1.0; var_dump(T::$i); });"##, r##"int(1)"##, 0);
}

#[test]
fn static_ref_arg_45() {
    check(r##"class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class F3 { public static array $a = [2,1]; } t(function() { sort(F3::$a); var_dump(F3::$a); $r = &F3::$a; $r[] = 3; var_dump(count(F3::$a)); });"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
int(3)"##, 0);
}
