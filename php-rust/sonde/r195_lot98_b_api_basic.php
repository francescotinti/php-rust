<?php
function dm($c, $m) {
    $r = new ReflectionMethod($c, $m);
    echo "$c::$m ret=", var_export($r->hasReturnType(), true), ":", $r->getReturnType(), " tent=", var_export($r->hasTentativeReturnType(), true), ":", $r->getTentativeReturnType();
    foreach ($r->getParameters() as $p) echo " | ", $p->hasType() ? $p->getType() : "-", " $", $p->getName(), $p->isOptional() ? "?" : "", $p->allowsNull() ? " n" : "";
    echo "\n";
}
dm("Countable", "count"); dm("ArrayObject", "__construct"); dm("ArrayObject", "offsetGet"); dm("Exception", "getMessage"); dm("DateTimeZone", "listIdentifiers"); dm("Iterator", "current"); dm("ArrayAccess", "offsetSet"); dm("DateTime", "format"); dm("SplObjectStorage", "offsetExists"); dm("IteratorAggregate", "getIterator"); dm("Stringable", "__toString"); dm("DateTimeImmutable", "setTime");
