<?php
$O=''; function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }
function g($a,$t){ try { foreach($a as $x){ yield $x; } } finally { e("g$t"); } }
t(1,function(){ foreach(new DI([1,2],'a') as $x){ foreach(new DI([1,2],'b') as $y){ goto out; } } out: e('o'); return 1; });
t(2,function(){ foreach(new DI([1,2],'a') as $x){ try { foreach(new DI([1,2],'b') as $y){ goto out; } } finally { e('F'); } } out: e('o'); return 1; });
t(3,function(){ foreach(new DI([1,2],'a') as $x){ try { foreach(new DI([1,2],'b') as $y){ break 2; } } finally { e('F'); } } e('o'); return 1; });
t(4,function(){ foreach(new DI([1,2],'a') as $x){ try { foreach(new DI([1,2],'b') as $y){ continue 2; } } finally { e('F'); } } e('o'); return 1; });
t(5,function(){ foreach(new DI([1,2],'a') as $x){ try { foreach(new DI([1,2],'b') as $y){ return 'r'; } } finally { e('F'); } } });
t(6,function(){ foreach(new DI([1,2],'a') as $x){ try { try { foreach(new DI([1,2],'b') as $y){ return 'r'; } } finally { e('F'); } } finally { e('G'); } } });
t(7,function(){ foreach(g([1,2],'a') as $x){ try { foreach(g([1,2],'b') as $y){ throw new LogicException('l'); } } catch(LogicException $q){ e('C'); } } e('o'); return 1; });
t(8,function(){ $a=[1,2,3]; foreach($a as &$x){ try { foreach([1,2] as $y){ if($x==2) throw new LogicException('l'); $x*=10; } } catch(LogicException $q){ e('C'); } } unset($x); return implode(',',$a); });
t(9,function(){ foreach([[1,2],[3,4]] as [$p,$q]){ try { foreach(new DI([1],'i'.$p) as $z){ if($p==1) throw new LogicException('l'); e("$p$q"); } } catch(LogicException $w){ e('C'); } } return 1; });
t(10,function(){ foreach([1,2] as $x){ switch($x){ case 1: try { foreach(new DI([1],'s') as $z){ throw new LogicException('l'); } } catch(LogicException $w){ e('C'); break; } case 2: e('two'); } } return 1; });
t(11,function(){ $r=''; foreach([1,2] as $x){ $r.=match(true){ $x==1 => (function(){ try { foreach(new DI([1],'m') as $z){ throw new LogicException('l'); } } catch(LogicException $w){ return 'c'; } })(), default=>'d' }; } return $r; });
t(12,function(){ foreach([1,2] as $x){ try { foreach(new DI([1,2],"i$x") as $y){ try { throw new LogicException('l'); } finally { e('f'); } } } catch(LogicException $w){ e('C'); } finally { e('F'); } } return 1; });
t(13,function(){ a: foreach(new DI([1,2],'a') as $x){ static $n=0; if(++$n<3) goto a; e("x$x"); } return $n; });
t(14,function(){ foreach(new DI([1,2],'a') as $x){ try { goto end; } finally { foreach(new DI([1],'f') as $z){ e('z'); } } } end: e('E'); return 1; });
t(15,function(){ foreach(new DI([1,2],'a') as $x){ try { try { throw new LogicException('1'); } finally { foreach(new DI([1],'f') as $z){ throw new RuntimeException('2'); } } } catch(RuntimeException $w){ e('C'.($w->getPrevious()?$w->getPrevious()->getMessage():'-')); } } return 1; });
t(16,function(){ $f=function(){ foreach(new DI([1,2],'a') as $x){ foreach(new DI([1,2],'b') as $y){ throw new LogicException('l'); } } }; foreach(new DI([1,2],'o') as $q){ try { $f(); } catch(LogicException $w){ e('C'); } } return 1; });
t(17,function(){ foreach(new ArrayIterator([1,2]) as $x){ try { foreach(new IteratorIterator(new DI([1,2],'w')) as $y){ throw new LogicException('l'); } } catch(LogicException $w){ e('C'); } } e('s'); return 1; });
t(18,function(){ $i=0; while($i++<2){ try { foreach(new DI([1,2],"w$i") as $y){ if($i==1) continue 2; throw new LogicException('l'); } } catch(LogicException $w){ e('C'); } finally { e('F'); } } return 1; });
t(19,function(){ try { foreach(new DI([1,2],'a') as $x){ foreach(new DI([1,2],'b') as $y){ throw new LogicException('l'); } } } finally { e('F'); } });
t(20,function(){ foreach([1,2] as $x){ try { foreach(yf() as $y){ e($y); if($y==2) throw new LogicException('l'); } } catch(LogicException $w){ e('C'); } } return 1; });
function yf(){ yield 1; yield from g([2,3],'y'); }
echo "#21 end\n";
