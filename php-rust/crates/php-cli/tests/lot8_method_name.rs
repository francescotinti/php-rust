//! S-195, lot 8: a literal non-string method name is the compile-time Fatal "Method name must be a string".
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot8mn_mn_a() {
    check(r##"echo "pre\n"; class C { function __call($n, $a) { echo "c\n"; } } $c = new C; $c->{0}();"##, r##"Fatal error: Method name must be a string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot8mn_mn_b() {
    check(r##"echo "pre\n"; class C { static function __callStatic($n, $a) { echo "c\n"; } } C::{1.0}();"##, r##"Fatal error: Method name must be a string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot8mn_mn_c() {
    check(r##"echo "pre\n"; class C { function __call($n, $a) { echo "c $n\n"; } } $c = new C; $c->{"0"}(); $c->{"a"."b"}(); $c?->{null}();"##, r##"Fatal error: Method name must be a string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
