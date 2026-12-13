//! S-195, S-195 cure 107: isset($this) and empty($this), bare, are never an error
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn isset_this_0() {
    check(r##"class A { function m() { var_dump(isset($this)); } } (new A)->m();"##, r##"bool(true)"##, 0);
}

#[test]
fn isset_this_1() {
    check(r##"class A { static function s() { var_dump(isset($this), empty($this)); } } A::s();"##, r##"bool(false)
bool(true)"##, 0);
}

#[test]
fn isset_this_2() {
    check(r##"var_dump(isset($this), empty($this));"##, r##"bool(false)
bool(true)"##, 0);
}

#[test]
fn isset_this_3() {
    check(r##"$f = function() { var_dump(isset($this)); }; $f(); $g = static fn() => isset($this); var_dump($g());"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn isset_this_4() {
    check(r##"class A { function m() { return function() { return isset($this); }; } } var_dump(((new A)->m())());"##, r##"bool(true)"##, 0);
}

#[test]
fn isset_this_5() {
    check(r##"function g() { var_dump(empty($this)); } g();"##, r##"bool(true)"##, 0);
}

#[test]
fn isset_this_6() {
    check(r##"class A { function m() { var_dump(isset($this->x), isset($this, $this->x), empty($this), isset($this, $u), !isset($this)); } } (new A)->m();"##, r##"bool(false)
bool(false)
bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn isset_this_7() {
    check(r##"class A { function m() { echo isset($this) ? get_class($this) : "no"; } } (new A)->m(); A::m(...); $c = Closure::bind(function() { return isset($this) ? "y" : "n"; }, null, A::class); echo $c();"##, r##"A
Fatal error: Uncaught Error: Non-static method A::m() cannot be called statically in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn isset_this_8() {
    check(r##"function g() { try { var_dump($this ?? "d"); } catch (Error $e) { echo $e->getMessage(); } } g();"##, r##"Using $this when not in object context"##, 0);
}

#[test]
fn isset_this_9() {
    check(r##"class A { function m() { return function() { return isset($this); }; } } $c = (new A)->m(); var_dump($c()); $u = $c->bindTo(null); var_dump($u);"##, r##"bool(true)

Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn isset_this_10() {
    check(r##"class A { function m() { return function() { return empty($this) ? "e" : "o"; }; } } $c = (new A)->m(); echo $c(); $u = Closure::bind($c, null, A::class); var_dump($u);"##, r##"o
Warning: Cannot unbind $this of closure using $this, this will be an error in PHP 9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn isset_this_11() {
    check(r##"class CG { function inst() { return isset($this) ? 1 : 2; } static function st() { return isset($this) ? 1 : 2; } } var_dump((new CG)->inst(), CG::st()); try { CG::inst(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"int(1)
int(2)
Non-static method CG::inst() cannot be called statically"##, 0);
}

#[test]
fn isset_this_12() {
    check(r##"$c = function() { return isset($this) ? get_class($this) : "none"; }; echo $c(), "|"; class A {} echo Closure::bind($c, new A)(), "|", $c->call(new A);"##, r##"none|A|A"##, 0);
}

#[test]
fn isset_this_13() {
    check(r##"class A { function m() { $f = fn() => isset($this); $g = static fn() => isset($this); return [$f(), $g()]; } } var_dump((new A)->m());"##, r##"array(2) {
  [0]=>
  bool(true)
  [1]=>
  bool(false)
}"##, 0);
}

#[test]
fn isset_this_14() {
    check(r##"function gen() { yield isset($this); } foreach (gen() as $v) var_dump($v); class A { function g() { yield isset($this); yield empty($this); } } foreach ((new A)->g() as $v) var_dump($v);"##, r##"bool(false)
bool(true)
bool(false)"##, 0);
}
