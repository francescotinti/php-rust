//! S-195, lot 9: a resource used as an array key on write warns and casts to its id.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot9rk_rk_a() {
    check(r##"$a = [STDIN => 42]; var_dump($a); $b = []; $b[STDIN] = 1; var_dump($b);"##, r##"Warning: Resource ID#1 used as offset, casting to integer (1) in Command line code on line 1
array(1) {
  [1]=>
  int(42)
}

Warning: Resource ID#1 used as offset, casting to integer (1) in Command line code on line 1
array(1) {
  [1]=>
  int(1)
}"##, 0);
}

#[test]
fn lot9rk_rk_b() {
    check(r##"const FOO = [STDOUT => 7]; var_dump(FOO); $b = [1 => "x"]; $b[STDIN] .= "y"; var_dump($b);"##, r##"Warning: Resource ID#2 used as offset, casting to integer (2) in Command line code on line 1
array(1) {
  [2]=>
  int(7)
}

Warning: Resource ID#1 used as offset, casting to integer (1) in Command line code on line 1
array(1) {
  [1]=>
  string(2) "xy"
}"##, 0);
}
