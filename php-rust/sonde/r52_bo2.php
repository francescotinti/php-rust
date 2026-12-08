<?php
function a(){ $i=1; return $i + $i++; }
function b(){ $i=1; $r = $i + $i++; return $r; }
function c(){ $i=1; $r = $i * ($i = 5); return $r; }
function d(){ $i=1; $j = 2; $r = $i - ($i += $j); return $r; }
function e(){ $i=1; return [$i == $i++, $i < ++$i, $i <=> $i--, $i | ($i = 4), $i % ($i = 3), $i ** ($i = 2), $i . ($i = 7), $i ?? ($i = 9), $i === $i++];  }
function f(){ $a=[1,2]; $i=0; return [$a[$i] + $i++, $i + $a[$i++], $a + ($a = [5=>5])]; }
function g(){ $o = new stdClass; $o->p = 1; $i = 1; return [$o->p + $o->p++, $i + ($o->p = 10) + $i++]; }
function h(){ $i = 1; $f = function() use (&$i) { return $i++; }; return [$i + $f(), $i - $f(), $i * $f()]; }
function k(){ static $s = 1; return $s + $s++; }
function m(int $i){ return $i + $i++ + $i; }
function n(){ $i = 1; $r = &$i; return $i + $i++; }
function p(){ $i = 1; return ($i) + $i++; }
function q(){ $i = 1; $x = $i + ($y = $i++) + $i; return [$x, $y]; }
function r(){ $i = 1; return -$i + $i++; }
function s(){ $i = 1; $i2 = 1; return [$i + ++$i, $i2 + $i2-- - $i2]; }
function t(){ global $gg; $gg = 1; return $gg + $gg++; }
function u(){ $i = 1; return $i xor ($i = 0); }
function v(){ $i = 5; return [$i <=> ($i = 1), $i << ($i = 2), $i & ($i = 6), $i ^ ($i = 1), $i >> ($i = 1), $i / ($i = 4), $i != ($i = 2), $i !== ($i = 2), $i >= ($i = 3), $i > ($i = 3), $i <= ($i = 1)]; }
foreach (['a','b','c','d','e','f','g','h','k','n','p','q','r','s','t','u','v'] as $fn) echo $fn, ':', json_encode($fn()), "\n";
echo json_encode(m(1)), "\n"; $z = 1; echo $z + $z++, "\n"; $z = 1; echo $z + ($z = 5), "\n";
