<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l);
 case 'throw2': if(L::$n==2) throw new ErrorException($s,0,$n,$f,$l); L::$log[]=$tag; return true;
 case 'raise': L::$log[]=$tag; if(L::$n==1){ $z = "3 x" + 1; } return true; }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }

function a1(){ $x=$u1; try { return; } catch(ErrorException $e){ return 'c'; } }
function a2(){ $x=w(); try { try { $y=$u2; } finally {} } catch(ErrorException $e){ return 'c'; } return 'e'; }
function a3(){ $x=$u; try { try { $q=1; } catch(Exception $e){} } catch(ErrorException $e){ return 'c'; } return 'e'; }
function a4(){ $x=$u; try { yield; } catch(ErrorException $e){ yield 'c'; } }
function a5(){ try { $x=$u; return; } catch(ErrorException $e){ return 'c'; } finally { echo 'F'; } }
function a6($p){ if($p) { $x=$u; try { try { return 1; } finally { echo 'f'; } } catch(ErrorException $e){ return 'c'; } } }
function a7(){ $x=$u; try {} finally { return 'f'; } }
function a8(){ $x=$u; try {} catch(ErrorException $e){ return 'c'; } return 'e'; }
function a9(){ foreach([1,2] as $i){ $x=$u; try { try { continue; } finally { $q=1; } } catch(ErrorException $e){ return 'c'.$i; } } return 'e'; }
function a10(){ $x=$u; try { return; } finally { echo 'F'; } }
function a11(){ try { return; } catch(ErrorException $e){ return 'c'; } }
function a12(){ try { try { return 1; } catch(ErrorException $e){ return 'ci'; } } catch(ErrorException $e){ return 'co'; } }
function a13(int $p){ try { return; } catch(ErrorException $e){ return 'c'; } }
function a14(){ $r = w(); try { try { try { return $r; } finally {} } finally {} } catch(ErrorException $e){ return 'c'; } }
function a15(){ $g=(function(){ $x=$u; try { yield; yield 2; } catch(ErrorException $e){ yield 'c'; } })(); $o=[]; foreach($g as $v)$o[]=$v; return $o; }
function a16(){ try { $x=$u; try { return; } finally { echo 'F'; } } catch(ErrorException $e){ return 'c'; } }
function a17(){ $x=$u; try { try { try { $z=1; } finally {} } finally {} } catch(ErrorException $e){ return 'c'; } return 'e'; }
function a18(){ $x=w(); if($x){ try { return; } catch(ErrorException $e){ return 'c'; } } }
function a19(){ $x=$u; try { yield; } finally { echo 'F'; } }
class K { public $z=1; function m(){ $x=$u; try { return; } catch(ErrorException $e){ return 'c'; } }
 static function s(int $p){ $x=$u; try { try {} finally {} return $p; } catch(ErrorException $e){ return 'c'; } }
 function __construct(){ $x=$u; try { return; } catch(ErrorException $e){ echo 'cc'; } } }

L::$mode='throw2'; set_error_handler('h');
t(1, function(){ return a1(); });
t(2, function(){ return a2(); });
t(3, function(){ return a3(); });
t(4, function(){ $o=[]; foreach(a4() as $v)$o[]=$v; return $o; });
t(5, function(){ return a5(); });
t(6, function(){ return a6(1); });
t(7, function(){ return a7(); });
t(8, function(){ return a8(); });
t(9, function(){ return a9(); });
t(10, function(){ return a10(); });
t(11, function(){ return $nope . a11(); });
t(12, function(){ return [$n1, a11()]; });
t(13, function(){ return "5 x"+a12(); });
t(14, function(){ return a13(1.5); });
t(15, function(){ return a13(1.5 + (int)$nope); });
t(16, function(){ return a14(); });
t(17, function(){ return a15(); });
t(18, function(){ return a16(); });
t(19, function(){ return a17(); });
t(20, function(){ return a18(); });
t(21, function(){ $o=[]; foreach(a19() as $v)$o[]=$v; return $o; });
t(22, function(){ return K::s(2.5); });
t(23, function(){ return (new K)->m(); });
t(24, function(){ $k=new K; return $k->z; });
t(25, function(){ return [$n1, a12(), $n2]; });
t(26, function(){ return $nope . a13(2.5); });
t(27, function(){ $g=a4(); $g->current(); return $g->valid(); });
t(28, function(){ return a1() . a7() . a8(); });
t(29, function(){ return array_map(fn($i)=>a1(), [1,2]); });
t(30, function(){ return call_user_func("a16"); });
t(31, function(){ return a6($nope); });
t(32, function(){ return [a2(), "7 z"+1]; });
