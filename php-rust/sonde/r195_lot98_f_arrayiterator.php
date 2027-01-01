<?php
$o = new ArrayIterator(["a" => 1, "b" => 2]);
var_dump(current($o), next($o), key($o));
