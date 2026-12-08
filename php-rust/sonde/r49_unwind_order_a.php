<?php
class Stop extends Exception {}
$O=''; $T=0;
function e($s){ global $O; $O.=$s; }
function tick(){ global $T; if(++$T>250) throw new Stop('LOOP'); }
function ch($e){ $s=''; $k=0; for($p=$e; $p && $k++<9; $p=$p->getPrevious()) $s.=(new ReflectionClass($p))->getShortName()[0].':'.$p->getMessage().'>'; return $s; }
function t($n,$f){ global $T,$O; $T=0; $O=''; echo "#$n "; try { $r=$f(); $r=is_object($r)?'obj':$r; } catch(Throwable $e){ $r='T '.ch($e); } unset($e); $f=null; echo $O,'|',$r,"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }
class D { function __construct(public $t){} function __destruct(){ e('!'.$this->t); } }
class XE extends LogicException { function __destruct(){ e('^'.$this->getMessage()); } }
function thr(...$a){ throw new LogicException('l'); }

function id(...$a){ return $a[0]??null; }
function mayb($b,...$a){ if($b) throw new LogicException('m'); return $a[0]??null; }
function land($t){ try { foreach(new DI([1,2],$t) as $v){ throw new LogicException('q'); } } catch(LogicException $e){ e('c'); } }
class DL extends D { function __destruct(){ e('['.$this->t); land($this->t.'n'); e(']'); } }
class DN extends D { function __destruct(){ e('!'.$this->t); $x=new D($this->t.'x'); $GLOBALS['keep']=new D($this->t.'k'); } }
class DG extends D { function __destruct(){ e('!'.$this->t.'g'.gc_collect_cycles()); } }
class DW extends D { public $w; function __construct($t){ parent::__construct($t); $this->w=WeakReference::create($this); } function __destruct(){ e('!'.$this->t.(int)($this->w->get()===$this)); } }
function cl($t,$b){ $l=new DL($t); if($b) throw new LogicException('x'); return 1; }
t(1,function(){ $d1=new DW('183'); str_repeat(new DW('185'), mayb(1,1)); });
t(2,function(){ $d1=new DW('183'); str_repeat(new D('185'), mayb(1,1)); });
t(3,function(){ $d1=new D('183'); str_repeat(new DW('185'), mayb(1,1)); });
t(4,function(){ try { $d1=new DW('183'); } finally { e('F'); str_repeat(new D('185'), mayb(1,1)); } });
t(5,function(){ try { $d1=new D('183'); } finally { e('F'); str_repeat(new DW('185'), mayb(1,1)); } });
t(6,function(){ $d1=new DW('183'); mayb(1, new DW('185')); });
t(7,function(){ $d1=new DW('183'); $x = [new DW('185'), mayb(1,1)]; });

t(9,function(){ $b=1; $a=1; $b=new DW('b'); $a=new DW('a'); mayb(1,1); });
t(10,function(){ $b=1; $a=1; $a=new DW('a'); $b=new DW('b'); mayb(1,1); });
t(11,function(){ $b=1; $a=1; $a=new DW('a'); $b=new DW('b'); return 1; });
t(12,function(){ foreach([new DW('i')] as $v) { $a=new DW('a'); str_repeat(new DW('s'), mayb(1,1)); } });
t(13,function(){ $a=new DW('a'); foreach([new DW('i'), new DW('j')] as $v) { str_repeat(new DW('s'), mayb(1,1)); } });
