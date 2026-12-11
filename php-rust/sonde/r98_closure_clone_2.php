<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = (new A)->mk(); $g = clone $f; echo $g(), get_class($g);
