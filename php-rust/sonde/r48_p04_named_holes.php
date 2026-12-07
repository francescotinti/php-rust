<?php
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ $r=iterator_to_array($r,false); } echo '|',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(),'@',$e->getLine(),' tr=',count($e->getTrace()),':',$e->getTrace()[0]['function']??'-',':',json_encode($e->getTrace()[0]['args']??null); } echo ' ;'; }
set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s@$l n=",func_num_args(),"]"; return true; });
function h1(int $a, $b, $c=3){ return [$a,$b,$c,func_num_args()]; }
function h2($a, &$b, int ...$r){ $b='w'; return [$a,$b,$r]; }
function g1($a, $b){ yield $a; yield $b; }
function g2(int $a, $b=2, ...$r){ yield $a; yield $b; yield from $r; }
#[\Deprecated("old")] function dh($a, $b, $c=1){ return [$a,$b,$c]; }
class HC { function __construct(public int $a, public $b, public $c=9){} function m($a,$b){ return [$a,$b]; } static function s($a,$b){ return [$a,$b]; } function gm($a,$b){ yield $a; } function __call($n,$a){ return [$n,$a]; } static function __callStatic($n,$a){ return ['st',$n,$a]; } }
abstract class HA { abstract function am($a,$b); static function mk(){ return new class extends HA { function am($a,$b){ return [$a,$b]; } }; } }
t(1,fn()=>h1(b:2));
t(2,fn()=>h1(c:5, a:'x'));
t(3,fn()=>h1(a:'x', c:5));
t(4,fn()=>h1(c:5, b:1));
t(5,fn()=>g1(b:2));
t(6,fn()=>g1(1));
t(7,fn()=>g2());
t(8,fn()=>g2(b:5));
t(9,fn()=>g2(a:'z', b:5));
t(10,fn()=>iterator_to_array(g1(b:1)));
t(11,fn()=>array_map('g1',[1]));
t(12,fn()=>call_user_func_array('h1',['b'=>2]));
t(13,fn()=>call_user_func_array('g1',['b'=>2]));
t(14,fn()=>new HC(b:1));
t(15,fn()=>new HC(c:1, a:'q'));
t(16,fn()=>(new HC(1,2))->m(b:1));
t(17,fn()=>HC::s(b:1));
t(18,fn()=>(new HC(1,2))->gm(b:1));
t(19,fn()=>(new HC(1,2))->zz(b:1));
t(20,fn()=>HC::zz(b:1, a:2));
t(21,fn()=>HA::mk()->am(b:1));
t(22,fn()=>dh(b:1));
t(23,fn()=>dh(c:1, a:1));
t(24,fn()=>dh(1));
t(25,function(){ $f=h1(...); return $f(...['b'=>1]); });
t(26,function(){ $f=g1(...); return $f(...['b'=>1]); });
t(27,function(){ $f=function($a,$b) { return func_get_args(); }; return $f(...['b'=>1]); });
t(28,function(){ $f=static fn(int $a, $b)=>[$a,$b]; return $f(...['b'=>1,'a'=>'x']); });
t(29,function(){ $v=1; return h2(b:$v); });
t(30,function(){ $v=1; return h2(1, $v, 'x'); });
t(31,function(){ try { return h1(b: new HC(b:1)); } finally { echo 'F'; } });
t(32,function(){ foreach(g1(b:1) as $x){ echo $x; } return 'n'; });
t(33,function(){ $g=(function(){ yield from g1(b:1); })(); foreach($g as $x){ echo $x; } return 'n'; });
t(34,function(){ return h1(b:$undef); });
t(35,function(){ return h1(b:2, a:$undef); });
t(36,function(){ return h1(c:[] . '', b:1); });
echo "\n#37 end\n";
