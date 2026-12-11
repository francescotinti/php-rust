<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $x = 1; $f = function () use ($x) { return $x; }; $g = clone $f; var_dump($g === $f, $g == $f, $g());
