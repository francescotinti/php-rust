<?php
class A { function __call($n, $a) { return [$n, $a]; } static function __callStatic($n, $a) { return $n; } } var_dump((new A)->x(1, 2)); echo A::y(), "\n";
