//! S-195, lot 5: "Illegal class name" — a class reference that is a non-string constant is a compile-time Fatal.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot5ic_ic_a() {
    check(r##"echo 1; (-0)::$prop;"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_b() {
    check(r##"echo 1; []::X::X;"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_c() {
    check(r##"echo 1; (1.5)::f();"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_d() {
    check(r##"echo 1; (null)::X;"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_e() {
    check(r##"echo 1; new (1);"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_f() {
    check(r##"echo 1; try { ("a")::f(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"1Class "a" not found"##, 0);
}

#[test]
fn lot5ic_ic_g() {
    check(r##"echo 1; $x = 1; try { $x::f(); } catch (Error $e) { echo $e->getMessage(); } try { new ($x); } catch (Error $e) { echo $e->getMessage(); }"##, r##"1Class name must be a valid object or a stringClass name must be a valid object or a string"##, 0);
}

#[test]
fn lot5ic_ic_h() {
    check(r##"echo 1; (true)::$p; "##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_i() {
    check(r##"echo 1; (+2)::C;"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_j() {
    check(r##"echo 1; function f() { return (0)::X; }"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_l() {
    check(r##"echo 1; var_dump((array())::X);"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot5ic_ic_o() {
    check(r##"echo 1; var_dump((1)::class);"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
