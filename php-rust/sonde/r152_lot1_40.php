<?php
class A { public $t = 1; function m() { return 1; } function mk() { return function () { return 2; }; } static function sm() { return 3; } } function ff() { $k = (new A)->m(...)->bindTo(new A); $x = 1; $z = [new stdClass, new stdClass, new stdClass]; echo implode(",", array_map("spl_object_id", $z)), "\n"; } ff();
