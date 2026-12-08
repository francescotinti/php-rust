<?php
class Stop extends Exception {}
$O=''; $T=0;
function e($s){ global $O; $O.=$s; }
function tick(){ global $T; if(++$T>250) throw new Stop('LOOP'); }
function t($n,$f){ global $T,$O; $T=0; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo $O,'|',$r,"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a){} function getIterator(): Iterator { return new ArrayIterator($this->a); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){} 
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }

t(19,function(){ $n=0;
e('z');
foreach(new DI([1,2,3],'1') as $v1){ tick(); e('('); e('d');
if(++$n % 2 == 0) break;
foreach(new DI([1,2],'2') as $k2 => $v2){ tick(); e('('); switch(++$n % 3){ case 0: if(++$n % 4 == 1) return 'R5';
 case 1: $a3=[1,2,3]; foreach($a3 as &$v3){ tick(); e('('); throw new LogicException('x');
 e(')'); } L1:
 default: try { if(++$n % 3 == 0) break;
} finally { e('F'); if(++$n % 2 == 0) throw new RuntimeException('x');
} L2:
}
 e(')'); }
 e(')'); }
e('d');
 return 'E'; });
