//! S-195, S-195 cure 113: a plain write to a property whose slot is a reference widens when its sources agree
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn prop_write_shared_ref_0() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $q = new A; $q->fs = 1.5; $o->fs = &$q->fs; $q->fs = 5; var_dump($o->fs, $q->fs); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn prop_write_shared_ref_1() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = 1.5; $o->f = &$o->fs; $o->fs = 5; var_dump($o->fs, $o->f); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn prop_write_shared_ref_2() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = 1.5; $o->m = &$o->fs; $o->m = 5; var_dump($o->fs, $o->m); });"##, r##"TypeError: Cannot assign int to reference held by property A::$fs of type string|float and property A::$m of type mixed, as this would result in an inconsistent type conversion"##, 0);
}

#[test]
fn prop_write_shared_ref_3() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = 1.5; $o->f = &$o->fs; $o->fs = "x"; var_dump($o->fs, $o->f); });"##, r##"TypeError: Cannot assign string to reference held by property A::$f of type float"##, 0);
}

#[test]
fn prop_write_shared_ref_4() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $r = &$o->fs; $o->fs = 5; var_dump($o->fs, $r); });"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn prop_write_shared_ref_5() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = 1.5; $o->f = &$o->fs; $o->fs .= "x"; var_dump($o->fs, $o->f); });"##, r##"TypeError: Cannot assign string to reference held by property A::$f of type float"##, 0);
}

#[test]
fn prop_write_shared_ref_6() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->if = 5; $o->i = &$o->if; $o->if += 0.5; var_dump($o->if, $o->i); });"##, r##"TypeError: Cannot assign float to reference held by property A::$i of type int"##, 0);
}

#[test]
fn prop_write_shared_ref_7() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S4 { static ?array $a; } t(function() { S4::$a = &$z; $z = 1; }); "##, r##"TypeError: Cannot assign int to reference held by property S4::$a of type ?array"##, 0);
}

#[test]
fn prop_write_shared_ref_8() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } class S5 { public static int $ip = 1; public static $p; } t(function() { S5::$p = &S5::$ip; S5::$p = 7; var_dump(S5::$ip); });"##, r##"int(7)"##, 0);
}

#[test]
fn prop_write_shared_ref_9() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = "5"; $o->f = &$o->fs; $o->fs++; var_dump($o->fs, $o->f); });"##, r##"TypeError: Cannot assign string to property A::$f of type float"##, 0);
}

#[test]
fn prop_write_shared_ref_10() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = "5"; $o->if = &$o->fs; $o->fs += 1; var_dump($o->fs, $o->if); });"##, r##"TypeError: Cannot assign string to property A::$if of type int|float"##, 0);
}

#[test]
fn prop_write_shared_ref_11() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = "5"; $r = &$o->fs; $o->fs += 1; var_dump($o->fs); });"##, r##"float(6)"##, 0);
}

#[test]
fn prop_write_shared_ref_12() {
    check(r##"declare(strict_types=1); class A { public int $i = 1; public mixed $m = 1.5; public float|string $fs = "s"; public A|float|null $af = null; public float $f = 1.5; public ?float $nf = null; public int|float $if = 1.5; public float|bool $fb = false; public static float|string $sfs = "s"; }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
function rf(float|string &$x) {} function rv(&$x) { $x = 5; } t(function() { $o = new A; $o->fs = "5"; $o->fs += 1; var_dump($o->fs); });"##, r##"float(6)"##, 0);
}
