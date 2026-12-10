//! S-195 p.95 — a fiber that dies suspended is force-closed: resumed one last time with an exit no `catch` takes, so
//! its `finally` blocks run (Zend's zend_fiber_object_destroy). Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p95_fiber_close_0() {
    check(r##"$f = new Fiber(function () { try { echo "fiber\n"; Fiber::suspend(); echo "no\n"; } finally { echo "finally\n"; } echo "no2\n"; }); $f->start(); unset($f); echo "done\n";"##, r##"fiber
finally
done"##, 0);
}

#[test]
fn p95_fiber_close_1() {
    check(r##"$f = new Fiber(function () { try { try { Fiber::suspend(); } catch (Throwable $e) { echo "caught!\n"; } } catch (Exception $e) { echo "caught2!\n"; } finally { echo "inner\n"; } echo "unreached\n"; }); $f->start(); $f = null; echo "done\n";"##, r##"inner
done"##, 0);
}

#[test]
fn p95_fiber_close_2() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(1); } finally { echo "finally\n"; } }); $f->start(); echo "end\n";"##, r##"end
finally"##, 0);
}

#[test]
fn p95_fiber_close_3() {
    check(r##"$f = new Fiber(function () { try { array_map(fn($x) => Fiber::suspend($x), [1]); } finally { echo "finally\n"; } }); echo $f->start(), "\n"; echo "end\n";"##, r##"1
end
finally"##, 0);
}

#[test]
fn p95_fiber_close_4() {
    check(r##"function g() { try { yield Fiber::suspend(1); } finally { echo "gen finally\n"; } } $f = new Fiber(function () { try { foreach (g() as $v) {} } finally { echo "fiber finally\n"; } }); $f->start(); unset($f); echo "done\n";"##, r##"gen finally
fiber finally
done"##, 0);
}

#[test]
fn p95_fiber_close_5() {
    check(r##"try { (function () { $f = new Fiber(function () { try { Fiber::suspend(); } finally { Fiber::suspend(); } }); $f->start(); })(); } catch (FiberError $e) { echo $e->getMessage(), "\n"; } echo "done\n";"##, r##"Cannot suspend in a force-closed fiber
done"##, 0);
}

#[test]
fn p95_fiber_close_6() {
    check(r##"try { (function () { $f = new Fiber(function () { try { Fiber::suspend(); } finally { throw new Exception("from finally"); } }); $f->start(); })(); } catch (Exception $e) { echo $e->getMessage(), " prev=", var_export($e->getPrevious(), true), "\n"; } echo "done\n";"##, r##"from finally prev=NULL
done"##, 0);
}

#[test]
fn p95_fiber_close_7() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(); } finally { return "swallowed"; } }); $f->start(); unset($f); echo "done\n";"##, r##"done"##, 0);
}

#[test]
fn p95_fiber_close_8() {
    check(r##"class D { function __destruct() { echo "D gone\n"; } } $f = new Fiber(function () { $d = new D; try { Fiber::suspend(); } finally { echo "finally\n"; } }); $f->start(); echo "before\n"; unset($f); echo "after\n";"##, r##"before
finally
D gone
after"##, 0);
}

#[test]
fn p95_fiber_close_9() {
    check(r##"$f = new Fiber(function () { Fiber::suspend(); echo "never\n"; }); $f->start(); unset($f); echo "plain\n"; $g = new Fiber(function () { return 1; }); $g->start(); unset($g); $h = new Fiber(function () {}); unset($h); echo "ok\n";"##, r##"plain
ok"##, 0);
}

#[test]
fn p95_fiber_close_10() {
    check(r##"register_shutdown_function(function () { echo "shutdown\n"; }); $f = new Fiber(function () { try { Fiber::suspend(); } finally { echo "finally\n"; } }); $f->start(); echo "end\n";"##, r##"end
shutdown
finally"##, 0);
}

#[test]
fn p95_fiber_close_11() {
    check(r##"function run() { $fs = []; for ($i = 0; $i < 3; $i++) { $fs[$i] = new Fiber(function () use ($i) { try { Fiber::suspend(); } finally { echo "f$i\n"; } }); $fs[$i]->start(); } $one = $fs[1]; unset($fs[1]); echo "held\n"; $one = null; echo "mid\n"; $fs = null; echo "done\n"; } run();"##, r##"held
f1
mid
f0
f2
done"##, 0);
}

#[test]
fn p95_fiber_close_12() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(); } finally { echo Fiber::getCurrent() === null ? "null" : "cur", "\n"; } }); $f->start(); function drop(&$f) { $f = null; } drop($f); echo "done\n";"##, r##"cur
done"##, 0);
}

#[test]
fn p95_fiber_close_13() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(); } catch (Throwable $e) { echo "no\n"; } finally { echo "fin\n"; } }); $f->start(); $f = 1; echo "done\n"; exit(3);"##, r##"fin
done"##, 3);
}
