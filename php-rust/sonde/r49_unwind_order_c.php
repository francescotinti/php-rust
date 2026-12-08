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
t(1,function(){ $n=0; foreach((function() use(&$n){ e('g'); yield 1; try { $d1=new DW('183'); } finally { e('F'); str_repeat(new DW('185'), mayb(1,1)); } })() as $y1){ e('<>'); } return 'E'; });
t(2,function(){ $n=0; foreach((function() use(&$n){ e('g'); yield 1; $d1=new D('183'); str_repeat(new D('185'), mayb(1,1)); })() as $y1){ e('<>'); } return 'E'; });
t(3,function(){ $d1=new D('183'); str_repeat(new D('185'), mayb(1,1)); });
t(4,function(){ try { foreach([new DW('191')] as $q191){ mayb(1, new DW('192')); } } catch(LogicException $e){ e('C'); } e('r'); });
t(5,function(){ try { foreach([new D('191')] as $q191){ mayb(1, new D('192')); } } catch(LogicException $e){ e('C'); } e('r'); });
t(6,function(){ $g=(function(){ yield 1; $d1=new D('183'); str_repeat(new D('185'), mayb(1,1)); })(); $g->current(); try { $g->next(); } catch(LogicException $e){ e('C'); } e('r'); });
t(7,function(){ foreach((function(){ e('g'); yield 1; try { throw new XE('2'); } catch(LogicException $e){ e('C'); } finally { e('F'); str_repeat(new DG('131'), mayb(1,1)); } })() as $y1){ e('<>'); } return 'r'; });
