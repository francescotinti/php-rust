<?php
function thr($m='y') { throw new LogicException($m); }
function gok() { yield 1; yield 2; yield 3; }
function gfin($n) { try { yield 1; yield 2; yield 3; } finally { echo "[gf$n]"; } }
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo "[d{$this->n}]"; } }
class It implements Iterator { public $i=0; public $at; public $d; function __construct($at='', $d=null){ $this->at=$at; $this->d=$d; }
  function rewind(): void { if($this->at=='rewind') thr('rw'); $this->i=0; } function valid(): bool { if($this->at=='valid' && $this->i==1) thr('va'); return $this->i<3; }
  function current(): mixed { if($this->at=='current' && $this->i==1) thr('cu'); return $this->i*10; } function key(): mixed { if($this->at=='key' && $this->i==1) thr('ke'); return $this->i; }
  function next(): void { if($this->at=='next') thr('nx'); $this->i++; } }
class Agg implements IteratorAggregate { public $t; function __construct($t=false){ $this->t=$t; } function getIterator(): Iterator { if($this->t) thr('gi'); return new ArrayIterator([1,2,3]); } }
class TP { public int $n = 0; }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(); } echo "\n"; }
t(1, function() { $o=''; $c=0; try { foreach(gfin(1) as $v){ thr(); } } catch(LogicException $e){ echo '[c]'; } echo '[after]'; return 1; });
t(2, function() { $o=''; $c=0; for($i=0;$i<2;$i++){ try { foreach(gfin($i) as $v){ thr(); } } catch(LogicException $e){ echo '[c]'; } echo '[after]'; } return 1; });
t(3, function() { $o=''; $c=0; foreach(gfin(3) as $v){ break; } echo '[after]'; return 1; });
t(4, function() { $o=''; $c=0; $g=gfin(4); $g->current(); unset($g); echo '[after]'; return 1; });
t(5, function() { $o=''; $c=0; $f=function(){ foreach(gfin(5) as $v){ thr(); } }; try { $f(); } catch(LogicException $e){ echo '[c]'; } echo '[after]'; return 1; });
t(6, function() { $o=''; $c=0; $f=function(){ foreach(gfin(6) as $v){ return 2; } }; $f(); echo '[after]'; return 1; });
t(7, function() { $o=''; $c=0; try { foreach(new It('', new D(7)) as $v){ thr(); } } catch(LogicException $e){ echo '[c]'; } echo '[after]'; return 1; });
t(8, function() { $o=''; $c=0; for($i=0;$i<2;$i++){ try { foreach(new It('', new D(8)) as $v){ thr(); } } catch(LogicException $e){ echo '[c]'; } echo '[after]'; } return 1; });
t(9, function() { $o=''; $c=0; foreach([1,2,3] as $a){ try { foreach([4,5,6] as $b){ $o.=match($b){ 4=>'m', 6=>'n' }; } } catch(\UnhandledMatchError $e){ $o.='X'; } } return $o; });
t(10, function() { $o=''; $c=0; $a=[[1,2],[3]]; try { foreach($a as [$p,$q]){ $o.=$p; } } catch(LogicException $e){} return $o; });
