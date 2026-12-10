<?php
class T { public static function __callStatic($n, $a) {} } $r = new ReflectionFunction(T::fail(...)); var_dump($r->getParameters()); $t = $r->getParameters()[0]->getType(); var_dump($t); var_dump($t->getName());
