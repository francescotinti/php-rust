//! S-195, lot 16: extract() never writes $this: Error when overwriting, prefixed or skipped otherwise
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ext_a() {
    check(r##"function g($flags){ try { var_dump(extract(["this"=>1, "a"=>2], $flags, "p")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump(array_keys(get_defined_vars())); } foreach ([EXTR_OVERWRITE, EXTR_SKIP, EXTR_PREFIX_SAME, EXTR_PREFIX_ALL, EXTR_PREFIX_INVALID, EXTR_IF_EXISTS, EXTR_PREFIX_IF_EXISTS, EXTR_REFS] as $f) { echo "flag $f\n"; g($f); }"##, r##"flag 0
Error: Cannot re-assign $this
array(2) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(1) "e"
}
flag 1
int(1)
array(2) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(1) "a"
}
flag 2
int(2)
array(3) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(6) "p_this"
  [2]=>
  string(1) "a"
}
flag 3
int(2)
array(3) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(6) "p_this"
  [2]=>
  string(3) "p_a"
}
flag 4
int(2)
array(3) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(6) "p_this"
  [2]=>
  string(1) "a"
}
flag 6
int(0)
array(1) {
  [0]=>
  string(5) "flags"
}
flag 5
int(0)
array(1) {
  [0]=>
  string(5) "flags"
}
flag 256
Error: Cannot re-assign $this
array(2) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(1) "e"
}"##, 0);
}

#[test]
fn ext_b() {
    check(r##"class C { function m($flags) { try { var_dump(extract(["this"=>1], $flags, "p")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump(array_keys(get_defined_vars())); } } foreach ([EXTR_OVERWRITE, EXTR_PREFIX_SAME, EXTR_PREFIX_IF_EXISTS] as $f) { (new C)->m($f); }"##, r##"Error: Cannot re-assign $this
array(2) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(1) "e"
}
int(1)
array(2) {
  [0]=>
  string(5) "flags"
  [1]=>
  string(6) "p_this"
}
int(0)
array(1) {
  [0]=>
  string(5) "flags"
}"##, 0);
}
