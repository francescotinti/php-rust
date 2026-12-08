<?php
class XE extends LogicException {}
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; } }
function thr($m){ throw new XE($m); }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?'obj':var_export($r,true); } catch(Throwable $e){ echo '|T ',$e->getMessage(); } unset($e,$r); echo "|\n"; }
t(1,function(){ try { try { try { echo 'b1'; return new D('c2'); } finally { return 'd3'; } } finally { throw new XE('g6'); } } catch(XE $e0){ echo 'c[',$e0->getMessage(),']'; return new D('q16'); } });
t(2,function(){ try { echo 'b1'; try { $p=new D('c2'); try { return new D('d3'); } finally { return 'g6'; } } finally { $r=new D('p15'); echo 'q16'; } } catch(XE $e0){ echo 'c'; } });
t(3,function(){ try { try { return new D('f5'); } finally { return 'g6'; } } finally { try { thr('m12'); } catch(XE $e3){ echo 'c[m12]'; $q=new D('l11'); } finally { $q=new D('p15'); } return new D('t19'); } });
t(4,function(){ try { try { return new D('a'); } finally { echo 'F1'; } } finally { echo 'F2'; } });
t(5,function(){ try { try { return new D('a'); } finally { try { return new D('b'); } finally { echo 'F1'; } } } finally { echo 'F2'; } });
t(7,function(){ try { try { return new D('a'); } finally { try { echo 'i'; } finally { return 'b'; } } } finally { echo 'F2'; } });
