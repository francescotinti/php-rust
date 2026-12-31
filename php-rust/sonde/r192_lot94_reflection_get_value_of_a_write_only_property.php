<?php
class A { public $o; public int $v { set { $this->o = $value; } } public $w { set { $this->o = $value; } } public int $b { set { $this->b = $value; } } } foreach(['v','w','b'] as $p) foreach(['getValue','getRawValue'] as $m) try { var_dump((new ReflectionProperty('A', $p))->$m(new A)); } catch (Error $e) { echo $p,$m,get_class($e), ': ', $e->getMessage(), "\n"; }
