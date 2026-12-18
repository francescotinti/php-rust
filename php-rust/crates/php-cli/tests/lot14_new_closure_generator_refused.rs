//! S-195, lot 14: `new Closure` and `new Generator` are refused with Zend's messages.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn nw_a() {
    check(r##"foreach (["Closure", "\\Closure", "closure", "Generator", "Nope"] as $c) { try { new $c; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } try { new Closure(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { new Generator; } catch (Error $e) { echo $e->getMessage(), "\n"; } try { new \Closure(1, 2); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Error: Instantiation of class Closure is not allowed
Error: Instantiation of class Closure is not allowed
Error: Instantiation of class Closure is not allowed
Error: The "Generator" class is reserved for internal use and cannot be manually instantiated
Error: Class "Nope" not found
Instantiation of class Closure is not allowed
The "Generator" class is reserved for internal use and cannot be manually instantiated
Instantiation of class Closure is not allowed"##, 0);
}
