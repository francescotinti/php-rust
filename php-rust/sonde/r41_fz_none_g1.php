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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield 'lit'; try { if ([dep("5 a"+1), $d]) { try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield tt('lit') => id(dep(dep())); } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { yield tt(2.5) . 'lit'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } try { $y10 = yield $o->np; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } $x11 = id(tt(2.5)); yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n . $d; return [$u ?? 3, tt(2.5)]; echo 'e3'; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n => ti(1.5); try { yield [cat(tt($u), $o->np), id($a['k']) . $u]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x4 = $d; } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat($$n, id(id("5 a"+1))); return dep(tw()); $x3 = dep([tt(tt(2.5)), $$n . ti(1.5)]); yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { yield [["5 a"+1, tt(2.5)], tt(2.5)] => w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $x5 = $$n; yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; $y2 = yield [id($u . tt(2.5)), $a['k']]; $x3 = id(tt($d)); yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id(tw() . $u); return $o->np; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } echo 'e6'; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (w()) { echo 'e2'; } return dep(); yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(ti(1.5), dep()); try { return id(tt($u)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x4 = dep($u); yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [cat(dep(), $u), dep((string)$u) . ti(1.5) . $u ?? 3]; $x3 = "5 a"+1; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ return 'lit'; } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { $x4 = "5 a"+1; $x5 = id((string)$u . dep() . (string)$u); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield $o->np; } } finally { echo '[f2]'; $x7 = $u ?? 3; } } try { try { $y10 = yield dep(["5 a"+1, ti(1.5)]); } finally { echo '[f9]';  } try { try { $x13 = tw(); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } return cat('lit' . cat($u, dep()), id($a['k'])); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } $x15 = id('lit'); yield $d => $o->np; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = [dep(), ti(1.5)]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]'; $x5 = $u ?? 3; } try { echo 'e7'; echo 'e8'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x9 = dep(); } try { return "5 a"+1; echo 'e12'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; yield [cat($o->np, $d), $u] => $o->np . ti(1.5); } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo 'e14'; } return $$n; yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [tt(2.5), cat($u ?? 3, cat((string)$u, $u))]; echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x4 = "5 a"+1; try { if (id(id($$n))) { return id(id(w()) . w()); } } finally { echo '[f5]';  } return tt(id('lit')); yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = "5 a"+1; return dep(tt(w())); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { return id(w()); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $x7 = 'lit'; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat(cat(id($u), cat(tw(), tw())), dep($u ?? 3)); try { foreach([1,2] as $i){ try { yield cat(dep(), [$d, tw()]) => id(tw() . $u); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return $u; } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = "5 a"+1; try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x4 = tt(tt($$n . $u)); } return $u; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { try { yield $a['k']; } finally { echo '[f3]';  } foreach([1,2] as $i){ try { $x7 = $u; yield $u . ti(1.5); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } return $u; try { echo 'e11'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $y3 = yield tt(tt("5 a"+1)); try { $x5 = $d; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; if (dep()) { echo 'e7'; } } finally { echo '[f2]';  } yield id(dep(tt((string)$u))); } finally { echo '[f1]'; $x9 = $u ?? 3; } try { try { $x12 = tt(w()); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e4'; yield id(dep("5 a"+1 . $u)); } finally { echo '[f3]';  } try { try { try { yield "5 a"+1 => $o->np; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; foreach([1,2] as $i){ if ($u) { return $u; } } yield dep(tt(2.5)); yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $y2 = yield $u; $x3 = dep(tt(2.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { yield $a['k'] => $u . tt((string)$u); if (tt(dep($$n))) { try { $x8 = $d; $x9 = cat([$u ?? 3, id('lit')], $$n); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return cat([[ti(1.5), $a['k']], $u ?? 3], [$$n, "5 a"+1] . 'lit'); } } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; try { return $o->np; return cat(cat([(string)$u, $$n], (string)$u), $$n); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; try { echo 'e15'; $x16 = w(); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } } } $y17 = yield id($o->np); yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat($d, $u)) { foreach([1,2] as $i){ echo 'e3'; } } $y4 = yield tt(dep(id((string)$u))); echo 'e5'; yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id(id($$n)) => cat($u, $o->np); if (dep(cat(dep(), $u))) { $x3 = (string)$u; } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return cat($a['k'], id($a['k'])); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } echo 'e4'; yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $$n; yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(tt(2.5)) => id(dep() . w()); echo 'e2'; return $$n; try { $x5 = tt(dep()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $$n; foreach([1,2] as $i){ try { yield id(id($a['k'])); } finally { echo '[f4]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } finally { echo '[f1]';  } yield id(dep()) . dep($o->np) => $$n; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = ti(1.5); } if (id($$n)) { $x4 = "5 a"+1; } try { $x6 = id($o->np); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; yield $u => $o->np; } try { $x9 = tt($u) . id($u . ti(1.5)); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w() . $u ?? 3; $y2 = yield cat(id(ti(1.5)), tt(2.5)); yield [[dep() . ti(1.5), 'lit' . $u], $$n]; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ("5 a"+1) { yield id($d); } echo 'e3'; yield (string)$u; yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat('lit', dep($u)); $x2 = $u; if (w()) { foreach([1,2] as $i){ echo 'e5'; } } try { try { try { yield $u ?? 3; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f7]';  } } finally { echo '[f6]'; echo 'e10'; } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k']; $x2 = cat(tt(id(w())), ti(1.5)); try { yield [id("5 a"+1) . tt('lit'), cat($u, $u ?? 3)]; } finally { echo '[f3]';  } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [tw(), $a['k']]; try { echo 'e3'; yield tw() => id(id($d)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return tt(2.5); yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return dep() . $a['k']; } foreach([1,2] as $i){ $y4 = yield $u ?? 3; } yield cat($o->np, dep(id('lit'))); echo 'e6'; yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat(tt($d), cat(tw(), dep())); if ("5 a"+1) { return $u; } $x4 = tt(2.5); yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (id($u)) { try { echo 'e4'; echo 'e5'; } finally { echo '[f3]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } if ($a['k']) { try { try { $x9 = $u; $x10 = $d; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } try { $x12 = tt(2.5); $x13 = dep($$n . [ti(1.5), $$n]); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; return dep(); } finally { echo '[f11]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } foreach([1,2] as $i){ $x16 = $u ?? 3; } try { yield 'lit'; } finally { echo '[f17]';  } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; foreach([1,2] as $i){ try { if (cat($d, id($u))) { $x5 = id(cat(tt(2.5), $u) . w() . ti(1.5)); } } finally { echo '[f3]';  } } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; return $d; echo 'e3'; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u . id($a['k'] . dep()); return [cat($a['k'], [$o->np, $o->np]), tw() . $a['k'] . $u ?? 3]; try { return $u ?? 3; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { yield $a['k']; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } try { return w(); if (id(w())) { echo 'e10'; } } finally { echo '[f7]';  } yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt('lit'); $y2 = yield $d; yield 0; }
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
