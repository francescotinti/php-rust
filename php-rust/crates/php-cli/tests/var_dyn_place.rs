//! S-195, cure 122: `$$n` / `${expr}` as a place (isset, unset, element and property writes, ++/--, ??=, reference binds, destructuring, foreach)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn var_dyn_place_0() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = 1; var_dump(isset($$n), isset($$m), empty($$n), empty($$m)); } t();"##, r##"bool(true)
bool(false)
bool(false)
bool(true)"##, 0);
}

#[test]
fn var_dyn_place_1() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = ["k" => 1]; var_dump(isset($$n["k"]), isset($$n["z"]), isset($$m["k"]), empty($$n["k"])); } t();"##, r##"bool(true)
bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn var_dyn_place_2() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = 1; unset($$n); var_dump(isset($x)); unset($$m); echo "ok\n"; } t();"##, r##"bool(false)
ok"##, 0);
}

#[test]
fn var_dyn_place_3() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = ["k" => 1, "j" => 2]; unset($$n["k"]); var_dump($x); unset($$m["k"]); var_dump(isset($y)); } t();"##, r##"array(1) {
  ["j"]=>
  int(2)
}
bool(false)"##, 0);
}

#[test]
fn var_dyn_place_4() {
    check(r##"function t() { $n = "x"; $m = "y"; $$n[] = 3; $$n[] = 4; var_dump($x); } t();"##, r##"array(2) {
  [0]=>
  int(3)
  [1]=>
  int(4)
}"##, 0);
}

#[test]
fn var_dyn_place_5() {
    check(r##"function t() { $n = "x"; $m = "y"; $$n["a"]["b"] = 3; var_dump($x); } t();"##, r##"array(1) {
  ["a"]=>
  array(1) {
    ["b"]=>
    int(3)
  }
}"##, 0);
}

#[test]
fn var_dyn_place_6() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = ["k" => 1]; $$n["k"] += 5; $$n["s"] .= "t"; var_dump($x); } t();"##, r##"Warning: Undefined array key "s" in Command line code on line 1
array(2) {
  ["k"]=>
  int(6)
  ["s"]=>
  string(1) "t"
}"##, 0);
}

#[test]
fn var_dyn_place_7() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = 1; $r = &$$n; $r = 11; var_dump($x); $q = &$$m; var_dump($y); $q = 2; var_dump($y); } t();"##, r##"int(11)
NULL
int(2)"##, 0);
}

#[test]
fn var_dyn_place_8() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = [1]; $r = &$$n[0]; $r = 7; var_dump($x[0]); } t();"##, r##"int(7)"##, 0);
}

#[test]
fn var_dyn_place_9() {
    check(r##"function t() { $n = "x"; $m = "y"; $v = 5; $$n = &$v; $v = 6; var_dump($x); $x = 7; var_dump($v); } t();"##, r##"int(6)
int(7)"##, 0);
}

#[test]
fn var_dyn_place_10() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = 1; $$n++; ++$$n; var_dump($x, $$n--, --$$n, $x); } t();"##, r##"int(3)
int(3)
int(1)
int(1)"##, 0);
}

#[test]
fn var_dyn_place_11() {
    check(r##"function t() { $n = "x"; $m = "y"; $$m++; var_dump($y); $$n--; var_dump($x); } t();"##, r##"Warning: Undefined variable $y in Command line code on line 1
int(1)

Warning: Undefined variable $x in Command line code on line 1

Warning: Decrement on type null has no effect, this will change in the next major version of PHP in Command line code on line 1
NULL"##, 0);
}

#[test]
fn var_dyn_place_12() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = "a"; $$n++; var_dump($x); $x = 1.5; $$n++; var_dump($x); } t();"##, r##"Deprecated: Increment on non-numeric string is deprecated, use str_increment() instead in Command line code on line 1
string(1) "b"
float(2.5)"##, 0);
}

#[test]
fn var_dyn_place_13() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = ["k" => 1]; $$n["k"]++; var_dump($x["k"]); } t();"##, r##"int(2)"##, 0);
}

#[test]
fn var_dyn_place_14() {
    check(r##"function t() { $n = "x"; $m = "y"; $$n ??= 5; var_dump($x); $$n ??= 6; var_dump($x); $x = null; $$n ??= 8; var_dump($x); } t();"##, r##"int(5)
int(5)
int(8)"##, 0);
}

#[test]
fn var_dyn_place_15() {
    check(r##"function t() { $n = "x"; $m = "y"; $$n["k"] ??= 5; $$n["k"] ??= 6; var_dump($x); } t();"##, r##"array(1) {
  ["k"]=>
  int(5)
}"##, 0);
}

#[test]
fn var_dyn_place_16() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = new stdClass; $$n->p = 1; $$n->q[] = 2; var_dump($x); unset($$n->p); var_dump(isset($$n->p), isset($$n->q)); } t();"##, r##"object(stdClass)#1 (2) {
  ["p"]=>
  int(1)
  ["q"]=>
  array(1) {
    [0]=>
    int(2)
  }
}
bool(false)
bool(true)"##, 0);
}

#[test]
fn var_dyn_place_17() {
    check(r##"function t() { $n = "x"; $m = "y"; try { $$n->p = 1; } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump($x); } t();"##, r##"Attempt to assign property "p" on null
NULL"##, 0);
}

#[test]
fn var_dyn_place_18() {
    check(r##"function t() { $n = "x"; $m = "y"; foreach ([1, 2] as $$n) { } var_dump($x); foreach (["a" => 1] as $$m => $$n) { } var_dump($y, $x); } t();"##, r##"int(2)
string(1) "a"
int(1)"##, 0);
}

#[test]
fn var_dyn_place_19() {
    check(r##"function t() { $n = "x"; $m = "y"; [$$n, $$m] = [4, 5]; var_dump($x, $y); ["k" => $$n] = ["k" => 9]; var_dump($x); list(, $$n) = [1, 2]; var_dump($x); } t();"##, r##"int(4)
int(5)
int(9)
int(2)"##, 0);
}

#[test]
fn var_dyn_place_20() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = 1; var_dump(isset(${"x"}), isset(${$n . ""})); ${"z" . "z"}[] = 2; var_dump($zz); unset(${"x"}); var_dump(isset($x)); } t();"##, r##"bool(true)
bool(true)
array(1) {
  [0]=>
  int(2)
}
bool(false)"##, 0);
}

#[test]
fn var_dyn_place_21() {
    check(r##"function t() { $n = "x"; $m = "y"; $a = "n"; $x = 7; var_dump(isset($$$a)); $$$a++; var_dump($x); unset($$$a); var_dump(isset($x)); } t();"##, r##"bool(true)
int(8)
bool(false)"##, 0);
}

#[test]
fn var_dyn_place_22() {
    check(r##"function th() { throw new Exception("t"); } function t() { $n = "x"; $m = "y"; $x = [1]; try { $$n["k"] = th(); } catch (Exception $e) { echo "c\n"; } $q = [[5]][0][0]; [$a1, $b1] = [1, 2]; var_dump($x, $q); } t();"##, r##"c
array(1) {
  [0]=>
  int(1)
}
int(5)"##, 0);
}

#[test]
fn var_dyn_place_23() {
    check(r##"function t() { $n = "x"; $m = "y"; foreach (["x", "y", "x"] as $k) { $$k[] = 1; $$k[0]++; } var_dump($x, $y); $i = 0; while (!isset($$n[3])) { $$n[] = $i++; } var_dump(count($x)); } t();"##, r##"array(2) {
  [0]=>
  int(3)
  [1]=>
  int(1)
}
array(1) {
  [0]=>
  int(2)
}
int(4)"##, 0);
}

#[test]
fn var_dyn_place_24() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = null; var_dump(isset($$n) || isset($$m), isset($$n) ? 1 : 2, isset($$n, $$m)); $x = 1; var_dump(isset($$n) && !isset($$m), isset($$n, $$n)); } t();"##, r##"bool(false)
int(2)
bool(false)
bool(true)
bool(true)"##, 0);
}

#[test]
fn var_dyn_place_25() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = ["a" => ["b" => 1]]; $k = "a"; var_dump(isset($$n[$k]["b"])); $$n[$k]["c"] = $$n[$k]["b"] + 1; var_dump($x); $$n[$$n[$k]["b"]] = 1; var_dump(count($x)); } t();"##, r##"bool(true)
array(1) {
  ["a"]=>
  array(2) {
    ["b"]=>
    int(1)
    ["c"]=>
    int(2)
  }
}
int(2)"##, 0);
}

#[test]
fn var_dyn_place_26() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = "abc"; var_dump(isset($$n[1]), isset($$n[9]), empty($$n[0])); $$n[0] = "z"; var_dump($x); } t();"##, r##"bool(true)
bool(false)
bool(false)
string(3) "zbc""##, 0);
}

#[test]
fn var_dyn_place_27() {
    check(r##"$n = "x"; $m = "y"; $s = "_SERVER"; var_dump(isset($$s), isset($$s["argv"])); $$s["zz"] = 1; var_dump($_SERVER["zz"]);"##, r##"bool(true)
bool(true)
int(1)"##, 0);
}

#[test]
fn var_dyn_place_28() {
    check(r##"function t() { $n = "x"; $m = "y"; $s = "_SERVER"; var_dump(isset($$s), isset($$s["argv"])); $$s["zz"] = 1; var_dump($_SERVER["zz"]); } t();"##, r##"bool(false)
bool(false)

Warning: Undefined array key "zz" in Command line code on line 1
NULL"##, 0);
}

#[test]
fn var_dyn_place_29() {
    check(r##"class K { function t() { $n = "x"; $m = "y"; $x = 1; $$n++; $$m[] = 1; isset($$n); var_dump(array_keys(array_diff_key(get_defined_vars(), ["argv" => 1, "argc" => 1, "GLOBALS" => 1, "_GET" => 1, "_POST" => 1, "_COOKIE" => 1, "_FILES" => 1, "_SERVER" => 1, "_ENV" => 1, "_REQUEST" => 1]))); } } (new K)->t();"##, r##"array(4) {
  [0]=>
  string(1) "n"
  [1]=>
  string(1) "m"
  [2]=>
  string(1) "x"
  [3]=>
  string(1) "y"
}"##, 0);
}

#[test]
fn var_dyn_place_30() {
    check(r##"class D { function __destruct() { echo "d\n"; } } $n = "x"; $m = "y"; $$n[] = new D; echo "a\n"; unset($x); echo "b\n"; $x = new D; isset($$n); $$n->p = 1; $x = null; echo "c\n";"##, r##"a
d
b

Deprecated: Creation of dynamic property D::$p is deprecated in Command line code on line 1
d
c"##, 0);
}

#[test]
fn var_dyn_place_31() {
    check(r##"function t() { eval("\$n = \"x\"; \$m = \"y\"; \$x = 1; \$r = &\$\$n; \$r = 11; var_dump(\$x); \$q = &\$\$m; var_dump(\$y); \$q = 2; var_dump(\$y);"); } t();"##, r##"int(11)
NULL
int(2)"##, 0);
}

#[test]
fn var_dyn_place_32() {
    check(r##"eval("\$n = \"x\"; \$m = \"y\"; \$\$n ??= 5; var_dump(\$x); \$\$n ??= 6; var_dump(\$x); \$x = null; \$\$n ??= 8; var_dump(\$x);");"##, r##"int(5)
int(5)
int(8)"##, 0);
}

#[test]
fn var_dyn_place_33() {
    check(r##"function t() { $n = "x"; $m = "y"; $x = 1; $$n++; ++$$n; var_dump($x, $$n--, --$$n, $x); yield 1; } foreach (t() as $_) {}"##, r##"int(3)
int(3)
int(1)
int(1)"##, 0);
}

#[test]
fn var_dyn_place_34() {
    check(r##"(function () { $n = "x"; $m = "y"; [$$n, $$m] = [4, 5]; var_dump($x, $y); ["k" => $$n] = ["k" => 9]; var_dump($x); list(, $$n) = [1, 2]; var_dump($x); })();"##, r##"int(4)
int(5)
int(9)
int(2)"##, 0);
}

#[test]
fn var_dyn_place_35() {
    check(r##"function t() { eval("\$n = \"x\"; \$m = \"y\"; \$x = 1; unset(\$\$n); var_dump(isset(\$x)); unset(\$\$m); echo \"ok\\n\";"); } t();"##, r##"bool(false)
ok"##, 0);
}

#[test]
fn var_dyn_place_36() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $m = "y"; include D . "/p.inc"; var_dump($x ?? "u", $y ?? "u"); } f();"##, r##"bool(true)
bool(false)
bool(true)
bool(true)
array(1) {
  [0]=>
  int(2)
}
string(1) "u""##, 0);
}

#[test]
fn var_dyn_place_37() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $m = "y"; $x = [5]; $y = 0; include D . "/p.inc"; var_dump($x, $y); } f();"##, r##"bool(true)
bool(true)
bool(true)
bool(true)
array(2) {
  [0]=>
  int(6)
  [1]=>
  int(1)
}
int(0)"##, 0);
}

#[test]
fn var_dyn_place_38() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $n = "x"; $m = "y"; include D . "/p.inc"; var_dump($x ?? "u", $y ?? "u");"##, r##"bool(true)
bool(false)
bool(true)
bool(true)
array(1) {
  [0]=>
  int(2)
}
string(1) "u""##, 0);
}

#[test]
fn var_dyn_place_39() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $m = "y"; include D . "/nn.inc"; var_dump($x ?? "u"); } f();"##, r##"bool(true)
bool(false)
bool(true)
bool(true)
array(1) {
  [0]=>
  int(2)
}"##, 0);
}

#[test]
fn var_dyn_place_40() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $m = "y"; $x = 1; $y = ["k" => 1, "j" => 2]; include D . "/u.inc"; var_dump($x ?? "u", $y ?? "u"); } f();"##, r##"string(1) "u"
array(1) {
  ["j"]=>
  int(2)
}"##, 0);
}

#[test]
fn var_dyn_place_41() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $n = "x"; $m = "y"; $x = 1; $y = ["k" => 1, "j" => 2]; include D . "/u.inc"; var_dump($x ?? "u", $y ?? "u");"##, r##"string(1) "u"
array(1) {
  ["j"]=>
  int(2)
}"##, 0);
}

#[test]
fn var_dyn_place_42() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $m = "y"; include D . "/u.inc"; var_dump($x ?? "u", $y ?? "u"); } f();"##, r##"string(1) "u"
string(1) "u""##, 0);
}

#[test]
fn var_dyn_place_43() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $x = 1; include D . "/r.inc"; var_dump($x); } f();"##, r##"int(9)"##, 0);
}

#[test]
fn var_dyn_place_44() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; include D . "/r.inc"; var_dump($x ?? "u"); } f();"##, r##"int(9)"##, 0);
}

#[test]
fn var_dyn_place_45() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $m = "y"; $x = null; include D . "/c.inc"; var_dump($x ?? "u", $y ?? "u"); } f();"##, r##"int(4)
int(6)"##, 0);
}

#[test]
fn var_dyn_place_46() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $n = "x"; $m = "y"; $y = 7; include D . "/c.inc"; var_dump($x ?? "u", $y ?? "u");"##, r##"int(4)
int(8)"##, 0);
}

#[test]
fn var_dyn_place_47() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $x = 1; include D . "/s.inc"; var_dump($x); } f();"##, r##"int(9)"##, 0);
}

#[test]
fn var_dyn_place_48() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $m = "y"; include D . "/l.inc"; var_dump($x ?? "u", $y ?? "u"); } f();"##, r##"int(3)
int(2)"##, 0);
}

#[test]
fn var_dyn_place_49() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $n = "x"; $m = "y"; include D . "/l.inc"; var_dump($x ?? "u", $y ?? "u");"##, r##"int(3)
int(2)"##, 0);
}

#[test]
fn var_dyn_place_50() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function f() { $n = "x"; $x = new stdClass; include D . "/o.inc"; var_dump($x); } f();"##, r##"object(stdClass)#2 (1) {
  ["q"]=>
  array(1) {
    [0]=>
    int(2)
  }
}"##, 0);
}

#[test]
fn var_dyn_place_51() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r144_" . getmypid()); @mkdir(D); file_put_contents(D . "/p.inc", '<?php $$n[] = 1; $$n[0]++; var_dump(isset($$n), isset($$m), isset($$n[0]), empty($$m));'); file_put_contents(D . "/u.inc", '<?php unset($$n); unset($$m["k"]);'); file_put_contents(D . "/r.inc", '<?php $r = &$$n; $r = 9;'); file_put_contents(D . "/c.inc", '<?php $$n ??= 4; $$m ??= 5; $$m++;'); file_put_contents(D . "/s.inc", '<?php $v = 8; $$n = &$v; $v = 9;'); file_put_contents(D . "/l.inc", '<?php [$$n, $$m] = [1, 2]; foreach ([3] as $$n) { }'); file_put_contents(D . "/o.inc", '<?php $$n->p = 1; $$n->q[] = 2; unset($$n->p);'); file_put_contents(D . "/nn.inc", '<?php include __DIR__ . "/p.inc";'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); class K { public $q = 1; function f() { $n = "x"; $m = "y"; $x = [5]; include D . "/p.inc"; var_dump($x, isset($y)); } } (new K)->f();"##, r##"bool(true)
bool(false)
bool(true)
bool(true)
array(2) {
  [0]=>
  int(6)
  [1]=>
  int(1)
}
bool(false)"##, 0);
}
