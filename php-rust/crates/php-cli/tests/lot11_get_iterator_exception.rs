//! S-195, lot 11: a getIterator() that returns a non-Traversable throws a plain \Exception.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn gi_a() {
    check(r##"class AI implements IteratorAggregate { #[ReturnTypeWillChange] function getIterator(){ return [1]; } } try { foreach (new AI as $v) {} } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), " ", $e->getLine(), "\n"; }"##, r##"Exception: Objects returned by AI::getIterator() must be traversable or implement interface Iterator 1"##, 0);
}

#[test]
fn gi_b() {
    check(r##"class AI implements IteratorAggregate { #[ReturnTypeWillChange] function getIterator(){ return new stdClass; } } foreach (new AI as $v) {} echo "no\n";"##, r##"Fatal error: Uncaught Exception: Objects returned by AI::getIterator() must be traversable or implement interface Iterator in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn gi_c() {
    check(r##"class AI implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([1,2]); } } foreach (new AI as $v) { echo $v; } echo "\n"; try { serialize(new class {}); } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"12
Exception: Serialization of 'class@anonymous' is not allowed"##, 0);
}
