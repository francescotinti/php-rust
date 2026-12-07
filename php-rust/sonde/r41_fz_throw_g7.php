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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (tw() . dep()) { try { $x4 = $d; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f1]';  } try { yield ti(1.5); try { foreach([1,2] as $i){ return tt([tt($u), (string)$u]); } return 'lit'; } finally { echo '[f7]';  } } finally { echo '[f5]';  } yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield tt(id($a['k'])); $x3 = dep(["5 a"+1, dep()] . tt("5 a"+1)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return id(ti(1.5)); try { $y6 = yield tw() . w() . id((string)$u); return $u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } foreach([1,2] as $i){ try { echo 'e10'; } finally { echo '[f9]';  } } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo 'e3'; } yield $a['k']; if ('lit') { yield "5 a"+1; } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield dep((string)$u); if ("5 a"+1) { try { $x5 = $u ?? 3; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield dep(); } finally { echo '[f4]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $x7 = tt(tt(cat(tw(), tw()))); } try { try { $x10 = tt(dep(tt(2.5)) . 'lit'); return dep(id(cat($u ?? 3, dep()))); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } finally { echo '[f8]'; echo 'e12'; } yield cat("5 a"+1, id('lit')) => ti(1.5); $x14 = dep(); yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { yield $d => id($o->np . $o->np); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x4 = tt(2.5); yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { return dep(dep()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } if ($o->np . id(ti(1.5))) { if (w()) { $x6 = id(w()); } } $y7 = yield $u; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (ti(1.5)) { try { try { yield (string)$u; } finally { echo '[f3]'; $x5 = [dep(id($d)), $$n]; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } return [dep(), "5 a"+1 . (string)$u . $$n]; try { echo 'e8'; $y9 = yield cat(cat([$$n, tt(2.5)], ti(1.5)), 'lit'); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = id(tt(2.5)); foreach([1,2] as $i){ yield [cat($o->np, tt(2.5)), tw()] . $$n; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x6 = cat(tt(ti(1.5)) . ti(1.5), dep($u ?? 3)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x7 = [$o->np . "5 a"+1, $$n]; foreach([1,2] as $i){ yield cat(dep($u), w() . $a['k']) => tt($u ?? 3 . tw()); } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep($o->np) . id($a['k']); try { yield tw(); return $a['k']; } finally { echo '[f2]'; foreach([1,2] as $i){ return $a['k']; } } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield dep(); try { yield tw() => w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { foreach([1,2] as $i){ $x7 = [tt(2.5), ti(1.5)]; } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } $x8 = ti(1.5); try { yield dep() => ti(1.5); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x11 = tw(); } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(id(ti(1.5)))) { echo 'e2'; } $x3 = cat($a['k'], dep(w())); try { yield 'lit' => tt(2.5) . w() . tt(2.5) . w(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { $y7 = yield $a['k']; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; return $a['k']; } finally { echo '[f6]';  } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { $x4 = [id(ti(1.5)), ti(1.5)]; echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if ([id(ti(1.5)), dep(w())]) { echo 'e7'; } } finally { echo '[f3]'; return dep($u); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield cat(tt(id(tt(2.5))), tw()); yield (string)$u; yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield tw() => $d; try { try { $x5 = cat($d, dep($u ?? 3)) . tw(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { foreach([1,2] as $i){ $x9 = dep(); } return $a['k']; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } try { $x12 = $a['k']; return dep([dep(ti(1.5)), cat($d, $u ?? 3)]); } finally { echo '[f11]';  } yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(id(ti(1.5)))) { try { foreach([1,2] as $i){ yield tt(id($u . w())); } $x5 = dep($o->np); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; echo 'e6'; } } $x7 = $u ?? 3; $x8 = cat(id(tt((string)$u)), [dep("5 a"+1), $o->np]); return id(id(tt(tw()))); yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $y2 = yield "5 a"+1; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return $u; return dep('lit'); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield id(id($o->np)) => $d . dep("5 a"+1); } try { return $u . $u; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; try { $x9 = cat(tt('lit') . $d, id(dep())); } finally { echo '[f8]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } foreach([1,2] as $i){ return cat(id((string)$u . (string)$u), $o->np); } try { try { echo 'e14'; yield id($u . dep()); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ $x17 = tt(2.5); } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; echo 'e18'; } $x19 = 'lit'; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [[cat(w(), $o->np), $o->np], $$n]; try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } echo 'e4'; yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = "5 a"+1; return id([$u, tw()] . id($u)); return $a['k']; yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield [id((string)$u), [$a['k'], $a['k']]] => tt([$u, tt(2.5)]); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; $x4 = dep(); } echo 'e5'; } finally { echo '[f1]';  } $x6 = id([cat($o->np, "5 a"+1), $o->np]); if (tt((string)$u)) { foreach([1,2] as $i){ $x9 = $d; } } if ([$d, [dep(), ti(1.5)]]) { $y11 = yield id($o->np); } yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [cat((string)$u, tt(2.5)), $d]; foreach([1,2] as $i){ return "5 a"+1; } echo 'e4'; return ti(1.5); yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ $y3 = yield cat([$o->np, dep($d)], ti(1.5)); } echo 'e4'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $y5 = yield id($a['k']); try { echo 'e7'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; yield tt(2.5) => tw(); yield $u; $x4 = id([$o->np, [ti(1.5), $a['k']]]); yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return cat(tt(2.5), [dep(tt(2.5)), w()]); try { return dep(); $y6 = yield cat(ti(1.5) . $u, 'lit') . $u ?? 3; } finally { echo '[f4]'; $x7 = [$$n, $u]; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield id($$n) => tt(2.5); } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x12 = cat(dep($u), $o->np) . id($$n . $u ?? 3); $x13 = dep(dep($u)); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; yield tt(2.5); } try { try { echo 'e17'; } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f16]';  } try { $x19 = $u ?? 3; } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat("5 a"+1, ['lit', tt(2.5)]); if ($u ?? 3) { try { try { yield id(dep()) . $a['k']; } finally { echo '[f4]';  } yield $a['k']; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } $x7 = $o->np; yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = cat(id(dep('lit')), tt($$n)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $y4 = yield [ti(1.5), "5 a"+1]; } finally { echo '[f2]'; yield $u; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { yield $d; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; if ($d) { yield id($u); } } } return $u; yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt($d); echo 'e2'; yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { $y5 = yield (string)$u; } finally { echo '[f4]';  } yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id([(string)$u, w()])) { foreach([1,2] as $i){ return (string)$u; } } $y4 = yield "5 a"+1; $y5 = yield tt(dep(tt(2.5))); try { return tt(dep() . "5 a"+1); return "5 a"+1; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; try { yield dep(); } finally { echo '[f9]';  } } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield [tw(), $o->np]; try { echo 'e3'; echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e5'; } yield dep($u); yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { if (ti(1.5)) { yield $u ?? 3; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } if (id($u ?? 3)) { return id($u) . tt(dep()) . $a['k']; } } finally { echo '[f1]';  } return cat([$u, $$n] . id($d), id([$d, $u])); try { yield $$n; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id($o->np); $x2 = w(); if ($$n) { $y4 = yield [dep($$n), tt(2.5)] . [[$$n, 'lit'], tt(2.5)]; } foreach([1,2] as $i){ return id(dep(tt(2.5))); } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [$a['k'], w()] . $u ?? 3 => (string)$u; yield tt(2.5); return id((string)$u); return (string)$u; yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { $x4 = cat(id(w()), tt(tt(2.5))) . dep(dep() . $$n); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { try { $x7 = $u; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } yield [id(tw() . (string)$u), id($a['k'])]; return tt(2.5); yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield dep("5 a"+1); try { $x5 = tw(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x6 = "5 a"+1; } yield cat($a['k'], $d) . tt($u ?? 3) => $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { yield $u ?? 3; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } finally { echo '[f1]'; yield $u => dep(); } $x11 = 'lit'; $x12 = id([$d, $d]) . $d; yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { foreach([1,2] as $i){ $x5 = id(ti(1.5)); } foreach([1,2] as $i){ yield tt(2.5); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield $a['k'] => $u ?? 3; } finally { echo '[f3]';  } return $$n; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x10 = id($o->np); } $x11 = cat($u ?? 3, tt(2.5)); return $u ?? 3; yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit' . dep(); $x2 = tt(cat(cat('lit', "5 a"+1), dep() . ti(1.5))); yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; if (dep($u ?? 3)) { if ($$n) { $y4 = yield (string)$u . $$n . (string)$u . [id(tt(2.5)), tt(2.5) . $u]; } } try { try { return id([dep('lit'), 'lit']); foreach([1,2] as $i){ $y9 = yield w() . $u; } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x10 = dep(id(cat($d, $$n))); } echo 'e11'; } finally { echo '[f5]';  } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = "5 a"+1; foreach([1,2] as $i){ try { try { yield 'lit'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x6 = dep(); } try { $x8 = tw(); return dep(); } finally { echo '[f7]';  } } finally { echo '[f3]'; echo 'e10'; } } try { try { try { $x14 = (string)$u; } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } try { return dep($u); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(); try { echo 'e3'; } finally { echo '[f2]';  } $x4 = id([$$n, dep(dep())]); if (id($a['k'])) { try { $y7 = yield 'lit'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { $x4 = [id('lit'), $u ?? 3]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield cat(ti(1.5), $d . w()); } } } finally { echo '[f1]';  } yield dep($u . [ti(1.5), $u]); yield 0; }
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
