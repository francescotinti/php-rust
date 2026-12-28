//! S-195, lot 70: promoted by-reference constructor parameters; `namespace\true`; `get_defined_vars()` in the global scope; the halt offset; `method_exists` on an IteratorIterator.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_promoted_constructor_parameter_by_reference_shares_the_callers_variable() {
    check(r##"class A { function __construct(public array &$a, public &$b, protected int &$c = 0) {} function c() { return $this->c; } } $x = []; $y = 1; $z = 5; $o = new A($x, $y, $z); $x[] = 42; $y = 'two'; $z = 9; var_dump($o->a, $o->b, $o->c()); $o->a[] = 7; $o->b = 3; var_dump($x, $y); try { $z = 'str'; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } var_dump($z); class B { function __construct(public array $r, public int $v) {} } $q = [1]; $n = 2; $b = new B($q, $n); $q[] = 2; $n = 3; var_dump($b);"##, r##"array(1) {
  [0]=>
  int(42)
}
string(3) "two"
int(9)
array(2) {
  [0]=>
  int(42)
  [1]=>
  int(7)
}
int(3)
Cannot assign string to reference held by property A::$c of type int
int(9)
object(B)#3 (2) {
  ["r"]=>
  array(1) {
    [0]=>
    int(1)
  }
  ["v"]=>
  int(2)
}"##, 0);
}

#[test]
fn true_false_null_behind_a_namespace_are_ordinary_constants() {
    check(r##"namespace foo; define('foo\\true', 'test'); define('foo\\null', 'N'); function t($f) { try { \var_dump($f()); } catch (\Error $e) { echo $e->getMessage(), "\n"; } } t(fn() => true); t(fn() => TrUe); t(fn() => namespace\true); t(fn() => \true); t(fn() => namespace\TRUE); t(fn() => namespace\null); t(fn() => null); t(fn() => \NULL); t(fn() => \foo\true); t(fn() => namespace\false); t(fn() => foo\true); function f($x = namespace\true) { return $x; } t(fn() => f()); const K = namespace\true; t(fn() => K); class C { const D = namespace\null; } t(fn() => C::D);"##, r##"bool(true)
bool(true)
string(4) "test"
bool(true)
Undefined constant "foo\TRUE"
string(1) "N"
NULL
NULL
string(4) "test"
Undefined constant "foo\false"
Undefined constant "foo\foo\true"
string(4) "test"
string(4) "test"
string(1) "N""##, 0);
}

#[test]
fn get_defined_vars_in_the_global_scope_opens_with_what_the_sapi_put_there() {
    check(r##"var_dump(array_keys(get_defined_vars())); $x = 1; $k = array_keys(get_defined_vars()); var_dump(array_slice($k, 0, 3), end($k), is_array(get_defined_vars()['_SERVER']), get_defined_vars()['argc'] === count(get_defined_vars()['argv'])); function f() { $l = 1; return array_keys(get_defined_vars()); } var_dump(f()); $argc = 77; var_dump(get_defined_vars()['argc'], array_keys(get_defined_vars())[1]);"##, r##"array(7) {
  [0]=>
  string(4) "argv"
  [1]=>
  string(4) "argc"
  [2]=>
  string(4) "_GET"
  [3]=>
  string(5) "_POST"
  [4]=>
  string(7) "_COOKIE"
  [5]=>
  string(6) "_FILES"
  [6]=>
  string(7) "_SERVER"
}
array(3) {
  [0]=>
  string(4) "argv"
  [1]=>
  string(4) "argc"
  [2]=>
  string(4) "_GET"
}
string(1) "x"
bool(true)
bool(true)
array(1) {
  [0]=>
  string(1) "l"
}
int(77)
string(4) "argc""##, 0);
}

#[test]
fn the_halt_offset_counts_the_shebang_line_and_the_newline_after_the_closing_tag() {
    check(r##"$f = sys_get_temp_dir() . '/phpr_lot70_halt_' . getmypid() . '.php'; register_shutdown_function(function () use ($f) { @unlink($f); }); foreach (["#!/usr/bin/env php\n<?php\nreturn __COMPILER_HALT_OFFSET__;\n__halt_compiler() ?>\nDATA", "<?php\nreturn __COMPILER_HALT_OFFSET__;\n__halt_compiler();DATA", "<?php\nreturn __COMPILER_HALT_OFFSET__;\n__halt_compiler() ?>\r\nDATA", "#!x\n<?php\nreturn __COMPILER_HALT_OFFSET__;\n__halt_compiler();DATA"] as $src) { file_put_contents($f, $src); ob_start(); $o = include $f; ob_end_clean(); var_dump($o, substr($src, $o)); }"##, r##"int(79)
string(4) "DATA"
int(57)
string(4) "DATA"
int(61)
string(4) "DATA"
int(61)
string(4) "DATA""##, 0);
}

#[test]
fn method_exists_on_an_iteratoriterator_sees_the_inner_iterator() {
    check(r##"$it = new IteratorIterator(new ArrayIterator([1, 2, 3])); var_dump(method_exists($it, 'offsetGet'), method_exists($it, 'count'), method_exists($it, 'nope'), is_callable([$it, 'offsetGet']), method_exists('IteratorIterator', 'offsetGet'), $it->offsetGet(0), $it->count()); try { $it->nope(); } catch (Error $e) { echo $e->getMessage(), "\n"; } class My extends IteratorIterator {} $m = new My(new IteratorIterator(new ArrayIterator([5]))); var_dump(method_exists($m, 'offsetGet'), $m->offsetGet(0)); try { $m->nope(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"bool(true)
bool(true)
bool(false)
bool(true)
bool(false)
int(1)
int(3)
Call to undefined method IteratorIterator::nope()
bool(true)
int(5)
Call to undefined method My::nope()"##, 0);
}
