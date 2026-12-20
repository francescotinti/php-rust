//! S-195, lot 22: what a class may extend and implement (not an interface, named twice, Throwable, Iterator with IteratorAggregate).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c_imp_unit() {
    check(r##"class Foo implements UnitEnum {} echo "x";"##, r##"Fatal error: Non-enum class Foo cannot implement interface UnitEnum in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_imp_back() {
    check(r##"class Foo implements BackedEnum {} echo "x";"##, r##"Fatal error: Non-enum class Foo cannot implement interface BackedEnum in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_both() {
    check(r##"class A implements Iterator, IteratorAggregate {} echo "x";"##, r##"Fatal error: Class A cannot implement both Iterator and IteratorAggregate at the same time in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_both_b() {
    check(r##"class A implements IteratorAggregate, Iterator {} echo "x";"##, r##"Fatal error: Class A cannot implement both Iterator and IteratorAggregate at the same time in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_both_c() {
    check(r##"abstract class P implements Iterator {} class A extends P implements IteratorAggregate {} echo "x";"##, r##"Fatal error: Class A cannot implement both Iterator and IteratorAggregate at the same time in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_trav_abs() {
    check(r##"abstract class A implements Traversable {} echo "x";"##, r##"x"##, 0);
}

#[test]
fn c_trav_ok() {
    check(r##"interface I extends Traversable {} class B implements I, IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([]); } } class C implements IteratorAggregate, I { function getIterator(): Iterator { return new ArrayIterator([]); } } echo "x";"##, r##"x"##, 0);
}

#[test]
fn c_thr() {
    check(r##"class Failure implements Throwable {} echo "x";"##, r##"Fatal error: Class Failure cannot implement interface Throwable, extend Exception or Error instead in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_thr_if() {
    check(r##"interface T2 extends Throwable {} echo "x"; class F implements T2 {} echo "y";"##, r##"x
Fatal error: Class F cannot implement interface Throwable, extend Exception or Error instead in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_thr_ok() {
    check(r##"interface T2 extends Throwable {} class F extends Exception implements T2 {} echo "x";"##, r##"x"##, 0);
}

#[test]
fn c_notif() {
    check(r##"class foo {} class bar implements foo {} echo "x";"##, r##"Fatal error: bar cannot implement foo - it is not an interface in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_notif_b() {
    check(r##"class a implements Exception {} echo "x";"##, r##"Fatal error: a cannot implement Exception - it is not an interface in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_notif_d() {
    check(r##"class foo {} interface bar extends foo {} echo "x";"##, r##"Fatal error: bar cannot implement foo - it is not an interface in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_prev() {
    check(r##"interface foo {} class bar implements foo, foo {} echo "x";"##, r##"Fatal error: Class bar cannot implement previously implemented interface foo in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_prev_b() {
    check(r##"interface foo {} interface bar extends foo, foo {} echo "x";"##, r##"Fatal error: Interface bar cannot implement previously implemented interface foo in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_prev_c() {
    check(r##"interface foo {} class bar implements foo, FOO {} echo "x";"##, r##"Fatal error: Class bar cannot implement previously implemented interface foo in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_prev_ok() {
    check(r##"interface foo {} interface baz extends foo {} class bar implements foo, baz {} class P implements foo {} class Q extends P implements foo {} echo "x";"##, r##"x"##, 0);
}

#[test]
fn c_prev_al() {
    check(r##"interface a {} class_alias("a", "b"); interface c extends a, b {} echo "x";"##, r##"Fatal error: Interface c cannot implement previously implemented interface a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_late() {
    check(r##"echo "pre\n"; class foo {} class bar implements foo {} echo "x";"##, r##"pre

Fatal error: bar cannot implement foo - it is not an interface in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_late_b() {
    check(r##"echo "pre\n"; class A implements Iterator, IteratorAggregate {} echo "x";"##, r##"pre

Fatal error: Class A cannot implement both Iterator and IteratorAggregate at the same time in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_ext_if() {
    check(r##"interface I {} class A extends I {} echo "x";"##, r##"Fatal error: Class A cannot extend interface I in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c_ifext_cls() {
    check(r##"class C {} interface I extends C {} echo "x";"##, r##"Fatal error: I cannot implement C - it is not an interface in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
