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

t(1,function(){
try {
e('{
'.(function() use(&$n){
for($i3=0;
$i3<2;
$i3++){
throw new LogicException('x');
}
})().'
}');
} finally {
try {
try {
return 'R6';
} finally {
try {
throw new LogicException('x');
} catch(RuntimeException $e){
} L5:
} L3:
} catch(LogicException $e){
}
}
});
