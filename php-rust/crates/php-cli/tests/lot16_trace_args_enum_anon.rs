//! S-195, lot 16: a trace prints an enum case as Foo::Bar and an anonymous class without its NUL suffix
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn trc_a() {
    check(r##"enum Foo { case Bar; } enum B:int { case X=1; } function f(...$a){ echo (new Exception)->getTraceAsString(),"\n"; } f(Foo::Bar, B::X, new stdClass);"##, r##"#0 Command line code(1): f(Foo::Bar, B::X, Object(stdClass))
#1 {main}"##, 0);
}

#[test]
fn trc_b() {
    check(r##"function f(...$a){ echo strlen((new Exception)->getTraceAsString()), "\n"; debug_print_backtrace(); } f(new class {});"##, r##"61
#0 Command line code(1): f(Object(class@anonymous))"##, 0);
}
