<?php
function it() { yield 'k1' => 1; yield 'k2' => 2; yield 'k3' => 3; return 9; }
function bar($g) { $r = yield from $g; echo "ret $r\n"; yield 100; }
$gen = it(); $a = bar($gen); $b = bar($gen);
var_dump($a->current(), $b->current()); $gen->next(); var_dump($a->current(), $b->current(), $a->key());
$gen->next(); $gen->next(); var_dump($gen->valid(), $a->valid(), $a->current(), $a->key());
$a->next(); var_dump($a->current()); $b->next(); var_dump($b->current());
function ab() { yield 1; throw new Exception('boom'); }
function w($g, $n) { try { yield from $g; } catch (Exception $e) { echo "$n caught ", get_class($e), ': ', $e->getMessage(), "\n"; } yield "after$n"; }
$gen = ab(); $a = w($gen, 'a'); $b = w($gen, 'b'); $a->current(); $b->current(); $a->next();
var_dump($a->current(), $b->current(), $b->valid(), class_exists('ClosedGeneratorException'));
