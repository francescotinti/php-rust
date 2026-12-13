<?php
$c = function() { return isset($this) ? get_class($this) : "none"; }; echo $c(), "|"; class A {} echo Closure::bind($c, new A)(), "|", $c->call(new A);
