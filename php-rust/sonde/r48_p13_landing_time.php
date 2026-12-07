<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
class XE extends LogicException {}
class D { public $n; public $h; function __construct($n,$h=null){ $this->n=$n; $this->h=$h; } function __destruct(){ echo '~',$this->n; } }
function thr($m){ throw new XE($m); }
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ foreach($r as $k=>$v){ echo '<',is_object($v)?'o':$v,'>'; } $r=$r->getReturn(); } echo '|',is_object($r)?($r instanceof Throwable?ch($r):'obj'):(is_array($r)?json_encode($r):var_export($r,true)); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r,$k,$v); echo ' ;'; }

class DT { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '[',$this->n; try { foreach([1,2] as $v){ if($v==2) throw new XE('d'); } } catch(XE $e){ echo 'c'; } finally { echo 'f'; } echo ']'; } }
class DG { function __destruct(){ echo '[g'; foreach((function(){ try { yield 1; yield 2; } finally { echo 'gf'; } })() as $v){ echo $v; } echo ']'; } }
t(1,function(){ try { foreach([new DT('a')] as $v){ unset($v); thr('x'); } } catch(XE $e){ echo 'C'; } return 'n'; });
t(2,function(){ try { foreach([new DT('a'), new DT('b')] as $v){ unset($v); thr('x'); } } catch(XE $e){ echo 'C'; } return 'n'; });
t(3,function(){ try { foreach([new DG] as $v){ unset($v); thr('x'); } } catch(XE $e){ echo 'C'; } return 'n'; });
t(4,function(){ try { foreach([new DT('a')] as $v){ unset($v); try { thr('x'); } finally { echo 'F'; } } } catch(XE $e){ echo 'C'; } return 'n'; });
t(5,function(){ $keep=[]; for($i=0;$i<20000;$i++){ $keep[]=new stdClass; } $n=0; for($i=0;$i<20000;$i++){ try { foreach([new stdClass] as $v){ throw new XE('x'); } } catch(XE $e){ $n++; } } return [$n, count($keep)]; });
t(6,function(){ $n=0; $tmp=[]; for($i=0;$i<20000;$i++){ $tmp[$i%50]=new D2; try { foreach([$tmp[$i%50]] as $v){ throw new XE('x'); } } catch(XE $e){ $n++; } } return [$n, D2::$c]; });
class D2 { static $c=0; function __destruct(){ self::$c++; } }
t(7,function(){ $n=0; for($i=0;$i<5000;$i++){ $a=new stdClass; $b=new stdClass; $a->b=$b; $b->a=$a; try { foreach([$a] as $v){ throw new XE('x'); } } catch(XE $e){ $n++; } } gc_collect_cycles(); return $n; });
t(8,function(){ $f=function($d) use(&$f){ if($d==0){ foreach([new D('deep')] as $v){ unset($v); thr('x'); } } try { $f($d-1); } finally { echo $d; } }; try { $f(3); } catch(XE $e){ echo 'C'; } return 'n'; });
t(9,function(){ $o=[]; for($i=0;$i<3;$i++){ try { foreach([new D("i$i")] as $v){ unset($v); foreach([new D("j$i")] as $w){ unset($w); thr('x'); } } } catch(XE $e){ $o[]=$i; } finally { echo '|'; } } return $o; });
t(10,function(){ try { foreach([new D('a')] as $v){ unset($v); $x=new D('loc'); thr('x'); } } catch(XE $e){ echo 'C'; } echo 'after'; return 'n'; });
t(11,function(){ $x=new D('pre'); unset($x); $y=new D('pre2'); $y=null; try { foreach([new D('a')] as $v){ unset($v); thr('x'); } } catch(XE $e){ echo 'C'; } return 'n'; });
t(12,function(){ $h=new D('holder', new D('inner')); try { foreach([$h->h] as $v){ unset($v); $h=null; thr('x'); } } catch(XE $e){ echo 'C'; } echo 'after'; return 'n'; });
echo "\n#13 end\n";
