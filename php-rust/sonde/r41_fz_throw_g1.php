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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; return [id(cat(dep(), $$n)), "5 a"+1]; echo 'e4'; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep((string)$u); yield $$n; try { try { return dep(dep($u ?? 3)); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [[ti(1.5), $$n], w()] . tt(tt($d)); try { return (string)$u; try { echo 'e5'; if (cat(dep($o->np), (string)$u)) { return tt($u); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } echo 'e8'; yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(tt($$n)); try { $x3 = $u . ["5 a"+1, (string)$u] . id($a['k']); try { yield 'lit'; echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x8 = $a['k'] . 'lit'; } } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield (string)$u; yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = dep(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { $x4 = $$n . id(w()) . cat(tw(), $$n); try { echo 'e6'; yield [id($d), $u]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { $x9 = $o->np; try { $x11 = [[$o->np, dep()], cat(dep(), dep())] . id(cat("5 a"+1, "5 a"+1)); try { return tt('lit' . w()) . "5 a"+1; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; yield w() => id(tt(tw())); } finally { echo '[f12]'; echo 'e15'; } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; $x16 = cat($o->np, $u); } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } return dep(tt($u ?? 3)); yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $a['k']; try { if (dep($u ?? 3) . $u . $o->np) { yield ['lit' . "5 a"+1, id($u ?? 3)] => cat(ti(1.5), cat(tw(), $u)); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return cat(dep(w() . 'lit'), $d); } $x6 = dep(); $y7 = yield "5 a"+1 . $u ?? 3; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5); foreach([1,2] as $i){ if ('lit') { $x4 = $d; } } foreach([1,2] as $i){ $y6 = yield id((string)$u); } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield ti(1.5); return tt(tt(dep(tw()))); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { return id('lit'); try { return $$n; return tt("5 a"+1); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } } finally { echo '[f4]';  } return cat($u, id($u . $$n)); foreach([1,2] as $i){ return $u ?? 3; } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { echo 'e4'; yield [dep(), $$n]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } } echo 'e7'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { try { yield dep(dep()) . $u ?? 3 => tw(); $x11 = $u . tt(dep($u)); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]'; yield (string)$u => $u . id(tt(2.5)); } } echo 'e13'; yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { $x4 = id($d); $x5 = [$o->np, dep()]; } finally { echo '[f3]';  } yield cat((string)$u, tw()); } finally { echo '[f2]';  } } try { try { try { $y10 = yield dep(w()); $x11 = id('lit'); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x12 = $a['k']; } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; yield dep($o->np . tt($d)); } finally { echo '[f8]';  } try { echo 'e15'; yield cat($d, cat($$n, tt(2.5))) => 'lit' . [$u, $a['k']]; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f14]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ return cat(w(), cat(tt($a['k']), id(w()))); } return $u ?? 3; yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return 'lit'; echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x5 = dep(ti(1.5)); yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); return $o->np; $y3 = yield [$a['k'], tw()]; yield w() . tt(w()) => $o->np . $u; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(cat("5 a"+1, ti(1.5)), [w(), $$n]) . tw(); echo 'e2'; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($u ?? 3) { return $u ?? 3; } yield $a['k']; try { try { try { $x7 = dep(dep($u)); } finally { echo '[f6]'; $x8 = 'lit'; } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { yield w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield tw(); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } try { try { echo 'e8'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return [$a['k'], $$n]; } finally { echo '[f7]';  } $x10 = ti(1.5); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return ti(1.5); try { try { return ti(1.5); return tt(tt($o->np . "5 a"+1)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } echo 'e7'; yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield (string)$u; $x2 = cat('lit', dep()); return id(tw()); echo 'e4'; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = "5 a"+1; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } yield id((string)$u) => "5 a"+1 . dep(); if ($u) { return $u ?? 3; } yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $d => cat($u ?? 3, id(ti(1.5))); try { return ti(1.5); try { try { return dep(tw()); echo 'e7'; } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e8'; } finally { echo '[f2]';  } yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (tt(2.5)) { try { $y4 = yield cat(tt(id($u)), tt(2.5)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } } finally { echo '[f1]';  } try { try { try { $x8 = w(); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } try { echo 'e10'; $x11 = dep(ti(1.5)); } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } try { try { $y14 = yield dep("5 a"+1); echo 'e15'; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; yield $d; } $y17 = yield [w(), id(id($o->np))]; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } } finally { echo '[f5]';  } echo 'e18'; yield tt($a['k']); yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = [["5 a"+1, [ti(1.5), "5 a"+1]], tw()]; } return id(tt(2.5)) . dep(tw()) . "5 a"+1; try { $x5 = cat(id(['lit', tt(2.5)]), dep($u)); try { if (cat(dep($d), tt($$n))) { yield tw(); } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; try { $x10 = ti(1.5); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { try { try { return $u . cat(["5 a"+1, "5 a"+1], $o->np); yield cat('lit', dep()); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } try { $x17 = $d; } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']'; yield tt($d); } finally { echo '[f16]';  } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; try { $x20 = [[[w(), "5 a"+1], $u], tt($a['k'])]; yield $u ?? 3; } catch(ErrorException $e){ echo '[c19:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f19]';  } } try { return $u; } catch(ErrorException $e){ echo '[c22:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; $y24 = yield tt('lit'); } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return ti(1.5); try { $x4 = tt(cat(dep($u), "5 a"+1)); } finally { echo '[f3]';  } return cat("5 a"+1, tt($d)); yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u . (string)$u . tw(); return [cat(w(), cat(dep(), (string)$u)), $o->np]; foreach([1,2] as $i){ yield tt($o->np); } try { try { echo 'e7'; $y8 = yield [$a['k'], id(id(w()))]; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; if ($$n) { yield $a['k']; } } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id([cat($d, dep()), cat(dep(), $$n)]); foreach([1,2] as $i){ try { return cat([(string)$u, tt(2.5)] . $u, tt(2.5)); try { $x6 = $o->np; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if ($o->np) { $y3 = yield "5 a"+1; } try { $y5 = yield "5 a"+1; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $x6 = id(w()); yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($o->np) { echo 'e2'; } return $d; return tt($$n); return $u ?? 3; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(ti(1.5)); return $u; try { try { $x5 = cat(id(dep($o->np)), dep($u ?? 3)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; yield id((string)$u) => $u ?? 3; } try { $y8 = yield w() . $u ?? 3 . 'lit' . $$n; return dep(tw()); } finally { echo '[f7]';  } } finally { echo '[f3]';  } yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $a['k']; try { yield cat([dep($u ?? 3), dep()], $a['k']); yield tt(ti(1.5) . w() . dep()); } finally { echo '[f2]';  } echo 'e5'; yield $u; yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep(); echo 'e2'; return ti(1.5); yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; yield [id(dep()), (string)$u] => $u ?? 3; if (tw()) { if (cat($$n, (string)$u) . dep('lit')) { return [id(id($d)), cat(ti(1.5), id('lit'))]; } } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield [ti(1.5), cat($u, $u)] => [tt($$n), id($a['k'])]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; if (dep(cat($u, $d))) { $x5 = $$n . $$n . tw(); } } finally { echo '[f2]';  } } finally { echo '[f1]';  } echo 'e6'; try { $x8 = [w(), $u ?? 3 . tw() . w()]; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield ti(1.5) => ti(1.5) . tt(2.5); if ($a['k']) { try { try { $x5 = id([tw(), dep()] . $a['k']); return cat(cat(cat($a['k'], $$n), id('lit')), w()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = $d; } finally { echo '[f4]';  } return dep($u ?? 3); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $y9 = yield tw(); } } yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; foreach([1,2] as $i){ try { try { yield "5 a"+1 => [tw(), $a['k']]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } $x6 = id($o->np); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if (id(["5 a"+1, $d])) { $x8 = tt(2.5); } } } try { return tw(); } finally { echo '[f9]'; return [cat((string)$u, (string)$u) . 'lit', dep()]; } echo 'e12'; yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; foreach([1,2] as $i){ $x3 = [tt([dep(), (string)$u]), $d]; } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { return id([id(w()), $d]); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } try { return id(dep($u) . 'lit' . $a['k']); try { $x7 = 'lit'; return dep($a['k']); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; return 'lit' . dep($a['k']) . [$u ?? 3, $$n]; } finally { echo '[f6]'; try { yield dep($u ?? 3) => [[$o->np, w()], [$u, $$n]]; $x12 = ti(1.5); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; $y13 = yield id([w(), $o->np . "5 a"+1]); } } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } return (string)$u; return id($u ?? 3); yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; $x2 = id(id('lit')); yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ echo 'e3'; } } finally { echo '[f1]';  } return $$n . tt(2.5); return "5 a"+1; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id($a['k']) . $a['k']; return dep($u ?? 3); echo 'e3'; yield 0; }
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
