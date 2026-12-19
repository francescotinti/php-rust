//! S-195, lot 18: get_defined_constants() lists the constants, by extension when asked
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18gdc_a() {
    check(r##"define("L18_A", 1); const L18_B = "b"; $c = get_defined_constants(true); var_dump($c["user"], isset($c["Core"]["E_ALL"]), array_key_first($c), array_key_last($c)); $f = get_defined_constants(); var_dump($f["L18_A"], $f["PHP_EOL"] === PHP_EOL, $f["E_ERROR"], array_key_last($f), array_slice(array_keys($f), 0, 4), gettype(get_defined_constants(false)));"##, r##"array(2) {
  ["L18_A"]=>
  int(1)
  ["L18_B"]=>
  string(1) "b"
}
bool(true)
string(4) "Core"
string(4) "user"
int(1)
bool(true)
int(1)
string(5) "L18_B"
array(4) {
  [0]=>
  string(7) "E_ERROR"
  [1]=>
  string(9) "E_WARNING"
  [2]=>
  string(7) "E_PARSE"
  [3]=>
  string(8) "E_NOTICE"
}
string(5) "array""##, 0);
}
