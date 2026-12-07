<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
class XE extends LogicException {}
class D { public $n; public $h; function __construct($n,$h=null){ $this->n=$n; $this->h=$h; } function __destruct(){ echo '~',$this->n; } }
function thr($m){ throw new XE($m); }
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ foreach($r as $k=>$v){ echo '<',is_object($v)?'o':$v,'>'; } $r=$r->getReturn(); } echo '|',is_object($r)?($r instanceof Throwable?ch($r):'obj'):(is_array($r)?json_encode($r):var_export($r,true)); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r,$k,$v); echo ' ;'; }

class It implements IteratorAggregate { public $o; function __construct($o){ $this->o=$o; } function getIterator(): Iterator { return new ArrayIterator([1,2]); } function __destruct(){ echo '~It'; } }
class Res { public static $keep=[]; public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; unset(self::$keep[$this->n]); } }
class Rz { public static $z; public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; if(self::$z===null){ self::$z=$this; } } }
t(1,function(){ try { foreach(new It(new D('1', new D('2', new D('3')))) as $v){ thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(2,function(){ $old=new D('old'); $old=null; try { foreach(new It(new D('1')) as $v){ thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(3,function(){ $k=new D('k'); try { foreach([$k, new D('t')] as $v){ thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; $k=null; echo 'z'; });
t(4,function(){ Res::$keep['B']=new D('heldB'); try { foreach([new Res('B')] as $v){ $v=null; thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(5,function(){ $x=new D('x'); $c=[$x]; unset($x); try { foreach([new D('i', null)] as $v){ $c=null; thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(6,function(){ try { foreach([new Rz('r1')] as $v){ $v=null; thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; Rz::$z=null; echo 'z'; Rz::$z=null; });
t(7,function(){ for($i=0;$i<3;$i++){ try { foreach([new D('i'.$i)] as $v){ thr('a'); } } catch(XE $e){ echo 'c'; } } echo 'after'; });
t(8,function(){ for($i=0;$i<3;$i++){ try { foreach([new D('i'.$i)] as $v){ unset($v); thr('a'); } } catch(XE $e){ echo 'c'; } } echo 'after'; });
t(9,function(){ $keep=[]; for($i=0;$i<2000;$i++){ $keep[]=new stdClass; } $t=new D('t'); $t=null; try { foreach([new D('i')] as $v){ unset($v); thr('a'); } } catch(XE $e){ echo 'c'; } echo count($keep); });
t(10,function(){ $n=0; for($i=0;$i<3000;$i++){ try { foreach([new stdClass] as $v){ thr('a'); } } catch(XE $e){ $n++; } } return $n; });
class DL { function __destruct(){ echo '[d'; try { foreach([new D('in')] as $v){ unset($v); thr('q'); } } catch(XE $e){ echo 'dc'; } echo ']'; } }
t(11,function(){ try { foreach([new DL] as $v){ unset($v); thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(12,function(){ $a=new D('A'); $b=new D('B', $a); $a->h=$b; unset($a,$b); try { foreach([new D('i')] as $v){ unset($v); thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; echo gc_collect_cycles(); });
t(13,function(){ $w=WeakReference::create($o=new D('o')); try { foreach([$o] as $v){ unset($v,$o); thr('a'); } } catch(XE $e){ echo 'c', var_export($w->get()===null,true); } echo 'after'; });
t(14,function(){ try { foreach([new D('1')] as $v){ foreach([new D('2')] as $w){ foreach([new D('3')] as $x){ unset($v,$w,$x); thr('a'); } } } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(15,function(){ try { foreach([new D('1')] as $v){ foreach([new D('2')] as $w){ thr('a'); } } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(16,function(){ try { foreach([new D('1')] as $v){ try { foreach([new D('2')] as $w){ thr('a'); } } finally { echo 'f'; } } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(17,function(){ try { foreach([new D('1')] as $v){ thr('a'); } } catch(XE $e){ $d=new D('2'); echo 'c'; } echo 'after'; });
t(18,function(){ try { foreach([new D('1')] as $v){ thr('a'); } } finally { $d=new D('2'); echo 'f'; } });
t(19,function(){ $s=new SplObjectStorage; $s->attach(new D('s')); try { foreach($s as $v){ thr('a'); } } catch(XE $e){ echo 'c'; } $s=null; echo 'after'; });
t(20,function(){ try { foreach((function(){ $l=new D('gl'); try { yield new D('y'); } finally { echo 'gf'; } })() as $v){ unset($v); thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(21,function(){ ob_start(); try { foreach([new D('1')] as $v){ unset($v); thr('a'); } } catch(XE $e){ echo 'c'; } $s=ob_get_clean(); return $s; });
t(22,function(){ try { foreach([new D('1')] as $k=>$v){ unset($v); echo strlen(str_repeat('x', 3)), thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(23,function(){ try { foreach([new D('1')] as $v){ unset($v); (new D('tmp'))->n . thr('a'); } } catch(XE $e){ echo 'c'; } echo 'after'; });
t(24,function(){ try { foreach([new D('1')] as $v){ unset($v); $z=[new D('arr'), thr('a')]; } } catch(XE $e){ echo 'c'; } echo 'after'; });
echo "\n#25 end\n";
