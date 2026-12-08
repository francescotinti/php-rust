<?php
class XE extends LogicException {}
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; } }
function thr($m){ throw new XE($m); }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?'obj':var_export($r,true); } catch(Throwable $e){ echo '|T ',$e->getMessage(); } unset($e,$r); echo "|\n"; }
function f1(){ echo 'b1'; try { return new D('c2'); } finally { try { return 'd3'; } finally { throw new XE('e4'); } } }
t(1,function(){ try { return f1(); } catch(XE $e){ echo 'FZ'; return 'z'; } });
function f2(){ echo 'b1'; try { return new D('c2'); } finally { try { return 'd3'; } finally { echo 'F'; } } }
t(2,function(){ return f2(); });
function f3(){ echo 'b1'; try { return new D('c2'); } finally { throw new XE('e4'); } }
t(3,function(){ try { return f3(); } catch(XE $e){ echo 'FZ'; return 'z'; } });
function f4(){ echo 'b1'; try { return new D('c2'); } finally { try { throw new XE('e4'); } finally { echo 'F'; } } }
t(4,function(){ try { return f4(); } catch(XE $e){ echo 'FZ'; return 'z'; } });
function f5(){ try { return new D('f5'); } finally { try { thr('m12'); } catch(XE $e){ echo 'c'; } $l=new D('l11'); echo 'p15'; } }
t(5,function(){ return f5(); });
function f6(){ echo 'd3'; try { return new D('e4'); } finally { try { return new D('i8'); } finally { } } }
t(6,function(){ return f6(); });
function f7(){ try { return new D('e4'); } finally { try { return new D('i8'); } finally { echo 'F'; } } }
t(7,function(){ return f7(); });
function g8(){ $l=new D('gh7'); yield 1; yield 2; }
t(8,function(){ foreach(g8() as $v){ break; } echo 'end'; });
t(9,function(){ $g=g8(); $g->current(); unset($g); echo 'end'; });
t(10,function(){ $g=g8(); $g->current(); $g=null; echo 'end'; });
t(11,function(){ g8()->current(); echo 'end'; });
