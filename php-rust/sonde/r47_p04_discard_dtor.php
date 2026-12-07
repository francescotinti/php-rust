<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?ch($r):(is_array($r)?json_encode($r):$r); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r); echo "\n"; }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }

t(1,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { echo 'F'; } });
t(2,function(){ try { try { throw new XE('a'); } finally { return new D('r'); } } finally { echo 'F'; } });
t(3,function(){ try { try { try { throw new XE('a'); } finally { return 1; } } finally { echo 'F'; } } finally { echo 'G'; } });
t(4,function(){ foreach([1,2] as $v){ try { try { throw new XE('a'.$v); } finally { return 1; } } finally { echo 'F'; } } });
t(5,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { echo 'F'; return 2; } });
t(6,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { echo 'F'; try { throw new XE('c'); } catch(XE $q){ echo 'c'; $q=null; echo 'n'; } } });
t(7,function(){ $l=new D('l'); try { try { throw new XE('a'); } finally { return 1; } } finally { echo 'F'; } });
echo "#8 end\n";
