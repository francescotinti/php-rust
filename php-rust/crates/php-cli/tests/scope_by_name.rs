//! S-195, S-195 cure 120: by-name access (get_defined_vars, compact, extract, $$name) in an included unit reaches the scope it shares
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn scope_by_name_0() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f($a = 1) { $x = 1; $y = 2; include D . "/gdv.inc"; } f();"##, r##"array(3) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "x"
  [2]=>
  string(1) "y"
}"##, 0);
}

#[test]
fn scope_by_name_1() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f($a = 1) { $x = 1; $y = 2; include D . "/mid_gdv.inc"; } f();"##, r##"array(3) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "x"
  [2]=>
  string(1) "y"
}"##, 0);
}

#[test]
fn scope_by_name_2() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $y = 2; eval('eval("var_dump(array_keys(get_defined_vars()));");'); } f();"##, r##"array(2) {
  [0]=>
  string(1) "x"
  [1]=>
  string(1) "y"
}"##, 0);
}

#[test]
fn scope_by_name_3() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); class C { function m($a) { $x = 1; include D . "/mid_gdv.inc"; } } (new C)->m(0);"##, r##"array(2) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "x"
}"##, 0);
}

#[test]
fn scope_by_name_4() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $c = function() { $x = 1; $y = 2; include D . "/gdv.inc"; }; $c();"##, r##"array(2) {
  [0]=>
  string(1) "x"
  [1]=>
  string(1) "y"
}"##, 0);
}

#[test]
fn scope_by_name_5() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $y = 2; include D . "/cmp.inc"; include D . "/mid_cmp.inc"; } f();"##, r##"[cmp.inc:1 compact(): Undefined variable $nope]
array(2) {
  ["x"]=>
  int(1)
  ["y"]=>
  int(2)
}
array(1) {
  ["x"]=>
  int(1)
}
[cmp.inc:1 compact(): Undefined variable $nope]
array(2) {
  ["x"]=>
  int(1)
  ["y"]=>
  int(2)
}
array(1) {
  ["x"]=>
  int(1)
}"##, 0);
}

#[test]
fn scope_by_name_6() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/ext.inc"; var_dump($x, $q, array_keys(get_defined_vars())); } f();"##, r##"int(2)
int(9)
int(4)
array(2) {
  [0]=>
  string(1) "x"
  [1]=>
  string(1) "q"
}"##, 0);
}

#[test]
fn scope_by_name_7() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/mid_ext.inc"; var_dump($x, $q); } f();"##, r##"int(2)
int(4)
int(9)
int(4)"##, 0);
}

#[test]
fn scope_by_name_8() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/exs.inc"; var_dump($x, isset($q), isset($w)); } f();"##, r##"int(1)
int(1)
int(1)
int(7)
int(8)
bool(true)
bool(false)"##, 0);
}

#[test]
fn scope_by_name_9() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; $y = "b"; include D . "/dynr.inc"; include D . "/mid_dynr.inc"; } f();"##, r##"int(1)
string(1) "b"
[dynr.inc:1 Undefined variable $nope]
NULL
int(1)
string(1) "b"
[dynr.inc:1 Undefined variable $nope]
NULL"##, 0);
}

#[test]
fn scope_by_name_10() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/dynw.inc"; var_dump($x, $z); } f();"##, r##"string(2) "6a"
int(5)"##, 0);
}

#[test]
fn scope_by_name_11() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/mid_dynw.inc"; var_dump($x, $z); } f();"##, r##"string(2) "6a"
int(5)"##, 0);
}

#[test]
fn scope_by_name_12() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; include D . "/mix.inc"; var_dump($z); } f();"##, r##"array(2) {
  ["z"]=>
  int(1)
  ["x"]=>
  int(1)
}
int(1)
int(1)"##, 0);
}

#[test]
fn scope_by_name_13() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = [1, 2]; include D . "/gdvv.inc"; eval('extract(["w" => 3]); var_dump(compact("x", "w"));'); var_dump($w); } f();"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
bool(false)
array(2) {
  ["x"]=>
  array(2) {
    [0]=>
    int(1)
    [1]=>
    int(2)
  }
  ["w"]=>
  int(3)
}
int(3)"##, 0);
}

#[test]
fn scope_by_name_14() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $x = 1; eval('$n = "x"; var_dump($$n); $$n = 2; $m = "fresh"; $$m = 3;'); var_dump($x, $fresh); } f();"##, r##"int(1)
int(2)
int(3)"##, 0);
}

#[test]
fn scope_by_name_15() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r142_" . getmypid()); @mkdir(D); file_put_contents(D . "/gdv.inc", '<?php var_dump(array_keys(get_defined_vars()));'); file_put_contents(D . "/mid_gdv.inc", '<?php include __DIR__ . "/gdv.inc";'); file_put_contents(D . "/cmp.inc", '<?php var_dump(compact("x", "y"), compact(["x"], "nope"));'); file_put_contents(D . "/mid_cmp.inc", '<?php include __DIR__ . "/cmp.inc";'); file_put_contents(D . "/ext.inc", '<?php var_dump(extract(["q" => 4, "x" => 9]));'); file_put_contents(D . "/mid_ext.inc", '<?php include __DIR__ . "/ext.inc"; var_dump($q);'); file_put_contents(D . "/exs.inc", '<?php var_dump(extract(["q" => 4, "x" => 9], EXTR_SKIP), extract(["w" => 1, "x" => 8], EXTR_IF_EXISTS), extract(["x" => 7], EXTR_PREFIX_SAME, "p"), $p_x);'); file_put_contents(D . "/dynr.inc", '<?php $n = "x"; var_dump($$n, ${"y"}); $m = "nope"; var_dump($$m);'); file_put_contents(D . "/mid_dynr.inc", '<?php include __DIR__ . "/dynr.inc";'); file_put_contents(D . "/dynw.inc", '<?php $n = "z"; $$n = 5; $k = "x"; $$k = 6; $$k .= "a";'); file_put_contents(D . "/mid_dynw.inc", '<?php include __DIR__ . "/dynw.inc";'); file_put_contents(D . "/mix.inc", '<?php extract(["z" => 1]); var_dump(compact("z", "x")); $n = "z"; var_dump($$n);'); file_put_contents(D . "/gdvv.inc", '<?php var_dump(get_defined_vars()["x"], isset(get_defined_vars()["nope"]));'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $x = 1; include D . "/cmp.inc"; include D . "/mid_dynw.inc"; var_dump($x, $z);"##, r##"[cmp.inc:1 compact(): Undefined variable $y]
[cmp.inc:1 compact(): Undefined variable $nope]
array(1) {
  ["x"]=>
  int(1)
}
array(1) {
  ["x"]=>
  int(1)
}
string(2) "6a"
int(5)"##, 0);
}
