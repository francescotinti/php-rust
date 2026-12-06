<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
function tr($e) { return get_class($e) . ':' . $e->getMessage() . '@' . $e->getLine() . '|' . implode(',', array_map(fn($f) => ($f['class'] ?? '') . ($f['type'] ?? '') . $f['function'] . '(' . count($f['args'] ?? []) . ')', array_slice($e->getTrace(), 0, 3))); }
function tt($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo tr($e), "\n"; } }

function g1($a, $b, $c = 3) { yield $a . $b . $c; }
function g2(int $a, string ...$r) { yield func_num_args(); }
function f1(int $a, $b, $c = 9) { return "$a$b$c"; }
function f2($a = 1, $b = 2, ...$r) { return func_get_args(); }
class C { function __construct(public $a, public $b = 2, public $c = 3) {} function m($a, $b) { return $a . $b; } static function s($a, $b) { return $a . $b; } function gm($a, $b) { yield $a . $b; } static function gs(int $a, $b) { yield $a . $b; }
  function __call($n, $a) { return json_encode($a); } static function __callStatic($n, $a) { return json_encode($a); } function __invoke($a, $b) { return $a . $b; } }
abstract class AB { abstract function am($a, $b); static function mk() { return new class extends AB { function am($a, $b) { return "$a$b"; } }; } }
interface IF1 { static function ism($a, $b); } class IC implements IF1 { static function ism($a, $b) { return "$a$b"; } }
$c = new C(1); $cl = function ($a, $b) { return $a . $b; }; $scl = static fn($a, $b) => $a . $b; $gcl = function ($a, $b) { yield $a . $b; };
tt(1, fn() => g1(b: 1)->current()); tt(2, fn() => g1(1)->current()); tt(3, fn() => iterator_to_array(g1(c: 1))); tt(4, fn() => g2()->current()); tt(5, fn() => g2(r: 'x')->current());
tt(6, fn() => f1(b: 2)); tt(7, fn() => f1(c: 1, a: 'x')); tt(8, fn() => f1('x', c: 2)); tt(9, fn() => f1(b: new stdClass)); tt(10, fn() => f2(r: 1, b: 2));
tt(11, fn() => new C(b: 5)); tt(12, fn() => new C(c: 5, b: 1)); tt(13, fn() => $c->m(b: 1)); tt(14, fn() => C::s(b: 1)); tt(15, fn() => $c->gm(b: 1)->current()); tt(16, fn() => C::gs(b: 1)->current());
tt(17, fn() => C::gs('x')->current()); tt(18, fn() => C::gs(a: 'x', b: 1)->current()); tt(19, fn() => call_user_func_array($cl, ['b' => 1])); tt(20, fn() => call_user_func_array($scl, ['b' => 1]));
tt(21, fn() => call_user_func_array($gcl, ['b' => 1])->current()); tt(22, fn() => call_user_func_array($c, ['b' => 1])); tt(23, fn() => call_user_func_array([$c, 'm'], ['b' => 1])); tt(24, fn() => call_user_func_array('C::s', ['b' => 1]));
tt(25, fn() => call_user_func_array([$c, 'zz'], ['b' => 1])); tt(26, fn() => call_user_func_array('C::zz', ['b' => 1, 'a' => 2])); tt(27, fn() => AB::mk()->am(b: 1)); tt(28, fn() => IC::ism(b: 1)); tt(29, fn() => call_user_func_array('IC::ism', ['b' => 1]));
tt(30, fn() => array_map('g1', [1])[0]->current()); tt(31, fn() => iterator_to_array((function () { yield from g1(1); })())); tt(32, function () { foreach (g1(b: 2) as $v) { return $v; } });
tt(33, fn() => call_user_func_array($c->m(...), ['b' => 1])); tt(34, fn() => call_user_func_array(C::s(...), ['b' => 1])); tt(35, fn() => call_user_func_array(f1(...), ['b' => 1])); tt(36, fn() => call_user_func_array(g1(...), ['b' => 1])->current()); tt(37, fn() => (new ReflectionFunction('f1'))->invokeArgs(['b' => 1]));
tt(38, function () { try { return f1(b: 1); } finally { echo "[fin]"; } }); tt(39, function () use ($cl) { return $cl(...['b' => 1]); }); tt(40, function () use ($gcl) { return $gcl(...['b' => 1])->current(); });
class Dt { function __destruct() { echo "[dt]"; } }
tt(41, fn() => f1(b: new Dt)); tt(42, fn() => g1(b: new Dt)->current()); tt(43, fn() => f1(c: new Dt, b: new Dt));
function h1(#[SensitiveParameter] $a, $b) { return 1; } tt(44, fn() => h1(b: 2));
function d1(int $a, int $b = PHP_INT_MAX, ...$r) { return func_num_args(); } tt(45, fn() => d1(b: 'x')); tt(46, fn() => d1(b: 'x', a: 'y')); tt(47, fn() => d1(z: 1)); tt(48, fn() => d1(z: 1, a: 'q'));
