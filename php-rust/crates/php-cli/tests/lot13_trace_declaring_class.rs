//! S-195, lot 13: an exception trace names the class that declares the method, not the called class.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn tr_a() {
    check(r##"class d { function who() { throw new Exception("x"); } static function sm() { throw new Exception("y"); } function im() { return function () { throw new Exception("z"); }; } function __call($n, $a) { throw new Exception("c"); } } class c extends d {} foreach ([fn() => (new c)->who(), fn() => c::sm(), fn() => ((new c)->im())(), fn() => (new c)->zz(1)] as $f) { try { $f(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; var_dump($e->getTrace()[0]["class"]); } }"##, r##"#0 Command line code(1): d->who()
#1 Command line code(1): {closure:Command line code:1}()
#2 {main}
string(1) "d"
#0 Command line code(1): d::sm()
#1 Command line code(1): {closure:Command line code:1}()
#2 {main}
string(1) "d"
#0 Command line code(1): d->{closure:d::im():1}()
#1 Command line code(1): {closure:Command line code:1}()
#2 {main}
string(1) "d"
#0 Command line code(1): d->__call('zz', Array)
#1 Command line code(1): {closure:Command line code:1}()
#2 {main}
string(1) "d""##, 0);
}

#[test]
fn tr_b() {
    check(r##"trait t { function tm() { throw new Exception("t"); } } class u { use t; } class v extends u {} try { (new v)->tm(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } class p { function f() { debug_print_backtrace(); var_dump(debug_backtrace()[0]["class"], static::class); } } class q extends p {} (new q)->f();"##, r##"#0 Command line code(1): u->tm()
#1 {main}
#0 Command line code(1): p->f()
string(1) "p"
string(1) "q""##, 0);
}
