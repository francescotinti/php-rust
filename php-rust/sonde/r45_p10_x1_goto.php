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
class GI2 extends DI { function __destruct(){ e('<'); $n=0; A: foreach([1,2] as $q){ try { if($n++<1) goto A; } finally { e('q'); } } e('>'); } }
t(1,function(){ foreach(new GI2([1,2],'o') as $a){ foreach(new GI2([1,2],'i') as $b){ goto L; } } L: e('a'); return 'E'; });
t(2,function(){ foreach(new GI2([1,2],'o') as $a){ try { foreach(new GI2([1,2],'i') as $b){ goto L; } } finally { e('F'); } } L: e('a'); return 'E'; });
t(3,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i') as $b){ goto L; } } L: return 'R'; });
t(4,function(){ $n=0; L: foreach(new DI([1,2],'o'.$n) as $a){ try { foreach(new DI([1,2],'i'.$n) as $b){ if($n++<2) goto L; } } finally { e('F'); } } return 'E'; });
t(5,function(){ foreach(new DI([1],'o') as $a){ try { try { foreach(new DI([1],'i') as $b){ goto L; } } finally { e('F'); } } finally { e('G'); } } L: e('a'); return 'E'; });
t(6,function(){ foreach(new DI([1],'o') as $a){ switch($a){ case 1: foreach(new DI([1],'i') as $b){ goto L; } } } L: e('a'); return 'E'; });
t(7,function(){ foreach(new DI([1],'o') as $a){ foreach(new DI([1],'i') as $b){ goto M; } M: e('m'); } e('a'); return 'E'; });
t(8,function(){ try { foreach(new DI([1],'o') as $a){ foreach(new DI([1],'i') as $b){ goto L; } } L: thr(); } catch(LogicException $x){ e('C'); } return 'E'; });
t(9,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1],'i') as $b){ try { goto L; } finally { e('f'); thr(); } } L: e('l'); } catch(LogicException $x){ e('C'); } } return 'E'; });
t(10,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'m') as $b){ foreach(new DI([1,2],'i') as $c){ break 3; } } } e('a'); return 'E'; });
t(11,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'m') as $b){ try { foreach(new DI([1,2],'i') as $c){ break 3; } } finally { e('f'); } } } finally { e('F'); } } e('a'); return 'E'; });
t(12,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'m') as $b){ try { foreach(new DI([1,2],'i') as $c){ return 'R'; } } finally { e('f'); } } } finally { e('F'); } } e('a'); return 'E'; });
t(13,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'m') as $b){ try { foreach(new DI([1,2],'i') as $c){ continue 3; } } finally { e('f'); } } } finally { e('F'); } } e('a'); return 'E'; });
t(14,function(){ $g=(function(){ foreach(new DI([1,2],'o') as $a){ foreach(new DI([1,2],'i') as $b){ yield $b; goto L; } } L: yield 9; })(); foreach($g as $v){ e($v); } return 'E'; });
t(15,function(){ $g=(function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'i') as $b){ yield $b; break 2; } } finally { e('F'); yield 8; } } yield 9; })(); foreach($g as $v){ e($v); } return 'E'; });
t(16,function(){ foreach(new DI([1,2],'o') as $a){ foreach(new GI2([1,2],'i') as $b){ try { continue 2; } finally { e('F'); } } } e('a'); return 'E'; });
t(17,function(){ foreach(new DI([1,2],'o') as $k=>&$a){ foreach(new DI([1],'i') as $b){ goto L; } } L: e('a'); return 'E'; });
t(18,function(){ $x=[1,2]; foreach($x as &$a){ foreach(new DI([1],'i') as $b){ foreach(new DI([1],'j') as $c){ goto L; } } } L: e('a'); return 'E'; });
