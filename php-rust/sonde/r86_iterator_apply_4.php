<?php
$x = iterator_apply(...); echo get_class($x), $x(new ArrayIterator([1, 2]), fn() => true);
