<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class DG extends D { function __destruct(){ echo '!',$this->t,'g',gc_collect_cycles(); } }
class DB extends D { function __destruct(){ echo '!',$this->t,'[',implode(',',array_map(fn($f)=>$f['function'].'('.count($f['args']??[]).')',debug_backtrace())),']'; } }
class DT extends D { function __destruct(){ echo '!',$this->t; throw new LogicException($this->t); } }
class M { function m($p){ $l=new DG('l'); $a=new D('a'); } function n($p){ $l=new DB('l'); $a=new D('a'); return 5; } }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); for($p=$e->getPrevious();$p;$p=$p->getPrevious()) echo '<',$p->getMessage(); } echo "|\n"; }
t(1,function(){ $l=new DG('l'); $a=new D('a'); });
t(2,function(){ (function(...$p){ $l=new DG('l'); })(new D('a')); });
t(3,function(){ (new M)->m(1); });
t(4,function(){ return (new M)->n(1); });
function fb($x,$y){ $l=new DB('l'); $a=new D('a'); return $x+$y; }
t(5,function(){ return fb(1,2); });
function ft($x){ $l=new DT('l'); $a=new D('a'); return $x; }
t(6,function(){ return ft(1); });
function ft2($x){ $l=new DT('l'); $a=new DT('a'); $b=new D('b'); return $x; }
t(7,function(){ return ft2(1); });
function fi(int $x): int { $l=new DG('l'); $a=new D('a'); return $x; }
t(8,function(){ return fi(1); });
function fg(){ $l=new DG('l'); $a=new D('a'); yield 1; }
t(9,function(){ foreach(fg() as $v){} return 1; });
t(10,function(){ $l=new DG('l'); $a=[new D('a'), new DG('b'), new D('c')]; });
t(11,function(){ $f=function() { $l=new DG('l'); $a=new D('a'); static $s; $s=new D('s'); }; $f(); return 1; });
