<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l);
 case 'throw2': if(L::$n==2) throw new ErrorException($s,0,$n,$f,$l); L::$log[]=$tag; return true;
 case 'raise': L::$log[]=$tag; if(L::$n==1){ $z = "3 x" + 1; } return true; }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }

#[\Deprecated("m1")] function d1($a=0){ return 'd1'.$a; }
#[\Deprecated] function d2($a=0){ try { return 'd2'.$a; } catch(ErrorException $e){ return 'c'; } }
#[\Deprecated("m3")] function d3(int $a){ try { return 'd3'.$a; } catch(ErrorException $e){ return 'c'; } }
class DD { #[\Deprecated("ms")] static function s($a=0){ return 's'.$a; } #[\Deprecated("mi")] function i($a=0){ return 'i'.$a; }
  #[\Deprecated("mc")] function __construct(public $v=0){} #[\Deprecated("mv")] function __invoke($a=0){ return 'v'.$a; } }
function plain($a){ try { return 'p'.$a; } catch(ErrorException $e){ return 'cp'; } }

L::$mode='throw2'; set_error_handler('h');
t(1, function(){ return d1($u); });
t(2, function(){ return [$u, "3 x"+1, d1()]; });
t(3, function(){ return "a{$u}b".d1(); });
t(4, function(){ return d1(d1($u)); });
t(5, function(){ return d1(d2("4 y"+1)); });
t(6, function(){ return array_map("d1",[$u ?? 1, 2]); });
t(7, function(){ $a=[2,1]; usort($a, fn($x,$y)=>strlen(d1())+$x-$y); return $a; });
t(8, function(){ return call_user_func("d1",$u); });
t(9, function(){ return DD::s($u); });
t(10, function(){ return (new DD)->i("5 z"+1); });
t(11, function(){ $f=d1(...); return $f($u); });
t(12, function(){ return @d1($u); });
t(13, function(){ return d1(@$u); });
t(14, function(){ error_reporting(E_ALL & ~E_USER_DEPRECATED); $r=d1($u); error_reporting(E_ALL); return $r; });
t(15, function(){ error_reporting(E_ALL & ~E_WARNING); $r=d1($u); error_reporting(E_ALL); return $r; });
t(16, function(){ return d3(1.5); });
t(17, function(){ return d3($u + 1.5); });
t(18, function(){ $a=[]; return d1($a["k"]); });
t(19, function(){ $a=[]; return d1($a["k"], $u) . d2($u2); });
t(20, function(){ return (new DD($u))->v; });
t(21, function(){ return (new DD)("6 w"+1); });
t(22, function(){ return plain(d1($u)); });
t(23, function(){ return d1(plain($u)); });
t(24, function(){ return d2(d3(2.5)); });
t(25, function(){ return $u . d1(); });
t(26, function(){ return d1() . $u; });
t(27, function(){ return [d1(), $u, d2()]; });
t(28, function(){ return d1($u1, $u2, $u3); });
t(29, function(){ return d1("1 a"+1) . d1("2 b"+2); });
t(30, function(){ return "x" . DD::s("9 q"+1) . $u; });
t(31, function(){ $x = $u; return d1(); });
t(32, function(){ $x = "3 f"+1; $y=$u; return d2(); });
t(33, function(){ return d3(a: $u+2.5); });
t(34, function(){ return call_user_func_array("d3", ["a"=>1.5]); });
t(35, function(){ return d1(...[$u]); });
t(36, function(){ $o=new DD; return [$o->i($u), $o->i("2 k"+1)]; });
