<?php
function &g(){ $v=24; yield $v; return 42; } $g=g(); foreach($g as $x){} var_dump($g->getReturn()); function &k(){ yield 1; } foreach(k() as $x){ var_dump($x); }
