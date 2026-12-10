//! S-195 p.92 — Fiber errors carry the FiberError class, and Fiber::suspend from a nested drive (generator
//! body, builtin callback) no longer panics. Expected output = PHP 8.5.7 on the same script, except the
//! nested-drive teeth: there phpr raises a FiberError where Zend switches stacks (declared limit), and the
//! tooth only holds that the process survives.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn run(script: &str) -> (String, String) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    (String::from_utf8_lossy(&out.stdout).into_owned(), String::from_utf8_lossy(&out.stderr).into_owned())
}

fn check(script: &str, expected: &str) {
    assert_eq!(run(script).0.trim(), expected.trim(), "script: {script}");
}

fn survives(script: &str) {
    let (out, err) = run(script);
    assert!(!err.contains("panicked"), "script: {script}\nstderr: {err}");
    assert!(out.trim_end().ends_with("end"), "script: {script}\nstdout: {out}");
}

#[test]
fn p92_fiber_error_0() {
    check(r##"var_dump(class_exists("FiberError")); try { Fiber::suspend(1); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "Done\n";"##, r##"bool(true)
FiberError: Cannot suspend outside of a fiber
Done"##);
}

#[test]
fn p92_fiber_error_1() {
    check(r##"try { new FiberError; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump((new ReflectionClass("FiberError"))->isFinal(), is_subclass_of("FiberError", "Error")); echo "Done\n";"##, r##"Error: The "FiberError" class is reserved for internal use and cannot be manually instantiated
bool(true)
bool(true)
Done"##);
}

#[test]
fn p92_fiber_error_2() {
    check(r##"$f = new Fiber(function () { Fiber::suspend(1); }); $f->start(); try { $f->start(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "Done\n";"##, r##"FiberError: Cannot start a fiber that has already been started
Done"##);
}

#[test]
fn p92_fiber_error_3() {
    check(r##"$f = new Fiber(function () { return 1; }); try { $f->resume(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $f->getReturn(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } $f->start(); var_dump($f->getReturn()); try { $f->resume(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "Done\n";"##, r##"FiberError: Cannot resume a fiber that is not suspended
FiberError: Cannot get fiber return value: The fiber has not been started
int(1)
FiberError: Cannot resume a fiber that is not suspended
Done"##);
}

#[test]
fn p92_fiber_error_4() {
    check(r##"$f = new Fiber(function () { Fiber::suspend(1); return 2; }); $f->start(); try { $f->getReturn(); } catch (FiberError $e) { echo $e->getMessage(), "\n"; } $f->resume(); var_dump($f->getReturn()); echo "Done\n";"##, r##"Cannot get fiber return value: The fiber has not returned
int(2)
Done"##);
}

#[test]
fn p92_fiber_error_5() {
    check(r##"$f = new Fiber(function () { $a = Fiber::suspend(1); $b = Fiber::suspend($a + 1); return $b * 2; }); var_dump($f->start(), $f->resume(10), $f->resume(20), $f->getReturn(), $f->isTerminated()); echo "Done\n";"##, r##"int(1)
int(11)
NULL
int(40)
bool(true)
Done"##);
}

#[test]
fn p92_fiber_error_6() {
    check(r##"function deep($n) { return $n ? deep($n - 1) : Fiber::suspend("deep"); } $f = new Fiber(function () { return deep(5); }); var_dump($f->start()); $f->resume("up"); var_dump($f->getReturn()); echo "Done\n";"##, r##"string(4) "deep"
string(2) "up"
Done"##);
}

#[test]
fn p92_nested_drive_0() {
    survives(r##"$f = new Fiber(function () { try { array_map(function ($x) { return Fiber::suspend($x); }, [1, 2]); } catch (Throwable $e) { echo get_class($e), "\n"; } echo "after\n"; }); $f->start(); echo "end\n";"##);
}

#[test]
fn p92_nested_drive_1() {
    survives(r##"$g = (function () { $x = Fiber::suspend("in gen"); yield $x; })(); $f = new Fiber(function () use ($g) { try { $g->current(); } catch (Throwable $e) { echo get_class($e), "\n"; } }); $f->start(); echo "end\n";"##);
}

#[test]
fn p92_nested_drive_2() {
    survives(r##"$f = new Fiber(function () { try { foreach ((function () { yield 1; Fiber::suspend("fe"); yield 2; })() as $v) { echo $v, "\n"; } } catch (Throwable $e) { echo get_class($e), "\n"; } }); $f->start(); echo "end\n";"##);
}

#[test]
fn p92_nested_drive_3() {
    survives(r##"$f = new Fiber(function () { $a = [3, 1, 2]; try { usort($a, function ($x, $y) { Fiber::suspend("cmp"); return $x <=> $y; }); } catch (Throwable $e) { echo get_class($e), "\n"; } }); $f->start(); echo "end\n";"##);
}

#[test]
fn p92_fiber_error_7() {
    check(r##"class S { function __toString() { return Fiber::suspend("ts"); } } $f = new Fiber(function () { echo "got: " . new S, "\n"; }); var_dump($f->start()); $f->resume("back"); echo "end\n"; echo "Done\n";"##, r##"string(2) "ts"
got: back
end
Done"##);
}
