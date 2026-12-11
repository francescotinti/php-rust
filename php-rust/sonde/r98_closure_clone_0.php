<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = function () { static $n = 0; return ++$n; }; $f(); $g = clone $f; echo $g(), $f(), $g();
