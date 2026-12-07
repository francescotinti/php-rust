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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n . dep(dep() . $u); echo 'e2'; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [id($$n) . 'lit' . $o->np, [id($o->np), [$u, tw()]]]; try { try { try { $x5 = $u; $x6 = ti(1.5); } finally { echo '[f4]';  } echo 'e7'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { yield $a['k']; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; $x10 = tw() . $$n; } finally { echo '[f8]';  } } finally { echo '[f3]';  } return w(); } finally { echo '[f2]'; yield tw() => $u ?? 3; } $x13 = id("5 a"+1); foreach([1,2] as $i){ echo 'e15'; } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } try { $x4 = tt($u ?? 3); yield [id($u), tt($d)] . 'lit' . tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield dep(); try { return id([dep(), dep() . $u ?? 3]); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x4 = (string)$u; yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return w(); try { echo 'e3'; return $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x6 = ti(1.5); $x7 = tt($o->np); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { yield tt(w()); $x10 = tt(dep(w())); } finally { echo '[f8]';  } } } $x11 = "5 a"+1; yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; try { echo 'e3'; try { return "5 a"+1; $x6 = id($o->np); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield id($$n); } finally { echo '[f2]';  } $x8 = $u; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep((string)$u); yield $d => $a['k']; $x3 = cat((string)$u, cat((string)$u, id($o->np))); try { echo 'e5'; try { try { yield $u; $x9 = id([ti(1.5), 'lit'] . dep()); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; yield tw(); } finally { echo '[f7]';  } yield id(dep() . tw()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep($u); echo 'e2'; try { return [$u ?? 3, 'lit']; return $u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if (cat(cat($a['k'], $$n), $o->np . dep())) { foreach([1,2] as $i){ return (string)$u; } } } finally { echo '[f3]';  } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep(id(dep(w()))); return tt($u); if ('lit') { $x4 = $u . [cat($u, 'lit'), (string)$u]; } $y5 = yield dep('lit'); yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield id(dep((string)$u)) => id(cat($u, $u)); return $a['k']; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield $u; } finally { echo '[f1]';  } $x5 = tw(); yield dep(cat(cat($a['k'], $u), $$n)); yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { echo 'e3'; $x4 = tt(2.5); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } echo 'e5'; foreach([1,2] as $i){ foreach([1,2] as $i){ yield ti(1.5); } } echo 'e9'; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat($o->np . ti(1.5), $u ?? 3); yield dep() => cat($u ?? 3, tt(dep())); try { try { try { $x6 = ti(1.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x7 = $o->np; } return ti(1.5); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [dep(id(w())), $a['k']]; try { $x3 = $$n . cat(w(), w()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { if (id($a['k'])) { if ((string)$u) { yield (string)$u; } } } finally { echo '[f4]';  } try { return dep(cat($o->np . $d, $a['k'])); return "5 a"+1; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $d; return dep() . dep(cat($$n, $d)); try { $y4 = yield dep(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield ti(1.5); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield dep($$n) => [dep((string)$u), tt(2.5)]; } } finally { echo '[f1]';  } return $o->np; return cat(cat(cat($$n, $o->np), id('lit')), tw()); $x7 = [id(tt(2.5) . w()), dep()]; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($u); $x2 = $o->np; yield $o->np => id('lit'); yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { try { $y5 = yield tt(dep($$n)); return $u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = $o->np . $d; } finally { echo '[f4]';  } $y8 = yield tt($d); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { try { $x11 = [dep(), ti(1.5)] . [$a['k'], tt($u ?? 3)]; if ($d . [$u, $d]) { $x13 = tt(2.5) . $u; } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } try { yield dep((string)$u . tw()) => $u; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f14]';  } } finally { echo '[f9]';  } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } yield tt($o->np . id("5 a"+1)); foreach([1,2] as $i){ if (w()) { if (id(w() . ti(1.5))) { echo 'e7'; } } } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; $x2 = id(tt("5 a"+1)); $x3 = tt(2.5); try { try { try { $x7 = $$n; } finally { echo '[f6]';  } $y8 = yield id(tt('lit')); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } return $u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return [[$u ?? 3, w()] . ti(1.5), (string)$u]; } finally { echo '[f4]';  } yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return w() . dep($o->np); return $u . w(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return $u; } finally { echo '[f2]';  } } finally { echo '[f1]';  } $y6 = yield $a['k']; yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield $u; return $u; return cat(cat(tt($$n), (string)$u . tw()), ["5 a"+1, [$u, $u ?? 3]]); yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $y2 = yield w(); try { $x4 = id(id($u)); $y5 = yield $o->np; } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { if ($d) { yield $o->np; } if ([w() . "5 a"+1, "5 a"+1 . (string)$u]) { $y11 = yield "5 a"+1 . $$n; } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f6]';  } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (w()) { if ($$n . tw()) { yield cat(id(cat($d, dep())), tt((string)$u)); } } try { if (id([w(), 'lit'])) { if ($$n) { $x7 = "5 a"+1; } } echo 'e8'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $u ?? 3; } finally { echo '[f1]';  } try { $y4 = yield $u; try { echo 'e6'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } finally { echo '[f3]';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tw(); try { echo 'e3'; echo 'e4'; } finally { echo '[f2]';  } echo 'e5'; yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep(tt(2.5)); try { $y3 = yield dep(id($d)); $x4 = dep(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { try { $x7 = id(dep()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } $y8 = yield id($o->np); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; return $u ?? 3 . cat([$u, (string)$u], id($u)); } } finally { echo '[f2]';  } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return w(); try { $x3 = $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield tt($$n); yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; $x2 = tt(2.5); try { return dep(tt(dep())); yield id(w()); } finally { echo '[f3]'; $x6 = id(ti(1.5)); } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield 'lit'; return $$n; return id(dep()); echo 'e4'; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u . w() . $u . cat(dep($$n), $d); try { try { $x4 = tw() . $a['k']; return 'lit' . id(ti(1.5)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield [cat($u, dep(dep())), (string)$u]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x7 = tw(); } finally { echo '[f2]';  } echo 'e8'; $y9 = yield cat(dep(), 'lit'); yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield (string)$u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield id($u ?? 3) => $u ?? 3; } try { try { if ("5 a"+1) { $x7 = $u ?? 3 . $u; } return $o->np; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } yield tw(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $x10 = ti(1.5); yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; echo 'e2'; yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ([ti(1.5), w()] . "5 a"+1) { yield id((string)$u) => $o->np; } yield "5 a"+1 => id(tw()); try { $y5 = yield id(dep($o->np)); foreach([1,2] as $i){ return $$n; } } finally { echo '[f4]';  } yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ yield dep(dep()) => id([tw(), w()]); } yield cat(cat(ti(1.5), (string)$u), $d); return cat(ti(1.5), $$n); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $u; echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { yield "5 a"+1; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { yield 'lit'; yield [id((string)$u), $d]; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f5]';  } } finally { echo '[f1]'; try { $x11 = $u ?? 3; } finally { echo '[f10]'; try { $x13 = $u; yield tt('lit'); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } } } try { echo 'e16'; } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } echo 'e17'; yield tw() => dep(); yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(tt(2.5)) => ti(1.5) . id(w()); $x2 = $a['k']; $y3 = yield ti(1.5); try { try { return cat((string)$u, (string)$u); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield id($d); return $u; $x3 = $o->np; yield $a['k']; yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; try { foreach([1,2] as $i){ yield dep("5 a"+1) => id('lit'); } yield id(tw()) . w(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { yield $u; $x5 = cat("5 a"+1, (string)$u); } finally { echo '[f3]';  } } if (cat(dep() . $$n, $o->np)) { yield dep(ti(1.5)); } } finally { echo '[f1]'; $x8 = w(); } if (dep($$n) . $o->np) { yield $u ?? 3 => id('lit'); } yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = 'lit'; try { try { if ($u) { return id([tw(), $a['k']]) . tw(); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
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
