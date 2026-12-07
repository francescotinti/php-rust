<?php
class Stop extends Exception {}
function tick(){ static $c=0; global $T; if(++$T>300) throw new Stop('LOOP'); }
function t($n,$f){ global $T; $T=0; echo "#$n "; try { echo $f(); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a){} function getIterator(): Iterator { return new ArrayIterator($this->a); } }
t(1,function(){ $o=''; $n=0;
foreach([1,2,3] as $v0){ tick(); $o.='('; foreach([1,2] as $v1){ tick(); $o.='('; try { foreach([7,8,9] as $v2){ tick(); $o.='('; if(++$n % 5 == 4) throw new LogicException('x');
if(++$n % 4 == 1) throw new LogicException('x');
 $o.=')'; }
if(++$n % 4 == 1) throw new LogicException('x');
if(++$n % 5 == 1) throw new LogicException('x');
} catch(LogicException $e){ $o.='C'; goto L1;
}
if(++$n % 5 == 3) throw new LogicException('x');
 $o.=')'; } L1: 
 $o.=')'; } L0: 
 return $o; });
