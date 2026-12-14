//! S-195, S-195 cure 114: a write to a static property is judged by the typed references that hold its cell
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn static_write_shared_ref_0() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S1 { static iterable $it = []; static ?array $a; } t(function() { S1::$a = &S1::$it; S1::$it = new ArrayIterator(); }); t(function() { var_dump(S1::$it); });"##, r##"TypeError: Cannot assign ArrayIterator to reference held by property S1::$a of type ?array
array(0) {
}"##, 0);
}

#[test]
fn static_write_shared_ref_1() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S2 { public static int $ip = 123; public static $p; } t(function() { S2::$p = &S2::$ip; S2::$p .= "foobar"; }); t(function() { var_dump(S2::$p, S2::$ip); });"##, r##"TypeError: Cannot assign string to reference held by property S2::$ip of type int
int(123)
int(123)"##, 0);
}

#[test]
fn static_write_shared_ref_2() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S3 { public static int $ip = 123; public static $p; } t(function() { S3::$p = &S3::$ip; S3::$p = "x"; }); t(function() { var_dump(S3::$p, S3::$ip); });"##, r##"TypeError: Cannot assign string to reference held by property S3::$ip of type int
int(123)
int(123)"##, 0);
}

#[test]
fn static_write_shared_ref_3() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S4 { static ?array $a; } t(function() { S4::$a = &$z; $z = 1; }); "##, r##"TypeError: Cannot assign int to reference held by property S4::$a of type ?array"##, 0);
}

#[test]
fn static_write_shared_ref_4() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S5 { public static int $ip = 1; public static $p; } t(function() { S5::$p = &S5::$ip; S5::$p = 7; var_dump(S5::$ip); });"##, r##"int(7)"##, 0);
}

#[test]
fn static_write_shared_ref_5() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S6 { public static int $ip = 1; public static $p; } t(function() { S6::$p = &S6::$ip; $z = "str"; S6::$p = &$z; var_dump(S6::$p, S6::$ip); });"##, r##"string(3) "str"
int(1)"##, 0);
}

#[test]
fn static_write_shared_ref_6() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S7 { public static $u = 1; } t(function() { $o = new A; S7::$u = 3; $o->i = &S7::$u; S7::$u = "x"; }); t(function() { var_dump(S7::$u); });"##, r##"TypeError: Cannot assign string to reference held by property A::$i of type int
int(3)"##, 0);
}

#[test]
fn static_write_shared_ref_7() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S9 { public static float $f = 1.5; } t(function() { $r = &S9::$f; S9::$f = 5; var_dump(S9::$f, $r); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn static_write_shared_ref_8() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S10 { public static int $ip = 1; public static $p; } t(function() { S10::$p = &S10::$ip; S10::$p = 2.0; var_dump(S10::$ip); });"##, r##"TypeError: Cannot assign float to reference held by property S10::$ip of type int"##, 0);
}
