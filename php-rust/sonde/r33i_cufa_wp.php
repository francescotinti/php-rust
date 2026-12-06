<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
function tr($e) { return get_class($e) . ':' . $e->getMessage() . '@' . $e->getLine() . '|' . implode(',', array_map(fn($f) => ($f['class'] ?? '') . ($f['type'] ?? '') . $f['function'] . '(' . count($f['args'] ?? []) . ')', array_slice($e->getTrace(), 0, 3))); }
function tt($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo tr($e), "\n"; } }

$hooks = [];
function add($h, $cb) { global $hooks; $hooks[$h][] = $cb; }
function fire($h, ...$args) { global $hooks; $v = $args[0] ?? null; foreach ($hooks[$h] ?? [] as $cb) { $v = call_user_func_array($cb, $args); $args[0] = $v; } return $v; }
function fire_ref($h, &$a) { global $hooks; foreach ($hooks[$h] ?? [] as $cb) { call_user_func_array($cb, [&$a]); } return $a; }
class W { public $n = 0; function f1($v, $x = 'd') { $this->n++; return $v . $x; } static function f2($v) { return strtoupper($v); } function f3(&$arr) { $arr[] = 'w'; } function __call($n, $a) { return "magic:$n:" . json_encode($a); }
  static function __callStatic($n, $a) { return "smagic:$n:" . json_encode($a); } function __invoke($v) { return "inv$v"; } function gen($v) { yield $v; } private function pr($v) { return "pr$v"; } function self_cb() { return call_user_func_array([$this, 'pr'], ['v' => 1]); }
  function st() { return call_user_func_array('static::f2', ['x']); } function pa() { return call_user_func_array([$this, 'self::f2'], ['y']); } }
class W2 extends W { static function f2($v) { return "w2$v"; } function par() { return call_user_func_array('parent::f2', ['v' => 'z']) . call_user_func_array([$this, 'parent::f1'], ['x' => 1, 'v' => 2]); } }
$w = new W; $w2 = new W2;
add('a', [$w, 'f1']); add('a', 'W::f2'); add('a', ['W', 'f2']); add('a', $w); add('a', fn($v) => "<$v>"); add('a', [$w, 'undefined_m']); add('a', 'W::undefined_s'); add('a', 'strrev'); add('a', $w->f1(...)); add('a', W::f2(...));
tt(1, fn() => fire('a', 'v')); tt(2, fn() => fire('a', 'v', 'x')); tt(3, fn() => $w->n);
add('r', [$w, 'f3']); add('r', function (&$a) { $a[] = 'c'; }); add('r', fn(&$a) => $a[] = 'ar'); add('r', 'sort');
tt(4, function () { $x = ['z']; return fire_ref('r', $x); });
tt(5, fn() => call_user_func_array([$w, 'f1'], ['x' => 1, 'v' => 2])); tt(6, fn() => call_user_func_array([$w, 'f1'], ['x' => 1])); tt(7, fn() => call_user_func_array([$w, 'f1'], [1, 'x' => 2, 'q' => 3])); tt(8, fn() => call_user_func_array([$w, 'zz'], ['x' => 1, 2]));
tt(9, fn() => call_user_func_array('W::zz', [1, 'x' => 1])); tt(10, fn() => call_user_func_array($w, ['v' => 'n'])); tt(11, fn() => call_user_func_array($w, ['q' => 'n'])); tt(12, fn() => call_user_func_array([$w, 'gen'], ['v' => 5])->current());
tt(13, fn() => $w->self_cb()); tt(14, fn() => call_user_func_array([$w, 'pr'], ['v' => 1])); tt(15, fn() => $w2->st()); tt(16, fn() => $w2->pa()); tt(17, fn() => $w2->par());
tt(18, fn() => call_user_func_array('str_replace', ['subject' => 'abc', 'search' => 'b', 'replace' => 'X'])); tt(19, fn() => call_user_func_array('array_slice', ['array' => [1, 2, 3], 'offset' => 1, 'preserve_keys' => true]));
tt(20, fn() => call_user_func_array('in_array', ['haystack' => ['1'], 'needle' => 1, 'strict' => true])); tt(21, fn() => call_user_func_array('implode', ['separator' => ',', 'array' => [1, 2]])); tt(22, fn() => call_user_func_array('json_encode', ['value' => [1], 'flags' => 128]));
tt(23, fn() => call_user_func_array('preg_match', ['/a/', 'subject' => 'a'])); tt(24, fn() => call_user_func_array('max', ['a' => 1, 'b' => 2])); tt(25, fn() => call_user_func_array('sprintf', ['format' => '%s-%s', 'values' => 1]));
tt(26, fn() => call_user_func_array(fn(int ...$n) => $n, ['a' => '1', 'b' => 2])); tt(27, fn() => call_user_func_array(fn($a, ...$n) => [$a, $n], [1, 2, 'k' => 3])); tt(28, fn() => call_user_func_array(fn($a, ...$n) => [$a, $n], ['k' => 3, 'a' => 0]));
tt(29, fn() => call_user_func_array([new ArrayObject([3, 1]), 'count'], [])); tt(30, fn() => call_user_func_array([new ArrayObject([3, 1]), 'offsetGet'], ['key' => 1])); tt(31, fn() => call_user_func_array('W2::f2', ['v' => 1]));
tt(32, fn() => call_user_func_array([new W2, 'W::f2'], ['v' => 1])); tt(33, fn() => array_map([$w, 'f1'], ['a', 'b'], ['c', 'd'])); tt(34, fn() => array_map('W::f2', ['a'])); tt(35, fn() => call_user_func_array('call_user_func_array', [[$w, 'f1'], ['x' => 'N', 'v' => 'M']]));
tt(36, fn() => call_user_func_array(function () { return func_get_args(); }, ['a' => 1])); tt(37, fn() => call_user_func_array(function ($a = 5) { return func_get_args(); }, [])); tt(38, fn() => call_user_func_array(function ($a, $b = 5, $c = 6) { return func_get_args(); }, ['c' => 1, 'a' => 2]));
