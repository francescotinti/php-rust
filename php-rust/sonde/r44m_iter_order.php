<?php
$O='';
function e($s){ global $O; $O.=$s; }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); echo $O,'|',$r; } catch(Throwable $e){ echo $O,'|',get_class($e); } echo "\n"; }
t(1,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(RuntimeException $e){ e('C'); } return 'E'; });
t(2,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(LogicException $e){ e('C'); } return 'E'; });
t(4,function(){ foreach(new DI([1,2],'1') as $a){ try { foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } catch(RuntimeException $e){ e('C'); } e('k'); break; } return 'E'; });
t(6,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } finally { e('F'); } return 'E'; });
t(7,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ throw new RuntimeException('x'); } } } } catch(RuntimeException $e){ e('C'); } return 'E'; });
t(8,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ throw new RuntimeException('x'); } } } } catch(LogicException $e){ e('C'); } return 'E'; });
echo "#9 "; $O=''; try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(RuntimeException $e){ e('C'); } echo $O, "\n";
echo "#10 "; $O=''; try { try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(LogicException $e){ e('C'); } } catch(RuntimeException $e){ e('D'); } echo $O, "\n";
