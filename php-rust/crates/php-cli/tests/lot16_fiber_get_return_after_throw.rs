//! S-195, lot 16: Fiber::getReturn() after the fiber threw
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn frt_a() {
    check(r##"$f = new Fiber(function(){ throw new Exception("boom"); }); try { $f->start(); } catch (Exception $e) { echo "caught "; } try { var_dump($f->getReturn()); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } $f2 = new Fiber(function(){ Fiber::suspend(1); return 5; }); try { var_dump($f2->getReturn()); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } $f2->start(); try { var_dump($f2->getReturn()); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } $f2->resume(); var_dump($f2->getReturn(), $f->isTerminated());"##, r##"caught FiberError: Cannot get fiber return value: The fiber threw an exception FiberError: Cannot get fiber return value: The fiber has not been started FiberError: Cannot get fiber return value: The fiber has not returned int(5)
bool(true)"##, 0);
}
