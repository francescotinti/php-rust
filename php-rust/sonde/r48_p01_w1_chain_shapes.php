<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
class XE extends LogicException {}
class D { public $n; public $h; function __construct($n,$h=null){ $this->n=$n; $this->h=$h; } function __destruct(){ echo '~',$this->n; } }
function thr($m){ throw new XE($m); }
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ foreach($r as $k=>$v){ echo '<',is_object($v)?'o':$v,'>'; } $r=$r->getReturn(); } echo '|',is_object($r)?($r instanceof Throwable?ch($r):'obj'):(is_array($r)?json_encode($r):var_export($r,true)); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r,$k,$v); echo ' ;'; }

function r1(){ try { try { throw new XE('a'); } finally { return 1; } } finally { thr('b'); } }
function r2(){ try { try { throw new XE('a'); } finally { return thr('r'); } } finally { echo 'F'; } }
function r3(){ try { try { throw new XE('a'); } finally { return thr('r'); } } finally { thr('b'); } }
function r4(){ try { try { throw new XE('a'); } finally { try { return 1; } finally { thr('i'); } } } finally { thr('b'); } }
function r5(){ foreach([1,2] as $v){ try { try { try { throw new XE('a'.$v); } finally { return 1; } } finally { thr('b'.$v); } } catch(XE $e){ echo ch($e),';'; } try { throw new XE('c'.$v); } finally { try { thr('d'.$v); } catch(XE $e){ echo ch($e),';'; } return 'r'.$v; } } return 'end'; }
function r6(){ for($i=0;$i<3;$i++){ try { try { try { throw new XE('a'.$i); } finally { if($i==1) return 1; } } catch(XE $e){ echo 'c',$e->getMessage(); } } finally { if($i==1) thr('b'); } } }
function r7(){ try { try { throw new XE('a'); } finally { try { thr('x'); } catch(XE $e){ return $e; } } } finally { thr('b'); } }
function &r8(){ static $s=5; try { try { throw new XE('a'); } finally { return $s; } } finally { thr('b'); } }
function r9(){ try { try { throw new XE('a'); } catch(XE $e){ return $e; } finally { echo 'f'; } } finally { thr('b'); } }
function r10(){ try { try { throw new XE('a'); } finally { try { try { throw new XE('c'); } finally { return 1; } } finally { echo 'm'; } } } finally { thr('b'); } }
function r11(){ try { try { try { throw new XE('a'); } finally { throw new XE('c'); } } finally { try { return 1; } finally { echo 'm'; } } } finally { thr('b'); } }
function r12(){ try { throw new XE('a'); } finally { try { try { return 1; } finally { thr('i'); } } catch(XE $e){ echo 'c[',ch($e),']'; } echo 'after'; } }
function r13(){ try { throw new XE('a'); } finally { try { try { return 1; } finally { thr('i'); } } catch(XE $e){ echo 'c[',ch($e),']'; thr('j'); } } }
function r14(){ try { try { throw new XE('a'); } finally { return 1; } } finally { try { thr('b'); } finally { try { thr('c'); } catch(XE $e){ echo 'k[',ch($e),']'; } } } }
function r15(){ try { try { try { throw new XE('a'); } finally { return 1; } } finally { echo 'm'; } } catch(XE $e){ echo 'no'; } finally { thr('b'); } }
function r16(){ try { try { return 0; } finally { try { throw new XE('a'); } finally { return 1; } } } finally { thr('b'); } }
function r17(){ try { try { throw new XE('a'); } finally { return (function(){ try { throw new XE('n'); } finally { return 7; } })(); } } finally { thr('b'); } }
function r18(){ try { try { throw new XE('a'); } finally { $f=function(){ try { try { throw new XE('n'); } finally { return 7; } } finally { thr('nb'); } }; try { $f(); } catch(XE $e){ echo 'c[',ch($e),']'; } } } finally { thr('b'); } }
function r19(){ $i=0; while(true){ $i++; try { try { throw new XE('a'.$i); } finally { if($i==3) return 1; echo 'n',$i; } } catch(XE $e){ echo 'c',$i; } finally { if($i==3) thr('b'); echo 'w',$i; } } }
function r20(){ try { try { throw new XE('a'); } finally { switch(1){ case 1: return 1; } } } finally { thr('b'); } }
function r21(){ try { try { throw new XE('a'); } finally { return match(true){ default => 1 }; } } finally { new XE('unused'); thr('b'); } }
function r22(){ try { try { intdiv(1,0); } finally { return 1; } } finally { $x=[]; $x->m(); } }
function r23(){ try { try { throw new XE('a'); } finally { return 1; } } finally { try { try { thr('b'); } finally { return 2; } } finally { thr('c'); } } }
function r24(){ try { try { throw new XE('a'); } finally { try { throw new XE('b'); } finally { return 1; } } } finally { echo 'F'; } }
function r25(){ try { try { throw new XE('a'); } finally { echo 'f'; } } finally { try { return 1; } finally { thr('c'); } } }
function r26(){ try { try { try { throw new XE('a'); } finally { echo 'f'; } } finally { try { return 1; } finally { echo 'g'; } } } finally { thr('c'); } }
t(1,function(){ return r1(); });
t(2,function(){ return r2(); });
t(3,function(){ return r3(); });
t(4,function(){ return r4(); });
t(5,function(){ return r5(); });
t(6,function(){ return r6(); });
t(7,function(){ return r7(); });
t(8,function(){ return r8(); });
t(9,function(){ return r9(); });
t(10,function(){ return r10(); });
t(11,function(){ return r11(); });
t(12,function(){ return r12(); });
t(13,function(){ return r13(); });
t(14,function(){ return r14(); });
t(15,function(){ return r15(); });
t(16,function(){ return r16(); });
t(17,function(){ return r17(); });
t(18,function(){ return r18(); });
t(19,function(){ return r19(); });
t(20,function(){ return r20(); });
t(21,function(){ return r21(); });
t(22,function(){ return r22(); });
t(23,function(){ return r23(); });
t(24,function(){ return r24(); });
t(25,function(){ return r25(); });
t(26,function(){ return r26(); });
t(27,function(){ try { r1(); } catch(XE $e){ return [ch($e), $e->getPrevious()===null, $e->getLine()>0]; } });
t(28,function(){ $g=(function(){ try { try { yield 1; throw new XE('a'); } finally { return 1; } } finally { yield 2; thr('b'); } })(); foreach($g as $v) echo $v; });
t(29,function(){ $g=(function(){ try { try { throw new XE('a'); } finally { yield 1; return 1; } } finally { thr('b'); } })(); foreach($g as $v) echo $v; });
t(30,function(){ $g=(function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { yield 2; } })(); foreach($g as $v){ echo $v; break; } unset($g); return 'u'; });
t(31,function(){ return array_map(fn($x)=>r12(), [1,2]); });
t(32,function(){ usort($a, 'r1'); $b=[3,1]; usort($b, fn($x,$y)=>r1()); });
echo "\n#33 end\n";
