//! S-195, lot 8: attributes written on an arrow function are kept (Reflection sees them).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot8af_af_a() {
    check(r##"#[Attribute] class FA {} $a = #[FA] fn() => true; var_dump(count((new ReflectionFunction($a))->getAttributes())); $b = #[FA] static fn($x) => $x; var_dump((new ReflectionFunction($b))->getAttributes()[0]->getName(), $b(3)); $c = fn() => 1; var_dump(count((new ReflectionFunction($c))->getAttributes()));"##, r##"int(1)
string(2) "FA"
int(3)
int(0)"##, 0);
}

#[test]
fn lot8af_af_b() {
    check(r##"#[Attribute] class FA { function __construct(public $v = 0) {} } class K { function m() { return #[FA(7)] fn() => $this; } static function s() { return #[FA] fn() => 2; } } $f = (new K)->m(); var_dump((new ReflectionFunction($f))->getAttributes(FA::class)[0]->newInstance()->v, count((new ReflectionFunction(K::s()))->getAttributes()), get_class($f()));"##, r##"int(7)
int(1)
string(1) "K""##, 0);
}
