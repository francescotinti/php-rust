//! S-195, lot 17: ReflectionParameter::isCallable() and isArray() are deprecated
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn rpd_a() {
    check(r##"function f(callable $c, array $a, $n) {} $p = (new ReflectionFunction("f"))->getParameters(); var_dump($p[0]->isCallable(), $p[1]->isArray(), $p[2]->isArray());"##, r##"Deprecated: Method ReflectionParameter::isCallable() is deprecated since 8.0, use ReflectionParameter::getType() instead in Command line code on line 1

Deprecated: Method ReflectionParameter::isArray() is deprecated since 8.0, use ReflectionParameter::getType() instead in Command line code on line 1

Deprecated: Method ReflectionParameter::isArray() is deprecated since 8.0, use ReflectionParameter::getType() instead in Command line code on line 1
bool(true)
bool(true)
bool(false)"##, 0);
}
