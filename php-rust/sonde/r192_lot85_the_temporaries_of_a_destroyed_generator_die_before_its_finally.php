<?php
class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D{$this->n}\n"; } }
class T { function __destruct() { echo "T\n"; throw new Exception('dt'); } }
function g1() { try { foreach ([new D(1), new D(2)] as $v) { yield $v; } } finally { echo "Finally1\n"; } }
$g = g1(); $g->rewind(); echo "a\n"; unset($g); echo "b\n";
function g2() { $l = new D(3); try { var_dump(new D(4), yield); } finally { echo "Finally2\n"; } }
$g = g2(); $g->rewind(); unset($g); echo "c\n";
function g3() { try { foreach (g1() as $v) { yield $v; } } finally { echo "Finally3\n"; } }
$g = g3(); $g->rewind(); unset($g); echo "d\n";
function g4() { try { foreach ([1, new T] as $v) { yield $v; } } finally { echo "Finally4\n"; } }
$g = g4(); $g->rewind(); try { unset($g); } catch (Exception $e) { echo 'caught ', $e->getMessage(), "\n"; } echo "e\n";
