<?php
interface X {}
interface Y {}
class C {
    function a(): static {}
    function b(): ?static {}
    function c(): never {}
    function d(): void {}
    function e(): (X&Y)|null {}
    function f(): self|array {}
    function g(): true {}
    function h(): null {}
}
foreach ((new ReflectionClass("C"))->getMethods() as $m) {
    $t = $m->getReturnType();
    echo $m->getName(), ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), "\n";
}
