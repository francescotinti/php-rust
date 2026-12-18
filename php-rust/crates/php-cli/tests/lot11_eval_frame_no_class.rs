//! S-195, lot 11: the frame of an eval() carries no class, object or type, in backtraces and exception traces.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ev_a() {
    check(r##"class A { function m(){ eval('var_dump(array_keys(debug_backtrace()[0]));'); } static function s(){ eval('var_dump(array_keys(debug_backtrace()[0]));'); } } (new A)->m(); A::s();"##, r##"array(3) {
  [0]=>
  string(4) "file"
  [1]=>
  string(4) "line"
  [2]=>
  string(8) "function"
}
array(3) {
  [0]=>
  string(4) "file"
  [1]=>
  string(4) "line"
  [2]=>
  string(8) "function"
}"##, 0);
}

#[test]
fn ev_b() {
    check(r##"class A { function m(){ eval('debug_print_backtrace();'); } static function q(){ debug_print_backtrace(); var_dump(count(debug_backtrace())); } static function n(){ eval('A::q();'); } } (new A)->m(); A::n();"##, r##"#0 Command line code(1): eval()
#1 Command line code(1): A->m()
#0 Command line code(1) : eval()'d code(1): A::q()
#1 Command line code(1): eval()
#2 Command line code(1): A::n()
int(3)"##, 0);
}

#[test]
fn ev_c() {
    check(r##"class A { function m(){ eval('throw new Exception("x");'); } } try { (new A)->m(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): eval()
#1 Command line code(1): A->m()
#2 {main}"##, 0);
}

#[test]
fn ev_d() {
    check(r##"function f(){ eval('debug_print_backtrace();'); } f(); eval('debug_print_backtrace();'); class B { function m(){ return (function(){ eval('debug_print_backtrace();'); })(); } } (new B)->m();"##, r##"#0 Command line code(1): eval()
#1 Command line code(1): f()
#0 Command line code(1): eval()
#0 Command line code(1): eval()
#1 Command line code(1): B->{closure:B::m():1}()
#2 Command line code(1): B->m()"##, 0);
}
