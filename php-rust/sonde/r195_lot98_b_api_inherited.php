<?php
function dm($c, $m) {
    $r = new ReflectionMethod($c, $m);
    echo "$c::$m ret=", var_export($r->hasReturnType(), true), ":", $r->getReturnType(), " tent=", var_export($r->hasTentativeReturnType(), true), ":", $r->getTentativeReturnType();
    foreach ($r->getParameters() as $p) echo " | ", $p->hasType() ? $p->getType() : "-", " $", $p->getName(), $p->isOptional() ? "?" : "", $p->allowsNull() ? " n" : "";
    echo "\n";
}
class A extends ArrayObject {}
class B extends ArrayObject { function count(): int { return 0; } }
dm("A", "count"); dm("B", "count"); dm("A", "offsetSet");
