<?php
#[Attribute] class A1 {}
#[A1] class C { #[A1] const K = 1; #[A1] public $p; #[A1] function m(#[A1] $x) {} }
#[A1] function f() {}
$l = [new ReflectionClass('C'), new ReflectionClassConstant('C', 'K'), new ReflectionProperty('C', 'p'), new ReflectionMethod('C', 'm'), (new ReflectionMethod('C', 'm'))->getParameters()[0], new ReflectionFunction('f')];
foreach ($l as $r) { $a = $r->getAttributes()[0]; var_dump($a->getTarget(), $a->isRepeated(), $a->getName()); }
var_dump(Attribute::TARGET_CLASS, Attribute::TARGET_PARAMETER);
#[Attribute(Attribute::TARGET_ALL | Attribute::IS_REPEATABLE)] class R {} #[R, R, A1] class D {} foreach ((new ReflectionClass('D'))->getAttributes() as $a) var_dump($a->getName(), $a->isRepeated()); var_dump((new ReflectionClass('D'))->getAttributes('R')[1]->isRepeated(), (new ReflectionClass('D'))->getAttributes('A1')[0]->isRepeated());
