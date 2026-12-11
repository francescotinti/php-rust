<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = fn($a) => $a * 2; $g = clone $f; echo $g(4); var_dump($g);
