//! S-195, lot 18: forward_static_call() hands the called class on to the callback
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18fsc_a() {
    check(r##"class A { static function t($x = 0) { return "A::t " . static::class . " $x"; } static function v() { return forward_static_call("O::t"); } } class O { static function t() { return "O::t " . static::class; } } class B extends A { static function t($x = 0) { return "B::t"; } static function u() { return forward_static_call(["A", "t"], 1) . "|" . forward_static_call_array("A::t", [2]) . "|" . forward_static_call(fn() => static::class) . "|" . forward_static_call("strtoupper", "x") . "|" . call_user_func(["A", "t"], 3); } } echo B::u(), "\n", B::v(), "\n", A::v(), "\n";"##, r##"A::t B 1|A::t B 2|B|X|A::t A 3
O::t O
O::t O"##, 0);
}

#[test]
fn lot18fsc_b() {
    check(r##"try { forward_static_call("strlen", "a"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(forward_static_call_array("strlen", ["ab"])); class C { static function m() { try { forward_static_call("nofn"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } } C::m();"##, r##"Error: Cannot call forward_static_call() when no class scope is active
int(2)
TypeError: forward_static_call(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name"##, 0);
}
