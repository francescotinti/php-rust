<?php
function t($l, $f) { echo "#$l "; try { $r = $f(); echo is_object($r) && !($r instanceof JsonSerializable) ? get_class($r) : json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), ' @', $e->getLine(), "\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });

function f3($a, $b = 2, $c = 3) { return [$a, $b, $c, func_num_args()]; }
function ft(int $a, string $b = 'x', ?array $c = null) { return [$a, $b, $c]; }
function fv($a, ...$r) { return [$a, $r]; }
function fr(&$a, $b = 1) { $a = 'set'; return $b; }
function gen($a, $b) { yield $a; yield $b; }
function geno($a = 1, $b = 2) { yield $a + $b; }
function ob($a = 1, $b) { return [$a, $b]; }
class N { function __construct(public int $x, public $y = 'y', public $z = null) {} function m($a, $b) { return "$a$b"; } static function s($a, $b = 5) { return [$a, $b, static::class]; } function g($a, $b) { yield $a => $b; }
  function __call($n, $a) { return [$n, $a]; } static function __callStatic($n, $a) { return ['s' . $n, $a]; } function __invoke($p, $q = 'q') { return $p . $q; } }
class N2 extends N { function __construct($w, ...$rest) { parent::__construct(...$rest); $this->w = $w; } public $w; }
abstract class AB { abstract function am($a, $b); static function mk($a, $b = 1) { return new static($a, $b); } function __construct(public $a = 0, public $b = 0) {} }
class AC extends AB { function am($a, $b) { return $a - $b; } }
interface IF1 { static function is($a, $b); } class IC implements IF1 { static function is($a, $b) { return $a . $b; } }

t(1, fn() => f3(c: 9));
t(2, fn() => f3(b: 1));
t(3, fn() => f3(1, c: 9));
t(4, fn() => ft(b: 'q'));
t(5, fn() => ft(c: [], a: '5'));
t(6, fn() => ft(a: 'zz'));
t(7, fn() => fv(r: 1));
t(8, fn() => fv(1, 2, x: 3));
t(9, fn() => iterator_to_array(gen(1)));
t(10, fn() => iterator_to_array(gen(b: 2)));
t(11, fn() => iterator_to_array(gen(b: 2, a: 1)));
t(12, fn() => iterator_to_array(geno(b: 5)));
t(13, fn() => ob(b: 1));
t(14, fn() => ob(5));
t(15, fn() => get_object_vars(new N(y: 1)));
t(16, fn() => get_object_vars(new N(z: 1, x: '4')));
t(17, fn() => (new N(1))->m(b: 2));
t(18, fn() => N::s(b: 2));
t(19, fn() => N2::s(1));
t(20, fn() => iterator_to_array((new N(1))->g(b: 1)));
t(21, fn() => get_object_vars(new N2(1, y: 2)));
t(22, fn() => get_object_vars(new N2('w', 7, 'yy')));
t(23, fn() => call_user_func_array('f3', ['c' => 1]));
t(24, fn() => call_user_func_array('f3', [1, 'c' => 7]));
t(25, fn() => call_user_func_array([new N(1), 'm'], ['b' => 1]));
t(26, fn() => call_user_func_array(new N(1), ['q' => 'Q']));
t(27, fn() => call_user_func_array(new N(1), ['q' => 'Q', 'p' => 'P']));
t(28, fn() => call_user_func_array([new N(1), 'zz'], ['k' => 1, 2]));
t(29, fn() => call_user_func_array('N::zs', ['k' => 1]));
t(30, function () { $v = 1; $r = fr(b: 3, a: $v); return [$r, $v]; });
t(31, fn() => array_map('gen', [1])[0]->current());
t(32, fn() => (new AC)->am(b: 1));
t(33, fn() => get_object_vars(AC::mk(b: 3, a: 2)));
t(34, fn() => AC::mk(c: 1));
t(35, fn() => IC::is(b: 1));
t(36, fn() => IC::is(b: 'b', a: 'a'));
t(37, function () { try { f3(c: 1); } catch (ArgumentCountError $e) { return [$e->getTrace()[0]['function'], $e->getTrace()[0]['args'] ?? null, basename($e->getFile())]; } });
t(38, function () { try { iterator_to_array(gen(1)); } catch (ArgumentCountError $e) { return [$e->getTrace()[0]['function'], $e->getLine()]; } });
t(39, function () { $f = f3(...); return $f(...['c' => 4, 'a' => 1]); });
t(40, function () { $f = (new N(1))->m(...); return $f(...['b' => 4]); });
t(41, function () { $c = fn($a, $b = 2) => [$a, $b]; return $c(...['b' => 1]); });
t(42, function () { $c = static fn(int ...$n) => array_sum($n); return $c(...[1, 2], ...['k' => 3]); });
