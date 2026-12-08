<?php
class D { public $t; function __construct($t){ $this->t = $t; } function __destruct(){ echo '[', $this->t, ']'; } }
function t($n,$f){ echo "#$n "; try { $f(); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo "|\n"; }
function inner() { yield new D('d1'); }
function outer() { foreach ([new D('d2')] as $v) { yield from inner(); } }
t(1,function(){ $g = outer(); $g->current(); unset($g); echo 'G'; $n = new D('d3'); unset($n); echo "."; });
function in2() { $l = new D('i'); try { yield 1; yield 2; } finally { echo '(fi)'; } }
function out2() { $l = new D('o'); try { yield from in2(); } finally { echo '(fo)'; } }
t(2,function(){ $g = out2(); $g->current(); unset($g); echo "G"; });
function out3() { $l = new D('o3'); yield from [new D('a1'), new D('a2')]; }
t(3,function(){ $g = out3(); $g->current(); unset($g); echo "G"; });
function out4() { try { try { yield 1; } finally { echo '(f1)'; yield 9; echo '(f1b)'; } } finally { echo '(f2)'; } }
t(4,function(){ $g = out4(); $g->current(); unset($g); echo "G"; });
function out5() { try { yield 1; } finally { echo '(f5)'; throw new Exception('x'); } }
t(5,function(){ $g = out5(); $g->current(); unset($g); echo "G"; });
function out6() { foreach ([1,2] as $v) { try { yield $v; } finally { echo "(f6:$v)"; } } }
t(6,function(){ $g = out6(); $g->current(); $g->next(); unset($g); echo "G"; });
t(7,function(){ $g = out5(); $g->current(); });
function out8() { try { yield 1; } finally { echo '(f8)'; return 5; } }
t(8,function(){ $g = out8(); $g->current(); $g = null; echo "G"; });
function out9() { try { yield 1; } catch (Exception $e) { echo '(c9)'; } finally { echo '(f9)'; } echo '(after)'; }
t(9,function(){ $g = out9(); $g->current(); $g = null; echo "G"; });
$g = out2(); $g->current(); echo "shutdown\n";
