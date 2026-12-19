//! S-195, lot 17: $v(...) on a value that is not callable uses the texts of a dynamic call
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn fcv_a() {
    check(r##"foreach ([1, 1.5, true, null, [1], [1, 2], [1, 2, 3], [], new stdClass] as $i => $v) { try { $c = $v(...); echo "$i ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Error: Value of type int is not callable
Error: Value of type float is not callable
Error: Value of type bool is not callable
Error: Value of type null is not callable
Error: Array callback must have exactly two elements
Error: First array member is not a valid class name or object
Error: Array callback must have exactly two elements
Error: Array callback must have exactly two elements
Error: Object of type stdClass is not callable"##, 0);
}

#[test]
fn fcv_b() {
    check(r##"class A { function m() {} } foreach ([["Nope", "x"], "Nope::m", [new A, 5], ["A", "m2"], [new A, "m"]] as $i => $v) { try { $c = $v(...); echo "$i ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Error: Class "Nope" not found
Error: Class "Nope" not found
Error: Second array member is not a valid method
Error: Call to undefined method A::m2()
4 ok"##, 0);
}

#[test]
fn fcv_c() {
    check(r##"foreach ([1, [1], new stdClass] as $i => $v) { try { Closure::fromCallable($v); echo "$i ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: no array or string given"##, 0);
}
