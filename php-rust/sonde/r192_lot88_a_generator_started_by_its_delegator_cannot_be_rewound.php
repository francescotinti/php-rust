<?php
function gen() { yield 1; yield 2; }
function from($g) { yield from $g; }
$g1 = gen(); $g2 = from($g1);
var_dump($g2->current());
try { $g1->rewind(); echo "rewound\n"; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
try { foreach ($g1 as $v) { var_dump($v); } } catch (Exception $e) { echo $e->getMessage(), "\n"; }
$h = from(gen()); $h->rewind();
foreach ($h as $v) { var_dump($v); }
