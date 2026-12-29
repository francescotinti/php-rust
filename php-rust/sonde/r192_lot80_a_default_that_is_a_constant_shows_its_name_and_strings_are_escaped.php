<?php
namespace N { const NK = 5; class C { const BAR = 1;
  function m($a = K, $b = self::BAR, $c = \K, $d = NK, $e = C::BAR, $g = \N\NK, $i = self::class, $m = null, $n = 'x', $o = -1, $p = 1 + 2, $q = E::A, $s = true, $v = foobar, $w = namespace\NK, $y = [1, 2]) {} }
 enum E { case A; } }
namespace { const K = 'k'; class G { const X = 1; }
function f($a = 'a\\b', $b = "it's", $c = "l1\nl2\t", $d = 'exactly 15 chars', $f = "\0x\x7f\xff\e", $g = ['k\\' => 'a\\b', 2 => "q'"], $h = 1.0, $j = false, $k = [], $l = G::X) {}
foreach ((new ReflectionMethod('N\\C', 'm'))->getParameters() as $p) { echo $p, ' | ', json_encode($p->isDefaultValueConstant()), ' ', json_encode($p->isDefaultValueConstant() ? $p->getDefaultValueConstantName() : null), "\n"; }
foreach ((new ReflectionFunction('f'))->getParameters() as $p) { echo $p, "\n"; }
class P { public $a = 'a\\b', $b = "l1\nl2"; }
foreach ((new ReflectionClass('P'))->getProperties() as $p) { echo $p; } }
