<?php
trait TX { private $tx = 1; } class W { use TX; } $g = fn() => $this->tx; try { var_dump(Closure::bind($g, new W, "TX")()); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(Closure::bind($g, new W, "W")()); $c = function() {}; var_dump($c->bindTo(null, "STATIC"), get_class($c->bindTo(null, "static")));
