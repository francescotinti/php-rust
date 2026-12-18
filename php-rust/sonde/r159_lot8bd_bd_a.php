<?php
$c = function(){ return 1; }; var_dump($c->bindTo(new stdClass, "AAAABBBB")); var_dump(Closure::bind($c, null, "Nope"));
