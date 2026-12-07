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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield tt(2.5) . id($u . tw()); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; if (id(w())) { foreach([1,2] as $i){ return w(); } } } yield $d; yield w(); yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return dep(); try { try { yield $a['k']; yield cat(cat($u . dep(), dep()), w()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = tt(2.5); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ echo 'e9'; } if (id((string)$u)) { if (cat($d, ti(1.5)) . dep(w())) { try { $x13 = ti(1.5); } finally { echo '[f12]';  } } } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = "5 a"+1 . [tt(dep()), $o->np]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } yield tt([$$n, tw()]) => cat(id($o->np), cat('lit', $$n)); try { if (ti(1.5) . tt($u ?? 3)) { $x6 = id(id(dep() . $o->np)); } try { yield cat(tt($d) . cat(tt(2.5), $d), tt(id(dep()))); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [[tw(), ti(1.5)], [dep($$n), dep()]]; try { try { yield [[id((string)$u), $o->np], tt($u)]; try { yield id($a['k']); } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { echo 'e8'; } finally { echo '[f7]';  } } finally { echo '[f2]';  } $y9 = yield [[ti(1.5) . $u ?? 3, cat(ti(1.5), $u)], [$u ?? 3, tt(2.5)]]; $y10 = yield $o->np; yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return id($$n); } $x3 = $u ?? 3; try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { $x7 = (string)$u . dep(); try { yield id(dep() . $a['k']); echo 'e10'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x11 = tt(2.5); } } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $u; try { try { $y5 = yield [[$u, $u], tw()]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield id(dep()); } return [cat($o->np, $d . tt(2.5)), tt(2.5)]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $x8 = 'lit'; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep(w()); return [$u ?? 3, tt(2.5) . 'lit' . "5 a"+1]; try { try { $x5 = $u ?? 3; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $y6 = yield cat(cat(w(), $a['k']), tt(id("5 a"+1))); } finally { echo '[f3]';  } $x7 = cat($u, dep(w())); yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(tt($d)) . $u ?? 3; echo 'e2'; yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (dep('lit')) { try { yield cat($d, tw()); $x5 = cat(dep(tt(2.5)), dep(tt($o->np))); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x6 = tw(); } } yield id(id(dep(ti(1.5)))); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e8'; try { try { yield $u ?? 3; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } yield cat(dep($a['k']), [$d, tt(2.5)]); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ($o->np) { try { $x4 = $o->np; } finally { echo '[f3]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield ['lit' . tt(2.5), dep($u)] . $u . "5 a"+1 . $o->np; } finally { echo '[f1]';  } try { try { $y8 = yield 'lit'; return (string)$u; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } if ($u ?? 3 . ti(1.5)) { echo 'e11'; } } finally { echo '[f6]';  } $y12 = yield $d; yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return [$$n, id(dep(ti(1.5)))]; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; try { if ($a['k']) { yield "5 a"+1 => (string)$u; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ('lit') { try { return tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f1]'; echo 'e5'; } $x6 = $u ?? 3; try { try { yield tt(w()); try { return ["5 a"+1 . 'lit' . id('lit'), tt(dep(w()))]; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } echo 'e12'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { try { return id(id(id($u ?? 3))); $y16 = yield tt(2.5); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f14]';  } try { $x18 = [cat(id($d), (string)$u), id($a['k'])]; } catch(ErrorException $e){ echo '[c17:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; echo 'e19'; } } finally { echo '[f7]';  } yield $$n; yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield 'lit'; try { $x3 = $u . tt(2.5); echo 'e4'; } finally { echo '[f2]'; try { if ('lit') { yield $u; } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d . $u ?? 3 . (string)$u . $u ?? 3; $x2 = 'lit'; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $a['k']; return $o->np . dep() . ti(1.5); yield 'lit'; yield cat(id(cat($u, $a['k'])), [id($u), [$u ?? 3, "5 a"+1]]); yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat($a['k'], id((string)$u)); return "5 a"+1 . $o->np; return cat(dep(), cat($d, id(ti(1.5)))); return $a['k']; yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); yield id(tt(tw())) => (string)$u; try { return dep('lit'); foreach([1,2] as $i){ $y6 = yield $$n; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { $y8 = yield 'lit'; } finally { echo '[f7]';  } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield tw(); $y2 = yield $$n; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = tt(id($u)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; try { $x6 = ["5 a"+1, $d]; $y7 = yield id(cat((string)$u, (string)$u)); } finally { echo '[f5]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $x8 = w(); } echo 'e9'; yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = $d; yield tt(tw()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; $x6 = tt(w()); } yield dep("5 a"+1); foreach([1,2] as $i){ echo 'e9'; } yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $u ?? 3 => id([$u, $u ?? 3]); $x2 = (string)$u; try { $y4 = yield $o->np; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { return ti(1.5) . tt(2.5); try { $y8 = yield $a['k']; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x9 = $u ?? 3 . 'lit'; } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; if ([$u, tw()] . cat($u ?? 3, tt(2.5))) { yield id(cat("5 a"+1, 'lit')); } } finally { echo '[f5]';  } } finally { echo '[f3]';  } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield w(); echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e4'; echo 'e5'; try { echo 'e7'; foreach([1,2] as $i){ foreach([1,2] as $i){ $x10 = dep(w()); } } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { $y3 = yield tt($u); $x4 = dep(w() . (string)$u . w()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } try { try { return [$a['k'], $a['k']]; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { try { yield tw() . cat(dep(dep()), id($a['k'])); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x11 = tt([tt(2.5), w()]); } $y12 = yield id((string)$u); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { $x14 = "5 a"+1; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } finally { echo '[f8]';  } } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield dep((string)$u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { try { return tt(cat(tt(2.5), dep($o->np))); } finally { echo '[f5]';  } $x7 = $u ?? 3; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; try { $x9 = "5 a"+1; $x10 = tw(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]'; $x11 = $u; } } $x12 = $$n; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } try { $x4 = [tw(), $$n]; try { $x6 = $o->np; $x7 = w(); } finally { echo '[f5]';  } } finally { echo '[f3]';  } try { $y9 = yield $$n; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } yield w(); yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { yield tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } finally { echo '[f2]';  } return "5 a"+1; } finally { echo '[f1]';  } return cat((string)$u, id(tw())); yield tt($$n) => $u ?? 3; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return id([$$n, $u]) . $u; try { echo 'e4'; } finally { echo '[f3]';  } $y5 = yield tt(2.5) . cat(ti(1.5), [tt(2.5), $$n]); yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $y2 = yield cat(tt(2.5), $a['k'] . id($a['k'])); $x3 = $u; } finally { echo '[f1]'; $y4 = yield dep($u); } yield tt(tt($u ?? 3)) => $u; foreach([1,2] as $i){ yield id(tt(2.5)) => cat(ti(1.5), $u); } echo 'e8'; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = tw(); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } finally { echo '[f1]';  } return $u; yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return [[(string)$u, $$n], ti(1.5)]; if ($$n) { $x5 = [tt(2.5), $u]; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return [tt(2.5) . dep($$n), id(id($d))]; } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ((string)$u) { echo 'e2'; } try { try { try { echo 'e6'; } finally { echo '[f5]';  } } finally { echo '[f4]'; try { yield 'lit'; return id(tw()); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } $x10 = $u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { yield ti(1.5); try { $x6 = tt(dep()); yield "5 a"+1; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]'; $x8 = ti(1.5) . tt([$u, $a['k']]); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { echo 'e10'; } finally { echo '[f9]';  } yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = id(tt(2.5)); } finally { echo '[f1]';  } try { echo 'e4'; return [tt(tt($u)), ti(1.5)]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return 'lit' . $a['k'] . tw(); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(id($u)); yield cat([cat($u, w()), $u ?? 3], cat(tw(), $u ?? 3 . (string)$u)); yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return cat([cat($d, tt(2.5)), cat($u ?? 3, 'lit')], $d); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ return $u; } if (tw()) { foreach([1,2] as $i){ try { $x8 = "5 a"+1; yield id($o->np); } finally { echo '[f7]';  } } } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = [$d, [w() . (string)$u, id((string)$u)]]; $y3 = yield dep(); yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield cat($o->np, $o->np); $x2 = dep($u ?? 3); try { try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } if (id($u ?? 3)) { return cat('lit', cat(ti(1.5), cat($a['k'], $u ?? 3))); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { foreach([1,2] as $i){ try { $x11 = $u; return "5 a"+1; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f8]';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return cat((string)$u, $$n . 'lit'); $y3 = yield [tt(2.5), id(cat((string)$u, $u ?? 3))]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { $x5 = cat(tt($o->np), $u) . dep(w() . $d); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x6 = $o->np; } yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id([$$n, $d]); yield ti(1.5) => $d; $x3 = dep("5 a"+1); try { yield $$n => "5 a"+1; try { $x7 = $u; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } } finally { echo '[f4]';  } yield 0; }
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
