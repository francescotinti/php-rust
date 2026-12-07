<?php
class L { static $log=[]; static $mode='echo'; static $n=0; }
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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep($$n . dep())) { try { foreach([1,2] as $i){ $x4 = $$n; } $x5 = $$n; } finally { echo '[f2]';  } } echo 'e6'; yield "5 a"+1; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield id([tt(2.5), "5 a"+1]); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { return dep([$o->np, 'lit']); yield cat(id($u), "5 a"+1); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { try { return tw(); if ($u ?? 3) { return dep($u); } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { yield tt(2.5); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; $x14 = tt($d); } } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id((string)$u); foreach([1,2] as $i){ try { try { yield ti(1.5); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } yield [$$n, id($u)]; yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; $x3 = $o->np; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } yield dep([tt($a['k']), $u ?? 3]); try { try { try { yield dep(); return id([$o->np, w() . ti(1.5)]); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } $y10 = yield id([dep(w()), "5 a"+1]); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } return 'lit' . id($u ?? 3); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } yield id($$n); yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = $a['k']; } yield $$n => $u; if ([[$u, $$n], id($u ?? 3)]) { $x5 = tt(2.5); } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = w(); $x3 = 'lit'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { return $a['k']; } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { foreach([1,2] as $i){ yield tw(); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; return "5 a"+1; } } try { return tw(); try { $x14 = $u; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; try { $x16 = ti(1.5); $x17 = "5 a"+1; } finally { echo '[f15]';  } } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; return w(); } finally { echo '[f11]'; yield [tt(2.5) . $$n, $d] . cat($a['k'], $u); } echo 'e20'; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u; if ($u) { yield dep(dep(w())) => [id($u), w()]; } yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($o->np) { try { if ('lit') { $x4 = (string)$u; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } try { $x6 = $a['k']; try { echo 'e8'; } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } $x9 = w(); yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(dep()); try { return $d; echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x6 = dep($$n); $x7 = id(tt($u)) . tw(); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ yield (string)$u; } echo 'e3'; $x4 = $u ?? 3; yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ yield $u; } yield cat(id([$a['k'], $$n]), (string)$u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; return dep(tw()); } return cat($u, $u); return id([dep($o->np), (string)$u . (string)$u]); yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(cat(tw(), $o->np)) => $u; foreach([1,2] as $i){ foreach([1,2] as $i){ try { echo 'e5'; $x6 = $$n; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } } try { try { $x9 = [tw() . dep(dep()), w()]; $x10 = tw(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return tt($$n) . cat($u, id($u)); } finally { echo '[f7]';  } echo 'e12'; yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(cat($$n, "5 a"+1 . $$n), id(["5 a"+1, $o->np])); echo 'e2'; try { echo 'e4'; $x5 = cat(tt($$n), id(ti(1.5))); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return 'lit'; echo 'e3'; } finally { echo '[f1]';  } $x4 = $o->np; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(id($u ?? 3) . tt($d), $u . dep(ti(1.5))); $y2 = yield $u ?? 3; try { try { try { $x6 = cat(id((string)$u), $o->np); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } try { $x8 = "5 a"+1; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { echo 'e10'; } finally { echo '[f9]'; return dep(); } } finally { echo '[f3]';  } return tt(cat($$n, (string)$u)); yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $a['k']; $x2 = $d; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = tt(cat(tw(), $$n)); } yield tt($u) . tt("5 a"+1) => "5 a"+1 . tt($u); yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = 'lit'; yield tt(2.5); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield tw(); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } foreach([1,2] as $i){ yield ti(1.5) . id($u) => $d . [$u, (string)$u]; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $y9 = yield [dep($d), $u ?? 3]; } try { yield (string)$u; echo 'e12'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } $x13 = $o->np; return (string)$u; yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n; $y2 = yield (string)$u; try { yield ti(1.5) => cat("5 a"+1, $d); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e5'; } yield [ti(1.5) . $u ?? 3, 'lit'] . $$n; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $d; try { try { try { yield $$n; $x6 = id($d); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e7'; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield 'lit'; } try { try { $y11 = yield $u; foreach([1,2] as $i){ $x13 = [(string)$u, cat($a['k'], $o->np . ti(1.5))]; } } finally { echo '[f10]';  } } finally { echo '[f9]';  } return tt(2.5); yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; $y2 = yield (string)$u; yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n; try { try { return w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; return [id(cat(dep(), tt(2.5))), id('lit')]; } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return dep() . w(); } try { yield $a['k']; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return (string)$u; } try { return cat(id($o->np . (string)$u), cat('lit', $u) . id($u)); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; try { yield $d; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; yield tt(ti(1.5)) => $o->np; } } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; foreach([1,2] as $i){ try { try { return dep(); $x6 = cat(dep(ti(1.5) . ti(1.5)), w()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(tt(dep() . ti(1.5))); try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield cat($$n, cat((string)$u, $$n)) => dep(ti(1.5)); echo 'e5'; yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ yield cat(tt($u), tt(2.5) . $u ?? 3) => tw(); } $y3 = yield id($$n) . $u ?? 3 . w(); yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (id($$n) . $u ?? 3) { $x3 = tt(2.5); } echo 'e4'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x5 = "5 a"+1; yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield [$d, $u]; echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return cat($u ?? 3, 'lit'); } foreach([1,2] as $i){ try { foreach([1,2] as $i){ $x8 = $u; } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield tt(cat(w(), $a['k'])) . $u; $x3 = [cat((string)$u, tt(w())), tt(cat(dep(), "5 a"+1))]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return $$n; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$o->np . dep(dep()), id($u)]; $x2 = $u . $d; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (w()) { $y2 = yield id(tt(2.5)); } $x3 = cat($a['k'], tt($o->np)); return cat("5 a"+1, tt(2.5)); yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = cat([dep(), [$u, $o->np]], tt(2.5)); try { yield $$n => $d; $x6 = tt([[$a['k'], $$n], 'lit' . w()]); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { return $u; return dep(tt(2.5)); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { $x11 = id(dep(tt($u ?? 3))); } finally { echo '[f10]';  } } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } foreach([1,2] as $i){ yield cat(id($u ?? 3 . tw()), $u . $u); } try { $x15 = $d; $x16 = id(cat("5 a"+1, 'lit') . tw()); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if (tw()) { $y3 = yield cat($u ?? 3, ti(1.5)); } yield $d; try { try { echo 'e7'; $x8 = 'lit' . tt($u) . tt(2.5) . $u; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } return tt(2.5); } finally { echo '[f5]';  } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { echo 'e3'; } finally { echo '[f2]'; echo 'e4'; } yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(id($u . $o->np)); $x2 = $o->np; echo 'e3'; yield $u => $u; yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { yield tt($a['k']) => [ti(1.5), dep($u)]; yield tt(2.5); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } $y6 = yield dep(); try { try { foreach([1,2] as $i){ $x10 = $u ?? 3; } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; echo 'e11'; } finally { echo '[f8]';  } if ('lit') { yield tt(tt(2.5)) . $o->np => id("5 a"+1 . $d); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; try { $x15 = [tt($u ?? 3), ti(1.5)]; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } } try { try { $x18 = $d . "5 a"+1 . (string)$u . id($o->np); } catch(ErrorException $e){ echo '[c17:', substr($e->getMessage(),0,14), ']'; echo 'e19'; } finally { echo '[f17]';  } try { try { yield [[$u . (string)$u, $d], dep(ti(1.5) . ti(1.5))]; $x23 = ti(1.5) . "5 a"+1; } finally { echo '[f21]';  } } catch(ErrorException $e){ echo '[c20:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield (string)$u => id(w()) . tt(ti(1.5)); $x2 = id(id(cat((string)$u, $o->np))); yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (cat($u, tt(2.5)) . ti(1.5)) { try { echo 'e4'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield id($a['k'] . cat($u, 'lit')); } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { yield id(dep($u) . (string)$u); return cat($a['k'], (string)$u); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } return tt(tt($$n)); yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(tt(2.5) . $u, 'lit'); try { yield w(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ return tw(); } } finally { echo '[f2]';  } try { return [cat($u . $a['k'], $u ?? 3), cat("5 a"+1, id($$n))]; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x8 = [id(id($u)), dep(ti(1.5))]; } echo 'e9'; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat([dep((string)$u), (string)$u], tt(dep($u ?? 3))); try { try { return dep('lit' . id((string)$u)); yield id(dep((string)$u)) => tt("5 a"+1); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } try { echo 'e7'; try { $x9 = "5 a"+1; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; $x10 = $u; } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return id([$u, tw()]); echo 'e12'; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat($d, (string)$u)) { try { echo 'e3'; yield cat(cat(id(tt(2.5)), tt(2.5)), id($a['k']) . ti(1.5) . ti(1.5)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } yield [cat($$n, "5 a"+1), tt((string)$u)] => "5 a"+1; yield 0; }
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
