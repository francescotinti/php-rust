<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = (new A)->mk(...); $g = clone $f; echo get_class($g()), "
"; $h = clone (new A)->mk(); echo $h();
