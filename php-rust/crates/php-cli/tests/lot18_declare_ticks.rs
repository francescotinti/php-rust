//! S-195, lot 18: declare(ticks=N) runs the functions of register_tick_function() after the statements
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18tck_a() {
    check(r##"declare(ticks=1); register_tick_function(function ($x) { echo "t$x\n"; }, 7); $a = 1; function q() { $b = 2; } q(); if ($a) { echo "in\n"; } echo 1, 2, "\n"; class K { function m() { echo "m\n"; } } (new K)->m(); switch (1) { case 1: echo "s\n"; break; } try { throw new Exception("e"); } catch (Exception $e) { echo "c\n"; } for ($i = 0; $i < 2; $i++) { echo $i; } echo "end\n";"##, r##"t7
t7
t7
t7
in
t7
1t7
2t7

t7
m
t7
t7
s
t7
c
t7
0t7
1t7
t7
end
t7"##, 0);
}

#[test]
fn lot18tck_b() {
    check(r##"function f() { echo "f\n"; } register_tick_function("f"); register_tick_function(fn() => print("T\n")); declare(ticks=2) { echo "a\n"; echo "b\n"; echo "c\n"; echo "d\n"; } unregister_tick_function("f"); declare(ticks=1) { $u; echo "x\n"; } echo "out\n";"##, r##"a
b
f
T
c
d
f
T
T
x
T
out"##, 0);
}

#[test]
fn lot18tck_c() {
    check(r##"foreach (["nofn", 5] as $bad) { foreach (["register_tick_function", "unregister_tick_function"] as $fn) { try { $fn($bad); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } } try { register_tick_function(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"TypeError: register_tick_function(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
TypeError: unregister_tick_function(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
TypeError: register_tick_function(): Argument #1 ($callback) must be a valid callback, no array or string given
TypeError: unregister_tick_function(): Argument #1 ($callback) must be a valid callback, no array or string given
ArgumentCountError: register_tick_function() expects at least 1 argument, 0 given"##, 0);
}
