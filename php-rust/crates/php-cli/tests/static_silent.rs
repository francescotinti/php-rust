//! S-195, S-195 cure 104: a static property is read in silence under isset(), empty() and ??
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn static_silent_0() {
    check(r##"class C { public static $s; public static $t = 0; } var_dump(isset(C::$s), isset(C::$t), isset(C::$nope));"##, r##"bool(false)
bool(true)
bool(false)"##, 0);
}

#[test]
fn static_silent_1() {
    check(r##"class C { private static $p = 1; protected static $q = 1; } var_dump(isset(C::$p), isset(C::$q));"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn static_silent_2() {
    check(r##"try { var_dump(isset(Nope::$x)); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Class "Nope" not found"##, 0);
}

#[test]
fn static_silent_3() {
    check(r##"$c = "C"; class C { public static $a = ["k" => null, "j" => 1]; } var_dump(isset($c::$a), isset($c::$a["k"]), isset($c::$a["j"]), isset(C::$a["j"]), isset(C::$a["z"]["y"]));"##, r##"bool(true)
bool(false)
bool(true)
bool(true)
bool(false)"##, 0);
}

#[test]
fn static_silent_4() {
    check(r##"class C { public static $o; } C::$o = new stdClass; C::$o->p = 1; var_dump(isset(C::$o->p), isset(C::$o->q), isset(C::$o, C::$o->p));"##, r##"bool(true)
bool(false)
bool(true)"##, 0);
}

#[test]
fn static_silent_5() {
    check(r##"$n = "s"; class C { public static $s = 1; } var_dump(isset(C::$$n), isset(C::${"zz"}));"##, r##"bool(true)
bool(false)"##, 0);
}

#[test]
fn static_silent_6() {
    check(r##"class C { public static $s = 1; } var_dump(isset(C::$s, C::$nope), isset($u, C::$s), !isset(C::$s));"##, r##"bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn static_silent_7() {
    check(r##"class C { public static $s = 1; } function f() { return isset(C::$s) && isset(\C::$s); } var_dump(f()); if (isset(C::$s)) echo "y";"##, r##"bool(true)
y"##, 0);
}

#[test]
fn static_silent_8() {
    check(r##"class C { public static $s = 1; private static $p = 2; static function f() { return [isset(C::$p), isset(self::$p), isset(static::$s)]; } } var_dump(C::f());"##, r##"array(3) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
}"##, 0);
}

#[test]
fn static_silent_9() {
    check(r##"class C { public static $s = 0; public static $e = []; } var_dump(empty(C::$s), empty(C::$e), empty(C::$nope), empty(C::$e["k"]));"##, r##"bool(true)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn static_silent_10() {
    check(r##"namespace N; class C { public static $s = 1; } var_dump(isset(C::$s), isset(\N\C::$s), isset(namespace\C::$s));"##, r##"bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn static_silent_11() {
    check(r##"class C { public static $s = 1; } unset($x); var_dump(isset(C::$s) ? "a" : "b"); $f = fn() => isset(C::$s); var_dump($f());"##, r##"string(1) "a"
bool(true)"##, 0);
}

#[test]
fn static_silent_12() {
    check(r##"class C { private static $p = 1; public static $s; public static $a = ["j" => 1]; } var_dump(C::$nope ?? "d", C::$p ?? "d", C::$s ?? "d", C::$a["j"] ?? "d", C::$a["z"]["y"] ?? "d");"##, r##"string(1) "d"
string(1) "d"
string(1) "d"
int(1)
string(1) "d""##, 0);
}

#[test]
fn static_silent_13() {
    check(r##"try { var_dump(Nope::$x ?? 1); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Class "Nope" not found"##, 0);
}

#[test]
fn static_silent_14() {
    check(r##"$c = "C"; $n = "s"; class C { public static $s = 1; } var_dump($c::$s ?? "d", C::$$n ?? "d", C::${"zz"} ?? "d", $c::$zz ?? "d");"##, r##"int(1)
int(1)
string(1) "d"
string(1) "d""##, 0);
}

#[test]
fn static_silent_15() {
    check(r##"class C { public static $s = 1; } function f() { echo "f"; return "C"; } function n() { echo "n"; return "s"; } var_dump(isset(f()::$s), f()::$s ?? 0, isset(C::${n()}), C::${n()} ?? 0, empty(f()::${n()}));"##, r##"ffnnfnbool(true)
int(1)
bool(true)
int(1)
bool(false)"##, 0);
}

#[test]
fn static_silent_16() {
    check(r##"class C { public static $s; public static $a = []; } C::$s ??= 5; C::$a["k"] ??= 6; var_dump(C::$s, C::$a); C::$s ??= 9; var_dump(C::$s);"##, r##"int(5)
array(1) {
  ["k"]=>
  int(6)
}
int(5)"##, 0);
}

#[test]
fn static_silent_17() {
    check(r##"class C { private static $p = 1; static function f() { return [isset(C::$p), C::$p ?? "d", empty(C::$p), (fn() => isset(self::$p))()]; } } var_dump(C::f(), isset(C::$p));"##, r##"array(4) {
  [0]=>
  bool(true)
  [1]=>
  int(1)
  [2]=>
  bool(false)
  [3]=>
  bool(true)
}
bool(false)"##, 0);
}

#[test]
fn static_silent_18() {
    check(r##"class P { protected static $q = 2; private static $r = 3; } class C extends P { static function f() { return [isset(P::$q), isset(P::$r), isset(static::$q), parent::$r ?? "d"]; } } var_dump(C::f());"##, r##"array(4) {
  [0]=>
  bool(true)
  [1]=>
  bool(false)
  [2]=>
  bool(true)
  [3]=>
  string(1) "d"
}"##, 0);
}

#[test]
fn static_silent_19() {
    check(r##"class C { public static $o = null; public static $arr = [0, "", null]; } var_dump(isset(C::$o->p->q), C::$o->p ?? "d", isset(C::$arr[0]), isset(C::$arr[2]), empty(C::$arr[1]), C::$arr[5] ?? "d");"##, r##"bool(false)
string(1) "d"
bool(true)
bool(false)
bool(true)
string(1) "d""##, 0);
}

#[test]
fn static_silent_20() {
    check(r##"spl_autoload_register(function ($c) { echo "load $c\n"; }); var_dump(class_exists("Z", false)); try { var_dump(isset(Z::$x)); } catch (Error $e) { echo $e->getMessage(); }"##, r##"bool(false)
load Z
Class "Z" not found"##, 0);
}

#[test]
fn static_silent_21() {
    check(r##"class C { public static $s = false; public static $z = "0"; } var_dump(isset(C::$s), empty(C::$s), empty(C::$z), C::$s ?? "d", isset(C::$s, C::$z), isset(C::$s, C::$none));"##, r##"bool(true)
bool(true)
bool(true)
bool(false)
bool(true)
bool(false)"##, 0);
}

#[test]
fn static_silent_22() {
    check(r##"class C { public static $s = 1; } $o = new C; var_dump(isset($o::$s), $o::$s ?? 0, isset($o::$zz), empty($o::$zz)); echo isset(C::$s) ? "set" : "unset", C::$zz ?? C::$s;"##, r##"bool(true)
int(1)
bool(false)
bool(true)
set1"##, 0);
}

#[test]
fn static_silent_23() {
    check(r##"enum E { case A; const X = 1; } var_dump(isset(E::$x), E::$x ?? "d"); interface I {} var_dump(isset(I::$x));"##, r##"bool(false)
string(1) "d"
bool(false)"##, 0);
}
