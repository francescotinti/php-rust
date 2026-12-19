//! S-195, lot 16: a TypeError names a bool by its value (true/false given)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn bgv_a() {
    check(r##"declare(strict_types=1); function i(int $x){} function s(string $x){} function r(): int { return true; } foreach ([fn()=>i(true), fn()=>s(false), fn()=>r()] as $f) { try { $f(); } catch (TypeError $e) { echo preg_replace('/, called.*/', '', $e->getMessage()),"\n"; } }"##, r##"i(): Argument #1 ($x) must be of type int, true given
s(): Argument #1 ($x) must be of type string, false given
r(): Return value must be of type int, true returned"##, 0);
}

#[test]
fn bgv_b() {
    check(r##"function a(array $x){} function o(object $x){} function c(callable $x){} function it(iterable $x){} function k(stdClass $x){} function u(int|array $x){} function r(): array { return true; } foreach ([fn()=>a(true), fn()=>o(false), fn()=>c(true), fn()=>it(false), fn()=>k(true), fn()=>u([] === [] ? new stdClass : 1), fn()=>r()] as $f) { try { $f(); } catch (TypeError $e) { echo preg_replace('/, called.*/', '', $e->getMessage()),"\n"; } }"##, r##"a(): Argument #1 ($x) must be of type array, true given
o(): Argument #1 ($x) must be of type object, false given
c(): Argument #1 ($x) must be of type callable, true given
it(): Argument #1 ($x) must be of type Traversable|array, false given
k(): Argument #1 ($x) must be of type stdClass, true given
u(): Argument #1 ($x) must be of type array|int, stdClass given
r(): Return value must be of type array, true returned"##, 0);
}
