//! S-195, lot 7: an unhandled trigger_error(E_USER_ERROR) is a fatal: no catch, no finally.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot7ue_ue_a() {
    check(r##"function g() { try { trigger_error("boom", E_USER_ERROR); } catch (Error $e) { echo "caught\n"; } finally { echo "finally\n"; } } register_shutdown_function(function () { echo "shutdown\n"; var_dump(error_get_last()["message"] ?? null); }); g(); echo "end\n";"##, r##"Deprecated: Passing E_USER_ERROR to trigger_error() is deprecated since 8.4, throw an exception or call exit with a string message instead in Command line code on line 1

Fatal error: boom in Command line code on line 1
Stack trace:
#0 Command line code(1): trigger_error('boom', 256)
#1 Command line code(1): g()
#2 {main}
shutdown
string(4) "boom""##, 255);
}

#[test]
fn lot7ue_ue_b() {
    check(r##"echo "a\n"; @trigger_error("quiet", E_USER_ERROR); echo "end\n";"##, r##"a

Fatal error: quiet in Command line code on line 1
Stack trace:
#0 Command line code(1): trigger_error('quiet', 256)
#1 {main}"##, 255);
}

#[test]
fn lot7ue_ue_c() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); trigger_error("handled", E_USER_ERROR); echo "end\n";"##, r##"[8192] Passing E_USER_ERROR to trigger_error() is deprecated since 8.4, throw an exception or call exit with a string message instead
[256] handled
end"##, 0);
}

#[test]
fn lot7ue_ue_d() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return false; }); trigger_error("unhandled", E_USER_ERROR); echo "end\n";"##, r##"[8192] Passing E_USER_ERROR to trigger_error() is deprecated since 8.4, throw an exception or call exit with a string message instead

Deprecated: Passing E_USER_ERROR to trigger_error() is deprecated since 8.4, throw an exception or call exit with a string message instead in Command line code on line 1
[256] unhandled

Fatal error: unhandled in Command line code on line 1
Stack trace:
#0 Command line code(1): trigger_error('unhandled', 256)
#1 {main}"##, 255);
}

#[test]
fn lot7ue_ue_e() {
    check(r##"function gen() { yield 1; trigger_error("in gen", E_USER_ERROR); yield 2; } foreach (gen() as $v) { echo $v, "\n"; } echo "end\n";"##, r##"1

Deprecated: Passing E_USER_ERROR to trigger_error() is deprecated since 8.4, throw an exception or call exit with a string message instead in Command line code on line 1

Fatal error: in gen in Command line code on line 1
Stack trace:
#0 Command line code(1): trigger_error('in gen', 256)
#1 Command line code(1): gen()
#2 {main}"##, 255);
}

#[test]
fn lot7ue_ue_f() {
    check(r##"$f = new Fiber(function () { trigger_error("in fiber", E_USER_ERROR); }); try { $f->start(); } catch (Throwable $e) { echo "caught\n"; } echo "end\n";"##, r##"Deprecated: Passing E_USER_ERROR to trigger_error() is deprecated since 8.4, throw an exception or call exit with a string message instead in Command line code on line 1

Fatal error: in fiber in Command line code on line 1
Stack trace:
#0 Command line code(1): trigger_error('in fiber', 256)
#1 [internal function]: {closure:Command line code:1}()
#2 Command line code(1): Fiber->start()
#3 {main}"##, 255);
}

#[test]
fn lot7ue_ue_i() {
    check(r##"ini_set("display_errors", "0"); set_exception_handler(function ($e) { echo "exh\n"; }); trigger_error("x", E_USER_ERROR); echo "end\n";"##, r##""##, 255);
}
