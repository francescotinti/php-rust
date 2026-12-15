//! S-195, S-195 cure 119: a variable an include/eval names and nobody defined is undefined to every read (shared cell under the scope bridge)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn undef_under_bridge_0() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = "ok\n"; echo $x; include D . "/unset.inc"; echo $x; echo "end\n"; } f();"##, r##"ok
[Command line code:1 Undefined variable $x]
end"##, 0);
}

#[test]
fn undef_under_bridge_1() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } $x = "ok\n"; echo $x; include D . "/unset.inc"; echo $x; echo "end\n";"##, r##"ok
[Command line code:1 Undefined variable $x]
end"##, 0);
}

#[test]
fn undef_under_bridge_2() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { include D . "/name.inc"; echo $x; var_dump($x, isset($x)); } f();"##, r##"[Command line code:1 Undefined variable $x]
[Command line code:1 Undefined variable $x]
NULL
bool(false)"##, 0);
}

#[test]
fn undef_under_bridge_3() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { include D . "/rd.inc"; echo "end\n"; } f();"##, r##"[rd.inc:1 Undefined variable $x]
[rd.inc:1 Undefined variable $x]
NULL
end"##, 0);
}

#[test]
fn undef_under_bridge_4() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } include D . "/rd.inc"; echo "end\n";"##, r##"[rd.inc:1 Undefined variable $x]
[rd.inc:1 Undefined variable $x]
NULL
end"##, 0);
}

#[test]
fn undef_under_bridge_5() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } eval('echo $nope; echo "u\n";'); echo $nope; echo "end\n";"##, r##"[Command line code(1) : eval()'d code:1 Undefined variable $nope]
u
[Command line code:1 Undefined variable $nope]
end"##, 0);
}

#[test]
fn undef_under_bridge_6() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; eval('unset($x); echo $x;'); echo $x; return $x; } var_dump(f());"##, r##"[Command line code(1) : eval()'d code:1 Undefined variable $x]
[Command line code:1 Undefined variable $x]
[Command line code:1 Undefined variable $x]
NULL"##, 0);
}

#[test]
fn undef_under_bridge_7() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/uinc.inc"; var_dump($x); } f();"##, r##"[uinc.inc:1 Undefined variable $x]
int(1)
int(1)"##, 0);
}

#[test]
fn undef_under_bridge_8() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = "a"; include D . "/ucat.inc"; var_dump($x); } f(); $x = "g"; include D . "/ucat.inc";"##, r##"[ucat.inc:1 Undefined variable $x]
string(1) "b"
string(1) "b"
[ucat.inc:1 Undefined variable $x]
string(1) "b""##, 0);
}

#[test]
fn undef_under_bridge_9() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/unset.inc"; $x += 1; var_dump($x); } f();"##, r##"[Command line code:1 Undefined variable $x]
int(1)"##, 0);
}

#[test]
fn undef_under_bridge_10() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = [1]; include D . "/uidx.inc"; echo "end\n"; } f();"##, r##"[uidx.inc:1 Undefined variable $x]
[uidx.inc:1 Trying to access array offset on null]
[uidx.inc:1 Undefined variable $x]
[uidx.inc:1 Trying to access array offset on null]
end"##, 0);
}

#[test]
fn undef_under_bridge_11() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/uuse.inc"; } f(); $x = 2; include D . "/uuse.inc";"##, r##"[uuse.inc:1 Undefined variable $x]
NULL
[uuse.inc:1 Undefined variable $x]
NULL"##, 0);
}

#[test]
fn undef_under_bridge_12() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/unset.inc"; $c = fn() => $x; var_dump($c()); $d = function() use ($x) { return $x; }; var_dump($d()); } f();"##, r##"[Command line code:1 Undefined variable $x]
NULL
[Command line code:1 Undefined variable $x]
NULL"##, 0);
}

#[test]
fn undef_under_bridge_13() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/udyn.inc"; } f();"##, r##"[udyn.inc:1 Undefined variable $x]
[udyn.inc:1 Undefined variable $x]
NULL"##, 0);
}

#[test]
fn undef_under_bridge_14() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/unset.inc"; g($x); h($x); var_dump($x); } f();"##, r##"[Command line code:1 Undefined variable $x]
NULL
int(9)"##, 0);
}

#[test]
fn undef_under_bridge_15() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = [1]; include D . "/ufe.inc"; } f();"##, r##"[ufe.inc:1 Undefined variable $x]
[ufe.inc:1 foreach() argument must be of type array|object, null given]
after"##, 0);
}

#[test]
fn undef_under_bridge_16() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/usil.inc"; var_dump($x); } f();"##, r##"[usil.inc:1 Undefined variable $x]
bool(false)
bool(true)
string(1) "d"
NULL
int(7)"##, 0);
}

#[test]
fn undef_under_bridge_17() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/uinck.inc"; var_dump($x); } f(); $x = 1; include D . "/uinck.inc";"##, r##"[uinck.inc:1 Undefined variable $x]
[uinck.inc:1 Undefined array key "k"]
array(1) {
  ["k"]=>
  int(1)
}
array(1) {
  ["k"]=>
  int(1)
}
[uinck.inc:1 Undefined variable $x]
[uinck.inc:1 Undefined array key "k"]
array(1) {
  ["k"]=>
  int(1)
}"##, 0);
}

#[test]
fn undef_under_bridge_18() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $x = 1; include D . "/uprop.inc"; } f();"##, r##"[uprop.inc:1 Undefined variable $x]
[uprop.inc:1 Attempt to read property "p" on null]
[uprop.inc:1 Undefined variable $x]
string(4) "s  e""##, 0);
}

#[test]
fn undef_under_bridge_19() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } $x = 1; include D . "/unset.inc"; $x++; var_dump($x); unset($x); include D . "/name.inc"; var_dump($x . "a", -$x, [$x]);"##, r##"[Command line code:1 Undefined variable $x]
int(1)
[Command line code:1 Undefined variable $x]
[Command line code:1 Undefined variable $x]
[Command line code:1 Undefined variable $x]
string(1) "a"
int(0)
array(1) {
  [0]=>
  NULL
}"##, 0);
}

#[test]
fn undef_under_bridge_20() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[", basename($f), ":", $l, " ", $s, "]\n"; return true; }); define("D", sys_get_temp_dir() . "/phpr_r141_" . getmypid()); @mkdir(D); file_put_contents(D . "/unset.inc", '<?php unset($x);'); file_put_contents(D . "/name.inc", '<?php if (0) { $x = 1; }'); file_put_contents(D . "/rd.inc", '<?php echo $x; var_dump($x);'); file_put_contents(D . "/uinc.inc", '<?php unset($x); $x++; var_dump($x);'); file_put_contents(D . "/ucat.inc", '<?php unset($x); $x .= "b"; var_dump($x);'); file_put_contents(D . "/uidx.inc", '<?php unset($x); echo $x[0]; echo $x["k"];'); file_put_contents(D . "/uuse.inc", '<?php unset($x); $c = function() use ($x) { return $x; }; var_dump($c());'); file_put_contents(D . "/udyn.inc", '<?php unset($x); $n = "x"; echo $$n; var_dump($$n);'); file_put_contents(D . "/ufe.inc", '<?php unset($x); foreach ($x as $v) { echo $v; } echo "after\\n";'); file_put_contents(D . "/usil.inc", '<?php unset($x); var_dump(isset($x), empty($x), $x ?? "d", @$x); $x = 7;'); file_put_contents(D . "/uinck.inc", '<?php unset($x); $x["k"]++; var_dump($x);'); file_put_contents(D . "/uprop.inc", '<?php unset($x); echo $x->p; var_dump("s $x e");'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); function g($v) { var_dump($v); } function h(&$v) { $v = 9; } function f() { $GLOBALS["x"]++; } $x = 1; include D . "/unset.inc"; f(); var_dump($x); function k() { $x = 5; include D . "/unset.inc"; --$x; include D . "/rd.inc"; } k();"##, r##"[Command line code:1 Undefined global variable $x]
int(1)
[Command line code:1 Undefined variable $x]
[Command line code:1 Decrement on type null has no effect, this will change in the next major version of PHP]
NULL"##, 0);
}
