//! S-195, S-195 cure 110: a bare static property as the target of =&, of a destructuring and of foreach
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn static_bare_target_0() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = 5; A::$u = &$x; $x = 6; var_dump(A::$u); });"##, r##"int(6)"##, 0);
}

#[test]
fn static_bare_target_1() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = 5; A::$u = &$x; A::$u = 9; var_dump($x); });"##, r##"int(9)"##, 0);
}

#[test]
fn static_bare_target_2() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = "s"; A::$i = &$x; var_dump(A::$i); });"##, r##"TypeError: Cannot assign string to property A::$i of type int"##, 0);
}

#[test]
fn static_bare_target_3() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = 4; A::$i = &$x; $x = "z"; var_dump(A::$i); });"##, r##"TypeError: Cannot assign string to reference held by property A::$i of type int"##, 0);
}

#[test]
fn static_bare_target_4() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$u = &A::$v; A::$v = 8; var_dump(A::$u); });"##, r##"int(8)"##, 0);
}

#[test]
fn static_bare_target_5() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { [A::$u, A::$v] = [7, 8]; var_dump(A::$u, A::$v); });"##, r##"int(7)
int(8)"##, 0);
}

#[test]
fn static_bare_target_6() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { ["a" => A::$u] = ["a" => 3]; var_dump(A::$u); });"##, r##"int(3)"##, 0);
}

#[test]
fn static_bare_target_7() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { [A::$i] = ["q"]; var_dump(A::$i); });"##, r##"TypeError: Cannot assign string to property A::$i of type int"##, 0);
}

#[test]
fn static_bare_target_8() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { [[A::$u], A::$a[2]] = [[1], 5]; var_dump(A::$u, A::$a); });"##, r##"int(1)
array(2) {
  [0]=>
  int(1)
  [2]=>
  int(5)
}"##, 0);
}

#[test]
fn static_bare_target_9() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $arr = [1, 2]; [&A::$u] = $arr; A::$u = 9; var_dump($arr); });"##, r##"array(2) {
  [0]=>
  &int(9)
  [1]=>
  int(2)
}"##, 0);
}

#[test]
fn static_bare_target_10() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { foreach ([1, 2] as A::$u) {} var_dump(A::$u); });"##, r##"int(2)"##, 0);
}

#[test]
fn static_bare_target_11() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { foreach (["k" => 2] as A::$u => A::$v) {} var_dump(A::$u, A::$v); });"##, r##"string(1) "k"
int(2)"##, 0);
}

#[test]
fn static_bare_target_12() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = 1; var_dump(A::$u = &$x); });"##, r##"int(1)"##, 0);
}

#[test]
fn static_bare_target_13() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = 1; Nope::$u = &$x; });"##, r##"Error: Class "Nope" not found"##, 0);
}

#[test]
fn static_bare_target_14() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = 1; A::$zz = &$x; });"##, r##"Error: Access to undeclared static property A::$zz"##, 0);
}

#[test]
fn static_bare_target_15() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$u = &$y; var_dump($y, A::$u); });"##, r##"NULL
NULL"##, 0);
}

#[test]
fn static_bare_target_16() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { [A::$u, A::$v] = [A::$v, A::$u]; var_dump(A::$u, A::$v); });"##, r##"int(2)
int(1)"##, 0);
}

#[test]
fn static_bare_target_17() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $x = "5"; A::$i = &$x; var_dump(A::$i, $x); });"##, r##"int(5)
int(5)"##, 0);
}

#[test]
fn static_bare_target_18() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$u; $x = 5; A::$u = &$x; $r = 77; var_dump(A::$u, $x, $r); });"##, r##"int(5)
int(5)
int(77)"##, 0);
}

#[test]
fn static_bare_target_19() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $arr = [1, 2]; A::$u = &$arr[1]; A::$u = 9; var_dump($arr); });"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  &int(9)
}"##, 0);
}

#[test]
fn static_bare_target_20() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $o = new stdClass; $o->p = 1; A::$u = &$o->p; A::$u = 9; var_dump($o->p); });"##, r##"int(9)"##, 0);
}

#[test]
fn static_bare_target_21() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class B extends A {} t(function() { $x = 5; B::$u = &$x; $x = 6; var_dump(A::$u, B::$u); });"##, r##"int(6)
int(6)"##, 0);
}

#[test]
fn static_bare_target_22() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class S { static $s = 1; static function f() { $x = 2; self::$s = &$x; static::$s = 3; return $x; } } t(function() { var_dump(S::f()); });"##, r##"int(3)"##, 0);
}

#[test]
fn static_bare_target_23() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { [&$p] = A::$a; $p = 9; var_dump(A::$a); });"##, r##"array(1) {
  [0]=>
  &int(9)
}"##, 0);
}

#[test]
fn static_bare_target_24() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$u++; A::$u += 2; var_dump(A::$u); });"##, r##"int(4)"##, 0);
}

#[test]
fn static_bare_target_25() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$u = 5; A::$i = "7"; var_dump(A::$u, A::$i); });"##, r##"int(5)
int(7)"##, 0);
}

#[test]
fn static_bare_target_26() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class U { public static int $n; } t(function() { [U::$n] = [4]; var_dump(U::$n); });"##, r##"int(4)"##, 0);
}

#[test]
fn static_bare_target_27() {
    check(r##"class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class U2 { public static int $n; } t(function() { $x = 4; U2::$n = &$x; var_dump(U2::$n); });"##, r##"int(4)"##, 0);
}
