<?php
class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g1() { yield from [new D(1), new D(2)]; echo "after\n"; }
$g = g1(); $g->current(); try { $g->throw(new Error('x')); } catch (Throwable $e) { echo "caught\n"; } var_dump($g->current(), $g->key(), $g->valid()); unset($g); echo "a\n";
function g2() { yield from [new D(3), new D(4)]; }
$g = g2(); foreach ($g as $v) { echo $v->n, "\n"; } unset($v); echo "b\n"; unset($g); echo "c\n";
function g3() { yield new D(5); return 7; }
$g = g3(); foreach ($g as $v) { } unset($v); var_dump($g->getReturn(), $g->current()); echo "d\n"; $g = null; echo "e\n";
function g4() { yield new D(6); yield new D(7); }
$g = g4(); $g->current(); $g->next(); echo "f\n"; var_dump($g->send(1)); echo "g\n"; unset($g); echo "h\n";
