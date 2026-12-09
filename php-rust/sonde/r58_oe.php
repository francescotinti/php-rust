<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class P { public $a = 1; }
enum E { case A; }
enum B: int { case One = 1; }
t(1, function(){ $c = new P; return [$c == '1', $c == 'P', '1' == $c]; });
t(2, function(){ $c = new P; return [$c == true, $c == false, $c == null, null == $c]; });
t(3, function(){ $c = new P; return [$c == [1], $c == [], $c < [1], $c > [1]]; });
t(4, function(){ $c = new P; return [$c <=> 1.5, 1.5 <=> $c, $c > 0.5, $c >= 1, $c <= 1, $c != 1]; });
t(5, function(){ return [E::A == 1, (int)E::A, B::One == 1, B::One <=> 2]; });
t(6, function(){ $d = new DateTime('2020-01-01'); return [$d == 1, (int)$d, (float)$d]; });
t(7, function(){ $f = fn() => 1; return [$f < 2, $f == 1.0, (float)$f, intval($f), floatval($f)]; });
t(8, function(){ $g = (function(){ yield 1; })(); return [$g == 1, (int)$g]; });
t(9, function(){ $c = new P; settype($c, 'int'); return $c; });
t(10, function(){ $c = new P; return $c + 0; });
t(11, function(){ $c = new P; return [(bool)$c, !$c, $c ? 1 : 2, $c && true]; });
t(12, function(){ $c = new P; return sprintf('%d|%s', $c, 1); });
t(13, function(){ $c = new P; return $c % 2; });
t(14, function(){ $c = new P; $a = [3, $c, 1]; sort($a); return count($a); });
t(15, function(){ $c = new P; return [array_search(1, [$c]), in_array(1, [$c], true), in_array($c, [1])]; });
t(16, function(){ $c = new P; return [max($c, 5), min(0, $c), max([$c, 2])]; });
t(17, function(){ $c = new P; switch (1) { case $c: return 'c'; default: return 'd'; } });
t(18, function(){ $c = new P; return match(true) { default => $c == 1 ? 'y' : 'n' }; });
t(19, function(){ $c = new P; $r = &$c; return [$r == 1, (int)$r]; });
t(20, function(){ $c = new P; $i = 1; $i += (int)$c; return [$i, $i == $c]; });
t(21, function(){ $c = new P; return [1 <=> $c, 2 > $c, 0 < $c, 1.0 == $c]; });
t(22, function(){ $c = new P; return [$c == 1 && $c == 1, $c === 1, $c !== 1]; });
t(23, function(){ $c = new P; return [is_numeric($c), (string)(int)$c, (array)$c == 1]; });
t(24, function(){ $c = new P; return [$c == PHP_INT_MAX, $c == NAN, $c < INF]; });
t(25, function(){ $c = new P; $a = [$c]; return [$a == [1], [1] == $a, $a <=> [1]]; });
t(26, function(){ $c = new P; $d = new P; return [$c == $d, $c <=> $d, $c == new stdClass]; });
t(27, function(){ $c = new class { function __toString() { return '1'; } }; return [$c == 1, $c == '1', (int)(string)$c]; });
t(28, function(){ $c = new P; return [boolval($c), (int)!$c, round((float)$c)]; });
t(29, function(){ $c = new ArrayObject([1]); return [$c == 1, (int)$c, count($c)]; });
t(30, function(){ $s = simplexml_load_string('<a>5</a>'); return [(int)$s, $s == 5, (float)$s]; });
