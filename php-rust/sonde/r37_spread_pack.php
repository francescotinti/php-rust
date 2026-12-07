<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
function v($a, ...$r){ return [$a, $r, func_get_args()]; }
function tv(int $a, int ...$r){ return [$a, $r]; }
function rf(&$a, $b = 1){ $a = "w$b"; return $b; }
function rv(&...$r){ foreach ($r as &$x) $x++; return count($r); }
function d($a, $b = 2, $c = 3){ return [$a, $b, $c, func_num_args()]; }
class W { function start_el(&$out, $el, $depth = 0, ...$args){ $out .= "<$el:$depth:" . count($args) . ">"; } function walk($els, ...$args){ $o = ''; foreach ($els as $e) $this->start_el($o, $e, 1, ...$args); return $o; } function __call($n, $a){ return [$n, $a]; } static function __callStatic($n, $a){ return [$n, $a]; } function __invoke($a, $b = 'B'){ return "$a$b"; } }
class Hk { static $f = []; static function add($t, $cb){ self::$f[$t][] = $cb; } static function apply($t, $v, ...$a){ foreach (self::$f[$t] ?? [] as $cb) $v = call_user_func_array($cb, array_merge([$v], $a)); return $v; } static function act($t, ...$a){ foreach (self::$f[$t] ?? [] as $cb) call_user_func_array($cb, $a); } }
t(fn() => v(1, 2, x: 3));
t(fn() => v(...[1, 2], ...['x' => 3]));
t(fn() => v(...['x' => 3, 'a' => 1]));
t(fn() => v(...['a' => 1], ...[2]));
t(fn() => call_user_func_array('v', [1, 'k' => 2, 'j' => 3]));
t(fn() => tv('1', '2', x: '3'));
t(fn() => tv(1, 2, x: 'no'));
t(fn() => tv(...[1, 'x' => 2.0]));
t(fn() => d(...['c' => 9, 'a' => 1]));
t(fn() => d(c: 9, a: 1));
t(fn() => d(...[1], ...['c' => 5]));
t(fn() => d(...['b' => 1]));
t(fn() => d(...['a' => 1, 'a2' => 2]));
t(fn() => d(1, ...['a' => 2]));
t(fn() => d(...['b' => 1, 5]));
t(function () { $x = 0; $r = rf($x, b: 5); return [$x, $r]; });
t(function () { $x = 0; $r = call_user_func_array('rf', [&$x, 'b' => 6]); return [$x, $r]; });
t(function () { $x = 1; $y = 2; rv($x, $y); return [$x, $y]; });
t(function () { $x = 1; $a = [&$x]; call_user_func_array('rv', $a); return $x; });
t(fn() => (new W)->walk(['a', 'b'], 1, 2));
t(fn() => (new W)->walk(['a'], ...['k' => 1]));
t(fn() => (new W)->zz(...[1, 'n' => 2]));
t(fn() => W::zz(...['n' => 2]));
t(fn() => (new W)(...['b' => 'x', 'a' => 'y']));
t(fn() => call_user_func_array(new W, ['b' => 'x', 'a' => 'y']));
t(fn() => call_user_func_array([new W, 'zz'], ['p' => 1, 2]));
t(function () { Hk::add('f', fn($v, $x = 0) => $v + $x); Hk::add('f', 'max'); Hk::add('f', [new W, '__invoke']); return Hk::apply('f', 1, 5); });
t(function () { $o = ''; Hk::add('a', function (&$r) { $r .= 'x'; }); $arr = [&$o]; call_user_func_array([Hk::class, 'act'], array_merge(['a'], $arr)); return $o; });
t(fn() => array_map(fn(...$a) => count($a), [1, 2], [3, 4]));
t(fn() => (function () { return func_get_args(); })(...new ArrayIterator(['a' => 1, 'b' => 2])));
t(fn() => v(...(function () { yield 1; yield 'z' => 2; })()));
t(fn() => str_replace(...['subject' => 'abc', 'search' => 'b', 'replace' => 'X']));
t(fn() => call_user_func_array('str_pad', ['string' => 'a', 'length' => 3, 'pad_string' => '-']));
t(fn() => in_array(needle: '1', haystack: [1], strict: true));
t(fn() => array_slice(...[[1, 2, 3], 1], ...['preserve_keys' => true]));
t(fn() => json_encode(value: [1], flags: JSON_PRETTY_PRINT) === "[\n    1\n]");
t(fn() => v(...[1], ...['x' => 1], ...['x' => 2]));
t(fn() => d(...['a' => 1], ...['a' => 2]));
