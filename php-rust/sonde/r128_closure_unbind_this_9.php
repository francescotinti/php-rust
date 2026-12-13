<?php
class A { public $v = 1; function m() { return function() { return isset($this->v) ? "this" : "nothis"; }; } function u() { return function() { return 1; }; } static function s() { return function() { return static::class; }; } } class B extends A {} $c = fn() => 1; var_dump($c->call(new A)); $s = static fn() => 1; var_dump($s->call(new A));
