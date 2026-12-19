//! S-195, lot 17: a mangled key returned by __debugInfo() prints its visibility
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn dbk_a() {
    check(r##"class Foo { public function __debugInfo() { return ["a" => 1, "\0*\0b" => 2, "\0Foo\0c" => 3, 7 => 4]; } } var_dump(new Foo);"##, r##"object(Foo)#1 (4) {
  ["a"]=>
  int(1)
  ["b":protected]=>
  int(2)
  ["c":"Foo":private]=>
  int(3)
  [7]=>
  int(4)
}"##, 0);
}

#[test]
fn dbk_b() {
    check(r##"class Foo { public function __debugInfo() { return ["a" => 1, "\0*\0b" => 2, "\0Foo\0c" => 3]; } } print_r(new Foo); echo "\n";"##, r##"Foo Object
(
    [a] => 1
    [b:protected] => 2
    [c:Foo:private] => 3
)"##, 0);
}
