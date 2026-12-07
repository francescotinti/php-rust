<?php
class D{ function __construct(public $t){} function __destruct(){ echo "~",$this->t; } function m(...$a){ return $this; } }
function t($n,$f){ echo "#$n "; $r=$f(); echo '|',$r,"\n"; }
set_error_handler(function($n,$s){ echo "[W]"; return true; });
#[\Deprecated] function dep($a=null){ return 1; }
function ty(int $a, $o=null){ try { return $a; } finally { } }
function ty2(int $a, $o=null){ return $a; }
class K { #[\Deprecated] function dm($a=null){ return $this; } #[\Deprecated] static function ds($a=null){ return 1; } function __toString(){ return 'k'; } }
t(1,function(){ dep(new D('1')); echo 'a'; return 'x'; });
t(2,function(){ $r=dep(new D('2')) + 1; echo 'a'; return 'x'; });
t(3,function(){ ty("5", new D('3')); echo 'a'; return 'x'; });
t(4,function(){ ty(5.0, new D('4')); echo 'a'; ty(1.5, new D('4b')); echo 'b'; return 'x'; });
t(5,function(){ ty2(1.5, new D('5')); echo 'a'; return 'x'; });
t(6,function(){ (new K)->dm(new D('6')); echo 'a'; return 'x'; });
t(7,function(){ K::ds(new D('7')); echo 'a'; return 'x'; });
t(8,function(){ id2(new D('8'), $undef); echo 'a'; return 'x'; });
function id2(...$a){ return 1; }
t(9,function(){ (new D('9'))->m($undef); echo 'a'; return 'x'; });
t(10,function(){ $x=[new D('10'), $undef]; $x=null; echo 'a'; return 'x'; });
t(11,function(){ id2(new D('11'), dep()); echo 'a'; return 'x'; });
t(12,function(){ id2(new D('12'), "5 apples" + 1); echo 'a'; return 'x'; });
t(13,function(){ id2(new D('13'), trigger_error('u')); echo 'a'; return 'x'; });
t(14,function(){ $c=function(){ return 1; }; $c->call(new D('14')); echo 'a'; $s=static fn()=>1; $s->call(new D('14b')); echo 'b'; return 'x'; });
t(15,function(){ (new D('15'))->m(dep()); echo 'a'; return 'x'; });
t(16,function(){ foreach([1,2] as $i){ dep(new D('16'.$i)); echo 'i'; } return 'x'; });
t(17,function(){ $f=dep(...); $f(new D('17')); echo 'a'; return 'x'; });
t(18,function(){ call_user_func('dep', new D('18')); echo 'a'; array_map('dep',[new D('18b')]); echo 'b'; return 'x'; });
t(19,function(){ $g=(function(){ yield $u; })(); foreach($g as $v){ id2(new D('19'), $v); } echo 'a'; return 'x'; });
t(20,function(){ ty2("7", new D('20')) . ty(1.5, new D('20b')); echo 'a'; return 'x'; });
echo "end\n";
