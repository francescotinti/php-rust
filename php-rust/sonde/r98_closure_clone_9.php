<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = function () { return 1; }; $g = clone($f); echo $g(); $a = [clone $f, clone $f]; echo count($a);
