<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l); }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function tg($l,$f){ t($l, function() use($f){ $g=$f(); $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=['R',$g->getReturn()]; } catch(\Throwable $e){ $out[]=['X',get_class($e),substr($e->getMessage(),0,30),$e->getLine(),$e->getTrace()[0]['function']??'-']; } return $out; }); }
function w(){ return "5 apples"+1; }
function id($x){ return $x; }

function ti(int $x){ return $x; }
function tt(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
#[\Deprecated("old")] function dep($x=1){ return $x; }
function cat($a,$b){ return json_encode([$a,$b]); }
function tw(){ try { return "7 z"+1; } catch(LogicException $e){ return 0; } }
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $a['k']; try { try { $x4 = $o->np; return [id($a['k'] . $u), tw()]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { yield "5 a"+1; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } echo 'e8'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { return id(cat('lit', dep($$n))); $y11 = yield cat(id("5 a"+1 . 'lit'), $o->np); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } $x12 = 'lit'; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield $u; return (string)$u; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield "5 a"+1; yield $u; try { yield tw() => tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(cat($o->np, [(string)$u, ti(1.5)])); $y2 = yield [$o->np, tt(tt(2.5) . $u)]; echo 'e3'; yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ return dep(dep(w() . "5 a"+1)); } yield $u; } finally { echo '[f1]';  } try { $x6 = dep(['lit', $u ?? 3] . (string)$u); $x7 = 'lit'; } finally { echo '[f5]'; $x8 = dep(); } $x9 = id(cat(tw(), cat((string)$u, $a['k']))); yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; foreach([1,2] as $i){ if ($$n) { $x4 = $u; } } yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = id('lit'); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return $$n; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } try { try { $x9 = $u ?? 3; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } try { $x11 = "5 a"+1; $x12 = $u ?? 3; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x16 = [tt($a['k']) . (string)$u, 'lit']; } finally { echo '[f15]';  } } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; return $o->np; } } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } try { $x19 = id(ti(1.5)); $x20 = tt($u ?? 3); } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']';  } try { try { return cat($$n, $$n . cat(dep(), tw())); $y24 = yield ti(1.5); } finally { echo '[f22]';  } echo 'e25'; } catch(ErrorException $e){ echo '[c21:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f21]';  } yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $u ?? 3; echo 'e2'; return tt(cat(cat("5 a"+1, "5 a"+1), $$n . 'lit')); try { $x5 = [cat(dep($u), $$n), w()]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id([tt($u), [$$n, $a['k']]]); if ((string)$u) { $x3 = [[tt("5 a"+1), tt(2.5) . $o->np], $d]; } return $d; try { return tt(tw()); yield $a['k'] => id(id($a['k'])); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [tt(cat($u ?? 3, $u ?? 3)), id((string)$u . tt(2.5))]; $x2 = $d; return dep(); yield $o->np => cat(cat(ti(1.5), dep()), tw() . 'lit'); yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e4'; } finally { echo '[f2]';  } } return "5 a"+1; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id(tt((string)$u)) . (string)$u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { try { try { $x6 = 'lit'; yield id(ti(1.5)) => id("5 a"+1 . 'lit'); } finally { echo '[f5]';  } if ($d) { $x9 = $o->np; } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } $x10 = $u . id($a['k']); yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(cat(id(tt(2.5)), (string)$u)); echo 'e2'; return $d; try { return tt($$n); try { echo 'e7'; } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; foreach([1,2] as $i){ try { if ($u) { echo 'e5'; } } finally { echo '[f3]'; yield (string)$u => $u; } } try { $x8 = "5 a"+1; return $u; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } return cat(["5 a"+1, $a['k']], id(dep((string)$u))); yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tt($a['k'])) { foreach([1,2] as $i){ return $o->np; } } return $a['k']; $x5 = id(id(dep(ti(1.5)))); if ([$u ?? 3, [(string)$u, $u ?? 3]]) { try { yield tt(id($$n)) . [$$n, ti(1.5)]; foreach([1,2] as $i){ $y10 = yield tt($u); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; if (ti(1.5)) { $x12 = [dep() . cat((string)$u, (string)$u), [[$$n, tt(2.5)], tt($u)]]; } } finally { echo '[f7]'; echo 'e13'; } } yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); return dep($a['k']); yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(ti(1.5)); echo 'e2'; yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $$n; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $y4 = yield [$u, tt(2.5)]; } finally { echo '[f2]';  } foreach([1,2] as $i){ yield id(tw()) => cat($u, (string)$u); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; if ([tt($u), $u]) { try { return tt(tw()); $x10 = tt(2.5); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f1]';  } try { $x12 = dep(); echo 'e13'; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield id(cat('lit', 'lit')) . dep((string)$u . $d); if ($a['k']) { foreach([1,2] as $i){ return tt(ti(1.5)); } } yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(tt(2.5)) . $$n; if (dep()) { return id([tt(w()), $a['k']]); } return $a['k']; $x5 = $u; yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; return tt(2.5); yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [dep($u) . "5 a"+1, $d]; return [$u, id($d) . cat(dep(), 'lit')]; yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return dep(); echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } if ($d) { try { if (dep()) { yield [$$n, (string)$u]; } return id(dep($a['k'])) . 'lit'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]'; yield $$n; } } $x10 = cat(w(), w() . id($a['k'])); yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tt(2.5)) { try { $x3 = ti(1.5); $x4 = cat(cat(id('lit'), $$n . $o->np), tt(2.5)); } finally { echo '[f2]';  } } yield $u ?? 3 => tw(); try { try { return tt("5 a"+1) . id($u ?? 3); } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; return $d; } finally { echo '[f6]';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = id((string)$u); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { yield dep(tt([$d, "5 a"+1])); echo 'e7'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } try { echo 'e9'; echo 'e10'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { return cat(cat(w(), tt(2.5)), $u); try { $x14 = id($u ?? 3); $x15 = cat(cat('lit', [$d, $$n]), cat(tt($$n), dep())); } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } } yield "5 a"+1 => $a['k']; return id((string)$u . dep()) . tt([$u, tt(2.5)]); yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } finally { echo '[f1]';  } try { if (tt($a['k'])) { yield $u => ti(1.5) . tw(); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); return $a['k']; echo 'e3'; $x4 = $$n; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = tt(cat($d, cat(tw(), ti(1.5)))); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } yield [$o->np, $u]; return $$n . tt([$d, w()]); $y5 = yield cat([id(ti(1.5)), $u . ti(1.5)], $u); yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return dep(); } finally { echo '[f2]'; try { $x5 = id($o->np . $$n); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return dep(); } } echo 'e7'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return id(tw()); $y9 = yield id('lit' . id(w())); $x10 = [id(tt(ti(1.5))), cat($u, $a['k'])]; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = (string)$u; } finally { echo '[f1]'; $x3 = tt(2.5); } $x4 = cat(tw(), tw()); yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { foreach([1,2] as $i){ yield $u ?? 3 => $u ?? 3; } return "5 a"+1; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $x7 = cat(tw(), $u); yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield 'lit'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $y3 = yield $u; } finally { echo '[f1]';  } $x4 = tt($d); yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [[$u . $u ?? 3, tw()], $o->np]; try { try { $x5 = cat($o->np, tw()); $x6 = (string)$u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return (string)$u; yield "5 a"+1; try { try { try { yield tw(); echo 'e13'; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield cat(id($u ?? 3), $d); return tt(dep(dep())); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; yield tt(2.5); try { yield cat($d . $u, $u ?? 3) . tt(w()); try { return ti(1.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x7 = "5 a"+1; } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep() . tt(2.5); yield id('lit'); yield dep($u ?? 3) => ti(1.5); yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $u . $u ?? 3; return $d; try { yield dep($u); try { $x6 = cat([$u ?? 3, $$n], $d); foreach([1,2] as $i){ yield w(); } } finally { echo '[f5]'; yield w(); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { $x11 = dep($d); } finally { echo '[f10]'; try { yield $d; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id(id([$d, $u])); try { echo 'e4'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; return $$n; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { return tt(2.5); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tw() => $u; echo 'e2'; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(tt(id($u ?? 3))); if ("5 a"+1) { $y3 = yield $u; } yield 0; }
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
