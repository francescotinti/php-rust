<?php
class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g() { yield from [1, new D(1)]; }
$g = g(); try { $g->throw(new Error('in')); } catch (Throwable $e) { echo "caught\n"; } echo "end\n";
function h() { try { yield from [1, new D(2)]; } catch (Error $e) { echo "in catch\n"; } yield 5; }
$g = h(); $g->current(); echo $g->throw(new Error('in')), "end\n";
class T { function __destruct() { throw new Exception('dtor'); } }
function k() { yield from [1, new T]; }
$g = k(); $g->current();
try { $g->throw(new Error('in')); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), ' <- ', $e->getPrevious()->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
function z() { yield from [1, new D(3)]; echo "after\n"; }
foreach (z() as $v) { } unset($v); echo "done\n";
