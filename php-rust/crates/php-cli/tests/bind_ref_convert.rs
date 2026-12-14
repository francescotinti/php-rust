//! S-195, S-195 cure 112: a reference bound to a typed property takes the converted value, unless another typed property holds it
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn bind_ref_convert_0() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->fs = &$x; var_dump($o->fs, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_1() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->af = &$x; var_dump($o->af, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_2() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->f = &$x; var_dump($o->f, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_3() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = &$o->i; var_dump($o->fs, $o->i); });"##, r##"TypeError: Reference with value of type int held by property A::$i of type int is not compatible with property A::$fs of type string|float"##, 0);
}

#[test]
fn bind_ref_convert_4() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $a = [5]; foreach ($a as &$o->fs) {} var_dump($o->fs, $a); });"##, r##"float(5)
array(1) {
  [0]=>
  &float(5)
}"##, 0);
}

#[test]
fn bind_ref_convert_5() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $a = [5]; [&$o->fs] = $a; var_dump($o->fs, $a); });"##, r##"float(5)
array(1) {
  [0]=>
  &float(5)
}"##, 0);
}

#[test]
fn bind_ref_convert_6() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = "a"; $o->f = &$x; var_dump($o->f, $x); });"##, r##"TypeError: Cannot assign string to property A::$f of type float"##, 0);
}

#[test]
fn bind_ref_convert_7() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->if = &$x; var_dump($o->if, $x); });"##, r##"int(5)
int(5)"##, 0);
}

#[test]
fn bind_ref_convert_8() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->nf = &$x; var_dump($o->nf, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_9() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->fb = &$x; var_dump($o->fb, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_10() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->m = &$x; var_dump($o->m, $x); });"##, r##"int(5)
int(5)"##, 0);
}

#[test]
fn bind_ref_convert_11() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->f = &$x; $o->fs = &$x; var_dump($o->f, $o->fs, $x); });"##, r##"float(5)
float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_12() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->i = &$x; $o->f = &$x; var_dump($o->i, $o->f, $x); });"##, r##"TypeError: Reference with value of type int held by property A::$i of type int is not compatible with property A::$f of type float"##, 0);
}

#[test]
fn bind_ref_convert_13() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->m = &$x; $o->fs = &$x; var_dump($o->m, $o->fs, $x); });"##, r##"TypeError: Reference with value of type int held by property A::$m of type mixed is not compatible with property A::$fs of type string|float"##, 0);
}

#[test]
fn bind_ref_convert_14() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $q = new A; $q->i = 5; $o->f = &$q->i; var_dump($o->f, $q->i); });"##, r##"TypeError: Reference with value of type int held by property A::$i of type int is not compatible with property A::$f of type float"##, 0);
}

#[test]
fn bind_ref_convert_15() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; A::$sfs = 1.5; $o->fs = &A::$sfs; var_dump($o->fs); });"##, r##"float(1.5)"##, 0);
}

#[test]
fn bind_ref_convert_16() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->f = 2.5; $o->fs = &$o->f; var_dump($o->fs, $o->f); });"##, r##"float(2.5)
float(2.5)"##, 0);
}

#[test]
fn bind_ref_convert_17() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $a = [5]; $o->fs = &$a[0]; var_dump($o->fs, $a); });"##, r##"float(5)
array(1) {
  [0]=>
  &float(5)
}"##, 0);
}

#[test]
fn bind_ref_convert_18() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $n = "fs"; $o->$n = &$x; var_dump($o->fs, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_19() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = "5"; $o->i = &$x; var_dump($o->i, $x); });"##, r##"int(5)
int(5)"##, 0);
}

#[test]
fn bind_ref_convert_20() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->f = &$x; var_dump($o->f, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_21() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = 5; $o->fs = &$x; var_dump($o->fs, $x); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn bind_ref_convert_22() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = "a"; $o->i = &$x; var_dump($o->i, $x); });"##, r##"TypeError: Cannot assign string to property A::$i of type int"##, 0);
}

#[test]
fn bind_ref_convert_23() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = "7"; $o->i = &$o->fs; var_dump($o->i, $o->fs); });"##, r##"TypeError: Reference with value of type string held by property A::$fs of type string|float is not compatible with property A::$i of type int"##, 0);
}

#[test]
fn bind_ref_convert_24() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->i = &$o->if; var_dump($o->i, $o->if); });"##, r##"Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 3
TypeError: Reference with value of type float held by property A::$if of type int|float is not compatible with property A::$i of type int"##, 0);
}

#[test]
fn bind_ref_convert_25() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = 2.5; $o->f = &$o->fs; var_dump($o->f, $o->fs); });"##, r##"float(2.5)
float(2.5)"##, 0);
}

#[test]
fn bind_ref_convert_26() {
    check(r##"class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $x = true; $o->i = &$x; var_dump($o->i, $x); });"##, r##"int(1)
int(1)"##, 0);
}
