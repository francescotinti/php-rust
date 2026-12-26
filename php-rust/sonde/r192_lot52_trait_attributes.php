<?php
#[Attribute(Attribute::TARGET_ALL)] class A { function __construct(public $v = 0) {} }
#[A(1)] trait T { function m() {} } #[A(2)] interface I {} #[A(3)] enum E {} #[A(4)] abstract class C { use T; }
foreach (['T','I','E','C'] as $n) { $as = (new ReflectionClass($n))->getAttributes(); var_dump($n, count($as), $as ? $as[0]->newInstance()->v : null, $as ? $as[0]->getTarget() : null); }
var_dump(class_exists('T'), trait_exists('T'));
