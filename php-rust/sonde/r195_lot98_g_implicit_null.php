<?php
interface X {}
interface Y {}
function a(X&Y $x = null) {}
function b(int $x = null) {}
function c(int|string $x = null) {}
function d(X $x = null) {}
foreach (["a", "b", "c", "d"] as $n) {
    $t = (new ReflectionFunction($n))->getParameters()[0]->getType();
    echo $n, ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), "\n";
}
