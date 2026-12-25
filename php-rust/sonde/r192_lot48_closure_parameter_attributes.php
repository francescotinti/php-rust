<?php
class C1 { private const FOO = 'foo'; static function foo() { return #[A1(self::class, self::FOO)] function (#[A1(self::class, self::FOO)] $p, #[A2] $q) {}; } }
$r = new ReflectionFunction(C1::foo()); var_dump($r->getAttributes()[0]->getArguments(), $r->getParameters()[0]->getAttributes()[0]->getArguments(), $r->getParameters()[1]->getAttributes()[0]->getName(), count($r->getParameters()[1]->getAttributes('A1')));
function named(#[A3(1)] $z) {} var_dump((new ReflectionFunction(named(...)))->getParameters()[0]->getAttributes()[0]->getArguments());
