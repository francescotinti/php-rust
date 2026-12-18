<?php
$c = function(){ return 1; }; foreach ([5, 1.5, true] as $s) var_dump($c->bindTo(null, $s)); class Z { private $p = 4; } $g = function() { return $this->p; }; var_dump($g->bindTo(new Z, "Z")(), $g->bindTo(new Z, new Z)(), Closure::bind($g, new Z, "\\Z")(), get_class($c->bindTo(null, "static")), get_class($c->bindTo(null, null)));
