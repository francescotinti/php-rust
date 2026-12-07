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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k'] => 'lit' . w(); if ($u) { $x3 = id(tt(2.5)); } return $u; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { if ($u ?? 3 . tt($d)) { return $u; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } try { if ([$$n, $o->np]) { try { yield id($d) => $u; $x9 = $d; } finally { echo '[f7]';  } } $y10 = yield id($o->np); } finally { echo '[f5]'; $x11 = tt(2.5); } return $d; foreach([1,2] as $i){ try { foreach([1,2] as $i){ $x16 = tt(2.5); } $y17 = yield $d; } finally { echo '[f14]';  } } yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u; try { try { try { $y5 = yield tt(tw() . id($$n)); $x6 = dep($o->np) . tt('lit'); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; $x7 = id([$u . dep(), $u]); } } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield cat($d, $u); yield $d; yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $u; yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(ti(1.5) . tw() . $$n . $u, ti(1.5)); foreach([1,2] as $i){ try { echo 'e4'; return id(dep()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if (cat($u, $o->np)) { $x7 = dep() . $d; } } } return cat(tw(), [tt(w()), $d]); try { $x10 = (string)$u; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]'; return w(); } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $y2 = yield w(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { yield $$n => $d; try { return id(dep(tw())); yield [dep(), cat(w(), $$n)] => tt(2.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } finally { echo '[f3]';  } } finally { echo '[f1]';  } return dep() . tt(2.5); yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; yield $u ?? 3 => id("5 a"+1); try { if (ti(1.5)) { return $u; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; return cat($u, $o->np); try { try { try { return $u; } finally { echo '[f5]';  } return [dep(), [[(string)$u, $o->np], [$d, $u]]]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return dep(tt(2.5)); } finally { echo '[f4]'; return $u; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $y10 = yield id(tt(w())); } finally { echo '[f3]';  } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield $$n; return dep(ti(1.5)) . $a['k']; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } yield "5 a"+1 => dep($u ?? 3); try { return 'lit'; yield cat(cat(tw(), $$n), $o->np); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]'; foreach([1,2] as $i){ try { return cat(tt(cat($u, "5 a"+1)), w()); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep(); $y2 = yield $$n; echo 'e3'; yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield ti(1.5); echo 'e2'; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n; return 'lit'; echo 'e3'; try { yield [$u, $a['k'] . dep()] => (string)$u . $u ?? 3; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield [dep($a['k']), 'lit'] => dep(tt(2.5)); } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [(string)$u, dep()] . $a['k']; $x2 = dep(); yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { $x3 = [tt($o->np), $d]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { return cat($u ?? 3 . tt(tt(2.5)), $o->np); yield $u ?? 3; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep(id($o->np)); echo 'e2'; try { return tt([w(), id($u)]); yield cat(tt(2.5), id($a['k'])); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id(dep(id((string)$u))); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x3 = cat($u . tw() . (string)$u . dep(), id($d)); return $a['k']; if (dep()) { echo 'e6'; } yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $u; } finally { echo '[f1]';  } echo 'e3'; echo 'e4'; try { foreach([1,2] as $i){ $x7 = id($d . ti(1.5)); } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $u; yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(ti(1.5)) . $$n; echo 'e2'; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = [id($a['k']), (string)$u]; } try { $x4 = dep($d); echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]'; yield id('lit') . tw(); } $x7 = $a['k']; yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($$n); $y2 = yield cat($u, tt(2.5)); $x3 = [[$o->np, $d], $d]; yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; $y2 = yield $u ?? 3; try { if ($u ?? 3) { return $o->np; } } finally { echo '[f3]';  } $x6 = $a['k']; yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ yield $d => dep(); } yield (string)$u => "5 a"+1; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { try { yield 'lit' => dep(id($d)); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x8 = (string)$u; } finally { echo '[f6]';  } try { foreach([1,2] as $i){ echo 'e11'; } try { $x13 = id(dep(tt('lit'))); $x14 = tt(tt([$d, w()])); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; $x15 = cat([cat($o->np, $o->np), dep()], $o->np); } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { echo 'e17'; echo 'e18'; } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']'; try { yield $a['k']; $x21 = tw(); } catch(ErrorException $e){ echo '[c19:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f19]';  } } finally { echo '[f16]';  } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return dep(w()); $x3 = dep(tt(2.5)); } finally { echo '[f1]';  } $x4 = 'lit'; yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n; try { $x3 = tt(tw()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e4'; } finally { echo '[f2]';  } try { try { $x7 = dep([(string)$u, tw()]) . id(dep()); } finally { echo '[f6]';  } } finally { echo '[f5]';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ yield cat(id(dep()), ti(1.5)) => cat(tt(2.5), cat(dep(), tt(2.5))); } foreach([1,2] as $i){ try { $x5 = [$o->np, id(dep(w()))]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $$n; echo 'e2'; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return "5 a"+1; return $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } yield tt(2.5); try { return id(dep()); } finally { echo '[f5]';  } try { if ([(string)$u, w()] . $d) { if ($u) { $x10 = cat(tt(2.5) . $$n . $a['k'], cat($a['k'] . $$n, ["5 a"+1, "5 a"+1])); } } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { if ([dep($$n), $u . 'lit']) { $x13 = dep($$n . tt(ti(1.5))); } yield cat($d, id($d . tw())); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f7]'; try { try { $x17 = dep(); } finally { echo '[f16]';  } try { $x19 = 'lit'; $y20 = yield $u . $u . [(string)$u, cat($a['k'], $d)]; } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']'; yield $u; } } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $y3 = yield [$a['k'], ['lit', $u]]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return $a['k']; return tt(w()); return $$n; yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($u ?? 3); $x2 = dep($u) . dep((string)$u); echo 'e3'; yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield $a['k']; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { yield $$n; try { return $d; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x7 = cat((string)$u, id(id($o->np))); } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { $x9 = 'lit'; $x10 = dep(); } finally { echo '[f8]';  } } finally { echo '[f3]';  } } finally { echo '[f1]';  } foreach([1,2] as $i){ echo 'e12'; } try { $x14 = $a['k']; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } yield ti(1.5) => $u ?? 3; yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $y3 = yield w(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ return tt(2.5); } } finally { echo '[f2]'; try { yield id([[dep(), $o->np], ['lit', 'lit']]); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } echo 'e8'; } finally { echo '[f1]';  } yield ti(1.5) . dep(); yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k'] => $o->np; return ti(1.5); $x3 = $u; yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$u, dep(tt($$n))]; try { try { return cat(tw(), id(tt(2.5))) . (string)$u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $y5 = yield w(); } finally { echo '[f2]';  } yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; echo 'e2'; $x3 = $$n; yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = dep(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ if ($$n) { yield $$n; } } } finally { echo '[f1]';  } try { try { yield $u => (string)$u . tt(2.5); try { $x10 = cat($d . tw(), $o->np); yield "5 a"+1; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } finally { echo '[f7]';  } yield id($$n) => dep(); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo 'e13'; } finally { echo '[f6]';  } try { try { yield $a['k']; echo 'e17'; } finally { echo '[f15]';  } } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; yield w(); } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u ?? 3; $x2 = id(tt(2.5)) . tw(); foreach([1,2] as $i){ yield $u ?? 3; } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { yield $$n => id('lit') . dep() . $o->np; try { yield ti(1.5); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return $a['k']; } finally { echo '[f4]';  } } finally { echo '[f2]';  } return ti(1.5); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return dep(); try { try { try { return $o->np; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } $x13 = [dep(), $$n]; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; $x2 = tt(ti(1.5)); return $u ?? 3; yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat([tt($a['k']), ['lit', tt(2.5)]], $a['k']); echo 'e2'; $x3 = tt($$n); try { if ($u ?? 3) { return cat(dep() . 'lit', w()); } $x7 = tt(2.5); } finally { echo '[f4]';  } yield 0; }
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
