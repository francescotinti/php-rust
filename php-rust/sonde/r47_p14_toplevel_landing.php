<?php
function e($s){ echo $s; }
class D { function __construct(public $t){} function __destruct(){ e('!'.$this->t); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }
function thr(...$a){ throw new LogicException('l'); } function id(...$a){ return $a[0]??null; }
function cl($t){ $l=new D($t); throw new LogicException('x'); }
function gl($d){ $l=$d; yield 1; yield 2; }
echo "#1 "; try { foreach(new DI([1,2],'i') as $v){ cl('a'); } } catch(LogicException $x){ e('C'); } e("s\n");
echo "#2 "; try { foreach([new D('i')] as $v){ $v=null; id(new D('t')); thr(); } } catch(LogicException $x){ e('C'); } e("s\n");
echo "#3 "; $k=new D('k'); try { foreach(new DI([1,2],'i') as $v){ $k=thr($k=null); } } catch(LogicException $x){ e('C'); } e("s\n");
echo "#4 "; try { foreach(new DI([1,2],'i') as $v){ foreach([new D('j')] as $w){ $w=null; thr(new D('t')); } } } catch(LogicException $x){ e('C'); } e("s\n");
echo "#5 "; array_map(function($o){ $o=null; try { foreach([new D('i')] as $v){ $v=null; thr(); } } catch(LogicException $x){ e('C'); } e('s'); }, [new D('a'), 5]); e("z\n");
echo "#6 "; try { foreach(new DI([1,2],'i') as $v){ [new D('p'), cl('a')]; } } catch(LogicException $x){ e('C'); } finally { e('F'); } e("s\n");
echo "#7 "; try { foreach(gl(new D('g')) as $v){ str_repeat(new D('s'), thr()); } } catch(LogicException $x){ e('C'); } e("s\n");
echo "#8 "; try { foreach([1,2] as $v){ try { foreach(new DI([1],"i$v") as $w){ thr(new D("t$v")); } } finally { e('F'); } } } catch(LogicException $x){ e('C'); } e("s\n");
echo "#9 "; foreach([1,2] as $v){ try { foreach(new DI([1],"i$v") as $w){ $aa=[2,1]; usort($aa, fn($p,$q)=>thr(new D('u'))); } } catch(LogicException $x){ e('C'); } } e("s\n");
echo "#10 "; $w=WeakReference::create($o=new D('w')); try { foreach([$o] as $v){ $o=null; $v=null; thr(); } } catch(LogicException $x){ e('C'.(int)($w->get()===null)); } e("s\n");
echo "#11 "; try { foreach(new DI([1,2],'i') as $v){ $x=new D('ov'); $x=thr(); } } catch(LogicException $x){ e('C'); } e("s\n");
echo "#12 "; $x=null; $aa=null; $v=null; $w=null; $k=null; e("end\n");
