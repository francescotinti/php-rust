<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function f($a = 1, $b = 2, ...$r) { return [$a, $b, $r]; }
function g(&$x, $y = 0) { $x += 10 + $y; return $x; }
class P { function m($a = 1, $b = 2, ...$r){ return [$a,$b,$r]; } function __invoke($a = 1, $b = 2) { return [$a,$b]; } function __call($n, $a) { return [$n, $a]; } static function __callStatic($n, $a) { return [$n, $a]; } }
t(1, function(){ $f = 'f'; return $f(b: 3); });
t(2, function(){ $f = 'f'; return $f(1, b: 3, c: 4); });
t(3, function(){ $f = fn($a, $b = 5) => [$a, $b]; return [$f(b: 1, a: 2), $f(a: 9)]; });
t(4, function(){ $p = new P; return [$p(b: 7), $p(1, b: 2)]; });
t(5, function(){ $f = 'f'; return $f(zz: 1, a: 2); });
t(6, function(){ $f = fn($a) => $a; return $f(b: 1); });
t(7, function(){ $f = fn($a) => $a; return $f(1, a: 2); });
t(8, function(){ $f = 'strlen'; return $f(string: 'abcd'); });
t(9, function(){ $f = 'str_replace'; return $f(subject: 'aXb', search: 'X', replace: '-'); });
t(10, function(){ $c = [new P, 'm']; return $c(b: 5); });
t(11, function(){ $c = 'P::zzz'; return $c(k: 5); });
t(12, function(){ return (new P)->m(...)(b: 9); });
t(13, function(){ $x = 1; $g = 'g'; $r = $g(x: $x, y: 5); return [$r, $x]; });
t(14, function(){ $f = 'f'; $i = 0; return $f(b: $i++, a: $i++); });
t(15, function(){ return (new P)->m(...[1], b: 3); });
t(16, function(){ return (new P)->m(1, ...['b' => 2], c: 3); });
t(17, function(){ return (new P)->zz(...[7], b: 3); });
t(18, function(){ return (new P)->m(...[1, 2], a: 3); });
t(19, function(){ return (new P)?->m(...['b' => 1], a: 3); });
t(20, function(){ $c = (new P)->m(...); return $c(...[1], b: 3); });
t(21, function(){ $f = function(int ...$n) { return $n; }; return $f(a: 1, b: 2); });
t(22, function(){ $f = function($a) { return func_get_args(); }; return $f(a: 1); });
t(23, function(){ $n = 'P'; return (new $n)(b: 4); });
t(24, function(){ $f = 'f'; return $f(...['b' => 1], a: 2); });
