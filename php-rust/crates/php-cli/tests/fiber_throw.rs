//! S-195 p.94 — `Fiber::throw()`: the exception is raised at the `Fiber::suspend()` the fiber is parked on,
//! whether it parked at its own depth or under native frames. Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p94_fiber_throw_0() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(1); } catch (Exception $e) { echo "caught ", $e->getMessage(), "\n"; return "r"; } }); $f->start(); $f->throw(new Exception("x")); var_dump($f->isTerminated(), $f->getReturn());"##, r##"caught x
bool(true)
string(1) "r""##, 0);
}

#[test]
fn p94_fiber_throw_1() {
    check(r##"$f = new Fiber(function () { Fiber::suspend(1); echo "not here\n"; }); $f->start(); try { $f->throw(new RuntimeException("out")); } catch (RuntimeException $e) { echo "main: ", $e->getMessage(), "\n"; } var_dump($f->isTerminated());"##, r##"main: out
bool(true)"##, 0);
}

#[test]
fn p94_fiber_throw_2() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(1); } finally { echo "finally\n"; } }); $f->start(); try { $f->throw(new LogicException("l")); } catch (LogicException $e) { echo "main\n"; }"##, r##"finally
main"##, 0);
}

#[test]
fn p94_fiber_throw_3() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(1); } catch (Exception $e) { echo "c1\n"; } $v = Fiber::suspend(2); echo "v=$v\n"; return 9; }); echo $f->start(), "\n"; echo $f->throw(new Exception("a")), "\n"; $f->resume("ok"); echo $f->getReturn(), "\n";"##, r##"1
c1
2
v=ok
9"##, 0);
}

#[test]
fn p94_fiber_throw_4() {
    check(r##"$f = new Fiber(function () { try { array_map(function ($x) { Fiber::suspend($x); echo "no\n"; }, [1, 2]); } catch (Exception $e) { echo "caught in fiber: ", $e->getMessage(), "\n"; } return "done"; }); $f->start(); $f->throw(new Exception("deep")); echo $f->getReturn(), "\n";"##, r##"caught in fiber: deep
done"##, 0);
}

#[test]
fn p94_fiber_throw_5() {
    check(r##"$f = new Fiber(function () { foreach ((function () { try { yield Fiber::suspend(1); } catch (Exception $e) { echo "gen caught\n"; yield 7; } })() as $v) { echo "v=$v\n"; } }); $f->start(); $f->throw(new Exception("g")); var_dump($f->isTerminated());"##, r##"gen caught
v=7
bool(true)"##, 0);
}

#[test]
fn p94_fiber_throw_6() {
    check(r##"$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend($x); }, [1]); }); $f->start(); try { $f->throw(new DomainException("through")); } catch (DomainException $e) { echo "main: ", $e->getMessage(), "\n"; } var_dump($f->isTerminated());"##, r##"main: through
bool(true)"##, 0);
}

#[test]
fn p94_fiber_throw_7() {
    check(r##"$f = new Fiber(function () {}); try { $f->throw(new Exception("x")); } catch (FiberError $e) { echo $e->getMessage(), "\n"; }"##, r##"Cannot resume a fiber that is not suspended"##, 0);
}

#[test]
fn p94_fiber_throw_8() {
    check(r##"$f = new Fiber(function () { Fiber::suspend(); }); $f->start(); try { $f->throw(1); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { $f->throw(); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; } var_dump($f->isSuspended());"##, r##"Fiber::throw(): Argument #1 ($exception) must be of type Throwable, int given
Fiber::throw() expects exactly 1 argument, 0 given
bool(true)"##, 0);
}

#[test]
fn p94_fiber_throw_9() {
    check(r##"$f = new Fiber(function () { return 1; }); $f->start(); try { $f->throw(new Exception("x")); } catch (FiberError $e) { echo $e->getMessage(), "\n"; }"##, r##"Cannot resume a fiber that is not suspended"##, 0);
}

#[test]
fn p94_fiber_throw_10() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(1); } catch (Exception $e) { echo get_class($e->getPrevious() ?? $e), " line ", $e->getLine(), "\n"; throw new RuntimeException("second", 0, $e); } }); $f->start(); try { $f->throw(new Exception("first")); } catch (RuntimeException $e) { echo $e->getMessage(), " <- ", $e->getPrevious()->getMessage(), "\n"; }"##, r##"Exception line 1
second <- first"##, 0);
}

#[test]
fn p94_fiber_throw_11() {
    check(r##"$f = new Fiber(function () { $x = @Fiber::suspend(1); }); $f->start(); try { $f->throw(new Error("e")); } catch (Error $e) { echo "err ", $e->getMessage(), "\n"; } echo $undefined ?? "warn-state-ok", "\n"; echo @$u2, "after\n";"##, r##"err e
warn-state-ok
after"##, 0);
}
