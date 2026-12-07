<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l);
 case 'throw2': if(L::$n==2) throw new ErrorException($s,0,$n,$f,$l); L::$log[]=$tag; return true;
 case 'raise': L::$log[]=$tag; if(L::$n==1){ $z = "3 x" + 1; } return true; }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }
$arr=[1.5,2.5];
function c1(int $a, int $b=0){ try { return $a+$b; } catch(ErrorException $e){ return 'c:'.$e->getLine(); } }
function c2(int $a){ return $a; }
function c2n(?int $a){ return $a; }
function c1n(?int $a, ?int $b=0){ try { return $a+$b; } catch(ErrorException $e){ return "c:".$e->getLine(); } }
function c3($a){ return c1($a > 0 ? 2.5 : 1); }
function c4(?int $a, int|string|null $b, int ...$r){ try { return [$a,$b,$r]; } catch(ErrorException $e){ return 'c'; } }
function c5(int &$a){ try { return $a; } catch(ErrorException $e){ return 'c'; } }
function c6(int $a){ try { return c2(3.5) + $a; } catch(ErrorException $e){ return 'c6'; } }
function c7(int $a){ return c1(4.5) + $a; }
function c8(int $n){ try { return $n > 0.9 ? c8($n - 0.5) : 'b'; } catch(ErrorException $e){ return 'c8'; } }
function c9(?int $a, $b = PHP_INT_SIZE){ try { $z=$nov; return $a; } catch(ErrorException $e){ return 'c9'; } }
class M { function __construct(public int $p=0){ try { $q=1; } catch(Exception $e){} }
 function m(int $a){ try { return $a; } catch(ErrorException $e){ return 'cm'; } }
 static function s(?int $a){ try { return $a; } catch(ErrorException $e){ return 'cs'; } }
 function __invoke(int $a){ try { return $a; } catch(ErrorException $e){ return 'ci'; } } }
function g1(int $a){ try { yield $a; } catch(ErrorException $e){ yield 'cg'; } }

L::$mode='throw2'; set_error_handler('h');
t(1, function(){ return c1(1.5); });
t(2, function(){ return c1n($u1, 2.5); });
t(3, function(){ return c1("5 x"+1, 1.5); });
t(4, function(){ return c1(1.5, 2.5); });
t(5, function(){ return [$u1, "3 y"+1, c1n(1.5), $u2]; });
t(6, function(){ return $u1 . c1n(1.5) . $u2; });
t(7, function(){ $a=[]; return c1((int)$a["nk"], 1.5); });
t(8, function(){ $a=[]; return c1n($u1 + (int)$a["nk"], 1.5); });
t(9, function(){ $a=[]; return c1n((int)$a["nk"] + $u1 + ("2 z"+1), 1.5, $u2); });
t(10, function(){ return c2(1.5); });
t(11, function(){ return c3(1); });
t(12, function(){ return c4(1.5, 2.5, 3.5, 4.5); });
t(13, function(){ return c4(null, $u, 1.5); });
t(14, function(){ $v=1.5; return [c5($v), $v]; });
t(15, function(){ return c6(1.5); });
t(16, function(){ return c7(1.5); });
t(17, function(){ return c8(2.5); });
t(18, function(){ return c9(1.5); });
t(19, function(){ return c9($u, $u2); });
t(20, function(){ return c1(c1(1.5)+0.5); });
t(21, function(){ return @c1(1.5); });
t(22, function(){ return @c1n($u,1.5); });
t(23, function(){ return c1(b: 1.5, a: 2.5); });
t(24, function(){ return c1(...[1.5]); });
t(25, function(){ return call_user_func("c1", 1.5); });
t(26, function(){ return array_map("c1",[1.5,2.5]); });
t(27, function(){ return call_user_func_array("c1",["b"=>1.5,"a"=>$u]); });
t(28, function(){ return (new M(1.5))->p; });
t(29, function(){ return (new M)->m(1.5); });
t(30, function(){ return M::s($u . "", 1.5); });
t(31, function(){ return M::s(2.5) + (new M)(3.5); });
t(32, function(){ $f=function(int $a){ try { return $a; } catch(ErrorException $e){ return "cf"; } }; return $f(1.5) . $u; });
t(33, function(){ $o=[]; foreach(g1(1.5) as $v)$o[]=$v; return $o; });
t(34, function(){ return [$u1, c2n(1.5), c1n(2.5), $u2]; });
t(35, function(){ return c1n($u1) + c1n($u2, 1.5) + c2n($u3); });
t(36, function(){ $m=new M; return [$u, $m->m(1.5), M::s($u2)]; });
t(37, function(){ return c1(c2(1.5), c2(2.5)); });
t(38, function(){ return c1n(a: $u, b: "3 q"+1.5); });
t(39, function(){ $f=c1n(...); return $f($u, 1.5); });
t(40, function(){ return usort($GLOBALS["arr"], "c1"); });
