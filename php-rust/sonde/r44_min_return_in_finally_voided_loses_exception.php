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


t(1,function(){ try { throw new RuntimeException('x'); } finally { e('F');
  try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); }
  e('z'); }
  return 'E'; });
t(2,function(){ try { throw new RuntimeException('x'); } finally { e('F');
  foreach([1,2] as $v){ try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); } }
  e('z'); }
  return 'E'; });
t(3,function(){ try { try { throw new RuntimeException('x'); } finally { e('F');
  try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); }
  e('z'); } } catch(RuntimeException $e){ e('Q'); }
  return 'E'; });
t(4,function(){ try { throw new RuntimeException('x'); } finally { e('F');
  try { return 'R1'; } finally { e('f'); } }
  return 'E'; });
t(5,function(){ foreach([1,2] as $v){ try { throw new RuntimeException('x'); } finally { e('F');
  try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); }
  e('z'); } }
  return 'E'; });
