<?php
function g1() { $x = yield 1 and 2; var_dump($x); $y = yield 2 or 0; var_dump($y); } $g = g1(); var_dump($g->current()); $g->send(5); var_dump($g->current()); $g->send(0);
function g2() { yield from [1] and 0; return 3; } foreach (g2() as $v) { var_dump($v); }
function g3() { $r = yield 'k' => 1 and 0; var_dump($r); } $g = g3(); var_dump($g->key(), $g->current()); $g->send(9);
