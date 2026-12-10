<?php
class A { public function __call($name, $args) { for ($i = 0; $i < 3; $i++) { yield $name => $i + $args[0]; } } static function __callStatic($n, $a) { yield from $a; return 7; } } $a = new A(); foreach ($a->gen(10) as $k => $n) { echo "$k=$n\n"; } $g = A::st(1, 2); foreach ($g as $v) { echo $v, "\n"; } echo $g->getReturn(), "\n"; var_dump($a->other(1) instanceof Generator);
