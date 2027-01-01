<?php
interface X {}
function a(iterable $x) {}
function b(?iterable $x) {}
function c(iterable|int $x) {}
function d(iterable|null $x) {}
function e(X|iterable $x) {}
function f(): iterable {}
foreach (["a", "b", "c", "d", "e", "f"] as $n) {
    $r = new ReflectionFunction($n);
    $t = $n === "f" ? $r->getReturnType() : $r->getParameters()[0]->getType();
    echo $n, ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true);
    if ($t instanceof ReflectionNamedType) echo " ", $t->getName(), " ", var_export($t->isBuiltin(), true);
    else foreach ($t->getTypes() as $m) echo " [", get_class($m), " ", $m, "]";
    echo "\n";
}
