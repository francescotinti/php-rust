//! S-195, S-195 cure 118: an include inside an include shares the variables of the function that started the chain
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn include_nested_scope_0() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/m1.inc"; var_dump($x, $n); } f();"##, r##"int(1)
int(5)
int(6)"##, 0);
}

#[test]
fn include_nested_scope_1() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = "a"; include D . "/m2.inc"; var_dump($x, $n); } f();"##, r##"bool(true)
string(2) "ab"
string(2) "ab"
int(1)"##, 0);
}

#[test]
fn include_nested_scope_2() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/m3.inc"; var_dump($x, $n); } f();"##, r##"int(1)
int(5)
int(6)"##, 0);
}

#[test]
fn include_nested_scope_3() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $v = include D . "/m4.inc"; var_dump($v, isset($y), isset($r)); } f();"##, r##"int(3)
bool(true)
bool(true)"##, 0);
}

#[test]
fn include_nested_scope_4() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/m5.inc"; var_dump($x, $e); } f();"##, r##"int(2)
string(2) "ev""##, 0);
}

#[test]
fn include_nested_scope_5() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); class C { public $p = 0; function m() { $x = 1; $arr = []; include D . "/m6.inc"; var_dump($x, $arr, $this->p); } } (new C)->m();"##, r##"int(9)
array(1) {
  [0]=>
  int(1)
}
int(3)"##, 0);
}

#[test]
fn include_nested_scope_6() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { include D . "/m8.inc"; var_dump($sum, $i); } f();"##, r##"int(3)
int(2)"##, 0);
}

#[test]
fn include_nested_scope_7() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $f = function() { $x = 1; include D . "/m1.inc"; var_dump($x, $n); }; $f();"##, r##"int(1)
int(5)
int(6)"##, 0);
}

#[test]
fn include_nested_scope_8() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $x = 1; include D . "/m1.inc"; var_dump($x, $n);"##, r##"int(1)
int(5)
int(6)"##, 0);
}

#[test]
fn include_nested_scope_9() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/m1.inc"; var_dump(get_defined_vars()); } f();"##, r##"int(1)
array(2) {
  ["x"]=>
  int(5)
  ["n"]=>
  int(6)
}"##, 0);
}

#[test]
fn include_nested_scope_10() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; eval('eval(\'$x++; $k = 2;\');'); var_dump($x, $k); } f();"##, r##"int(2)
int(2)"##, 0);
}

#[test]
fn include_nested_scope_11() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $p = D . "/l1.inc"; eval('include $p;'); var_dump($x, $n); } f();"##, r##"int(1)
int(5)
int(6)"##, 0);
}

#[test]
fn include_nested_scope_12() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { static $x = 1; include D . "/m1.inc"; var_dump($x); } f(); f();"##, r##"int(1)
int(5)
int(5)
int(5)"##, 0);
}

#[test]
fn include_nested_scope_13() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r140_" . getmypid()); @mkdir(D); file_put_contents(D . "/m1.inc", '<?php include __DIR__ . "/l1.inc";'); file_put_contents(D . "/l1.inc", '<?php var_dump($x); $x = 5; $n = 6;'); file_put_contents(D . "/m2.inc", '<?php include __DIR__ . "/l2.inc"; var_dump(isset($n), $x);'); file_put_contents(D . "/l2.inc", '<?php $n = 1; $x .= "b";'); file_put_contents(D . "/m3.inc", '<?php include __DIR__ . "/m1.inc";'); file_put_contents(D . "/m4.inc", '<?php $y = 2; include __DIR__ . "/l4.inc"; return $r;'); file_put_contents(D . "/l4.inc", '<?php $r = $x + $y;'); file_put_contents(D . "/m5.inc", '<?php eval("\$x++; \$e = \"ev\";");'); file_put_contents(D . "/m6.inc", '<?php include __DIR__ . "/l6.inc";'); file_put_contents(D . "/l6.inc", '<?php $r = &$x; $r = 9; $arr[] = 1; $this->p = 3;'); file_put_contents(D . "/m7.inc", '<?php include __DIR__ . "/l7.inc";'); file_put_contents(D . "/l7.inc", '<?php var_dump(array_keys(get_defined_vars())); extract(["q" => 4]); global $g; $g = 8;'); file_put_contents(D . "/m8.inc", '<?php foreach ([1, 2] as $i) { include __DIR__ . "/l8.inc"; }'); file_put_contents(D . "/l8.inc", '<?php $sum = ($sum ?? 0) + $i;'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f($x) { include D . "/m1.inc"; return $x + $n; } var_dump(f(2));"##, r##"int(2)
int(11)"##, 0);
}
