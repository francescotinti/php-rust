//! S-195, cure 92b — `throw` of what is not a Throwable is an Error: "Can only throw objects" for a non-object,
//! "Cannot throw objects that do not implement Throwable" for any other object (released before the Error travels).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c92b_throw_value_0() {
    check(r##"class D {} throw new D;"##, r##"
Fatal error: Uncaught Error: Cannot throw objects that do not implement Throwable in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c92b_throw_value_1() {
    check(r##"class D {} try { throw new D; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"Error:Cannot throw objects that do not implement Throwable"##, 0);
}

#[test]
fn c92b_throw_value_2() {
    check(r##"try { throw 1; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"Error:Can only throw objects"##, 0);
}

#[test]
fn c92b_throw_value_3() {
    check(r##"try { throw "s"; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"Error:Can only throw objects"##, 0);
}

#[test]
fn c92b_throw_value_4() {
    check(r##"try { throw null; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"Error:Can only throw objects"##, 0);
}

#[test]
fn c92b_throw_value_5() {
    check(r##"try { throw [1]; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"Error:Can only throw objects"##, 0);
}

#[test]
fn c92b_throw_value_6() {
    check(r##"class D { function __destruct() { echo "dtor\n"; } } try { throw new D; } catch (Error $e) { echo "caught\n"; } echo "end\n";"##, r##"dtor
caught
end"##, 0);
}

#[test]
fn c92b_throw_value_7() {
    check(r##"class D {} try { try { throw new Exception("a"); } finally { throw new D; } } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "<-", get_class($e->getPrevious()), "\n"; }"##, r##"Error:Cannot throw objects that do not implement Throwable<-Exception"##, 0);
}

#[test]
fn c92b_throw_value_8() {
    check(r##"class D {} function f() { throw new D; } try { f(); } catch (Error $e) { echo $e->getLine(), "|", $e->getTraceAsString(), "\n"; }"##, r##"1|#0 Command line code(1): f()
#1 {main}"##, 0);
}

#[test]
fn c92b_throw_value_9() {
    check(r##"$f = fn() => throw new stdClass; try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Cannot throw objects that do not implement Throwable"##, 0);
}

#[test]
fn c92b_throw_value_10() {
    check(r##"function g() { yield 1; } $g = g(); $g->current(); try { $g->throw(new stdClass); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"TypeError:Generator::throw(): Argument #1 ($exception) must be of type Throwable, stdClass given"##, 0);
}
