//! S-195, S-195 cure 116: a write to a path of several steps goes through the reference held by the last property
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn field_write_through_ref_0() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $x = 1; $a->o->u = &$x; $a->o->u = 9; var_dump($x); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_1() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->u; $a->o->u = 9; var_dump($r); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_2() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->d->k = 1; $r = &$a->d->k; $a->d->k = 9; var_dump($r); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_3() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->u; $a->w(7); var_dump($r); });"##, r##"int(7)"##, 0);
}

#[test]
fn field_write_through_ref_4() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $w = new stdClass; $w->a = new A; $r = &$w->a->o->u; $w->a->o->u = 5; var_dump($r); });"##, r##"int(5)"##, 0);
}

#[test]
fn field_write_through_ref_5() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->u; $a->o->u += 4; var_dump($r); });"##, r##"int(4)"##, 0);
}

#[test]
fn field_write_through_ref_6() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->u; $a->o->u++; var_dump($r); });"##, r##"int(1)"##, 0);
}

#[test]
fn field_write_through_ref_7() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->i; $a->o->i = 9; var_dump($r); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_8() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->i; $a->o->i = "zz"; var_dump($r); });"##, r##"TypeError: Cannot assign string to property B::$i of type int"##, 0);
}

#[test]
fn field_write_through_ref_9() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->o->m = &$a->o->i; $a->o->m = 9; var_dump($a->o->i, $a->o->m); });"##, r##"int(9)
int(9)"##, 0);
}

#[test]
fn field_write_through_ref_10() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->o->m = &$a->o->i; $a->o->m = "zz"; var_dump($a->o->i); });"##, r##"TypeError: Cannot assign string to reference held by property B::$i of type int"##, 0);
}

#[test]
fn field_write_through_ref_11() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $x = 1; $a->o->arr["k"] = &$x; $a->o->arr["k"] = 9; var_dump($x); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_12() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->o->arr[0] = new B; $r = &$a->o->arr[0]->u; $a->o->arr[0]->u = 9; var_dump($r); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_13() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $b = new B; $r = &$b->u; $b->u = 9; var_dump($r); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_14() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->u; unset($r); $a->o->u = 9; var_dump($a->o->u); });"##, r##"int(9)"##, 0);
}

#[test]
fn field_write_through_ref_15() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->u; $o = $a->o; $o->u = 3; var_dump($r); });"##, r##"int(3)"##, 0);
}

#[test]
fn field_write_through_ref_16() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $r = &$a->o->u; [$a->o->u] = [8]; var_dump($r); });"##, r##"int(8)"##, 0);
}

#[test]
fn field_write_through_ref_17() {
    check(r##"class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->o->m = &$a->o->i; $a->o->i = 5; var_dump($a->o->m); });"##, r##"int(5)"##, 0);
}
