<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $y = 1; $f = function () use (&$y) { return ++$y; }; $g = clone $f; $g(); $f(); echo $y;
