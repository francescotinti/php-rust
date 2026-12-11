<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $gen = (function () { yield 1; })(); try { $h = clone $gen; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); }
