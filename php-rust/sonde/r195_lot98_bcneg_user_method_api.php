<?php
class A { function m(?int $a, string ...$r): array|false { return []; } }
$m = new ReflectionMethod("A", "m"); var_dump($m->hasReturnType(), (string)$m->getReturnType(), $m->hasTentativeReturnType(), $m->getTentativeReturnType());
foreach ($m->getParameters() as $p) echo $p, "\n";
