<?php
class A { public $p = 1; function mk() { return function () { return $this->p; }; } } $f = function () {}; $g = clone $f; var_dump(spl_object_id($f) === spl_object_id($g));
