<?php
class X{function __construct(...$a){}} class C{const K='v'; #[X(self::K.'a',n: [1,2=>self::K],o: C::class)] function f(#[X(1+2,PHP_VERSION_ID>1)] $p){} #[X(static function(int $x=5){return $x;})] const Q=1; } $r=new ReflectionMethod('C','f'); echo $r->getAttributes()[0], $r->getParameters()[0]->getAttributes()[0], new ReflectionClassConstant('C','Q')->getAttributes()[0];
