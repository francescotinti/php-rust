//! S-195, cure 127: `$$n ?? d` reads the variable by name without the warning of an undefined variable
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn var_dyn_coalesce_0() {
    check(r##"$k = "x"; $x = 5; echo $$k ?? "d", "\n";"##, r##"5"##, 0);
}

#[test]
fn var_dyn_coalesce_1() {
    check(r##"echo ${"no" . "pe"} ?? "d", "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_2() {
    check(r##"$k = "nope"; echo $$k->p ?? "d", "\n"; $o = new stdClass; $o->p = 3; $k = "o"; echo $$k->p ?? "d", $$k->q ?? "e", "\n";"##, r##"d
3e"##, 0);
}

#[test]
fn var_dyn_coalesce_3() {
    check(r##"$k = "x"; $x = null; echo $$k ?? "d", "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_4() {
    check(r##"$a = "b"; $b = "c"; echo $$$a ?? "d", "\n"; $c = 9; echo $$$a ?? "d", "\n";"##, r##"d
9"##, 0);
}

#[test]
fn var_dyn_coalesce_5() {
    check(r##"function f() { $k = "nope"; return $$k ?? "d"; } echo f(), "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_6() {
    check(r##"$k = "nope"; echo $$k["a"] ?? "d", "\n"; $arr = ["a" => 1]; $k = "arr"; echo $$k["a"] ?? "d", $$k["zz"] ?? "e", "\n";"##, r##"d
1e"##, 0);
}

#[test]
fn var_dyn_coalesce_7() {
    check(r##"$k = "nope"; echo $$k ?? "d", "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_8() {
    check(r##"$k = "nope"; echo @$$k, "|"; echo $$k, "\n";"##, r##"|
Warning: Undefined variable $nope in Command line code on line 1"##, 0);
}

#[test]
fn var_dyn_coalesce_9() {
    check(r##"$k = "nope"; var_dump(isset($$k), empty($$k)); $nope = 0; var_dump(isset($$k), empty($$k));"##, r##"bool(false)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn var_dyn_coalesce_10() {
    check(r##"class K { public $p = 1; function m() { $k = "this"; return $$k->p ?? "d"; } } echo (new K)->m(), "\n";"##, r##"1"##, 0);
}

#[test]
fn var_dyn_coalesce_11() {
    check(r##"function f() { $k = "GLOBALS"; return ($$k)["zz"] ?? "d"; } echo f(), "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_12() {
    check(r##"$k = "nope"; echo ($$k ?? null) ?? "dd", "\n"; echo $$k ?? $$k ?? "ee", "\n";"##, r##"dd
ee"##, 0);
}

#[test]
fn var_dyn_coalesce_13() {
    check(r##"function f($v) { return $v; } $k = "nope"; echo f($$k ?? "d"), "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_14() {
    check(r##"function f() { $k = "u"; static $u; return $$k ?? "d"; } echo f(), "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_15() {
    check(r##"$k = "nope"; $$k ??= 4; echo $nope, "\n"; $$k ??= 5; echo $nope, "\n";"##, r##"4
4"##, 0);
}

#[test]
fn var_dyn_coalesce_16() {
    check(r##"$k = ["a"]; try { echo $$k ?? "d", "\n"; } catch (Throwable $e) { echo get_class($e), "\n"; }"##, r##"Warning: Array to string conversion in Command line code on line 1
d"##, 0);
}

#[test]
fn var_dyn_coalesce_17() {
    check(r##"class N { function __toString() { echo "ts "; return "nope"; } } $k = new N; echo $$k ?? "d", "\n";"##, r##"ts d"##, 0);
}

#[test]
fn var_dyn_coalesce_18() {
    check(r##"function g() { $k = "nope"; yield $$k ?? "d"; $nope = 4; yield $$k ?? "e"; } foreach (g() as $v) echo $v, " ";"##, r##"d 4"##, 0);
}

#[test]
fn var_dyn_coalesce_19() {
    check(r##"$F = sys_get_temp_dir() . "/c127_" . getmypid() . ".php"; file_put_contents($F, '<?php $k = "nope"; echo $$k ?? "d", "
";'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { include $F; } run($F);"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_20() {
    check(r##"$k = "nope"; echo isset($$k) ? $$k : "d", "\n";"##, r##"d"##, 0);
}

#[test]
fn var_dyn_coalesce_21() {
    check(r##"class K { private $p = 2; function m($k) { return $$k ?? "d"; } } echo (new K)->m("zz"), (new K)->m("k"), "\n";"##, r##"dk"##, 0);
}

#[test]
fn var_dyn_coalesce_22() {
    check(r##"$f = fn($k) => $$k ?? "d"; echo $f("zz"), $f("k"), "\n";"##, r##"dk"##, 0);
}

#[test]
fn var_dyn_coalesce_23() {
    check(r##"function n() { echo "n "; return "nope"; } echo ${n()} ?? "d", "\n";"##, r##"n d"##, 0);
}

#[test]
fn var_dyn_coalesce_24() {
    check(r##"$k = "nope"; var_dump(isset($$k) || ($$k ?? false)); var_dump(null === ($$k ?? null));"##, r##"bool(false)
bool(true)"##, 0);
}

#[test]
fn var_dyn_coalesce_25() {
    check(r##"$k = "arr"; $arr = ["a" => ["b" => null]]; echo $$k["a"]["b"] ?? "d", $$k["a"]["c"]["x"] ?? "e", "\n";"##, r##"de"##, 0);
}

#[test]
fn var_dyn_coalesce_26() {
    check(r##"$k = "nope"; $r = $$k ?? ($nope = 7); echo $r, $nope, "\n";"##, r##"77"##, 0);
}

#[test]
fn var_dyn_coalesce_27() {
    check(r##"function f() { $k = "_SERVER"; return is_array($$k ?? null) ? "arr" : "none"; } echo f(), "\n"; $k = "_SERVER"; echo is_array($$k ?? null) ? "arr" : "none", "\n";"##, r##"none
arr"##, 0);
}
