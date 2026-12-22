//! S-195, lot 32: scope builtins refused through a name, relative array callables, mixed with no return, the constant-expression frame
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn d1() {
    check(r##"function t(){ $a=1; $b=2; return compact("a","b"); } var_dump(t());"##, r##"array(2) {
  ["a"]=>
  int(1)
  ["b"]=>
  int(2)
}"##, 0);
}

#[test]
fn d2() {
    check(r##"namespace N; function t(){ $a=1; return compact("a"); } \var_dump(t()); function u(){ extract(["z"=>5]); return $z; } \var_dump(u());"##, r##"array(1) {
  ["a"]=>
  int(1)
}
int(5)"##, 0);
}

#[test]
fn d3() {
    check(r##"function t(){ $f="compact"; try { return $f("a"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(33) "Cannot call compact() dynamically""##, 0);
}

#[test]
fn d4() {
    check(r##"function t(){ $f="\\extract"; try { return $f(["a"=>1]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(33) "Cannot call extract() dynamically""##, 0);
}

#[test]
fn d5() {
    check(r##"function t(){ try { return array_map("func_get_args", [1]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(52) "func_get_args() expects exactly 0 arguments, 1 given""##, 0);
}

#[test]
fn d6() {
    check(r##"function t(){ try { return call_user_func("func_num_args"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"int(0)"##, 0);
}

#[test]
fn d7() {
    check(r##"function t(){ try { return call_user_func_array("get_defined_vars", []); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"array(0) {
}"##, 0);
}

#[test]
fn d8() {
    check(r##"function t(){ $f = extract(...); try { return $f(["a"=>1]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(33) "Cannot call extract() dynamically""##, 0);
}

#[test]
fn d9() {
    check(r##"function t(){ $f = "strlen"; return $f("abc"); } var_dump(t()); var_dump(array_map("strtoupper", ["a"]), call_user_func("count", [1,2]));"##, r##"int(3)
array(1) {
  [0]=>
  string(1) "A"
}
int(2)"##, 0);
}

#[test]
fn d10() {
    check(r##"function t(...$x){ $f="EXTRACT"; try { $f([]); } catch (Error $e) { echo $e->getMessage(), "\n"; } $g="Func_Get_Arg"; try { $g(0); } catch (Error $e) { echo $e->getMessage(), "\n"; } } t(1);"##, r##"Cannot call extract() dynamically
Cannot call func_get_arg() dynamically"##, 0);
}

#[test]
fn d12() {
    check(r##"function t(){ $a=1; return func_get_args(); } var_dump(t(1,2)); function u(){ return func_num_args() + func_get_arg(0); } var_dump(u(5)); function v(){ $q=1; return get_defined_vars(); } var_dump(v());"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
int(6)
array(1) {
  ["q"]=>
  int(1)
}"##, 0);
}

#[test]
fn d13() {
    check(r##"function t(){ try { return usort($GLOBALS["x"], "compact"); } catch (Error $e) { return $e->getMessage(); } } $x=[2,1]; var_dump(t());"##, r##"string(33) "Cannot call compact() dynamically""##, 0);
}

#[test]
fn m1() {
    check(r##"function f(): mixed { return 1; } var_dump(f()); function g(): mixed { return null; } var_dump(g()); function h(): mixed { if (rand(0,0)) { return 2; } return "x"; } var_dump(h());"##, r##"int(1)
NULL
string(1) "x""##, 0);
}

#[test]
fn m2() {
    check(r##"function g(): mixed { yield 1; } foreach (g() as $v) var_dump($v); var_dump(g()->getReturn ?? 0);"##, r##"int(1)
int(0)"##, 0);
}

#[test]
fn m3() {
    check(r##"function &r(): mixed { static $a = 1; return $a; } $x = &r(); var_dump($x);"##, r##"int(1)"##, 0);
}

#[test]
fn m4() {
    check(r##"class A { function m(): mixed {} static function s(): mixed { return 3; } } try { (new A)->m(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } var_dump(A::s());"##, r##"A::m(): Return value must be of type mixed, none returned
int(3)"##, 0);
}

#[test]
fn m5() {
    check(r##"$f = function(): mixed {}; try { $f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $g = fn(): mixed => 5; var_dump($g());"##, r##"{closure:Command line code:1}(): Return value must be of type mixed, none returned
int(5)"##, 0);
}

#[test]
fn m6() {
    check(r##"function f(): mixed { if (func_num_args()) { return 1; } } try { var_dump(f(1)); f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"int(1)
f(): Return value must be of type mixed, none returned"##, 0);
}

#[test]
fn m7() {
    check(r##"function f(): mixed { try { return 1; } finally { echo "fin\n"; } } var_dump(f()); function g(): mixed { throw new Exception("x"); } try { g(); } catch (Exception $e) { echo "ok\n"; }"##, r##"fin
int(1)
ok"##, 0);
}

#[test]
fn m8() {
    check(r##"abstract class A { abstract function m(): mixed; } interface I { function n(): mixed; } class B extends A implements I { function m(): mixed { return 1; } function n(): mixed { return 2; } } var_dump((new B)->m(), (new B)->n());"##, r##"int(1)
int(2)"##, 0);
}

#[test]
fn m9() {
    check(r##"function f(): mixed { foreach ([1] as $v) { return $v; } } var_dump(f()); function g(): mixed { while (true) { return 7; } } var_dump(g()); function h(): mixed { switch (1) { case 1: return 8; } } var_dump(h());"##, r##"int(1)
int(7)
int(8)"##, 0);
}

#[test]
fn r1() {
    check(r##"class A { function m(){ return "A::m"; } } class B extends A { function m(){ return "B::m"; } function t(){ return call_user_func([$this, "parent::m"]); } } var_dump((new B)->t());"##, r##"Deprecated: Callables of the form ["B", "parent::m"] are deprecated in Command line code on line 1
string(4) "A::m""##, 0);
}

#[test]
fn r2() {
    check(r##"class A { static function m(){ return static::class; } } class B extends A { static function m(){ return "B"; } } var_dump(call_user_func(["B", "parent::m"]), call_user_func(["B","self::m"]), call_user_func(["B","A::m"]));"##, r##"Deprecated: Callables of the form ["B", "parent::m"] are deprecated in Command line code on line 1

Deprecated: Callables of the form ["B", "self::m"] are deprecated in Command line code on line 1

Deprecated: Callables of the form ["B", "A::m"] are deprecated in Command line code on line 1
string(1) "A"
string(1) "B"
string(1) "A""##, 0);
}

#[test]
fn r3() {
    check(r##"class A { function m(){ return "A"; } } class B extends A {} $b = new B; var_dump(is_callable([$b, "parent::m"]), is_callable([$b, "parent::nope"]), is_callable([$b, "X::m"]), is_callable(["B","self::m"]));"##, r##"Deprecated: Callables of the form ["B", "parent::m"] are deprecated in Command line code on line 1

Deprecated: Callables of the form ["B", "parent::nope"] are deprecated in Command line code on line 1

Deprecated: Callables of the form ["B", "self::m"] are deprecated in Command line code on line 1
bool(true)
bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn r4() {
    check(r##"class A { function m(){ return "A"; } } class B extends A { function m(){ return "B"; } } $b = new B; var_dump(call_user_func([$b, "parent::m"]), call_user_func([$b, "A::m"]), array_map([$b,"parent::m"], [1]));"##, r##"Deprecated: Callables of the form ["B", "parent::m"] are deprecated in Command line code on line 1

Deprecated: Callables of the form ["B", "A::m"] are deprecated in Command line code on line 1

Deprecated: Callables of the form ["B", "parent::m"] are deprecated in Command line code on line 1
string(1) "A"
string(1) "A"
array(1) {
  [0]=>
  string(1) "A"
}"##, 0);
}

#[test]
fn r5() {
    check(r##"class A {} class B extends A {} try { call_user_func([new B, "parent::nope"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { call_user_func(["A", "parent::m"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"Deprecated: Callables of the form ["B", "parent::nope"] are deprecated in Command line code on line 1
call_user_func(): Argument #1 ($callback) must be a valid callback, class A does not have a method "nope"
call_user_func(): Argument #1 ($callback) must be a valid callback, cannot access "parent" when current class scope has no parent"##, 0);
}

#[test]
fn r6() {
    check(r##"class A { private function p(){ return "p"; } protected function q(){ return "q"; } } class B extends A {} try { call_user_func([new B, "parent::p"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { call_user_func([new B, "parent::q"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"Deprecated: Callables of the form ["B", "parent::p"] are deprecated in Command line code on line 1
call_user_func(): Argument #1 ($callback) must be a valid callback, cannot access private method A::p()

Deprecated: Callables of the form ["B", "parent::q"] are deprecated in Command line code on line 1
call_user_func(): Argument #1 ($callback) must be a valid callback, cannot access protected method A::q()"##, 0);
}

#[test]
fn r7() {
    check(r##"class A { function m($x){ return "A$x"; } } class B extends A { function m($x){ return "B$x"; } } $c = [new B, "parent::m"]; var_dump($c(1));"##, r##"Fatal error: Uncaught Error: Call to undefined method B::parent::m() in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn r8() {
    check(r##"class A { function m(){ return get_class($this); } } class B extends A { function t(){ return [call_user_func([$this, "self::m"]), call_user_func([$this, "static::m"])]; } } class C extends B {} var_dump((new C)->t());"##, r##"Deprecated: Callables of the form ["C", "self::m"] are deprecated in Command line code on line 1

Deprecated: Callables of the form ["C", "static::m"] are deprecated in Command line code on line 1
array(2) {
  [0]=>
  string(1) "C"
  [1]=>
  string(1) "C"
}"##, 0);
}

#[test]
fn r9() {
    check(r##"class A { function m(){ return 1; } } var_dump(is_callable(["A","m"]), is_callable([new A,"m"]), call_user_func([new A,"m"]), is_callable("A::m"), is_callable([new A, "A::m"]));"##, r##"Deprecated: Callables of the form ["A", "A::m"] are deprecated in Command line code on line 1
bool(false)
bool(true)
int(1)
bool(false)
bool(true)"##, 0);
}

#[test]
fn r12() {
    check(r##"class A { static function m(){ return "A"; } } class B extends A { static function t(){ return [call_user_func("parent::m"), call_user_func(["parent","m"]), call_user_func("self::m")]; } } var_dump(B::t());"##, r##"Deprecated: Use of "parent" in callables is deprecated in Command line code on line 1

Deprecated: Use of "parent" in callables is deprecated in Command line code on line 1

Deprecated: Use of "self" in callables is deprecated in Command line code on line 1
array(3) {
  [0]=>
  string(1) "A"
  [1]=>
  string(1) "A"
  [2]=>
  string(1) "A"
}"##, 0);
}

#[test]
fn c1() {
    check(r##"class A { public $p = [1][0] + X; } const X = 2; var_dump((new A)->p);"##, r##"int(3)"##, 0);
}

#[test]
fn p1() {
    check(r##"function t(){ $f="func_num_args"; try { return call_user_func($f); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(39) "Cannot call func_num_args() dynamically""##, 0);
}

#[test]
fn p2() {
    check(r##"function t(){ try { return call_user_func("extract", ["a"=>1]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"int(1)"##, 0);
}

#[test]
fn p3() {
    check(r##"function t(){ $f="get_defined_vars"; try { return call_user_func_array($f, []); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(42) "Cannot call get_defined_vars() dynamically""##, 0);
}

#[test]
fn p4() {
    check(r##"function t(){ $f="func_get_args"; try { return call_user_func($f); } catch (Error $e) { return $e->getMessage(); } } var_dump(t(1,2));"##, r##"string(39) "Cannot call func_get_args() dynamically""##, 0);
}

#[test]
fn p5() {
    check(r##"function t(){ $f="compact"; $a=1; try { return call_user_func($f, "a"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(33) "Cannot call compact() dynamically""##, 0);
}

#[test]
fn p6() {
    check(r##"function t(){ $a=1; try { return array_map("compact", ["a"]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(33) "Cannot call compact() dynamically""##, 0);
}

#[test]
fn p7() {
    check(r##"function t(){ try { return array_map("func_num_args", []); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"array(0) {
}"##, 0);
}

#[test]
fn p8() {
    check(r##"function t(){ $f="func_get_arg"; try { return call_user_func($f, 0); } catch (Error $e) { return $e->getMessage(); } } var_dump(t(9));"##, r##"string(38) "Cannot call func_get_arg() dynamically""##, 0);
}

#[test]
fn p9() {
    check(r##"function t(){ $f = Closure::fromCallable("compact"); $a=1; try { return $f("a"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(33) "Cannot call compact() dynamically""##, 0);
}

#[test]
fn p10() {
    check(r##"function t(){ $f = func_get_args(...); try { return $f(); } catch (Error $e) { return $e->getMessage(); } } var_dump(t(1));"##, r##"string(39) "Cannot call func_get_args() dynamically""##, 0);
}

#[test]
fn p11() {
    check(r##"function t(){ $f="get_defined_vars"; $q=1; try { return call_user_func($f); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"string(42) "Cannot call get_defined_vars() dynamically""##, 0);
}

#[test]
fn p12() {
    check(r##"function t(){ $q=1; try { return call_user_func("get_defined_vars"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());"##, r##"array(1) {
  ["q"]=>
  int(1)
}"##, 0);
}

#[test]
fn p13() {
    check(r##"function t(){ try { return call_user_func("func_get_args"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t(4,5));"##, r##"array(2) {
  [0]=>
  int(4)
  [1]=>
  int(5)
}"##, 0);
}

#[test]
fn k1() {
    check(r##"class T implements Iterator { public $n=0; function valid(): bool { return $this->n<3; } function current(): mixed { return $this->n; } function next(): void { $this->n++; } function key(): mixed { echo "key "; return "k".$this->n; } function rewind(): void { $this->n=0; } } foreach (new T as $v) echo "$v\n"; foreach (new T as $k => $v) echo "$k=$v\n";"##, r##"0
1
2
key k0=0
key k1=1
key k2=2"##, 0);
}

#[test]
fn k2() {
    check(r##"class T implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator(["a"=>1,"b"=>2]); } } foreach (new T as $v) echo $v; foreach (new T as $k=>$v) echo $k,$v; foreach (new ArrayIterator([3,4]) as $v) echo $v;"##, r##"12a1b234"##, 0);
}

#[test]
fn k3() {
    check(r##"class T implements Iterator { public $n=0; function valid(): bool { return $this->n<2; } function current(): mixed { return $this->n; } function next(): void { $this->n++; } function key(): mixed { throw new Exception("key called"); } function rewind(): void { $this->n=0; } } foreach (new T as $v) echo "$v\n"; try { foreach (new T as $k=>$v) echo "$v\n"; } catch (Exception $e) { echo $e->getMessage(); }"##, r##"0
1
key called"##, 0);
}

#[test]
fn k5() {
    check(r##"$g = (function(){ yield "a"=>1; yield "b"=>2; })(); foreach ($g as $v) echo $v; $o = new ArrayObject([1,2]); foreach ($o as $v) echo $v; $s = new SplObjectStorage; $s[new stdClass]=1; foreach ($s as $v) echo get_class($v);"##, r##"1212stdClass"##, 0);
}
