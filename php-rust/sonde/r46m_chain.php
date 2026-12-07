<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?ch($r):$r; } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r); echo "\n"; }
function thr2(){ throw new DomainException('d'); }
t(1,function(){ try { throw new XE('a'); } finally { throw new RuntimeException('x'); } return 'E'; });
t(2,function(){ try { throw new XE('a'); } finally { throw new RuntimeException('x', 0, new XE('p')); } return 'E'; });
t(3,function(){ $a=new XE('a'); try { throw $a; } finally { throw $a; } return 'E'; });
t(4,function(){ $a=new XE('a'); $b=new RuntimeException('b',0,$a); try { throw $a; } finally { throw $b; } return 'E'; });
t(5,function(){ $a=new XE('a'); $b=new RuntimeException('b',0,$a); try { throw $b; } finally { throw $a; } return 'E'; });
t(6,function(){ try { try { throw new XE('a'); } finally { throw new XE('b'); } } finally { throw new XE('c'); } return 'E'; });
t(7,function(){ try { throw new XE('a'); } finally { try { throw new XE('b'); } finally { throw new XE('c'); } } return 'E'; });
t(8,function(){ try { throw new XE('a'); } finally { try { throw new XE('b'); } catch(XE $q){ echo 'q'; } } return 'E'; });
t(9,function(){ try { throw new XE('a'); } finally { try { throw new XE('b'); } catch(XE $q){ throw new RuntimeException('r'); } } return 'E'; });
t(10,function(){ try { try { throw new XE('a'); } finally { throw new XE('b'); } } catch(XE $q){ return $q; } return 'E'; });
t(12,function(){ try { throw new XE('a'); } finally { return 'R'; } return 'E'; });
t(13,function(){ $g=(function(){ try { yield 1; throw new XE('a'); } finally { throw new XE('b'); } })(); foreach($g as $v){} return 'E'; });
t(14,function(){ $f=function(){ try { throw new XE('a'); } finally { thr2(); } }; $f(); return 'E'; });
t(15,function(){ try { throw new XE('a'); } finally { try { thr2(); } finally { echo 'G'; } } return 'E'; });
t(16,function(){ try { intdiv(1,0); } finally { throw new XE('b'); } return 'E'; });
t(17,function(){ try { throw new XE('a'); } finally { intdiv(1,0); } return 'E'; });
t(18,function(){ try { throw new XE('a'); } catch(XE $q){ throw new XE('b'); } finally { throw new XE('c'); } return 'E'; });
t(19,function(){ array_map(function($v){ try { throw new XE('a'); } finally { throw new XE('b'.$v); } }, [1]); return 'E'; });
t(20,function(){ $r=new D('5'); try { throw new XE('a'); } finally { echo 'F'; throw new XE('b'); } return 'E'; });
echo "#21 end\n";
