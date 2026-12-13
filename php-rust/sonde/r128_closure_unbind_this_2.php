<?php
class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = static function() { return 1; }; $b = Closure::bind($c, new A); var_dump($b);
