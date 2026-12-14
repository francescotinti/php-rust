//! S-195, S-195 cure 117: unset of a variable inside an included file or an eval removes it from the including scope
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn unset_in_include_0() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $y = 2; include D . "/u2.inc"; var_dump($x, isset($y), $z); } f();"##, r##"string(3) "new"
bool(false)
int(3)"##, 0);
}

#[test]
fn unset_in_include_1() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $y = 2; $r = include D . "/u3.inc"; var_dump($r, isset($x), isset($y)); } f();"##, r##"bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn unset_in_include_2() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $a = ["k" => 1, "j" => 2]; $o = new stdClass; $o->p = 1; include D . "/u4.inc"; var_dump($a, $o); } f();"##, r##"array(1) {
  ["j"]=>
  int(2)
}
object(stdClass)#2 (0) {
}"##, 0);
}

#[test]
fn unset_in_include_3() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $x = 1; $q = 2; include D . "/u5.inc"; var_dump(isset($x), isset($q));"##, r##"bool(true)
bool(false)"##, 0);
}

#[test]
fn unset_in_include_4() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include_once D . "/u1.inc"; var_dump(isset($x)); } f();"##, r##"bool(false)"##, 0);
}

#[test]
fn unset_in_include_5() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; require D . "/u1.inc"; var_dump(isset($x)); } f();"##, r##"bool(false)"##, 0);
}

#[test]
fn unset_in_include_6() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $r = &$x; include D . "/u1.inc"; var_dump(isset($x), $r); } f();"##, r##"bool(false)
int(1)"##, 0);
}

#[test]
fn unset_in_include_7() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { static $x = 1; include D . "/u1.inc"; var_dump(isset($x)); } f(); f();"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn unset_in_include_8() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); class C { function m() { $x = 1; include D . "/u1.inc"; return isset($x); } } var_dump((new C)->m());"##, r##"bool(false)"##, 0);
}

#[test]
fn unset_in_include_9() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $f = function() { $x = 1; include D . "/u1.inc"; var_dump(isset($x)); }; $f();"##, r##"bool(false)"##, 0);
}

#[test]
fn unset_in_include_10() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; eval('unset($x);'); var_dump(isset($x)); } f();"##, r##"bool(false)"##, 0);
}

#[test]
fn unset_in_include_11() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/u1.inc"; $x = 2; include D . "/u1.inc"; var_dump(isset($x)); } f();"##, r##"bool(false)"##, 0);
}

#[test]
fn unset_in_include_12() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/u1.inc"; $x = 5; var_dump($x); } f();"##, r##"int(5)"##, 0);
}

#[test]
fn unset_in_include_13() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/u6.inc"; var_dump($x); } f();"##, r##"int(7)"##, 0);
}

#[test]
fn unset_in_include_14() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $x = 1; include D . "/u6.inc"; var_dump($x);"##, r##"int(7)"##, 0);
}

#[test]
fn unset_in_include_15() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $x = 1; include D . "/u7.inc"; var_dump(isset($x)); var_dump(array_key_exists("x", $GLOBALS));"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn unset_in_include_16() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; eval('unset($x); $x = "n";'); var_dump($x); } f();"##, r##"string(1) "n""##, 0);
}

#[test]
fn unset_in_include_17() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $y = 2; include D . "/u1.inc"; var_dump(array_keys(get_defined_vars())); } f();"##, r##"array(1) {
  [0]=>
  string(1) "y"
}"##, 0);
}

#[test]
fn unset_in_include_18() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); class D { function __destruct() { echo "d "; } } function f() { $x = new D; include D . "/u1.inc"; echo "after "; } f();"##, r##"d after"##, 0);
}

#[test]
fn unset_in_include_19() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { extract(["x" => 1]); include D . "/u1.inc"; var_dump(isset($x)); } f();"##, r##"bool(false)"##, 0);
}

#[test]
fn unset_in_include_20() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r139_" . getmypid()); @mkdir(D); file_put_contents(D . "/u1.inc", '<?php unset($x);'); file_put_contents(D . "/u2.inc", '<?php $x = "new"; unset($y); $z = 3;'); file_put_contents(D . "/u3.inc", '<?php unset($x, $y); return isset($x);'); file_put_contents(D . "/u4.inc", '<?php unset($a["k"]); unset($o->p);'); file_put_contents(D . "/u5.inc", '<?php function g() { unset($x); } g(); unset($GLOBALS["q"]);'); file_put_contents(D . "/u6.inc", '<?php unset($x); $x = 7;'); file_put_contents(D . "/u7.inc", '<?php include __DIR__ . "/u1.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; unset($x); var_dump(isset($x)); $x = 2; var_dump($x); } f();"##, r##"bool(false)
int(2)"##, 0);
}
