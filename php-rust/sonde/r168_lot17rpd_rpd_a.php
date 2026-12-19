<?php
function f(callable $c, array $a, $n) {} $p = (new ReflectionFunction("f"))->getParameters(); var_dump($p[0]->isCallable(), $p[1]->isArray(), $p[2]->isArray());
