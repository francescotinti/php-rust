<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l);
 case 'throw2': if(L::$n==2) throw new ErrorException($s,0,$n,$f,$l); L::$log[]=$tag; return true;
 case 'raise': L::$log[]=$tag; if(L::$n==1){ $z = "3 x" + 1; } return true; }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }

function n1($a, $b, $c=3){ return [$a,$b,$c]; }
function n2(int $a, int $b=2, int ...$r){ return [$a,$b,$r]; }
function gn($a, $b){ yield $a; yield $b; }
function gt(int $a, $b=1){ try { yield $a; } finally { echo 'F'; } }
function nt($a, $b){ try { return $a.$b; } catch(Throwable $e){ return 'c:'.get_class($e); } }
#[\Deprecated("dn")] function nd($a, $b=2){ return $a.$b; }
class N { function __construct(public $a, public $b=2){} function m($a,$b){ return $a.$b; } static function s($a,$b){ try { return $a.$b; } catch(Throwable $e){ return 'cs'; } }
  function __call($n,$a){ return $n.json_encode($a); } function gm($a,$b){ yield $a.$b; } }

L::$mode='throw'; set_error_handler('h');
t(1, function(){ return n1(b: 2); });
t(2, function(){ return n1(b: $u); });
t(3, function(){ return n1(c: "3 x"+1); });
t(4, function(){ return n2(b: 1.5); });
t(5, function(){ return n2(1.5, r: 2); });
t(6, function(){ return nt(b: $u); });
t(7, function(){ return nt(b: "4 y"+1); });
t(8, function(){ return nd(b: $u); });
t(9, function(){ return nd($u); });
t(10, function(){ $g=gn(1); return iterator_to_array($g); });
t(11, function(){ $g=gn(b: $u); return iterator_to_array($g); });
t(12, function(){ $g=gt(1.5); return iterator_to_array($g); });
t(13, function(){ $g=gt(b: 1.5); return iterator_to_array($g); });
t(14, function(){ return iterator_to_array(gt($u + 1.5)); });
t(15, function(){ return new N(b: $u); });
t(16, function(){ return (new N(1))->m(b: $u); });
t(17, function(){ return N::s(b: "5 z"+1); });
t(18, function(){ return N::s($u, 1.5); });
t(19, function(){ return (new N(1))->zz(b: $u, a: 1); });
t(20, function(){ return call_user_func_array("n1", ["b"=>$u]); });
t(21, function(){ return call_user_func_array("nt", ["b"=>"1 q"+1]); });
t(22, function(){ return call_user_func_array([new N(1),"m"], ["b"=>2]); });
t(23, function(){ $f=nt(...); return $f(...["b"=>1]); });
t(24, function(){ $f=fn($a,$b)=>$a.$b; return $f(...["b"=>$u]); });
t(25, function(){ return array_map(fn($x)=>iterator_to_array((new N(1))->gm($x)), [$u]); });
t(26, function(){ return nt($u, n1(b: 1)); });
t(27, function(){ return [$u, nt(b: 1)]; });
t(28, function(){ try { return n1(b: $u); } finally { echo "FIN"; } });
t(29, function(){ return func_num_args() . nt($u, "2 w"+1); });
t(30, function(){ return nt(...[$u, "3 e"+1]); });
t(31, function(){ return nt($u, $u2) . nt("1 a"+1, 2); });
t(32, function(){ $a=[]; return nt($a["k"], $u); });
t(33, function(){ return n2("7", "8", "9"); });
t(34, function(){ return n2(1.5, 2.5, 3.5); });
t(35, function(){ $g=(function(int $a){ $x=$u; yield $a; })(1.5); return iterator_to_array($g); });
t(36, function(){ return n1(...["b"=>$u], ...[1]); });
