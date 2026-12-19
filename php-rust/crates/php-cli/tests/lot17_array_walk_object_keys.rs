//! S-195, lot 17: array_walk() over an object passes the mangled property keys
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn awk_a() {
    check(r##"class P { public $a = 1; protected $b = 2; private $c = 3; } class Q extends P { private $c = 4; public $z; } $o = new Q; $o->dyn = 1; array_walk($o, function ($v, $k) { var_dump(bin2hex($k)); });"##, r##"Deprecated: Creation of dynamic property Q::$dyn is deprecated in Command line code on line 1
string(2) "61"
string(8) "002a0062"
string(8) "00500063"
string(8) "00510063"
string(2) "7a"
string(6) "64796e""##, 0);
}

#[test]
fn awk_b() {
    check(r##"class P { public $a = 1; protected $b = 2; private $c = 3; } $p = new P; array_walk($p, function (&$v, $k) { $v = strlen($k); }); var_dump($p);"##, r##"object(P)#1 (3) {
  ["a"]=>
  int(1)
  ["b":protected]=>
  int(4)
  ["c":"P":private]=>
  int(4)
}"##, 0);
}
