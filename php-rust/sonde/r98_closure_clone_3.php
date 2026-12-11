<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = strlen(...); $g = clone $f; echo $g("abc");
