<?php
$a = new ArrayObject; var_dump((array)1 instanceof stdClass, -1 instanceof stdClass, (object)[] instanceof stdClass, +1 instanceof stdClass, ~1 instanceof stdClass, !$a instanceof Countable, (bool)$a instanceof Countable, ((int)1) instanceof stdClass, (int)(1 instanceof stdClass), -(1 instanceof stdClass), @$x instanceof stdClass);
