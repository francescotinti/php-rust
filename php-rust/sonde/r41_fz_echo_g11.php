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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return w(); $x3 = [dep(), $$n]; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { foreach([1,2] as $i){ echo 'e4'; } foreach([1,2] as $i){ echo 'e6'; } } finally { echo '[f2]';  } } return tt(2.5); yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return $$n; if ($$n) { $x4 = dep(); } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield tt(tw()); foreach([1,2] as $i){ try { return dep(dep()); $x6 = $u; } finally { echo '[f4]'; yield ti(1.5); } } } finally { echo '[f1]'; try { return $o->np; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; yield dep(tw()) => id((string)$u . $o->np); } finally { echo '[f8]'; echo 'e11'; } } return (string)$u; $x13 = ti(1.5); yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { foreach([1,2] as $i){ try { echo 'e5'; echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = 'lit'; } finally { echo '[f4]';  } } yield dep(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $x9 = tt($u ?? 3); try { try { $y12 = yield tt($a['k']); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]'; echo 'e13'; } } finally { echo '[f10]';  } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep(id($o->np)); $x2 = [[ti(1.5), tt(ti(1.5))], cat(tt(2.5), w()) . cat($o->np, $u)]; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u; return id(tt(id($u))); return dep(); yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep([id($o->np), $a['k']]); yield $$n => $u ?? 3; yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $u . dep($$n) . "5 a"+1; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return "5 a"+1; try { $x5 = $o->np; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ return id(ti(1.5) . id($u)); } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$d, $d] . tt(w()) . $o->np; try { foreach([1,2] as $i){ try { return id(id(cat($o->np, tt(2.5)))); echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e7'; } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { try { return cat($u ?? 3, ti(1.5)); yield $a['k']; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]'; yield $a['k']; } } finally { echo '[f8]';  } } finally { echo '[f2]';  } try { try { try { return [$d, cat($u, id(tw()))]; } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']'; yield $u; } } finally { echo '[f14]';  } } finally { echo '[f13]';  } yield cat($d, $u ?? 3) => id(w()); yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [$o->np, tt(2.5)] . $d; $x2 = id(tw()); echo 'e3'; yield $d; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield cat(tw(), cat('lit', $$n)); return $d; yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $o->np; } finally { echo '[f1]';  } yield $u; yield "5 a"+1; yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [cat(dep(), $u), [tt(2.5), tt($d)]]; yield [tt(2.5), "5 a"+1]; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; return id($$n); yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $u => 'lit'; $x2 = "5 a"+1; try { if (tt(2.5)) { return cat($a['k'] . w(), $o->np) . cat((string)$u, dep($o->np)); } } finally { echo '[f3]';  } echo 'e6'; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return cat((string)$u, dep(id($o->np))); return id(cat(tw(), w())); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x5 = (string)$u; yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($$n) { $x2 = ti(1.5); } foreach([1,2] as $i){ $x4 = "5 a"+1; } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield w(); return tt($u); try { echo 'e4'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { yield id($d) . id("5 a"+1) => tt($u ?? 3); yield tt(w()) => ti(1.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } finally { echo '[f3]';  } if ($u) { yield "5 a"+1 => dep([dep(), ti(1.5)]); } yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return ti(1.5); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return $o->np; echo 'e4'; try { echo 'e6'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $y7 = yield id($u . cat($u, (string)$u)); } yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); yield cat([$u ?? 3, $u], $$n) => tt(2.5); try { yield w() => dep(tt($a['k'])); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]'; if ($d) { $y6 = yield cat(cat($$n, tt(2.5) . ti(1.5)), [dep(), "5 a"+1]); } } foreach([1,2] as $i){ $x8 = $a['k']; } yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = "5 a"+1; try { return dep($o->np); } finally { echo '[f2]';  } try { yield cat($$n, $u ?? 3); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } try { if (["5 a"+1, tw()]) { $x8 = 'lit'; } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return "5 a"+1; foreach([1,2] as $i){ $x4 = w(); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $y5 = yield dep($u ?? 3); } finally { echo '[f1]';  } foreach([1,2] as $i){ try { yield [[$$n, $u] . $u, "5 a"+1]; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x9 = w(); } finally { echo '[f7]';  } } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(tt(tt(2.5)))) { $x2 = tw(); } return $u . ti(1.5); yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [$u ?? 3, $u] => 'lit'; $x2 = dep(cat(dep(w()), id($a['k']))); yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; if ($a['k']) { return $u; } } finally { echo '[f1]'; $y5 = yield id($d); } try { yield [cat(ti(1.5), 'lit'), dep()] => $u ?? 3; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } try { return id(cat($d, $o->np)) . 'lit'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { return tw() . id([$o->np, ti(1.5)]); yield $u ?? 3 => tt(2.5); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; echo 'e13'; } } finally { echo '[f8]';  } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id(ti(1.5)); $x2 = tw(); yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ([cat($u, $u), $u ?? 3]) { foreach([1,2] as $i){ try { echo 'e4'; $x5 = tt($a['k']); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield $d => id(id($$n)); } finally { echo '[f3]';  } } } return cat(id(ti(1.5)), dep(tw())); return $u ?? 3; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return 'lit'; $x3 = id(cat($u ?? 3, id((string)$u))); yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(id([w(), "5 a"+1])); try { try { return ti(1.5); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $y5 = yield $o->np; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { try { echo 'e8'; $x9 = id($o->np . w()); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; yield $u ?? 3; } finally { echo '[f7]';  } try { yield $o->np; echo 'e13'; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]'; try { try { echo 'e16'; } finally { echo '[f15]';  } $x17 = tt(2.5); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f14]';  } } echo 'e18'; yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = tw(); $x4 = $d; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { $x6 = $u ?? 3; if (cat(cat($o->np, (string)$u), tt("5 a"+1))) { return cat($u ?? 3, w()); } } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } yield $a['k']; yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return $u . id($$n . "5 a"+1); } $x3 = ti(1.5); try { try { return cat(ti(1.5), dep($d) . $$n); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } return tt($a['k']); } finally { echo '[f4]'; if (cat(dep('lit'), $o->np)) { $x9 = ti(1.5); } } $x10 = dep() . cat(tt(ti(1.5)), ti(1.5)); yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(id(id($d))); $x2 = id([$o->np, id("5 a"+1)]); yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(id($$n)) . $d; yield id(tt(2.5)) => id(tt(w())); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat([$a['k'], $o->np], $$n); try { echo 'e3'; foreach([1,2] as $i){ $x5 = dep(w()); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { try { $x8 = cat($$n, cat(w() . w(), [$u ?? 3, "5 a"+1])); yield $u; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x10 = w(); } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return tw(); yield w() => tt($a['k']); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $y5 = yield $o->np; } try { try { try { $x9 = tt(id([$u, $$n])); } finally { echo '[f8]';  } } finally { echo '[f7]'; try { return $$n; echo 'e12'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } $x13 = tt(2.5); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; $x14 = tt(2.5); } $x15 = $o->np; try { $x17 = dep(); try { $x19 = cat(tt(dep(dep())), id($d) . id($a['k'])); try { yield (string)$u; echo 'e22'; } finally { echo '[f20]';  } } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f18]';  } } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield $u ?? 3; $y4 = yield 'lit'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } foreach([1,2] as $i){ echo 'e6'; } } finally { echo '[f1]';  } yield $u; foreach([1,2] as $i){ return [[["5 a"+1, $o->np], cat(tt(2.5), $u)], [[tw(), $o->np], $o->np]]; } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (tw()) { $x3 = dep(tt(2.5)); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } if (w()) { $x5 = ["5 a"+1 . $u, cat(cat(tt(2.5), 'lit'), tt($o->np))]; } echo 'e6'; yield $u; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = id(id(id($u ?? 3))); foreach([1,2] as $i){ try { yield [tt($a['k']), [$o->np, id($u)]]; yield ti(1.5); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } } finally { echo '[f1]';  } echo 'e7'; yield $u ?? 3 => id(cat($$n, w())); yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ return ti(1.5); } foreach([1,2] as $i){ $y5 = yield $a['k'] . tw(); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return id((string)$u) . id(dep($d)); yield 0; }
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
