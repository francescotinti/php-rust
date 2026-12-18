//! S-195, lot 9: an uncaught throwable of the exact class ParseError / CompileError renders as the plain diagnostic.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot9pe_pe_a() {
    check(r##"echo "a\n"; throw new ParseError("boo");"##, r##"a

Parse error: boo in Command line code on line 1"##, 255);
}

#[test]
fn lot9pe_pe_b() {
    check(r##"echo "a\n"; throw new CompileError("boo");"##, r##"a

Fatal error: boo in Command line code on line 1"##, 255);
}

#[test]
fn lot9pe_pe_c() {
    check(r##"class P extends ParseError {} function f() { throw new P("sub"); } f();"##, r##"Fatal error: Uncaught P: sub in Command line code:1
Stack trace:
#0 Command line code(1): f()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot9pe_pe_d() {
    check(r##"try { throw new ParseError("caught"); } catch (ParseError $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } throw new ParseError("with prev", 0, new Exception("p"));"##, r##"ParseError:caught

Parse error: with prev in Command line code on line 1"##, 255);
}
