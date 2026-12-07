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
function g1(){ $a=[]; $o=new stdClass; $n='u'; try { yield $u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g2(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => $u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g3(){ $a=[]; $o=new stdClass; $n='u'; try { yield $u => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g4(){ $a=[]; $o=new stdClass; $n='u'; try { return yield $u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g5(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return $u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g6(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield $u; return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g7(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [$u]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g8(){ $a=[]; $o=new stdClass; $n='u'; try { yield ($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g9(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => ($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g10(){ $a=[]; $o=new stdClass; $n='u'; try { yield ($u) => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g11(){ $a=[]; $o=new stdClass; $n='u'; try { return yield ($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g12(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return ($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g13(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield ($u); return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g14(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [($u)]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g15(){ $a=[]; $o=new stdClass; $n='u'; try { yield $a[0]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g16(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => $a[0]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g17(){ $a=[]; $o=new stdClass; $n='u'; try { yield $a[0] => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g18(){ $a=[]; $o=new stdClass; $n='u'; try { return yield $a[0]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g19(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return $a[0]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g20(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield $a[0]; return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g21(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [$a[0]]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g22(){ $a=[]; $o=new stdClass; $n='u'; try { yield (string)$u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g23(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => (string)$u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g24(){ $a=[]; $o=new stdClass; $n='u'; try { yield (string)$u => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g25(){ $a=[]; $o=new stdClass; $n='u'; try { return yield (string)$u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g26(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return (string)$u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g27(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield (string)$u; return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g28(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [(string)$u]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g29(){ $a=[]; $o=new stdClass; $n='u'; try { yield $u ?? 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g30(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => $u ?? 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g31(){ $a=[]; $o=new stdClass; $n='u'; try { yield $u ?? 1 => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g32(){ $a=[]; $o=new stdClass; $n='u'; try { return yield $u ?? 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g33(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return $u ?? 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g34(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield $u ?? 1; return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g35(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [$u ?? 1]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g36(){ $a=[]; $o=new stdClass; $n='u'; try { yield $u . 'x'; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g37(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => $u . 'x'; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g38(){ $a=[]; $o=new stdClass; $n='u'; try { yield $u . 'x' => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g39(){ $a=[]; $o=new stdClass; $n='u'; try { return yield $u . 'x'; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g40(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return $u . 'x'; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g41(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield $u . 'x'; return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g42(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [$u . 'x']; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g43(){ $a=[]; $o=new stdClass; $n='u'; try { yield id($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g44(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => id($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g45(){ $a=[]; $o=new stdClass; $n='u'; try { yield id($u) => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g46(){ $a=[]; $o=new stdClass; $n='u'; try { return yield id($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g47(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return id($u); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g48(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield id($u); return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g49(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [id($u)]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g50(){ $a=[]; $o=new stdClass; $n='u'; try { yield w(); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g51(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => w(); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g52(){ $a=[]; $o=new stdClass; $n='u'; try { yield w() => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g53(){ $a=[]; $o=new stdClass; $n='u'; try { return yield w(); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g54(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return w(); } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g55(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield w(); return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g56(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [w()]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g57(){ $a=[]; $o=new stdClass; $n='u'; try { yield $$n; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g58(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => $$n; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g59(){ $a=[]; $o=new stdClass; $n='u'; try { yield $$n => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g60(){ $a=[]; $o=new stdClass; $n='u'; try { return yield $$n; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g61(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return $$n; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g62(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield $$n; return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g63(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [$$n]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g64(){ $a=[]; $o=new stdClass; $n='u'; try { yield $o->nop; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g65(){ $a=[]; $o=new stdClass; $n='u'; try { yield 'k' => $o->nop; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g66(){ $a=[]; $o=new stdClass; $n='u'; try { yield $o->nop => 1; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g67(){ $a=[]; $o=new stdClass; $n='u'; try { return yield $o->nop; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g68(){ $a=[]; $o=new stdClass; $n='u'; try { yield 1; return $o->nop; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g69(){ $a=[]; $o=new stdClass; $n='u'; try { $x = yield $o->nop; return $x; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function g70(){ $a=[]; $o=new stdClass; $n='u'; try { yield from [$o->nop]; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
tg(1, 'g1');
tg(2, 'g2');
tg(3, 'g3');
tg(4, 'g4');
tg(5, 'g5');
tg(6, 'g6');
tg(7, 'g7');
tg(8, 'g8');
tg(9, 'g9');
tg(10, 'g10');
tg(11, 'g11');
tg(12, 'g12');
tg(13, 'g13');
tg(14, 'g14');
tg(15, 'g15');
tg(16, 'g16');
tg(17, 'g17');
tg(18, 'g18');
tg(19, 'g19');
tg(20, 'g20');
tg(21, 'g21');
tg(22, 'g22');
tg(23, 'g23');
tg(24, 'g24');
tg(25, 'g25');
tg(26, 'g26');
tg(27, 'g27');
tg(28, 'g28');
tg(29, 'g29');
tg(30, 'g30');
tg(31, 'g31');
tg(32, 'g32');
tg(33, 'g33');
tg(34, 'g34');
tg(35, 'g35');
tg(36, 'g36');
tg(37, 'g37');
tg(38, 'g38');
tg(39, 'g39');
tg(40, 'g40');
tg(41, 'g41');
tg(42, 'g42');
tg(43, 'g43');
tg(44, 'g44');
tg(45, 'g45');
tg(46, 'g46');
tg(47, 'g47');
tg(48, 'g48');
tg(49, 'g49');
tg(50, 'g50');
tg(51, 'g51');
tg(52, 'g52');
tg(53, 'g53');
tg(54, 'g54');
tg(55, 'g55');
tg(56, 'g56');
tg(57, 'g57');
tg(58, 'g58');
tg(59, 'g59');
tg(60, 'g60');
tg(61, 'g61');
tg(62, 'g62');
tg(63, 'g63');
tg(64, 'g64');
tg(65, 'g65');
tg(66, 'g66');
tg(67, 'g67');
tg(68, 'g68');
tg(69, 'g69');
tg(70, 'g70');
