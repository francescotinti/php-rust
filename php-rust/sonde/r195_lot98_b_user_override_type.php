<?php
class A extends ArrayObject { function count(): int { return 1; } #[\ReturnTypeWillChange] function offsetGet($k) { return 1; } }
$m = new ReflectionMethod("A", "count"); var_dump($m->hasReturnType(), (string)$m->getReturnType(), $m->hasTentativeReturnType());
$m = new ReflectionMethod("A", "offsetGet"); var_dump($m->hasReturnType(), $m->hasTentativeReturnType(), $m->getParameters()[0]->hasType());
