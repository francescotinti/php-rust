<?php
class T { public function __call($n, $a) { var_dump($n, $a); } } $t = new T; $r = new ReflectionFunction($t->x(...)); var_dump($r->getNumberOfParameters(), $r->isVariadic(), $r->getParameters()[0]->name); $r2 = new ReflectionFunction(Closure::fromCallable([$t, "zz"])); var_dump(count($r2->getParameters()), $r2->getNumberOfParameters(), $r2->isVariadic()); $t->x(...)(1, k: 2);
