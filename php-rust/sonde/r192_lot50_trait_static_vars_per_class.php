<?php
trait Cn { public function inc() { static $c = 0; return ++$c; } public static function s() { static $v = 10; return ++$v; }
  public function cl() { $f = function () { static $z = 0; return ++$z; }; return $f(); } }
class A1 { use Cn; } class A2 { use Cn; } class A3 extends A1 {} class A4 { use Cn { inc as inc2; s as public s2; } }
trait Cn2 { use Cn; } class A5 { use Cn2; }
$a = new A1; $b = new A2; $c = new A3; $d = new A4; $e = new A5;
var_dump($a->inc(), $a->inc(), $b->inc(), $c->inc(), $d->inc(), $d->inc2(), $d->inc2(), $e->inc(), A1::s(), A2::s(), A3::s(), A4::s(), A4::s2(), A5::s());
var_dump((new ReflectionMethod('A1', 'inc'))->getStaticVariables(), (new ReflectionMethod('A2', 'inc'))->getStaticVariables());
var_dump($a->cl(), $b->cl(), $a->cl());

