<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
function f(int $a, $b, $c = 3){ return [$a, $b, $c, func_num_args()]; }
function g($a, $b){ yield $a; yield $b; }
function v($a, $b, ...$r){ return [$a, $b, $r]; }
class K { function __construct(public int $a, public $b = 2, public $c = 9) {} static function s($a, $b){ return "$a$b"; } function m($a, $b){ return "$a$b"; }
  function __call($n, $a){ return [$n, $a]; } static function __callStatic($n, $a){ return [$n, $a]; } function gm($a, $b){ yield $a + $b; } }
function loc($e){ return get_class($e) . ':' . $e->getMessage() . '@' . $e->getLine() . '#' . count($e->getTrace()); }
function tl($f){ t(function () use ($f) { try { return $f(); } catch (Throwable $e) { return loc($e); } }); }
tl(fn() => f(b: 2));
tl(fn() => f(c: 2, a: 'x'));
tl(fn() => f(c: 2, a: 1));
tl(fn() => f(...['b' => 2]));
tl(fn() => call_user_func_array('f', ['b' => 2]));
tl(fn() => call_user_func_array('f', ['c' => 2, 'a' => 'zz']));
tl(fn() => iterator_to_array(g(1)));
tl(fn() => iterator_to_array(g(b: 1)));
tl(fn() => g(1)->current());
tl(function () { $x = g(1); return 'made'; });
tl(function () { foreach (g(b: 5) as $v) { return $v; } });
tl(fn() => array_map('g', [1]));
tl(fn() => v(b: 1, z: 2));
tl(fn() => v(...['b' => 1], ...[5]));
tl(fn() => new K(c: 1));
tl(fn() => new K(b: 1, c: 2));
tl(fn() => (array) new K(...['a' => '5', 'c' => 2]));
tl(fn() => K::s(b: 1));
tl(fn() => (new K(1))->m(b: 1));
tl(fn() => (new K(1))->zz(b: 1));
tl(fn() => K::zz(b: 1, a: 2));
tl(fn() => iterator_to_array((new K(1))->gm(b: 1)));
tl(fn() => iterator_to_array((new K(1))->gm(1)));
tl(fn() => call_user_func_array([new K(1), 'm'], ['b' => 1]));
tl(fn() => call_user_func_array(K::s(...), ['b' => 1]));
tl(fn() => call_user_func_array((new K(1))->m(...), ['b' => 1]));
tl(fn() => (function ($a, $b) { return func_get_args(); })(...['b' => 1]));
tl(fn() => (static fn($a, $b = 2, ...$r) => [$a, $b, $r])(...['b' => 1, 'q' => 3]));
tl(function () { $o = new class { function __destruct(){ echo "[dtor]"; } }; return f(b: $o); });
tl(function () { try { return f(b: 1); } finally { echo "[fin]"; } });
set_error_handler(function ($n, $s) { echo "[E$n]"; return true; });
#[\Deprecated] function dp($a, $b){ return 1; }
tl(fn() => dp(b: 1));
tl(fn() => dp(1));
tl(fn() => dp(1, 2));
tl(fn() => call_user_func_array('dp', ['b' => 1]));
