<?php
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; } }
function g8($t){ $l=new D('l'.$t); try { yield new D('y'.$t); yield 2; } finally { echo '[fin',$t,']'; } }
function g9($t){ $l=new D('l'.$t); yield 1; return new D('r'.$t); }
function t($n,$f){ echo "#$n "; $f(); echo "|\n"; }
t(1,function(){ foreach(g8(1) as $v){ break; } echo 'end'; });
t(2,function(){ $g=g8(2); $g->current(); unset($g); echo 'end'; });
t(3,function(){ $g=g8(3); $g->current(); $g=null; echo 'end'; });
t(4,function(){ g8(4)->current(); echo 'end'; });
t(5,function(){ $g=g8(5); $g->current(); $h=$g; unset($g); echo 'mid'; unset($h); echo 'end'; });
t(6,function(){ $g=g8(6); echo 'end'; });
t(7,function(){ $g=g8(7); $g->current(); echo 'end'; });
t(8,function(){ $g=g9(8); foreach($g as $v){} echo 'mid'; unset($g); echo 'end'; });
t(9,function(){ $a=[g8(9)]; $a[0]->current(); $a=[]; echo 'end'; });
t(10,function(){ $g=(function(){ $l=new D('c'); yield 1; yield 2; })(); foreach($g as $v){ echo $v; } echo 'end'; });
t(11,function(){ $o=new stdClass; $o->g=g8(11); $o->g->current(); $o=null; echo 'end'; });
function pass($g){ return $g; }
t(12,function(){ $g=pass(g8(12)); $g->current(); echo 'mid'; $g->next(); echo 'end'; });
