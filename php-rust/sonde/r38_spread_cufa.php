<?php
function t($l, $f) { echo "#$l "; try { $r = $f(); echo is_object($r) && !($r instanceof JsonSerializable) ? get_class($r) : json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), ' @', $e->getLine(), "\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });

function ref2(&$a, &$b = null) { $a .= '!'; $b = 'B'; return 'r'; }
function va(...$r) { return $r; }
function tv(int ...$n) { return array_sum($n); }
function hook($tag, ...$args) { global $H; $v = $args[0] ?? null; foreach ($H[$tag] ?? [] as $cb) { $v = call_user_func_array($cb, $args); $args[0] = $v; } return $v; }
$H = ['t' => [fn($v, $x = 0) => $v + $x + 1, 'dbl', [new Fil, 'f'], 'Fil::s']];
function dbl($v) { return $v * 2; }
class Fil { function f($v, $e = 1) { return $v + $e; } static function s($v) { return "s$v"; } function walk(&$out, $el, $depth = 0, ...$args) { $out .= "$el@$depth" . json_encode($args); } function w2(&$out, ...$a) { $this->walk($out, 'el', 2, ...$a); return $out; }
  function __call($n, $a) { return [$n, $a]; } static function __callStatic($n, $a) { return [$n, $a]; } }
class Ctn { function call(callable $c, array $p = []) { return $c(...$p); } function make($cls, array $p = []) { return new $cls(...$p); } }
class Dto { function __construct(public $a = 1, public $b = 2, ...$rest) { $this->r = $rest; } public $r; }

t(1, fn() => hook('t', 1, 10));
t(2, fn() => hook('none', 5));
t(3, function () { $o = ''; return (new Fil)->w2($o, 'x', 'y'); });
t(4, function () { $o = 'q'; (new Fil)->walk($o, 'e'); return $o; });
t(5, fn() => (new Ctn)->call('dbl', [4]));
t(6, fn() => (new Ctn)->call('dbl', ['v' => 4]));
t(7, fn() => (new Ctn)->call([new Fil, 'f'], ['e' => 5, 'v' => 1]));
t(8, fn() => (new Ctn)->call('Fil::s', ['v' => 'x']));
t(9, fn() => (new Ctn)->call(fn($a, $b = 'd') => $a . $b, ['b' => 'B', 'a' => 'A']));
t(10, fn() => (new Ctn)->call('dbl', ['zz' => 1]));
t(11, fn() => (new Ctn)->call('dbl', []));
t(12, fn() => get_object_vars((new Ctn)->make('Dto', ['b' => 9])));
t(13, fn() => get_object_vars((new Ctn)->make('Dto', [1, 2, 3, 'k' => 4])));
t(14, fn() => get_object_vars((new Ctn)->make('Dto', ['a' => 1, 'a2' => 2])));
t(15, fn() => va(...[1, 2], ...['k' => 3]));
t(16, fn() => va(...['k' => 3], ...[1]));
t(17, fn() => va(...new ArrayIterator(['a' => 1, 'b' => 2])));
t(18, fn() => va(...(function () { yield 'x' => 1; yield 'y' => 2; })()));
t(19, fn() => tv(...[1, '2'], ...['k' => 3]));
t(20, fn() => tv(...['a' => 'x']));
t(21, fn() => call_user_func_array('va', ['a' => 1, 'b' => 2]));
t(22, fn() => call_user_func_array('va', [1, 'b' => 2]));
t(23, fn() => call_user_func_array('tv', ['1', 2.0]));
t(24, fn() => call_user_func_array([new Fil, 'magic'], ['a' => 1]));
t(25, fn() => call_user_func_array('Fil::smagic', [1, 2]));
t(26, function () { $v = 'a'; $w = 'b'; call_user_func_array('ref2', [&$v, &$w]); return [$v, $w]; });
t(27, function () { $v = 'a'; call_user_func_array('ref2', [$v]); return $v; });
t(28, function () { $v = 'a'; call_user_func_array('ref2', ['a' => &$v]); return $v; });
t(29, function () { $v = 'a'; $r = ref2($v); return [$r, $v]; });
t(30, function () { $a = [3, 1]; call_user_func_array('sort', [&$a]); return $a; });
t(31, fn() => call_user_func_array('str_replace', ['a', 'b', 'aaa']));
t(32, fn() => call_user_func_array('array_slice', ['array' => [1, 2, 3], 'offset' => 1]));
t(33, fn() => call_user_func_array('in_array', ['needle' => 1, 'haystack' => [1]]));
t(34, fn() => array_map(null, [1, 2], ['a', 'b']));
t(35, fn() => array_filter([1, 0, 2], 'dbl'));
t(36, function () { $a = ['b' => 1, 'a' => 2]; uksort($a, fn($x, $y) => strcmp($x, $y)); return $a; });
t(37, function () { $a = [1, 2]; array_walk($a, function (&$v, $k, $p) { $v = "$p$v"; }, 'p'); return $a; });
t(38, fn() => va(...[...[1, 2], ...['z' => 3]]));
t(39, fn() => (new Fil)->dyn(...['x' => 1], ...['y' => 2]));
t(40, fn() => iterator_to_array((function (...$a) { yield from $a; })(...['p' => 1, 'q' => 2])));
t(41, fn() => max(...[1, 5, 3]));
t(42, fn() => sprintf(...['%s-%s', 'a', 'b']));
