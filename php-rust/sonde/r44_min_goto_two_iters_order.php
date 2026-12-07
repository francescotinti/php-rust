<?php
class Stop extends Exception {}
$O=''; $T=0;
function e($s){ global $O; $O.=$s; }
function tick(){ global $T; if(++$T>250) throw new Stop('LOOP'); }
function t($n,$f){ global $T,$O; $T=0; $O=''; echo "#$n "; try { $r=$f(); echo $O,'|',$r; } catch(Throwable $e){ echo $O,'|',get_class($e),':',$e->getMessage(); } echo "\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a){} function getIterator(): Iterator { return new ArrayIterator($this->a); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){} 
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }


t(1,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ goto L; } } L: return 'E'; });
t(2,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ goto L; } } } L: return 'E'; });
t(3,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ break 2; } } return 'E'; });
t(4,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ return 'R'; } } return 'E'; });
t(5,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { goto L; } finally { e('F'); } } } L: return 'E'; });
t(6,function(){ foreach(new DI([1,2],'1') as $a){ try { foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ goto L; } } } finally { e('F'); } } L: return 'E'; });
t(7,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { break 2; } finally { e('F'); } } } return 'E'; });
t(8,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { return 'R'; } finally { e('F'); } } } return 'E'; });
t(9,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { continue 2; } finally { e('F'); } } } return 'E'; });
t(10,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ continue 2; } } return 'E'; });
t(11,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new LogicException; } } } catch(LogicException $e){ e('C'); } return 'E'; });
