//! S-195 p.92 — "no crash": shutdown destructors see the globals and report what they throw, a generator behind
//! `__call`, a class-like naming itself as its supertype, by-reference builtins on a self-referential array, a
//! string offset from an out-of-range float. Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p92_no_crash_0() {
    check(r##"class T { function __destruct() { var_dump($GLOBALS["a"]); global $b; var_dump($b); $GLOBALS["c"] = 1; var_dump($GLOBALS["c"]); } } $a = 1; $b = 2; $t = new T;"##, r##"int(1)
int(2)
int(1)"##, 0);
}

#[test]
fn p92_no_crash_1() {
    check(r##"class T { function __destruct() { $GLOBALS["a"] = null; echo "d\n"; } } $a = [new T]; echo "end\n";"##, r##"end
d"##, 0);
}

#[test]
fn p92_no_crash_2() {
    check(r##"class T { function __destruct() { global $b; var_dump($b, $GLOBALS["a"]); } } $a = 1; $b = 2; $t = new T; exit(0);"##, r##"int(2)
int(1)"##, 0);
}

#[test]
fn p92_no_crash_3() {
    check(r##"class T { function __destruct() { global $b; var_dump($b); } } $b = 2; $t = new T; throw new Exception("x");"##, r##"Fatal error: Uncaught Exception: x in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1
int(2)"##, 255);
}

#[test]
fn p92_no_crash_4() {
    check(r##"class Test { function __destruct() { $GLOBALS["a"] = null; } } $a = [new Test]; $tmp = new Test; var_dump($a[0] = &$tmp);"##, r##"object(Test)#2 (0) {
}"##, 0);
}

#[test]
fn p92_no_crash_5() {
    check(r##"class L { public $n; function __construct($n) { $this->n = $n; } function __destruct() { global $log; $log[] = $this->n; echo implode(",", $log), "\n"; } } $log = []; $x = new L(1); $y = new L(2); $z = [new L(3), new L(4)]; $c = new L(5); $c->self = $c;"##, r##"Deprecated: Creation of dynamic property L::$self is deprecated in Command line code on line 1
2
2,1
2,1,3
2,1,3,4
2,1,3,4,5"##, 0);
}

#[test]
fn p92_no_crash_6() {
    check(r##"class W { function __destruct() { global $db; echo $db ? $db->name : "gone", "\n"; } } class Db { public $name = "db"; function __destruct() { echo "db closed\n"; } } $db = new Db; $w = new W;"##, r##"db
db closed"##, 0);
}

#[test]
fn p92_no_crash_7() {
    check(r##"class S { function __destruct() { echo count($GLOBALS["list"]), "\n"; $GLOBALS["list"][] = 9; echo count($GLOBALS["list"]), "\n"; debug_print_backtrace(); } } $list = [1, 2]; $s = new S; register_shutdown_function(function () { echo "shutdown ", count($GLOBALS["list"]), "\n"; });"##, r##"shutdown 2
2
3
#0 [internal function]: S->__destruct()"##, 0);
}

#[test]
fn p92_no_crash_8() {
    check(r##"function mk() { return new class { function __destruct() { global $g; echo "anon $g\n"; } }; } $g = "G"; $o = mk(); $p = [$o, mk()];"##, r##"anon G
anon G"##, 0);
}

#[test]
fn p92_no_crash_9() {
    check(r##"class E { function __destruct() { global $n; $n++; echo "n=$n\n"; if ($n < 3) { $GLOBALS["keep$n"] = new E; } } } $n = 0; $e = new E;"##, r##"n=1
n=2
n=3"##, 0);
}

#[test]
fn p92_no_crash_10() {
    check(r##"$s = "abc"; $s[1e100] = "x"; var_dump($s); $s[-1e100] = "y"; var_dump($s); $s[1.9] = "z"; var_dump($s);"##, r##"Warning: String offset cast occurred in Command line code on line 1
string(3) "xbc"

Warning: String offset cast occurred in Command line code on line 1
string(3) "ybc"

Warning: String offset cast occurred in Command line code on line 1
string(3) "yzc""##, 0);
}

#[test]
fn p92_no_crash_11() {
    check(r##"class A { public function __call($name, $args) { for ($i = 0; $i < 3; $i++) { yield $name => $i + $args[0]; } } static function __callStatic($n, $a) { yield from $a; return 7; } } $a = new A(); foreach ($a->gen(10) as $k => $n) { echo "$k=$n\n"; } $g = A::st(1, 2); foreach ($g as $v) { echo $v, "\n"; } echo $g->getReturn(), "\n"; var_dump($a->other(1) instanceof Generator);"##, r##"gen=10
gen=11
gen=12
1
2
7
bool(true)"##, 0);
}

#[test]
fn p92_no_crash_12() {
    check(r##"$a = new class { function __call($n, $x) { yield 1; yield 2; } }; $c = $a->foo(...); foreach ($c() as $v) echo $v; echo "\n"; echo implode(",", iterator_to_array(call_user_func([$a, "bar"]))), "\n";"##, r##"12
1,2"##, 0);
}

#[test]
fn p92_no_crash_13() {
    check(r##"echo "a\n"; interface I extends I {} echo "ok";"##, r##"a

Fatal error: Uncaught Error: Interface "I" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_14() {
    check(r##"echo "a\n"; class C extends C {} echo "ok";"##, r##"a

Fatal error: Uncaught Error: Class "C" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_15() {
    check(r##"echo "a\n"; class D implements D {} echo "ok";"##, r##"a

Fatal error: Uncaught Error: Interface "D" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_16() {
    check(r##"echo "a\n"; enum E implements E {} echo "ok";"##, r##"a

Fatal error: Uncaught Error: Interface "E" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_17() {
    check(r##"namespace N; echo "a\n"; class C extends C {} echo "ok";"##, r##"a

Fatal error: Uncaught Error: Class "N\C" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_18() {
    check(r##"namespace N; class C extends \C {} echo "ok";"##, r##"Fatal error: Uncaught Error: Class "C" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_19() {
    check(r##"namespace { class C {} } namespace N { class C extends \C {} echo get_parent_class(new C); }"##, r##"C"##, 0);
}

#[test]
fn p92_no_crash_20() {
    check(r##"try { eval("class S1 extends S1 {}"); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(class_exists("S1"));"##, r##"Class "S1" not found
bool(false)"##, 0);
}

#[test]
fn p92_no_crash_21() {
    check(r##"$a = [3, 1]; $a[] =& $a; arsort($a); echo count($a), "\n";"##, r##"3"##, 0);
}

#[test]
fn p92_no_crash_22() {
    check(r##"$a = [3, 1]; $a[] =& $a; sort($a); echo count($a), "\n"; array_push($a, 5); echo count($a), "\n"; echo array_pop($a), "\n";"##, r##"3
4
5"##, 0);
}

#[test]
fn p92_no_crash_23() {
    check(r##"function add(array &$l, $v) { array_push($l, $v); sort($l); return count($l); } $x = [3, 1]; echo add($x, 2), implode(",", $x), "\n"; $r =& $x; rsort($r); echo implode(",", $x), "\n"; array_unshift($r, 0); echo implode(",", $x), "\n"; shuffle($r); echo count($x), "\n"; echo array_shift($r) !== null ? "s" : "n", count($x), "\n";"##, r##"31,2,3
3,2,1
0,3,2,1
4
s3"##, 0);
}

#[test]
fn p92_no_crash_24() {
    check(r##"class A { function &__call($n, $a) { $x = 1; yield $x; } function __get($n) { return 1; } } foreach ((new A)->g() as &$v) { $v++; } echo "ok\n";"##, r##"ok"##, 0);
}

#[test]
fn p92_no_crash_25() {
    check(r##"class A { function __call($n, $a) { echo "start\n"; yield 1; } } $g = (new A)->m(); echo "made\n"; echo $g->current(), "\n";"##, r##"made
start
1"##, 0);
}

#[test]
fn p92_no_crash_26() {
    check(r##"class A { function __call($n, $a) { return [$n, $a]; } static function __callStatic($n, $a) { return $n; } } var_dump((new A)->x(1, 2)); echo A::y(), "\n";"##, r##"array(2) {
  [0]=>
  string(1) "x"
  [1]=>
  array(2) {
    [0]=>
    int(1)
    [1]=>
    int(2)
  }
}
y"##, 0);
}

#[test]
fn p92_no_crash_27() {
    check(r##"class T { function __destruct() { throw new Exception("x"); } } $t = new T; echo "e\n";"##, r##"e

Fatal error: Uncaught Exception: x in Command line code:1
Stack trace:
#0 [internal function]: T->__destruct()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_28() {
    check(r##"class T { function __destruct() { debug_print_backtrace(); echo (new Exception)->getTraceAsString(), "\n"; } } $t = new T; echo "e\n";"##, r##"e
#0 [internal function]: T->__destruct()
#0 [internal function]: T->__destruct()
#1 {main}"##, 0);
}

#[test]
fn p92_no_crash_29() {
    check(r##"class T { function __destruct() { f(); } } function f() { debug_print_backtrace(); var_dump(count(debug_backtrace())); } $t = new T; $u = [new T];"##, r##"#0 Command line code(1): f()
#1 [internal function]: T->__destruct()
int(2)
#0 Command line code(1): f()
#1 [internal function]: T->__destruct()
int(2)"##, 0);
}

#[test]
fn p92_no_crash_30() {
    check(r##"function f() { debug_print_backtrace(); var_dump(debug_backtrace()[1] ?? null); echo (new Exception)->getTraceAsString(), "\n"; } register_shutdown_function(function () { f(); });"##, r##"#0 Command line code(1): f()
#1 [internal function]: {closure:Command line code:1}()
array(2) {
  ["function"]=>
  string(29) "{closure:Command line code:1}"
  ["args"]=>
  array(0) {
  }
}
#0 Command line code(1): f()
#1 [internal function]: {closure:Command line code:1}()
#2 {main}"##, 0);
}

#[test]
fn p92_no_crash_31() {
    check(r##"function f() { var_dump(debug_backtrace()[1] ?? null); var_dump(count(debug_backtrace(0, 1)), isset(debug_backtrace(0, 1)[0]["file"])); } class T { function __destruct() { f(); } } $t = new T;"##, r##"array(5) {
  ["function"]=>
  string(10) "__destruct"
  ["class"]=>
  string(1) "T"
  ["object"]=>
  object(T)#1 (0) {
  }
  ["type"]=>
  string(2) "->"
  ["args"]=>
  array(0) {
  }
}
int(1)
bool(true)"##, 0);
}

#[test]
fn p92_no_crash_32() {
    check(r##"class T { function __destruct() { debug_print_backtrace(); } } function g() { $t = new T; } g(); $u = new T; $u = null; echo "e\n";"##, r##"#0 Command line code(1): T->__destruct()
#0 Command line code(1): T->__destruct()
e"##, 0);
}

#[test]
fn p92_no_crash_33() {
    check(r##"class T { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo $this->n, "\n"; if ($this->n == 2) throw new Exception("boom"); } } $a = new T(1); $b = new T(2); $c = new T(3); echo "e\n";"##, r##"e
3
2

Fatal error: Uncaught Exception: boom in Command line code:1
Stack trace:
#0 [internal function]: T->__destruct()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_34() {
    check(r##"class T { public $n; public $s; function __construct($n) { $this->n = $n; $this->s = $this; } function __destruct() { echo $this->n, "\n"; if ($this->n == 2) throw new Exception("boom"); } } $a = new T(1); $b = new T(2); $c = new T(3); echo "e\n";"##, r##"e
1
2

Fatal error: Uncaught Exception: boom in Command line code:1
Stack trace:
#0 [internal function]: T->__destruct()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_35() {
    check(r##"class T { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo $this->n, "\n"; if ($this->n == 2) exit(3); } } $a = new T(1); $b = new T(2); $c = new T(3); echo "e\n";"##, r##"e
3
2"##, 3);
}

#[test]
fn p92_no_crash_36() {
    check(r##"set_exception_handler(function ($e) { echo "handler ", $e->getMessage(), "\n"; }); class T { function __destruct() { throw new Exception("x"); } } $t = new T; echo "e\n";"##, r##"e
handler x"##, 0);
}

#[test]
fn p92_no_crash_37() {
    check(r##"class T { function __destruct() { try { throw new Exception("x"); } catch (Exception $e) { echo "caught\n"; } } } $t = new T; $u = new T; $u->s = $u;"##, r##"Deprecated: Creation of dynamic property T::$s is deprecated in Command line code on line 1
caught
caught"##, 0);
}

#[test]
fn p92_no_crash_38() {
    check(r##"class T { function __destruct() { echo "d\n"; } } register_shutdown_function(function () { debug_print_backtrace(); echo "sd\n"; }); $t = new T; throw new Exception("main");"##, r##"Fatal error: Uncaught Exception: main in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1
#0 [internal function]: {closure:Command line code:1}()
sd
d"##, 255);
}

#[test]
fn p92_no_crash_39() {
    check(r##"register_shutdown_function(function () { throw new Exception("x"); }); echo "e\n";"##, r##"e

Fatal error: Uncaught Exception: x in Command line code:1
Stack trace:
#0 [internal function]: {closure:Command line code:1}()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p92_no_crash_40() {
    check(r##"register_shutdown_function(function () { exit(3); }); register_shutdown_function(function () { echo "no\n"; }); echo "e\n";"##, r##"e"##, 3);
}

#[test]
fn p92_no_crash_41() {
    check(r##"set_exception_handler(function ($e) { echo "handler ", $e->getMessage(), "\n"; }); class T { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo $this->n, "\n"; throw new Exception("x" . $this->n); } } $a = new T(1); $b = new T(2); $c = new T(3); $c->s = $c; echo "e\n";"##, r##"Deprecated: Creation of dynamic property T::$s is deprecated in Command line code on line 1
e
2
handler x2
1
handler x1
3
handler x3"##, 0);
}

#[test]
fn p92_no_crash_42() {
    check(r##"class T { function __destruct() { exit(4); } } $t = new T; exit(2);"##, r##""##, 4);
}

#[test]
fn p92_no_crash_43() {
    check(r##"class T { function __destruct() { echo "d\n"; } } $t = new T; throw new Exception("m");"##, r##"Fatal error: Uncaught Exception: m in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1
d"##, 255);
}

#[test]
fn p92_no_crash_44() {
    check(r##"class T { function __destruct() { echo "d\n"; } } $t = new T; exit(7);"##, r##"d"##, 7);
}

#[test]
fn p92_no_crash_45() {
    check(r##"$a = [[3, 1]]; $a[0][] =& $a[0]; sort($a[0]); echo count($a[0]), "\n";"##, r##"3"##, 0);
}

#[test]
fn p92_no_crash_46() {
    check(r##"$o = new stdClass; $o->l = [3, 1]; $o->l[] =& $o->l; sort($o->l); echo count($o->l), "\n"; array_push($o->l, 4); echo count($o->l), "\n";"##, r##"3
4"##, 0);
}

#[test]
fn p92_no_crash_47() {
    check(r##"$a = ["k" => [2, 1]]; $r =& $a["k"]; $a["k"][] =& $r; rsort($a["k"]); echo count($a["k"]), "\n"; echo array_pop($a["k"]) === null ? "n" : "v", "\n";"##, r##"3
v"##, 0);
}

#[test]
fn p92_no_crash_48() {
    check(r##"class P { public static $s = [2, 1]; } P::$s[] =& P::$s; sort(P::$s); echo count(P::$s), "\n";"##, r##"3"##, 0);
}

#[test]
fn p92_no_crash_49() {
    check(r##"$o = new stdClass; $o->q = [3, 1, 2]; echo array_pop($o->q), array_shift($o->q), count($o->q), "\n"; $m = ["x" => ["b" => 2, "a" => 1]]; ksort($m["x"]); echo implode(",", array_keys($m["x"])), "\n"; $n = [[5, 4]]; $ref =& $n[0]; sort($n[0]); echo implode(",", $ref), "\n"; array_splice($o->q, 0, 1, [7, 8]); echo implode(",", $o->q), "\n"; preg_match("/b/", "abc", $o->m); echo $o->m[0], "\n";"##, r##"231
a,b
4,5
7,8
b"##, 0);
}
