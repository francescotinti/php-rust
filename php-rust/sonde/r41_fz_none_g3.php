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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return 'lit'; yield [dep(), $d] => $u ?? 3; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { return dep(['lit', (string)$u]); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } return $u; $y8 = yield [tw(), (string)$u]; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $d; return dep(dep()); try { try { try { $x6 = 'lit'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $y7 = yield $u; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield w(); try { try { $y4 = yield (string)$u; $x5 = tw() . tt(2.5); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x6 = $u; } if ((string)$u . ti(1.5)) { $x8 = ti(1.5); } } finally { echo '[f2]';  } foreach([1,2] as $i){ if (dep()) { $y11 = yield tt(2.5); } } try { echo 'e13'; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($u); try { $x3 = $u; foreach([1,2] as $i){ if (id(tw()) . tt(2.5) . $a['k']) { $x6 = w(); } } } finally { echo '[f2]';  } yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $y2 = yield tw(); } try { try { yield id((string)$u); yield dep(); } finally { echo '[f4]';  } $x7 = dep() . [$u, id($u)]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return $o->np; yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n; $x2 = cat(id(id($u)), tt(tt(tw()))); echo 'e3'; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { echo 'e3'; return cat(tt(2.5), [dep(dep()), tw()]); } finally { echo '[f2]';  } } foreach([1,2] as $i){ yield [tt($u), tw()] => $d . tt(2.5); } $x7 = $d; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return $u ?? 3; echo 'e3'; yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $d; echo 'e2'; try { $x4 = [$o->np, tw()]; echo 'e5'; } finally { echo '[f3]'; if (w()) { yield $d; } } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if ($$n) { $y3 = yield dep(dep($u)); } $x4 = cat($a['k'], $o->np); if ([(string)$u, $o->np]) { $x6 = dep(id(dep($u))); } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return "5 a"+1; } return $u; try { try { try { $x7 = tw(); $y8 = yield dep(); } finally { echo '[f6]';  } } finally { echo '[f5]';  } } finally { echo '[f4]';  } try { try { $x11 = tt(2.5); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } try { $x13 = $d; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]'; yield $a['k'] . $u ?? 3 => w(); } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $u; yield "5 a"+1 => id(id($a['k'])); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x5 = "5 a"+1; } } finally { echo '[f1]'; if ($d) { try { yield dep(ti(1.5)); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; yield [$a['k'], "5 a"+1] . id($d) => [$o->np, [(string)$u, $u ?? 3]]; } finally { echo '[f7]'; $x10 = tt([w(), $u ?? 3] . "5 a"+1); } } } try { try { $x13 = $u ?? 3; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]'; $x14 = ti(1.5); } $x15 = "5 a"+1; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } $x16 = $u; try { try { yield $a['k']; } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f18]';  } } catch(ErrorException $e){ echo '[c17:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f17]'; yield id(cat("5 a"+1, "5 a"+1)) => tt(2.5); } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { return [(string)$u, id((string)$u . ti(1.5))]; } finally { echo '[f3]'; echo 'e5'; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } if (tt(2.5)) { echo 'e7'; } } finally { echo '[f1]';  } return cat(dep(), tt($a['k'] . 'lit')); echo 'e9'; yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $o->np; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); $x2 = $u; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield cat($a['k'], $$n) => [tt(tw()), w()]; yield [(string)$u, cat(ti(1.5), $u ?? 3) . tw()]; } finally { echo '[f1]';  } return tt(2.5); try { $x6 = id($u); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [id((string)$u), [$d, tw()] . "5 a"+1]; if (tw()) { return cat(dep(cat(w(), 'lit')), "5 a"+1); } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(cat($u ?? 3, tt(2.5)) . dep($u ?? 3), ["5 a"+1, w()] . (string)$u); try { if ($$n) { try { $x5 = $d; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield id($u . $o->np) . w(); } } return $a['k']; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id((string)$u); return w(); yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield id(dep()); $x2 = id((string)$u); yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt([tt("5 a"+1), 'lit']); try { return $$n; } finally { echo '[f2]';  } return $u; if ($a['k']) { foreach([1,2] as $i){ if ([ti(1.5), id($a['k'])]) { yield tt($o->np) . cat(tw(), w()); } } } yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u; try { $x3 = "5 a"+1; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x5 = cat(id(tt(2.5)), dep([w(), (string)$u])); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $y6 = yield id(tt(id($d))); } } finally { echo '[f2]';  } try { $x8 = "5 a"+1; } finally { echo '[f7]'; yield $a['k']; } $x10 = [$u, id(tt('lit'))]; yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep(id("5 a"+1)); try { try { try { $x5 = tt(2.5); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } finally { echo '[f3]';  } if (id(dep(tt(2.5)))) { try { $x8 = [cat([tw(), 'lit'], $u . $o->np), tt(2.5) . dep($u ?? 3)]; return $u . id($u ?? 3) . id(dep()); } finally { echo '[f7]';  } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x10 = "5 a"+1; } finally { echo '[f2]';  } try { $x12 = id(id($u ?? 3)) . $$n; try { echo 'e14'; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]'; try { $x16 = cat($a['k'], id('lit')); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; try { yield (string)$u; } finally { echo '[f17]';  } } finally { echo '[f11]';  } return tw(); yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield 'lit'; yield (string)$u => id($a['k']) . "5 a"+1; try { try { foreach([1,2] as $i){ yield id(id(['lit', $o->np])); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { $x8 = dep(w()); foreach([1,2] as $i){ return id((string)$u); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(w())) { return id($u); } try { yield dep($a['k']) . cat($u, (string)$u) => w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k'] => id(tt(ti(1.5))); echo 'e2'; yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(tt(2.5)); yield cat($o->np . ti(1.5) . dep($u ?? 3), (string)$u); return $d; foreach([1,2] as $i){ try { foreach([1,2] as $i){ yield id(id("5 a"+1)); } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(ti(1.5)); $y2 = yield $u; foreach([1,2] as $i){ try { try { echo 'e6'; } finally { echo '[f5]';  } try { yield $d; return cat(dep(), id(cat($o->np, $u))); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield $o->np . (string)$u => ti(1.5); } } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield tt('lit') => tt(cat("5 a"+1, $$n)); } finally { echo '[f1]';  } try { $y4 = yield dep(cat($u ?? 3, id($u))); try { try { yield ti(1.5); yield dep(ti(1.5)); } finally { echo '[f6]';  } $x9 = ti(1.5); } finally { echo '[f5]';  } } finally { echo '[f3]';  } try { try { $y12 = yield tt(tt(2.5)); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } $x13 = $o->np; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { yield $a['k'] => w(); if ($d) { $x5 = cat($o->np, $u ?? 3); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { $y3 = yield $u; try { return [[$u ?? 3, id(tw())], id($o->np)]; return dep(); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tw()) { try { if ($u ?? 3) { $x4 = tt([tt(2.5), w()]); } } finally { echo '[f2]';  } } echo 'e5'; try { try { try { $x9 = tt(2.5); } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; yield dep(); } } finally { echo '[f6]';  } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u; echo 'e2'; return dep([ti(1.5) . tt(2.5), $u ?? 3]); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ('lit') { $x3 = $u; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return tt(2.5); yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($o->np) { if (dep($d)) { yield ti(1.5) => cat($d, $o->np); } } $x4 = (string)$u; return $u ?? 3 . [id($$n), cat((string)$u, tt(2.5))]; yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; try { echo 'e3'; $x4 = (string)$u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { echo 'e6'; try { try { echo 'e9'; $x10 = $u . dep("5 a"+1) . cat(dep(), $d); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]'; $x11 = dep(); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x12 = $o->np; } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x16 = cat($u, tt($u)); $x17 = tw(); } finally { echo '[f15]';  } $y18 = yield [cat(id(w()), tw()), (string)$u]; } finally { echo '[f14]'; echo 'e19'; } } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; $x20 = dep() . $$n; } finally { echo '[f13]';  } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(ti(1.5)) . tt($a['k']) . "5 a"+1; try { try { try { $x5 = $$n; } finally { echo '[f4]';  } } finally { echo '[f3]';  } } finally { echo '[f2]'; yield [dep((string)$u . (string)$u), [$d, cat(tt(2.5), 'lit')]]; } try { foreach([1,2] as $i){ try { $x10 = tw(); echo 'e11'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } try { try { echo 'e14'; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } $x15 = $d; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); $x2 = id("5 a"+1); yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield ti(1.5); yield tw(); yield 0; }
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
