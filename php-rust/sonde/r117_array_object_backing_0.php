<?php
$o = new stdClass; $o->a = 1; $x = new ArrayObject($o); var_dump(count($x)); $y = new ArrayIterator($o); var_dump(count($y));
