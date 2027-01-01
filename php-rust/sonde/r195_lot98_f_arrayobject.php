<?php
$o = new ArrayObject([1, 2, 3]);
var_dump(reset($o), current($o), key($o), end($o));
