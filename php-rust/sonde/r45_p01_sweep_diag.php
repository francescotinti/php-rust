<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage().($x->getPrevious()?'<'.get_class($x->getPrevious()):''); } unset($x); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }
class D { function __construct(public $t,public $boom=false){} function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } function m(...$a){ return $this; } }
function id(...$a){ return $a[0]??null; }
function thr($m='l'){ throw new LogicException($m); }
set_error_handler(function($no,$s,$f,$l){ e('[W'.$l.':'.substr($s,0,14).']'); return true; });
t(1,function(){ try { foreach(new DI([1,2],'i') as $b){ $z = $u . nofunc(); } } catch(Error $x){ e('C'); } return 'E'; });
t(2,function(){ try { foreach(new DI([1,2],'i') as $b){ $z = $u + thr(); } } catch(LogicException $x){ e('C'); } return 'E'; });
t(3,function(){ try { foreach(new DI([1,2],'i') as $b){ $a=[]; $z = $a['k'] . thr(); } } catch(LogicException $x){ e('C'); } return 'E'; });
t(4,function(){ try { foreach(new DI([1,2],'i') as $b){ $z = "5 apples" + 1; $q = (int)"x" + thr(); } } catch(LogicException $x){ e('C'); } return 'E'; });
t(5,function(){ try { foreach(new DI([1,2],'i') as $b){ id(new D('t'), thr()); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(6,function(){ try { foreach(new DI([1,2],'i') as $b){ id(new D('t',true), thr()); } } catch(LogicException $x){ e('C'); } catch(DomainException $x){ e('X'.($x->getPrevious()?'p':'-')); } e('a'); return 'E'; });
t(7,function(){ try { id(new D('t',true), thr()); } catch(LogicException $x){ e('C'); } catch(DomainException $x){ e('X'.($x->getPrevious()?'p':'-')); } e('a'); return 'E'; });
t(8,function(){ try { foreach([1,2] as $b){ id(new D('t',true), thr()); } } catch(LogicException $x){ e('C'); } catch(DomainException $x){ e('X'.($x->getPrevious()?'p':'-')); } e('a'); return 'E'; });
t(9,function(){ try { foreach([1,2] as $b){ $o=new D('o'); $o=null; (new D('t'))->m(thr()); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(10,function(){ $f=function(){ $l=new D('L'); thr(); }; try { foreach(new DI([1,2],'i') as $b){ $f(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(11,function(){ $f=function(){ $l=new D('L',true); thr(); }; try { foreach(new DI([1,2],'i') as $b){ $f(); } } catch(LogicException $x){ e('C'); } catch(DomainException $x){ e('X'.($x->getPrevious()?'p':'-')); } e('a'); return 'E'; });
t(12,function(){ $f=function(){ $l=new D('L',true); thr(); }; try { foreach([1,2] as $b){ $f(); } } catch(LogicException $x){ e('C'); } catch(DomainException $x){ e('X'.($x->getPrevious()?'p':'-')); } e('a'); return 'E'; });
t(13,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ $f=function(){ $l=new D('L',true); thr(); }; $f(); } } catch(LogicException $x){ e('C'); } catch(DomainException $x){ e('X'.($x->getPrevious()?'p':'-')); } } e('a'); return 'E'; });
t(14,function(){ try { foreach(new DI([1,2],'i') as $b){ $x1=new D('v'); throw new LogicException('q'); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(15,function(){ try { foreach(new DI([1,2],'i') as $b){ throw new class('q') extends LogicException { function __destruct(){ e('~X'); } }; } } catch(LogicException $x){ e('C'); } unset($x); e('a'); return 'E'; });
t(16,function(){ try { foreach(new DI([1,2],'i') as $b){ try { throw new class('q') extends LogicException { function __destruct(){ e('~X'); } }; } finally { e('F'); } } } catch(LogicException $x){ e('C'); $x=null; e('n'); } e('a'); return 'E'; });
t(17,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ try { thr(); } finally { e('F'); return 'R'; } } } catch(LogicException $x){ e('C'); } } e('a'); return 'E'; });
t(18,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i'.$a) as $b){ try { thr(); } catch(LogicException $x){ e('c'); throw new RuntimeException('r',0,$x); } } } catch(RuntimeException $x){ e('C'); } } e('a'); return 'E'; });
t(19,function(){ $w=WeakReference::create($it=new DI([1,2],'i')); try { foreach($it as $b){ $it=null; thr(); } } catch(LogicException $x){ e('C'.(int)($w->get()===null)); } e('a'); return 'E'; });
t(20,function(){ $m=new WeakMap; $k=new DI([1,2],'i'); $m[$k]=new D('wv'); try { foreach($k as $b){ $k=null; thr(); } } catch(LogicException $x){ e('C'.count($m)); } e('a'); return 'E'; });
t(21,function(){ try { foreach(new DI([1,2],'i') as $b){ $a=new D('c1'); $c=new D('c2'); $a->o=$c; $c->o=$a; $a=$c=null; thr(); } } catch(LogicException $x){ e('C'.gc_collect_cycles()); } e('a'); return 'E'; });
t(22,function(){ try { foreach(new DI([1,2],'i') as $b){ echo new D('t'), thr(); } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(23,function(){ try { foreach(new DI([1,2],'i') as $b){ $r=[new D('p'), new D('q'), thr()]; } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(24,function(){ try { foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i') as $b){ $r=[new D('p'), thr()]; } } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(25,function(){ try { foreach(new DI([1,2],'i') as $b){ $r=new D('n1') . thr(); } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(26,function(){ try { foreach(new DI([1,2],'i') as $b){ $o=new D('keep'); $r=$o->m(new D('arg'))->m(thr()); } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(27,function(){ try { foreach(new DI([1,2],'i') as $b){ $u1 . $u2 . thr(); } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(28,function(){ try { foreach(new DI([1,2],'i') as $b){ $v=$u1; throw new LogicException($u2 ?? 'z'); } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(29,function(){ try { foreach(new DI([1,2],'i') as $b){ $v=[1][5]; thr(); } } catch(Throwable $x){ e('C'); } e('a'); return 'E'; });
t(30,function(){ try { foreach(new DI([1,2],'i') as $b){ $v=1%0; } } catch(Throwable $x){ e('C'.get_class($x)); } e('a'); return 'E'; });
t(31,function(){ try { foreach(new DI([1,2],'i') as $b){ $s="a"; $v=$s[5] . intdiv(1,0); } } catch(Throwable $x){ e('C'.get_class($x)); } e('a'); return 'E'; });
