//! S-195, lot 19: get_extension_funcs() lists the functions of an extension
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot19gef_a() {
    check(r##"var_dump(get_extension_funcs(true), get_extension_funcs("ZEND") === get_extension_funcs("core"), array_slice(get_extension_funcs("zend"), 0, 5), get_extension_funcs("nope"), get_extension_funcs("ctype"), get_extension_funcs("json"), gettype(get_extension_funcs("standard")), in_array("strlen", get_extension_funcs("core")), in_array("str_replace", get_extension_funcs("Standard")));"##, r##"bool(false)
bool(true)
array(5) {
  [0]=>
  string(5) "clone"
  [1]=>
  string(4) "exit"
  [2]=>
  string(3) "die"
  [3]=>
  string(12) "zend_version"
  [4]=>
  string(13) "func_num_args"
}
bool(false)
array(11) {
  [0]=>
  string(11) "ctype_alnum"
  [1]=>
  string(11) "ctype_alpha"
  [2]=>
  string(11) "ctype_cntrl"
  [3]=>
  string(11) "ctype_digit"
  [4]=>
  string(11) "ctype_lower"
  [5]=>
  string(11) "ctype_graph"
  [6]=>
  string(11) "ctype_print"
  [7]=>
  string(11) "ctype_punct"
  [8]=>
  string(11) "ctype_space"
  [9]=>
  string(11) "ctype_upper"
  [10]=>
  string(12) "ctype_xdigit"
}
array(5) {
  [0]=>
  string(11) "json_encode"
  [1]=>
  string(11) "json_decode"
  [2]=>
  string(13) "json_validate"
  [3]=>
  string(15) "json_last_error"
  [4]=>
  string(19) "json_last_error_msg"
}
string(5) "array"
bool(true)
bool(true)"##, 0);
}
