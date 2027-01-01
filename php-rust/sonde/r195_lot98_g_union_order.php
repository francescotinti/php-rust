<?php
interface X {}
class C {
    public string|int|X|array|bool|float|null $a;
    public false|X|iterable $b;
    public X|string|null $c = null;
}
foreach ((new ReflectionClass("C"))->getProperties() as $p) {
    $t = $p->getType(); echo $p->getName(), ": ", $t;
    foreach ($t->getTypes() as $m) echo " [", $m, "]";
    echo "\n";
}
