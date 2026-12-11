<?php
$it = new ArrayIterator([1,2,3]); var_dump(iterator_apply($it, function () use ($it) { echo $it->current(); return true; }), iterator_apply($it, fn() => false), iterator_apply($it, fn($a, $b) => print("$a$b") && true, [7, 8]));
