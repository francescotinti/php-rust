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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $y2 = yield $u ?? 3; } return dep(dep($a['k'])) . $$n; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = [id(dep(ti(1.5))), tw() . (string)$u]; try { try { $y5 = yield [dep(w()), tt($d)]; $x6 = cat([(string)$u . dep(), $u], tt(dep($u ?? 3))); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } echo 'e7'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(); $x2 = $o->np; yield cat(w(), (string)$u) => "5 a"+1; $x4 = id(tt($o->np . tt(2.5))); yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { $x4 = $o->np; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } try { try { echo 'e7'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]'; echo 'e8'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x9 = cat(cat(tt(2.5), "5 a"+1), $u ?? 3); $x10 = tt(tt(id("5 a"+1))); try { yield id($u) => tt(tt(tt(2.5))); try { yield (string)$u => dep(); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; try { yield cat($a['k'], $d) . cat([w(), (string)$u], tt(2.5)); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield "5 a"+1 => [$a['k'], id($a['k'])]; if ($u) { $x3 = [cat($d, tw()), [tt(dep()), [dep(), 'lit']]]; } try { $x5 = [[$u, id(tw())], id($u)]; return tt(dep($u)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { $x8 = dep(cat($d, $u)) . dep(tw()); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } if ([dep((string)$u), tw()]) { yield tt(cat(tt(2.5), dep()) . (string)$u . 'lit'); } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return w(); $y4 = yield id(ti(1.5)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; $x5 = $u; } yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield ti(1.5) . dep(); echo 'e2'; return w(); if ($$n . tt(2.5)) { return cat(tt(id(ti(1.5))), 'lit'); } yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); try { try { return tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; yield cat(cat($u, $a['k']), dep(ti(1.5))) => $u; } try { $x7 = $d . dep(); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield id("5 a"+1); yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } finally { echo '[f1]';  } try { foreach([1,2] as $i){ $x5 = $o->np; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return tt(2.5); try { if (tt((string)$u)) { $y9 = yield $u; } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x10 = $o->np; } finally { echo '[f7]';  } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if ($u ?? 3 . $$n) { foreach([1,2] as $i){ try { yield dep($u); return $d; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = $u; } } } yield (string)$u => ["5 a"+1, id($u)]; yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return 'lit'; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = 'lit'; } try { $x4 = "5 a"+1; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return ti(1.5); echo 'e6'; yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield 'lit'; echo 'e2'; yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $y3 = yield ["5 a"+1, "5 a"+1 . $u]; return id(ti(1.5)); $y5 = yield id('lit'); yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; echo 'e2'; $y3 = yield 'lit'; yield id(dep($d) . tt($u ?? 3)); yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $o->np . w() . w() . id("5 a"+1); if (id(tt(ti(1.5)))) { try { $x5 = $u ?? 3 . id($u ?? 3) . "5 a"+1; if (cat([ti(1.5), $d], cat(ti(1.5), $u ?? 3))) { yield $o->np; } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } return ti(1.5); yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return ti(1.5); yield "5 a"+1; } finally { echo '[f1]';  } foreach([1,2] as $i){ return cat($a['k'], $$n) . dep($$n) . [$o->np, $$n . (string)$u]; } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $u ?? 3; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { return dep(); try { return $$n; foreach([1,2] as $i){ yield $u => tt(id('lit')); } } finally { echo '[f5]'; try { $x10 = dep($a['k']); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; yield [tw(), tt(2.5)]; } finally { echo '[f9]';  } } } finally { echo '[f3]';  } try { try { try { $x15 = id($u ?? 3); $x16 = $o->np; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f13]';  } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield [$a['k'], tt(2.5)]; try { try { $x5 = ti(1.5); yield $d . [$$n, tw()] . $u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e7'; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($$n); $x2 = tt([$$n, $u]); try { $x4 = $o->np; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tt([(string)$u, id('lit')]); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; foreach([1,2] as $i){ try { echo 'e5'; yield tt(dep('lit')) => dep(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = (string)$u; } finally { echo '[f4]';  } } } foreach([1,2] as $i){ echo 'e9'; } if ($$n) { $y11 = yield $u; } $x12 = 'lit'; yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return 'lit'; } finally { echo '[f1]';  } yield id($u ?? 3); yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $o->np; foreach([1,2] as $i){ echo 'e3'; } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat('lit', id(tt(2.5)) . $u . $d); if (id($u)) { $x3 = $d; } try { $x5 = ti(1.5); yield $a['k']; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; echo 'e2'; yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(tt([$a['k'], $o->np])); return 'lit'; yield tt(id($$n)) => cat(dep() . $d, "5 a"+1); yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ echo 'e3'; } echo 'e4'; } finally { echo '[f1]';  } try { foreach([1,2] as $i){ try { return tt("5 a"+1); } finally { echo '[f7]';  } } $y9 = yield id(cat(tt($a['k']), dep((string)$u))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } $x10 = [tt(w()), cat(cat(tt(2.5), $u), tt(2.5))]; yield $d; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return w(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { if (cat(id('lit'), w())) { return $d; } try { try { $x8 = $d; } finally { echo '[f7]';  } echo 'e9'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } try { try { try { yield $u ?? 3; $x14 = id(w()); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]'; $x15 = tt([tw(), (string)$u]); } } finally { echo '[f11]';  } try { $y17 = yield cat(cat(tt(2.5), $d), (string)$u) . cat('lit' . (string)$u, $d); if (tt(2.5)) { yield $$n; } } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f10]';  } yield $u => tt(2.5); yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $a['k']; try { return [$u, cat(w() . $u ?? 3, (string)$u . $u ?? 3)]; try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x6 = dep($u); yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id($u . dep())) { return [$a['k'], dep()]; } echo 'e3'; try { try { $y6 = yield dep(); $x7 = tt(2.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $$n; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { return $a['k']; try { return $u ?? 3; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $y2 = yield $u ?? 3; yield dep([$u ?? 3, dep()]) => dep(tt(2.5)) . $a['k']; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [dep($$n), $$n]; if (id($a['k'])) { return dep(id(tt(2.5) . $d)); } try { try { echo 'e6'; echo 'e7'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x8 = id($u); } finally { echo '[f5]';  } try { try { echo 'e11'; $y12 = yield dep() . $u . [id(dep()), [$u, $u]]; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } $y13 = yield (string)$u; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return w(); return ti(1.5); return tt($u ?? 3); yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return $u; yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; return [[tt(2.5), $d], $u]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { yield dep(tt(2.5)) . tt(2.5); } finally { echo '[f4]';  } } return [w() . cat('lit', $u), id($u)]; $x7 = ti(1.5); yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { yield cat($u, tt($u ?? 3)) => dep(id($d)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } echo 'e5'; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } finally { echo '[f1]';  } return dep() . cat($u ?? 3, dep($d)); yield w(); yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { return w(); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } yield (string)$u; yield 0; }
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
