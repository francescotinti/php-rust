//! S-195, S-195 cure 108: a typed static property without a default is uninitialized until its first write
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn static_uninit_0() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { echo A::$x, "\n"; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_1() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(A::$n); });"##, r##"Error: Typed static property A::$n must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_2() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(A::$u); });"##, r##"NULL"##, 0);
}

#[test]
fn static_uninit_3() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } var_dump(isset(A::$x), isset(A::$n), empty(A::$x), A::$x ?? "d");"##, r##"bool(false)
bool(false)
bool(true)
string(1) "d""##, 0);
}

#[test]
fn static_uninit_4() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } A::$x = 5; var_dump(A::$x, isset(A::$x));"##, r##"int(5)
bool(true)"##, 0);
}

#[test]
fn static_uninit_5() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$x++; var_dump(A::$x); });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_6() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { ++A::$x; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_7() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$x += 2; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_8() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$s .= "a"; var_dump(A::$s); });"##, r##"Error: Typed static property A::$s must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_9() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$x ??= 7; var_dump(A::$x); });"##, r##"int(7)"##, 0);
}

#[test]
fn static_uninit_10() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$a[] = 1; var_dump(A::$a); });"##, r##"array(1) {
  [0]=>
  int(1)
}"##, 0);
}

#[test]
fn static_uninit_11() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(A::$a[0]); });"##, r##"Error: Typed static property A::$a must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_12() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$a["k"] = 1; var_dump(A::$a); });"##, r##"array(1) {
  ["k"]=>
  int(1)
}"##, 0);
}

#[test]
fn static_uninit_13() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$x; $r = 3; var_dump(A::$x); });"##, r##"Error: Cannot access uninitialized non-nullable property A::$x by reference"##, 0);
}

#[test]
fn static_uninit_14() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$n; var_dump($r); });"##, r##"NULL"##, 0);
}

#[test]
fn static_uninit_15() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$a; var_dump($r); });"##, r##"Error: Cannot access uninitialized non-nullable property A::$a by reference"##, 0);
}

#[test]
fn static_uninit_16() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::g(); });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_17() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::h(); });"##, r##"Error: Typed static property A::$n must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_18() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { echo B::$x; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_19() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } B::$x = 4; var_dump(A::$x);"##, r##"int(4)"##, 0);
}

#[test]
fn static_uninit_20() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $p = "x"; echo A::$$p; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_21() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $c = "A"; echo $c::$x; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_22() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } var_dump(get_class_vars("A"));"##, r##"array(5) {
  ["x"]=>
  NULL
  ["n"]=>
  NULL
  ["a"]=>
  NULL
  ["u"]=>
  NULL
  ["s"]=>
  NULL
}"##, 0);
}

#[test]
fn static_uninit_23() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } echo A::$x;"##, r##"
Fatal error: Uncaught Error: Typed static property A::$x must not be accessed before initialization in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn static_uninit_24() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(A::$x); });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_25() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { foreach (A::$a as $v) {} echo "ok\n"; });"##, r##"Error: Typed static property A::$a must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_26() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$a["k"] .= "z"; var_dump(A::$a); });"##, r##"Error: Typed static property A::$a must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_27() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$a["k"]++; var_dump(A::$a); });"##, r##"Error: Typed static property A::$a must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_28() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$a["k"] ??= 5; var_dump(A::$a); });"##, r##"array(1) {
  ["k"]=>
  int(5)
}"##, 0);
}

#[test]
fn static_uninit_29() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$a["k"]; $r = 2; var_dump(A::$a); });"##, r##"array(1) {
  ["k"]=>
  &int(2)
}"##, 0);
}

#[test]
fn static_uninit_30() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$a["k"]["j"] = 1; var_dump(A::$a); });"##, r##"array(1) {
  ["k"]=>
  array(1) {
    ["j"]=>
    int(1)
  }
}"##, 0);
}

#[test]
fn static_uninit_31() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$na[] = 1; var_dump(A::$na); });"##, r##"array(1) {
  [0]=>
  int(1)
}"##, 0);
}

#[test]
fn static_uninit_32() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$ia[] = 1; var_dump(A::$ia); });"##, r##"array(1) {
  [0]=>
  int(1)
}"##, 0);
}

#[test]
fn static_uninit_33() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $c = "A"; $c::$x += 1; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_34() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $c = "A"; $c::$x++; });"##, r##"Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_35() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $c = "A"; $c::$a[] = 1; var_dump(A::$a); });"##, r##"array(1) {
  [0]=>
  int(1)
}"##, 0);
}

#[test]
fn static_uninit_36() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $c = "A"; $r = &$c::$x; });"##, r##"Error: Cannot access uninitialized non-nullable property A::$x by reference"##, 0);
}

#[test]
fn static_uninit_37() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $p = "a"; A::$$p[] = 1; var_dump(A::$a); });"##, r##"array(1) {
  [0]=>
  int(1)
}"##, 0);
}

#[test]
fn static_uninit_38() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { foreach (A::$a as &$v) {} echo "ok\n"; });"##, r##"Error: Cannot access uninitialized non-nullable property A::$a by reference"##, 0);
}

#[test]
fn static_uninit_39() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { foreach (A::$na as &$v) {} echo "ok\n"; });"##, r##"Warning: foreach() argument must be of type array|object, null given in Command line code on line 1
ok"##, 0);
}

#[test]
fn static_uninit_40() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$n ??= 7; var_dump(A::$n); });"##, r##"int(7)"##, 0);
}

#[test]
fn static_uninit_41() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(A::$a["k"] ?? "d"); });"##, r##"string(1) "d""##, 0);
}

#[test]
fn static_uninit_42() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(isset(A::$a["k"]), empty(A::$a["k"])); });"##, r##"bool(false)
bool(true)"##, 0);
}

#[test]
fn static_uninit_43() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$u++; var_dump(A::$u); });"##, r##"int(1)"##, 0);
}

#[test]
fn static_uninit_44() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } A::$x = 1; t(function() { A::$x++; A::$x += 2; $r = &A::$x; $r++; var_dump(A::$x); });"##, r##"int(5)"##, 0);
}

#[test]
fn static_uninit_45() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { static $z; $z = &A::$n; var_dump($z, A::$n); });"##, r##"NULL
NULL"##, 0);
}

#[test]
fn static_uninit_46() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } A::$a = [3,1]; t(function() { sort(A::$a); var_dump(A::$a); });"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(3)
}"##, 0);
}

#[test]
fn static_uninit_47() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { sort(A::$a); var_dump(A::$a); });"##, r##"Error: Cannot access uninitialized non-nullable property A::$a by reference"##, 0);
}

#[test]
fn static_uninit_48() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { sort(A::$na); var_dump(A::$na); });"##, r##"TypeError: sort(): Argument #1 ($array) must be of type array, null given"##, 0);
}

#[test]
fn static_uninit_49() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { array_push(A::$a, 1); var_dump(A::$a); });"##, r##"Error: Cannot access uninitialized non-nullable property A::$a by reference"##, 0);
}

#[test]
fn static_uninit_50() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { array_push(A::$na, 1); var_dump(A::$na); });"##, r##"TypeError: array_push(): Argument #1 ($array) must be of type array, null given"##, 0);
}

#[test]
fn static_uninit_51() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { sort(A::$a["k"]); });"##, r##"TypeError: sort(): Argument #1 ($array) must be of type array, null given"##, 0);
}

#[test]
fn static_uninit_52() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $c = "A"; sort($c::$a); });"##, r##"Error: Cannot access uninitialized non-nullable property A::$a by reference"##, 0);
}

#[test]
fn static_uninit_53() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$n; var_dump(A::$n, isset(A::$n)); A::$n = 3; var_dump($r); });"##, r##"NULL
bool(false)
int(3)"##, 0);
}

#[test]
fn static_uninit_54() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { try { A::$x = "abc"; } catch (TypeError $e) { echo "TE\n"; } echo A::$x; });"##, r##"TE
Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_55() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$n = null; var_dump(A::$n, isset(A::$n)); });"##, r##"NULL
bool(false)"##, 0);
}

#[test]
fn static_uninit_56() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { A::$n = null; A::$n++; var_dump(A::$n); });"##, r##"int(1)"##, 0);
}

#[test]
fn static_uninit_57() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class C { public static ?int $c = null; public static int $d; } t(function() { var_dump(C::$c); A::$n = null; var_dump(C::$c, A::$n); echo C::$d; });"##, r##"NULL
NULL
NULL
Error: Typed static property C::$d must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_58() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class D extends A { public static int $x = 4; } t(function() { var_dump(D::$x); echo A::$x; });"##, r##"int(4)
Error: Typed static property A::$x must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_59() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } trait T { public static int $t; } class U { use T; } t(function() { U::$t = 2; var_dump(U::$t); }); class V { use T; } t(function() { echo V::$t; });"##, r##"int(2)
Error: Typed static property V::$t must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_60() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class M { private static self $i; static function get() { return self::$i ??= new self; } static function raw() { return self::$i; } } t(function() { M::raw(); }); t(function() { var_dump(M::get() === M::get()); });"##, r##"Error: Typed static property M::$i must not be accessed before initialization
bool(true)"##, 0);
}

#[test]
fn static_uninit_61() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class X { public static mixed $m; } t(function() { var_dump(X::$m); }); t(function() { $r = &X::$m; var_dump(X::$m); });"##, r##"Error: Typed static property X::$m must not be accessed before initialization
NULL"##, 0);
}

#[test]
fn static_uninit_62() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$u; $r = 1; var_dump(A::$u); });"##, r##"int(1)"##, 0);
}

#[test]
fn static_uninit_63() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { for ($i = 0; $i < 3; $i++) { A::$a[] = $i; } var_dump(count(A::$a)); });"##, r##"int(3)"##, 0);
}

#[test]
fn static_uninit_64() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(isset(A::$a["k"]["j"]), A::$a["k"]["j"] ?? "d"); });"##, r##"bool(false)
string(1) "d""##, 0);
}

#[test]
fn static_uninit_65() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { var_dump(empty(A::$x), empty(A::$a)); });"##, r##"bool(true)
bool(true)"##, 0);
}

#[test]
fn static_uninit_66() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { echo "v=" . A::$s; });"##, r##"Error: Typed static property A::$s must not be accessed before initialization"##, 0);
}

#[test]
fn static_uninit_67() {
    check(r##"class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } A::$a = []; t(function() { A::$a["k"] = 1; A::$a["k"]++; A::$a["k"] .= "z"; var_dump(A::$a); });"##, r##"array(1) {
  ["k"]=>
  string(2) "2z"
}"##, 0);
}
