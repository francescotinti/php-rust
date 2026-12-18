//! S-195, lot 7: ReflectionFunction/ReflectionMethod getShortName(), getNamespaceName(), inNamespace().
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot7rf_rf_a() {
    check(r##"namespace Foo; function foo() {} class Bar { function baz() { return function () {}; } } $r = new \ReflectionFunction("Foo\\foo"); var_dump($r->getShortName(), $r->getNamespaceName(), $r->inNamespace(), $r->getName()); $m = new \ReflectionMethod("Foo\\Bar", "baz"); var_dump($m->getShortName(), $m->getNamespaceName(), $m->inNamespace()); $s = new \ReflectionFunction("strlen"); var_dump($s->getShortName(), $s->getNamespaceName(), $s->inNamespace()); $c = new \ReflectionFunction((new Bar)->baz()); var_dump($c->getShortName(), $c->getNamespaceName(), $c->inNamespace()); $f = new \ReflectionFunction(foo(...)); var_dump($f->getShortName(), $f->inNamespace());"##, r##"string(3) "foo"
string(3) "Foo"
bool(true)
string(7) "Foo\foo"
string(3) "baz"
string(0) ""
bool(false)
string(6) "strlen"
string(0) ""
bool(false)
string(26) "{closure:Foo\Bar::baz():1}"
string(0) ""
bool(false)
string(3) "foo"
bool(true)"##, 0);
}
