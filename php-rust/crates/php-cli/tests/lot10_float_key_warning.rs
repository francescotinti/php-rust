//! S-195, lot 10: an out-of-range or non-finite float array key is the Warning "not representable as an int".
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot10fk_fk_a() {
    check(r##"$a = []; $a[1e30] = 1; $a[1.5] = 2; $a[-1e30] = 3; var_dump($a);"##, r##"Warning: The float 1.0E+30 is not representable as an int, cast occurred in Command line code on line 1

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1

Warning: The float -1.0E+30 is not representable as an int, cast occurred in Command line code on line 1
array(3) {
  [5076964154930102272]=>
  int(1)
  [1]=>
  int(2)
  [-5076964154930102272]=>
  int(3)
}"##, 0);
}

#[test]
fn lot10fk_fk_b() {
    check(r##"$a = [INF => 1, 2.0 => 2]; var_dump($a); $b = [0 => "z"]; echo $b[1e30], "|\n"; var_dump($b[-INF]);"##, r##"Warning: The float INF is not representable as an int, cast occurred in Command line code on line 1
array(2) {
  [0]=>
  int(1)
  [2]=>
  int(2)
}

Warning: The float 1.0E+30 is not representable as an int, cast occurred in Command line code on line 1

Warning: Undefined array key 5076964154930102272 in Command line code on line 1
|

Warning: The float -INF is not representable as an int, cast occurred in Command line code on line 1
string(1) "z""##, 0);
}

#[test]
fn lot10fk_fk_c() {
    check(r##"$a = []; $a[NAN] = 1; var_dump($a); $c = [7.9 => "x", 3.0 => "y"]; var_dump($c); $c[2.5] = "q"; var_dump(count($c));"##, r##"Warning: The float NAN is not representable as an int, cast occurred in Command line code on line 1

Deprecated: Implicit conversion from float NAN to int loses precision in Command line code on line 1
array(1) {
  [0]=>
  int(1)
}

Deprecated: Implicit conversion from float 7.9 to int loses precision in Command line code on line 1
array(2) {
  [7]=>
  string(1) "x"
  [3]=>
  string(1) "y"
}

Deprecated: Implicit conversion from float 2.5 to int loses precision in Command line code on line 1
int(3)"##, 0);
}
