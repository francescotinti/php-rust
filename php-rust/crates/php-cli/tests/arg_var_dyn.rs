//! S-195, cure 128: `$$n` as a call argument reaches a by-reference parameter (functions, methods, builtins)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn arg_var_dyn_0() {
    check(r##"$n = "st"; $st = []; array_push($$n, 1, 2); array_pop($$n); echo count($st), "\n";"##, r##"1"##, 0);
}

#[test]
fn arg_var_dyn_1() {
    check(r##"$n = "arr"; $arr = [3, 1, 2]; sort($$n); echo implode(",", $arr), "\n";"##, r##"1,2,3"##, 0);
}

#[test]
fn arg_var_dyn_2() {
    check(r##"function f() { $n = "arr"; $arr = [3, 1, 2]; sort($$n); return implode(",", $arr); } echo f(), "\n";"##, r##"1,2,3"##, 0);
}

#[test]
fn arg_var_dyn_3() {
    check(r##"function inc(&$p) { $p++; } $n = "x"; $x = 1; inc($$n); echo $x, "\n";"##, r##"2"##, 0);
}

#[test]
fn arg_var_dyn_4() {
    check(r##"function setv(&$p) { $p = 5; } function g() { $n = "fresh"; setv($$n); return $fresh; } var_dump(g());"##, r##"int(5)"##, 0);
}

#[test]
fn arg_var_dyn_5() {
    check(r##"function setv(&$p) { $p = 5; } $n = "fresh"; setv($$n); var_dump($fresh);"##, r##"int(5)"##, 0);
}

#[test]
fn arg_var_dyn_6() {
    check(r##"$n = "m"; preg_match("/b/", "abc", $$n); var_dump($m);"##, r##"array(1) {
  [0]=>
  string(1) "b"
}"##, 0);
}

#[test]
fn arg_var_dyn_7() {
    check(r##"function setv(&$p) { $p = 5; } $n = "a"; $a = []; setv($$n["k"]); sort($$n); var_dump($a);"##, r##"array(1) {
  [0]=>
  int(5)
}"##, 0);
}

#[test]
fn arg_var_dyn_8() {
    check(r##"$n = "src"; $src = ["a" => 1]; extract($$n); echo $a, "\n";"##, r##"1"##, 0);
}

#[test]
fn arg_var_dyn_9() {
    check(r##"function setv(&$p) { $p = 5; } setv(${"dy" . "n"}); var_dump($dyn);"##, r##"int(5)"##, 0);
}

#[test]
fn arg_var_dyn_10() {
    check(r##"$n = "x"; $x = "12"; settype($$n, "integer"); var_dump($x);"##, r##"int(12)"##, 0);
}

#[test]
fn arg_var_dyn_11() {
    check(r##"$f = function (&$p) { $p = 3; }; $n = "z"; $f($$n); var_dump($z);"##, r##"int(3)"##, 0);
}

#[test]
fn arg_var_dyn_12() {
    check(r##"$n = "arr"; $arr = [1, 2, 3]; echo end($$n), reset($$n), next($$n), key($$n), "\n";"##, r##"3121"##, 0);
}

#[test]
fn arg_var_dyn_13() {
    check(r##"function setv(&$p) { $p = 5; } $n = "o"; $o = new stdClass; setv($$n->p); var_dump($o->p);"##, r##"int(5)"##, 0);
}

#[test]
fn arg_var_dyn_14() {
    check(r##"class K { function s(&$p) { $p = 7; } static function t(&$p) { $p = 8; } } $n = "v"; (new K)->s($$n); echo $v; K::t($$n); echo $v, "\n";"##, r##"78"##, 0);
}

#[test]
fn arg_var_dyn_15() {
    check(r##"$a = "b"; $b = "c"; $c = [2, 1]; sort($$$a); echo implode(",", $c), "\n";"##, r##"1,2"##, 0);
}

#[test]
fn arg_var_dyn_16() {
    check(r##"class K { public $p = [2, 1]; function m() { $n = "this"; sort($$n->p); return implode(",", $this->p); } } echo (new K)->m(), "\n";"##, r##"Fatal error: Uncaught Error: Cannot re-assign $this in Command line code:1
Stack trace:
#0 Command line code(1): K->m()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn arg_var_dyn_17() {
    check(r##"class C { function __construct(&$p) { $p = 9; } } $n = "cv"; new C($$n); var_dump($cv);"##, r##"int(9)"##, 0);
}

#[test]
fn arg_var_dyn_18() {
    check(r##"$n = "s"; $s = "a,b"; $r = explode(",", $$n); echo count($r), "\n";"##, r##"2"##, 0);
}

#[test]
fn arg_var_dyn_19() {
    check(r##"$F = sys_get_temp_dir() . "/c128_" . getmypid() . ".php"; file_put_contents($F, '<?php $n = "arr"; sort($$n); $m = "made"; preg_match("/b/", "abc", $$m);'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { $arr = [3, 1, 2]; include $F; echo implode(",", $arr), count($made), "\n"; } run($F);"##, r##"1,2,31"##, 0);
}

#[test]
fn arg_var_dyn_20() {
    check(r##"function setv(&$p) { $p = 5; } $n = "q"; setv(p: $$n); var_dump($q);"##, r##"int(5)"##, 0);
}

#[test]
fn arg_var_dyn_21() {
    check(r##"function rd($p) { return $p; } $n = "nope"; var_dump(rd($$n));"##, r##"Warning: Undefined variable $nope in Command line code on line 1
NULL"##, 0);
}

#[test]
fn arg_var_dyn_22() {
    check(r##"$n = "nope"; var_dump(strlen((string) $$n), is_null($$n)); var_dump(array_key_exists("nope", get_defined_vars()));"##, r##"Warning: Undefined variable $nope in Command line code on line 1

Warning: Undefined variable $nope in Command line code on line 1
int(0)
bool(true)
bool(false)"##, 0);
}

#[test]
fn arg_var_dyn_23() {
    check(r##"function rd($p) { return $p; } function g() { $n = "nope"; return rd($$n); } var_dump(g()); var_dump(isset($nope));"##, r##"Warning: Undefined variable $nope in Command line code on line 1
NULL
bool(false)"##, 0);
}

#[test]
fn arg_var_dyn_24() {
    check(r##"function rd($p) { $p[] = 1; return count($p); } $n = "a"; $a = [1]; echo rd($$n), count($a), "\n";"##, r##"21"##, 0);
}

#[test]
fn arg_var_dyn_25() {
    check(r##"function id(&$p) { $p .= "!"; return $p; } $n = "s"; $s = "a"; echo strtoupper(id($$n)), $s, "\n";"##, r##"A!a!"##, 0);
}

#[test]
fn arg_var_dyn_26() {
    check(r##"function setn(&$p) { $p = 1; return null; } $n = "z"; var_dump(setn($$n), $z);"##, r##"NULL
int(1)"##, 0);
}

#[test]
fn arg_var_dyn_27() {
    check(r##"function sw(&$a, &$b) { [$a, $b] = [$b, $a]; } $n = "x"; $m = "y"; $x = 1; $y = 2; sw($$n, $$m); echo $x, $y, "\n";"##, r##"21"##, 0);
}

#[test]
fn arg_var_dyn_28() {
    check(r##"function inc(&$p) { return ++$p; } $n = "c"; $c = 1; echo inc($$n) + inc($$n) * 2, $c, "\n";"##, r##"83"##, 0);
}

#[test]
fn arg_var_dyn_29() {
    check(r##"class K { static function s(&$p) { $p[] = 1; } } $n = "a"; K::s($$n); K::s($$n["k"]); var_dump($a);"##, r##"array(2) {
  [0]=>
  int(1)
  ["k"]=>
  array(1) {
    [0]=>
    int(1)
  }
}"##, 0);
}

#[test]
fn arg_var_dyn_30() {
    check(r##"function bad(&$p) { $p = 1; throw new Exception("e"); } $n = "t"; try { bad($$n); } catch (Exception $e) { echo "caught "; } var_dump($t); $t2 = "k"; bad2: echo "ok\n";"##, r##"caught int(1)
ok"##, 0);
}

#[test]
fn arg_var_dyn_31() {
    check(r##"$arr = [3, 1]; $n = "arr"; $f = function () use (&$arr) { $n = "arr"; sort($$n); }; $f(); echo implode(",", $arr), "\n";"##, r##"1,3"##, 0);
}

#[test]
fn arg_var_dyn_32() {
    check(r##"function g() { $n = "arr"; $arr = [2, 1]; sort($$n); yield implode(",", $arr); } foreach (g() as $v) echo $v, "\n";"##, r##"1,2"##, 0);
}

#[test]
fn arg_var_dyn_33() {
    check(r##"function cat($a, $b) { return "x"; } function c() { $n = "u"; return cat($$n, "5" . $$n); } c(); echo "|"; function c2() { $n = "u"; cat($$n, 1); return $$n; } var_dump(c2()); function c3() { $n = "u"; $$n ??= null; return [$$n, isset($$n)]; } var_dump(c3());"##, r##"Warning: Undefined variable $u in Command line code on line 1

Warning: Undefined variable $u in Command line code on line 1
|
Warning: Undefined variable $u in Command line code on line 1

Warning: Undefined variable $u in Command line code on line 1
NULL
array(2) {
  [0]=>
  NULL
  [1]=>
  bool(false)
}"##, 0);
}

#[test]
fn arg_var_dyn_34() {
    check(r##"function rd($p) { return $p; } function c() { $n = "u"; rd($$n); $$n = 4; rd($$n); return [$u, array_keys(get_defined_vars())]; } var_dump(c());"##, r##"Warning: Undefined variable $u in Command line code on line 1
array(2) {
  [0]=>
  int(4)
  [1]=>
  array(2) {
    [0]=>
    string(1) "n"
    [1]=>
    string(1) "u"
  }
}"##, 0);
}

#[test]
fn arg_var_dyn_35() {
    check(r##"class D { function __destruct() { echo "dtor "; } } function touch2(&$p) {} $n = "o"; $o = new D; touch2($$n); unset($o); echo "after\n";"##, r##"dtor after"##, 0);
}

#[test]
fn arg_var_dyn_36() {
    check(r##"function two($a, $b) { return $b; } $x = "X"; $y = "Y"; $n = "x"; var_dump(two($n = "y", $$n));"##, r##"string(1) "Y""##, 0);
}

#[test]
fn arg_var_dyn_37() {
    check(r##"class K { function m(&$p) { $p = 7; return $this; } } function mk() { echo "mk "; return new K; } function nm() { echo "nm "; return "v"; } mk()->m(${nm()}); echo $v, "\n";"##, r##"mk nm 7"##, 0);
}

#[test]
fn arg_var_dyn_38() {
    check(r##"class K { function m(&$p) { $p = 7; } } function mk() { global $n; $n = "w"; return new K; } $n = "v"; mk()->m($$n); var_dump(isset($v), $w);"##, r##"bool(false)
int(7)"##, 0);
}

#[test]
fn arg_var_dyn_39() {
    check(r##"function two($a, &$b) { $b = $a; } $arr = ["k" => 5]; $n = "v"; two($arr["k"] + 1, $$n); echo $v, "\n";"##, r##"6"##, 0);
}

#[test]
fn arg_var_dyn_40() {
    check(r##"function nm() { echo "nm "; return "v"; } function first() { echo "first "; return 1; } function two($a, $b) { return $a . $b; } $v = "V"; echo two(first(), ${nm()}), "\n";"##, r##"first nm 1V"##, 0);
}

#[test]
fn arg_var_dyn_41() {
    check(r##"function nm() { echo "nm "; return "v"; } function pk() { echo "pk "; return function (&$p) { $p = 3; }; } pk()(${nm()}); echo $v, "\n";"##, r##"pk nm 3"##, 0);
}
