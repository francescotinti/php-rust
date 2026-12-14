//! S-195, S-195 cure 115: a reference to a typed property reached through a path of several steps is held to its type
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn typed_ref_path_0() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $x = 5; $a->o->i = &$x; $x = "abc"; var_dump($a->o->i); });"##, r##"TypeError: Cannot assign string to reference held by property B::$i of type int"##, 0);
}

#[test]
fn typed_ref_path_1() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $x = "abc"; $a->o->i = &$x; var_dump($a->o->i); });"##, r##"TypeError: Cannot assign string to property B::$i of type int"##, 0);
}

#[test]
fn typed_ref_path_2() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $x = "7"; $a->o->i = &$x; var_dump($a->o->i, $x); });"##, r##"int(7)
int(7)"##, 0);
}

#[test]
fn typed_ref_path_3() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->i; $r = "abc"; var_dump($a->o->i); });"##, r##"TypeError: Cannot assign string to reference held by property B::$i of type int"##, 0);
}

#[test]
fn typed_ref_path_4() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->i; $r = "8"; var_dump($a->o->i); });"##, r##"int(8)"##, 0);
}

#[test]
fn typed_ref_path_5() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->o->s = &$a->o->i; var_dump($a->o->s, $a->o->i); });"##, r##"TypeError: Reference with value of type int held by property B::$i of type int is not compatible with property B::$s of type string"##, 0);
}

#[test]
fn typed_ref_path_6() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $w = new stdClass; $w->a = new A; $r = &$w->a->o->i; $r = "abc"; var_dump($w->a->o->i); });"##, r##"TypeError: Cannot assign string to reference held by property B::$i of type int"##, 0);
}

#[test]
fn typed_ref_path_7() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class C { public B $b; function __construct() { $this->b = new B; } function f() { $r = &$this->b->i; $r = "abc"; return $this->b->i; } } t(function() { var_dump((new C)->f()); });"##, r##"TypeError: Cannot assign string to reference held by property B::$i of type int"##, 0);
}

#[test]
fn typed_ref_path_8() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $l = ["q"]; foreach ($l as &$a->o->i) {} var_dump($a->o->i); });"##, r##"TypeError: Cannot assign string to property B::$i of type int"##, 0);
}

#[test]
fn typed_ref_path_9() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function w(&$v) { $v = "abc"; } t(function() { $a = new A; w($a->o->i); var_dump($a->o->i); });"##, r##"TypeError: Cannot assign string to reference held by property B::$i of type int"##, 0);
}

#[test]
fn typed_ref_path_10() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->i; $a->o->i = "9"; var_dump($a->o->i, $r); });"##, r##"int(9)
int(9)"##, 0);
}

#[test]
fn typed_ref_path_11() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->i; unset($r); $a->o->i = 4; var_dump($a->o->i); });"##, r##"int(4)"##, 0);
}

#[test]
fn typed_ref_path_12() {
    check(r##"class B { public int $i = 1; public string $s = "s"; public float|string $fs = "5"; public mixed $m = null; private int $p = 1; function bp(&$x) { $this->p = &$x; } } class A { public ?B $o = null; public array $arr = []; public int $n = 0; function __construct() { $this->o = new B; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->o = null; $x = 1; try { $a->o->i = &$x; } catch (Error $e) { echo get_class($e), " "; } var_dump($a->o); });"##, r##"Error NULL"##, 0);
}
