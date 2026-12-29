<?php
define('FOO', 42); enum Foo { case Bar; }
class A { private $p1 = 1; protected $p2 = 'x'; public $p3 = [1, 2]; public $n; public int $t; public int $t2 = 5; static $s1; static $s2 = 12; static int $s3; public $ast = 2 * 2; public Foo $e = Foo::Bar; public $ea = [Foo::Bar]; public ?int $nn = null; private static $ps = 'ps'; public $f = 1.5; public $b = true; public $str = "a'b"; const K = 3; public $k = self::K; static $sk = self::K . 'x'; public readonly int $ro; }
class B extends A { public $p3 = [3]; private $own = 'o'; }
foreach (['A', 'B'] as $c) foreach ((new ReflectionClass($c))->getProperties() as $p) { echo $p; var_dump($p->hasDefaultValue()); var_dump(@$p->getDefaultValue()); }
echo new ReflectionProperty('A', 'p1'); var_dump((new ReflectionProperty('A', 'p1'))->getDefaultValue());
$o = new A; $o->dyn = 1; $p = new ReflectionProperty($o, 'dyn'); echo $p; var_dump($p->hasDefaultValue(), $p->getDefaultValue(), $p->isDynamic(), $p->isDefault());
print_r((new ReflectionClass('B'))->getDefaultProperties()); print_r((new ReflectionClass('A'))->getStaticProperties());
