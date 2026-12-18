<?php
class P { function __construct(public $v = 0) {} } class C extends P { static function mk() { return [new self(1), new parent(2), new static(3)]; } function f($x = new parent(9)) { return $x; } } var_dump(C::mk(), (new C)->f()); $f = function () { return new self; }; try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; }
