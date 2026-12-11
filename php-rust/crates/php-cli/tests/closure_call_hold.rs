//! S-195, cure 81 — a called closure lives as long as its call: its handle is not handed to the first object the
//! body creates.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c81_closure_call_hold_0() {
    check(r##"(function () { var_dump(new stdClass); })();"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_1() {
    check(r##"$f = function () { var_dump(new stdClass); }; $f();"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_2() {
    check(r##"(fn() => var_dump(new stdClass))();"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_3() {
    check(r##"var_dump((function () { return new stdClass; })());"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_4() {
    check(r##"(function () { $c = function () {}; var_dump($c); })();"##, r##"object(Closure)#2 (3) {
  ["name"]=>
  string(41) "{closure:{closure:Command line code:1}:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
}"##, 0);
}

#[test]
fn c81_closure_call_hold_5() {
    check(r##"function f() { return function () { return new stdClass; }; } var_dump(f()());"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_6() {
    check(r##"var_dump((function () { return function () {}; })());"##, r##"object(Closure)#2 (3) {
  ["name"]=>
  string(41) "{closure:{closure:Command line code:1}:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
}"##, 0);
}

#[test]
fn c81_closure_call_hold_7() {
    check(r##"(function () { var_dump(spl_object_id(new stdClass)); })(); (function () { var_dump(spl_object_id(new stdClass)); })();"##, r##"int(2)
int(2)"##, 0);
}

#[test]
fn c81_closure_call_hold_8() {
    check(r##"class A { function m() { return (function () { return spl_object_id($this) . "/" . spl_object_id(new stdClass); })(); } } echo (new A)->m();"##, r##"1/3"##, 0);
}

#[test]
fn c81_closure_call_hold_9() {
    check(r##"array_map(function ($x) { var_dump(new stdClass); }, [1]);"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_10() {
    check(r##"$o = new stdClass; (function () use ($o) { var_dump(new stdClass); })();"##, r##"object(stdClass)#3 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_11() {
    check(r##"echo spl_object_id(function () {}), spl_object_id(fn() => 1), spl_object_id(strlen(...));"##, r##"111"##, 0);
}

#[test]
fn c81_closure_call_hold_12() {
    check(r##"(static function () { var_dump(new stdClass); })();"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_13() {
    check(r##"call_user_func(function () { var_dump(new stdClass); });"##, r##"object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn c81_closure_call_hold_14() {
    check(r##"(function () { yield 1; })(); var_dump(new stdClass);"##, r##"object(stdClass)#1 (0) {
}"##, 0);
}
