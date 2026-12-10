<?php
class A { function __call($n, $a) { echo "start\n"; yield 1; } } $g = (new A)->m(); echo "made\n"; echo $g->current(), "\n";
