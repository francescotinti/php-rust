<?php
$o = new stdClass; $o->a = 1; $o->b = 2; $o->c = 3;
var_dump(current($o), key($o), next($o), key($o), next($o), next($o), key($o), reset($o), end($o), prev($o), key($o));
