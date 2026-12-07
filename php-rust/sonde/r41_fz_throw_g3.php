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
function ti(int $x){ return $x; }
function tt(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
#[\Deprecated("old")] function dep($x=1){ return $x; }
function cat($a,$b){ return json_encode([$a,$b]); }
function tw(){ try { return "7 z"+1; } catch(LogicException $e){ return 0; } }
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(dep())) { foreach([1,2] as $i){ return id('lit'); } } yield $a['k']; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($d) { if (w()) { if ($u ?? 3) { return id(tw()); } } } echo 'e5'; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = 'lit'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } if ("5 a"+1) { yield [$u ?? 3, $d]; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $y7 = yield cat(cat((string)$u, $u), id(id($u ?? 3))); } finally { echo '[f2]';  } try { try { yield dep([ti(1.5), $u]); yield dep(tt(2.5)); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x13 = id(tt(id(tt(2.5)))); } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } if ($u ?? 3) { $x15 = cat(tt(dep((string)$u)), $$n); } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { echo 'e4'; $x5 = (string)$u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return $a['k']; } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ try { echo 'e9'; yield tw() => tt($u . $$n); } finally { echo '[f8]';  } } try { try { return $$n; try { $x15 = tt(2.5); $x16 = $d; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f14]'; $x17 = tw() . [$a['k'], "5 a"+1]; } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } if ($o->np) { yield tt("5 a"+1 . $u); } yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $d; try { try { echo 'e5'; echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $x7 = tt(2.5); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } if ('lit') { try { yield $u ?? 3; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { echo 'e4'; } finally { echo '[f3]'; try { return dep([$a['k'], cat($u, $d)]); } finally { echo '[f5]';  } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x8 = "5 a"+1; } } finally { echo '[f2]';  } $x9 = $a['k'] . $o->np; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { echo 'e3'; echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return [$a['k'], $$n]; return "5 a"+1; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield (string)$u; yield dep() => 'lit'; yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id(cat(tt(2.5), dep())) => cat($a['k'], w()); yield $$n; $y3 = yield w(); yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } if ([dep(w()), dep(tt(2.5))]) { try { yield ["5 a"+1, $u] => dep(); echo 'e7'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return "5 a"+1 . $u ?? 3 . w(); yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return "5 a"+1; try { echo 'e5'; return w(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x8 = "5 a"+1 . tt(2.5); return $d; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } finally { echo '[f2]';  } try { $x11 = $u; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return cat(cat(tt(tw()), id(ti(1.5))), cat($$n, dep() . $d)); } finally { echo '[f1]';  } try { try { if (id(ti(1.5)) . cat($u, $u)) { $x16 = ti(1.5); } } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } echo 'e17'; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } return ti(1.5); try { yield $u ?? 3 => tt(tt(2.5)); foreach([1,2] as $i){ echo 'e22'; } } finally { echo '[f19]';  } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; return id(id($a['k'])); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x4 = $d . $u ?? 3; try { echo 'e6'; $x7 = ti(1.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x11 = $a['k']; $x12 = ti(1.5); } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; echo 'e13'; } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; foreach([1,2] as $i){ foreach([1,2] as $i){ try { return 'lit'; } finally { echo '[f4]';  } } } yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $a['k']; foreach([1,2] as $i){ $x4 = id($u); } yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = 'lit'; return $$n; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield id([(string)$u, dep()]); } finally { echo '[f1]';  } return [cat(tt($u), [$$n, tt(2.5)]), dep('lit')]; echo 'e4'; yield tt(ti(1.5)); yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield "5 a"+1 => $u ?? 3; if (id(tt($u ?? 3))) { yield 'lit' . dep("5 a"+1); } $x4 = $u; yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n; $x2 = [[dep(), (string)$u], tt(ti(1.5))] . $d; yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return tt($u ?? 3); return dep() . dep() . 'lit'; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $$n; yield (string)$u; try { $x4 = $o->np; $x5 = dep(dep(ti(1.5) . dep())); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { yield id(cat($a['k'] . 'lit', dep($o->np))); return cat(tt(w() . $d), ti(1.5)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $x6 = w(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { echo 'e8'; $x9 = 'lit'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } try { try { if ('lit') { $x13 = ["5 a"+1, $a['k']]; } try { $y15 = yield $u; echo 'e16'; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; yield 'lit'; } finally { echo '[f14]';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat(ti(1.5), cat(tt(2.5) . dep(), "5 a"+1)); $x2 = $u; return [cat(cat('lit', tw()), id('lit')), $a['k'] . [$u, $u]]; yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield $d; if ((string)$u) { try { return cat(w(), $o->np); $x6 = (string)$u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } } finally { echo '[f1]'; try { return cat([tt($u ?? 3), dep(ti(1.5))], [$u, $$n]); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return $u; } finally { echo '[f7]';  } } yield "5 a"+1; foreach([1,2] as $i){ try { $x13 = [dep([(string)$u, 'lit']), $a['k']]; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; try { $x15 = id(tt(2.5) . dep() . $$n); return dep(id("5 a"+1)); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } } } yield w(); yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat($u, id($a['k']) . $a['k']); yield w(); yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { echo 'e4'; $x5 = [dep(id((string)$u)), $u]; } finally { echo '[f3]';  } echo 'e6'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e7'; } echo 'e8'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x12 = id(cat($u, dep()) . id($$n)); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } if (tw()) { $x14 = $u ?? 3; } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; try { $y16 = yield 'lit'; yield id(id($u ?? 3)); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']'; echo 'e18'; } finally { echo '[f15]';  } } echo 'e19'; } finally { echo '[f9]';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(tw()); try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return $$n; yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$u, $d]; foreach([1,2] as $i){ return $u; } echo 'e4'; $y5 = yield $u; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield "5 a"+1 . id($a['k']); echo 'e2'; return $d; return tt(2.5); yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return id('lit') . $d; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(cat(tw(), dep())); try { yield dep(tt(2.5)) . id($$n) => (string)$u; } finally { echo '[f2]';  } return cat(cat(tt(dep()), id($o->np)), dep($d) . [tw(), (string)$u]); yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u; yield 'lit' => [dep($a['k']), "5 a"+1]; try { try { try { echo 'e6'; $x7 = tt(2.5); } finally { echo '[f5]';  } $x8 = cat(dep() . $$n . $a['k'], id((string)$u . $u)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; if ([(string)$u, dep(tt(2.5))]) { yield w(); } } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; return ti(1.5); } finally { echo '[f3]'; $x12 = $o->np; } foreach([1,2] as $i){ $y14 = yield id($d); } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield cat($u, dep()) . cat((string)$u, $o->np) => id(ti(1.5) . $$n); return id(id(w() . $d)); } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return tw(); yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield w(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield tt(cat($a['k'], "5 a"+1)) => 'lit'; } finally { echo '[f2]';  } return id(w()); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e6'; try { try { return $d; echo 'e10'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; $x11 = $d; } $x12 = id(w()); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; foreach([1,2] as $i){ return dep(tt('lit' . $$n)); } } $x15 = $o->np; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return ti(1.5); try { try { $y4 = yield [id([dep(), $$n]), id($a['k']) . tw()]; } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield w() => $a['k']; } finally { echo '[f2]';  } try { yield tt($o->np); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x8 = dep([$o->np . $u, 'lit' . $u ?? 3]); } yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id("5 a"+1); try { return cat(dep(), id($d . (string)$u)); try { $x6 = id($u ?? 3); yield $u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; return (string)$u; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield [tt("5 a"+1), ti(1.5)]; } return 'lit'; yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield w() . $a['k']; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x4 = dep(id(dep(tw()))); } } finally { echo '[f1]';  } try { return cat(dep(), id($u)); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } try { return tt(2.5); } finally { echo '[f7]';  } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tw(); yield dep(dep("5 a"+1)); echo 'e3'; echo 'e4'; yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u; echo 'e2'; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); return $u . $u; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($a['k']) { $y2 = yield $a['k']; } $x3 = $d; yield 0; }
tg(1, 'c1');
tg(2, 'c2');
tg(3, 'c3');
tg(4, 'c4');
tg(5, 'c5');
tg(6, 'c6');
tg(7, 'c7');
tg(8, 'c8');
tg(9, 'c9');
tg(10, 'c10');
tg(11, 'c11');
tg(12, 'c12');
tg(13, 'c13');
tg(14, 'c14');
tg(15, 'c15');
tg(16, 'c16');
tg(17, 'c17');
tg(18, 'c18');
tg(19, 'c19');
tg(20, 'c20');
tg(21, 'c21');
tg(22, 'c22');
tg(23, 'c23');
tg(24, 'c24');
tg(25, 'c25');
tg(26, 'c26');
tg(27, 'c27');
tg(28, 'c28');
tg(29, 'c29');
tg(30, 'c30');
tg(31, 'c31');
tg(32, 'c32');
tg(33, 'c33');
tg(34, 'c34');
tg(35, 'c35');
tg(36, 'c36');
tg(37, 'c37');
tg(38, 'c38');
tg(39, 'c39');
tg(40, 'c40');
