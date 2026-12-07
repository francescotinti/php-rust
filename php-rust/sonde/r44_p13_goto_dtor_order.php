<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } unset($x); $f=null; echo "#$n ",$O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }

t(1,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ goto L; } } L: return 'E'; });
t(2,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ goto L; } } } L: return 'E'; });
t(3,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { goto L; } finally { e('F'); } } } L: return 'E'; });
t(4,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ goto L; } } L: e('x'); return 'E'; });
t(5,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ break 2; } } return 'E'; });
t(6,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ return 'R'; } } return 'E'; });
t(7,function(){ foreach(new DI([1,2],'1') as $a){ try { foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ goto L; } } } finally { e('F'); } } L: return 'E'; });
t(8,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { break 2; } finally { e('F'); } } } return 'E'; });
t(9,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { continue 2; } finally { e('F'); } } } return 'E'; });
t(10,function(){ foreach(new DI([1],'1') as $a){ foreach(g([1,2]) as $y){ foreach(new DI([1,2],'2') as $b){ goto L; } } } L: return 'E'; });
t(11,function(){ $f=function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ goto L; } } L: }; $f(); e('|'); return 'E'; });
t(12,function(){ foreach(new DI([1,2],'1') as $a){ goto L; } L: return 'E'; });
