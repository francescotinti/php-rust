<?php
class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = (new A)->u(); $b = $c->bindTo(new B); var_dump($b()); $b3 = $c->bindTo(new stdClass); var_dump($b3);
