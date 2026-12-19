//! S-195, lot 16: debug_print_backtrace() cuts an anonymous class name at its NUL
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn dpb_a() {
    check(r##"$o = new class { function m(){ debug_print_backtrace(); } static function s(){ debug_print_backtrace(); } }; $o->m(); $o::s();"##, r##"#0 Command line code(1): class@anonymous->m()
#0 Command line code(1): class@anonymous::s()"##, 0);
}
