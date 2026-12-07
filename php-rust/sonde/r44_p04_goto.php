<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } unset($x); $f=null; echo "#$n ",$O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }

t(1,function(){ foreach([1,2] as $v){ goto L; L: e('a'); } return 'E'; });
t(2,function(){ foreach([1,2] as $v){ e('a'); goto L; } L: return 'E'; });
t(3,function(){ $i=0; L: $i++; foreach(new DI([1,2],'i') as $v){ if($i<3) goto L; e('b'); } return 'E'.$i; });
t(4,function(){ foreach([1,2] as $v){ switch($v){ case 1: goto L; default: e('d'); } e('n'); } L: return 'E'; });
t(5,function(){ foreach([1,2] as $a){ foreach(new DI([1,2],'i') as $v){ switch($v){ case 1: goto L; } } L: e('n'); } return 'E'; });
t(6,function(){ try { foreach([1,2] as $v){ goto L; } L: e('a'); } finally { e('F'); } return 'E'; });
t(7,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ try { goto L; } finally { e('1'); } } } finally { e('2'); } } L: return 'E'; });
t(8,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ try { goto L; } finally { e('1'); } } } finally { e('2'); } L: e('n'); } return 'E'; });
t(9,function(){ try { goto L; } finally { e('F'); } L: return 'E'; });
t(10,function(){ try { goto L; e('x'); L: e('a'); } finally { e('F'); } return 'E'; });
t(11,function(){ try { try { goto L; } finally { e('1'); throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } L: return 'E'; });
t(12,function(){ foreach([1,2] as $a){ try { try { goto L; } finally { e('1'); throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } } L: return 'E'; });
t(13,function(){ $n=0; L: try { if(++$n<3) goto L; } finally { e('F'); } return 'E'.$n; });
t(14,function(){ $n=0; foreach([1,2] as $a){ L: try { foreach(new DI([1],'i') as $b){ if(++$n<3) goto L; } } finally { e('F'); } } return 'E'.$n; });
t(15,function(){ try { foreach([1,2] as $a){ try { goto L; } catch(Exception $x){ } } } finally { e('F'); } L: return 'E'; });
t(16,function(){ try { throw new LogicException('l'); } catch(LogicException $x){ foreach(new DI([1,2],'i') as $b){ goto L; } } finally { e('F'); } L: return 'E'; });
t(17,function(){ foreach(new DI([1,2],'o') as $a){ try { throw new LogicException('l'); } catch(LogicException $x){ foreach(new DI([1,2],'i') as $b){ try { goto L; } finally { e('f'); } } } finally { e('F'); } } L: e('x'); return 'E'; });
t(18,function(){ foreach([1,2] as $a){ if($a==1) goto L; e('a'); L: } return 'E'; });
t(19,function(){ foreach([1,2] as $a){ foreach([3,4] as $b){ if($b==3) goto L; e('b'); } L: e('a'); } return 'E'; });
t(20,function(){ foreach([1,2] as $a){ try { foreach([3,4] as $b){ goto L; } } finally { e('F'); } L: e('a'); } return 'E'; });
t(21,function(){ $a=[1,2,3]; foreach($a as &$r){ foreach([1] as $z){ goto L; } L: $r*=2; } unset($r); return implode(',',$a); });
t(22,function(){ $a=[1,2,3]; foreach($a as &$r){ try { if($r==2) goto L; $r*=2; } finally { e('F'); } } L: $r=9; return implode(',',$a); });
t(23,function(){ foreach([[1,2],[3,4]] as [$p,$q]){ foreach(g([5,6]) as $y){ goto L; } L: e($p.$q); } return 'E'; });
t(24,function(){ foreach(g([1,2]) as $a){ try { foreach(g([5,6]) as $y){ try { goto L; } finally { e('1'); } } } finally { e('2'); } } L: return 'E'; });
t(25,function(){ $n=0; L: foreach(g([1,2]) as $a){ try { try { if(++$n<3) goto L; } finally { e('1'); } } finally { e('2'); } e('n'); } return 'E'.$n; });
t(26,function(){ $f=function(){ foreach([1,2] as $v){ try { goto L; } finally { e('f'); } } L: return 'i'; }; foreach([1,2] as $a){ try { e($f()); goto M; } finally { e('F'); } } M: return 'E'; });
t(27,function(){ do { try { goto L; } finally { e('F'); } } while(false); L: return 'E'; });
t(28,function(){ foreach([1,2] as $a){ try { try { foreach(new DI([1],'i') as $b){ goto L; } } finally { e('1'); } } finally { e('2'); } e('n'); L: e('m'); } return 'E'; });
