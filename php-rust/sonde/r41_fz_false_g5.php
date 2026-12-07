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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [cat(w() . tt(2.5), cat($d, dep())), $u]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return tt(['lit', tt(2.5)]); yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $$n; try { return id(tt($$n)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tt(ti(1.5)); try { yield $u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { return $a['k']; return ti(1.5); } finally { echo '[f5]';  } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; $x2 = $$n; try { yield ti(1.5) => cat(id($u), w()); try { yield id($d); $x7 = dep("5 a"+1) . ["5 a"+1, $d]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { try { $x10 = [tt(2.5), $d] . $$n; return $u ?? 3; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f8]';  } } finally { echo '[f3]';  } yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u ?? 3; try { $x3 = id((string)$u) . 'lit'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { yield $a['k'] => $$n; } finally { echo '[f4]';  } } finally { echo '[f2]';  } return cat(ti(1.5), cat([$u, dep()], 'lit')); return tt(id($a['k'])); yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { yield $a['k']; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } yield $u ?? 3 => ti(1.5); } finally { echo '[f1]';  } $y6 = yield $o->np; try { $x8 = w() . dep($u ?? 3) . $d; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield "5 a"+1; yield $$n . $u ?? 3; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [cat(cat((string)$u, $a['k']), id($u)), tt(2.5)]; try { yield $a['k'] => $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; return $d; } try { try { try { $x8 = cat(tt(tt(2.5)), w()); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x9 = tt(2.5); } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ if (id([tw(), (string)$u])) { yield dep($u) => (string)$u . 'lit'; } } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat(tw(), $o->np . ti(1.5))) { $y2 = yield dep(id((string)$u . $a['k'])); } $x3 = ti(1.5); return [id($o->np), "5 a"+1]; yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { echo 'e3'; } finally { echo '[f2]'; try { try { yield $d => dep(id($u)); $x7 = dep(id(tt(dep()))); } finally { echo '[f5]';  } yield cat(id($a['k']), id(w() . $u)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield (string)$u; } finally { echo '[f4]';  } } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = $d; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { try { return "5 a"+1; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; yield tt(dep('lit') . tt(2.5)); } $x9 = 'lit'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; $y10 = yield cat($d, $d); } foreach([1,2] as $i){ if (tw()) { echo 'e13'; } } return ti(1.5); yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { return $o->np; $x5 = id($$n . dep($u)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return w(); yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id([tt(2.5), $u]); return $a['k']; return (string)$u; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [cat($u, tt(2.5)) . id($$n), "5 a"+1]; $x2 = $o->np; yield id(tt(2.5)) => $u ?? 3; yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield $d; return $a['k']; yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id(w()); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; try { foreach([1,2] as $i){ $x5 = ti(1.5); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; return [$o->np, cat(dep(tt(2.5)), $u)]; } } try { try { return $a['k']; if (cat(tw(), 'lit') . tt(2.5)) { yield cat([ti(1.5), tt(ti(1.5))], id($a['k'] . ti(1.5))); } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } try { yield $d; yield id(dep(id($d))); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; $x15 = $u; } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield dep($$n) => tw(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return tt(ti(1.5)) . w(); try { $x5 = (string)$u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; return id(tw()); } try { try { $x9 = tt(2.5); } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { foreach([1,2] as $i){ $x12 = dep($u ?? 3); } try { yield cat(ti(1.5), id($o->np)) => (string)$u . $a['k'] . dep(dep()); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat($u, tw()); try { $x3 = cat(cat([$d, (string)$u], (string)$u), dep(tt(w()))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield id(tt(w())); } finally { echo '[f2]';  } yield $a['k']; echo 'e6'; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $$n; $x2 = id($u); yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ $x3 = ti(1.5); } return tt($$n) . dep(tt($$n)); } finally { echo '[f1]';  } try { echo 'e6'; try { try { yield cat([id(ti(1.5)), id((string)$u)], $u); return dep(w()); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; echo 'e11'; } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { yield ti(1.5); $x14 = dep(tt($u ?? 3)); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; yield $a['k']; } finally { echo '[f12]';  } } } finally { echo '[f5]';  } echo 'e16'; return [id(tw() . $u ?? 3), $u]; yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); echo 'e2'; return id(tw()); yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u; try { if (cat($o->np, $u) . dep()) { try { $x5 = $u ?? 3; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x6 = "5 a"+1; } } $y7 = yield $a['k']; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u; try { foreach([1,2] as $i){ try { $x5 = cat($u, tt(tt((string)$u))); yield dep(id(dep())); } finally { echo '[f4]';  } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [(string)$u, tt(2.5) . w()] . cat("5 a"+1, $u ?? 3); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo 'e3'; } finally { echo '[f1]';  } try { $x5 = $u; return $u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ $x8 = $o->np . $u ?? 3; } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if (tt(2.5)) { $x3 = "5 a"+1; } try { foreach([1,2] as $i){ $x6 = tt(2.5); } } finally { echo '[f4]';  } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield dep(); $x2 = tt(2.5); if (cat(dep(), $$n)) { try { yield [dep(cat($a['k'], $a['k'])), $$n]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; echo 'e6'; } } return $u; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n . dep($d) => cat(cat("5 a"+1, tw()), tt('lit')); yield "5 a"+1; $x3 = id(tt('lit')); if ($u ?? 3) { $x5 = id($u ?? 3); } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $a['k']; try { try { try { return $u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat($$n . ti(1.5), ti(1.5)); try { try { return tw(); try { return $$n; $x7 = tw(); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } finally { echo '[f2]';  } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = w(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { try { $x5 = tw(); $x6 = [$u, cat(dep($d), cat($o->np, tw()))]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = $o->np; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]'; try { $x9 = dep(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } } yield dep("5 a"+1); try { try { $x13 = $d; try { return $o->np; $x16 = tt(tt(2.5)); } finally { echo '[f14]';  } } finally { echo '[f12]';  } } finally { echo '[f11]';  } $x17 = $u; yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tt(w()); } finally { echo '[f1]';  } return $$n; try { $y5 = yield 'lit'; return tt('lit'); } finally { echo '[f4]';  } yield $a['k'] . $o->np; yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (dep("5 a"+1)) { echo 'e3'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield id(id([dep(), "5 a"+1])); } finally { echo '[f1]';  } $x5 = tw(); yield [id($u . tt(2.5)), $u]; yield tt("5 a"+1) . (string)$u => ['lit', "5 a"+1]; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; foreach([1,2] as $i){ return tw() . tw(); } $x4 = ti(1.5); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return $$n; $x3 = id((string)$u); if ([tw(), cat((string)$u, $$n)]) { yield [tt($a['k']), cat(id(w()), $u)]; } yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u; foreach([1,2] as $i){ return [$u, dep(tw() . tt(2.5))]; } return tw(); yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (dep(cat(tt(2.5), $o->np))) { yield w() => w() . $a['k'] . $u; } } finally { echo '[f1]';  } yield (string)$u . [(string)$u, tw()] => w(); try { yield 'lit'; try { try { yield [dep(), dep()] . id(w()) => w(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield id(cat(cat($a['k'], 'lit'), 'lit')); return id(tt(id($u))); $x3 = cat([tt((string)$u), tt(2.5)], id(tt(2.5))); $y4 = yield $d . [tt('lit'), w() . (string)$u]; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return [id(id(tw())), tt(2.5)]; return tt([dep($a['k']), cat(tt(2.5), $o->np)]); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x6 = $d; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; yield [[tw(), tt(2.5)], tt(2.5)] => 'lit' . $u ?? 3 . $u; } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { foreach([1,2] as $i){ echo 'e10'; } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } try { $y12 = yield id([tt("5 a"+1), dep(dep())]); } finally { echo '[f11]';  } foreach([1,2] as $i){ if (id(tt(2.5))) { try { $x16 = $u; } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } } } yield (string)$u; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ([w(), tw()]) { $y2 = yield 'lit' . tw(); } try { try { return $d; try { yield cat(id($u), cat(cat(tt(2.5), $d), [ti(1.5), (string)$u])); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $x8 = id($$n . dep()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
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
