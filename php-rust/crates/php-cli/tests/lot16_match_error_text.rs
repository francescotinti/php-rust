//! S-195, lot 16: UnhandledMatchError prints an enum case and escapes a string
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn mtx_a() {
    check(r##"enum Foo { case Bar; } try { echo match(Foo::Bar) { 9 => 1 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(),"\n"; }"##, r##"Unhandled match case Foo::Bar"##, 0);
}

#[test]
fn mtx_b() {
    check(r##"foreach (["a\nb'c\\d", "x\0y", "0123456789abcdefgh"] as $v) { try { echo match($v) { 9 => 1 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(),"\n"; } }"##, r##"Unhandled match case 'a\nb'c\\d'
Unhandled match case 'x\x00y'
Unhandled match case '0123456789abcde...'"##, 0);
}
