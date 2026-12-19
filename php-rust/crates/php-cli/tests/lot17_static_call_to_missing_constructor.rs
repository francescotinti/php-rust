//! S-195, lot 17: a literal C::__construct() on a class without a constructor throws "Cannot call constructor"
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn scc_a() {
    check(r##"class A { static function __callStatic($n, $a) { echo "cs:$n\n"; } function t() { A::__construct(); } } try { A::__construct(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { (new A)->t(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $m = "__construct"; A::$m(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Cannot call constructor
Error: Cannot call constructor
cs:__construct"##, 0);
}

#[test]
fn scc_b() {
    check(r##"class A {} class B extends A { function __construct() { echo "ctor\n"; } function u() { parent::__construct(); } } try { (new B)->u(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { stdClass::__construct(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ctor
Error: Cannot call constructor
Error: Cannot call constructor"##, 0);
}
