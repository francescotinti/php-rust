<?php
class L { static $log=[]; static $mode='throw'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l); }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function tg($l,$f){ t($l, function() use($f){ $g=$f(); $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=['R',$g->getReturn()]; } catch(\Throwable $e){ $out[]=['X',get_class($e),substr($e->getMessage(),0,30),$e->getLine(),$e->getTrace()[0]['function']??'-']; } return $out; }); }
function w(){ return "5 apples"+1; }
function id($x){ return $x; }
set_error_handler('h');
function f1($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u; } catch(ErrorException $e){ return 'caught'; } }
function f2($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return ($u); } catch(ErrorException $e){ return 'caught'; } }
function f3($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $a[0]; } catch(ErrorException $e){ return 'caught'; } }
function f4($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u[0]; } catch(ErrorException $e){ return 'caught'; } }
function f5($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $o->nop; } catch(ErrorException $e){ return 'caught'; } }
function f6($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u->p; } catch(ErrorException $e){ return 'caught'; } }
function f7($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $$n; } catch(ErrorException $e){ return 'caught'; } }
function f8($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return (string)$u; } catch(ErrorException $e){ return 'caught'; } }
function f9($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u ?? 1; } catch(ErrorException $e){ return 'caught'; } }
function f10($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u . 'x'; } catch(ErrorException $e){ return 'caught'; } }
function f11($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return [$u]; } catch(ErrorException $e){ return 'caught'; } }
function f12($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return "$u"; } catch(ErrorException $e){ return 'caught'; } }
function f13($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return -$u; } catch(ErrorException $e){ return 'caught'; } }
function f14($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u ?: 2; } catch(ErrorException $e){ return 'caught'; } }
function f15($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return id($u); } catch(ErrorException $e){ return 'caught'; } }
function f16($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $x = $u; } catch(ErrorException $e){ return 'caught'; } }
function f17($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return !$u; } catch(ErrorException $e){ return 'caught'; } }
function f18($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u && 1; } catch(ErrorException $e){ return 'caught'; } }
function f19($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return true ? $u : 1; } catch(ErrorException $e){ return 'caught'; } }
function f20($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return @$u; } catch(ErrorException $e){ return 'caught'; } }
function f21($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return w(); } catch(ErrorException $e){ return 'caught'; } }
function f22($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u . w(); } catch(ErrorException $e){ return 'caught'; } }
function f23($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return compact('u'); } catch(ErrorException $e){ return 'caught'; } }
function f24($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u + $u2; } catch(ErrorException $e){ return 'caught'; } }
function f25($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u++; } catch(ErrorException $e){ return 'caught'; } }
function f26($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return match(true){ default => $u }; } catch(ErrorException $e){ return 'caught'; } }
function f27($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return (function(){ return $u; })(); } catch(ErrorException $e){ return 'caught'; } }
function f28($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return isset($u) ? 1 : $u; } catch(ErrorException $e){ return 'caught'; } }
function f29($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return print $u; } catch(ErrorException $e){ return 'caught'; } }
function &f30($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $u; } catch(ErrorException $e){ return 'caught'; } }
function f31($p=null){ $a=[]; $o=new stdClass; $n='u'; global $gu; try { echo ''; } finally { echo ''; } try { return $gu; } catch(ErrorException $e){ return 'caught'; } }
function f32($p=null){ $a=[]; $o=new stdClass; $n='u'; static $s; try { echo ''; } finally { echo ''; } try { return $s; } catch(ErrorException $e){ return 'caught'; } }
function f33($p=null){ $a=[]; $o=new stdClass; $n='u'; $f = function() use (&$u) {}; try { echo ''; } finally { echo ''; } try { return $u; } catch(ErrorException $e){ return 'caught'; } }
function f34($p=null){ $a=[]; $o=new stdClass; $n='u'; $u=1; unset($u); try { echo ''; } finally { echo ''; } try { return $u; } catch(ErrorException $e){ return 'caught'; } }
function f35($p=null){ $a=[]; $o=new stdClass; $n='u';  try { echo ''; } finally { echo ''; } try { return $p; } catch(ErrorException $e){ return 'caught'; } }
t(1, 'f1');
t(2, 'f2');
t(3, 'f3');
t(4, 'f4');
t(5, 'f5');
t(6, 'f6');
t(7, 'f7');
t(8, 'f8');
t(9, 'f9');
t(10, 'f10');
t(11, 'f11');
t(12, 'f12');
t(13, 'f13');
t(14, 'f14');
t(15, 'f15');
t(16, 'f16');
t(17, 'f17');
t(18, 'f18');
t(19, 'f19');
t(20, 'f20');
t(21, 'f21');
t(22, 'f22');
t(23, 'f23');
t(24, 'f24');
t(25, 'f25');
t(26, 'f26');
t(27, 'f27');
t(28, 'f28');
t(29, 'f29');
t(30, 'f30');
t(31, 'f31');
t(32, 'f32');
t(33, 'f33');
t(34, 'f34');
t(35, 'f35');
