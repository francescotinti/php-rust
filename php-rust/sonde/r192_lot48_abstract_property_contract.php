<?php
abstract class A { abstract public $x { get; } } class C extends A { public $x { get => 1; } }
class C2 { private $_x; public $x { get => $this->_x; } }
interface I { public $x { get; } } class C3 implements I { public $x { get => 1; } }
abstract class A4 { abstract public $x { get; set; } }
foreach (['A', 'C', 'C2', 'I', 'C3', 'A4'] as $k) { $p = new ReflectionProperty($k, 'x'); var_dump($p->isVirtual(), $p->hasHooks(), $p->isAbstract(), $p->getModifiers()); }
foreach (['C', 'C2', 'C3'] as $k) { $c = new $k; try { $c->x = 3; echo "set\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump($c); }
