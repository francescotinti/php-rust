<?php
function gen() { yield 1; yield 2; yield 3; }
function from($g) { yield from $g; }
$g1 = gen(); $g2 = from($g1); $g3 = from($g2);
var_dump($g3->current());
$g2->next(); var_dump($g2->current());
$g2->next(); var_dump($g2->current());
$h = from(from(gen()));
foreach ($h as $v) { var_dump($v); }
