//! S-195, lot 16: getReturn() and yield from refuse a generator that ended by an exception
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn grt_a() {
    check(r##"function g(){ yield 1; throw new Exception("x"); return 2; } $g = g(); try { foreach ($g as $v); } catch (Exception $e) { echo "caught\n"; } try { var_dump($g->getReturn()); } catch (Exception $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }"##, r##"caught
Exception: Cannot get return value of a generator that hasn't returned"##, 0);
}

#[test]
fn grt_b() {
    check(r##"function w(){ try { yield 1; } finally { echo "fin\n"; } return 9; } $w=w(); $w->current(); try { $w->throw(new Exception("t")); } catch (Exception $e) { echo "c2\n"; } try { var_dump($w->getReturn()); } catch (Exception $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }"##, r##"fin
c2
Exception: Cannot get return value of a generator that hasn't returned"##, 0);
}

#[test]
fn grt_c() {
    check(r##"function g(){ yield 1; throw new Exception("x"); } $g = g(); try { foreach ($g as $v); } catch (Exception $e) { echo "caught\n"; } function o($g){ yield 0; yield from $g; } try { foreach (o($g) as $v) { echo $v, "\n"; } } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }"##, r##"caught
0
Error: Generator passed to yield from was aborted without proper return and is unable to continue"##, 0);
}

#[test]
fn grt_d() {
    check(r##"$g = (function(){ yield 1; return $zz; })(); $g->current(); set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $g->next(); } catch (ErrorException $e) { echo "caught:", $e->getMessage(), "\n"; } restore_error_handler(); var_dump($g->valid(), $g->getReturn());"##, r##"caught:Undefined variable $zz
bool(false)
NULL"##, 0);
}
