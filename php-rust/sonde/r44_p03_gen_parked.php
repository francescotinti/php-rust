<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } unset($x); $f=null; echo "#$n ",$O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }

function gf1(){ try { e('a'); yield 1; e('b'); return 'r'; } finally { e('F'); yield 9; e('G'); } }
function gf2(){ foreach([1,2] as $v){ try { yield $v; continue; } finally { e('F'); yield 'f'.$v; e('G'); } } }
function gf3(){ foreach(new DI([1,2],'g') as $v){ try { yield $v; break; } finally { e('F'); yield 'f'.$v; e('G'); } } e('x'); }
function gf4(){ try { throw new LogicException('l'); } finally { e('F'); yield 1; e('G'); } }
function gf5(){ try { try { return 'r'; } finally { e('F'); yield 1; e('G'); } } finally { e('H'); yield 2; e('I'); } }
function gf6(){ try { yield 1; } finally { e('F'); try { yield 2; return 'q'; } finally { e('f'); } } }
function gf7(){ foreach([1,2] as $a){ foreach([3,4] as $b){ try { yield $a.$b; continue 2; } finally { e('F'); } } } }
function gf8(){ try { yield 1; throw new LogicException('l'); } catch(LogicException $x){ e('C'); yield 2; return 'c'; } finally { e('F'); } }
function dr($g){ $s=''; foreach($g as $k=>$v){ $s.=$v.','; } return $s; }
t(1,function(){ $g=gf1(); $s=dr($g); return $s.$g->getReturn(); });
t(2,function(){ return dr(gf2()); });
t(3,function(){ return dr(gf3()); });
t(4,function(){ return dr(gf4()); });
t(5,function(){ $g=gf5(); $s=dr($g); return $s.$g->getReturn(); });
t(6,function(){ $g=gf6(); $s=dr($g); return $s.$g->getReturn(); });
t(7,function(){ return dr(gf7()); });
t(8,function(){ $g=gf8(); $s=dr($g); return $s.$g->getReturn(); });
t(9,function(){ $g=gf1(); $g->current(); $g->next(); e('|'.$g->current()); $g->next(); return $g->valid()?'v':'d:'.$g->getReturn(); });
t(10,function(){ $g=gf5(); $s=''; while($g->valid()){ $s.=$g->current(); $g->next(); } return $s.$g->getReturn(); });
t(11,function(){ $g=gf4(); $s=''; try { while($g->valid()){ $s.=$g->current(); $g->next(); } } catch(LogicException $x){ $s.='L'; } return $s.($g->valid()?'v':'d'); });
t(12,function(){ $g=gf2(); $s=''; foreach($g as $v){ $s.=$v; if($v==='f1') break; } return $s; });
t(13,function(){ $g=gf5(); $g->current(); $g->send('s'); $s=$g->current(); $g->next(); return $s.($g->valid()?'v':'d').$g->getReturn(); });
t(14,function(){ $h=function(){ try { foreach(gf2() as $v){ e($v); } return 'A'; } finally { e('Z'); } }; return $h(); });
t(15,function(){ $h=function(){ foreach(gf7() as $v){ try { e($v); if($v==='23') return 'R'; } finally { e('z'); } } return 'A'; }; return $h(); });
t(16,function(){ $o=function(){ try { yield from gf1(); } finally { e('O'); } return 'o'; }; $g=$o(); $s=dr($g); return $s.$g->getReturn(); });
t(17,function(){ $o=function(){ foreach([1,2] as $v){ try { $r=yield from gf6(); e('r'.$r); continue; } finally { e('O'); } } }; return dr($o()); });
t(18,function(){ $o=function(){ try { yield from gf4(); } catch(LogicException $x){ e('C'); yield 'c'; } finally { e('O'); } }; return dr($o()); });
t(19,function(){ $a=gf2(); $b=gf2(); $s=''; $a->current(); $b->current(); $a->next(); $s.=$a->current(); $b->next(); $s.=$b->current(); $a->next(); $b->next(); $s.=$a->current().$b->current(); return $s; });
t(20,function(){ $r=function($n) use (&$r){ try { if($n>0){ yield from $r($n-1); } yield $n; return; } finally { e('F'.$n); } }; return dr($r(2)); });
t(21,function(){ $g=(function(){ try { try { yield 1; } finally { e('F'); return 'x'; } } finally { e('G'); } })(); $s=dr($g); return $s.$g->getReturn(); });
t(22,function(){ $g=(function(){ foreach([1,2,3] as $v){ try { if($v==2) continue; yield $v; } finally { e('F'.$v); } } return 'e'; })(); $s=dr($g); return $s.$g->getReturn(); });
t(23,function(){ $g=(function(){ foreach([1,2,3] as $v){ try { try { yield $v; throw new LogicException('l'); } finally { e('F'.$v); } } catch(LogicException $x){ e('C'); continue; } } return 'e'; })(); $s=dr($g); return $s.$g->getReturn(); });
t(24,function(){ $g=(function(){ L: foreach([1,2] as $v){ try { yield $v; goto M; } finally { e('F'); } } M: yield 'm'; })(); return dr($g); });
t(25,function(){ $g=(function(){ try { yield 1; return 'a'; } finally { e('F'); foreach([7,8] as $z){ try { yield $z; continue; } finally { e('f'); } } } })(); $s=dr($g); return $s.$g->getReturn(); });
t(26,function(){ $s=''; foreach(gf3() as $v){ $s.=$v; try { continue; } finally { e('c'); } } return $s; });
