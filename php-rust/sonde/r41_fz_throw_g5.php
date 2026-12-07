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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield 'lit' => cat(tw(), tt(2.5)); echo 'e2'; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep($$n); yield $$n; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = $a['k']; } return "5 a"+1; try { echo 'e5'; return tt(2.5); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { foreach([1,2] as $i){ $x9 = cat(cat(w(), tw() . 'lit'), $$n); } yield $d; } finally { echo '[f7]';  } } yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(dep($u ?? 3))) { return [[ti(1.5), (string)$u], $$n]; } try { foreach([1,2] as $i){ $x5 = $u . $a['k']; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return (string)$u . id(ti(1.5)); yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tw(); return dep(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { yield w(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield [w(), tt(w())]; return id(cat(cat(tt(2.5), (string)$u), [$d, (string)$u])); try { try { $x5 = cat(tt(dep()), $a['k']); try { $x7 = 'lit'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } echo 'e8'; } finally { echo '[f3]';  } echo 'e9'; yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { try { yield $u; } finally { echo '[f4]';  } echo 'e6'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x7 = id(id(dep($u))); $x8 = tw(); yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $$n; return id($u ?? 3) . $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x4 = id($u); $x5 = ti(1.5); try { $x7 = (string)$u; $x8 = $a['k']; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; if ($d) { try { $x11 = (string)$u; $x12 = id((string)$u); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; $x13 = [$$n, dep(tt("5 a"+1))]; } } } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = ti(1.5); } return id(cat(tw(), $u ?? 3 . $$n)); return tt([$a['k'], $u]); try { $y6 = yield "5 a"+1; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = cat([$u ?? 3, 'lit'], $a['k']); $x3 = ti(1.5); } finally { echo '[f1]';  } try { try { echo 'e6'; return $u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } yield w(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield cat($d, "5 a"+1) => id(tt(tt(2.5))); $y10 = yield tt(cat((string)$u, tt((string)$u))); yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield ti(1.5); try { echo 'e3'; try { $x5 = id($u ?? 3); $x6 = [(string)$u, tt([$$n, tw()])]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } finally { echo '[f2]';  } $x7 = dep(); try { try { $x10 = [w(), cat($$n, [$u, w()])]; try { $y12 = yield $o->np; } finally { echo '[f11]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; try { $x14 = [(string)$u, [tt($d), [dep(), $u]]]; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } finally { echo '[f9]';  } } finally { echo '[f8]';  } yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = cat(dep(), 'lit'); foreach([1,2] as $i){ return $u ?? 3 . $u; } $x5 = id('lit'); yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { return w(); try { return $u; $x6 = w(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield cat(id(tw()), tt(2.5)); yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = cat([tt($u ?? 3), $u . $u], $u ?? 3); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $x3 = $d; } finally { echo '[f1]';  } try { $x5 = tt([$a['k'], "5 a"+1] . $u ?? 3); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield $d => $u ?? 3; } finally { echo '[f1]';  } try { return cat("5 a"+1, $u ?? 3); if (w()) { if ((string)$u) { $x8 = cat($u, dep()) . $o->np; } } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } if (tt($u)) { $x10 = dep(); } if (dep()) { foreach([1,2] as $i){ yield tt($u ?? 3) => id([$u, tt(2.5)]); } } yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $d => ti(1.5) . tt(ti(1.5)); try { return tt(dep(cat(ti(1.5), $a['k']))); $x4 = id("5 a"+1); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield tt(ti(1.5)) => (string)$u; return tw(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { return $$n; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { try { $x8 = tt(2.5); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; return $u; } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x10 = $o->np; } } yield w() => tt(2.5); yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $o->np; try { $x3 = cat($u, id($u . $u)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $y4 = yield tt(id([$a['k'], $u])); echo 'e5'; yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; echo 'e2'; $x3 = dep(tt($$n)); yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); if ($u) { return [id('lit'), ti(1.5)]; } yield [cat((string)$u, $o->np), cat(tt(2.5), $u ?? 3)] => [tt((string)$u), id($$n)]; return cat((string)$u, tt(['lit', $a['k']])); yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; $x2 = tt($a['k']); yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k'] => dep(); try { $x3 = "5 a"+1; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { if (tt(w())) { $x6 = dep(tt(2.5)); } echo 'e7'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]';  } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d . ti(1.5) . $$n; echo 'e2'; yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($$n . id($u ?? 3)) { echo 'e2'; } yield [w() . $d, cat(tt(2.5), ti(1.5))] => dep([ti(1.5), $a['k']]); try { try { return tt(ti(1.5) . "5 a"+1); $y7 = yield dep("5 a"+1); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { yield tw() => (string)$u; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } try { try { $x12 = w(); $x13 = $a['k']; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; yield dep(); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; yield $o->np; } finally { echo '[f4]';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($u); try { if (id($u) . $d) { yield [$$n, (string)$u] => [[$a['k'], $d], dep((string)$u)]; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return id(id(tt(tw()))); } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = tw(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]'; echo 'e3'; } try { $x5 = [[$a['k'], dep("5 a"+1)], cat(tt($o->np), w())]; $x6 = ti(1.5); } finally { echo '[f4]';  } $x7 = tt(2.5); foreach([1,2] as $i){ return tw(); } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = tt(cat(dep($o->np), $d)); yield tt(w() . $$n) => [ti(1.5), $o->np]; } finally { echo '[f1]';  } if (id($u)) { $y5 = yield id($u); } yield id(dep(cat(tw(), $a['k']))); yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; yield "5 a"+1 . id($a['k']) => [$u, w() . $u]; echo 'e3'; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $o->np; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ foreach([1,2] as $i){ yield dep(); } } } $y6 = yield id("5 a"+1); echo 'e7'; yield id($o->np . $$n . tw()); yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield 'lit'; try { $x3 = ti(1.5); yield $u ?? 3 . tw() => [id($u ?? 3), $u . tt(2.5)]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { $y4 = yield id($$n); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x6 = $o->np; } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { echo 'e8'; try { $y10 = yield $a['k']; try { $y12 = yield (string)$u . tw(); } finally { echo '[f11]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x13 = cat($a['k'], id(tw() . "5 a"+1)); } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tt(2.5) => [$u ?? 3, tw()]; foreach([1,2] as $i){ yield dep() => dep(ti(1.5)); } if (id($$n)) { return dep(); } $x6 = cat($a['k'], id(id(dep()))); yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; yield cat((string)$u, dep("5 a"+1)); yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(id([$u ?? 3, (string)$u])); return cat(dep(), $u); $x3 = [dep($u) . $o->np, ti(1.5)]; foreach([1,2] as $i){ $x5 = $d; } yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; $x3 = $u ?? 3 . "5 a"+1; } finally { echo '[f1]';  } yield ['lit', $d]; yield $a['k'] => "5 a"+1; try { try { return cat(id("5 a"+1), [$$n, tw()]) . $$n; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; return w(); } yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return cat(dep($u), tt(tt($u))); yield 'lit'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e4'; if ([$a['k'] . dep(), $d]) { try { try { $x8 = $a['k']; $x9 = [tw(), [[$o->np, $$n], $o->np]]; } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; return dep(tt(tt(2.5))); } finally { echo '[f6]';  } } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield id(cat(dep((string)$u), $d)); yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [id((string)$u), $u]; return tw(); try { $x4 = id("5 a"+1) . (string)$u . tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ return w(); } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; echo 'e2'; yield cat(tt(dep()) . $u, $u); yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $o->np; yield [dep() . tt(2.5), tt(2.5) . $u] => tw(); yield cat(cat($u, dep()), 'lit') => cat(dep("5 a"+1), dep($u)); yield 0; }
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
