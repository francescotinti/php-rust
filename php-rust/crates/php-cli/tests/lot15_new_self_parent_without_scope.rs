//! S-195, lot 15: `new self` / `new parent` with no class scope (or no parent) is the run-time Error, not a compile failure.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ns_a() {
    check(r##"function invalid($x = new self) {} try { invalid(); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } class A { static function invalid($x = new parent) {} static function ok($x = new self) { var_dump($x); } } try { A::invalid(); } catch (Error $e) { echo $e->getMessage(), "\n"; } A::ok(); function g() { return new self; } try { g(); } catch (Error $e) { echo $e->getMessage(), "\n"; } function h() { return new parent(1); } try { h(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_b() {
    check(r##"class P { function __construct(public $v = 0) {} } class C extends P { static function mk() { return [new self(1), new parent(2), new static(3)]; } function f($x = new parent(9)) { return $x; } } var_dump(C::mk(), (new C)->f()); $f = function () { return new self; }; try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"array(3) {
  [0]=>
  object(C)#1 (1) {
    ["v"]=>
    int(1)
  }
  [1]=>
  object(P)#2 (1) {
    ["v"]=>
    int(2)
  }
  [2]=>
  object(C)#3 (1) {
    ["v"]=>
    int(3)
  }
}
object(P)#5 (1) {
  ["v"]=>
  int(9)
}
Cannot access "self" when no class scope is active"##, 0);
}
