<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
class D { function __construct(public $t, public $k=null){} function __destruct(){ e('!'.$this->t); } function m(...$a){ return $this; } }
class XE extends LogicException { function __destruct(){ e('^'.$this->getMessage()); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }
function thr(...$a){ throw new LogicException('l'); }
function g($a){ foreach($a as $x){ yield $x; } }
function cl($t){ $l=new D($t); throw new LogicException('x'); }
function cl2($t){ $l=new D($t.'o'); cl($t.'i'); }
function land($t){ try { foreach(new DI([1,2],$t) as $v){ throw new LogicException('q'); } } catch(LogicException $e){ e('c'); } }
// destructors with side effects
class DL { function __construct(public $t){} function __destruct(){ e('['.$this->t); land($this->t.'n'); e(']'); } }
class DT { function __construct(public $t){} function __destruct(){ e('!'.$this->t); throw new RuntimeException('dt'); } }
class DG { function __construct(public $t){} function __destruct(){ e('!'.$this->t.gc_collect_cycles()); } }
class DN { function __construct(public $t){} function __destruct(){ e('!'.$this->t); $x=new D($this->t.'x'); $GLOBALS['keep'][]=new D($this->t.'k'); } }
class DC { public $me; function __construct(public $t){ $this->me=$this; } function __destruct(){ e('!'.$this->t); } }
function id(...$a){ return $a[0]??null; }
t(1,function(){ try { foreach([new D('i'),2] as $v){ cl('a'); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(2,function(){ try { foreach([new D('i')] as $v){ $v=null; id(new D('t')); thr(); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(3,function(){ $k=new D('k'); try { foreach(new DI([1,2],'i') as $v){ $k=thr($k=null); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(4,function(){ try { foreach(new DI([1,2],'i') as $v){ foreach([new D('j')] as $w){ $w=null; thr(new D('t')); } } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(5,function(){ array_map(function($o){ $o=null; try { foreach([new D('i')] as $v){ $v=null; thr(); } } catch(LogicException $e){ e('C'); } e('s'); }, [new D('a'), 5]); e('z'); return 'E'; });
t(6,function(){ try { foreach(new DI([1,2],'i') as $v){ [new D('p'), cl('a')]; } } catch(LogicException $e){ e('C'); } finally { e('F'); } e('s'); return 'E'; });
t(7,function(){ $w=WeakReference::create($o=new D('w')); try { foreach([$o] as $v){ $o=null; $v=null; thr(); } } catch(LogicException $e){ e('C'.(int)($w->get()===null)); } e('s'.(int)($w->get()===null)); return 'E'; });
t(8,function(){ $m=new WeakMap; $o=new D('w'); $m[$o]=1; try { foreach([1] as $v){ foreach([$o] as $q){ $o=null; $q=null; thr(); } } } catch(LogicException $e){ e('C'.count($m)); } e('s'.count($m)); return 'E'; });
t(9,function(){ try { foreach([new DL('i'),2] as $v){ cl('a'); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(10,function(){ try { foreach([new DL('i')] as $v){ $v=null; id(new DL('t')); thr(); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(11,function(){ $k=new DL('k'); try { foreach(new DI([1,2],'i') as $v){ $k=thr($k=null); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(12,function(){ try { foreach(new DI([1,2],'i') as $v){ foreach([new DL('j')] as $w){ $w=null; thr(new DL('t')); } } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(13,function(){ array_map(function($o){ $o=null; try { foreach([new DL('i')] as $v){ $v=null; thr(); } } catch(LogicException $e){ e('C'); } e('s'); }, [new DL('a'), 5]); e('z'); return 'E'; });
t(14,function(){ try { foreach(new DI([1,2],'i') as $v){ [new DL('p'), cl('a')]; } } catch(LogicException $e){ e('C'); } finally { e('F'); } e('s'); return 'E'; });
t(15,function(){ $w=WeakReference::create($o=new DL('w')); try { foreach([$o] as $v){ $o=null; $v=null; thr(); } } catch(LogicException $e){ e('C'.(int)($w->get()===null)); } e('s'.(int)($w->get()===null)); return 'E'; });
t(16,function(){ $m=new WeakMap; $o=new DL('w'); $m[$o]=1; try { foreach([1] as $v){ foreach([$o] as $q){ $o=null; $q=null; thr(); } } } catch(LogicException $e){ e('C'.count($m)); } e('s'.count($m)); return 'E'; });
t(17,function(){ try { foreach([new DG('i'),2] as $v){ cl('a'); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(18,function(){ try { foreach([new DG('i')] as $v){ $v=null; id(new DG('t')); thr(); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(19,function(){ $k=new DG('k'); try { foreach(new DI([1,2],'i') as $v){ $k=thr($k=null); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(20,function(){ try { foreach(new DI([1,2],'i') as $v){ foreach([new DG('j')] as $w){ $w=null; thr(new DG('t')); } } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(21,function(){ array_map(function($o){ $o=null; try { foreach([new DG('i')] as $v){ $v=null; thr(); } } catch(LogicException $e){ e('C'); } e('s'); }, [new DG('a'), 5]); e('z'); return 'E'; });
t(22,function(){ try { foreach(new DI([1,2],'i') as $v){ [new DG('p'), cl('a')]; } } catch(LogicException $e){ e('C'); } finally { e('F'); } e('s'); return 'E'; });
t(23,function(){ $w=WeakReference::create($o=new DG('w')); try { foreach([$o] as $v){ $o=null; $v=null; thr(); } } catch(LogicException $e){ e('C'.(int)($w->get()===null)); } e('s'.(int)($w->get()===null)); return 'E'; });
t(24,function(){ $m=new WeakMap; $o=new DG('w'); $m[$o]=1; try { foreach([1] as $v){ foreach([$o] as $q){ $o=null; $q=null; thr(); } } } catch(LogicException $e){ e('C'.count($m)); } e('s'.count($m)); return 'E'; });
t(25,function(){ try { foreach([new DN('i'),2] as $v){ cl('a'); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(26,function(){ try { foreach([new DN('i')] as $v){ $v=null; id(new DN('t')); thr(); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(27,function(){ $k=new DN('k'); try { foreach(new DI([1,2],'i') as $v){ $k=thr($k=null); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(28,function(){ try { foreach(new DI([1,2],'i') as $v){ foreach([new DN('j')] as $w){ $w=null; thr(new DN('t')); } } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(29,function(){ array_map(function($o){ $o=null; try { foreach([new DN('i')] as $v){ $v=null; thr(); } } catch(LogicException $e){ e('C'); } e('s'); }, [new DN('a'), 5]); e('z'); return 'E'; });
t(30,function(){ try { foreach(new DI([1,2],'i') as $v){ [new DN('p'), cl('a')]; } } catch(LogicException $e){ e('C'); } finally { e('F'); } e('s'); return 'E'; });
t(31,function(){ $w=WeakReference::create($o=new DN('w')); try { foreach([$o] as $v){ $o=null; $v=null; thr(); } } catch(LogicException $e){ e('C'.(int)($w->get()===null)); } e('s'.(int)($w->get()===null)); return 'E'; });
t(32,function(){ $m=new WeakMap; $o=new DN('w'); $m[$o]=1; try { foreach([1] as $v){ foreach([$o] as $q){ $o=null; $q=null; thr(); } } } catch(LogicException $e){ e('C'.count($m)); } e('s'.count($m)); return 'E'; });
t(33,function(){ try { foreach([new DC('i'),2] as $v){ cl('a'); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(34,function(){ try { foreach([new DC('i')] as $v){ $v=null; id(new DC('t')); thr(); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(35,function(){ $k=new DC('k'); try { foreach(new DI([1,2],'i') as $v){ $k=thr($k=null); } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(36,function(){ try { foreach(new DI([1,2],'i') as $v){ foreach([new DC('j')] as $w){ $w=null; thr(new DC('t')); } } } catch(LogicException $e){ e('C'); } e('s'); return 'E'; });
t(37,function(){ array_map(function($o){ $o=null; try { foreach([new DC('i')] as $v){ $v=null; thr(); } } catch(LogicException $e){ e('C'); } e('s'); }, [new DC('a'), 5]); e('z'); return 'E'; });
t(38,function(){ try { foreach(new DI([1,2],'i') as $v){ [new DC('p'), cl('a')]; } } catch(LogicException $e){ e('C'); } finally { e('F'); } e('s'); return 'E'; });
t(39,function(){ $w=WeakReference::create($o=new DC('w')); try { foreach([$o] as $v){ $o=null; $v=null; thr(); } } catch(LogicException $e){ e('C'.(int)($w->get()===null)); } e('s'.(int)($w->get()===null)); return 'E'; });
t(40,function(){ $m=new WeakMap; $o=new DC('w'); $m[$o]=1; try { foreach([1] as $v){ foreach([$o] as $q){ $o=null; $q=null; thr(); } } } catch(LogicException $e){ e('C'.count($m)); } e('s'.count($m)); return 'E'; });
echo "#41 end\n";
