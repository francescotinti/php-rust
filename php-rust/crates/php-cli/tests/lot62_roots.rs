//! S-195, lot 62: writes through a call that returns by reference, isset($GLOBALS), unserialize into a readonly class, nullsafe inside a dynamic static member name, array_merge_recursive on a full array.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn write_through_a_call_that_returns_by_reference() {
    check(r##"class F { static $x = []; public $p = [1]; public int $n = 1; function &a() { self::$x = [1,2,3]; return self::$x; } function &q() { return $this->p; } function v() { return [1]; } function &nn() { return $this->n; } } function &g() { static $s = [1,2]; return $s; } function h() { return [1,2]; } $f = new F; $f->a()[0] = 2; var_dump(F::$x); $f->q()[] = 5; g()[1] = 9; var_dump(g()); $f->v()[0] = 3; h()[0] = 4; var_dump(h()); $f->q()[0]++; $f->q()['k']['j'] = 1; $f->q()['m'] ??= 7; $f->q()['m'] ??= 8; var_dump($f->p); unset($f->q()['m']); var_dump(isset($f->p['m'])); $c = function &() use ($f) { return $f->p; }; $c()[0] = 'c'; var_dump($f->p[0]); $n = 'g'; $n()[0] = 'dyn'; var_dump(g()[0]); for ($i = 0; $i < 3; $i++) { g()[] = $i; h()[] = $i; } var_dump(count(g())); try { $f->nn()[0] = 1; } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } $s = 'str'; (function &() use (&$s) { return $s; })()[0] = 'S'; var_dump($s);"##, r##"array(3) {
  [0]=>
  int(2)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(9)
}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
array(4) {
  [0]=>
  int(2)
  [1]=>
  int(5)
  ["k"]=>
  array(1) {
    ["j"]=>
    int(1)
  }
  ["m"]=>
  int(7)
}
bool(false)
string(1) "c"
string(3) "dyn"
int(5)
Error: Cannot use a scalar value as an array
string(3) "Str""##, 0);
}

#[test]
fn temporaries_after_a_write_through_a_reference() {
    check(r##"function &g() { static $s = [1,2]; return $s; } function h() { return ['h']; } function k() { return new ArrayObject([1]); } g()[0] = 'a'; $x = h(); $x[0] = 'x'; k()[0] = 9; h()[0] = 'lost'; $y = k(); $y[] = 2; var_dump(g(), $x, h(), count($y)); foreach ([1, 2] as $i) { g()[] = $i; $t = h(); $t[] = $i; } var_dump(g(), $t);"##, r##"array(2) {
  [0]=>
  string(1) "a"
  [1]=>
  int(2)
}
array(1) {
  [0]=>
  string(1) "x"
}
array(1) {
  [0]=>
  string(1) "h"
}
int(2)
array(4) {
  [0]=>
  string(1) "a"
  [1]=>
  int(2)
  [2]=>
  int(1)
  [3]=>
  int(2)
}
array(2) {
  [0]=>
  string(1) "h"
  [1]=>
  int(2)
}"##, 0);
}

#[test]
fn isset_and_empty_of_the_symbol_table() {
    check(r##"var_dump(isset($GLOBALS), isset($GLOBALS[1]), empty($GLOBALS), isset($GLOBALS['argv']), isset($GLOBALS, $argv), isset($nope, $GLOBALS)); function f() { var_dump(isset($GLOBALS), empty($GLOBALS), isset($GLOBALS['argc'])); $n = 'GLOBALS'; var_dump(isset($$n)); } f(); var_dump(isset($GLOBALS[1]->$GLOBALS), isset($GLOBALS['GLOBALS'])); $x = 1; var_dump(isset($GLOBALS['x']), isset($GLOBALS['x'][0]), empty($GLOBALS['x']));"##, r##"bool(true)
bool(false)
bool(false)
bool(true)
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)
bool(false)
bool(false)
bool(false)
bool(true)
bool(false)
bool(false)"##, 0);
}

#[test]
fn unserialize_into_a_readonly_class() {
    check(r##"readonly class C {} #[AllowDynamicProperties] class E {} readonly class R { public function __construct(public int $a = 1, protected ?string $b = null, private array $c = []) {} } readonly class U { public int $a; function __unserialize($d) { echo "uns ", json_encode($d), "\n"; } } foreach (['O:1:"C":1:{s:1:"x";b:1;}', 'O:1:"E":1:{s:1:"x";b:1;}', 'O:1:"C":0:{}', serialize(new R(5, 'b', [1])), 'O:1:"R":2:{s:1:"a";i:2;s:3:"dyn";i:1;}', 'O:1:"U":2:{s:1:"a";i:2;s:3:"dyn";i:1;}', 'O:1:"R":1:{s:4:"' . "\0*\0" . 'b";s:1:"q";}', 'O:1:"R":1:{s:4:"' . "\0X\0" . 'c";a:0:{}}'] as $s) { try { $v = unserialize($s); echo get_class($v), ' ', count((array) $v), "\n"; } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }"##, r##"Error: Cannot create dynamic property C::$x
E 1
C 0
R 3
Error: Cannot create dynamic property R::$dyn
uns {"a":2,"dyn":1}
U 0
R 1
Error: Cannot create dynamic property R::$c"##, 0);
}

#[test]
fn nullsafe_inside_a_dynamic_static_member_name() {
    check(r##"class Test { static $s = 1; static function m() { return new stdClass; } } $null = null; $o = new stdClass; $o->foo = 's'; $o->mm = 'm'; function t($f) { try { var_dump($f()); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } t(fn() => Test::${$null?->foo}->bar); t(fn() => Test::{$null?->foo}()->bar); t(fn() => Test::${$o?->foo}); t(fn() => get_class(Test::{$o?->mm}())); t(fn() => $null?->x->y); $cls = 'Test'; t(fn() => $cls::{$null?->foo}()); t(fn() => Test::{$null?->foo}(...[]));"##, r##"Error: Access to undeclared static property Test::$
Error: Method name must be a string
int(1)
string(8) "stdClass"
NULL
Error: Method name must be a string
Error: Method name must be a string"##, 0);
}

#[test]
fn array_merge_recursive_refuses_a_full_array() {
    check(r##"function t($f) { try { var_dump($f()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } t(fn() => array_merge_recursive(['' => [PHP_INT_MAX => null]], ['' => [null]])); t(fn() => array_merge_recursive(['foo' => [PHP_INT_MAX => null]], ['foo' => 'aa'])); t(fn() => array_merge_recursive([PHP_INT_MAX => 1], [2])); t(fn() => array_merge_recursive(['a' => 1], ['a' => 2], ['a' => [3, 'k' => 4]], ['a' => ['k' => 5]])); t(fn() => array_merge_recursive(['a' => 'str'], ['a' => [PHP_INT_MAX => 1]])); t(fn() => array_merge_recursive(['a' => null], ['a' => null]));"##, r##"Error: Cannot add element to the array as the next element is already occupied
Error: Cannot add element to the array as the next element is already occupied
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
array(1) {
  ["a"]=>
  array(4) {
    [0]=>
    int(1)
    [1]=>
    int(2)
    [2]=>
    int(3)
    ["k"]=>
    array(2) {
      [0]=>
      int(4)
      [1]=>
      int(5)
    }
  }
}
array(1) {
  ["a"]=>
  array(2) {
    [0]=>
    string(3) "str"
    [1]=>
    int(1)
  }
}
array(1) {
  ["a"]=>
  array(2) {
    [0]=>
    NULL
    [1]=>
    NULL
  }
}"##, 0);
}
