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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield "5 a"+1; try { try { echo 'e4'; yield id([$a['k'], tw() . $u]); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } finally { echo '[f2]';  } yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tw()) { $y2 = yield dep(); } try { try { try { yield tw() => (string)$u; $x7 = id((string)$u); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } $x8 = $u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $x9 = ti(1.5); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x10 = tt(2.5); } finally { echo '[f3]'; yield [[$u, "5 a"+1], cat(cat($a['k'], $o->np), tt(2.5))]; } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { echo 'e4'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { yield $$n => [w() . 'lit', (string)$u]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { $x8 = $d; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } finally { echo '[f5]';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = $o->np; } return ti(1.5); yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5) . cat($a['k'], dep($o->np)); return $u; yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5); try { return $u; try { try { $x6 = $$n; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } return $d; } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x11 = id(w()); } finally { echo '[f10]';  } return $$n; } finally { echo '[f9]'; $y13 = yield dep(); } $y14 = yield tw(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; return (string)$u . $$n; yield $u ?? 3; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield ti(1.5); $x2 = (string)$u; yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $d; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x5 = $u; return $d; } finally { echo '[f4]'; echo 'e7'; } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x8 = tw(); yield tw(); yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (dep($u ?? 3)) { try { $x4 = cat(w(), $u); $x5 = id($d . 'lit'); } finally { echo '[f3]';  } } try { try { yield $u ?? 3 . w(); yield tw(); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; yield id($d); } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; yield w() . w() . $u => tw(); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x12 = ["5 a"+1, tw()]; if (id([$u, $o->np])) { try { try { yield tt(w() . $o->np . tt(2.5)); echo 'e17'; } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f14]';  } } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep((string)$u) => id($u ?? 3); echo 'e2'; try { if (tt($u)) { try { $x6 = [dep(id($o->np)), ['lit', dep($a['k'])]]; $x7 = id($$n . id($$n)); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } $x8 = tt(tt(id(tw()))); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; return dep(id($u) . tt(2.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } return tt($d); yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id($u . $o->np)) { echo 'e2'; } yield [$d, $$n] . dep("5 a"+1) . cat((string)$u . ti(1.5), (string)$u . tw()); yield ti(1.5) => dep(tt("5 a"+1)); yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ $y3 = yield "5 a"+1; } return id(tt(2.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { yield cat($u, 'lit' . [w(), $d]); foreach([1,2] as $i){ try { echo 'e9'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; $x10 = (string)$u; } finally { echo '[f8]';  } } } finally { echo '[f5]';  } yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $y4 = yield $u ?? 3; yield id(w()) . $u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } if (ti(1.5)) { $y7 = yield "5 a"+1; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x8 = id((string)$u . dep()) . "5 a"+1; try { try { yield id((string)$u); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } try { return $$n; foreach([1,2] as $i){ $x15 = "5 a"+1; } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } } finally { echo '[f9]'; yield $a['k']; } yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { if ($$n) { yield [tw(), id(cat('lit', tw()))]; } yield [tt(2.5), id($u)] => cat($d, "5 a"+1 . "5 a"+1); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x7 = tt(tt(2.5)); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } foreach([1,2] as $i){ if ([w(), tt($o->np)]) { return "5 a"+1; } } return tt(2.5); foreach([1,2] as $i){ try { try { $x15 = $$n; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; $x16 = dep((string)$u); } } finally { echo '[f13]';  } } yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return ti(1.5); } finally { echo '[f1]';  } foreach([1,2] as $i){ try { echo 'e5'; echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } return tt($u); yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; foreach([1,2] as $i){ try { echo 'e4'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } try { return id([$u, tt(tt(2.5))]); } finally { echo '[f5]';  } yield $d => [id($u), w()]; yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return 'lit' . "5 a"+1; } $x3 = tw() . cat($u, 'lit'); if ((string)$u) { return ti(1.5); } try { return dep(); foreach([1,2] as $i){ echo 'e9'; } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [dep(tw()), tt($a['k'])]; $x2 = 'lit'; try { return tt(cat(id(ti(1.5)), $u)); if (tt(tw() . $d)) { try { $x7 = id((string)$u); $x8 = dep($o->np . w()); } finally { echo '[f6]'; $y9 = yield cat(id(id(ti(1.5))), tw()); } } } finally { echo '[f3]';  } yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat([tw(), $u ?? 3], tt(2.5))) { try { return dep(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } $x4 = id([(string)$u, $u]); yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield (string)$u; $x2 = tt(2.5); yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep((string)$u); if (id('lit')) { return id(tt(ti(1.5))); } if (tw() . tt(2.5) . id('lit')) { return dep($u) . id($d); } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { yield tt(cat(id(dep()), tt($u))); $x5 = (string)$u; } finally { echo '[f3]';  } try { yield id([tt((string)$u), $u]); $x8 = tt([ti(1.5), "5 a"+1] . $d . w()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]'; $x9 = ti(1.5); } } finally { echo '[f1]';  } $x10 = [tt(2.5), (string)$u]; yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; $x2 = id(tt(dep($u))); $x3 = cat($u ?? 3, id($d . $a['k'])); yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; return $u; $x3 = $u; yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { try { $x5 = (string)$u; $x6 = [$d, cat($a['k'], [$u ?? 3, ti(1.5)])]; } finally { echo '[f4]';  } try { yield "5 a"+1; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { yield dep() => [dep(), [$u ?? 3, $$n]]; return $a['k']; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } return tw(); try { echo 'e14'; echo 'e15'; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $a['k']; return id([[tt(2.5), dep()], 'lit']); return ti(1.5); if ($a['k']) { $x5 = $u ?? 3; } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); return $u ?? 3; return id("5 a"+1); yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if ((string)$u) { try { $x4 = ti(1.5) . id((string)$u); try { $x6 = $d; } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x7 = $u ?? 3; } finally { echo '[f3]';  } } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $y3 = yield tt(id(dep($u ?? 3))); yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return 'lit'; } finally { echo '[f1]';  } echo 'e3'; $y4 = yield ti(1.5); yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ if ($$n) { if (dep((string)$u)) { yield $u . [tw(), $a['k']] => dep($u); } } } yield ti(1.5); yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield [ti(1.5) . $a['k'] . id($d), id(tw())]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x3 = id($u); foreach([1,2] as $i){ echo 'e5'; } yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$u, id($a['k'])] . cat(cat("5 a"+1, $u), [$u ?? 3, ti(1.5)]); try { return id(ti(1.5)); } finally { echo '[f2]';  } yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; $x3 = $u ?? 3 . $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { echo 'e6'; yield tw() => cat([$o->np, w()], cat(dep(), dep())); } finally { echo '[f5]';  } $x8 = dep($$n); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } yield $u; yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield tt(2.5); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e4'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e5'; yield tt($d) => (string)$u; $y7 = yield "5 a"+1; yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; $x3 = cat(w(), [tw(), dep() . $o->np]); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { yield (string)$u => dep(tw()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { try { $x8 = w(); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f6]';  } try { return id((string)$u); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; return $$n; } finally { echo '[f9]';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield id(cat(tw(), $d)) => (string)$u; $x3 = [dep($u ?? 3), dep()]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $x4 = [(string)$u, $a['k'] . ['lit', $$n]]; } try { foreach([1,2] as $i){ $y7 = yield dep(); } if (cat(tw(), tw())) { foreach([1,2] as $i){ yield $d; } } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } $x11 = (string)$u; echo 'e12'; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep(); if ([dep(), tt(2.5)]) { $x3 = tw(); } yield 0; }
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
