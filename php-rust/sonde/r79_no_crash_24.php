<?php
class A { function &__call($n, $a) { $x = 1; yield $x; } function __get($n) { return 1; } } foreach ((new A)->g() as &$v) { $v++; } echo "ok\n";
