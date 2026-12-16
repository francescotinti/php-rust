//! S-195, cure 129: the `static` variables of a closure do not outlive it through a reused object handle
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn closure_statics_0() {
    check(r##"function mk() { return function () { static $n = 0; return ++$n; }; } echo mk()(), mk()(), mk()(), "\n";"##, r##"111"##, 0);
}

#[test]
fn closure_statics_1() {
    check(r##"function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); echo $a(); $a = mk(); echo $a(); $a = mk(); echo $a(), "\n";"##, r##"111"##, 0);
}

#[test]
fn closure_statics_2() {
    check(r##"function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); $a(); unset($a); $o = new stdClass; unset($o); $b = mk(); echo $b(), "\n";"##, r##"1"##, 0);
}

#[test]
fn closure_statics_3() {
    check(r##"function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); $a(); $a(); unset($a); $b = mk(); echo $b(), "\n";"##, r##"1"##, 0);
}

#[test]
fn closure_statics_4() {
    check(r##"function t($f) { return $f(); } foreach ([1, 2, 3] as $k) { echo json_encode(t(function () use ($k) { static $once; return $once ??= $k; })), " "; } echo "\n";"##, r##"1 2 3"##, 0);
}

#[test]
fn closure_statics_5() {
    check(r##"$a = function () { static $n = 0; return ++$n; }; echo $a(), $a(); unset($a); $b = function () { static $m = 10; return ++$m; }; echo " ", $b(), "\n";"##, r##"12 11"##, 0);
}

#[test]
fn closure_statics_6() {
    check(r##"function mk() { return function () { static $n = 0; return ++$n; }; } for ($i = 0; $i < 3; $i++) { $a = mk(); echo $a(), $a(), " "; unset($a); } echo "\n";"##, r##"12 12 12"##, 0);
}

#[test]
fn closure_statics_7() {
    check(r##"class K { function mk() { return function () { static $n = 0; return ++$n; }; } } $k = new K; $a = $k->mk(); $a(); $a(); unset($a); $b = $k->mk(); echo $b(), "\n";"##, r##"1"##, 0);
}

#[test]
fn closure_statics_8() {
    check(r##"function mk() { return static function () { static $n = []; $n[] = 1; return count($n); }; } $a = mk(); $a(); $a(); $a = null; $b = mk(); echo $b(), "\n";"##, r##"1"##, 0);
}

#[test]
fn closure_statics_9() {
    check(r##"function mk() { return function () { static $o; $o ??= new stdClass; return spl_object_id($o); }; } $a = mk(); $x = $a(); unset($a); $b = mk(); $y = $b(); var_dump($x === $y);"##, r##"bool(true)"##, 0);
}

#[test]
fn closure_statics_10() {
    check(r##"function mk() { return function () { static $n = 0; yield ++$n; }; } $a = mk(); foreach ($a() as $v) echo $v; foreach ($a() as $v) echo $v; unset($a, $v); $b = mk(); foreach ($b() as $v) echo $v; echo "\n";"##, r##"121"##, 0);
}

#[test]
fn closure_statics_11() {
    check(r##"$f = function () { static $n = 0; return ++$n; }; $f(); $g = clone $f; echo $g(), $g(), " "; unset($g); $h = clone $f; echo $h(), "\n";"##, r##"23 2"##, 0);
}

#[test]
fn closure_statics_12() {
    check(r##"function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); $b = mk(); echo $a(), $a(), $b(), $a(), $b(), "\n";"##, r##"12132"##, 0);
}

#[test]
fn closure_statics_13() {
    check(r##"function f() { static $n = 0; return ++$n; } $o = new stdClass; unset($o); echo f(), f(), "\n";"##, r##"12"##, 0);
}
