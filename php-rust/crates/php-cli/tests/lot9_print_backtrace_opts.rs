//! S-195, lot 9: debug_print_backtrace() honours $options and $limit.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot9db_db_a() {
    check(r##"function c($x) { debug_print_backtrace(0, 1); echo "--\n"; debug_print_backtrace(0, 0); echo "--\n"; debug_print_backtrace(limit: 1); echo "--\n"; debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1); } function b() { c(1); } b();"##, r##"#0 Command line code(1): c(1)
--
#0 Command line code(1): c(1)
#1 Command line code(1): b()
--
#0 Command line code(1): c(1)
--
#0 Command line code(1): c()"##, 0);
}

#[test]
fn lot9db_db_b() {
    check(r##"class A { function m($x) { debug_print_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT | DEBUG_BACKTRACE_IGNORE_ARGS); echo "--\n"; debug_print_backtrace(0, -1); echo "--\n"; debug_print_backtrace(); echo "--\n"; debug_print_backtrace(0, 2); } } function g($o) { $o->m("q"); } function h() { g(new A); } h();"##, r##"#0 Command line code(1): A->m()
#1 Command line code(1): g()
#2 Command line code(1): h()
--
--
#0 Command line code(1): A->m('q')
#1 Command line code(1): g(Object(A))
#2 Command line code(1): h()
--
#0 Command line code(1): A->m('q')
#1 Command line code(1): g(Object(A))"##, 0);
}
