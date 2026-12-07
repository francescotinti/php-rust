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
t(1, function() { $o=''; $c=0; $L=[7,8]; $c++; for($i2=0;$i2<2;$i2++){ foreach($L as $v3){ try { if($c++ % 3 == 1) continue 2; foreach(gok() as $v6){ if($c++ % 2 == 1) thr('e10'); } } catch(Throwable $e4){ $c++; } finally { foreach($L as &$v37){ try { } catch(LogicException $e39){ } finally { $o.='F39,'; } } } if($c++ % 3 == 0) thr('e42'); } } return $o; });
