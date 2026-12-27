<?php
function gen() { $x = yield 1; var_dump($x); yield 2; } $g = gen(); $g->current(); $g->send($y); try { $g->throw($z); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } $v = 5; $h = gen(); $h->current(); $h->send($v); function g2() { $g = yield; $g->send($w); } $k = g2(); try { $k->send($k); } catch (Error $e) { echo $e->getMessage(), "\n"; }
