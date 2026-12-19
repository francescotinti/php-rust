//! S-195, lot 18: array_multisort() reached by name sorts the arrays passed by reference
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18msn_a() {
    check(r##"$a = [3, 1, 2]; $b = ["c", "a", "b"]; var_dump(call_user_func_array("array_multisort", [&$a, &$b]), $a, $b); $c = [2, 1]; var_dump(call_user_func_array("array_multisort", [$c]), $c);"##, r##"bool(true)
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
array(3) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "c"
}
bool(true)
array(2) {
  [0]=>
  int(2)
  [1]=>
  int(1)
}"##, 0);
}
