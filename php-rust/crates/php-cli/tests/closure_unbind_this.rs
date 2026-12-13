//! S-195, S-195 cure 106: $this is not unbound from a closure that uses it
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn closure_unbind_this_0() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = (new A)->m(); $u = Closure::bind($c, null); var_dump($u);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn closure_unbind_this_1() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = (new A)->u(); $u = Closure::bind($c, null); var_dump($u === null, $u ? $u() : "-");"##, r##"bool(false)
int(1)"##, 0);
}

#[test]
fn closure_unbind_this_2() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = static function() { return 1; }; $b = Closure::bind($c, new A); var_dump($b);"##, r##"Warning: Cannot bind an instance to a static closure, this will be an error in PHP 9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn closure_unbind_this_3() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = A::s(); $b = $c->bindTo(new A); var_dump($b);"##, r##"object(Closure)#3 (4) {
  ["name"]=>
  string(18) "{closure:A::s():1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["this"]=>
  object(A)#2 (1) {
    ["v"]=>
    int(1)
  }
}"##, 0);
}

#[test]
fn closure_unbind_this_4() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = function() { return 1; }; $b = Closure::bind($c, null, "stdClass"); var_dump($b); $b2 = Closure::bind($c, null, "ArrayObject"); var_dump($b2);"##, r##"Warning: Cannot bind closure to scope of internal class stdClass, this will be an error in PHP 9 in Command line code on line 1
NULL

Warning: Cannot bind closure to scope of internal class ArrayObject, this will be an error in PHP 9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn closure_unbind_this_5() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = (new A)->u(); $b = $c->bindTo(new B); var_dump($b()); $b3 = $c->bindTo(new stdClass); var_dump($b3);"##, r##"int(1)
object(Closure)#6 (4) {
  ["name"]=>
  string(18) "{closure:A::u():1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["this"]=>
  object(stdClass)#5 (0) {
  }
}"##, 0);
}

#[test]
fn closure_unbind_this_6() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = (new A)->u(); $b = $c->bindTo(null, "B"); var_dump($b);"##, r##"object(Closure)#3 (3) {
  ["name"]=>
  string(18) "{closure:A::u():1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
}"##, 0);
}

#[test]
fn closure_unbind_this_7() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = (new A)->m(...); $b = $c->bindTo(new B); var_dump($b === null); $b2 = $c->bindTo(new stdClass); var_dump($b2); $b3 = $c->bindTo(null); var_dump($b3);"##, r##"bool(false)

Warning: Cannot bind method A::m() to object of class stdClass, this will be an error in PHP 9 in Command line code on line 1
NULL

Warning: Cannot unbind $this of method, this will be an error in PHP 9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn closure_unbind_this_8() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = function() { return static::class; }; $b = Closure::bind($c, null, "static"); var_dump($b()); $b = Closure::bind($c, new A, "static"); var_dump($b());"##, r##"
Fatal error: Uncaught Error: Cannot use "static" in the global scope in Command line code:1
Stack trace:
#0 Command line code(1): {closure:Command line code:1}()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn closure_unbind_this_9() {
    check(r##"class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = fn() => 1; var_dump($c->call(new A)); $s = static fn() => 1; var_dump($s->call(new A));"##, r##"int(1)

Warning: Cannot bind an instance to a static closure, this will be an error in PHP 9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn closure_unbind_this_10() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(0); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_11() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(1); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_12() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(2); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_13() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(3); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn closure_unbind_this_14() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(4); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_15() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(5); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_16() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(6); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn closure_unbind_this_17() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(7); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_18() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(8); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_19() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(9); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_20() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(10); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_21() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(11); $u = Closure::bind($c, null); var_dump($u === null); $w = $c->bindTo(null, A::class); var_dump($w === null);"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_22() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = A::smk(); $u = $c->bindTo(null); var_dump($u === null); $b = $c->bindTo(new A); var_dump($b());"##, r##"bool(false)
int(1)"##, 0);
}

#[test]
fn closure_unbind_this_23() {
    check(r##"$c = function() { return $this->v; }; $u = Closure::bind($c, null); var_dump($u === null); class A { public $v = 5; } $b = Closure::bind($c, new A, A::class); var_dump($b()); $u2 = $b->bindTo(null); var_dump($u2 === null); $u3 = $b->bindTo(null, null); var_dump($u3 === null);"##, r##"bool(false)
int(5)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn closure_unbind_this_24() {
    check(r##"class A { public $v = 1; function g() { return 2; } function mk($k) { switch ($k) { case 0: return function() { return $this->v; }; case 1: return function() { return $this->g(); }; case 2: return function() { return var_export($this instanceof A, true); }; case 3: return function() { return function() { return $this->v; }; }; case 4: return fn() => $this->v; case 5: return function() { $this->v = 3; }; case 6: return function() { return 7; }; case 7: return function() { unset($this->v); }; case 8: return function() { return $this->v ?? 0; }; case 9: return function() { $a = [$this, "g"]; return 1; }; case 10: return function() { return isset($this->v); }; case 11: return function() { $this->v++; $this->v .= "x"; }; } } static function smk() { return function() { return $this->v; }; } } $c = (new A)->mk(0); try { $u = Closure::bind($c, null); } catch (Throwable $e) { echo "thrown"; } set_error_handler(function($n, $s) { echo "H:$s\n"; return true; }); var_dump(Closure::bind($c, null));"##, r##"Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
H:Cannot unbind $this of closure using $this, this will be an error in PHP 9
NULL"##, 0);
}
