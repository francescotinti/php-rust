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
function ti(int $x){ return $x; }
function tt(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
#[\Deprecated("old")] function dep($x=1){ return $x; }
function cat($a,$b){ return json_encode([$a,$b]); }
function tw(){ try { return "7 z"+1; } catch(LogicException $e){ return 0; } }
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $o->np; $y2 = yield $o->np; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u; $x2 = cat(id($a['k']), $$n); echo 'e3'; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield 'lit' => [$o->np . $o->np, tt("5 a"+1)]; try { return id(ti(1.5)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return $o->np; try { yield dep(id(dep())) => dep(id($u ?? 3)); } finally { echo '[f5]';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tw(); try { $y3 = yield dep($$n) . cat($$n, $u ?? 3); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x5 = id($u ?? 3); return [dep(), $u]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } $x7 = ["5 a"+1 . ti(1.5), [ti(1.5), dep()] . cat(dep(), "5 a"+1)]; yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = id(cat(tw() . ti(1.5), dep())); $x3 = $o->np; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ try { yield dep([[$o->np, tt(2.5)], tw()]); $x7 = id($a['k']); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f1]'; $x8 = [tw(), $$n]; } try { yield $$n; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k'] . tw() => dep(cat($o->np, tt(2.5))); try { $x3 = $u; $y4 = yield dep("5 a"+1); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(id($$n)); yield $u => cat(dep($d), 'lit'); yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $a['k']; try { try { if (id(dep($o->np))) { return $u ?? 3; } try { yield dep() => $d; $x8 = $o->np; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x9 = 'lit'; } } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield tw(); return tw(); yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $d . $a['k'] . dep(); echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } yield $u ?? 3 => cat(ti(1.5), tw()); try { $y6 = yield (string)$u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; yield id(tt('lit' . tt(2.5))); } finally { echo '[f5]';  } echo 'e8'; yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; if ("5 a"+1) { try { yield $d => 'lit'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield (string)$u; } finally { echo '[f3]';  } } $x6 = ti(1.5) . tt(2.5); yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $a['k']; } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo 'e4'; } finally { echo '[f1]';  } return ti(1.5); yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id($u); try { foreach([1,2] as $i){ try { return dep($u ?? 3); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } $x6 = (string)$u; } finally { echo '[f2]';  } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { $x3 = "5 a"+1; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return ti(1.5) . $$n; try { yield cat($a['k'], dep()); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; yield 'lit'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { try { yield cat(dep($o->np), id(id("5 a"+1))); return $u; } finally { echo '[f6]';  } foreach([1,2] as $i){ return dep(); } } finally { echo '[f5]';  } } finally { echo '[f1]';  } try { return $o->np; try { $x14 = dep(); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; if (id(id("5 a"+1))) { $x16 = dep(); } } if ($u) { if (cat($u, $d)) { return tt(tt(ti(1.5))); } } yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep() . $u; return (string)$u; $x3 = id($a['k']) . id(cat(tw(), $d)); return dep(); yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($u); $x2 = "5 a"+1; return $d; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; foreach([1,2] as $i){ return cat(w(), dep($u ?? 3)); } } finally { echo '[f2]';  } return tt(2.5); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ return $d . cat($d, 'lit') . w(); } try { try { if ("5 a"+1) { $y12 = yield id(dep($o->np)) . $u; } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } try { return ti(1.5); $x15 = id(tt(2.5)) . id(cat($d, $a['k'])); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; return $u; } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(["5 a"+1, $$n])) { $x2 = cat(cat((string)$u . $o->np, "5 a"+1), cat(id($$n), dep())); } try { echo 'e4'; return cat([cat(ti(1.5), $$n), w() . 'lit'], $$n); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$u, w()]; return $d; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield "5 a"+1 . id(ti(1.5)); try { foreach([1,2] as $i){ echo 'e4'; } } finally { echo '[f2]';  } return dep($u); $x6 = tt('lit'); yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return (string)$u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e4'; try { yield $u ?? 3 . ti(1.5); $y7 = yield cat(dep(tt($u ?? 3)), [tt(ti(1.5)), [ti(1.5), (string)$u]]); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } $x8 = [tt($u ?? 3) . $$n, id(id($a['k']))]; yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield dep(tw()) . $u . w() . dep('lit'); try { return cat(cat($d, dep()), id($u ?? 3)) . $d; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; foreach([1,2] as $i){ try { $x6 = tt(2.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } } try { echo 'e8'; try { try { $x11 = id('lit') . (string)$u; yield tw() . tt(tt(2.5)); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; yield $a['k']; } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; return "5 a"+1; } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; yield id((string)$u . tt(2.5)); } try { try { if (dep(tw() . $o->np)) { yield [tt(2.5), w()] . [$o->np, dep()]; } try { $x21 = id($u); } catch(ErrorException $e){ echo '[c20:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f20]';  } } catch(ErrorException $e){ echo '[c17:', substr($e->getMessage(),0,14), ']';  } $y22 = yield [ti(1.5), cat(ti(1.5), dep())] . $o->np; } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f16]';  } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield cat($o->np, id(tt($a['k']))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; try { try { $x6 = $d; $x7 = $u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } yield id(dep()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } yield $o->np; try { if (tt($$n)) { yield id($d) . [$u, (string)$u] => $u ?? 3; } try { try { $y15 = yield ti(1.5) . id(tw()); return 'lit'; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; $x17 = tt(2.5); } finally { echo '[f14]';  } yield [$u, $o->np] => $u; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; try { yield cat(tt(2.5) . $u, dep(tw())) => [w(), (string)$u]; $x21 = "5 a"+1; } finally { echo '[f19]';  } } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } return tt(2.5); yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield 'lit'; try { $x3 = tt($u); $x4 = dep($o->np); } finally { echo '[f2]';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [cat(tt(2.5), $u ?? 3), id($a['k'])] => (string)$u; return dep(tt(2.5)); yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(tt(2.5)); echo 'e2'; if ($u . tt(2.5)) { try { if ($o->np) { echo 'e6'; } foreach([1,2] as $i){ return tt(["5 a"+1, w()]); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } return id(dep((string)$u . 'lit')); yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat($$n, dep()) . $u ?? 3 . dep() . $u ?? 3; return cat(tw() . (string)$u, $d); echo 'e3'; try { try { echo 'e6'; yield cat(cat($d, $u ?? 3), tt($u)) . $u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { try { $x10 = cat(id(w()), tt($u ?? 3) . [$o->np, tw()]); yield [tt(2.5), "5 a"+1]; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; return 'lit'; } finally { echo '[f9]';  } yield ti(1.5); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return [id(cat('lit', ti(1.5))), $d]; } finally { echo '[f4]';  } yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u ?? 3; foreach([1,2] as $i){ if (id($u) . tw()) { return [$d, $o->np . tw()] . "5 a"+1 . id($d); } } echo 'e5'; return [cat($u, tt($u)), $u ?? 3]; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (ti(1.5) . tt('lit')) { $y3 = yield tt(id(tt("5 a"+1))); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e4'; yield 'lit'; yield $d; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(w() . $u, id("5 a"+1)); yield 'lit' => $d; try { try { $x5 = (string)$u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $y6 = yield $$n; yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return tw(); foreach([1,2] as $i){ yield $u ?? 3 => $u; } yield dep(dep(id(ti(1.5)))); yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(); try { try { yield [[$u ?? 3, tw()], w() . dep()]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $x5 = id(dep('lit')); try { return 'lit'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = tt(2.5); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e3'; $x4 = $o->np; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { echo 'e3'; if (id(tt($d))) { $x5 = id(dep(id($a['k']))); } } finally { echo '[f2]';  } } echo 'e6'; yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ($u ?? 3) { try { $x4 = $a['k']; } finally { echo '[f3]';  } } return $a['k']; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e6'; $x7 = $u ?? 3; yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(w()); $x2 = cat(dep(), $a['k']) . id($u ?? 3); $x3 = dep($a['k']); yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = 'lit'; return 'lit'; yield w() => cat(ti(1.5), [tw(), (string)$u]); try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep()) { $x2 = tt($u ?? 3); } try { echo 'e4'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { return $d; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } $x7 = [ti(1.5), tt(dep(w()))]; try { echo 'e9'; yield [ti(1.5), id($u ?? 3)]; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield 'lit'; try { yield tt($o->np); return (string)$u . dep() . tw(); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x6 = dep('lit') . dep(tt($$n)); yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { return $d; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } try { $y6 = yield $u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { yield tt(2.5); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } } return ti(1.5); $y10 = yield id($u); yield 0; }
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
