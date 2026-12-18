//! S-195, lot 8: newInstance() validates the #[Attribute(flags)] argument of the attribute class.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot8fl_fl_a() {
    check(r##"#[Attribute("1")] class B1 {} #[B1] class T1 {} try { (new ReflectionClass("T1"))->getAttributes()[0]->newInstance(); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Attribute::__construct(): Argument #1 ($flags) must be of type int, string given"##, 0);
}

#[test]
fn lot8fl_fl_b() {
    check(r##"#[Attribute(1.5)] class A1 {} #[Attribute(true)] class A2 {} #[Attribute(null)] class A3 {} #[Attribute(-1)] class A4 {} #[Attribute(256)] class A5 {} #[Attribute(255)] class A6 {} #[Attribute(flags: 1)] class A7 {} #[Attribute(0)] class A8 {} #[Attribute(Foo::BAR)] class A9 {} #[Attribute] class A10 {} #[Attribute(Attribute::TARGET_CLASS|Attribute::IS_REPEATABLE)] class A11 {} #[A1,A2,A3,A4,A5,A6,A7,A8,A9,A10,A11,A11] class T {} foreach ((new ReflectionClass("T"))->getAttributes() as $a) { try { $a->newInstance(); echo $a->getName(), " ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Error: Attribute::__construct(): Argument #1 ($flags) must be of type int, float given
Error: Attribute::__construct(): Argument #1 ($flags) must be of type int, true given
Error: Attribute::__construct(): Argument #1 ($flags) must be of type int, null given
Error: Invalid attribute flags specified
Error: Invalid attribute flags specified
A6 ok
A7 ok
Error: Attribute "A8" cannot target class (allowed targets: )
Error: Class "Foo" not found
A10 ok
A11 ok
A11 ok"##, 0);
}

#[test]
fn lot8fl_fl_c() {
    check(r##"#[Attribute(not_flags: Attribute::TARGET_CLASS)] class MyAttribute {} #[MyAttribute] function test() {} try { (new ReflectionFunction("test"))->getAttributes()[0]->newInstance(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Attribute "MyAttribute" cannot target function (allowed targets: class)"##, 0);
}
