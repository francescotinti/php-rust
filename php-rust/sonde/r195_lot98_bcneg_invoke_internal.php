<?php
$m = new ReflectionMethod("ArrayObject", "count"); echo $m->invoke(new ArrayObject([1, 2])), "\n";
$m = new ReflectionMethod("DateTime", "format"); echo $m->invokeArgs(new DateTime("2020-01-02", new DateTimeZone("UTC")), ["Y"]), "\n";
