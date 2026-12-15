//! S-195, S-195 cure 121: unset of a `global` alias in an included unit under a function drops the alias and leaves the global
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn unset_global_alias_0() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { include D . "/gu.inc"; var_dump($g ?? "ul"); } f(); var_dump($g ?? "ug"); f(); var_dump($g ?? "ug");"##, r##"string(2) "ul"
int(1)
string(2) "ul"
int(1)"##, 0);
}

#[test]
fn unset_global_alias_1() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { eval('global $g; unset($g);'); var_dump($g ?? "ul"); } f(); var_dump($g ?? "ug");"##, r##"string(2) "ul"
int(1)"##, 0);
}

#[test]
fn unset_global_alias_2() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { include D . "/gur.inc"; var_dump($g ?? "ul"); } f(); var_dump($g ?? "ug");"##, r##"int(5)
int(1)"##, 0);
}

#[test]
fn unset_global_alias_3() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { include D . "/gu2.inc"; var_dump($g ?? "ul"); } f(); var_dump($g ?? "ug");"##, r##"string(2) "ul"
int(1)"##, 0);
}

#[test]
fn unset_global_alias_4() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { global $g; include D . "/u.inc"; var_dump($g ?? "ul"); } f(); var_dump($g ?? "ug");"##, r##"string(2) "ul"
int(1)"##, 0);
}

#[test]
fn unset_global_alias_5() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { global $g; $g++; include D . "/ur.inc"; var_dump($g ?? "ul"); } f(); var_dump($g ?? "ug");"##, r##"int(5)
int(2)"##, 0);
}

#[test]
fn unset_global_alias_6() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { include D . "/gn.inc"; var_dump($fresh ?? "ul"); } f(); var_dump($fresh ?? "uf", $g);"##, r##"string(2) "ul"
int(1)
int(1)"##, 0);
}

#[test]
fn unset_global_alias_7() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { include D . "/tg.inc"; var_dump($g ?? "ul", $h ?? "uh"); } f(); var_dump($g ?? "ug", $h ?? "uh");"##, r##"string(2) "ul"
int(2)
int(1)
int(2)"##, 0);
}

#[test]
fn unset_global_alias_8() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; function f() { include D . "/dg.inc"; var_dump($g ?? "ul"); } f(); var_dump($g ?? "ug");"##, r##"string(2) "ul"
int(1)"##, 0);
}

#[test]
fn unset_global_alias_9() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; class C { function m() { include D . "/gu.inc"; var_dump($g ?? "ul"); } } (new C)->m(); var_dump($g ?? "ug");"##, r##"string(2) "ul"
int(1)"##, 0);
}

#[test]
fn unset_global_alias_10() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; $c = function() { eval('global $g; unset($g); $g = 7;'); var_dump($g ?? "ul"); }; $c(); var_dump($g ?? "ug");"##, r##"int(7)
int(1)"##, 0);
}

#[test]
fn unset_global_alias_11() {
    check(r##"define("D", sys_get_temp_dir() . "/phpr_r143_" . getmypid()); @mkdir(D); file_put_contents(D . "/gu.inc", '<?php global $g; unset($g);'); file_put_contents(D . "/gur.inc", '<?php global $g; unset($g); $g = 5;'); file_put_contents(D . "/gu2.inc", '<?php include __DIR__ . "/gu.inc";'); file_put_contents(D . "/u.inc", '<?php unset($g);'); file_put_contents(D . "/ur.inc", '<?php unset($g); $g = 5;'); file_put_contents(D . "/gn.inc", '<?php global $fresh; $fresh = 1; unset($fresh);'); file_put_contents(D . "/tg.inc", '<?php global $g, $h; unset($g); $h = 2;'); file_put_contents(D . "/dg.inc", '<?php $n = "g"; global $$n; unset($g);'); file_put_contents(D . "/ug.inc", '<?php unset($GLOBALS["g"]);'); register_shutdown_function(function() { foreach (glob(D . "/*") as $f) { unlink($f); } rmdir(D); }); $g = 1; include D . "/gu.inc"; var_dump($g ?? "ug"); $g = 2; function f() { include D . "/ug.inc"; } f(); var_dump($g ?? "ug");"##, r##"string(2) "ug"
string(2) "ug""##, 0);
}
