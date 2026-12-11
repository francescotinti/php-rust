//! S-195, cure 80 — `clone` of a closure gives a new closure (same captures, the `static` variables of the body
//! copied at their current value); a generator is uncloneable.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c80_closure_clone_0() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = function () { static $n = 0; return ++$n; }; $f(); $g = clone $f; echo $g(), $f(), $g();"##, r##"223"##, 0);
}

#[test]
fn c80_closure_clone_1() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $x = 1; $f = function () use ($x) { return $x; }; $g = clone $f; var_dump($g === $f, $g == $f, $g());"##, r##"bool(false)
bool(false)
int(1)"##, 0);
}

#[test]
fn c80_closure_clone_2() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = (new A)->mk(); $g = clone $f; echo $g(), get_class($g);"##, r##"1Closure"##, 0);
}

#[test]
fn c80_closure_clone_3() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = strlen(...); $g = clone $f; echo $g("abc");"##, r##"3"##, 0);
}

#[test]
fn c80_closure_clone_4() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = fn($a) => $a * 2; $g = clone $f; echo $g(4); var_dump($g);"##, r##"8object(Closure)#2 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["parameter"]=>
  array(1) {
    ["$a"]=>
    string(10) "<required>"
  }
}"##, 0);
}

#[test]
fn c80_closure_clone_5() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $y = 1; $f = function () use (&$y) { return ++$y; }; $g = clone $f; $g(); $f(); echo $y;"##, r##"3"##, 0);
}

#[test]
fn c80_closure_clone_6() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = function () {}; $g = clone $f; var_dump(spl_object_id($f) === spl_object_id($g));"##, r##"bool(false)"##, 0);
}

#[test]
fn c80_closure_clone_7() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $gen = (function () { yield 1; })(); try { $h = clone $gen; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); }"##, r##"Error: Trying to clone an uncloneable object of class Generator"##, 0);
}

#[test]
fn c80_closure_clone_8() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = (new A)->mk(...); $g = clone $f; echo get_class($g()), "
"; $h = clone (new A)->mk(); echo $h();"##, r##"Closure
1"##, 0);
}

#[test]
fn c80_closure_clone_9() {
    check(r##"class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = function () { return 1; }; $g = clone($f); echo $g(); $a = [clone $f, clone $f]; echo count($a);"##, r##"12"##, 0);
}
