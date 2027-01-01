<?php
interface X {}
interface Y {}
class C {
    public ?int $a;
    public int|null $b;
    public X|Y|null $c;
    public (X&Y)|null $d;
    public (X&Y)|int $e;
    public null|string $f;
    public mixed $g;
    public ?X $h;
    public X|null $i;
    public int|string|null $j;
    public false|null $k;
}
foreach ((new ReflectionClass("C"))->getProperties() as $p) {
    $t = $p->getType();
    echo $p->getName(), ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true);
    if (!($t instanceof ReflectionNamedType)) foreach ($t->getTypes() as $m) echo " [", get_class($m), " ", $m, " ", var_export($m->allowsNull(), true), "]";
    echo "\n";
}
