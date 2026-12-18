//! S-195, lot 11: a namespaced call_user_func() shows its unqualified name in traces.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn cu_a() {
    check(r##"namespace Foo; function c(){ debug_print_backtrace(); var_dump(debug_backtrace()[1]['function']); } call_user_func('Foo\\c'); \call_user_func('Foo\\c'); call_user_func_array('Foo\\c', []);"##, r##"#0 [internal function]: Foo\c()
#1 Command line code(1): call_user_func('Foo\\c')
string(14) "call_user_func"
#0 Command line code(1): Foo\c()

Warning: Undefined array key 1 in Command line code on line 1

Warning: Trying to access array offset on null in Command line code on line 1
NULL
#0 [internal function]: Foo\c()
#1 Command line code(1): call_user_func_array('Foo\\c', Array)
string(20) "call_user_func_array""##, 0);
}

#[test]
fn cu_b() {
    check(r##"namespace Foo; function c(){ throw new \Exception('x'); } try { call_user_func('Foo\\c'); } catch (\Exception $e) { echo $e->getTraceAsString(), "\n"; } function d($a){ debug_print_backtrace(); } array_map('Foo\\d', [1]);"##, r##"#0 [internal function]: Foo\c()
#1 Command line code(1): call_user_func('Foo\\c')
#2 {main}
#0 [internal function]: Foo\d(1)
#1 Command line code(1): array_map('Foo\\d', Array)"##, 0);
}
