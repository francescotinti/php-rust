//! S-195, lot 60: constants read where they run, self-referencing constants, typed by-reference returns, temporaries by reference, quiet offsets, parse tails, traces.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn closure_capturing_itself_dumps_recursion() {
    check(r##"$f = function() use (&$f) {}; var_dump($f); print_r($f); echo "\n";"##, r##"object(Closure)#1 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(1) {
    ["f"]=>
    *RECURSION*
  }
}
Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [f] => Closure Object
 *RECURSION*
        )

)"##, 0);
}

#[test]
fn parse_error_tails_inside_strings_and_group_use() {
    check(r##"foreach (['$x = "{$a b}";', '$x = "{$a[0] b}";', '$$ = 1;', 'use function A\{function b};', 'use const A\{const b, c};', 'use A\{function b, const c};', '$x = "{$a->b c}";'] as $c) { try { eval($c); echo "ok\n"; } catch (ParseError $e) { echo $e->getMessage(), "\n"; } }"##, r##"syntax error, unexpected identifier "b", expecting "->" or "?->" or "["
syntax error, unexpected identifier "b", expecting "->" or "?->" or "["
syntax error, unexpected token "=", expecting variable or "{" or "$"
syntax error, unexpected token "function", expecting identifier or namespaced name
syntax error, unexpected token "const", expecting identifier or namespaced name
ok
syntax error, unexpected identifier "c", expecting "->" or "?->" or "[""##, 0);
}

#[test]
fn closure_bound_to_an_object_without_scope_in_traces() {
    check(r##"$c = static fn() => 1; $c = function() { throw new Exception("x"); }; $b = Closure::bind($c, new stdClass, null); try { $b(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } $d = function() { return debug_backtrace()[0]["class"] ?? "none"; }; echo Closure::bind($d, new stdClass, null)(), "\n"; echo $d(), "\n";"##, r##"#0 Command line code(1): Closure->{closure:Command line code:1}()
#1 {main}
Closure
none"##, 0);
}

#[test]
fn undefined_class_constant_is_thrown_where_it_is_read() {
    check(r##"class A { const Z = 3; function f() { return A::NOPE; } static function g() { return self::NOPE2; } } class B extends A { function p() { return parent::NOPE3; } } class C { const X = self::Y; const I = D::NOPE4; } class D {} echo "start\n"; foreach ([fn() => C::X, fn() => C::I, fn() => (new A)->f(), fn() => A::g(), fn() => (new B)->p(), fn() => A::Z] as $f) { try { var_dump($f()); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"start
Error: Undefined constant self::Y
Error: Undefined constant D::NOPE4
Error: Undefined constant A::NOPE
Error: Undefined constant A::NOPE2
Error: Undefined constant A::NOPE3
int(3)"##, 0);
}

#[test]
fn self_referencing_class_constants_are_an_error() {
    check(r##"class A { const X = self::Y; const Y = self::X; } class Foo { const A = Foo::B; const B = Foo::A; } class S { const X = self::X; } class P { const A = Q::B; } class Q extends P { const B = P::A; } foreach ([fn() => A::X, fn() => A::Y, fn() => Foo::A, fn() => S::X, fn() => Q::B] as $f) { try { var_dump($f()); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Error: Cannot declare self-referencing constant self::Y
Error: Cannot declare self-referencing constant self::X
Error: Cannot declare self-referencing constant Foo::B
Error: Cannot declare self-referencing constant self::X
Error: Cannot declare self-referencing constant P::A"##, 0);
}

#[test]
fn constant_expression_frame_in_traces() {
    check(r##"class A { const X = self::Y; const W = self::V; const V = self::U; }
try { echo A::X; } catch (Error $e) { echo $e->getLine(), "\n", $e->getTraceAsString(), "\n"; }
try { echo A::W; } catch (Error $e) { echo $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
function f() { return A::X; }
try { f(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"1
#0 Command line code(2): [constant expression]()
#1 {main}
Undefined constant self::U
#0 Command line code(3): [constant expression]()
#1 {main}
#0 Command line code(4): [constant expression]()
#1 Command line code(5): f()
#2 {main}"##, 0);
}

#[test]
fn class_constants_named_by_their_own_class_still_resolve() {
    check(r##"class P { const OK = P::V + 1; const V = 2; private const H = 5; const I = P::H; const ARR = [P::V => P::OK]; } class Q extends P { const C = self::OK; const D = Q::C . "x"; } var_dump(P::OK, P::I, P::ARR, Q::C, Q::D);"##, r##"int(3)
int(5)
array(1) {
  [2]=>
  int(3)
}
int(3)
string(2) "3x""##, 0);
}

#[test]
fn uncaught_exception_whose_message_is_an_object() {
    check(r##"class M { function __toString() { return "Foobar"; } } class E extends Exception { function __construct() { $this->message = new M; } } throw new E;"##, r##"Fatal error: Uncaught E: Foobar in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn uncaught_exception_whose_message_has_no_string_form() {
    check(r##"class E extends Exception { function __construct() { $this->message = new stdClass; } } throw new E;"##, r##"Fatal error: Uncaught Error: Object of class stdClass could not be converted to string in [no active file]:0
Stack trace:
#0 [internal function]: Exception->__toString()
#1 {main}
  thrown in [no active file] on line 0"##, 255);
}

#[test]
fn uncaught_error_whose_message_has_no_string_form() {
    check(r##"class E extends Error { function __construct() { $this->message = new stdClass; } } throw new E;"##, r##"Fatal error: Uncaught Error: Object of class stdClass could not be converted to string in [no active file]:0
Stack trace:
#0 [internal function]: Error->__toString()
#1 {main}
  thrown in [no active file] on line 0"##, 255);
}

#[test]
fn spl_observer_and_subject_are_declared() {
    check(r##"class O implements SplObserver { function update(SplSubject $s): void { echo "upd\n"; } } class S implements SplSubject { private $o = []; function attach(SplObserver $o): void { $this->o[] = $o; } function detach(SplObserver $o): void {} function notify(): void { foreach ($this->o as $o) $o->update($this); } } $s = new S; $s->attach(new O); $s->notify(); var_dump(interface_exists("SplObserver"), (new ReflectionClass("SplSubject"))->isInternal(), $s instanceof SplSubject);"##, r##"upd
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn by_reference_function_with_a_return_type() {
    check(r##"function &t1(): int { return "5"; } function &t2(array &$in): array { return $in; } function &t4(): int { } function h() { return "7"; } function &t5(): int { return h(); } function &t6(): int { return "abc"; } function &t7(): ?int { static $s = "9"; return $s; } class K { public $p = "12"; function &m(): int { return $this->p; } static $sp = "3"; static function &s(): int { return self::$sp; } } function &t8(): int { $a = ["k" => "4"]; return $a["k"]; } function &t9(): iterable { yield 1; } $x = [1]; foreach (["t1", fn() => t2($x), "t4", "t5", "t6", "t7", fn() => (new K)->m(), fn() => K::s(), "t8", fn() => get_class(t9())] as $f) { try { var_dump(@$f()); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } var_dump(K::$sp); $k = new K; $r = &$k->m(); var_dump($k->p);"##, r##"int(5)
array(1) {
  [0]=>
  int(1)
}
TypeError: t4(): Return value must be of type int, none returned
int(7)
TypeError: t6(): Return value must be of type int, string returned
int(9)
int(12)
int(3)
int(4)
string(9) "Generator"
int(3)
int(12)"##, 0);
}

#[test]
fn by_reference_function_refuses_null_for_array() {
    check(r##"function &foo(array &$in): array { return null; } $a = [1, 2]; try { foo($a); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"foo(): Return value must be of type array, null returned"##, 0);
}

#[test]
fn by_reference_return_converts_the_variable_in_place() {
    check(r##"function test1(&$abc): string { return $abc; } function &test2(int $abc): string { return $abc; } function &test3(int &$abc): string { return $abc; } $a = 123; var_dump(@test1($a)); var_dump($a); var_dump(@test2($a)); var_dump($a); var_dump(test3($a)); var_dump($a);"##, r##"string(3) "123"
int(123)
string(3) "123"
int(123)
string(3) "123"
string(3) "123""##, 0);
}

#[test]
fn by_reference_function_without_type_is_unchanged() {
    check(r##"function &f() { return 5; } function &g() { static $s = "1"; return $s; } set_error_handler(function($n, $m) { echo "[$m]\n"; return true; }); $x = f(); var_dump($x); $y = &g(); $y .= "2"; var_dump(g());"##, r##"[Only variable references should be returned by reference]
int(5)
string(2) "12""##, 0);
}

#[test]
fn offset_of_a_temporary_sent_to_a_by_reference_callee() {
    check(r##"function g() { return [5, 6]; } function ff(&$r) {} $fn = function(&$ref) { $ref = 1; }; $m = "ff"; foreach ([fn() => $fn([0, 1][0]), fn() => $fn([0, 1]->prop), fn() => $fn(g()[0]), fn() => $fn("abc"[0]), fn() => $fn((1 + 2)[0]), fn() => $fn([[1]][0][0]), fn() => $fn(PHP_VERSION[0]), fn() => $m([0, 1][0])] as $i => $c) { try { @$c(); echo "$i ok\n"; } catch (Error $e) { echo "$i ", get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"0 Error: Cannot use temporary expression in write context
1 Error: Cannot use temporary expression in write context
2 ok
3 Error: Cannot use temporary expression in write context
4 Error: Cannot use temporary expression in write context
5 Error: Cannot use temporary expression in write context
6 Error: Cannot use temporary expression in write context
7 Error: Cannot use temporary expression in write context"##, 0);
}

#[test]
fn offset_of_a_temporary_sent_by_value_is_fine() {
    check(r##"$v = fn($x) => $x; var_dump($v([0, 1][1])); $w = "strlen"; var_dump($w("abc"[0])); $u = function($a, &$b) { $b = $a; }; $u([7][0], $z); var_dump($z);"##, r##"int(1)
int(1)
int(7)"##, 0);
}

#[test]
fn resource_offset_in_quiet_fetches() {
    check(r##"$a = [1 => "x", 2 => ""]; var_dump(isset($a[STDIN]), empty($a[STDIN]), $a[STDIN] ?? "d", isset($a[STDOUT]), empty($a[STDOUT]), $a[STDERR] ?? "d"); $s = "abc"; var_dump(isset($s[STDIN]), empty($s[STDIN])); $n = null; var_dump(isset($n[STDIN]), $n[STDIN] ?? "d");"##, r##"Warning: Resource ID#1 used as offset, casting to integer (1) in Command line code on line 1

Warning: Resource ID#1 used as offset, casting to integer (1) in Command line code on line 1

Warning: Resource ID#1 used as offset, casting to integer (1) in Command line code on line 1

Warning: Resource ID#2 used as offset, casting to integer (2) in Command line code on line 1

Warning: Resource ID#2 used as offset, casting to integer (2) in Command line code on line 1

Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
bool(true)
bool(false)
string(1) "x"
bool(true)
bool(true)
string(1) "d"
bool(false)
bool(true)
bool(false)
string(1) "d""##, 0);
}

#[test]
fn illegal_offset_in_isset_and_empty() {
    check(r##"$a = [1, 2]; $aa = ["x" => [1, 2]]; $s = "abc"; $n = null; foreach ([fn() => isset($a[[]]), fn() => isset($a[new stdClass]), fn() => empty($a[[]]), fn() => isset($aa["x"][[]]), fn() => isset($aa["nope"][[]]), fn() => isset($n[[]]), fn() => isset($s[[]]), fn() => empty($s[new stdClass]), fn() => isset($a[fn() => 1]), fn() => isset($aa[[]]["x"]), fn() => isset($a[1][[]]), fn() => isset($a[0]), fn() => empty($aa["x"][1])] as $i => $c) { try { echo $i, " "; var_dump($c()); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"0 TypeError: Cannot access offset of type array in isset or empty
1 TypeError: Cannot access offset of type stdClass in isset or empty
2 TypeError: Cannot access offset of type array in isset or empty
3 TypeError: Cannot access offset of type array in isset or empty
4 bool(false)
5 bool(false)
6 bool(false)
7 bool(true)
8 TypeError: Cannot access offset of type Closure in isset or empty
9 TypeError: Cannot access offset of type array on array
10 bool(false)
11 bool(true)
12 bool(false)"##, 0);
}
