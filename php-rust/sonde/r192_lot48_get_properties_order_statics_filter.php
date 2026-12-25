<?php
class P { public $a; public static $sa = 1; protected $b; private $c; private static $sc; } class Q extends P { public $d; public static $sd; protected static $se; private $f; public readonly int $g; }
$r = new ReflectionClass('Q'); $f = fn($l) => implode(',', array_map(fn($p) => $p->class . '::' . $p->name, $l));
echo $f($r->getProperties()), "\n"; foreach ([1, 2, 4, 16, 128, 1|16, 2|4, 0, 32] as $m) echo $m, ': ', $f($r->getProperties($m)), "\n"; echo $f((new ReflectionClass('P'))->getProperties()), "\n";
var_dump($r->hasProperty('sa'), $r->hasProperty('sc'), $r->getProperty('sa')->isStatic(), (new ReflectionObject(new Q))->getProperties(16)[0]->name);
