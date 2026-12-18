<?php
#[Attribute] class FA { function __construct(public $v = 0) {} } class K { function m() { return #[FA(7)] fn() => $this; } static function s() { return #[FA] fn() => 2; } } $f = (new K)->m(); var_dump((new ReflectionFunction($f))->getAttributes(FA::class)[0]->newInstance()->v, count((new ReflectionFunction(K::s()))->getAttributes()), get_class($f()));
