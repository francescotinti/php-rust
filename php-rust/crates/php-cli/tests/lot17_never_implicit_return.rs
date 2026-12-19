//! S-195, lot 17: a never function that runs off its end throws
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn nir_a() {
    check(r##"function f(int $x): never { if ($x) { throw new Exception("t"); } } foreach ([1, 0] as $x) { try { f($x); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Exception: t
TypeError: f(): never-returning function must not implicitly return"##, 0);
}

#[test]
fn nir_b() {
    check(r##"class K { function m(): never { } static function s(): never { echo "s\n"; } } try { (new K)->m(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { K::s(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"TypeError: K::m(): never-returning method must not implicitly return
s
TypeError: K::s(): never-returning method must not implicitly return"##, 0);
}

#[test]
fn nir_c() {
    check(r##"$c = function (): never { }; try { $c(); } catch (TypeError $e) { echo "TypeError\n"; } function g(): never { exit("bye\n"); } g();"##, r##"TypeError
bye"##, 0);
}
