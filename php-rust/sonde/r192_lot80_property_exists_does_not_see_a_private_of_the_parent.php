<?php
class A { private $pa = 1; protected $pr = 2; public $pu = 3; private static $sa = 4; public static $su;
  function t($o) { return [property_exists($o, 'pa'), property_exists('B', 'pa'), property_exists($o, 'sa'), property_exists(static::class, 'sa')]; }
  static function s($o) { return [property_exists($o, 'pa'), property_exists('C', 'pb')]; } }
class B extends A { private $pb = 5; function u($o) { return [property_exists($o, 'pa'), property_exists($o, 'pb'), property_exists('A', 'pa'), property_exists('C', 'pb')]; } }
#[AllowDynamicProperties] class C extends B { public $decl; }
trait T { private $tp; } class U { use T; } class V extends U {}
$b = new B; $c = new C; $c->dyn = 1; $a = new A;
function j($v) { echo json_encode($v), "\n"; }
j([property_exists('A', 'pa'), property_exists('B', 'pa'), property_exists('C', 'pa'), property_exists('C', 'pb'), property_exists('B', 'pb'), property_exists('B', 'pr'), property_exists('B', 'pu'), property_exists('B', 'sa'), property_exists('A', 'sa'), property_exists('B', 'su')]);
j([property_exists($a, 'pa'), property_exists($b, 'pa'), property_exists($c, 'pa'), property_exists($c, 'pb'), property_exists($b, 'pb'), property_exists($c, 'dyn'), property_exists($c, 'nope'), property_exists('C', 'dyn'), property_exists($b, 'sa')]);
j($a->t($b)); j($b->t($c)); j(A::s($c)); j($b->u($c)); j($c->u($c));
j([property_exists('U', 'tp'), property_exists('V', 'tp'), property_exists(new V, 'tp'), property_exists('T', 'tp')]);
j([(new ReflectionClass('B'))->hasProperty('pa'), (new ReflectionClass('B'))->hasProperty('pb'), (new ReflectionClass('C'))->hasProperty('pb'), (new ReflectionObject($c))->hasProperty('dyn')]);
unset($c->decl); j([property_exists($c, 'decl'), property_exists('nope', 'x'), property_exists($b, '')]);
