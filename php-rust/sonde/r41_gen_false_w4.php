<?php
class L { static $log=[]; static $mode='false'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l); }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function tg($l,$f){ t($l, function() use($f){ $g=$f(); $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=['R',$g->getReturn()]; } catch(\Throwable $e){ $out[]=['X',get_class($e),substr($e->getMessage(),0,30),$e->getLine(),$e->getTrace()[0]['function']??'-']; } return $out; }); }
function w(){ return "5 apples"+1; }
function id($x){ return $x; }
set_error_handler('h');
function g1(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g2(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => $u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g3(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $u => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g4(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield $u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g5(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return $u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g6(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield $u; return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g7(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [$u]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g8(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield ($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g9(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => ($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g10(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield ($u) => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g11(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield ($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g12(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return ($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g13(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield ($u); return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g14(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [($u)]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g15(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $a[0]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g16(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => $a[0]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g17(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $a[0] => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g18(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield $a[0]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g19(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return $a[0]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g20(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield $a[0]; return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g21(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [$a[0]]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g22(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield (string)$u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g23(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => (string)$u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g24(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield (string)$u => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g25(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield (string)$u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g26(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return (string)$u; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g27(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield (string)$u; return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g28(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [(string)$u]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g29(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $u ?? 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g30(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => $u ?? 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g31(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $u ?? 1 => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g32(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield $u ?? 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g33(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return $u ?? 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g34(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield $u ?? 1; return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g35(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [$u ?? 1]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g36(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $u . 'x'; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g37(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => $u . 'x'; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g38(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $u . 'x' => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g39(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield $u . 'x'; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g40(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return $u . 'x'; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g41(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield $u . 'x'; return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g42(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [$u . 'x']; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g43(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield id($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g44(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => id($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g45(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield id($u) => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g46(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield id($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g47(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return id($u); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g48(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield id($u); return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g49(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [id($u)]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g50(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield w(); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g51(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => w(); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g52(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield w() => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g53(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield w(); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g54(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return w(); } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g55(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield w(); return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g56(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [w()]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g57(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $$n; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g58(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => $$n; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g59(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $$n => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g60(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield $$n; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g61(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return $$n; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g62(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield $$n; return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g63(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [$$n]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g64(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $o->nop; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g65(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 'k' => $o->nop; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g66(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield $o->nop => 1; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g67(){ $a=[]; $o=new stdClass; $n='u'; try { try { return yield $o->nop; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g68(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield 1; return $o->nop; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g69(){ $a=[]; $o=new stdClass; $n='u'; try { try { $x = yield $o->nop; return $x; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
function g70(){ $a=[]; $o=new stdClass; $n='u'; try { try { yield from [$o->nop]; } finally { echo '[fi]'; } } catch(ErrorException $e){ return 'caught-o'; } }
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
