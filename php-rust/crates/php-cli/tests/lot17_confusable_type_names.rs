//! S-195, lot 17: a class name that looks like a scalar type raises the compile Warning
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ctn_a() {
    check(r##"function t1(integer $x) {} function t2(double $x) {} function t3(boolean $x) {} function t4(resource $x) {} function t5(Integer $x, \integer $y, int $z) {} echo "ok\n";"##, r##"Warning: "integer" will be interpreted as a class name. Did you mean "int"? Write "\integer" to suppress this warning in Command line code on line 1

Warning: "double" will be interpreted as a class name. Did you mean "float"? Write "\double" to suppress this warning in Command line code on line 1

Warning: "boolean" will be interpreted as a class name. Did you mean "bool"? Write "\boolean" to suppress this warning in Command line code on line 1

Warning: "resource" is not a supported builtin type and will be interpreted as a class name. Write "\resource" to suppress this warning in Command line code on line 1
ok"##, 0);
}

#[test]
fn ctn_b() {
    check(r##"namespace Foo { use integer; function t1(integer $x) {} function t2(boolean $x): ?double {} echo "ok\n"; }"##, r##"Warning: "double" will be interpreted as a class name. Did you mean "float"? Write "\Foo\double" or import the class with "use" to suppress this warning in Command line code on line 1

Warning: "boolean" will be interpreted as a class name. Did you mean "bool"? Write "\Foo\boolean" or import the class with "use" to suppress this warning in Command line code on line 1
ok"##, 0);
}

#[test]
fn ctn_c() {
    check(r##"class K { public ?boolean $p = null; function m(int|integer $a): static|double {} } $f = fn(resource $r) => 1; echo "ok\n";"##, r##"Warning: "boolean" will be interpreted as a class name. Did you mean "bool"? Write "\boolean" to suppress this warning in Command line code on line 1

Warning: "double" will be interpreted as a class name. Did you mean "float"? Write "\double" to suppress this warning in Command line code on line 1

Warning: "integer" will be interpreted as a class name. Did you mean "int"? Write "\integer" to suppress this warning in Command line code on line 1

Warning: "resource" is not a supported builtin type and will be interpreted as a class name. Write "\resource" to suppress this warning in Command line code on line 1
ok"##, 0);
}
