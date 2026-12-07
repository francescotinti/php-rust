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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = id('lit') . $o->np; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat($u, $u ?? 3); return 'lit'; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat(tw(), tw())) { foreach([1,2] as $i){ foreach([1,2] as $i){ $x4 = $u ?? 3; } } } $y5 = yield tt(2.5); $x6 = cat(dep(id($u ?? 3)), tt([$u, 'lit'])); yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tw(); return $a['k']; yield $d => dep(); try { return (string)$u; echo 'e6'; } finally { echo '[f4]';  } yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield cat($u . tw(), tw()) => $a['k']; $x3 = $u; yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; echo 'e2'; echo 'e3'; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $$n; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield [$u, [$u, 'lit']]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e4'; $x5 = $u; } finally { echo '[f3]';  } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { $y3 = yield [ti(1.5), "5 a"+1] . $$n . $$n; } finally { echo '[f2]';  } } try { try { $y6 = yield $u ?? 3; } finally { echo '[f5]'; try { $x8 = $$n; $x9 = $u ?? 3; } finally { echo '[f7]';  } } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { try { $y5 = yield $a['k']; return tw(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } try { yield $u; yield id(tt($d) . tt(2.5)); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } } finally { echo '[f1]'; try { return tt(2.5); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; try { yield cat(ti(1.5), [dep(), tt(dep())]); } finally { echo '[f12]';  } } } echo 'e14'; foreach([1,2] as $i){ return $d; } foreach([1,2] as $i){ try { foreach([1,2] as $i){ $y20 = yield dep("5 a"+1); } echo 'e21'; } finally { echo '[f18]'; $x22 = $a['k']; } } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield w() => dep(ti(1.5)); try { try { try { return cat([$u, tt((string)$u)], $a['k']); $x6 = id(tt(id($$n))); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { $x8 = $a['k']; $x9 = $a['k']; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; $x10 = cat(tt('lit'), $u); } } finally { echo '[f3]';  } echo 'e11'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x12 = id(cat($u ?? 3, $d) . $u); } finally { echo '[f2]';  } foreach([1,2] as $i){ $y14 = yield cat($d, ti(1.5) . dep('lit')); } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield w() => (string)$u; if ($a['k']) { echo 'e3'; } $x4 = $u ?? 3; echo 'e5'; yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tw(); $x3 = id(tt(w())); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } yield tw(); return $o->np; yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return $o->np; echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; try { yield tt(id($a['k'])) . id($d); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x7 = (string)$u; } finally { echo '[f5]';  } } echo 'e8'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e9'; try { return id($u ?? 3); try { try { $y14 = yield cat(cat([w(), ti(1.5)], $a['k']), cat(tw(), tt(2.5))); $x15 = $o->np; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } return [[dep($u), id($a['k'])], [$o->np, $a['k']]]; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt([tt("5 a"+1), [ti(1.5), (string)$u]]); yield cat(tt('lit'), (string)$u) . id($o->np); try { $y4 = yield $u; $x5 = cat(id($u), id(tt(dep()))); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield dep(); yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id(id(ti(1.5))) => [tt(2.5), tt(tt(2.5))]; foreach([1,2] as $i){ try { return $o->np; return dep(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } yield (string)$u; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(dep(tt(2.5)))) { $x2 = w(); } try { try { foreach([1,2] as $i){ return tt($u); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 'lit' => ti(1.5); return cat($d, tw()); yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep(); $x2 = id(ti(1.5)) . [dep(), $d] . w(); $x3 = $d; yield cat($$n, id(ti(1.5)) . ti(1.5)); yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (tw()) { echo 'e3'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } foreach([1,2] as $i){ return [$u, [$d, cat('lit', $u)]]; } yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ $x3 = cat(dep(), "5 a"+1); } return tw(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield [dep(dep()), $d . $a['k'] . ti(1.5)]; } finally { echo '[f1]';  } try { return dep(); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } try { $x9 = $u ?? 3; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; echo 'e10'; } finally { echo '[f8]';  } return ['lit', id(tt(2.5))]; yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $u ?? 3; $x2 = dep(id($d)); yield "5 a"+1; try { return w(); foreach([1,2] as $i){ yield [cat($u, (string)$u) . dep('lit'), dep($u)]; } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep(tt(2.5))) { echo 'e2'; } yield (string)$u; $y4 = yield $u . tt(dep(dep())); yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } finally { echo '[f1]';  } foreach([1,2] as $i){ if (tw()) { foreach([1,2] as $i){ return dep(); } } } try { try { try { $x10 = 'lit'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } if (tt([w(), 'lit'])) { echo 'e12'; } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [dep($u) . $o->np, cat((string)$u, (string)$u) . $u . $u ?? 3]; try { yield id(dep()) => $u; if ($u) { yield cat((string)$u, w()) => tt(2.5); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { try { yield $a['k'] . $u ?? 3 => cat([tw(), 'lit'], 'lit'); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; $x9 = tw(); } } finally { echo '[f6]';  } } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = id(ti(1.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { foreach([1,2] as $i){ foreach([1,2] as $i){ $x6 = $o->np; } } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $x7 = $u ?? 3 . "5 a"+1 . dep($u); yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; $x2 = id([tt($$n), $a['k']]); try { echo 'e4'; yield $o->np => dep(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $x6 = "5 a"+1; yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; $x3 = $u ?? 3; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { try { echo 'e6'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; yield w(); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } $x8 = tt(dep() . $d . $a['k']); if ($u ?? 3) { try { yield (string)$u; yield ti(1.5) . id(tt(2.5) . $a['k']); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; echo 'e13'; } finally { echo '[f10]';  } } yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u; echo 'e2'; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return (string)$u; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } foreach([1,2] as $i){ $y8 = yield $u; } try { try { $y11 = yield ti(1.5); try { $x13 = tt(tt($u . w())); } finally { echo '[f12]';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } try { $y15 = yield [ti(1.5), $u]; echo 'e16'; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; return [w() . "5 a"+1, [w(), $u ?? 3]] . ti(1.5); } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield ti(1.5) => dep(tt(2.5) . tt(2.5)); $x2 = (string)$u; try { try { try { $x6 = w(); } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { yield $u ?? 3; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f4]'; $y9 = yield cat(ti(1.5), $o->np); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield id(tt(cat(dep(), tw()))); } try { return tw(); try { echo 'e14'; return tt(2.5); } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; try { $x17 = tt($$n); } finally { echo '[f16]'; try { $x19 = $u; } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']'; $x20 = id(dep($u ?? 3) . cat($u ?? 3, $u ?? 3)); } finally { echo '[f18]';  } } } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = tt(tw() . tt($$n)); yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield tt([[tw(), "5 a"+1], tw()]); foreach([1,2] as $i){ $y3 = yield (string)$u; } try { if ('lit') { try { yield tw(); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } try { try { return id(dep(cat($o->np, (string)$u))); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield id(tt(2.5)) => $$n; } yield $o->np; yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); yield $u; $x3 = ['lit', id([w(), (string)$u])]; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tw()) { foreach([1,2] as $i){ try { yield w(); } finally { echo '[f3]';  } } } $x5 = id(w()); $x6 = 'lit'; yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } finally { echo '[f1]';  } try { $x4 = ti(1.5); echo 'e5'; } finally { echo '[f3]';  } $y6 = yield [cat(tw(), $u), dep(id($u))]; return "5 a"+1; yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; yield $o->np; try { try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = tt([$o->np, id($$n)]); } finally { echo '[f2]';  } } finally { echo '[f1]';  } foreach([1,2] as $i){ try { try { $x7 = $d; $x8 = w(); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } $x9 = $$n; yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; if ($a['k']) { foreach([1,2] as $i){ $x4 = dep() . $a['k'] . tt(2.5) . $u; } } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return tt('lit'); try { if (id(id("5 a"+1))) { foreach([1,2] as $i){ $x6 = $d; } } try { try { return id([$o->np . "5 a"+1, w() . $$n]); $x10 = $o->np; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } return id(cat(cat('lit', $u), $u)); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } $x12 = $$n; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield $o->np; $x4 = $$n; } finally { echo '[f2]';  } try { try { $x7 = $u; echo 'e8'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } try { $x10 = dep(); echo 'e11'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } yield (string)$u; yield 0; }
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
