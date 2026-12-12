//! S-195, cure 92 — the fatal error of an uncaught exception prints the exception's `__toString()`: the whole `previous`
//! chain, innermost first, joined by "Next" — or the text a user class returns from its own `__toString`.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c92_uncaught_chain_0() {
    check(r##"function f() { throw new Exception("b", 0, new Exception("a")); } f();"##, r##"
Fatal error: Uncaught Exception: a in Command line code:1
Stack trace:
#0 Command line code(1): f()
#1 {main}

Next Exception: b in Command line code:1
Stack trace:
#0 Command line code(1): f()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_1() {
    check(r##"try { throw new Exception("a"); } catch (Exception $e) { throw new RuntimeException("b", 0, $e); }"##, r##"
Fatal error: Uncaught Exception: a in Command line code:1
Stack trace:
#0 {main}

Next RuntimeException: b in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_2() {
    check(r##"throw new Exception("c", 0, new Error("b", 0, new LogicException("a")));"##, r##"
Fatal error: Uncaught LogicException: a in Command line code:1
Stack trace:
#0 {main}

Next Error: b in Command line code:1
Stack trace:
#0 {main}

Next Exception: c in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_3() {
    check(r##"throw new Exception("", 0, new Exception(""));"##, r##"
Fatal error: Uncaught Exception in Command line code:1
Stack trace:
#0 {main}

Next Exception in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_4() {
    check(r##"throw new Exception("outer", 0, new Exception(""));"##, r##"
Fatal error: Uncaught Exception in Command line code:1
Stack trace:
#0 {main}

Next Exception: outer in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_5() {
    check(r##"function g(int $x) {} try { g("x"); } catch (TypeError $e) { throw new Exception("wrap", 0, $e); }"##, r##"
Fatal error: Uncaught TypeError: g(): Argument #1 ($x) must be of type int, string given, called in Command line code on line 1 and defined in Command line code:1
Stack trace:
#0 Command line code(1): g('x')
#1 {main}

Next Exception: wrap in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_6() {
    check(r##"function g(int $x) {} try { throw new Exception("first"); } finally { g("x"); }"##, r##"
Fatal error: Uncaught Exception: first in Command line code:1
Stack trace:
#0 {main}

Next TypeError: g(): Argument #1 ($x) must be of type int, string given, called in Command line code on line 1 and defined in Command line code:1
Stack trace:
#0 Command line code(1): g('x')
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_7() {
    check(r##"try { throw new Exception("a"); } finally { throw new Exception("b"); }"##, r##"
Fatal error: Uncaught Exception: a in Command line code:1
Stack trace:
#0 {main}

Next Exception: b in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_8() {
    check(r##"class E extends Exception { function __toString(): string { return "custom"; } } throw new E("x", 0, new Exception("p"));"##, r##"
Fatal error: Uncaught custom
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_9() {
    check(r##"class E extends Exception { function __toString(): string { return "custom"; } } throw new Exception("x", 0, new E("p"));"##, r##"
Fatal error: Uncaught E: p in Command line code:1
Stack trace:
#0 {main}

Next Exception: x in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_10() {
    check(r##"function gen() { try { yield 1; } finally { throw new Exception("fin"); } } $g = gen(); $g->current(); try { throw new Exception("a"); } finally { unset($g); }"##, r##"
Fatal error: Uncaught Exception: a in Command line code:1
Stack trace:
#0 {main}

Next Exception: fin in Command line code:1
Stack trace:
#0 Command line code(1): gen()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_11() {
    check(r##"echo "out\n"; throw new ErrorException("ee", 1, E_WARNING, "file.php", 7, new Exception("p"));"##, r##"out

Fatal error: Uncaught Exception: p in Command line code:1
Stack trace:
#0 {main}

Next ErrorException: ee in file.php:7
Stack trace:
#0 {main}
  thrown in file.php on line 7"##, 255);
}

#[test]
fn c92_uncaught_chain_12() {
    check(r##"ini_set("html_errors", "1"); throw new Exception("b<", 0, new Exception("a>"));"##, r##"<br />
<b>Fatal error</b>:  Uncaught Exception: a&gt; in Command line code:1
Stack trace:
#0 {main}

Next Exception: b&lt; in Command line code:1
Stack trace:
#0 {main}
  thrown in <b>Command line code</b> on line <b>1</b><br />"##, 255);
}

#[test]
fn c92_uncaught_chain_13() {
    check(r##"try { throw new Exception("a"); } catch (Exception $e) { try { throw new Exception("b", 0, $e); } catch (Exception $e2) { throw new Exception("c", 0, $e2); } }"##, r##"
Fatal error: Uncaught Exception: a in Command line code:1
Stack trace:
#0 {main}

Next Exception: b in Command line code:1
Stack trace:
#0 {main}

Next Exception: c in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_14() {
    check(r##"$e = new Exception("multi\nline", 0, new Exception("prev\nline")); throw $e;"##, r##"
Fatal error: Uncaught Exception: prev
line in Command line code:1
Stack trace:
#0 {main}

Next Exception: multi
line in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_15() {
    check(r##"function deep($n) { if ($n) deep($n - 1); else throw new Exception("in", 0, new Exception("p")); } deep(2);"##, r##"
Fatal error: Uncaught Exception: p in Command line code:1
Stack trace:
#0 Command line code(1): deep(0)
#1 Command line code(1): deep(1)
#2 Command line code(1): deep(2)
#3 {main}

Next Exception: in in Command line code:1
Stack trace:
#0 Command line code(1): deep(0)
#1 Command line code(1): deep(1)
#2 Command line code(1): deep(2)
#3 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92_uncaught_chain_16() {
    check(r##"class F { public $f; function __destruct() { throw new Exception("foobar"); } } $f1 = new F; $f2 = new F; $f1->f = $f2; $f2->f = $f1; unset($f1, $f2); gc_collect_cycles();"##, r##"
Fatal error: Uncaught Exception: foobar in Command line code:1
Stack trace:
#0 [internal function]: F->__destruct()
#1 Command line code(1): gc_collect_cycles()
#2 {main}

Next Exception: foobar in Command line code:1
Stack trace:
#0 [internal function]: F->__destruct()
#1 Command line code(1): gc_collect_cycles()
#2 {main}
  thrown in Command line code on line 1"##, 255);
}
