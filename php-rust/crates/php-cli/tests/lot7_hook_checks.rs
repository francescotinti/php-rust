//! S-195, lot 7: compile-time Fatals of hooked properties — readonly, #[\NoDiscard] on a hook.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot7hk_hk_a() {
    check(r##"echo 1; class T { public readonly int $prop { get => 1; } }"##, r##"Fatal error: Hooked properties cannot be readonly in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot7hk_hk_b() {
    check(r##"echo 1; class C { public string $t { #[\NoDiscard] set(string $v) { $this->t = $v; } } }"##, r##"Fatal error: #[\NoDiscard] is not supported for property hooks in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot7hk_hk_c() {
    check(r##"echo 1; class C { public string $t { #[\NoDiscard] get => "a"; } }"##, r##"Fatal error: #[\NoDiscard] is not supported for property hooks in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot7hk_hk_d() {
    check(r##"echo 1; class C { public int $p { get => 1; } public string $t { #[\Other] get => "a"; set { $this->t = $value; } } } $c = new C; echo $c->p, $c->t;"##, r##"11a"##, 0);
}

#[test]
fn lot7hk_hk_e() {
    check(r##"echo 1; abstract class C { abstract public readonly int $p { get; } }"##, r##"Fatal error: Hooked properties cannot be readonly in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot7hk_hk_f() {
    check(r##"echo 1; class C { public string $t { #[\DelayedTargetValidation] #[\NoDiscard] get => "a"; } } $c = new C; echo $c->t;"##, r##"1a"##, 0);
}
