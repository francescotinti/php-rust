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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; try { try { try { $x5 = tt([$o->np, $u]); } finally { echo '[f4]';  } $y6 = yield dep(tt(id(ti(1.5)))); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo 'e7'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x8 = (string)$u; } echo 'e9'; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { try { yield id([[$u, $o->np], $a['k']]); yield $$n; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]'; yield tt(2.5) => id($u); } if ('lit') { yield $$n => ti(1.5); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; return dep(tt($d . $o->np)); } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; yield tt(id($o->np)) => cat(id(dep()), tw()); if (w() . cat("5 a"+1, $u ?? 3)) { $y4 = yield id(dep() . $u . id(w())); } $x5 = $u; yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5); try { if ($u) { foreach([1,2] as $i){ yield $d => tt(tt(dep())); } } $x6 = dep($a['k']); } finally { echo '[f2]'; yield tw() => id([tt(2.5), w()]); } try { return $$n; try { $x11 = "5 a"+1; } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } try { $x13 = [dep(), tt(tt($u))]; $y14 = yield dep(tw()); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { yield id(w()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; $y5 = yield $$n; } } $x6 = [id([$$n, $o->np]), tt(2.5)]; yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(2.5); try { $x3 = w(); return "5 a"+1; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return w(); yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id(tt(cat($$n, $u ?? 3))); $x2 = id([$a['k'], $u]) . ["5 a"+1, $u]; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { $x3 = $u; } finally { echo '[f2]';  } yield cat($o->np . $a['k'], cat('lit', $u)) => $d; yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat($u ?? 3, $$n . cat((string)$u, ti(1.5))); try { try { return 'lit'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $x5 = w(); echo 'e6'; yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(2.5) => $u; try { return tt(2.5); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tw(); return tw(); return tw(); foreach([1,2] as $i){ if (tw()) { return dep(); } } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $y4 = yield $d . cat($o->np, $o->np); $x5 = tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { if (cat(tt("5 a"+1), cat($u ?? 3, tt(2.5)))) { $x8 = 'lit'; } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { foreach([1,2] as $i){ $x11 = [dep(), ti(1.5)]; } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } try { try { $y14 = yield dep(); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; return dep("5 a"+1); } finally { echo '[f13]';  } try { yield id(cat(dep(), $a['k'])) => $d; } finally { echo '[f16]';  } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = tt($$n); } return cat([tw(), tw()], ti(1.5)) . tt(2.5); yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [[$u ?? 3, w()] . $u . $u ?? 3, $u]; $x3 = tw(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; return $o->np; } try { try { $x7 = id(id($a['k'])); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } try { try { yield dep((string)$u); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x11 = ti(1.5); } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } finally { echo '[f5]';  } echo 'e12'; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u . ti(1.5); $x2 = $u; return id(w()) . $$n; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id("5 a"+1 . $u ?? 3) . tt(cat(ti(1.5), 'lit')); yield tt((string)$u) => "5 a"+1; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; try { try { try { $x5 = cat(id(tt(2.5)) . $u, id([$o->np, tw()])); echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } try { $x8 = dep(id(id($o->np))); $x9 = $u ?? 3; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x10 = dep(id(w())); } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; return dep(id($a['k'])); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; try { $x13 = id('lit'); echo 'e14'; } finally { echo '[f12]'; try { yield id($u ?? 3); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } } } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(['lit', w()]); $x2 = (string)$u; try { if (cat($u, tt(2.5) . $$n)) { $x5 = $a['k']; } if (ti(1.5) . 'lit' . cat(dep(), $u)) { foreach([1,2] as $i){ $x8 = dep($u); } } } finally { echo '[f3]';  } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep() => w(); yield $u ?? 3; try { if (dep($a['k'])) { yield [$u, $u ?? 3 . $o->np . id($a['k'])]; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo 'e6'; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; return 'lit'; return dep('lit') . $u; yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5) . id($u ?? 3) . $u; foreach([1,2] as $i){ try { try { $y5 = yield $u; yield cat(cat(tt(2.5), [$u ?? 3, (string)$u]), $a['k'] . dep()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } $x7 = $$n; yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $u => id(tt(2.5)); foreach([1,2] as $i){ $y3 = yield id(['lit', $o->np] . $d); } return cat(tt(2.5), dep(w())); try { $y6 = yield [$o->np, (string)$u]; return tt($u . tw() . ['lit', tw()]); } finally { echo '[f5]';  } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield $o->np => id(tw()); try { try { echo 'e5'; return tt($o->np); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } finally { echo '[f1]';  } $y7 = yield $u; return dep(tt(w())); yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $o->np; yield id(cat(dep('lit'), $o->np)); yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield [w(), dep((string)$u)]; try { $x4 = cat(id($u) . $u ?? 3, ti(1.5)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]'; if ($u . cat($a['k'], w())) { try { $x7 = 'lit'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } } try { echo 'e9'; return dep($u); } finally { echo '[f8]';  } return [[id($u), $a['k']], $$n . [$u ?? 3, tw()]]; try { try { try { $x15 = $o->np; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; $x16 = (string)$u; } } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat("5 a"+1, $a['k']) . $$n => cat([$u, tt(2.5)], $$n); try { yield $a['k']; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = [ti(1.5), [tt(2.5), cat($o->np, w())]]; } echo 'e3'; yield "5 a"+1; return $a['k']; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $a['k']; yield [dep(), $u]; $y3 = yield 'lit'; yield "5 a"+1; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = dep($u ?? 3); } try { $y4 = yield dep(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield [$u ?? 3, $d . w()] => $d; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield tt(dep(tt($a['k']))); try { try { $x4 = cat($$n, id(id($u ?? 3))); echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x7 = dep(); } } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x8 = $u; } $x9 = $u; try { yield $$n; return [tt("5 a"+1), [$o->np, [$o->np, (string)$u]]]; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; echo 'e13'; } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id(tt(2.5)); echo 'e2'; $x3 = w(); try { $x5 = [$a['k'], $u]; return "5 a"+1 . [id(dep()), (string)$u . dep()]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { try { $x9 = id((string)$u) . [dep(), $d] . id(ti(1.5)); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { echo 'e3'; try { return ti(1.5); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } return id(id($$n)); foreach([1,2] as $i){ try { try { $x10 = dep(); return id(id($u)); } finally { echo '[f9]';  } yield $u => dep(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } if ($o->np) { if ("5 a"+1) { return [$o->np, ti(1.5)] . [cat("5 a"+1, 'lit'), $a['k']]; } } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $d . tt($a['k'] . $d); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e3'; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id(cat($a['k'], id($u))); yield (string)$u => $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ foreach([1,2] as $i){ $x6 = id([ti(1.5), $o->np]) . tt($o->np); } } } finally { echo '[f1]';  } $y7 = yield id($u ?? 3); $x8 = $$n; $x9 = id([tt(tw()), $u]); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id(id($o->np)) => tt(dep($u)); return dep([$$n, dep() . dep()]); yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id($a['k']) => (string)$u; $x2 = tt($o->np); yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { try { $x5 = ti(1.5); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } if ($a['k']) { $y7 = yield [id(cat(ti(1.5), dep())), 'lit']; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $y8 = yield cat("5 a"+1, cat(cat((string)$u, 'lit'), 'lit' . $u)); } finally { echo '[f2]';  } foreach([1,2] as $i){ return cat("5 a"+1, tw() . tw() . [$o->np, $u]); } $x11 = $d . tw(); yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id('lit'); foreach([1,2] as $i){ try { try { $y5 = yield $u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } try { $y7 = yield ti(1.5); yield $u ?? 3 => dep(cat(w(), w())); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; $x9 = (string)$u . dep(); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield cat("5 a"+1, $a['k']) . id($a['k']) => [[tw(), tw()], tt(2.5)]; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat($u, $u ?? 3 . (string)$u); return $$n; try { try { if (id($$n)) { return "5 a"+1; } yield w(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } echo 'e8'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e9'; } yield 0; }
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
